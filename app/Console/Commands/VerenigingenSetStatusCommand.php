<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Vereniging;
use App\Services\VerenigingModeratie;
use App\Services\VerenigingService;
use Illuminate\Console\Command;

/**
 * Zet status van een vereniging (goedgekeurd|verborgen) via dezelfde moderatie-service
 * als /beheer/verenigingen — inclusief automatische mail aan de aanmaker.
 */
class VerenigingenSetStatusCommand extends Command
{
    protected $signature = 'verenigingen:set-status
        {id : Vereniging-id}
        {status : goedgekeurd of verborgen}
        {--reden= : Optionele reden bij verbergen (komt in de mail)}';

    protected $description = 'Keur een vereniging goed of verberg deze (met mail aan aanmaker)';

    public function handle(VerenigingModeratie $moderatie): int
    {
        if (! VerenigingService::beschikbaar()) {
            $this->error('Verenigingen-tabellen ontbreken.');

            return self::FAILURE;
        }

        $id = (int) $this->argument('id');
        $vereniging = Vereniging::query()->find($id);
        if ($vereniging === null) {
            $this->error('Vereniging #'.$id.' niet gevonden.');

            return self::FAILURE;
        }

        $result = $moderatie->setStatus(
            $vereniging,
            (string) $this->argument('status'),
            $this->option('reden') !== null ? (string) $this->option('reden') : null
        );

        if (! $result['ok']) {
            $this->error($result['error'] ?? 'Mislukt.');

            return self::FAILURE;
        }

        $this->info($result['message'] ?? 'Klaar.');
        if (! empty($result['mailed'])) {
            $this->line('Mail aan aanmaker gepland.');
        }

        return self::SUCCESS;
    }
}
