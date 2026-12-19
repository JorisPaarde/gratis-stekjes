<?php

declare(strict_types=1);

use App\Support\SeoTitle;
use Database\Seeders\DeelplekkenSeeder;

test('gratis-tuinplanten geeft 200 met title, canonical, schema en sitemap', function () {
    $title = 'Gratis tuinplanten, vaste planten en struiken';
    $html = $this->get(route('gratis-tuinplanten'))
        ->assertOk()
        ->assertSee('<h1 class="page-title">Gratis tuinplanten, vaste planten en struiken</h1>', false)
        ->assertSee(route('organisaties.show', ['slug' => 'plantenasiel-zeist']), false)
        ->assertSee(route('struikroven'), false)
        ->assertSee(route('aanbod'), false)
        ->assertSee(route('gratis-planten.index'), false)
        ->assertSee(route('stektips.show', ['slug' => 'hosta']), false)
        ->assertSee('rel="canonical"', false)
        ->assertSee('"@type":"WebPage"', false)
        ->getContent();

    expect($html)->toContain('<title>'.e(SeoTitle::document($title)).'</title>');

    $xml = $this->get(route('sitemap'))->assertOk()->getContent();
    expect($xml)->toContain(route('gratis-tuinplanten'));
});

test('gratis-zaden telt zadenbibliotheken dynamisch en staat in sitemap', function () {
    $aantal = 0;
    foreach (json_decode((string) file_get_contents(base_path('data/deelplekken.json')), true)['plekken'] as $plek) {
        if (($plek['type'] ?? '') === 'zaadbibliotheek') {
            $aantal++;
        }
    }
    expect($aantal)->toBeGreaterThan(0);

    $html = $this->get(route('gratis-zaden'))
        ->assertOk()
        ->assertSee('<h1 class="page-title">Gratis zaden ophalen</h1>', false)
        ->assertSee((string) $aantal, false)
        ->assertSee(route('deelplekken', ['type' => 'zaadbibliotheek']), false)
        ->assertSee(route('aanbod'), false)
        ->assertSee(route('stektips.artikel', ['slug' => 'zaaien']), false)
        ->assertSee(route('organisaties.show', ['slug' => 'zadenbibliotheek-nederland']), false)
        ->assertSee('Gratis zaden bestellen of laten opsturen gebeurt hier niet', false)
        ->getContent();

    expect($html)->toContain('Gratis zaden ophalen bij zadenbibliotheken');

    $xml = $this->get(route('sitemap'))->assertOk()->getContent();
    expect($xml)->toContain(route('gratis-zaden'));
});

test('home en gratis-planten linken naar tuinplanten- en zadenpagina', function () {
    $home = $this->get('/')->assertOk()->getContent();
    expect($home)->toContain(route('gratis-tuinplanten'))
        ->and($home)->toContain(route('gratis-zaden'));

    $gp = $this->get(route('gratis-planten.index'))->assertOk()->getContent();
    expect($gp)->toContain(route('gratis-tuinplanten'))
        ->and($gp)->toContain(route('gratis-zaden'));

    $footer = $this->get('/')->assertOk()->getContent();
    expect($footer)->toContain('>Gratis tuinplanten</a>')
        ->and($footer)->toContain('>Gratis zaden</a>');
});

test('plantenasiel Utrecht heeft rijke pagina met Plantenasiel Utrecht in title/meta', function () {
    $this->seed(DeelplekkenSeeder::class);

    $html = $this->get(route('organisaties.show', ['slug' => 'plantenhuis-utrecht']))
        ->assertOk()
        ->assertSee('Neude 11 (Bibliotheek Neude), Utrecht. Donderdag en vrijdag 11.00–15.00 uur.', false)
        ->assertSee('Langskomen in Utrecht', false)
        ->assertSee('twee keer naar rechts', false)
        ->assertSee('kamerplanten', false)
        ->getContent();

    expect($html)->toContain('Plantenasiel Utrecht')
        ->and($html)->toContain('<title>'.e(SeoTitle::document('Plantenasiel Utrecht: Het Plantenhuis in Bibliotheek Neude')).'</title>');
});

test('Amersfoort-FAQ noemt geen asiel in de stad en linkt naar Zeist met afstand', function () {
    $html = $this->get(route('gratis-planten.show', ['stad' => 'amersfoort']))
        ->assertOk()
        ->assertSee('Is er een plantenasiel in Amersfoort?', false)
        ->assertSee('Bij mijn weten niet', false)
        ->assertSee('Zeist', false)
        ->assertSee('ongeveer 12 km', false)
        ->assertSee('Houten', false)
        ->assertSee('Utrecht', false)
        ->assertSee(route('organisaties.show', ['slug' => 'plantenasiel-zeist']), false)
        ->getContent();

    expect($html)->not->toContain('/organisaties/plantenasiel-amersfoort');
});

test('anthurium, laurier en bladstek hebben term in title en H1', function () {
    $anthurium = $this->get(route('stektips.show', ['slug' => 'anthurium']))
        ->assertOk()
        ->assertSee('Anthurium (flamingoplant) stekken en scheuren', false)
        ->assertSee('Veelgemaakte fouten', false)
        ->getContent();
    expect($anthurium)->toContain('Anthurium stekken:')
        ->and($anthurium)->toContain('<title>'.e(SeoTitle::document('Anthurium (flamingoplant) stekken: delen met wortels')).'</title>');

    $laurier = $this->get(route('stektips.show', ['slug' => 'laurier']))
        ->assertOk()
        ->assertSee('Laurier stekken: zo doe je het', false)
        ->getContent();
    expect($laurier)->toContain('Laurier stekken:')
        ->and($laurier)->toContain('<title>'.e(SeoTitle::document('Laurier stekken: halfhoutstek met hieltje')).'</title>');

    $bladstek = $this->get(route('stektips.artikel', ['slug' => 'bladstek']))
        ->assertOk()
        ->assertSee('<h1 class="page-title">Bladstek: zo stek je uit één blad</h1>', false)
        ->getContent();
    expect($bladstek)->toContain('Bladstek:');

    $hub = $this->get(route('stektips.index'))->assertOk()->getContent();
    expect($hub)->toContain('>anthurium stekken</a>')
        ->and($hub)->toContain('>laurier stekken</a>')
        ->and($hub)->toContain('>bladstek</a>');
});
