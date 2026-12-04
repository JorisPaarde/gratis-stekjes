<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Aanbod;
use App\Support\BronLabel;
use App\Support\Geo;
use Illuminate\Support\Facades\Schema;

/**
 * Actueel aanbod binnen een straal rond een stad + deelplekken (JSON/DB).
 */
final class StadAanbod
{
    public function __construct(
        private readonly AanbodSearch $search,
        private readonly Deelplekken $deelplekken,
    ) {}

    /**
     * @param  array{lat: float, lng: float, straal_km: float}  $stad
     * @return list<array<string, mixed>>
     */
    public function aanbodWithin(array $stad): array
    {
        $lat = (float) $stad['lat'];
        $lng = (float) $stad['lng'];
        $straal = (float) $stad['straal_km'];

        $rows = Aanbod::query()
            ->publiclyListed()
            ->with([
                'user' => fn ($q) => $q->members()->where('active', true)->whereNotNull('email_verified_at'),
                'fotos',
            ])
            ->whereHas('user', function ($q) {
                $q->members()
                    ->where('active', true)
                    ->whereNotNull('email_verified_at')
                    ->whereNotNull('lat')
                    ->whereNotNull('lon');
            })
            ->latest('created_at')
            ->get();

        $items = [];
        foreach ($rows as $aanbod) {
            $item = $this->search->toPublicItem($aanbod);
            $ilat = isset($item['lat']) ? (float) $item['lat'] : null;
            $ilon = isset($item['lon']) ? (float) $item['lon'] : null;
            if ($ilat === null || $ilon === null) {
                continue;
            }
            $km = Geo::haversineKm($lat, $lng, $ilat, $ilon);
            if ($km > $straal) {
                continue;
            }
            $item['afstand_km'] = round($km, 1);
            $items[] = $item;
        }

        usort($items, static fn ($a, $b) => ($a['afstand_km'] ?? 999) <=> ($b['afstand_km'] ?? 999));

        return $items;
    }

