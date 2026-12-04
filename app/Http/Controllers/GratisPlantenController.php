<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Organisaties;
use App\Services\StadAanbod;
use App\Services\StadCatalogus;
use App\Support\RecentAanbod;
use App\Support\SeoOverrides;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class GratisPlantenController extends Controller
{
    public function index(StadCatalogus $catalogus): View
    {
        $site = (string) config('site.name');
        $title = 'Gratis planten ophalen in jouw stad';
        $metaDescription = 'Gratis planten en stekjes ophalen of afhalen per stad in Nederland en België. Ook tweedehands tuinplanten: kies je plaats en haal ze zelf op.';

        return view('pages.gratis-planten-index', [
            'title' => $title,
            'metaDescription' => $metaDescription,
            'canonical' => route('gratis-planten.index'),
            'byLand' => $catalogus->groupedByLandForOverview(),
            'veelGezocht' => $this->veelGezochteSteden($catalogus),
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => $title,
                'url' => route('gratis-planten.index'),
                'description' => $metaDescription,
                'inLanguage' => 'nl',
                'areaServed' => [
                    ['@type' => 'Country', 'name' => 'NL'],
                    ['@type' => 'Country', 'name' => 'BE'],
                ],
                'isPartOf' => [
                    '@type' => 'WebSite',
                    'name' => $site,
                    'url' => url('/'),
                ],
            ],
        ]);
    }

    public function show(
        string $stad,
        StadCatalogus $catalogus,
        StadAanbod $stadAanbod,
        Organisaties $organisaties,
    ): View|Response|RedirectResponse {
        $city = $catalogus->find($stad);
        if ($city === null) {
            abort(404);
        }

        // Automatische stad onder de drempel: geen dunne pagina, wel nette redirect.
        if (($city['bron'] ?? 'vast') === 'auto' && ! $catalogus->isIndexable($city)) {
            return redirect()->route('gratis-planten.index', status: 301);
        }

        $site = config('site.name');
        $title = $catalogus->pageTitle($city);
        $isBe = ($city['country'] ?? 'NL') === 'BE';
        $metaDescription = $catalogus->metaDescription($city);
        $canonical = route('gratis-planten.show', ['stad' => $city['slug']]);
        $faq = $catalogus->faqFor($city);
        $aanbod = $stadAanbod->aanbodWithin($city);
        // Lijst/kop alleen bij genoeg actief aanbod mét foto in de straal; CTAs + kaart blijven.
        $toonAanbod = RecentAanbod::shouldShow($stadAanbod->countWithFotoWithin($city));
        $deelplekken = $stadAanbod->deelplekkenWithin($city);
        // Alleen plantenasiels mét plaatsnaam die bij deze stad hoort (geen
        // buurgemeente binnen de straal — anders verzinnen we een asiel "in" de stad).
        $plantenasiels = $stadAanbod->plantenasielsInStad($city, $deelplekken);
        $nearby = $catalogus->nearby($city);
        $indexable = $catalogus->isIndexable($city);
        $inLanguage = $isBe ? 'nl-BE' : 'nl';
        $areaServed = $isBe
            ? [['@type' => 'Country', 'name' => 'BE']]
            : [['@type' => 'Country', 'name' => 'NL']];

        $relatedOrganisatie = null;
        $relatedConfig = SeoOverrides::stadRelatedOrganisatie((string) $city['slug']);
        if ($relatedConfig !== null && $organisaties->find($relatedConfig['organisatie_slug']) !== null) {
            $relatedOrganisatie = [
                'url' => route('organisaties.show', ['slug' => $relatedConfig['organisatie_slug']]),
                'anchor' => $relatedConfig['anchor'],
                'intro' => $relatedConfig['intro'],
            ];
        }

        $asielBlok = $relatedOrganisatie === null
            ? $this->asielBlok($city, $plantenasiels, $isBe, $stadAanbod, $organisaties)
            : null;

        $faqEntities = array_map(static function (array $item): array {
            $text = (string) $item['antwoord'];
            if (! empty($item['link']['label'])) {
                $text = rtrim($text).' '.$item['link']['label'].'.';
            }

            return [
                '@type' => 'Question',
                'name' => $item['vraag'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $text,
                ],
            ];
        }, $faq);

        return view('pages.gratis-planten-stad', [
            'title' => $title,
            'metaDescription' => $metaDescription,
            'canonical' => $canonical,
            'robots' => $indexable ? null : 'noindex, follow',
            'stad' => $city,
            'aanbod' => $aanbod,
            'aanbodAantal' => count($aanbod),
            'asielBlok' => $asielBlok,
            'toonAanbod' => $toonAanbod,
            'deelplekken' => $deelplekken,
            'plantenasiels' => $plantenasiels,
            'relatedOrganisatie' => $relatedOrganisatie,
            'nearby' => $nearby,
            'faq' => $faq,
            'schema' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebPage',
                        'name' => $title,
                        'url' => $canonical,
                        'description' => $metaDescription,
                        'inLanguage' => $inLanguage,
                        'areaServed' => $areaServed,
                        'isPartOf' => [
                            '@type' => 'WebSite',
                            'name' => $site,
                            'url' => url('/'),
                        ],
                    ],
                    [
                        '@type' => 'FAQPage',
                        'mainEntity' => $faqEntities,
                    ],
                ],
            ],
        ]);
    }

    /**
     * De stadspagina's met het meeste zoekverkeer (Search Console, nov 2026):
     * Amsterdam, Rotterdam, Utrecht en Den Haag. Alleen steden die bestaan.
     *
     * @return list<array<string, mixed>>
     */
    private function veelGezochteSteden(StadCatalogus $catalogus): array
    {
        $steden = [];
        foreach (['amsterdam', 'rotterdam', 'utrecht', 'den-haag'] as $slug) {
            $stad = $catalogus->find($slug);
            if ($stad !== null) {
                $steden[] = $stad;
            }
        }

        return $steden;
    }

    /**
     * Blok «plantenasiel {stad}» voor steden zonder eigen organisatiepagina in
     * de SEO-config. Alleen bestaande deelplek- en organisatiedata:
     * - asiel(s) in de stad zelf: tonen met adres en links;
     * - geen asiel: eerlijk zeggen dat er hier nog geen staat, het
     *   dichtstbijzijnde bekende asiel noemen (met afstand) en vragen of de
     *   bezoeker er een kent. Voor België laten we dit weg, tenzij er in de
     *   stad zelf een asiel staat.
     *
     * @param  array<string, mixed>  $city
     * @param  list<array<string, mixed>>  $plantenasiels  asiels in de stad zelf
     * @return array{in_stad: list<array<string, mixed>>, dichtbij: array<string, mixed>|null}|null
     */
    private function asielBlok(
        array $city,
        array $plantenasiels,
        bool $isBe,
        StadAanbod $stadAanbod,
        Organisaties $organisaties,
    ): ?array {
        if ($plantenasiels !== []) {
            return [
                'in_stad' => array_map(
                    fn (array $p): array => $this->metOrganisatieUrl($p, $organisaties),
                    $plantenasiels
                ),
                'dichtbij' => null,
            ];
        }
        if ($isBe) {
            return null;
        }

        $dichtbij = $stadAanbod->dichtstbijzijndePlantenasiel($city);

        return [
            'in_stad' => [],
            'dichtbij' => $dichtbij !== null ? $this->metOrganisatieUrl($dichtbij, $organisaties) : null,
        ];
    }

    /**
     * Voegt `organisatie_url` toe als er een organisatiepagina is die deze
     * deelplek (op slug) als zijn plek noemt.
     *
     * @param  array<string, mixed>  $plek
     * @return array<string, mixed>
     */
    private function metOrganisatieUrl(array $plek, Organisaties $organisaties): array
    {
        $plek['organisatie_url'] = null;
        $slug = (string) ($plek['slug'] ?? '');
        if ($slug === '') {
            return $plek;
        }
        foreach ($organisaties->all() as $org) {
            $slugs = $org['deelplek_slugs'] ?? [];
            if (is_array($slugs) && in_array($slug, array_map('strval', $slugs), true)) {
                $plek['organisatie_url'] = route('organisaties.show', ['slug' => $org['slug']]);
                break;
            }
        }

        return $plek;
    }
}
