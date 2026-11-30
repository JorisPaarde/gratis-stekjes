<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\SamenvoegenGroeiBloeiNop;
use Illuminate\Console\Command;

/**
 * Eenmalige samenvoeging Groei & Bloei id 7 (Noordoostpolder) → id 6 (Emmeloord).
 * Standaard dry-run; schrijven alleen met --apply. Idempotent. Geen mail, geen PII.
 */
class SamenvoegenVerenigingNopEmmeloord extends Command
{
    protected $signature = 'gp:samenvoegen-vereniging-nop-emmeloord
        {--apply : Voer de samenvoeging uit (zonder deze vlag alleen dry-run)}';

    protected $description = 'Voeg Groei & Bloei Noordoostpolder/Urk id 7 samen met id 6 (idempotent)';

    public function handle(SamenvoegenGroeiBloeiNop $samenvoegen): int
    {
        $apply = (bool) $this->option('apply');

        $this->info($apply
            ? 'Schrijven: koppelingen gaan naar id '.SamenvoegenGroeiBloeiNop::DOEL_ID.', daarna verdwijnt id '.SamenvoegenGroeiBloeiNop::BRON_ID.'.'
            : 'Dry-run: er wordt niets opgeslagen.');
        $this->line('Bron: id '.SamenvoegenGroeiBloeiNop::BRON_ID.' ('.SamenvoegenGroeiBloeiNop::BRON_PLAATS.', slug '.SamenvoegenGroeiBloeiNop::BRON_SLUG.').');
        $this->line('Doel: id '.SamenvoegenGroeiBloeiNop::DOEL_ID.' ('.SamenvoegenGroeiBloeiNop::DOEL_PLAATS.', slug '.SamenvoegenGroeiBloeiNop::DOEL_SLUG.').');
        $this->line('Lid '.SamenvoegenGroeiBloeiNop::LID_ID.' moet aan id '.SamenvoegenGroeiBloeiNop::DOEL_ID.' gekoppeld blijven.');

        $plan = $samenvoegen->plan();
        $this->printPlan($plan);

        if (! $plan['ok']) {
            $this->error($plan['error'] ?? 'Onverwachte situatie; er is niets gewijzigd.');

            return self::FAILURE;
        }

        if ($plan['already_done']) {
            $this->info('Al samengevoegd: id '.SamenvoegenGroeiBloeiNop::BRON_ID.' bestaat niet meer; lid '.SamenvoegenGroeiBloeiNop::LID_ID.' hangt aan id '.SamenvoegenGroeiBloeiNop::DOEL_ID.'.');

            return self::SUCCESS;
        }

        if (! $apply) {
            $this->info('Dry-run klaar. Niets is gewijzigd.');

            return self::SUCCESS;
        }

        $uitkomst = $samenvoegen->apply($plan);
        if (! $uitkomst['ok']) {
            $this->error($uitkomst['error'] ?? 'Samenvoegen mislukt; er is niets vastgelegd.');

            return self::FAILURE;
        }

        $this->info('Samenvoegen afgerond: id '.SamenvoegenGroeiBloeiNop::BRON_ID.' is verwijderd, lid '.SamenvoegenGroeiBloeiNop::LID_ID.' hangt aan id '.SamenvoegenGroeiBloeiNop::DOEL_ID.'.');

        return self::SUCCESS;
    }

    /**
     * @param  array{ok: bool, already_done: bool, error?: string, counts: array<string, int>, unexpected: list<string>}  $plan
     */
    private function printPlan(array $plan): void
    {
        $this->newLine();
        $this->info('Aantallen:');
        foreach ($plan['counts'] as $key => $waarde) {
            $this->line('  '.$key.': '.$waarde);
        }
        if ($plan['unexpected'] !== []) {
            $this->newLine();
            $this->warn('Onverwachte verwijzingen:');
            foreach ($plan['unexpected'] as $regel) {
                $this->line('  '.$regel);
            }
        }
    }
}
