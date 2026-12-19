@extends('layouts.site')

@section('title', $title)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)
@section('og_image', '/assets/og/home.jpg')
@section('body_class', 'page-home')

@push('head')
  @vite(['resources/css/home.css', 'resources/css/nu-te-stekken.css'])
@endpush

@php
  $hero = $hero ?? [];
  $overzicht = $overzicht ?? ['aanbod' => [], 'plekken' => []];
  $aanbodTypeLabels = ['uitdelen' => 'Te geef', 'ophalen' => 'Gezocht'];
@endphp

@section('content')
{{-- 1. Hero: foto, kop, zoeken als hoofdactie, account als tweede actie --}}
<section class="home-hero" aria-labelledby="hero-titel">
  <div class="home-hero-media" aria-hidden="true">
    <x-home-picture id="hero" class="home-hero-pic" :eager="true" :show-credit="false" sizes="100vw" alt="" />
  </div>
  <div class="home-hero-scrim" aria-hidden="true"></div>
  <div class="home-hero-inner">
    <h1 id="hero-titel" class="home-hero-heading">{{ $heading }}</h1>
    @if(!empty($hero['tagline']))
      <p class="home-hero-tagline">{{ $hero['tagline'] }}</p>
    @endif
    @if(!empty($hero['lead']))
      <p class="home-hero-lead">{{ $hero['lead'] }}</p>
    @endif
    <form class="hero-zoek" method="get" action="{{ route('aanbod') }}" role="search">
      <label for="hero-q">Wat of waar zoek je?</label>
      <div class="hero-zoek-veld">
        <input type="text" id="hero-q" name="zoek" maxlength="120" required autocomplete="off" enterkeyhint="search" aria-describedby="hero-zoek-hint" placeholder="Plaats, postcode of plant">
        <button class="btn" type="submit"><x-icon name="zoeken" :size="18" /> Zoek</button>
      </div>
      <p class="hero-zoek-hint" id="hero-zoek-hint">Bijvoorbeeld Haarlem, 8102 of monstera. Of allebei: monstera Haarlem.</p>
    </form>
    <p class="hero-plantzoeker-link"><a href="{{ route('vermeerderen') }}">Zoek je hoe je een plant vermeerdert?</a></p>
    <p class="home-hero-account">
      Zelf iets weggeven?
      <x-word-lid-cta content="home-hero" from="/" class="btn btn-on-dark" />
    </p>
  </div>
</section>

{{-- 2. Drie korte stappen, met een foto per stap --}}
<section class="section wrap home-section" id="hoe-werkt-het" aria-labelledby="hoe-titel">
  <h2 id="hoe-titel">Zo werkt het: een tweedehands plant gratis een nieuw thuis geven</h2>
  <p>Een kamerplant die te groot wordt, een gedeelde vaste tuinplant of een zelfgekweekt stekje: kijk wat iemand in jouw buurt aanbiedt. Het aanbod wisselt; er is geen vaste voorraad. Zoek je een <a href="{{ route('deelplekken') }}">plantenasiel of plantenbieb</a>? Daar vind je vaste plekken om planten te delen.</p>
      <p class="section-intro">Alles is gratis en je haalt het zelf op. Er wordt niets verkocht. <a href="{{ route('gratis-planten.index') }}">Gratis planten ophalen in jouw stad</a>, of specifiek <a href="{{ route('gratis-tuinplanten') }}">gratis tuinplanten</a> en <a href="{{ route('gratis-zaden') }}">gratis zaden</a>.</p>
  <ol class="home-stappen">
    <li class="home-stap">
      <x-home-picture id="zaden" :show-credit="false" sizes="(max-width: 800px) 100vw, 33vw" />
      <h3><span class="home-stap-num" aria-hidden="true">1</span> Zoek of bied aan</h3>
      <p>Kijk wat er in de buurt is, of zet zelf planten, stekjes of zaden online. Met je postcode of plaats, nooit met je straatadres.</p>
    </li>
    <li class="home-stap">
      <x-home-picture id="stappen" :show-credit="false" sizes="(max-width: 800px) 100vw, 33vw" />
      <h3><span class="home-stap-num" aria-hidden="true">2</span> Stuur een bericht</h3>
      <p>Via de site, zonder dat je e-mailadres zichtbaar wordt. Contactgegevens zien jullie alleen als jullie dat allebei willen.</p>
    </li>
    <li class="home-stap">
      <x-home-picture id="delen" :show-credit="false" sizes="(max-width: 800px) 100vw, 33vw" />
      <h3><span class="home-stap-num" aria-hidden="true">3</span> Spreek af en haal op</h3>
      <p>Kies samen een moment en haal het op. Een praatje bij de deur hoort er vaak bij.</p>
    </li>
  </ol>
  <p class="home-meer">Geen invasieve soorten aanbieden, ook niet als klein stekje. <a href="{{ route('invasieve-soorten') }}">Bekijk de lijst</a>.</p>
