<?php

declare(strict_types=1);

test('stekken-artikel toont kaarten, kalender, stappen, vergelijking, soorten en video-facades', function () {
    $html = $this->get(route('stektips.artikel', ['slug' => 'stekken']))->assertOk()->getContent();

    expect($html)->toContain('class="kb-kaarten"')
        ->and($html)->toContain('class="kb-kalender"')
        ->and($html)->toContain('class="kb-stappen"')
        ->and($html)->toContain('class="kb-vergelijk"')
        ->and($html)->toContain('class="kb-soorten"')
        ->and($html)->toContain('data-video-id="1ve5eEls-cg"')
        ->and($html)->toContain('class="kb-inhoud"')
        ->and($html)->toContain('class="kb-kinderen"');

    // Geen iframe vooraf: YouTube laadt pas na klik.
    expect($html)->not->toContain('<iframe');
});

test('snoeien-artikel toont nieuw/oud hout, snoeikalender per maand met «nu» en video\'s', function () {
    $html = $this->get(route('stektips.artikel', ['slug' => 'snoeien']))->assertOk()->getContent();
    expect($html)->toContain('Bloeit op nieuw hout')
        ->and($html)->toContain('class="kb-maanden"')
        ->and(preg_match_all('/<li class="kb-maand( is-nu)?"/', $html))->toBe(12)
        ->and($html)->toContain('kb-nu-label')
        ->and($html)->toContain('data-video-id="DDDNKRT0mvY"');
});

test('stekken- en snoeien-artikelen hebben echte foto\'s, geen ytimg, en bestaande SVG-plekken', function () {
    $stekken = $this->get(route('stektips.artikel', ['slug' => 'stekken']))->assertOk()->getContent();
    $snoeien = $this->get(route('stektips.artikel', ['slug' => 'snoeien']))->assertOk()->getContent();

    expect($stekken)->toContain('assets/images/artikelen/s01-')
        ->and($stekken)->toContain('Vensterbank met een rij glazen potjes waarin stekjes wortelen')
        ->and($stekken)->toContain('assets/images/artikelen/v1-')
        ->and($stekken)->toContain('illu--winterhout')
        ->and($stekken)->toContain('illu--afleggen')
        ->and($stekken)->toContain('Foto’s: ')
        ->and($stekken)->toContain('/ Unsplash')
        ->and($stekken)->not->toContain('ytimg')
        ->and($stekken)->not->toContain('i.ytimg.com');

    expect($snoeien)->toContain('assets/images/artikelen/n01-')
        ->and($snoeien)->toContain('Snoeischaar knipt een groene scheut boven een knop')
        ->and($snoeien)->toContain('assets/images/artikelen/v5-')
        ->and($snoeien)->toContain('illu--snoeisnede')
        ->and($snoeien)->toContain('Foto’s: ')
        ->and($snoeien)->not->toContain('ytimg');

    // Alle img/source-URL’s van artikel-foto’s bestaan op schijf.
    preg_match_all('#(?:src|srcset)="([^"]*assets/images/artikelen/[^"\s]+)#', $stekken.$snoeien, $matches);
    expect($matches[1])->not->toBeEmpty();
    foreach ($matches[1] as $url) {
        $path = public_path(ltrim(parse_url($url, PHP_URL_PATH) ?? '', '/'));
        // srcset entries can be absolute asset URLs; strip to path after /assets/
        if (! is_file($path)) {
            if (preg_match('#(assets/images/artikelen/[^"\s]+)#', $url, $m)) {
                $path = public_path($m[1]);
            }
        }
        expect(is_file($path))->toBeTrue("Ontbreekt: {$url}");
    }
});

test('fruitbomen-enten toont tabel, stapillustraties, FAQ en FAQPage-schema', function () {
    $html = $this->get(route('stektips.artikel', ['slug' => 'fruitbomen-enten']))->assertOk()->getContent();

    expect($html)->toContain('kb-tabel')
        ->and($html)->toContain('kb-stappen--met-tekening')
        ->and($html)->toContain('/assets/images/enten/stappen/plakenten-1.webp')
        ->and($html)->toContain('/assets/images/enten/stappen/engelse-4.webp')
        ->and($html)->toContain('/assets/images/enten/stappen/oculeren-1.webp')
        ->and($html)->toContain('id="veelgestelde-vragen"')
        ->and($html)->toContain('Kan ik appel op wilg enten?')
        ->and($html)->toContain('"@type":"FAQPage"')
        ->and($html)->toContain(route('stektips.artikel', ['slug' => 'onderstammen-per-fruitboom']))
        ->and($html)->toContain(route('vermeerderen'))
        ->and($html)->not->toContain('Tekening volgt');

    expect(preg_match_all('#/assets/images/enten/stappen/[^"\']+\.webp#', $html))->toBe(42);
});

