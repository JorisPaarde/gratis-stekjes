<?php

declare(strict_types=1);

test('stektips-filter canonicaliseert naar de hub zonder query', function () {
    config(['app.url' => 'https://gratisplanten.nl']);

    $html = $this->get('/stektips?categorie=stekken')->assertOk()->getContent();

    expect($html)->toContain('rel="canonical" href="'.route('stektips.index').'"')
        ->and($html)->not->toContain('categorie=stekken');
});

test('hub en vermeerderen linken met ankers {soort} stekken', function () {
    $slugs = ['hortensia', 'monstera', 'laurier', 'salie', 'klimop', 'scindapsus', 'anthurium', 'zwarte-vlier'];

    $hub = $this->get(route('stektips.index'))->assertOk()->getContent();
    $vermeerderen = $this->get(route('vermeerderen'))->assertOk()->getContent();

    foreach ($slugs as $slug) {
        $url = route('stektips.show', ['slug' => $slug]);
        expect($hub)->toContain('href="'.$url.'"')
            ->and($vermeerderen)->toContain('href="'.$url.'"');
    }

    expect($hub)->toContain('>Hortensia stekken</')
        ->and($hub)->toContain('>Salie (salvia) stekken</')
        ->and($hub)->toContain('>stekpoeder</a>')
        ->and($hub)->toContain('>bladstek</a>')
        ->and($vermeerderen)->toContain('>hortensia stekken</a>')
        ->and($vermeerderen)->toContain('>vlier stekken</a>')
        ->and($vermeerderen)->toContain('>zwarte vlier stekken</a>');
});

test('soortpagina’s hebben soortspecifieke intro en salie noemt salvia', function () {
    $html = $this->get(route('stektips.show', ['slug' => 'salie']))
        ->assertOk()
        ->assertSee('Salie (salvia) stekken: zo doe je het', false)
        ->getContent();

    expect($html)->toContain('salvia')
        ->and($html)->toContain('Salvia officinalis')
        ->and($html)->toContain('Salie (salvia, Salvia officinalis) stekken:')
        ->and($html)->not->toContain('Salie (salvia) (Salvia officinalis)');

    $vlier = $this->get(route('stektips.show', ['slug' => 'zwarte-vlier']))
        ->assertOk()
        ->getContent();

    expect($vlier)->toContain('vlier stekken')
        ->and($vlier)->toContain('vlierbes stekken')
        ->and($vlier)->toContain('Zwarte vlier (vlierbes, Sambucus nigra) stekken');
});

test('seo_naam met haakjes krijgt latijn in dezelfde haakjes, niet dubbel', function () {
    $cases = [
        'salie' => 'Salie (salvia, Salvia officinalis) stekken:',
        'rode-bes' => 'Rode bes (aalbes, Ribes rubrum) stekken:',
    ];
    foreach ($cases as $slug => $needle) {
        $html = $this->get(route('stektips.show', ['slug' => $slug]))->assertOk()->getContent();
        expect($html)->toContain($needle)
            ->and($html)->not->toMatch('/\([^)]+\)\s*\(/');
    }
});

test('aanbod, home en gratis-planten hebben gescheiden focus', function () {
    $aanbod = $this->get(route('aanbod'))->assertOk()->getContent();
    expect($aanbod)->toContain('Gratis zaden, planten en stekjes ophalen')
        ->and($aanbod)->toContain('Haal gratis zaden, planten en stekjes op')
        ->and($aanbod)->toContain('zadenbibliotheken')
        ->and($aanbod)->toContain('Opsturen gebeurt niet: je haalt het zelf op.')
        ->and($aanbod)->not->toContain('Versturen doen we niet');

    $home = $this->get(route('home'))->assertOk()->getContent();
    expect($home)->toContain('>Gratis planten ophalen in jouw stad</a>')
        ->and($home)->toContain('Gratis planten: vind een plant of stekje in je buurt');

    $gp = $this->get(route('gratis-planten.index'))->assertOk()->getContent();
    expect($gp)->toContain('ophalen of afhalen per stad')
        ->and($gp)->toContain('tweedehands tuinplanten');
});

test('stekpoeder en bladstek hebben aangescherpte title, H1 en meta', function () {
    $stekpoeder = $this->get(route('stektips.artikel', ['slug' => 'stekpoeder']))
        ->assertOk()
        ->assertSee('Stekpoeder: gebruiken, zelf maken en alternatieven', false)
        ->assertSee('Stekpoeder gebruiken', false)
        ->assertSee('Stekpoeder zelf maken', false)
        ->getContent();

    expect($stekpoeder)->toContain('Stekpoeder maken of gebruiken? Werking en alternatieven')
        ->and($stekpoeder)->toContain('Lees wat wilgenwater wel en niet doet');

    $bladstek = $this->get(route('stektips.artikel', ['slug' => 'bladstek']))
        ->assertOk()
        ->assertSee('Bladstek: zo stek je uit één blad', false)
        ->getContent();

    expect($bladstek)->toContain('Bladstek: zo stek je kamerplanten uit één blad')
        ->and($bladstek)->toContain('Veelgemaakte fouten');
});
