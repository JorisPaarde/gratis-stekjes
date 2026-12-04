<?php

declare(strict_types=1);

use App\Models\Aanbod;
use App\Models\Deelplek;
use App\Models\User;
use App\Services\Steden;
use App\Support\Geo;
use Illuminate\Support\Carbon;

function uxAanbodBij(float $lat, float $lon, string $tekst): void
{
    $user = User::factory()->create([
        'name' => 'Sam',
        'locatie_label' => 'Test',
        'lat' => $lat,
        'lon' => $lon,
        'telefoon' => '',
    ]);
    Aanbod::query()->create([
        'user_id' => $user->id,
        'type' => 'uitdelen',
        'tekst' => $tekst,
        'visible' => true,
        'expires_at' => now()->addDays(30),
    ]);
}

// —— 1. Stadspagina: echte teller en lege staat ——

test('stadspagina toont het echte aantal aanbiedingen rond de stad, met de knop eronder', function () {
    uxAanbodBij(52.387, 4.646, 'Bessenstekjes');
    uxAanbodBij(52.381, 4.636, 'Monstera-stek');
    uxAanbodBij(53.2194, 6.5665, 'Verre plant in Groningen'); // buiten de straal van Haarlem

    $html = $this->get(route('gratis-planten.show', ['stad' => 'haarlem']))->assertOk()->getContent();

    expect($html)->toContain('Nu staan er 2 aanbiedingen online rond Haarlem.')
        ->and($html)->toContain('data-aanbod-aantal="2"')
        ->and($html)->not->toContain('Nu staat er niets online rond Haarlem');
    // De knop staat onder de regel.
    expect(mb_strpos($html, 'Zelf iets aanbieden'))->toBeGreaterThan(mb_strpos($html, 'Nu staan er 2 aanbiedingen'));
});

test('de teller telt precies wat de kaart op de stadspagina laat zien', function () {
    uxAanbodBij(52.387, 4.646, 'Bessenstekjes');
    uxAanbodBij(52.381, 4.636, 'Monstera-stek');

    $html = $this->get(route('gratis-planten.show', ['stad' => 'haarlem']))->assertOk()->getContent();
    preg_match('/\baanbod:\s*(\[.*?\]),\s*deelplekken:/s', $html, $m);
    $kaart = json_decode($m[1], true, 512, JSON_THROW_ON_ERROR);

    expect($kaart)->toHaveCount(2)
        ->and($html)->toContain('data-aanbod-aantal="'.count($kaart).'"');
});

test('stadspagina: één aanbieding krijgt enkelvoud', function () {
    uxAanbodBij(52.387, 4.646, 'Bessenstekjes');

    $this->get(route('gratis-planten.show', ['stad' => 'haarlem']))
        ->assertOk()
        ->assertSee('Nu staat er 1 aanbieding online rond Haarlem.', false)
        ->assertDontSee('1 aanbiedingen', false);
});

test('stadspagina zonder aanbod toont een eerlijke lege staat en verzint geen cijfers', function () {
    $html = $this->get(route('gratis-planten.show', ['stad' => 'breda']))->assertOk()->getContent();

    expect($html)->toContain('Nu staat er niets online rond Breda. Zet jij iets neer, dan zien je buren het hier.')
        ->and($html)->toContain('data-aanbod-aantal="0"')
        ->and($html)->not->toMatch('/Nu staan er \d+ aanbiedingen/')
        ->and($html)->toContain('Zelf iets aanbieden')
        ->and($html)->toContain(route('account.registreren'));
});

test('ingelogd wijst de knop naar de bestaande aanbiedflow', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('gratis-planten.show', ['stad' => 'breda']))
        ->assertOk()
        ->assertSee('href="'.route('account.aanbod').'"', false);
});

test('elke stadspagina heeft een teller (ook in België)', function () {
    foreach (app(Steden::class)->all() as $stad) {
        $this->get(route('gratis-planten.show', ['stad' => $stad['slug']]))
            ->assertOk()
            ->assertSee('data-aanbod-aantal="', false)
            ->assertSee($stad['naam'], false);
    }
});

// —— 2. Plantenasiel-blok ——

test('stad zonder asiel: eerlijk antwoord met dichtstbijzijnde asiel, afstand en meldlink', function () {
    $rotterdam = collect(app(Steden::class)->all())->firstWhere('slug', 'rotterdam');
    $leiden = ['lat' => 52.162401, 'lng' => 4.489186];
    $km = Geo::haversineKm((float) $rotterdam['lat'], (float) $rotterdam['lng'], $leiden['lat'], $leiden['lng']);
    $km = round($km, 1); // de pagina rondt eerst op 0,1 km
    $verwacht = $km >= 10 ? (string) round($km) : str_replace('.', ',', (string) $km);

    $html = preg_replace('/\s+/', ' ', $this->get(route('gratis-planten.show', ['stad' => 'rotterdam']))->assertOk()->getContent());

    expect($html)->toContain('<h2 id="asiel-titel">Plantenasiel Rotterdam</h2>')
        ->and($html)->toContain('Een plantenasiel in Rotterdam staat hier nog niet.')
        ->and($html)->toContain('Het dichtstbijzijnde dat ik ken is <strong>Plantenasiel Leiden</strong> in Leiden, ongeveer '.$verwacht.' km hemelsbreed van het centrum van Rotterdam.')
        ->and($html)->toContain('href="'.route('organisaties.show', ['slug' => 'plantenasiel-leiden']).'">Over deze plek</a>')
        ->and($html)->toContain('target="_blank">Website van de plek</a>')
        ->and($html)->toContain('Ken je er een in Rotterdam?')
        ->and($html)->toContain('href="'.route('voor-organisaties.aanmelden').'">Meld hem aan</a>');
});