</section>

{{-- 3. Echt aanbod en vaste deelplekken (alleen wat er is) --}}
@if(count($overzicht['aanbod']) || count($overzicht['plekken']))
<section class="section section--mint home-section" id="in-de-buurt" aria-labelledby="terecht-titel">
  <div class="wrap">
    <div class="home-split">
      <div class="home-split-copy">
        <h2 id="terecht-titel">Hier kun je nu al terecht</h2>
        <p class="section-intro">Bij mensen die iets weggeven, en op vaste plekken zoals zadenbibliotheken, plantenasiels en plantenbiebs.</p>
        @if(count($overzicht['plekken']))
          <ul class="plek-tellingen">
            @foreach($overzicht['plekken'] as $plek)
              <li><a href="{{ $plek['url'] }}">{{ \Illuminate\Support\Str::ucfirst($plek['label']) }}</a></li>
            @endforeach
          </ul>
          <p class="home-meer">Elke week komen er nieuwe deelplekken bij. Ken je er nog een? <a href="{{ route('voor-organisaties.aanmelden') }}">Meld hem aan</a>.</p>
        @endif
        <p class="home-actions">
          <a class="btn" href="{{ route('aanbod') }}"><x-icon name="kaart" :size="18" /> Open de kaart</a>
          <a class="btn btn-secondary" href="{{ route('gratis-planten.index') }}">Gratis planten ophalen in jouw stad</a>
        </p>
      </div>
      <a class="home-split-media home-kaart-preview" href="{{ route('aanbod') }}" aria-label="Naar de kaart met aanbod en deelplekken">
        <x-home-picture id="kaart" :show-credit="false" sizes="(max-width: 800px) 100vw, 45vw" />
      </a>
    </div>

    @if(count($overzicht['aanbod']))
      <h3 class="home-subkop">Net aangeboden</h3>
      <ul class="aanbod-kaarten">
        @foreach($overzicht['aanbod'] as $item)
          @php
            $foto = $item['fotos'][0] ?? null;
            $plaats = trim((string) ($item['locatie_label'] ?? ''));
          @endphp
          <li>
            <a class="aanbod-kaart" href="{{ route('aanbod', $plaats !== '' ? ['q' => $plaats] : []) }}">
              @if($foto && !empty($foto['thumb_url']))
                <img class="aanbod-kaart-foto" src="{{ $foto['thumb_url'] }}" alt="{{ $foto['alt'] ?? '' }}" width="320" height="220" loading="lazy" decoding="async">
              @else
                <span class="aanbod-kaart-foto is-leeg" aria-hidden="true"><x-icon name="plant" :size="32" /></span>
              @endif
              <span class="aanbod-kaart-body">
                <span class="badge">{{ $aanbodTypeLabels[$item['type'] ?? ''] ?? ($item['type'] ?? '') }}</span>
                <span class="aanbod-kaart-tekst">{{ \Illuminate\Support\Str::limit((string) ($item['tekst'] ?? ''), 90) }} @include('partials.aanbod-aantal', ['aantal' => $item['aantal'] ?? 1])</span>
                <span class="aanbod-kaart-meta">{{ $item['voornaam'] ?? '' }}@if($plaats !== '') · {{ $plaats }}@endif</span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>
      <p class="home-meer"><a href="{{ route('aanbod') }}">Bekijk al het aanbod op de kaart</a></p>
    @endif
  </div>
</section>
@endif

{{-- 4. Waarom: het verhaal achter de site (tekst van /over) --}}
<section class="section wrap home-section" id="waarom" aria-labelledby="waarom-titel">
  <div class="home-split home-split--rev">
    <div class="home-split-copy">
      <h2 id="waarom-titel">Waarom Gratis planten</h2>
      <p class="home-verhaal">Te veel goede planten verdwijnen op de compost of in de kliko, terwijl iemand in de buurt er blij mee zou zijn. En vaak koop je iets nieuws, terwijl een stekje van een buur net zo goed was geweest.</p>
      <p class="home-verhaal">Daarom deze site: meer groen, en meer contact tussen mensen die het delen. Zonder reclame en zonder dat er iets verkocht wordt.</p>
      <p><a href="{{ route('over') }}">Lees meer over het idee</a></p>
    </div>
    <div class="home-split-media">
      <x-home-picture id="stekjes" :show-credit="false" sizes="(max-width: 800px) 100vw, 45vw" />
    </div>
  </div>
</section>

{{-- 5. Seizoenstips --}}
@if($nuTeStekken)
  @include('partials.nu-te-stekken', ['nuTeStekken' => $nuTeStekken, 'headingId' => 'nu-te-stekken-titel'])
