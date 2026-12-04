<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Vast label voor de externe link van een plek (bron_url).
 *
 * Elke plek heeft twee vaste linklabels: «Over deze plek» (de infokaart op
 * onze eigen site) en «Website van de plek» (deze externe link). Eerder
 * wisselde het label tussen Website, Meer informatie en Bron; dat klonk
 * hetzelfde en verwarde bezoekers.
 */
final class BronLabel
{
    /** Interne link/knop naar de infokaart van de plek op onze eigen site. */
    public const OVER_DEZE_PLEK = 'Over deze plek';

    /** Externe link naar de website (of bronpagina) van de plek. */
    public const WEBSITE = 'Website van de plek';

    /**
     * De parameters blijven bestaan zodat bestaande aanroepen blijven werken;
     * het label hangt niet meer van de URL, naam of soort af.
     *
     * @param  array<string, int>|null  $urlCounts
     */
    public static function for(
        ?string $bronUrl = null,
        string $naam = '',
        bool $evenement = false,
        ?array $urlCounts = null,
    ): string {
        return self::WEBSITE;
    }
}
