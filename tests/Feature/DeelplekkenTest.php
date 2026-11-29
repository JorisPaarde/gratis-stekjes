<?php

declare(strict_types=1);

use App\Models\Deelplek;
use App\Services\Deelplekken;
use App\Services\StadAanbod;
use App\Support\Geo;
use Database\Seeders\DeelplekkenSeeder;

beforeEach(function () {
    $this->seed(DeelplekkenSeeder::class);
});

test('deelplekken JSON is geldig en bevat genoeg plekken', function () {
    $service = app(Deelplekken::class);
    expect($service->validateJson())->toBe([]);

    $data = $service->loadJson();
    expect(count($data['plekken']))->toBeGreaterThanOrEqual(195);
    expect($data['meta']['geraadpleegd'])->toBe('2026-11-16');
    expect($data['meta']['bronnen'])->not->toBeEmpty();
    expect($data['meta']['niet_opgenomen'])->not->toBeEmpty();
});

test('NL-deelplekkenrijen uit v0.27 blijven ongewijzigd aanwezig', function () {
    $service = app(Deelplekken::class);
    $plekken = $service->loadJson()['plekken'];

    $expected = json_decode(
        (string) file_get_contents(base_path('tests/fixtures/deelplekken-nl-v0.27.json')),
        true
    );
    expect($expected)->toBeArray()->toHaveCount(51);

    $byId = [];
    foreach ($plekken as $row) {
        $byId[(string) $row['id']] = $row;
    }
    foreach ($expected as $row) {
        expect($byId)->toHaveKey($row['id']);
        expect($byId[$row['id']])->toBe($row);
    }

    $be = array_values(array_filter(
        $plekken,
        static fn (array $row): bool => ($row['country'] ?? null) === 'BE'
    ));
    expect(count($be))->toBeGreaterThanOrEqual(37);
    foreach ($be as $row) {
        expect($row['country'] ?? null)->toBe('BE');
        expect(str_starts_with((string) $row['id'], 'be-'))->toBeTrue();
    }
});

