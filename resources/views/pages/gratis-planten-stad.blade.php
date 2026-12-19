@extends('layouts.site')

@section('title', $title)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)
@if(!empty($robots))
@section('robots', $robots)
@endif
@section('og_image', is_file(public_path('assets/og/stad/'.$stad['slug'].'.jpg')) ? '/assets/og/stad/'.$stad['slug'].'.jpg' : '/assets/og/gratis-planten.jpg')
@section('body_class', 'page-gratis-planten-stad')

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script>
    window.STEKJES_STAD = {
      lat: @json($stad['lat']),
      lng: @json($stad['lng']),
      straal_km: @json($stad['straal_km']),
      naam: @json($stad['naam']),
      aanbod: @json($aanbod),
      deelplekken: @json($deelplekken)
    };
  </script>
  @vite(['resources/css/gratis-planten.css', 'resources/css/aanbod.css'])
@endpush

@section('content')
<section class="section wrap gratis-planten-stad">
  <p class="gp-breadcrumb"><a href="{{ route('gratis-planten.index') }}">Alle steden</a> · {{ $stad['provincie'] }}</p>
  <h1 class="page-title">{{ $title }}</h1>
  <p class="section-intro">{{ $stad['intro'] }}</p>
  <p>Lees de aanbieding en spreek via een bericht af waar en wanneer je de plant ophaalt. Vraag of je een pot of tas moet meenemen. Bij vaste deelplekken controleer je eerst de eigen website voor bezoekafspraken en voorwaarden. Wil je buiten {{ $stad['naam'] }} zoeken? Bekijk <a href="{{ route('gratis-planten.index') }}">gratis planten ophalen per stad</a>.</p>

  @if(!empty($relatedOrganisatie))
    <aside class="gp-related-org" aria-label="Gerelateerde organisatie">
      <p class="gp-related-org__intro">{{ $relatedOrganisatie['intro'] }}</p>
      <p class="gp-related-org__link">
        <a href="{{ $relatedOrganisatie['url'] }}">{{ $relatedOrganisatie['anchor'] }}</a>
      </p>
    </aside>
  @endif

  <div class="gp-layout">
    <div>
      <div class="gp-stad-status" data-aanbod-aantal="{{ $aanbodAantal }}">
        <p class="gp-stad-status__regel">
          @if($aanbodAantal === 0)
            Nu staat er niets online rond {{ $stad['naam'] }}. Zet jij iets neer, dan zien je buren het hier.
          @elseif($aanbodAantal === 1)
            Nu staat er 1 aanbieding online rond {{ $stad['naam'] }}. <a href="#kaart-titel">Bekijk de aanbieding op de kaart</a>.
          @else
            Nu staan er {{ $aanbodAantal }} aanbiedingen online rond {{ $stad['naam'] }}. <a href="#kaart-titel">Bekijk ze op de kaart</a>.
          @endif
        </p>
        <p class="gp-stad-status__acties">
          @auth
            <a class="btn btn-secondary" href="{{ route('account.aanbod') }}">Zelf iets aanbieden</a>
          @else
            <a class="btn btn-secondary" href="{{ route('account.registreren') }}">Zelf iets aanbieden</a>
          @endauth
          <a href="{{ route('aanbod', ['q' => $stad['naam']]) }}">Zoek verder rond {{ $stad['naam'] }}</a>
        </p>
      </div>
      @if($aanbodAantal === 0)
        <aside class="gp-stad-hulp gp-stad-hulp--leeg" aria-labelledby="stad-hulp-leeg-titel">
          <h2 id="stad-hulp-leeg-titel">Staat er nog niets in {{ $stad['naam'] }}?</h2>
          <p>Dan kun je zelf iets aanbieden, zodat buren het hier zien. Op de kaart en in de lijst hieronder staan vaste deelplekken in of bij {{ $stad['naam'] }}, als die bekend zijn. Je kunt ook verder zoeken op de <a href="{{ route('aanbod') }}">aanbodkaart</a>.</p>
        </aside>
      @endif
      @if(!empty($toonAanbod))
        <h2 id="aanbod-titel">Actueel aanbod</h2>
        @include('partials.aanbod-lijst', ['items' => $aanbod])
      @endif
    </div>

    <div>
      <h2 id="kaart-titel">Kaart rond {{ $stad['naam'] }}</h2>
      <div id="stad-kaart" class="gp-kaart" role="img" aria-label="Kaart rond {{ $stad['naam'] }} met ongeveer de plekken waar je iets kunt ophalen"></div>
      <p class="muted gp-kaart-note">
        <span class="gp-legenda"><span class="gp-legenda-teken gp-legenda-teken--aanbod" aria-hidden="true"></span> Aanbod van leden (rondje)</span>
        <span class="gp-legenda"><span class="gp-legenda-teken gp-legenda-teken--deelplek" aria-hidden="true"></span> Vaste deelplek (ruit)</span>
        <span class="gp-legenda"><span class="gp-legenda-teken gp-legenda-teken--midden" aria-hidden="true"></span> Midden van {{ $stad['naam'] }} (ring)</span>
        <br>De kaart toont ook vaste deelplekken, dus je kunt markers zien als er nog geen aanbod is. Plekken zijn bij benadering, binnen ongeveer {{ (int) $stad['straal_km'] }} km van het centrum · © OpenStreetMap.
      </p>
    </div>
  </div>

  @if(!empty($asielBlok))
    <section class="gp-asiel" aria-labelledby="asiel-titel">
      <h2 id="asiel-titel">Plantenasiel {{ $stad['naam'] }}</h2>
      @if(count($asielBlok['in_stad']) > 0)
        <p>In {{ $stad['naam'] }} staat een plantenasiel waar je planten kunt brengen of ophalen. Kijk vóór je gaat op de website van de plek of ze open zijn.</p>
        <ul class="gp-asiel__lijst">
          @foreach($asielBlok['in_stad'] as $asiel)
            <li>
              <strong>{{ $asiel['naam'] }}</strong>
              @if(!empty($asiel['adres']))
                <span class="muted"> · {{ $asiel['adres'] }}</span>
              @endif
              <span class="gp-asiel__links">
                @if(!empty($asiel['organisatie_url']))
                  <a href="{{ $asiel['organisatie_url'] }}">{{ \App\Support\BronLabel::OVER_DEZE_PLEK }}</a>
                @endif
                @if(!empty($asiel['bron_url']))
                  <a href="{{ $asiel['bron_url'] }}" rel="noopener noreferrer" target="_blank">{{ \App\Support\BronLabel::WEBSITE }}</a>
                @endif
              </span>
            </li>
          @endforeach
        </ul>
      @else
        <p>Een plantenasiel in {{ $stad['naam'] }} staat hier nog niet.
          @if(!empty($asielBlok['dichtbij']))
            @php
              $dichtbij = $asielBlok['dichtbij'];
              $km = (float) $dichtbij['afstand_km'];
              $kmTekst = $km >= 10 ? (string) round($km) : str_replace('.', ',', (string) round($km, 1));
            @endphp
            Het dichtstbijzijnde dat ik ken is <strong>{{ $dichtbij['naam'] }}</strong>@if(!empty($dichtbij['plaats'])) in {{ $dichtbij['plaats'] }}@endif, ongeveer {{ $kmTekst }} km hemelsbreed van het centrum van {{ $stad['naam'] }}.
          @endif
        </p>
        @if(!empty($asielBlok['dichtbij']))
          <p class="gp-asiel__links">
            @if(!empty($asielBlok['dichtbij']['organisatie_url']))
              <a href="{{ $asielBlok['dichtbij']['organisatie_url'] }}">{{ \App\Support\BronLabel::OVER_DEZE_PLEK }}</a>
            @endif
            @if(!empty($asielBlok['dichtbij']['bron_url']))
              <a href="{{ $asielBlok['dichtbij']['bron_url'] }}" rel="noopener noreferrer" target="_blank">{{ \App\Support\BronLabel::WEBSITE }}</a>
            @endif
          </p>
        @endif
        <p>Ken je er een in {{ $stad['naam'] }}? <a href="{{ route('voor-organisaties.aanmelden') }}">Meld hem aan</a>. Na controle wordt hij zichtbaar op de kaart.</p>
      @endif
    </section>
  @endif

  <section class="gp-stad-hulp gp-stad-hulp--tips" aria-labelledby="stad-hulp-tips-titel">
    <h2 id="stad-hulp-tips-titel" class="visually-hidden">Ophalen en weggeven</h2>
    <div class="gp-stad-hulp__blok">
      <h3 id="stad-hulp-ophalen-titel">Zo haal je een plant op</h3>
      <p>Kijken wat er in {{ $stad['naam'] }} staat, kan zonder account. Voor een bericht maak je een gratis account; je e-mailadres blijft verborgen. Spreek samen een moment af en haal de plant zelf op: er wordt niets verstuurd en er wordt niets verkocht.</p>
      <p>Neem eventueel een tasje of potje mee. Als wortels bloot liggen, houd ze afgedekt en vochtig, uit zon en wind. Spreek af op een plek die voor jou veilig voelt.</p>
    </div>
    <div class="gp-stad-hulp__blok">
      <h3 id="stad-hulp-weggeven-titel">Zo geef je een plant weg</h3>
      <p>Met hetzelfde account zet je een plant, stekje of zaden online. Je vult je postcode of plaats in. Op de kaart en bij je aanbod staat nooit je straatadres. Je aanbod blijft 60 dagen zichtbaar in zoeken en op de kaart. Je krijgt een mail om het met één klik te verlengen; in je account kan dat ook. Bied geen <a href="{{ route('invasieve-soorten') }}">invasieve soorten</a> aan.</p>
    </div>
  </section>

  <section class="gp-deelplekken" aria-labelledby="deelplekken-titel">
    <h2 id="deelplekken-titel">
      @if(($stad['country'] ?? 'NL') === 'BE')
        Zadenbibs en deelplekken in of bij {{ $stad['naam'] }}
      @elseif(!empty($plantenasiels))
        Plantenasiel en deelplekken in of bij {{ $stad['naam'] }}
      @else
        Deelplekken in of bij {{ $stad['naam'] }}
      @endif
    </h2>
    @if(count($deelplekken) > 0)
      <p class="section-intro">
        @if(($stad['country'] ?? 'NL') === 'BE')
          Vaste zadenbibs en andere deelplekken, naast het aanbod van mens tot mens. De gegevens komen uit openbare bronnen.
        @else
          Vaste plekken om planten of zaden te delen, naast het aanbod van mens tot mens. De gegevens komen uit openbare bronnen.
        @endif
      </p>
      <ul class="gp-deelplek-lijst">
        @foreach($deelplekken as $plek)
          @php
            $stadPlekKey = 'deelplek:'.($plek['id'] ?? $plek['naam']);
          @endphp
          <li>
            <strong>{{ $plek['naam'] }}</strong>
            <span class="muted">
              {{ $plek['type_label'] }}
              @if($plek['plaats'])
                · {{ $plek['plaats'] }}
              @endif
              @if(isset($plek['afstand_km']))
                · ongeveer {{ $plek['afstand_km'] }} km van het centrum
              @endif
            </span>
            · <button type="button" class="zoek-regel-meer-knop" data-plek-open="{{ $stadPlekKey }}" aria-haspopup="dialog">Over deze plek</button>
            @if(!empty($plek['bron_url']))
              · <a href="{{ $plek['bron_url'] }}" rel="noopener noreferrer" target="_blank">{{ \App\Support\BronLabel::WEBSITE }}</a>
            @endif
          </li>
        @endforeach
      </ul>
      <script type="application/json" data-plek-items>{!! json_encode(array_map(function ($plek) {
          return $plek + ['kind' => 'deelplek', 'key' => 'deelplek:'.($plek['id'] ?? $plek['naam'])];
      }, $deelplekken), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @else
      <p class="section-intro">Ik ken geen vaste deelplek binnen ongeveer {{ (int) $stad['straal_km'] }} km. Misschien wel elders in {{ $stad['provincie'] }} of in de rest van het land.</p>
    @endif
    <p>
      <a href="{{ route('deelplekken', ['plaats' => $stad['naam']]) }}">Deelplekken bij {{ $stad['naam'] }}</a>
      @if(!empty($plantenasiels))
        · <a href="{{ route('deelplekken', ['plaats' => $stad['naam'], 'type' => 'plantenasiel']) }}">Plantenasiels bij {{ $stad['naam'] }}</a>
      @endif
      · <a href="{{ route('deelplekken', ['provincie' => $stad['provincie']]) }}">Alle deelplekken in de provincie {{ $stad['provincie'] }}</a>
      · <a href="{{ route('deelplekken') }}">Alle deelplekken</a>
    </p>
  </section>

  @if(count($nearby) > 0)
    <section class="gp-nearby" aria-labelledby="nearby-titel">
      <h2 id="nearby-titel">Nabije steden</h2>
      <ul class="gp-stad-lijst gp-stad-lijst--inline">
        @foreach($nearby as $n)
          <li>
            <a href="{{ route('gratis-planten.show', ['stad' => $n['slug']]) }}">
              @if(($n['country'] ?? 'NL') === 'BE')
                Gratis planten, stekjes en zaden in {{ $n['naam'] }}
              @else
                Gratis planten en stekjes in {{ $n['naam'] }}
              @endif
            </a>
            <span class="muted"> (ongeveer {{ $n['afstand_km'] }} km)</span>
          </li>
        @endforeach
      </ul>
      <p><a href="{{ route('gratis-planten.index') }}">Alle steden</a></p>
    </section>
  @endif

  <section class="gp-faq" aria-labelledby="faq-titel">
    <h2 id="faq-titel">Veelgestelde vragen</h2>
    <div class="gp-faq-list">
      @foreach($faq as $item)
        <details class="gp-faq-item">
          <summary>{{ $item['vraag'] }}</summary>
          <p>{{ $item['antwoord'] }}</p>
          @if(!empty($item['link']['pad']) && !empty($item['link']['label']))
            <p><a href="{{ url($item['link']['pad']) }}">{{ $item['link']['label'] }}</a></p>
          @endif
        </details>
      @endforeach
    </div>
  </section>
</section>
@endsection

@push('scripts')
  @vite(['resources/js/stad-kaart.js'])
@endpush
