@extends('layouts.site')

@section('title', $title)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)

@push('head')
  @if($vereniging)
    @vite(['resources/css/gratis-planten.css', 'resources/css/aanbod.css'])
  @endif
@endpush

@section('content')
<section class="section wrap prose">
  <h1 class="page-title">{{ $org['naam'] }}</h1>
  <p class="muted">{{ $org['plaats'] }}@if(!empty($org['type'])) · {{ $typeLabels[$org['type']] ?? $org['type'] }}@endif</p>

  <p>{{ $org['kort'] }}</p>

  <h2>Bezoek en aanbod controleren</h2>
  <p>Bekijk vóór je bezoek de website van {{ $org['naam'] }}. Controleer daar of je kunt langskomen, of een afspraak nodig is en welke voorwaarden voor het aanbod gelden. Een vermelding in deze gids betekent niet dat alles gratis is.</p>
  <p>Zoek je iets dat iemand gratis weggeeft? Bekijk <a href="{{ route('gratis-planten.index') }}">gratis planten ophalen per stad</a>.</p>

  <p>
    <a href="{{ $org['website'] }}" rel="noopener noreferrer" target="_blank">Website</a>
    ·
    <a href="{{ $org['bron_url'] }}" rel="noopener noreferrer" target="_blank">Bron</a>
    @foreach($extraLinks as $link)
      ·
      @if(!empty($link['external']))
        <a href="{{ $link['url'] }}" rel="noopener noreferrer" target="_blank">{{ $link['label'] }}</a>
      @else
        <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
      @endif
    @endforeach
  </p>

  @if(count($deelplekken) > 0)
    <h2>Op de deelplekkenkaart</h2>
    <ul>
      @foreach($deelplekken as $plek)
        <li>
          {{ $plek->naam }} · {{ $plek->plaats }}
          <span class="muted">({{ $typeLabels[$plek->type] ?? $plek->type }})</span>
        </li>
      @endforeach
    </ul>
    <p><a href="{{ ($org['plaats'] ?? '') !== '' && ($org['plaats'] ?? '') !== 'Nederland' ? route('deelplekken', ['plaats' => $org['plaats']]) : route('deelplekken') }}">Bekijk deelplekken</a></p>
  @else
    <p class="muted">Niet te bezoeken via mijn <a href="{{ route('deelplekken') }}">kaart</a>; zie hun eigen site.</p>
  @endif

  @if($vereniging && $blok)
    @include('partials.vereniging-leden', ['blok' => $blok, 'naam' => $org['naam'], 'slug' => $org['slug']])
  @endif

  @if(count($gerelateerd) > 0)
    <h2>Samenwerking</h2>
    <ul>
      @foreach($gerelateerd as $related)
        <li>
          <a href="{{ app(\App\Services\InitiatiefPaginas::class)->publiekeUrlVoorOrganisatie($related['slug']) }}">{{ $related['naam'] }}</a>
        </li>
      @endforeach
    </ul>
  @endif

  <p class="muted">
    <a href="{{ route('partners') }}#organisaties">Alle organisaties</a> ·
    <a href="{{ route('voor-organisaties.aanmelden') }}">Zelf een plek aanmelden</a>
  </p>
</section>
@endsection
