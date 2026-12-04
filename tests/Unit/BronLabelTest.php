<?php

declare(strict_types=1);

use App\Support\BronLabel;

test('externe plek-link heet altijd «Website van de plek», ook bij een gedeeld overzicht', function () {
    $overzicht = 'https://zadenbibliotheeknederland.nl/locaties/';
    $gedeeld = 'https://example.com/gedeeld';

    expect(BronLabel::WEBSITE)->toBe('Website van de plek')
        ->and(BronLabel::for($overzicht, 'Zadenbibliotheek Aalten'))->toBe('Website van de plek')
        ->and(BronLabel::for($gedeeld, 'Iets', false, [$gedeeld => 3]))->toBe('Website van de plek')
        ->and(BronLabel::for('https://www.plantenasielzeist.nl/', 'Plantenasiel Zeist'))->toBe('Website van de plek')
        ->and(BronLabel::for('https://www.volledig-andere-host.nl/pagina', 'Zadenbibliotheek Foo'))->toBe('Website van de plek')
        ->and(BronLabel::for('https://www.plantenasielzeist.nl/', 'X', true))->toBe('Website van de plek');
});

test('interne plek-link heet «Over deze plek»', function () {
    expect(BronLabel::OVER_DEZE_PLEK)->toBe('Over deze plek');
});