@endif

@include('partials.ervaringen-home')

{{-- 6. Doe mee --}}
<section class="home-signup" id="doe-mee" aria-labelledby="doe-mee-titel">
  <div class="wrap home-signup-inner">
    <div class="home-signup-copy">
      <h2 id="doe-mee-titel">Doe mee, het is gratis</h2>
      <p>Met één account kun je iets aanbieden én iets ophalen. Of help op een andere manier: een poster, een bericht of doorvertellen helpt al.</p>
      <p class="home-actions">
        <x-word-lid-cta content="home-doe-mee" from="/" />
        <a class="btn btn-on-dark" href="{{ route('help-mee') }}"><x-icon name="delen" :size="18" /> Help mee</a>
      </p>
    </div>
    <div class="home-signup-media" aria-hidden="true">
      <x-home-picture id="aanmelden" :show-credit="false" sizes="(max-width: 800px) 100vw, 40vw" />
    </div>
  </div>
</section>

{{-- 8. Initiatieven om aan mee te doen --}}
@php
  $meedoen = app(\App\Services\UitgelichteInitiatieven::class)->all();
@endphp
@if(count($meedoen))
<section class="section wrap home-section home-meedoen" id="ook-meedoen" aria-labelledby="ook-meedoen-titel">
  <h2 id="ook-meedoen-titel">Hier kun je ook aan meedoen</h2>
  <ul class="home-meedoen-kaarten">
    @foreach($meedoen as $init)
      <li>
        <a class="home-meedoen-kaart" href="{{ $init['pagina_url'] ?? (route('partners').'#'.$init['anker']) }}" aria-labelledby="meedoen-{{ $init['anker'] }}">
          @if($init['afbeelding'])
            @include('partials.initiatief-foto', ['afbeelding' => $init['afbeelding']])
          @else
            @include('partials.illustraties.stek', ['naam' => $init['illustratie']])
          @endif
          <span class="home-meedoen-tekst">
            <strong id="meedoen-{{ $init['anker'] }}">{{ $init['naam'] }}</strong>
            <span>{{ $init['kort'] }}</span>
            <span class="home-meedoen-link">Lees meer <span aria-hidden="true">→</span></span>
          </span>
        </a>
      </li>
      {{-- Tuinverenigingen naast STEKchallenge: zelfde fotokaartstijl; geen nieuw item op /initiatieven. --}}
      @if($init['anker'] === 'stekchallenge')
        <li>
          <a class="home-meedoen-kaart" href="{{ route('tuinverenigingen') }}" aria-labelledby="meedoen-tuinverenigingen">
            <figure class="init-foto">
              <picture>
                <source type="image/webp" srcset="/assets/images/tuinverenigingen/dreef-640.webp 640w, /assets/images/tuinverenigingen/dreef-960.webp 960w, /assets/images/tuinverenigingen/dreef-1280.webp 1280w" sizes="(min-width: 760px) 45vw, 92vw">
                <img src="/assets/images/tuinverenigingen/dreef-1280.jpg" srcset="/assets/images/tuinverenigingen/dreef-1280.jpg 1280w" sizes="(min-width: 760px) 45vw, 92vw" width="800" height="600" loading="lazy" decoding="async" alt="Volkstuinen bij de Dreef in Enkhuizen: tuintjes langs het water met kassen en bomen">
              </picture>
              <figcaption>Foto: Gouwenaar</figcaption>
            </figure>
            <span class="home-meedoen-tekst">
              <strong id="meedoen-tuinverenigingen">Voor tuinverenigingen</strong>
              <span>Laat leden planten en stekjes met elkaar delen.</span>
              <span class="home-meedoen-link">Bekijk hoe het werkt <span aria-hidden="true">→</span></span>
            </span>
          </a>
        </li>
      @endif
    @endforeach
  </ul>
</section>
@endif

<section class="wrap home-credits" aria-label="Fotoverantwoording">
  @php
    $fotoCredits = collect(json_decode((string) file_get_contents(resource_path('data/foto-credits.json')), true)['fotos'] ?? [])
      ->filter(fn ($f) => ! empty($f['attribution_required']));
  @endphp
  <p class="muted home-credits-text">
    Foto’s:
    @foreach($fotoCredits as $f)
      <a href="{{ $f['bron_url'] }}" rel="noopener noreferrer">{{ $f['maker'] }}</a>
      (<a href="{{ $f['licentie_url'] }}" rel="noopener noreferrer license">{{ $f['licentie'] }}</a>)@if(! $loop->last),@endif
    @endforeach
    via Wikimedia Commons; overige foto’s via Pexels.
    Kaart © <a href="https://www.openstreetmap.org/copyright" rel="noopener noreferrer">OpenStreetMap</a>-bijdragers.
  </p>
</section>
@endsection
