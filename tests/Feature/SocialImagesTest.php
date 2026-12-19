<?php

declare(strict_types=1);

use App\Support\SocialImage;

it('renders the correct large social card for each public page type', function (string $path, string $image) {
    config(['app.url' => 'https://gratisplanten.nl']);
    $html = $this->get($path)->assertOk()->getContent();
    $url = 'https://gratisplanten.nl/assets/og/'.$image.'.jpg';
    expect($html)->toContain('property="og:image" content="'.$url.'"')
        ->and($html)->toContain('name="twitter:image" content="'.$url.'"')
        ->and($html)->toContain('name="twitter:card" content="summary_large_image"')
        ->and($html)->toContain('property="og:image:width" content="1200"')
        ->and($html)->toContain('property="og:image:height" content="630"')
        ->and($html)->toContain('property="og:image:alt" content="');
})->with([
    ['/', 'home'],
    ['/deelplekken?type=plantenasiel', 'deelplekken'],
    ['/gratis-planten', 'gratis-planten'],
    ['/gratis-planten/utrecht', 'stad/utrecht'],
    ['/stektips', 'stektips'],
    ['/stektips/jostabes', 'soort/jostabes'],
    ['/stektips/artikel/stekken', 'artikel/stekken'],
    ['/organisaties/velt', 'organisatie/velt'],
    ['/organisaties/plantenasiel-haarlem', 'organisatie/plantenasiel-haarlem'],
    ['/aanbod', 'aanbod'],
    ['/initiatieven', 'initiatieven'],
    ['/vermeerderen', 'vermeerderen'],
    ['/hulpmiddelen', 'hulpmiddelen'],
    ['/agenda', 'agenda'],
    ['/struikroven', 'initiatief/struikroven'],
    ['/stekchallenge', 'initiatief/stekchallenge'],
    ['/over', 'standaard'],
]);

it('uses the social image in existing page schemas without duplicating scripts', function (string $path) {
    config(['app.url' => 'https://gratisplanten.nl']);
    $html = $this->get($path)->assertOk()->getContent();
    preg_match('/property="og:image" content="([^"]+)"/', $html, $meta);
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $scripts);
    expect($scripts[1])->toHaveCount(1);
    $schema = json_decode($scripts[1][0], true, 512, JSON_THROW_ON_ERROR);
    $nodes = $schema['@graph'] ?? [$schema];
    $illustrated = array_filter($nodes, fn (array $node) => isset($node['image']));
    expect($illustrated)->not->toBeEmpty();
    foreach ($illustrated as $node) {
        expect($node['image'])->toBe(html_entity_decode($meta[1]));
    }
})->with(['/', '/deelplekken', '/stektips', '/stektips/artikel/stekken', '/gratis-planten/utrecht', '/struikroven']);

it('respects explicit overrides and falls back to large images for missing cards or icons', function () {
    config(['app.url' => 'http://gratisplanten.nl']);
    expect(SocialImage::resolve('/gratis-planten/utrecht', '/assets/og/aanbod.jpg')['path'])->toBe('/assets/og/aanbod.jpg')
        ->and(SocialImage::resolve('/gratis-planten/utrecht', '/missing.jpg')['path'])->toBe('/assets/og/stad/utrecht.jpg')
        ->and(SocialImage::resolve('/gratis-planten/nieuwe-stad')['path'])->toBe('/assets/og/gratis-planten.jpg')
        ->and(SocialImage::resolve('/organisaties/nieuwe-club')['path'])->toBe('/assets/og/organisaties.jpg')
        ->and(SocialImage::resolve('/stektips/nieuwe-soort')['path'])->toBe('/assets/og/stektips.jpg')
        ->and(SocialImage::resolve('/onbekend', '/assets/icons/icon-192.png')['path'])->toBe('/assets/og/standaard.jpg')
        ->and(SocialImage::resolve('/onbekend')['url'])->toStartWith('https://');
});

it('ships an image for every generated route with the required dimensions and byte limit', function () {
    $manifest = json_decode(file_get_contents(public_path('assets/og/manifest.json')), true, 512, JSON_THROW_ON_ERROR);
    foreach ($manifest as $route => $card) {
        $path = public_path(ltrim($card['path'], '/'));
        expect(is_file($path))->toBeTrue($route);
        $size = getimagesize($path);
        expect([$size[0], $size[1]])->toBe([1200, 630])
            ->and(filesize($path))->toBeLessThan(300000);
    }
});

it('keeps the generated manifest in step with source content', function () {
    $manifest = json_decode(file_get_contents(public_path('assets/og/manifest.json')), true, 512, JSON_THROW_ON_ERROR);
    foreach (json_decode(file_get_contents(base_path('data/organisaties.json')), true)['organisaties'] as $org) {
        expect($manifest)->toHaveKey('/organisaties/'.$org['slug']);
        if (! empty($org['initiatief']['slug'])) {
            expect($manifest)->toHaveKey('/'.$org['initiatief']['slug']);
        }
    }
    foreach (glob(base_path('soorten/*.json')) as $file) {
        $species = json_decode(file_get_contents($file), true);
        if (! empty($species['slug']) && ! empty($species['naam'])) {
            expect($manifest)->toHaveKey('/stektips/'.$species['slug']);
        }
    }
    foreach (glob(base_path('data/kennisbank/*.json')) as $file) {
        $article = json_decode(file_get_contents($file), true);
        if (! empty($article['titel'])) {
            expect($manifest)->toHaveKey('/stektips/artikel/'.basename($file, '.json'));
        }
    }
});
