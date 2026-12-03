<?php

declare(strict_types=1);

test('broodkruimel- en knoppenrijstijl staan in de gedeelde site-stylesheet', function () {
    $css = (string) file_get_contents(base_path('resources/css/site.css'));

    expect($css)->toContain('.stektips-breadcrumbs ol')
        ->and($css)->toMatch('/\.stektips-breadcrumbs ol\s*\{[^}]*list-style:\s*none/s')
        ->and($css)->toMatch('/\.stektips-breadcrumbs ol\s*\{[^}]*display:\s*flex/s')
        ->and($css)->toMatch('/\.home-actions\s*\{[^}]*display:\s*flex/s');

    $stektips = (string) file_get_contents(base_path('resources/css/stektips.css'));
    expect($stektips)->not->toMatch('/\.stektips-breadcrumbs\s*\{/');
});
