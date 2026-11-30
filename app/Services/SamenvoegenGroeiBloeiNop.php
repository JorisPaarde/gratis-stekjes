<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Aanbod;
use App\Models\User;
use App\Models\Vereniging;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

/**
 * Eenmalige, idempotente samenvoeging van de dubbele Groei & Bloei-vereniging:
 * id 7 (plaats Noordoostpolder) → id 6 (plaats Emmeloord).
 * Verplaatst alleen vereniging_user-koppelingen; aanbod hangt aan het lid en
 * volgt automatisch. Geen mail, geen persoonsgegevens in uitvoer of logs.
 */
final class SamenvoegenGroeiBloeiNop
{
    public const BRON_ID = 7;

    public const DOEL_ID = 6;

    public const VERWACHT_NAAM = 'Groei & Bloei Noordoostpolder/Urk';

    public const BRON_PLAATS = 'Noordoostpolder';

    public const DOEL_PLAATS = 'Emmeloord';

    public const BRON_SLUG = 'groei-bloei-noordoostpolderurk-noordoostpolder';

    public const DOEL_SLUG = 'groei-bloei-noordoostpolderurk-emmeloord';

    public const LID_ID = 78;

    /**
     * @return array{
     *     ok: bool,
     *     already_done: bool,
     *     error?: string,
     *     counts: array<string, int>,
     *     unexpected: list<string>
     * }
     */
    public function plan(): array
    {
        $counts = [
            'koppelingen_bron' => 0,
            'koppelingen_doel' => 0,
            'koppelingen_alleen_bron' => 0,
            'koppelingen_overlap' => 0,
            'koppelingen_te_verplaatsen' => 0,
            'koppelingen_te_verwijderen_als_dubbel' => 0,
            'zichtbaar_overgenomen' => 0,
            'aanbod_van_leden_bron' => 0,
            'aanbod_openbaar_van_leden_bron' => 0,
            'lid_78_aan_bron' => 0,
            'lid_78_aan_doel' => 0,
        ];

        $bron = Vereniging::query()->find(self::BRON_ID);
        $doel = Vereniging::query()->find(self::DOEL_ID);

        if ($bron === null && $doel !== null) {
            $fout = $this->controleerVereniging($doel, self::DOEL_PLAATS, self::DOEL_SLUG, 'doel');
            if ($fout !== null) {
                return $this->fout($fout, $counts);
            }
            $opDoel = $this->heeftKoppeling(self::DOEL_ID, self::LID_ID);
            $counts['lid_78_aan_doel'] = $opDoel ? 1 : 0;
            $counts['koppelingen_doel'] = (int) DB::table('vereniging_user')->where('vereniging_id', self::DOEL_ID)->count();
            if (! $opDoel) {
                return $this->fout(
                    'Al samengevoegd volgens id 7, maar lid '.self::LID_ID.' hangt niet aan id '.self::DOEL_ID.'.',
                    $counts
                );
            }

            return [
                'ok' => true,
                'already_done' => true,
                'counts' => $counts,
                'unexpected' => [],
            ];
        }

        if ($bron === null || $doel === null) {
            return $this->fout(
                'Vereniging ontbreekt: bron id '.self::BRON_ID.' '.($bron ? 'aanwezig' : 'ontbreekt')
                .', doel id '.self::DOEL_ID.' '.($doel ? 'aanwezig' : 'ontbreekt').'.',
                $counts
            );
        }

        $fout = $this->controleerVereniging($bron, self::BRON_PLAATS, self::BRON_SLUG, 'bron')
            ?? $this->controleerVereniging($doel, self::DOEL_PLAATS, self::DOEL_SLUG, 'doel');
        if ($fout !== null) {
            return $this->fout($fout, $counts);
        }

        if ($bron->json_slug !== null && $bron->json_slug !== $doel->json_slug) {
            return $this->fout(
                'Bron heeft json_slug; dat is onverwacht en wordt niet automatisch overgezet.',
                $counts
            );
        }

        $onverwacht = $this->onverwachteVerwijzingen(self::BRON_ID);
        if ($onverwacht !== []) {
            return [
                'ok' => false,
                'already_done' => false,
                'error' => 'Onverwachte verwijzingen naar id '.self::BRON_ID.'; niets wordt overgezet.',
                'counts' => $counts,
                'unexpected' => $onverwacht,
            ];
        }

        $bronRijen = DB::table('vereniging_user')->where('vereniging_id', self::BRON_ID)->orderBy('user_id')->get();
        $doelUserIds = DB::table('vereniging_user')
            ->where('vereniging_id', self::DOEL_ID)
            ->pluck('zichtbaar', 'user_id');

        $counts['koppelingen_bron'] = $bronRijen->count();
        $counts['koppelingen_doel'] = $doelUserIds->count();

        $zichtbaarOvergenomen = 0;
        $alleenBron = 0;
        $overlap = 0;
        foreach ($bronRijen as $rij) {
            $userId = (int) $rij->user_id;
            if ($doelUserIds->has($userId)) {
                $overlap++;
                if ((int) $rij->zichtbaar === 1 && (int) $doelUserIds[$userId] !== 1) {
                    $zichtbaarOvergenomen++;
                }
            } else {
                $alleenBron++;
            }
        }
        $counts['koppelingen_alleen_bron'] = $alleenBron;
        $counts['koppelingen_overlap'] = $overlap;
        $counts['koppelingen_te_verplaatsen'] = $alleenBron;
        $counts['koppelingen_te_verwijderen_als_dubbel'] = $overlap;
        $counts['zichtbaar_overgenomen'] = $zichtbaarOvergenomen;

        $ledenBronIds = $bronRijen->pluck('user_id')->map(fn ($id) => (int) $id)->all();
        if ($ledenBronIds !== []) {
            $counts['aanbod_van_leden_bron'] = (int) Aanbod::query()->whereIn('user_id', $ledenBronIds)->count();
            $counts['aanbod_openbaar_van_leden_bron'] = (int) Aanbod::query()
                ->publiclyListed()
                ->whereIn('user_id', $ledenBronIds)
                ->count();
        }

        $counts['lid_78_aan_bron'] = $this->heeftKoppeling(self::BRON_ID, self::LID_ID) ? 1 : 0;
        $counts['lid_78_aan_doel'] = $this->heeftKoppeling(self::DOEL_ID, self::LID_ID) ? 1 : 0;
        if ($counts['lid_78_aan_bron'] === 0 && $counts['lid_78_aan_doel'] === 0) {
            return $this->fout(
                'Lid '.self::LID_ID.' hangt niet aan id '.self::BRON_ID.' en niet aan id '.self::DOEL_ID.'.',
                $counts
            );
        }

        if (! User::query()->whereKey(self::LID_ID)->exists()) {
            return $this->fout('Lid '.self::LID_ID.' bestaat niet.', $counts);
        }

        return [
            'ok' => true,
            'already_done' => false,
            'counts' => $counts,
            'unexpected' => [],
        ];
    }

