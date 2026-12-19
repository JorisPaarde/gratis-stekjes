@extends('layouts.site')

@section('title', $title)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)

@push('head')
  @vite(['resources/css/struikroven.css'])
@endpush

@section('content')
@php
  $intro = $initiatief?->introAlineas() ?? [];
  $ruilen = $initiatief?->ruilenAlineas() ?? [];
  $introTitel = trim((string) ($initiatief?->intro_titel ?? ''));
@endphp
<section class="section wrap prose plantenasiel-page">
  <h1 class="page-title">{{ $org['naam'] }}</h1>
  <p class="muted">{{ $org['plaats'] }} · Plantenasiel</p>
  <p class="section-intro">Hazewindsteeg 2 (Broedplaats Hazewind), Leiden. Vrijdag 14.00–17.00 uur; elke eerste zaterdag van de maand 13.00–16.00 uur.</p>

  @if($introTitel !== '')
    <h2>{{ $introTitel }}</h2>
  @endif
  @foreach($intro as $alinea)
    <p>{{ $alinea }}</p>
  @endforeach

  @if(count($ruilen) > 0)
    <h2>Planten brengen of ophalen</h2>
    @foreach($ruilen as $alinea)
      <p>{{ $alinea }}</p>
    @endforeach
  @endif

  <h2>Wat controleer je vóór je bezoek?</h2>
  <p>Bekijk op de website van Plantenasiel Leiden of de openingstijden nog kloppen en welke planten je kunt brengen of ophalen. Het aanbod wisselt. Neem eventueel een tas of doos mee om een plant rechtop te vervoeren.</p>
  <p>Liever rechtstreeks bij iemand afhalen? Bekijk <a href="{{ route('gratis-planten.show', ['stad' => 'leiden']) }}">gratis planten en stekjes in Leiden</a>.</p>

  <h2>Een plant aanbieden</h2>
  <p>Heb je een plant die niet meer in huis past? Breng die tijdens de openingstijden naar Broedplaats Hazewind. Op de site van Goed Leiden staat dat oude planten daar met zorg worden opgevangen. Twijfel je of je plant past? Kijk op hun website of stuur een bericht via Facebook of Instagram.</p>

  <p>
    <a href="{{ $org['website'] }}" rel="noopener noreferrer" target="_blank">Website</a>
    @foreach($extraLinks as $link)
      · <a href="{{ $link['url'] }}" @if($link['external']) rel="noopener noreferrer" target="_blank" @endif>{{ $link['label'] }}</a>
    @endforeach
  </p>

  @if(count($deelplekken) > 0)
    <h2>Op de deelplekkenkaart</h2>
    <p><a href="{{ route('deelplekken', ['plaats' => $org['plaats']]) }}">Bekijk de deelplek op de kaart</a></p>
  @endif

  <h2>Planten gratis weggeven?</h2>
  <p>Zet je planten, stekjes of zaden op Gratis planten en deel ze met iemand in de buurt.</p>
  <div class="struikroven-ctas" role="group" aria-label="Planten delen via Gratis planten">
    <a class="btn struikroven-cta" href="{{ route('aanbieden') }}">Planten aanbieden</a>
    <a class="btn btn-secondary struikroven-cta" href="{{ route('aanbod') }}">Planten zoeken in de buurt</a>
  </div>
  <p class="muted">Zoeken kan zonder account. Aanbieden vraagt een gratis account.</p>

  <p class="muted">
    <a href="{{ route('partners') }}#organisaties">Alle organisaties</a> ·
    <a href="{{ route('voor-organisaties.aanmelden') }}">Zelf een plek aanmelden</a>
  </p>
</section>
@endsection