test('stad met een asiel in de stad zelf toont dat asiel, zonder «staat hier nog niet»', function () {
    Deelplek::query()->create([
        'slug' => 'almere-test-asiel',
        'naam' => 'Plantenasiel Almere Test',
        'type' => 'plantenasiel',
        'plaats' => 'Almere',
        'provincie' => 'Flevoland',
        'country' => 'NL',
        'adres' => 'Teststraat 1, Almere',
        'lat' => 52.3702,
        'lng' => 5.2142,
        'bron_url' => 'https://plantenasiel-almere.example.nl/',
        'geraadpleegd' => '2026-12-01',
        'visible' => true,
        'source' => Deelplek::SOURCE_AANMELDING,
        'status' => Deelplek::STATUS_APPROVED,
        'beschrijving' => '',
        'open_keuze' => Deelplek::OPEN_ALTIJD,
    ]);

    $html = $this->get(route('gratis-planten.show', ['stad' => 'almere']))->assertOk()->getContent();

    expect($html)->toContain('<h2 id="asiel-titel">Plantenasiel Almere</h2>')
        ->and($html)->toContain('In Almere staat een plantenasiel')
        ->and($html)->toContain('Plantenasiel Almere Test')
        ->and($html)->toContain('Teststraat 1, Almere')
        ->and($html)->toContain('https://plantenasiel-almere.example.nl/')
        ->and($html)->not->toContain('staat hier nog niet');
});

test('een asiel in een buurgemeente telt niet als asiel in de stad', function () {
    // Amsterdam heeft Plantenasiel Haarlem binnen de straal, maar dat staat in Haarlem.
    $html = $this->get(route('gratis-planten.show', ['stad' => 'amsterdam']))->assertOk()->getContent();

    expect($html)->toContain('Een plantenasiel in Amsterdam staat hier nog niet.')
        ->and($html)->toContain('<strong>Plantenasiel Haarlem</strong> in Haarlem')
        ->and($html)->not->toContain('In Amsterdam staat een plantenasiel');
});

test('asiel te ver weg: geen dichtstbijzijnde noemen, wel vragen of de bezoeker er een kent', function () {
    $html = $this->get(route('gratis-planten.show', ['stad' => 'groningen']))->assertOk()->getContent();

    expect($html)->toContain('Een plantenasiel in Groningen staat hier nog niet.')
        ->and($html)->not->toContain('Het dichtstbijzijnde dat ik ken')
        ->and($html)->toContain('Ken je er een in Groningen?')
        ->and($html)->toContain(route('voor-organisaties.aanmelden'));
});

test('steden met een eigen organisatieblok (Utrecht) houden dat blok; geen dubbel asielblok', function () {
    $html = $this->get(route('gratis-planten.show', ['stad' => 'utrecht']))->assertOk()->getContent();

    expect($html)->toContain('gp-related-org')
        ->and($html)->not->toContain('id="asiel-titel"');
});

test('Belgische stadspagina krijgt geen plantenasielblok', function () {
    $this->get(route('gratis-planten.show', ['stad' => 'antwerpen']))
        ->assertOk()
        ->assertDontSee('id="asiel-titel"', false);
});

// —— 3. Linklabels en legenda ——

test('stadspagina: deelplekken gebruiken de twee vaste linklabels en een legenda met vorm', function () {
    $html = $this->get(route('gratis-planten.show', ['stad' => 'utrecht']))->assertOk()->getContent();

    expect($html)->toContain('>Over deze plek</button>')
        ->and($html)->toContain('>Website van de plek</a>')
        ->and($html)->not->toContain('>Meer info</button>')
        ->and($html)->not->toMatch('/target="_blank">(Website|Bron|Meer informatie)<\/a>/')
        ->and($html)->toContain('gp-legenda-teken--aanbod')
        ->and($html)->toContain('Aanbod van leden (rondje)')
        ->and($html)->toContain('gp-legenda-teken--deelplek')
        ->and($html)->toContain('Vaste deelplek (ruit)');
});

test('kaartmarkers: deelplek is een ruit, aanbod een rondje, en de stijl wint van de basisstijl', function () {
    $css = (string) file_get_contents(base_path('resources/css/gratis-planten.css'));
    $js = (string) file_get_contents(base_path('resources/js/stad-kaart.js'));

    // Dubbele klasse: anders won .partner-marker-dot (rondje) van de ruit.
    expect($css)->toContain('.partner-marker-dot.partner-marker-dot--deelplek')
        ->and($css)->toContain('rotate(45deg)')
        ->and($css)->toContain('.gp-legenda-teken--aanbod { border-radius: 50%')
        ->and($js)->toContain('Vaste deelplek: ')
        ->and($js)->toContain('Over deze plek');
});