    /**
     * @param  array{
     *     ok: bool,
     *     already_done: bool,
     *     error?: string,
     *     counts: array<string, int>,
     *     unexpected: list<string>
     * }  $plan
     * @return array{
     *     ok: bool,
     *     already_done: bool,
     *     error?: string,
     *     counts: array<string, int>,
     *     unexpected: list<string>
     * }
     */
    public function apply(array $plan): array
    {
        if (! $plan['ok']) {
            return $plan;
        }
        if ($plan['already_done']) {
            return $plan;
        }

        try {
            DB::transaction(function (): void {
                $bronRijen = DB::table('vereniging_user')->where('vereniging_id', self::BRON_ID)->orderBy('user_id')->lockForUpdate()->get();
                $doelRijen = DB::table('vereniging_user')->where('vereniging_id', self::DOEL_ID)->lockForUpdate()->get()->keyBy('user_id');

                foreach ($bronRijen as $rij) {
                    $userId = (int) $rij->user_id;
                    if ($doelRijen->has($userId)) {
                        if ((int) $rij->zichtbaar === 1 && (int) $doelRijen[$userId]->zichtbaar !== 1) {
                            DB::table('vereniging_user')
                                ->where('vereniging_id', self::DOEL_ID)
                                ->where('user_id', $userId)
                                ->update(['zichtbaar' => true]);
                        }
                        DB::table('vereniging_user')
                            ->where('vereniging_id', self::BRON_ID)
                            ->where('user_id', $userId)
                            ->delete();
                    } else {
                        DB::table('vereniging_user')
                            ->where('vereniging_id', self::BRON_ID)
                            ->where('user_id', $userId)
                            ->update(['vereniging_id' => self::DOEL_ID]);
                    }
                }

                if (! $this->heeftKoppeling(self::DOEL_ID, self::LID_ID)) {
                    throw new RuntimeException('Lid '.self::LID_ID.' hangt na samenvoegen niet aan id '.self::DOEL_ID.'.');
                }

                $resterend = (int) DB::table('vereniging_user')->where('vereniging_id', self::BRON_ID)->count();
                if ($resterend !== 0) {
                    throw new RuntimeException('Er blijven '.$resterend.' koppelingen aan id '.self::BRON_ID.' staan.');
                }

                $deleted = Vereniging::query()->whereKey(self::BRON_ID)->delete();
                if ($deleted !== 1) {
                    throw new RuntimeException('Verwijderen van id '.self::BRON_ID.' is mislukt.');
                }
            });
        } catch (Throwable $e) {
            report($e);

            return $this->fout('Samenvoegen mislukt; er is niets vastgelegd.', $plan['counts'], $plan['unexpected']);
        }

        Log::info('gp:samenvoegen-vereniging-nop-emmeloord klaar', [
            'bron_id' => self::BRON_ID,
            'doel_id' => self::DOEL_ID,
            'lid_id' => self::LID_ID,
            'counts' => $plan['counts'],
        ]);

        $plan['already_done'] = false;
        $plan['counts']['lid_78_aan_doel'] = 1;
        $plan['counts']['lid_78_aan_bron'] = 0;

        return $plan;
    }

