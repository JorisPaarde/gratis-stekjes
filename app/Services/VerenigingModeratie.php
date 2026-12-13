<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Vereniging;
use App\Notifications\VerenigingGoedgekeurd;
use App\Notifications\VerenigingVerborgen;
use App\Notifications\VerenigingVraag;
use App\Support\SafeMail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Goedkeuren, verbergen en vragen stellen bij verenigingen van leden.
 * Eén plek voor status + mail, gebruikt door beheer-UI en Artisan.
 */
final class VerenigingModeratie
{
    public const DEFAULT_VRAAG = 'Hoe heeft deze vereniging met Gratis planten te maken?';

    public const STATUS_ALIASES = [
        'goedgekeurd' => Vereniging::STATUS_APPROVED,
        'approved' => Vereniging::STATUS_APPROVED,
        'verborgen' => Vereniging::STATUS_HIDDEN,
        'hidden' => Vereniging::STATUS_HIDDEN,
    ];

    /**
     * @return array{ok: bool, error?: string, status?: string, mailed?: bool, changed?: bool, message?: string}
     */
    public function setStatus(Vereniging $vereniging, string $statusOfAlias, ?string $reden = null): array
    {
        $status = self::STATUS_ALIASES[$statusOfAlias] ?? $statusOfAlias;
        if (! in_array($status, [Vereniging::STATUS_APPROVED, Vereniging::STATUS_HIDDEN], true)) {
            return ['ok' => false, 'error' => 'Status moet goedgekeurd of verborgen zijn.'];
        }

        $vorige = (string) $vereniging->status;
        if ($vorige === $status) {
            return [
                'ok' => true,
                'changed' => false,
                'mailed' => false,
                'status' => $status,
                'message' => $vereniging->naam.' had deze status al.',
            ];
        }

        $vereniging->update(['status' => $status]);
        $mailed = false;

        if ($status === Vereniging::STATUS_APPROVED) {
            $mailed = $this->mailGoedgekeurdIndienNodig($vereniging);
        }

        if ($status === Vereniging::STATUS_HIDDEN) {
            $mailed = $this->mailVerborgenIndienNodig($vereniging, $reden);
        }

        return [
            'ok' => true,
            'changed' => true,
            'mailed' => $mailed,
            'status' => $status,
            'message' => $vereniging->naam.($status === Vereniging::STATUS_APPROVED
                ? ' staat nu op de site.'
                : ' is verborgen.'),
        ];
    }

    /**
     * @return array{ok: bool, error?: string, mailed?: bool, message?: string}
     */
    public function stelVraag(Vereniging $vereniging, ?string $vraag = null): array
    {
        $tekst = trim((string) ($vraag ?? self::DEFAULT_VRAAG));
        if ($tekst === '') {
            $tekst = self::DEFAULT_VRAAG;
        }
        if (mb_strlen($tekst) > 1000) {
            return ['ok' => false, 'error' => 'Houd de vraag onder de 1000 tekens.'];
        }

        $maker = $vereniging->maker;
        if ($maker === null || ! filled($maker->email)) {
            return ['ok' => false, 'error' => 'Deze vereniging heeft geen aanmaker met e-mailadres.'];
        }

        if (! SafeMail::notify($maker, new VerenigingVraag($vereniging, $tekst))) {
            return ['ok' => false, 'error' => 'De vraagmail kon niet worden gepland.'];
        }

        $vereniging->forceFill([
            'vraag_tekst' => $tekst,
            'vraag_mailed_at' => now(),
        ])->save();

        return [
            'ok' => true,
            'mailed' => true,
            'message' => 'Vraag verstuurd aan de aanmaker van '.$vereniging->naam.'.',
        ];
    }

