<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Kennisbank;
use App\Services\Plantensoorten;
use App\Services\SoortAfbeeldingen;
use App\Services\Stektips;
use App\Support\ArtikelFotos;
use App\Support\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class StektipsController extends Controller
{
    /** Kennisbankartikel dat als hub op /vermeerderen staat. */
    public const HUB_SLUG = 'vermeerderen';

    public function index(Request $request, Stektips $stektips, Kennisbank $kennisbank, Plantensoorten $plantensoorten, SoortAfbeeldingen $afbeeldingen): View|RedirectResponse
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'categorie' => trim((string) $request->query('categorie', '')),
            'seizoen' => trim((string) $request->query('seizoen', '')),
            'maand' => trim((string) $request->query('maand', '')),
            'locatie' => trim((string) $request->query('locatie', '')),
            'soort' => trim((string) $request->query('soort', '')),
            'tag' => mb_strtolower(trim((string) $request->query('tag', '')), 'UTF-8'),
        ];
        if ($filters['tag'] !== '' && ! in_array($filters['tag'], ['voedselbos', 'inheems'], true)) {
            $filters['tag'] = '';
        }

        $artikelen = $kennisbank->filter([
            'q' => $filters['q'],
            'categorie' => $filters['categorie'],
            'seizoen' => $filters['seizoen'],
            'maand' => $filters['maand'],
            'locatie' => $filters['locatie'],
            'soort' => $filters['soort'],
        ]);

        $listedSoorten = array_values(array_filter(
            $stektips->all(),
            static fn (array $s): bool => $plantensoorten->isSlugListed((string) ($s['slug'] ?? ''))
        ));
        $catalogSlugs = $filters['q'] !== ''
            ? $plantensoorten->stektipsSlugsForQuery($filters['q'])
            : [];
        $soorten = $this->filterSoorten($listedSoorten, $filters, $catalogSlugs);

        // Exact één plant → meteen naar die pagina (naam/synoniem/tikfout).
        // Bij meerdere treffers: als precies één soort exacte Nederlandse naam heeft
        // (bijv. «Munt» naast «Watermunt»), dan die. Geen redirect als de enige plant
        // alleen via vrije tekst matcht terwijl er artikelen zijn (bijv. «wilgenwater»).
        if ($filters['q'] !== '') {
            $qNorm = mb_strtolower($filters['q'], 'UTF-8');
            $exactNaam = array_values(array_filter(
                $soorten,
                static fn (array $s): bool => mb_strtolower((string) ($s['naam'] ?? ''), 'UTF-8') === $qNorm
            ));
            $redirectKandidaten = count($exactNaam) === 1 ? $exactNaam : (count($soorten) === 1 ? $soorten : []);
            if (count($redirectKandidaten) === 1) {
                $only = $redirectKandidaten[0];
                $slug = (string) ($only['slug'] ?? '');
                $viaCatalogus = $slug !== '' && in_array($slug, $catalogSlugs, true);
                if ($slug !== '' && ($viaCatalogus || count($artikelen) === 0)) {
                    return redirect()->route('stektips.show', ['slug' => $slug]);
                }
            }
        }

        $queryForCanonical = array_filter($filters, static fn ($v) => $v !== '' && $v !== null);

        $categoryLabels = $kennisbank->categoryLabels();
        $entries = [];
        foreach ($artikelen as $artikel) {
            $entries[] = [
                'type' => 'artikel',
                'titel' => (string) $artikel['titel'],
                'url' => route('stektips.artikel', ['slug' => $artikel['slug']]),
                'meta' => (string) ($artikel['samenvatting'] ?? ''),
                'badges' => array_map(
                    static fn (string $slug) => $categoryLabels[$slug] ?? $slug,
                    array_values(array_filter(
                        $artikel['categorieen'] ?? [],
                        static fn ($c) => is_string($c) && $c !== ''
                    ))
                ),
            ];
        }
        foreach ($soorten as $soort) {
            $slug = (string) $soort['slug'];
            $entries[] = [
                'type' => 'soort',
                'titel' => $stektips->linkAnker($soort),
                'url' => route('stektips.show', ['slug' => $slug]),
                'meta' => trim(
                    ((string) ($soort['wanneer'] ?? '')).
                    ' · '.
                    ((string) ($soort['kans'] ?? '')).
                    (! empty($soort['categorie']) ? ' · '.$soort['categorie'] : '')
                ),
                'badges' => array_values(array_filter([
                    'Soort',
                    in_array('voedselbos', $plantensoorten->tagsForSlug($slug), true) ? 'Voedselbos' : null,
                    in_array('inheems', $plantensoorten->tagsForSlug($slug), true) ? 'Inheems' : null,
                ])),
                'afbeelding' => $afbeeldingen->forSlug($slug, (string) $soort['naam']),
            ];
        }

        usort(
            $entries,
            static fn (array $a, array $b): int => strcmp($a['titel'], $b['titel'])
        );

        $hasActiveFilters = $queryForCanonical !== [];
        $pillars = $hasActiveFilters ? [] : $kennisbank->pillars();

        // Makkelijk om mee te beginnen: bekende, makkelijke soorten met foto (alleen zonder filters).
        $beginners = [];
        if (! $hasActiveFilters) {
            $kandidaten = ['monstera', 'munt', 'hortensia', 'vijg', 'zwarte-bes', 'scindapsus', 'pothos', 'rozemarijn', 'tradescantia', 'wilg', 'lavendel', 'aardbei'];
            $bySlug = [];
            foreach ($listedSoorten as $s) {
                $bySlug[(string) $s['slug']] = $s;
            }
            foreach ($kandidaten as $slug) {
                $s = $bySlug[$slug] ?? null;
                if ($s === null || ! str_starts_with(mb_strtolower((string) ($s['kans'] ?? '')), 'makkelijk')) {
                    continue;
                }
                $img = $afbeeldingen->forSlug($slug, (string) $s['naam']);
                if ($img['is_fallback']) {
                    continue;
                }
                $beginners[] = [
                    'naam' => $stektips->linkAnker($s),
                    'url' => route('stektips.show', ['slug' => $slug]),
                    'wanneer' => (string) ($s['wanneer'] ?? ''),
                    'afbeelding' => $img,
                ];
                if (count($beginners) === 6) {
                    break;
                }
            }
        }

        $faq = $hasActiveFilters ? [] : Faq::load('stektips-faq.json');

        $suggesties = [];
        if ($filters['q'] !== '' && count($entries) === 0) {
            $suggesties = $plantensoorten->suggestClose(
                $filters['q'],
                limit: 3,
                onlyWithSlug: true,
                maxDistance: max(3, $plantensoorten->maxEditDistance($plantensoorten->normalize($filters['q']))),
            );
        }

        $title = 'Stektips: planten stekken en snoeien';
        $metaDescription = 'Leer planten stekken en snoeien, maak wilgenwater en deel gratis stekjes. Tips per soort, van monstera tot vijg.';

        return view('pages.stektips-index', [
            'title' => $title,
            'metaDescription' => $metaDescription,
            // Filter-URL’s (?categorie=, ?seizoen=, …) canonicaliseren naar de kale hub.
            'canonical' => route('stektips.index'),
            'entries' => $entries,
            'pillars' => $pillars,
            'artikelenCount' => count($artikelen),
            'soortenCount' => count($soorten),
            'totalCount' => count($entries),
            'filters' => $filters,
            'categorieen' => $kennisbank->categories(),
            'alleSoorten' => $listedSoorten,
            'seizoenen' => [
                'lente' => 'Lente',
                'zomer' => 'Zomer',
                'herfst' => 'Herfst',
                'winter' => 'Winter',
            ],
            'maanden' => [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maart', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Augustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'December',
            ],
            'locaties' => [
                'binnen' => 'Binnen',
                'buiten' => 'Buiten',
                'beide' => 'Binnen & buiten',
            ],
            'hasActiveFilters' => $hasActiveFilters,
            'beginners' => $beginners,
            'faq' => $faq,
            'suggesties' => $suggesties,
            'schema' => $this->indexSchema($title, $metaDescription, $faq),
        ]);
    }

    /**
     * @param  list<array{vraag: string, antwoord: string}>  $faq
     * @return array<string, mixed>
     */
    private function indexSchema(string $title, string $metaDescription, array $faq): array
    {
        $page = [
            '@type' => 'CollectionPage',
            'name' => $title,
            'url' => route('stektips.index'),
            'description' => $metaDescription,
            'inLanguage' => 'nl-NL',
        ];
        if ($faq === []) {
            return ['@context' => 'https://schema.org'] + $page;
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $page,
                Faq::schema(route('stektips.index').'#veelgestelde-vragen', $faq),
            ],
        ];
    }

    /** Overkoepelende hub «Planten vermeerderen» (data/kennisbank/vermeerderen.json) op /vermeerderen. */
    public function vermeerderen(Kennisbank $kennisbank, Stektips $stektips, SoortAfbeeldingen $afbeeldingen): View|Response|RedirectResponse
    {
        return $this->artikel(self::HUB_SLUG, $kennisbank, $stektips, $afbeeldingen, alsHub: true);
    }

    public function artikel(string $slug, Kennisbank $kennisbank, Stektips $stektips, SoortAfbeeldingen $afbeeldingen, bool $alsHub = false): View|Response|RedirectResponse
    {
        if ($slug === self::HUB_SLUG && ! $alsHub) {
            return redirect()->route('vermeerderen', status: 301);
        }

        $artikel = $kennisbank->find($slug);
        if ($artikel === null) {
            abort(404);
        }

        $url = $alsHub ? route('vermeerderen') : route('stektips.artikel', ['slug' => $slug]);
        $gerelateerdeSoorten = [];
        foreach ($artikel['gerelateerde_soorten'] ?? [] as $soortSlug) {
            if (! is_string($soortSlug)) {
                continue;
            }
            $found = $stektips->find($soortSlug);
            if ($found !== null) {
                $gerelateerdeSoorten[] = $found;
            }
        }

        $duurzamer = null;
        $altSlug = $artikel['duurzamer_alternatief'] ?? null;
        if (is_string($altSlug) && $altSlug !== '') {
            $duurzamer = $kennisbank->find($altSlug);
        }

        $categoryLabels = $kennisbank->categoryLabels();
        $meta = (string) ($artikel['meta_description'] ?? $artikel['samenvatting'] ?? $artikel['titel']);
        $pillarSlug = (string) ($artikel['pillar'] ?? ($artikel['categorieen'][0] ?? ''));
        $heading = (string) ($artikel['h1'] ?? $artikel['titel']);
        $pageTitle = (string) ($artikel['seo_title'] ?? $artikel['titel']);
        $breadcrumbs = [['naam' => 'Home', 'url' => route('home')]];
        if (! $alsHub) {
            $breadcrumbs[] = ['naam' => 'Vermeerderen', 'url' => route('vermeerderen')];
        }
        if (! $alsHub && $pillarSlug !== '' && empty($artikel['is_pillar']) && isset($categoryLabels[$pillarSlug])) {
            $hub = collect($kennisbank->pillars())->first(
                static fn (array $p): bool => ($p['pillar'] ?? '') === $pillarSlug || ($p['slug'] ?? '') === $pillarSlug
            );
            if (is_array($hub)) {
                $breadcrumbs[] = [
                    'naam' => $categoryLabels[$pillarSlug],
                    'url' => route('stektips.artikel', ['slug' => $hub['slug']]),
                ];
            }
        }
        $breadcrumbs[] = ['naam' => $heading, 'url' => $url];

        return view('pages.stektips-artikel', [
            'title' => $pageTitle,
            'heading' => $heading,
            'metaDescription' => $meta,
            'canonical' => $url,
            'artikel' => $artikel,
            'categoryLabels' => $categoryLabels,
            'gerelateerdeSoorten' => $gerelateerdeSoorten,
            'gerelateerdeArtikelen' => $kennisbank->relatedArticles($artikel),
            'kinderen' => $this->kinderenMetFoto($kennisbank->childrenOf($artikel)),
            'blokken' => $this->blokkenVerrijkt($artikel['inhoud'] ?? [], $stektips, $afbeeldingen),
            'duurzamer' => $duurzamer,
            'seoCtas' => $this->seoCtasForArtikel($artikel, $kennisbank),
            'schema' => $kennisbank->articleSchema($artikel, $url),
            'breadcrumbs' => $breadcrumbs,
            'toonPlantzoeker' => $alsHub,
        ]);
    }

    /**
     * Subartikelen als kaart, elk met de eigen kaartfoto uit het artikel-fotomanifest (`kaart_voor`).
     * Geen terugval op soortfoto's: die gaf dubbele foto's (bijv. twee keer lavendel) en lege kaartjes.
     * Dat elk kaartartikel een unieke foto heeft, bewaakt KaartFotosTest.
     *
     * @param  list<array<string, mixed>>  $kinderen
     * @return list<array<string, mixed>>
     */
    private function kinderenMetFoto(array $kinderen): array
    {
        return array_map(function (array $kind): array {
            $kind['foto_id'] = ArtikelFotos::kaartFotoId((string) ($kind['slug'] ?? ''));

            return $kind;
        }, $kinderen);
    }

    /**
     * Blok «soorten»: slugs omzetten naar naam, link en foto.
     *
     * @param  array<int, mixed>  $inhoud
     * @return list<array<string, mixed>>
     */
    private function blokkenVerrijkt(array $inhoud, Stektips $stektips, SoortAfbeeldingen $afbeeldingen): array
    {
        $out = [];
        foreach ($inhoud as $blok) {
            if (! is_array($blok)) {
                continue;
            }
            if (($blok['type'] ?? '') === 'soorten') {
                $items = [];
                foreach ($blok['items'] ?? [] as $soortSlug) {
                    $soort = is_string($soortSlug) ? $stektips->find($soortSlug) : null;
                    if ($soort === null) {
                        continue;
                    }
                    $items[] = [
                        'naam' => $stektips->linkAnker($soort),
                        'url' => route('stektips.show', ['slug' => $soortSlug]),
                        'foto' => $afbeeldingen->forSlug($soortSlug, (string) ($soort['naam'] ?? '')),
                        'kort' => (string) ($soort['kort'] ?? ''),
                    ];
                }
                $blok['items'] = $items;
            }
            $out[] = $blok;
        }

        return $out;
    }

    public function show(string $slug, Stektips $stektips, Kennisbank $kennisbank, SoortAfbeeldingen $afbeeldingen, Plantensoorten $plantensoorten): View|Response
    {
        if ($slug === 'artikel') {
            abort(404);
        }

        $soort = $stektips->find($slug);
        if ($soort === null) {
            abort(404);
        }

        $naam = (string) ($soort['naam'] ?? $slug);
        $seoNaam = trim((string) ($soort['seo_naam'] ?? ''));
        if ($seoNaam === '') {
            $seoNaam = $naam;
        }
        $seoWerkwoord = trim((string) ($soort['seo_werkwoord'] ?? ''));
        if ($seoWerkwoord === '') {
            $seoWerkwoord = 'stekken';
        }
        $latijn = (string) ($soort['latijn'] ?? '');
        $kort = (string) ($soort['kort'] ?? '');
        $metaKort = $kort !== '' ? $kort.'. ' : '';
        $url = route('stektips.show', ['slug' => $slug]);
        $hub = $kennisbank->soortHub($slug);
        $aanbodPlant = is_array($hub) ? (string) ($hub['aanbod_plant'] ?? $naam) : $naam;
        $aanbodUrl = route('aanbod', ['plant' => $aanbodPlant]);

        $aanbodZelfstandigNaam = $stektips->aanbodZelfstandigNaam($soort);
        $titleOverride = trim((string) ($soort['seo_title'] ?? ''));
        $title = $titleOverride !== ''
            ? $titleOverride
            : $seoNaam.' '.$seoWerkwoord.' en gratis '.$aanbodZelfstandigNaam;
        $headingOverride = trim((string) ($soort['h1'] ?? ''));
        $heading = $headingOverride !== ''
            ? $headingOverride
            : $seoNaam.' '.$seoWerkwoord.': zo doe je het';
        $metaOverride = trim((string) ($soort['meta_description'] ?? ''));
        if ($metaOverride !== '') {
            $metaDescription = $metaOverride;
        } else {
            // Latijn in meta; geen tweede haakjespaar als seo_naam er al heeft.
            $onderwerpMetLatijn = $this->metaOnderwerpMetLatijn($seoNaam, $latijn);
            $metaWithLatijn = $onderwerpMetLatijn.' '.$seoWerkwoord.': zo doe je het. '.$metaKort.'Daarna gratis '.$aanbodZelfstandigNaam.' delen via '.config('site.name').'.';
            $metaWithoutLatijn = $seoNaam.' '.$seoWerkwoord.': zo doe je het. '.$metaKort.'Daarna gratis '.$aanbodZelfstandigNaam.' delen via '.config('site.name').'.';
            $metaDescription = mb_strlen($metaWithLatijn, 'UTF-8') <= 160 ? $metaWithLatijn : $metaWithoutLatijn;
            // Meta description max 160; bij overlange kort-tekst inkorten zonder latijn.
            if (mb_strlen($metaDescription, 'UTF-8') > 160) {
                $metaDescription = mb_substr($metaWithoutLatijn, 0, 157, 'UTF-8').'…';
            }
        }

        return view('pages.stektips-show', [
            'title' => $title,
            'metaDescription' => $metaDescription,
            'canonical' => $url,
            'soort' => $soort,
            'pageHeading' => $heading,
            'afbeelding' => $afbeeldingen->forSlug($slug, $naam),
            'soortTags' => $plantensoorten->tagsForSlug($slug),
            'verwanten' => $stektips->related($soort),
            'gerelateerdeArtikelen' => $kennisbank->articlesForSoort($slug),
            'aanbodUrl' => $aanbodUrl,
            'aanbodZelfstandigNaam' => $aanbodZelfstandigNaam,
            'seoCtas' => $this->seoCtasForSoort($slug, $naam, $kennisbank, $aanbodZelfstandigNaam),
            'breadcrumbs' => [
                ['naam' => 'Home', 'url' => route('home')],
                ['naam' => 'Stektips', 'url' => route('stektips.index')],
                ['naam' => 'Stekken', 'url' => route('stektips.artikel', ['slug' => 'stekken'])],
                ['naam' => $naam, 'url' => $url],
            ],
        ]);
    }

    /**
     * Onderwerp voor meta: latijn toevoegen zonder dubbele haakjes.
     * «Salie (salvia)» + Salvia officinalis → «Salie (salvia, Salvia officinalis)».
     */
    private function metaOnderwerpMetLatijn(string $seoNaam, string $latijn): string
    {
        $latijn = trim($latijn);
        if ($latijn === '' || $latijn === 'Volgt binnenkort') {
            return $seoNaam;
        }
        if (mb_stripos($seoNaam, $latijn, 0, 'UTF-8') !== false) {
            return $seoNaam;
        }
        if (preg_match('/^(.*)\(([^()]*)\)\s*$/u', $seoNaam, $m) === 1) {
            $inside = trim($m[2]);
            // $m[1] behoudt spaties vóór «(» (bijv. «Salie »); geen rtrim.
            if ($inside === '') {
                return $m[1].'('.$latijn.')';
            }

            return $m[1].'('.$inside.', '.$latijn.')';
        }

        return $seoNaam.' ('.$latijn.')';
    }

    /**
     * @param  array<string, mixed>  $artikel
     * @return array<string, mixed>
     */
    private function seoCtasForArtikel(array $artikel, Kennisbank $kennisbank): array
    {
        $seo = $artikel['seo'] ?? [];
        if (! is_array($seo) || $seo === []) {
            return [];
        }

        $ctas = [];
        $plant = (string) ($seo['plant'] ?? '');
        $plantLabel = $plant !== '' ? ucfirst(str_replace('-', ' ', $plant)) : '';
        $ctas['plant_label'] = $plantLabel;

        $rol = (string) ($seo['rol'] ?? '');
        if ($rol === 'snoeien') {
            $stekType = (string) ($seo['stek_type'] ?? 'artikel');
            $stekSlug = (string) ($seo['stek_slug'] ?? '');
            if ($stekSlug !== '') {
                $ctas['stek_url'] = $stekType === 'soort'
                    ? route('stektips.show', ['slug' => $stekSlug])
                    : route('stektips.artikel', ['slug' => $stekSlug]);
                $ctas['stek_label'] = $plantLabel !== '' ? $plantLabel.' stekken' : 'Tips om te stekken';
            }
            $aanbodPlant = (string) ($seo['aanbod_plant'] ?? $plant);
            if ($aanbodPlant !== '') {
                $ctas['aanbod_plant'] = $aanbodPlant;
            }
        }

        if ($rol === 'stekken' || ! empty($seo['wilgenwater'])) {
            $ctas['wilgenwater_url'] = route('stektips.artikel', ['slug' => 'wilgenwater']);
            $aanbodPlant = (string) ($seo['aanbod_plant'] ?? $plant);
            if ($aanbodPlant !== '') {
                $ctas['aanbod_url'] = route('aanbod', ['plant' => $aanbodPlant]);
                $ctas['aanbod_plant'] = $aanbodPlant;
            }
        }

        return $ctas;
    }

    /**
     * @return array<string, mixed>
     */
    private function seoCtasForSoort(string $slug, string $naam, Kennisbank $kennisbank, string $aanbodZelfstandigNaam = 'stekjes'): array
    {
        $hub = $kennisbank->soortHub($slug);
        if ($hub === null) {
            return [];
        }

        $ctas = [
            'plant_label' => $naam,
            'aanbod_zelfstandig_naam' => $aanbodZelfstandigNaam,
            'wilgenwater_url' => route('stektips.artikel', ['slug' => 'wilgenwater']),
            'aanbod_url' => route('aanbod', ['plant' => (string) ($hub['aanbod_plant'] ?? $naam)]),
            'aanbod_plant' => (string) ($hub['aanbod_plant'] ?? $naam),
        ];
        $snoei = $hub['snoei_slug'] ?? null;
        if (is_string($snoei) && $snoei !== '' && $kennisbank->find($snoei) !== null) {
            $ctas['snoei_url'] = route('stektips.artikel', ['slug' => $snoei]);
            $ctas['snoei_label'] = $naam.' snoeien';
        }

        return $ctas;
    }

    /**
     * @param  list<array<string, mixed>>  $soorten
     * @param  array{q: string, categorie: string, seizoen: string, maand: string, locatie: string, soort: string, tag?: string}  $filters
     * @param  list<string>  $catalogSlugs  Slugs uit Plantensoorten (naam/synoniem/Latijn/tikfout)
     * @return list<array<string, mixed>>
     */
    private function filterSoorten(array $soorten, array $filters, array $catalogSlugs = []): array
    {
        // Categorie = manier van vermeerderen (stekken, scheuren, …): soorten waarvoor die manier werkt.
        // Andere categorieën (snoeien, permacultuur, …) gelden alleen voor artikelen.
        $methode = $filters['categorie'];
        if ($methode !== '' && ! isset(Stektips::METHODES[$methode])) {
            return [];
        }
        $stektips = app(Stektips::class);
        $plantensoorten = app(Plantensoorten::class);

        $q = mb_strtolower($filters['q'], 'UTF-8');
        $catalogLookup = array_fill_keys($catalogSlugs, true);
        $seizoen = $filters['seizoen'];
        $maand = (int) $filters['maand'];
        $locatie = $filters['locatie'];
        $soortSlug = $filters['soort'];
        $tag = (string) ($filters['tag'] ?? '');
        $tagSlugs = $tag !== '' ? array_fill_keys($plantensoorten->slugsWithTag($tag), true) : [];

        $out = [];
        foreach ($soorten as $soort) {
            $slug = (string) ($soort['slug'] ?? '');
            if ($soortSlug !== '' && $slug !== $soortSlug) {
                continue;
            }
            if ($tag !== '' && ! isset($tagSlugs[$slug])) {
                continue;
            }
            if ($methode !== '' && ! in_array($methode, $stektips->methodes($soort), true)) {
                continue;
            }

            $categorie = (string) ($soort['categorie'] ?? '');
            $soortLocatie = $categorie === 'kamerplant' ? 'binnen' : 'buiten';
            if ($locatie === 'binnen' && $soortLocatie !== 'binnen') {
                continue;
            }
            if ($locatie === 'buiten' && $soortLocatie !== 'buiten') {
                continue;
            }
            // locatie=beide: toon alle soorten

            if ($seizoen !== '' || ($maand >= 1 && $maand <= 12)) {
                if (! $this->soortMatchesSeason($soort, $seizoen, $maand)) {
                    continue;
                }
            }

            if ($q !== '') {
                $hay = mb_strtolower(implode(' ', [
                    (string) ($soort['naam'] ?? ''),
                    (string) ($soort['latijn'] ?? ''),
                    (string) ($soort['slug'] ?? ''),
                    (string) ($soort['kort'] ?? ''),
                    (string) ($soort['methode'] ?? ''),
                    (string) ($soort['wanneer'] ?? ''),
                    $categorie,
                ]), 'UTF-8');
                $viaCatalogus = $slug !== '' && isset($catalogLookup[$slug]);
                if (! str_contains($hay, $q) && ! $viaCatalogus) {
                    continue;
                }
            }

            $out[] = $soort;
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $soort
     */
    private function soortMatchesSeason(array $soort, string $seizoen, int $maand): bool
    {
        $wanneer = mb_strtolower((string) ($soort['wanneer'] ?? ''), 'UTF-8');
        if ($wanneer === '') {
            return false;
        }

        $map = [
            'lente' => ['lente', 'voorjaar', 'mrt', 'maa', 'apr', 'mei', 'mar', 'apr–', 'lent'],
            'zomer' => ['zomer', 'jun', 'jul', 'aug'],
            'herfst' => ['herfst', 'najaar', 'sep', 'okt', 'nov'],
            'winter' => ['winter', 'dec', 'jan', 'feb', 'nov–feb', 'nov-feb'],
        ];

        if ($seizoen !== '' && isset($map[$seizoen])) {
            $hit = false;
            foreach ($map[$seizoen] as $needle) {
                if (str_contains($wanneer, $needle)) {
                    $hit = true;
                    break;
                }
            }
            if (! $hit) {
                return false;
            }
        }

        if ($maand >= 1 && $maand <= 12) {
            $monthHints = [
                1 => ['jan', 'winter', 'nov–feb', 'nov-feb', 'dec–feb'],
                2 => ['feb', 'winter', 'nov–feb', 'nov-feb'],
                3 => ['mrt', 'maa', 'mar', 'lente', 'voorjaar', 'lente–zomer', 'lente-zomer'],
                4 => ['apr', 'lente', 'voorjaar', 'lente–zomer'],
                5 => ['mei', 'lente', 'voorjaar', 'lente–zomer'],
                6 => ['jun', 'zomer', 'lente–zomer', 'zomer–'],
                7 => ['jul', 'zomer'],
                8 => ['aug', 'zomer', 'aug–sep'],
                9 => ['sep', 'herfst', 'aug–sep', 'najaar'],
                10 => ['okt', 'herfst', 'najaar'],
                11 => ['nov', 'herfst', 'winter', 'nov–feb'],
                12 => ['dec', 'winter', 'nov–feb'],
            ];
            $hit = false;
            foreach ($monthHints[$maand] as $needle) {
                if (str_contains($wanneer, $needle)) {
                    $hit = true;
                    break;
                }
            }
            if (! $hit) {
                return false;
            }
        }

        return true;
    }
}
