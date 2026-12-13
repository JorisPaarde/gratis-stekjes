<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\VerenigingModeratie;
use Illuminate\Console\Command;

/**
 * Openstaande verenigingsaanmeldingen (pending) voor beheer/bot-routines.
 * --json: {"count":N,"items":[…]}. --notify-webhook: POST alleen bij count > 0.
 */
class VerenigingenPendingCommand extends Command
{
    protected $signature = 'verenigingen:pending
        {--json : Output als JSON {"count":N,"items":[…]}}
        {--notify-webhook : POST pending-payload naar VERENIGINGEN_PENDING_WEBHOOK_URL (alleen bij count > 0)}';

    protected $description = 'Toon openstaande verenigingsaanmeldingen (wacht op controle)';

    public function handle(VerenigingModeratie $moderatie): int
    {
        $payload = $moderatie->pendingPayload();

        if ($this->option('notify-webhook')) {
            $result = $moderatie->notifyPendingWebhook($payload);
            if (! empty($result['error'])) {
                $this->error($result['error']);

                return self::FAILURE;
            }
        }

        if ($this->option('json')) {
            $this->line((string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

            return self::SUCCESS;
        }

        $this->info('Openstaand: '.$payload['count']);
        foreach ($payload['items'] as $item) {
            $maker = $item['aanmaker']['email'] ?? 'geen aanmaker';
            $vraag = $item['vraag']['tekst'] ?? '';
            $this->line(sprintf(
                '#%d %s (%s) · %s · aanmaker: %s%s',
                $item['id'],
                $item['naam'],
                $item['plaats'],
                $item['type_label'],
                $maker,
                $vraag !== '' ? ' · vraag: '.$vraag : ''
            ));
        }

        return self::SUCCESS;
    }
}
