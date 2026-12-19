<?php

/** Dependency-free verification of the resolver, generated assets, schema and actual meta fragment. */
declare(strict_types=1);

$root = dirname(__DIR__);
$baseUrl = 'https://gratisplanten.nl';
function public_path(string $path): string
{
    return dirname(__DIR__).'/public/'.$path;
}
function config(string $key, mixed $default = null): mixed
{
    return $key === 'app.url' ? $GLOBALS['baseUrl'] : $default;
}
require $root.'/app/Support/CanonicalUrl.php';
require $root.'/app/Support/SocialImage.php';

use App\Support\SocialImage;

function check(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}
$manifest = json_decode(file_get_contents(public_path('assets/og/manifest.json')), true, 512, JSON_THROW_ON_ERROR);
$layout = file_get_contents($root.'/resources/views/layouts/site.blade.php');
$metaTemplate = implode("\n", array_filter(explode("\n", $layout), fn ($line) => preg_match('/<meta (property="og:image|name="twitter:(image|card))/', $line)));
// These Blade {{ expressions }} only interpolate the resolver's values. Compile this fragment,
// not the full application: Laravel and its middleware/controllers still require vendor/.
$compiled = preg_replace('/\{\{\s*(.*?)\s*\}\}/', '<?php echo htmlspecialchars((string) ($1), ENT_QUOTES, "UTF-8"); ?>', $metaTemplate);
foreach ($manifest as $route => $card) {
    $socialImage = SocialImage::resolve($route);
    check($socialImage['path'] === $card['path'], 'Wrong image: '.$route);
    $path = public_path(ltrim($socialImage['path'], '/'));
    check([$socialImage['width'], $socialImage['height']] === [1200, 630], 'Wrong dimensions: '.$path);
    check(filesize($path) < 300000, 'File too large: '.$path);
    $ogImage = $socialImage['url'];
    ob_start();
    eval('?>'.$compiled);
    $html = ob_get_clean();
    foreach (['property="og:image" content="'.$ogImage.'"', 'name="twitter:image" content="'.$ogImage.'"', 'name="twitter:card" content="summary_large_image"', 'property="og:image:width" content="1200"', 'property="og:image:height" content="630"'] as $expected) {
        check(str_contains($html, $expected), 'Meta render failed: '.$route.' '.$expected);
    }
    $schema = SocialImage::schema(['@graph' => [
        ['@type' => 'Article', 'author' => ['@type' => 'Organization', 'name' => 'Author']],
        ['@type' => 'HowTo'], ['@type' => 'WebSite'], ['@type' => 'LocalBusiness'],
        ['@type' => 'BreadcrumbList'],
    ]], $ogImage);
    foreach (array_slice($schema['@graph'], 0, 4) as $node) {
        check($node['image'] === $ogImage, 'Schema image mismatch');
    }
    check(! isset($schema['@graph'][0]['author']['image']), 'Unrelated author changed');
    check(! isset($schema['@graph'][4]['image']), 'Breadcrumb changed');
}
foreach ([
    ['/gratis-planten/utrecht', '/assets/og/aanbod.jpg', '/assets/og/aanbod.jpg'],
    ['/gratis-planten/utrecht', '/missing.jpg', '/assets/og/stad/utrecht.jpg'],
    ['/gratis-planten/unknown', '', '/assets/og/gratis-planten.jpg'],
    ['/stektips/unknown', '', '/assets/og/stektips.jpg'],
    ['/stektips/artikel/unknown', '', '/assets/og/stektips.jpg'],
    ['/organisaties/unknown', '', '/assets/og/organisaties.jpg'],
    ['/unknown', '/assets/icons/icon-192.png', '/assets/og/standaard.jpg'],
    ['/unknown', '', '/assets/og/standaard.jpg'],
] as [$route, $explicit, $expected]) {
    check(SocialImage::resolve($route, $explicit)['path'] === $expected, 'Fallback failed: '.$route);
}
$baseUrl = 'http://gratisplanten.nl';
check(str_starts_with(SocialImage::resolve('/unknown')['url'], 'https://'), 'HTTP URL leaked');
check(SocialImage::resolve('/unknown', 'https://example.com/card.png')['url'] === 'https://example.com/card.png', 'Absolute override failed');
check(substr_count($layout, 'application/ld+json') === 1, 'Duplicate layout schema');
check(! str_contains(file_get_contents($root.'/resources/views/pages/initiatief.blade.php'), 'application/ld+json'), 'Duplicate initiative schema');
echo count($manifest)." routes: images, meta fragment and schema verified; fallback/HTTPS checks passed.\n";