test('JS-kaarten gebruiken geen oude linklabels meer', function () {
    foreach (['deelplekken.js', 'zoeken.js', 'stad-kaart.js', 'aanbod-detail.js'] as $bestand) {
        $js = (string) file_get_contents(base_path('resources/js/'.$bestand));
        expect($js)->not->toContain('>Meer info</button>')
            ->and($js)->not->toContain('"Meer informatie"')
            ->and($js)->not->toContain('(evenement ? "Bron"');
    }
});

// —— Klein ——

test('homepage heeft het «Word lid»-knopje één keer minder: alleen hero en groen blok', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)->not->toContain('home-na-uitleg')
        ->and($html)->toContain('home-hero')
        ->and($html)->toContain('home-doe-mee');
});

test('STEKchallenge-kaart op de homepage doet niet alsof de stekmaand loopt', function () {
    Carbon::setTestNow(Carbon::parse('2026-12-04 10:00:00', 'Europe/Amsterdam'));

    $html = $this->get(route('home'))->assertOk()->getContent();
    expect($html)->not->toContain('November is stekmaand')
        ->and($html)->toContain('De stekmaand was in november.');

    $page = $this->get(route('stekchallenge'))->assertOk()->getContent();
    expect($page)->not->toContain('November is stekmaand')
        ->and($page)->not->toContain('Workshop volgen: 8 november in Elim')
        ->and($page)->not->toContain('Drie manieren om meteen te starten')
        ->and($page)->toContain('De stekmaand van de STEKchallenge was in november.')
        ->and($page)->toContain('Workshop geven');

    Carbon::setTestNow();
});

test('fotocredits bevatten alleen een naam, geen opmaakresten of tijdstempels', function () {
    $data = json_decode((string) file_get_contents(base_path('data/soort-afbeeldingen.json')), true, 512, JSON_THROW_ON_ERROR);
    expect($data['soorten'])->not->toBeEmpty();

    foreach ($data['soorten'] as $slug => $row) {
        $auteur = (string) ($row['auteur'] ?? '');
        expect($auteur)->not->toMatch('/UTC|\?!|--|uploader|\d{1,2}:\d{2}/', "Rommelige fotocredit bij {$slug}: {$auteur}");
    }
    expect($data['soorten']['jostabes']['auteur'])->toBe('Simon Eugster');
});

test('/gratis-planten: veel gezocht en provincies dichtgeklapt, met links in de pagina', function () {
    $html = $this->get(route('gratis-planten.index'))->assertOk()->getContent();

    expect($html)->toContain('Veel gezocht:');
    foreach (['amsterdam', 'rotterdam', 'utrecht', 'den-haag'] as $slug) {
        expect($html)->toContain('class="gp-veel-gezocht"')
            ->and($html)->toContain('href="'.route('gratis-planten.show', ['stad' => $slug]).'"');
    }

    // Elke provincie is een details-blok zonder open-attribuut (werkt zonder scripts).
    preg_match_all('/<details class="gp-provincie"([^>]*)>/', $html, $m);
    expect(count($m[0]))->toBeGreaterThan(10)
        ->and(array_filter($m[1], fn ($a) => str_contains($a, 'open')))->toBe([])
        ->and($html)->toContain('gp-provincie-aantal')
        ->and($html)->toContain('>Haarlem</a>'); // plaatsen blijven in de HTML te vinden

    // Het zoekveld klapt provincies met treffers open.
    expect($html)->toContain('prov.open = q !== ');
});

test('plantenasiel Leiden toont de openingstijden één keer, zonder tweede tijdenblok', function () {
    $this->seed(\Database\Seeders\DeelplekkenSeeder::class);

    $html = $this->get(route('organisaties.show', ['slug' => 'plantenasiel-leiden']))->assertOk()->getContent();
    $body = (string) substr($html, (int) strpos($html, '<body'));

    expect(substr_count($body, 'Vrijdag 14.00–17.00 uur'))->toBe(1)
        ->and($body)->not->toContain('Langskomen in Leiden')
        ->and($body)->not->toContain('Elke vrijdagmiddag open tussen 14.00 en 17.00 uur');
});

test('geen jargon in de nieuwe zichtbare tekst van de stads- en overzichtspagina’s', function () {
    $paginas = [
        route('gratis-planten.index'),
        route('gratis-planten.show', ['stad' => 'rotterdam']),
        route('gratis-planten.show', ['stad' => 'breda']),
        route('deelplekken'),
    ];
    foreach ($paginas as $url) {
        $html = $this->get($url)->assertOk()->getContent();
        $zichtbaar = strip_tags((string) preg_replace('/<(script|style)\b.*?<\/\1>/si', '', $html));
        expect($zichtbaar)->not->toMatch('/\b(noindex|API|keywords?|pijlers?|JavaScript)\b/i', $url);
    }
});