    /**
     * Payload voor cron/bot: alle pending aanmeldingen.
     *
     * @return array{count: int, items: list<array<string, mixed>>}
     */
    public function pendingPayload(): array
    {
        if (! VerenigingService::beschikbaar()) {
            return ['count' => 0, 'items' => []];
        }

        $items = Vereniging::query()
            ->with('maker:id,name,email')
            ->where('status', Vereniging::STATUS_PENDING)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(fn (Vereniging $v): array => $this->pendingItem($v))
            ->values()
            ->all();

        return ['count' => count($items), 'items' => $items];
    }

    /**
     * POST alleen bij count > 0 én geconfigureerde URL. Anders stil exit.
     *
     * @param  array{count: int, items: list<array<string, mixed>>}  $payload
     * @return array{sent: bool, skipped?: string, status?: int, error?: string}
     */
    public function notifyPendingWebhook(array $payload): array
    {
        $count = (int) ($payload['count'] ?? 0);
        if ($count === 0) {
            return ['sent' => false, 'skipped' => 'geen_pending'];
        }

        $url = trim((string) config('stekjes.verenigingen_pending_webhook_url', ''));
        if ($url === '') {
            return ['sent' => false, 'skipped' => 'geen_url'];
        }

        $headers = ['Accept' => 'application/json'];
        $secret = trim((string) config('stekjes.verenigingen_pending_webhook_secret', ''));
        if ($secret !== '') {
            $headers['X-Webhook-Secret'] = $secret;
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders($headers)
                ->asJson()
                ->post($url, $payload);

            if (! $response->successful()) {
                return [
                    'sent' => false,
                    'status' => $response->status(),
                    'error' => 'Webhook antwoordde met HTTP '.$response->status(),
                ];
            }

            return ['sent' => true, 'status' => $response->status()];
        } catch (Throwable $e) {
            Log::warning('verenigingen pending webhook mislukt: '.SafeMail::safeSummary($e));

            return ['sent' => false, 'error' => 'Webhook-call mislukt.'];
        }
    }

    private function mailGoedgekeurdIndienNodig(Vereniging $vereniging): bool
    {
        if ($vereniging->approval_mailed_at !== null || $vereniging->created_by === null) {
            return false;
        }

        $maker = $vereniging->maker;
        if ($maker === null || ! filled($maker->email)) {
            return false;
        }

        if (! SafeMail::notify($maker, new VerenigingGoedgekeurd($vereniging))) {
            return false;
        }

        $vereniging->forceFill(['approval_mailed_at' => now()])->save();

        return true;
    }

    private function mailVerborgenIndienNodig(Vereniging $vereniging, ?string $reden): bool
    {
        if ($vereniging->created_by === null) {
            return false;
        }

        $maker = $vereniging->maker;
        if ($maker === null || ! filled($maker->email)) {
            return false;
        }

        $reden = trim((string) $reden);
        if ($reden === '') {
            $reden = null;
        } elseif (mb_strlen($reden) > 1000) {
            $reden = mb_substr($reden, 0, 1000);
        }

        return SafeMail::notify($maker, new VerenigingVerborgen($vereniging, $reden));
    }

    /** @return array<string, mixed> */
    private function pendingItem(Vereniging $v): array
    {
        $maker = $v->maker;
        $vraag = null;
        if ($v->vraag_mailed_at !== null || filled($v->vraag_tekst)) {
            $vraag = [
                'tekst' => $v->vraag_tekst,
                'verstuurd_op' => optional($v->vraag_mailed_at)?->toIso8601String(),
            ];
        }

        return [
            'id' => (int) $v->id,
            'naam' => (string) $v->naam,
            'plaats' => (string) $v->plaats,
            'type' => (string) $v->type,
            'type_label' => $v->typeLabel(),
            'website' => null,
            'url' => null,
            'omschrijving' => null,
            'aanmaker' => $maker === null ? null : [
                'id' => (int) $maker->id,
                'naam' => (string) $maker->name,
                'email' => (string) $maker->email,
            ],
            'aangemaakt_op' => optional($v->created_at)?->toIso8601String(),
            'vraag' => $vraag,
        ];
    }
}