test('onderstammen-artikel toont naslagtabel, boomgrootte-illustratie en zelf kweken', function () {
    $html = $this->get(route('stektips.artikel', ['slug' => 'onderstammen-per-fruitboom']))->assertOk()->getContent();

    expect($html)->toContain('kb-tabel')
        ->and($html)->toContain('Onderstammen zelf kweken')
        ->and($html)->toContain('Appel op meidoorn')
        ->and($html)->toContain('/assets/images/enten/onderstammen-boomgrootte.webp')
        ->and($html)->toContain('M27 (zeer zwak) tot zaailing (sterk)')
        ->and($html)->not->toContain('M9 (zwak) tot zaailing (sterk)')
        ->and($html)->toContain('Zeven appelbomen naast elkaar, van klein naar groot: M27, M9, M26, M7, MM106, MM111/M25 en zaailing, als richtwaarden voor boomgrootte.')
        ->and($html)->toContain('kb-tekening-legenda')
        ->and($html)->toContain('kb-tekening-vergroot')
        ->and($html)->toContain('Bekijk groot')
        ->and($html)->toContain('zeer zwak ≈ 30%')
        ->and($html)->toContain('sterk (maatstaf voor de %)')
        ->and($html)->toContain(route('stektips.artikel', ['slug' => 'fruitbomen-enten']))
        ->and($html)->toContain(route('vermeerderen'))
        ->and($html)->toContain('table-scroll');

    expect(preg_match(
        '#<a class="kb-tekening-vergroot" href="/assets/images/enten/onderstammen-boomgrootte\.webp"[^>]*target="_blank"#',
        $html
    ))->toBe(1);
});

test('CSP staat alleen youtube-nocookie als frame toe', function () {
    $csp = $this->get(route('stektips.artikel', ['slug' => 'stekken']))->headers->get('Content-Security-Policy');
    expect($csp)->toContain('frame-src https://www.youtube-nocookie.com')
        ->and($csp)->not->toContain('frame-src *')
        ->and($csp)->not->toContain('ytimg');
});

test('privacy vermeldt video\'s', function () {
    $this->get(route('privacy'))->assertOk()->assertSee('youtube-nocookie.com', false);
});

test('entpagina\'s zijn scanbaar: samenvatting, feiten, uitklappers en tabel als kaarten', function () {
    $enten = $this->get(route('stektips.artikel', ['slug' => 'fruitbomen-enten']))->assertOk()->getContent();

    expect($enten)->toContain('kb-tip-lijst')
        ->and($enten)->toContain('kb-feiten')
        ->and($enten)->toContain('kb-stappen-inklap')
        ->and($enten)->toContain('kb-uitklap--fouten')
        ->and($enten)->toContain('table-scroll--kaarten')
        ->and($enten)->toContain('data-label="Wanneer"')
        ->and($enten)->toContain('href="#engelse-plakenting"')
        ->and($enten)->toContain('kb-inhoud--inklap')
        ->and($enten)->not->toContain('aanschuinen');

    $onderstam = $this->get(route('stektips.artikel', ['slug' => 'onderstammen-per-fruitboom']))->assertOk()->getContent();

    expect($onderstam)->toContain('Welke onderstam past bij mijn fruit?')
        ->and($onderstam)->toContain('Kan het op meidoorn?')
        ->and($onderstam)->toContain('data-label="Geschikte onderstammen"');
});

test('fruitbomen-enten toont de ethyleen-tip en het anker enthout-bewaren op het uitklapblok', function () {
    $html = $this->get(route('stektips.artikel', ['slug' => 'fruitbomen-enten']))->assertOk()->getContent();

    expect($html)->toContain('id="enthout-bewaren"')
        ->and($html)->toContain('verouderingshormoon ethyleen')
        ->and($html)->toContain('koelkast waar ook fruit ligt');
});