test('deelplekkenpagina laadt met intro, bronlink en meldpad', function () {
    $this->get('/deelplekken')
        ->assertOk()
        ->assertSee('Vind een deelplek in de buurt', false)
        ->assertSee('plantenasiel', false)
        ->assertSee('Plantenasiel Zeist — De Boswerf', false)
        ->assertSee('Plantenasiel Haarlem', false)
        ->assertDontSee('Plantaardig Middelburg', false)
        ->assertSee('Website', false)
        ->assertSee('Gecontroleerd op', false)
        ->assertSee('Mis je een plek, of klopt er iets niet?', false)
        ->assertSee('Ken je een plek die hier nog niet staat?', false)
        ->assertSee(route('voor-organisaties.aanmelden'), false)
        ->assertDontSee('Organisatie of plek aanmelden', false)
        ->assertSee('id="deelplekken-kaart"', false)
        ->assertSee('id="veelgestelde-vragen"', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('Wat is een plantenasiel?', false);
});

test('provinciefilter toont alle 12 NL-provincies plus Belgische uit de data', function () {
    $html = $this->get('/deelplekken')->assertOk()->getContent();

    foreach ([
        'Drenthe', 'Flevoland', 'Fryslân', 'Gelderland', 'Groningen', 'Limburg',
        'Noord-Brabant', 'Noord-Holland', 'Overijssel', 'Utrecht', 'Zeeland', 'Zuid-Holland',
    ] as $provincie) {
        expect($html)->toContain('>'.$provincie.'<');
    }

    expect($html)->toContain('>Antwerpen<')
        ->and($html)->toContain('>West-Vlaanderen<')
        ->and($html)->not->toContain('>Friesland<');

    $provincies = app(Deelplekken::class)->provincies();
    expect($provincies)->toContain('Noord-Brabant')
        ->and($provincies)->toContain('Zuid-Holland')
        ->and($provincies)->toContain('Fryslân')
        ->and($provincies)->toContain('Antwerpen');
});

test('deelplekken: type-chips zonder aantallen; bronlink «Website» bij eigen site, anders «Meer informatie»', function () {
    $html = $this->get('/deelplekken')->assertOk()->getContent();

    expect($html)->toMatch('/class="dp-chip[^"]*" href="[^"]*type=zaadbibliotheek">Zadenbibliotheken<\/a>/')
        ->and($html)->toContain('Steeds meer deelplekken in Nederland en België')
        ->and($html)->not->toMatch('/Zadenbibliotheken <span>\d+<\/span>/')
        ->and($html)->not->toMatch('/>\s*\d+\s+plekken\b/');
    // plantenasielzeist.nl/plantenasielen/ is een gedeeld overzicht → «Bron», niet «Website».
    expect($html)->toMatch('/plantenasielzeist\.nl\/plantenasielen\/[^"]*" rel="noopener noreferrer" target="_blank">Bron<\/a>/');
    // Eigen site (naam ≈ host) → «Website».
    expect($html)->toMatch('/plantenasielhaarlem\.nl[^"]*" rel="noopener noreferrer" target="_blank">Website<\/a>/');

    $gefilterd = $this->get('/deelplekken?type=plantenasiel')->assertOk()->getContent();
    expect($gefilterd)->not->toContain('id="veelgestelde-vragen"')
        ->and($gefilterd)->toContain('Toon alles')
        ->and($gefilterd)->toContain('Gevonden deelplekken')
        ->and($gefilterd)->not->toMatch('/\d+\s+plekken gevonden/');
});

test('overzichts-URL heet Bron; eigen URL nooit Website als overzicht; wel Website bij naam-match', function () {
    $html = $this->get(route('deelplekken', ['type' => 'zaadbibliotheek', 'plaats' => 'Aalten']))
        ->assertOk()
        ->getContent();
    expect($html)->toContain('Zadenbibliotheek Aalten')
        ->and($html)->toMatch('/poortvangelre\.nl[^"]*" rel="noopener noreferrer" target="_blank">Meer informatie<\/a>/')
        ->and($html)->not->toMatch('/zadenbibliotheeknederland\.nl\/locaties\/[^"]*">Website</');

    $overzicht = $this->get(route('deelplekken', ['type' => 'zaadbibliotheek', 'plaats' => 'Beilen']))
        ->assertOk()
        ->getContent();
    expect($overzicht)->toContain('Zadenbibliotheek Beilen')
        ->and($overzicht)->toMatch('/zadenbibliotheeknederland\.nl\/locaties\/[^"]*" rel="noopener noreferrer" target="_blank">Bron<\/a>/');

    $api = collect($this->getJson(route('api.deelplekken', ['type' => 'zaadbibliotheek']))->json('items'));
    $aalten = $api->firstWhere('slug', 'aalten-zadenbibliotheek');
    expect($aalten)->not->toBeNull()
        ->and($aalten['bron_url'])->toBe('https://www.poortvangelre.nl/vestigingen-en-openingstijden/detail.11221888.html')
        ->and($aalten['bron_label'])->toBe('Meer informatie');

    $beilen = $api->firstWhere('slug', 'beilen-zadenbibliotheek');
    expect($beilen)->not->toBeNull()
        ->and($beilen['bron_url'])->toBe('https://zadenbibliotheeknederland.nl/locaties/')
        ->and($beilen['bron_label'])->toBe('Bron');

    $klepel = $api->firstWhere('slug', 's-hertogenbosch-zadenbibliotheek-buurthuis-de-klepel');
    expect($klepel)->not->toBeNull()
        ->and($klepel['bron_url'])->toBe('https://www.denboschnoord.nl/organisaties/10154/de-klepel')
        ->and($klepel['bron_label'])->toBe('Meer informatie');

    $gouda = $api->firstWhere('slug', 'gouda-zadenbibliotheek-chocoladefabriek-gouda');
    if ($gouda === null) {
        $gouda = $api->first(fn ($row) => str_contains((string) ($row['naam'] ?? ''), 'Chocoladefabriek'));
    }
    expect($gouda)->not->toBeNull()
        ->and($gouda['bron_label'])->toBe('Website');
});

test('deelplekken filtert op type en provincie', function () {
    $this->get(route('deelplekken', ['type' => 'zaadbibliotheek', 'provincie' => 'Fryslân']))
        ->assertOk()
        ->assertSee('Zadenbibliotheek Dbieb Leeuwarden', false)
        ->assertDontSee('Plantenasiel Zeist', false);

    $this->get(route('deelplekken', ['plaats' => 'Zeist']))
        ->assertOk()
        ->assertSee('Plantenasiel Zeist — De Boswerf', false)
        ->assertDontSee('Zadenbibliotheek Dbieb Leeuwarden', false);
});

test('deelplekken API toont bron_url en afgeronde coördinaten', function () {
    $response = $this->getJson(route('api.deelplekken'))
        ->assertOk();

    $deelplekken = collect($response->json('items'))->where('soort', 'deelplek')->values();
    expect($deelplekken->count())->toBeGreaterThanOrEqual(195);
    expect($deelplekken->first()['kind'] ?? null)->toBe('deelplek');

    $zeist = $deelplekken->firstWhere('naam', 'Plantenasiel Zeist — De Boswerf');
    expect($zeist)->not->toBeNull();
    expect($zeist['bron_url'])->toContain('plantenasielzeist.nl');
    expect($zeist['lat'])->toBe(Geo::roundCoord(52.084342));
    expect($zeist['lng'])->toBe(Geo::roundCoord(5.261313));

    $be = $deelplekken->firstWhere('slug', 'be-brussel-muntpunt-zadenbib');
    expect($be)->not->toBeNull();
    expect($be['country'])->toBe('BE');
});

test('deelplekken API filtert en weigert onbekend type', function () {
    $this->getJson(route('api.deelplekken', ['type' => 'plantenbieb']))
        ->assertOk()
        ->assertJsonFragment(['type' => 'plantenbieb']);

    $items = $this->getJson(route('api.deelplekken', ['type' => 'plantenbieb']))->json('items');
    expect(collect($items)->pluck('type')->unique()->all())->toBe(['plantenbieb']);

    $this->getJson(route('api.deelplekken', ['type' => 'onzin']))
        ->assertStatus(400)
        ->assertJsonPath('error', 'Onbekend type.');
});

test('sitemap, nav en homepage linken naar deelplekken', function () {
    $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
    expect($xml)->toContain('/deelplekken');

    $this->get('/')
        ->assertOk()
        ->assertSee('Hier kun je nu al terecht', false)
        ->assertSee(route('deelplekken', ['type' => 'zaadbibliotheek']), false)
        ->assertSee(route('deelplekken'), false);

    $this->get(route('aanbod'))
        ->assertOk()
        ->assertSee('api_deelplekken', false)
        ->assertSee('Zadenbibliotheek', false);
});

test('seeder vult deelplekken uit JSON met NL-default en BE-country', function () {
    $total = count(app(Deelplekken::class)->loadJson()['plekken']);
    expect(Deelplek::query()->count())->toBe($total);
    expect(Deelplek::query()->where('slug', 'haarlem-plantenasiel')->exists())->toBeTrue();

    $haarlem = Deelplek::query()->where('slug', 'haarlem-plantenasiel')->first();
    expect($haarlem)->not->toBeNull();
    expect($haarlem->country)->toBe('NL');
    // Opnieuw zichtbaar: alleen vrijwillige bijdrage (FAQ: dat mag bij plantenasiels).
    expect($haarlem->visible)->toBeTrue();

    $be = Deelplek::query()->where('slug', 'be-londerzeel-zadenbib')->first();
    expect($be)->not->toBeNull();
    expect($be->country)->toBe('BE');
    expect($be->type)->toBe('zaadbibliotheek');
    expect($be->visible)->toBeTrue();

    $hidden = Deelplek::query()->where('slug', 'delft-mekelpark-ruilkast')->first();
    expect($hidden)->not->toBeNull();
    expect($hidden->visible)->toBeFalse();

    $happy = Deelplek::query()->where('slug', 'groesbeek-happy-stekkie')->first();
    expect($happy)->not->toBeNull();
    expect($happy->visible)->toBeFalse();

    expect(Deelplek::query()->where('country', 'BE')->count())->toBeGreaterThanOrEqual(37);
    expect(Deelplek::query()->where('country', 'NL')->count())->toBeGreaterThanOrEqual(51);
    expect(Deelplek::query()->visible()->count())->toBeGreaterThanOrEqual(195);
});

test('herhaald seeden blijft idempotent en houdt verborgen plekken dicht', function () {
    $this->seed(DeelplekkenSeeder::class);
    Deelplek::query()->where('slug', 'groesbeek-happy-stekkie')->update(['visible' => false]);
    $this->seed(DeelplekkenSeeder::class);
    $this->seed(DeelplekkenSeeder::class);

    $total = count(app(Deelplekken::class)->loadJson()['plekken']);
    expect(Deelplek::query()->count())->toBe($total);
    expect(Deelplek::query()->distinct()->count('slug'))->toBe($total);
    expect(Deelplek::query()->where('slug', 'haarlem-plantenasiel')->count())->toBe(1);
    expect(Deelplek::query()->where('slug', 'be-londerzeel-zadenbib')->count())->toBe(1);
    expect(Deelplek::query()->where('slug', 'maarssen-plant-voor-plant')->count())->toBe(0);
    expect(Deelplek::query()->where('slug', 'groesbeek-happy-stekkie')->value('visible'))->toBeFalsy();
    expect(Deelplek::query()->where('slug', 'elim-carpe-vitam-knabbelbos')->exists())->toBeTrue();
    expect(Deelplek::query()->where('slug', 'amsterdam-bieb-in-bloei-oba-linnaeus')->exists())->toBeTrue();
});

test('deelplekkenlijst toont laad-meer knop bij meer dan 12 plekken', function () {
    $html = $this->get('/deelplekken')->assertOk()->getContent();
    expect($html)->toContain('id="deelplekken-laad-meer"')
        ->and($html)->toContain('Laad meer')
        ->and($html)->toContain('is-lijst-verborgen')
        ->and($html)->toContain('aria-live="polite"')
        ->and($html)->toContain('aria-controls="deelplekken-lijst"');

    preg_match_all('/class="[^"]*zoek-item--deelplek[^"]*"/', $html, $all);
    preg_match_all('/class="[^"]*is-lijst-verborgen[^"]*"/', $html, $hidden);
    $totaal = count($all[0] ?? []);
    $verborgen = count($hidden[0] ?? []);
    expect($totaal)->toBeGreaterThan(12)
        ->and($verborgen)->toBe($totaal - 12)
        ->and($totaal - $verborgen)->toBe(12);
});

test('deelplekkenlijst zonder filters behoudt seed-volgorde in eerste twaalf', function () {
    $html = $this->get('/deelplekken')->assertOk()->getContent();
    $eerste = app(Deelplekken::class)->queryVisible([])->take(12)->pluck('naam')->all();
    foreach ($eerste as $naam) {
        expect($html)->toContain(e($naam));
    }
});

test('verborgen JSON-rij verschijnt niet op stadspagina', function () {
    $tmp = tempnam(sys_get_temp_dir(), 'deelplekken-');
    expect($tmp)->not->toBeFalse();

    $payload = [
        'meta' => ['titel' => 'test'],
        'plekken' => [
            [
                'id' => 'haarlem-zichtbaar',
                'naam' => 'Zichtbare Testplek Haarlem',
                'type' => 'zaadbibliotheek',
                'plaats' => 'Haarlem',
                'provincie' => 'Noord-Holland',
                'adres' => 'Grote Markt 1, Haarlem',
                'lat' => 52.381,
                'lng' => 4.636,
                'bron_url' => 'https://example.com/zichtbaar',
                'geraadpleegd' => '2026-10-31',
                'country' => 'NL',
                'visible' => true,
            ],
            [
                'id' => 'haarlem-verborgen',
                'naam' => 'Verborgen Testplek Haarlem',
                'type' => 'zaadbibliotheek',
                'plaats' => 'Haarlem',
                'provincie' => 'Noord-Holland',
                'adres' => 'Gedempte Oude Gracht 1, Haarlem',
                'lat' => 52.382,
                'lng' => 4.637,
                'bron_url' => 'https://example.com/verborgen',
                'geraadpleegd' => '2026-10-31',
                'country' => 'NL',
                'visible' => false,
            ],
        ],
    ];
    file_put_contents($tmp, json_encode($payload, JSON_THROW_ON_ERROR));

    try {
        $service = new Deelplekken($tmp);
        app()->instance(Deelplekken::class, $service);
        $stadAanbod = app(StadAanbod::class);

        $items = $stadAanbod->deelplekkenWithin([
            'lat' => 52.381,
            'lng' => 4.636,
            'straal_km' => 5,
            'naam' => 'Haarlem',
        ]);

        $namen = collect($items)->pluck('naam')->all();
        expect($namen)->toContain('Zichtbare Testplek Haarlem');
        expect($namen)->not->toContain('Verborgen Testplek Haarlem');
    } finally {
        @unlink($tmp);
    }
});

test('gratis-check: betaalde/twijfelplekken verborgen; vrijwillige-bijdrage-asielen weer zichtbaar', function () {
    $plekken = collect(app(Deelplekken::class)->loadJson()['plekken']);

    $zichtbaarMetVrijwilligeBijdrage = [
        'haarlem-plantenasiel', 'utrecht-plantenhuis', 'leiden-plantenasiel', 'houten-plantenasiel',
    ];
    $nietGratis = [
        'eindhoven-de-mortel', 'middelburg-plantaardig',
    ];
    $twijfel = [
        'wageningen-plantenasiel', 'groningen-plantenasiel-050', 'medemblik-plantenbieb',
        'voorburg-koningkerk-plantenbieb', 'leidschenveen-plantenbieb', 'leeuwarden-zadenbieb-fonteinland',
        'delft-mekelpark-ruilkast',
    ];

    foreach ($zichtbaarMetVrijwilligeBijdrage as $slug) {
        $row = $plekken->firstWhere('id', $slug);
        expect($row)->not->toBeNull();
        expect($row['visible'] ?? true)->toBeTrue();
        expect($row)->not->toHaveKey('verborgen_reden');
        expect(Deelplek::query()->where('slug', $slug)->value('visible'))->toBeTruthy();
    }

    foreach ([...$nietGratis, ...$twijfel] as $slug) {
        $row = $plekken->firstWhere('id', $slug);
        expect($row)->not->toBeNull();
        expect($row['visible'])->toBeFalse();
        expect($row['verborgen_reden'])->toBe(in_array($slug, $nietGratis, true) ? 'niet-gratis' : 'twijfel');
        expect(Deelplek::query()->where('slug', $slug)->value('visible'))->toBeFalsy();
    }

    $html = $this->get(route('deelplekken'))->assertOk()->getContent();
    $apiNamen = collect($this->getJson(route('api.deelplekken'))->json('items'))->pluck('naam');
    foreach (['Plantenasiel Haarlem', 'Het Plantenhuis', 'Plantenasiel Leiden', 'Plantenasiel Houten'] as $naam) {
        expect($html)->toContain($naam);
        expect($apiNamen->contains(fn ($n) => str_contains((string) $n, $naam)))->toBeTrue();
    }
    foreach (['Plantaardig Middelburg', 'Plantenbieb Medemblik', 'Zadenbibliotheek Leeuwarden Fonteinland'] as $naam) {
        expect($html)->not->toContain($naam);
        expect($apiNamen->contains(fn ($n) => str_contains((string) $n, $naam)))->toBeFalse();
    }

    $this->get(route('gratis-planten.show', ['stad' => 'haarlem']))
        ->assertOk()
        ->assertSee('Plantenasiel Haarlem', false)
        ->assertDontSee('Ik ken geen vaste deelplek', false);
    $this->get(route('gratis-planten.show', ['stad' => 'utrecht']))
        ->assertOk()
        ->assertSee('Zadenbibliotheek Utrecht', false)
        ->assertSee('Het Plantenhuis', false);
});

test('gecorrigeerde adressen van Joure en Utrecht', function () {
    $joure = Deelplek::query()->where('slug', 'joure-zadenbieb')->first();
    expect($joure->adres)->toBe('De Merk 31 (Bibliotheek Joure), 8501 AN Joure');
    expect($joure->bron_url)->toBe('https://www.bmf.nl/laat-je-inspireren/zadenbibliotheek.html');
    expect($joure->visible)->toBeTrue();

    $utrecht = Deelplek::query()->where('slug', 'utrecht-zadenbibliotheek')->first();
    expect($utrecht->adres)->toBe('2e Polderweg 5 (tuindersvereniging Ons Genot), 3565 MD Utrecht');
    expect($utrecht->bron_url)->toBe('https://ons-genot.nl/zadenbibliotheek-utrecht/');
    expect($utrecht->visible)->toBeTrue();

    $this->get(route('deelplekken', ['plaats' => 'Utrecht']))
        ->assertOk()
        ->assertSee('3565 MD Utrecht', false)
        ->assertDontSee('3554 GR Utrecht', false);
});

test('lege zoekopdracht toont aanmelden boven de kaart', function () {
    $html = $this->get('/deelplekken?plaats=Xxxyzendijk')->assertOk()->getContent();

    expect($html)->toContain('Geen deelplek gevonden in Xxxyzendijk.')
        ->and($html)->toContain('Ken je er een? Meld de plek aan. Na controle wordt hij zichtbaar op de kaart.')
        ->and($html)->toContain('Toon alle deelplekken')
        ->and($html)->toContain('>Plek aanmelden</a>')
        ->and($html)->not->toContain('Geen deelplekken gevonden met deze keuzes');

    $leeg = strpos($html, 'class="deelplekken-leeg"');
    $kaart = strpos($html, 'id="deelplekken-kaart"');
    expect($leeg)->toBeInt()->and($kaart)->toBeInt()
        ->and($leeg)->toBeLessThan($kaart);

    $formulier = e(route('voor-organisaties.aanmelden'));
    expect($html)->toContain('href="'.$formulier.'"');
});

test('mobiel menu heeft Plek aanmelden onder Doe mee, boven de app-link', function () {
    $html = $this->get('/')->assertOk()->getContent();
    expect($html)->toMatch('/id="hoofdmenu"[\s\S]*Doe mee[\s\S]*Plek aanmelden[\s\S]*Gratis planten als app/');
});

test('Oost & Co in Schiedam heeft exacte gevelcoördinaten en blijft een aanmelding', function () {
    Deelplek::query()->create([
        'slug' => 'oost-co-schiedam',
        'naam' => 'Oost & Co',
        'type' => 'ruilkast',
        'plaats' => 'Schiedam',
        'provincie' => '',
        'country' => 'NL',
        'adres' => 'Lorentzlaan 3, 3112 KE Schiedam',
        'lat' => 51.917578,
        'lng' => 4.415965,
        'bron_url' => 'https://www.oostpactdoor.nl',
        'geraadpleegd' => '2026-11-28',
        'visible' => true,
        'source' => Deelplek::SOURCE_AANMELDING,
        'status' => Deelplek::STATUS_APPROVED,
        'beschrijving' => 'Ruil je planten, stekjes, zaden met je buren. Samen maken we de wijk groener!',
        'open_keuze' => Deelplek::OPEN_ALTIJD,
    ]);

    $this->seed(DeelplekkenSeeder::class);

    $plek = Deelplek::query()->where('slug', 'oost-co-schiedam')->first();
    expect($plek)->not->toBeNull()
        ->and($plek->source)->toBe(Deelplek::SOURCE_AANMELDING)
        ->and($plek->adres)->toBe('Lorentzlaan 3, 3112 KE Schiedam')
        ->and((float) $plek->lat)->toBe(51.917578)
        ->and((float) $plek->lng)->toBe(4.415965)
        ->and($plek->open_keuze)->toBe(Deelplek::OPEN_ALTIJD)
        ->and($plek->publicLat())->toBe(51.917578)
        ->and($plek->publicLng())->toBe(4.415965)
        ->and($plek->publicLat())->not->toBe(Geo::roundCoord(51.917578));

    $items = collect($this->getJson(route('api.deelplekken', ['plaats' => 'Schiedam']))
        ->assertOk()
        ->json('items'))
        ->where('soort', 'deelplek')
        ->values();
    $api = $items->firstWhere('slug', 'oost-co-schiedam');
    expect($api)->not->toBeNull()
        ->and($api['lat'])->toBe(51.917578)
        ->and($api['lng'])->toBe(4.415965)
        ->and($api['adres'])->toBe('Lorentzlaan 3, 3112 KE Schiedam');

    $zeist = collect($this->getJson(route('api.deelplekken'))->json('items'))
        ->firstWhere('naam', 'Plantenasiel Zeist — De Boswerf');
    expect($zeist['lat'])->toBe(Geo::roundCoord(52.084342))
        ->and($zeist['lng'])->toBe(Geo::roundCoord(5.261313));

    $html = $this->get(route('deelplekken', ['plaats' => 'Schiedam']))
        ->assertOk()
        ->assertSee('Oost &amp; Co', false)
        ->assertSee('Lorentzlaan 3, 3112 KE Schiedam', false)
        ->getContent();
    expect($html)->toContain('51.917578')
        ->and($html)->toContain('4.415965');
});
