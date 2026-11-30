<?php

declare(strict_types=1);

use App\Support\SeoOverrides;
use App\Support\SeoTitle;

test('plantenasiel Haarlem en Leiden hebben SEO title en meta uit config', function () {
    $cases = [
        'plantenasiel-haarlem' => [
            'title' => 'Plantenasiel Haarlem: dinsdagavond in wijkcentrum Alleman',
            'meta' => 'Planten en stekjes brengen of ophalen bij Plantenasiel Haarlem, Jan Sluyterslaan 11. Dinsdag 19.00–21.00 uur. Vrijwillige bijdrage, reserveren kan niet.',
            'h1' => 'Plantenasiel Haarlem',
            'onder_h1' => 'Jan Sluyterslaan 11 (wijkcentrum Alleman), Haarlem. Dinsdag 19.00–21.00 uur.',
        ],
        'plantenasiel-leiden' => [
            'title' => 'Plantenasiel Leiden: vrijdag in Broedplaats Hazewind',
            'meta' => 'Planten brengen of ophalen bij Plantenasiel Leiden, Hazewindsteeg 2. Vrijdag 14.00–17.00 uur, elke eerste zaterdag 13.00–16.00. Vrijwillige donatie.',
            'h1' => 'Plantenasiel Leiden',
            'onder_h1' => 'Hazewindsteeg 2 (Broedplaats Hazewind), Leiden. Vrijdag 14.00–17.00 uur; elke eerste zaterdag van de maand 13.00–16.00 uur.',
        ],
    ];

    foreach ($cases as $slug => $expected) {
        expect(mb_strlen($expected['meta']))->toBeGreaterThanOrEqual(140)
            ->and(mb_strlen($expected['meta']))->toBeLessThanOrEqual(160);

        $html = $this->get(route('organisaties.show', ['slug' => $slug]))
            ->assertOk()
            ->assertSee('<h1 class="page-title">'.$expected['h1'].'</h1>', false)
            ->assertSee($expected['onder_h1'], false)
            ->getContent();

        $documentTitle = SeoTitle::document($expected['title']);
        expect($html)->toContain('<title>'.e($documentTitle).'</title>')
            ->and($html)->toContain('<meta name="description" content="'.e($expected['meta']).'"')
            ->and($html)->toContain('property="og:title" content="'.e($documentTitle).'"')
            ->and($html)->toContain('property="og:description" content="'.e($expected['meta']).'"');
    }
});

test('Leiden-, Haarlem- en Utrecht-stadspagina linken naar plantenasiel-organisatie', function () {
    $cases = [
        'leiden' => [
            'org_slug' => 'plantenasiel-leiden',
            'anchor' => 'plantenasiel Leiden',
            'intro' => 'Ik ken in Leiden ook een plantenasiel waar je planten kunt brengen of ophalen.',
        ],
        'haarlem' => [
            'org_slug' => 'plantenasiel-haarlem',
            'anchor' => 'plantenasiel Haarlem',
            'intro' => 'In Haarlem kun je terecht bij een plantenasiel voor kamerplanten brengen of ophalen.',
        ],
        'utrecht' => [
            'org_slug' => 'plantenhuis-utrecht',
            'anchor' => 'Het Plantenhuis (Plantenasiel Utrecht): planten brengen of ophalen',
            'intro' => 'Op zoek naar een plantenasiel in Utrecht? Bij Het Plantenhuis kun je kamerplanten brengen of ophalen.',
        ],
    ];

    foreach ($cases as $stad => $expected) {
        $orgUrl = route('organisaties.show', ['slug' => $expected['org_slug']]);

        $this->get(route('gratis-planten.show', ['stad' => $stad]))
            ->assertOk()
            ->assertSee('class="gp-related-org"', false)
            ->assertSee($expected['intro'], false)
            ->assertSee($expected['anchor'], false)
            ->assertSee('href="'.$orgUrl.'"', false)
            ->assertDontSee('name="robots" content="noindex', false);
    }
});

test('SeoOverrides leest slug-keyed config zonder DB', function () {
    expect(SeoOverrides::organisatieTitle('plantenasiel-haarlem', 'fallback'))
        ->toBe('Plantenasiel Haarlem: dinsdagavond in wijkcentrum Alleman')
        ->and(SeoOverrides::organisatieTitle('onbekend-slug', 'fallback'))->toBe('fallback');

    $leiden = SeoOverrides::stadRelatedOrganisatie('leiden');
    expect($leiden)->not->toBeNull()
        ->and($leiden['organisatie_slug'])->toBe('plantenasiel-leiden')
        ->and(SeoOverrides::stadRelatedOrganisatie('haarlem')['organisatie_slug'])->toBe('plantenasiel-haarlem')
        ->and(SeoOverrides::stadRelatedOrganisatie('amsterdam'))->toBeNull();
});
