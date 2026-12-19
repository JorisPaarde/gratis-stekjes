<?php

declare(strict_types=1);

/**
 * Publieke SEO-overrides (geen DB nodig). Keys = canonieke slugs.
 *
 * organisaties: seo_title + seo_description voor /organisaties/{slug}
 *   (og:title / og:description volgen via de layout uit dezelfde velden).
 *
 * stad_related_organisatie: interne link vanaf /gratis-planten/{stad}
 *   naar een organisatiepagina (anchor + korte intro).
 */
return [

    'organisaties' => [
        'eetbaargoed' => [
            'seo_title' => 'Eetbaargoed in Vaassen: eetbare planten op afspraak',
        ],
        'plantenasiel-zeist' => [
            'seo_title' => 'Plantenasiel Zeist: tuinplanten brengen en gratis halen',
        ],
        'plantenasiel-houten' => [
            'seo_title' => 'Plantenasiel Houten bij De Krachtfabriek',
        ],
        'plantenasiel-haarlem' => [
            'seo_title' => 'Plantenasiel Haarlem: dinsdagavond in wijkcentrum Alleman',
            'seo_description' => 'Planten en stekjes brengen of ophalen bij Plantenasiel Haarlem, Jan Sluyterslaan 11. Dinsdag 19.00–21.00 uur. Vrijwillige bijdrage, reserveren kan niet.',
        ],
        'plantenasiel-leiden' => [
            'seo_title' => 'Plantenasiel Leiden: vrijdag in Broedplaats Hazewind',
            'seo_description' => 'Planten brengen of ophalen bij Plantenasiel Leiden, Hazewindsteeg 2. Vrijdag 14.00–17.00 uur, elke eerste zaterdag 13.00–16.00. Vrijwillige donatie.',
        ],
        'plantenhuis-utrecht' => [
            'seo_title' => 'Plantenasiel Utrecht: Het Plantenhuis in Bibliotheek Neude',
            'seo_description' => 'Plantenasiel Utrecht (Het Plantenhuis) op Neude 11. Donderdag en vrijdag 11.00–15.00 uur. Kamerplanten brengen of ophalen in de bibliotheek.',
        ],
    ],

    'stad_related_organisatie' => [
        'leiden' => [
            'organisatie_slug' => 'plantenasiel-leiden',
            'anchor' => 'plantenasiel Leiden',
            'intro' => 'Ik ken in Leiden ook een plantenasiel waar je planten kunt brengen of ophalen.',
        ],
        'haarlem' => [
            'organisatie_slug' => 'plantenasiel-haarlem',
            'anchor' => 'plantenasiel Haarlem',
            'intro' => 'In Haarlem kun je terecht bij een plantenasiel voor kamerplanten brengen of ophalen.',
        ],
        'utrecht' => [
            'organisatie_slug' => 'plantenhuis-utrecht',
            'anchor' => 'Het Plantenhuis (Plantenasiel Utrecht): planten brengen of ophalen',
            'intro' => 'Op zoek naar een plantenasiel in Utrecht? Bij Het Plantenhuis kun je kamerplanten brengen of ophalen.',
        ],
    ],

];