    private function controleerVereniging(Vereniging $vereniging, string $plaats, string $slug, string $rol): ?string
    {
        if (strcasecmp((string) $vereniging->naam, self::VERWACHT_NAAM) !== 0) {
            return "De {$rol} (id {$vereniging->id}) heeft een onverwachte naam.";
        }
        if (strcasecmp((string) $vereniging->plaats, $plaats) !== 0) {
            return "De {$rol} (id {$vereniging->id}) heeft een onverwachte plaats.";
        }
        if ((string) $vereniging->slug !== $slug) {
            return "De {$rol} (id {$vereniging->id}) heeft een onverwachte slug.";
        }

        return null;
    }

    private function heeftKoppeling(int $verenigingId, int $userId): bool
    {
        return DB::table('vereniging_user')
            ->where('vereniging_id', $verenigingId)
            ->where('user_id', $userId)
            ->exists();
    }

    /** @return list<string> */
    private function onverwachteVerwijzingen(int $verenigingId): array
    {
        $gevonden = [];
        foreach (Schema::getTableListing() as $tabel) {
            $naam = str_contains($tabel, '.') ? substr($tabel, strrpos($tabel, '.') + 1) : $tabel;
            if ($naam === 'vereniging_user' || $naam === 'verenigingen') {
                continue;
            }
            if (! Schema::hasColumn($naam, 'vereniging_id')) {
                continue;
            }
            $aantal = (int) DB::table($naam)->where('vereniging_id', $verenigingId)->count();
            if ($aantal > 0) {
                $gevonden[] = $naam.': '.$aantal;
            }
        }

        return $gevonden;
    }

    /**
     * @param  array<string, int>  $counts
     * @param  list<string>  $unexpected
     * @return array{ok: bool, already_done: bool, error: string, counts: array<string, int>, unexpected: list<string>}
     */
    private function fout(string $error, array $counts, array $unexpected = []): array
    {
        return [
            'ok' => false,
            'already_done' => false,
            'error' => $error,
            'counts' => $counts,
            'unexpected' => $unexpected,
        ];
    }
}