    /**
     * Aantal actieve aanbiedingen mét foto binnen de stadsstraal
     * (zelfde locatiefilter als {@see aanbodWithin()}).
     *
     * @param  array{lat: float, lng: float, straal_km: float}  $stad
     */
    public function countWithFotoWithin(array $stad): int
    {
        $count = 0;
        foreach ($this->aanbodWithin($stad) as $item) {
            if (($item['fotos'] ?? []) !== []) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Plantenasiels die echt in deze stad staan (plaatsnaam gelijk aan de stad).
     * Een asiel in een buurgemeente binnen de straal telt niet mee, anders
     * verzinnen we een asiel «in» de stad.
     *
     * @param  array<string, mixed>  $deelplekken  uitkomst van {@see deelplekkenWithin()}
     * @return list<array<string, mixed>>
     */
    public function plantenasielsInStad(array $stad, array $deelplekken): array
    {
        $stadNaamNorm = mb_strtolower((string) ($stad['naam'] ?? ''), 'UTF-8');

        return array_values(array_filter(
            $deelplekken,
            static function (array $p) use ($stadNaamNorm): bool {
                if (($p['type'] ?? '') !== 'plantenasiel') {
                    return false;
                }
                $plaats = mb_strtolower(trim((string) ($p['plaats'] ?? '')), 'UTF-8');

                return $plaats !== '' && $plaats === $stadNaamNorm;
            }
        ));
    }

    /**
     * Dichtstbijzijnde bekende plantenasiel buiten de stad zelf, met
     * hemelsbrede afstand tot het centrum van de stad. Dezelfde bronnen als
     * de deelplekkenlijst (JSON + goedgekeurde aanmeldingen). Null als er
     * binnen $maxKm geen bekend asiel is.
     *
     * @param  array{lat: float, lng: float, straal_km: float, naam?: string}  $stad
     * @return array<string, mixed>|null
     */
    public function dichtstbijzijndePlantenasiel(array $stad, float $maxKm = 80.0): ?array
    {
        $ruim = $stad;
        $ruim['straal_km'] = $maxKm;
        $stadNaamNorm = mb_strtolower((string) ($stad['naam'] ?? ''), 'UTF-8');

        foreach ($this->deelplekkenWithin($ruim) as $plek) {
            if (($plek['type'] ?? '') !== 'plantenasiel') {
                continue;
            }
            $plaats = mb_strtolower(trim((string) ($plek['plaats'] ?? '')), 'UTF-8');
            if ($plaats === $stadNaamNorm) {
                continue;
            }

            // Lijst is op afstand gesorteerd: de eerste treffer is de dichtstbijzijnde.
            return $plek;
        }

        return null;
    }

    /**
     * Deelplekken binnen straal: JSON (geseede plekken) plus goedgekeurde
     * aanmeldingen uit de database. Pending/afgewezen blijven buiten beeld.
     *
     * @param  array{lat: float, lng: float, straal_km: float, naam?: string}  $stad
     * @return list<array<string, mixed>>
     */
    public function deelplekkenWithin(array $stad): array
    {
        $fromJson = $this->deelplekkenFromJson($stad);
        if ($fromJson === [] && ! $this->deelplekkenJsonReadable()) {
            return $this->deelplekkenFromDatabase($stad) ?? [];
        }

        $fromAanmeldingen = $this->approvedAanmeldingenWithin($stad);
        if ($fromAanmeldingen === []) {
            return $fromJson;
        }

        $seen = [];
        foreach ($fromJson as $item) {
            $key = mb_strtolower(($item['naam'] ?? '').'|'.($item['plaats'] ?? ''), 'UTF-8');
            $seen[$key] = true;
        }
        foreach ($fromAanmeldingen as $item) {
            $key = mb_strtolower(($item['naam'] ?? '').'|'.($item['plaats'] ?? ''), 'UTF-8');
            if (isset($seen[$key])) {
                continue;
            }
            $fromJson[] = $item;
            $seen[$key] = true;
        }

        usort($fromJson, static fn ($a, $b) => ($a['afstand_km'] ?? 999) <=> ($b['afstand_km'] ?? 999));

        return $fromJson;
    }

    /**
     * @param  array{lat: float, lng: float, straal_km: float}  $stad
     * @return list<array<string, mixed>>
     */
    private function approvedAanmeldingenWithin(array $stad): array
    {
        if (! class_exists(\App\Models\Deelplek::class)) {
            return [];
        }
        try {
            if (! Schema::hasTable('deelplekken')) {
                return [];
            }
        } catch (\Throwable) {
            return [];
        }

        $lat = (float) $stad['lat'];
        $lng = (float) $stad['lng'];
        $straal = (float) $stad['straal_km'];
        $labels = $this->deelplekken->typeLabels();
        $urlCounts = $this->bronUrlCounts();

        try {
            $rows = \App\Models\Deelplek::query()
                ->visible()
                ->where('source', \App\Models\Deelplek::SOURCE_AANMELDING)
                ->get();
        } catch (\Throwable) {
            return [];
        }

        $out = [];
        foreach ($rows as $row) {
            $rlat = (float) $row->lat;
            $rlng = (float) $row->lng;
            $km = Geo::haversineKm($lat, $lng, $rlat, $rlng);
            if ($km > $straal) {
                continue;
            }
            $type = (string) $row->type;
            $naam = (string) $row->naam;
            $bronUrl = (string) $row->bron_url;
            $out[] = [
                'id' => (int) $row->id,
                'slug' => (string) ($row->slug ?? ''),
                'naam' => $naam,
                'type' => $type,
                'type_label' => $labels[$type] ?? $type,
                'plaats' => (string) $row->plaats,
                'provincie' => (string) $row->provincie,
                'adres' => (string) ($row->adres ?? ''),
                'beschrijving' => trim((string) ($row->beschrijving ?? '')),
                'lat' => $row->publicLat(),
                'lng' => $row->publicLng(),
                'afstand_km' => round($km, 1),
                'bron_url' => $bronUrl,
                'bron_label' => BronLabel::for($bronUrl, $naam, false, $urlCounts),
                'kind' => 'deelplek',
            ];
        }

        return $out;
    }

    /**
     * @return array<string, int>
     */
    private function bronUrlCounts(): array
    {
        try {
            return $this->deelplekken->bronUrlCounts();
        } catch (\Throwable) {
            return $this->bronUrlCountsFromJson();
        }
    }

    /**
     * @return array<string, int>
     */
    private function bronUrlCountsFromJson(): array
    {
        try {
            $data = $this->deelplekken->loadJson();
        } catch (\Throwable) {
            return [];
        }
        $counts = [];
        foreach ($data['plekken'] as $row) {
            if (! is_array($row)) {
                continue;
            }
            if (array_key_exists('visible', $row)) {
                $visible = filter_var($row['visible'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($visible === null) {
                    $visible = (bool) $row['visible'];
                }
                if (! $visible) {
                    continue;
                }
            }
            $url = trim((string) ($row['bron_url'] ?? ''));
            if ($url === '') {
                continue;
            }
            $counts[$url] = ($counts[$url] ?? 0) + 1;
        }

        return $counts;
    }

    private function deelplekkenJsonReadable(): bool
    {
        try {
            $this->deelplekken->loadJson();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @param  array{lat: float, lng: float, straal_km: float}  $stad
     * @return list<array<string, mixed>>|null null = tabel/model niet bruikbaar
     */
    private function deelplekkenFromDatabase(array $stad): ?array
    {
        if (! class_exists(\App\Models\Deelplek::class)) {
            return null;
        }
        try {
            if (! Schema::hasTable('deelplekken')) {
                return null;
            }
        } catch (\Throwable) {
            return null;
        }

        $lat = (float) $stad['lat'];
        $lng = (float) $stad['lng'];
        $straal = (float) $stad['straal_km'];
        $labels = $this->deelplekken->typeLabels();
        $urlCounts = $this->bronUrlCounts();

        try {
            $rows = \App\Models\Deelplek::query()->visible()->get();
        } catch (\Throwable) {
            return null;
        }

        $out = [];
        foreach ($rows as $row) {
            $rlat = (float) $row->lat;
            $rlng = (float) $row->lng;
            $km = Geo::haversineKm($lat, $lng, $rlat, $rlng);
            if ($km > $straal) {
                continue;
            }
            $type = (string) $row->type;
            $naam = (string) $row->naam;
            $bronUrl = (string) $row->bron_url;
            $out[] = [
                'id' => (int) $row->id,
                'slug' => (string) ($row->slug ?? ''),
                'naam' => $naam,
                'type' => $type,
                'type_label' => $labels[$type] ?? $type,
                'plaats' => (string) $row->plaats,
                'provincie' => (string) $row->provincie,
                'adres' => (string) ($row->adres ?? ''),
                'beschrijving' => trim((string) ($row->beschrijving ?? '')),
                'lat' => $row->publicLat(),
                'lng' => $row->publicLng(),
                'afstand_km' => round($km, 1),
                'bron_url' => $bronUrl,
                'bron_label' => BronLabel::for($bronUrl, $naam, false, $urlCounts),
                'kind' => 'deelplek',
            ];
        }

        usort($out, static fn ($a, $b) => ($a['afstand_km'] ?? 999) <=> ($b['afstand_km'] ?? 999));

        return $out;
    }

    /**
     * @param  array{lat: float, lng: float, straal_km: float}  $stad
     * @return list<array<string, mixed>>
     */
    private function deelplekkenFromJson(array $stad): array
    {
        try {
            $data = $this->deelplekken->loadJson();
        } catch (\Throwable) {
            return [];
        }

        $lat = (float) $stad['lat'];
        $lng = (float) $stad['lng'];
        $straal = (float) $stad['straal_km'];
        $labels = $this->deelplekken->typeLabels();
        $urlCounts = $this->bronUrlCountsFromJson();
        $out = [];

        foreach ($data['plekken'] as $row) {
            if (! is_array($row)) {
                continue;
            }
            if (array_key_exists('visible', $row)) {
                $visible = filter_var($row['visible'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($visible === null) {
                    $visible = (bool) $row['visible'];
                }
                if (! $visible) {
                    continue;
                }
            }
            $rlat = isset($row['lat']) && is_numeric($row['lat']) ? (float) $row['lat'] : null;
            $rlng = isset($row['lng']) && is_numeric($row['lng']) ? (float) $row['lng'] : null;
            if ($rlat === null || $rlng === null) {
                continue;
            }
            $km = Geo::haversineKm($lat, $lng, $rlat, $rlng);
            if ($km > $straal) {
                continue;
            }
            $type = (string) ($row['type'] ?? '');
            $naam = (string) ($row['naam'] ?? '');
            $bronUrl = (string) ($row['bron_url'] ?? '');
            $out[] = [
                'id' => isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null,
                'slug' => (string) ($row['id'] ?? ''),
                'naam' => $naam,
                'type' => $type,
                'type_label' => $labels[$type] ?? $type,
                'plaats' => (string) ($row['plaats'] ?? ''),
                'provincie' => (string) ($row['provincie'] ?? ''),
                'adres' => (string) ($row['adres'] ?? ''),
                'beschrijving' => trim((string) ($row['beschrijving'] ?? '')),
                'lat' => Geo::roundCoord($rlat),
                'lng' => Geo::roundCoord($rlng),
                'afstand_km' => round($km, 1),
                'bron_url' => $bronUrl,
                'bron_label' => BronLabel::for($bronUrl, $naam, false, $urlCounts),
                'kind' => 'deelplek',
            ];
        }

        usort($out, static fn ($a, $b) => ($a['afstand_km'] ?? 999) <=> ($b['afstand_km'] ?? 999));

        return $out;
    }
}
