<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Deelplek;
use App\Models\Vereniging;
use App\Services\AanbodSearch;
use App\Services\Deelplekken;
use App\Services\InitiatiefPaginas;
use App\Services\Organisaties;
use App\Services\VerenigingService;
use App\Support\SeoOverrides;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OrganisatieController extends Controller
{
    public function show(
        string $slug,
        Organisaties $organisaties,
        Deelplekken $deelplekken,
        VerenigingService $verenigingen,
        AanbodSearch $search,
        InitiatiefPaginas $initiatieven,
    ): View|Response|RedirectResponse {
        $org = $organisaties->find($slug);
        $vereniging = $verenigingen->publiek($slug);
        if ($org === null) {
            if ($vereniging === null || $vereniging->json_slug !== null) {
                abort(404);
            }

            return view('pages.vereniging-show', [
                'title' => $vereniging->naam.' in '.$vereniging->plaats,
                'metaDescription' => 'Gratis planten, stekjes en zaden van leden van '.$vereniging->naam.' ('.$vereniging->plaats.'). Zelf ophalen, met een praatje erbij.',
                'canonical' => $vereniging->url(),
                'vereniging' => $vereniging,
                'blok' => $verenigingen->ledenBlok($vereniging, $search),
            ]);
        }

        // Organisatie met initiatiefpagina: canonieke URL is /{initiatief_slug}.
        $init = $initiatieven->findByOrganisatieSlug($slug);
        if ($init !== null && $init->heeftPagina()) {
            return redirect()->to(route('initiatief.show', ['slug' => $init->initiatief_slug]), 301);
        }

        $deelplekSlugs = is_array($org['deelplek_slugs'] ?? null) ? $org['deelplek_slugs'] : [];
        $deelplekkenRows = $deelplekSlugs === []
            ? collect()
            : collect(Deelplek::query()
                ->visible()
                ->whereIn('slug', $deelplekSlugs)
                ->orderBy('plaats')
                ->orderBy('naam')
                ->get());

        $gerelateerd = [];
        foreach ($org['gerelateerde_slugs'] ?? [] as $relatedSlug) {
            if (! is_string($relatedSlug) || $relatedSlug === '' || $relatedSlug === $slug) {
                continue;
            }
            $related = $organisaties->find($relatedSlug);
            if ($related !== null) {
                $gerelateerd[] = $related;
            }
        }

        $extraLinks = [];
        foreach ($org['links'] ?? [] as $link) {
            if (! is_array($link)) {
                continue;
            }
            $label = trim((string) ($link['label'] ?? ''));
            $url = trim((string) ($link['url'] ?? ''));
            $external = (bool) preg_match('#^https?://#i', $url);
            $internal = (bool) preg_match('#^/[A-Za-z0-9._~/-]*$#', $url);
            if ($label === '' || $url === '' || (! $external && ! $internal)) {
                continue;
            }
            $extraLinks[] = ['label' => $label, 'url' => $url, 'external' => $external];
        }

        $naam = (string) $org['naam'];
        $kort = (string) ($org['kort'] ?? '');
        $meta = (string) ($org['meta_description'] ?? '');
        if ($meta === '') {
            $meta = $kort !== '' ? $kort : $naam.': organisatie rond gratis planten delen.';
        }
        $title = SeoOverrides::organisatieTitle($slug, $naam);
        $meta = SeoOverrides::organisatieDescription($slug, $meta);

        if ($slug === 'plantenasiel-haarlem') {
            return view('pages.plantenasiel-haarlem', [
                'title' => $title,
                'metaDescription' => $meta,
                'canonical' => route('organisaties.show', ['slug' => $slug]),
                'org' => $org,
                'deelplekken' => $deelplekkenRows,
                'extraLinks' => $extraLinks,
                'typeLabels' => $deelplekken->typeLabels(),
                'initiatief' => $init,
            ]);
        }

        if ($slug === 'plantenasiel-leiden') {
            return view('pages.plantenasiel-leiden', [
                'title' => $title,
                'metaDescription' => $meta,
                'canonical' => route('organisaties.show', ['slug' => $slug]),
                'org' => $org,
                'deelplekken' => $deelplekkenRows,
                'extraLinks' => $extraLinks,
                'typeLabels' => $deelplekken->typeLabels(),
                'initiatief' => $init,
            ]);
        }

        if ($slug === 'plantenhuis-utrecht') {
            return view('pages.plantenasiel-utrecht', [
                'title' => $title,
                'metaDescription' => $meta,
                'canonical' => route('organisaties.show', ['slug' => $slug]),
                'org' => $org,
                'deelplekken' => $deelplekkenRows,
                'extraLinks' => $extraLinks,
                'typeLabels' => $deelplekken->typeLabels(),
                'initiatief' => $init,
            ]);
        }

        if ($slug === 'steenbreek') {
            return view('pages.steenbreek', [
                'title' => $title,
                'metaDescription' => $meta,
                'canonical' => route('organisaties.show', ['slug' => $slug]),
                'org' => $org,
                'extraLinks' => $extraLinks,
                'initiatief' => $init,
            ]);
        }

        return view('pages.organisatie-show', [
            'title' => $title,
            'metaDescription' => $meta,
            'canonical' => route('organisaties.show', ['slug' => $slug]),
            'org' => $org,
            'deelplekken' => $deelplekkenRows,
            'gerelateerd' => $gerelateerd,
            'extraLinks' => $extraLinks,
            'typeLabels' => $deelplekken->typeLabels(),
            'vereniging' => $vereniging,
            'blok' => $vereniging !== null ? $verenigingen->ledenBlok($vereniging, $search) : null,
        ]);
    }

    /** Printbare poster met QR-code naar de pagina van de vereniging of organisatie. */
    public function poster(string $slug, Organisaties $organisaties, VerenigingService $verenigingen): View
    {
        $org = $organisaties->find($slug);
        $vereniging = $verenigingen->publiek($slug);
        if ($org === null && $vereniging === null) {
            abort(404);
        }
        $naam = $org !== null ? (string) $org['naam'] : $vereniging->naam;

        return view('pages.vereniging-poster', [
            'title' => 'Poster '.$naam,
            'metaDescription' => 'Poster met QR-code voor '.$naam.'.',
            'canonical' => route('organisaties.show', ['slug' => $slug]),
            'naam' => $naam,
            'url' => route('organisaties.show', ['slug' => $slug]),
        ]);
    }
}
