<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  @php($siteName = config('site.name'))
  @php($noindex = (bool) config('site.noindex') || app()->environment('staging'))
  @php($accountNoindex = request()->is('account', 'account/*', 'berichtmail/*', 'activatieherinnering/*'))
  @php($documentTitle = \App\Support\SeoTitle::document($__env->yieldContent('title')))
  @php($socialImage = \App\Support\SocialImage::resolve(request()->getPathInfo(), $__env->yieldContent('og_image'), $documentTitle))
  @php($ogImage = $socialImage['url'])
  <title>{{ $documentTitle }}</title>
  <meta name="description" content="@yield('meta_description', config('site.description'))">
  @if($noindex || $accountNoindex)
  <meta name="robots" content="noindex, nofollow">
  @elseif(trim($__env->yieldContent('robots')) !== '')
  <meta name="robots" content="@yield('robots')">
  @else
  <meta name="robots" content="max-image-preview:large">
  @endif
  @hasSection('canonical')
  <link rel="canonical" href="@yield('canonical')">
  @endif
  <meta property="og:type" content="website">
  <meta property="og:locale" content="nl_NL">
  <meta property="og:site_name" content="{{ $siteName }}">
  <meta property="og:title" content="{{ $documentTitle }}">
  <meta property="og:description" content="@yield('meta_description', config('site.description'))">
  @hasSection('canonical')
  <meta property="og:url" content="@yield('canonical')">
  @endif
  <meta property="og:image" content="{{ $ogImage }}">
  <meta property="og:image:width" content="{{ $socialImage['width'] }}">
  <meta property="og:image:height" content="{{ $socialImage['height'] }}">
  <meta property="og:image:type" content="{{ $socialImage['type'] }}">
  <meta property="og:image:alt" content="{{ $socialImage['alt'] }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="{{ $ogImage }}">
  <meta name="twitter:image:alt" content="{{ $socialImage['alt'] }}">
  <meta name="theme-color" content="{{ config('site.theme_color') }}">
  <meta name="application-name" content="{{ $siteName }}">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="{{ $siteName }}">
  <meta name="gp-app-version" content="{{ config('site.version') }}">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="manifest" href="{{ url('/manifest.webmanifest') }}">
  <link rel="icon" href="{{ asset('favicon.ico') }}?v={{ config('site.version') }}" sizes="any">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ config('site.version') }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/icons/icon-192.png') }}?v={{ config('site.version') }}" sizes="192x192">
  <link rel="apple-touch-icon" href="{{ asset('assets/icons/apple-touch-icon.png') }}?v={{ config('site.version') }}">
  @isset($schema)
  <script type="application/ld+json">{!! json_encode(\App\Support\SocialImage::schema($schema, $ogImage), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>
  @endisset
  @stack('head')
</head>
<body class="@yield('body_class')">
  <a class="skip-link" href="#inhoud">Naar inhoud</a>
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="{{ route('home') }}">{{ $siteName }}</a>
      @unless(request()->routeIs('beheer.*'))
        @auth
          @unless(auth()->user()?->isStatsViewer())
            @unless(request()->routeIs('aanbieden'))
              <a class="nav-cta header-cta" href="{{ route('aanbieden') }}"><x-icon name="plus" :size="16" /> Bied aan</a>
            @endunless
          @endunless
        @else
          @php($meetFrom = app(\App\Services\ConversionTracker::class)->normalizePath(request()->getPathInfo()) ?: '/')
          <a class="nav-cta header-cta" href="{{ route('ga.word-lid', ['from' => $meetFrom, 'utm_content' => 'header']) }}"><x-icon name="plus" :size="16" /> Doe mee</a>
        @endauth
      @endunless
      <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="hoofdmenu" data-nav-toggle>
        <x-icon name="menu" :size="18" /> Menu
      </button>
      <nav id="hoofdmenu" class="site-nav" data-nav>
        <a href="{{ route('aanbod') }}"><x-icon name="kaart" :size="16" /> Aanbod</a>
        <a href="{{ route('hoe-werkt-het') }}"><x-icon name="info" :size="16" /> Hoe werkt het</a>
        <a href="{{ route('vermeerderen') }}" @if(request()->routeIs('vermeerderen', 'stektips.*')) aria-current="page" @endif><x-icon name="stekje" :size="16" /> Vermeerderen</a>
        <a href="{{ route('deelplekken') }}" @if(request()->routeIs('deelplekken', 'agenda', 'partners', 'organisaties.*', 'initiatief.show', 'struikroven', 'stekchallenge')) aria-current="page" @endif><x-icon name="locatie" :size="16" /> Plekken &amp; initiatieven</a>
        <a href="{{ route('help-mee') }}" @if(request()->routeIs('help-mee')) aria-current="page" @endif><x-icon name="delen" :size="16" /> Help mee</a>
        <a href="{{ route('in-de-media') }}" @if(request()->routeIs('in-de-media')) aria-current="page" @endif><x-icon name="pagina" :size="16" /> In de media</a>
        @can('see-admin-dashboard')
          <a href="{{ route('beheer.index') }}"><x-icon name="kaart" :size="16" /> Dashboard</a>
        @elsecan('see-stats')
          <a href="{{ route('beheer.statistieken') }}"><x-icon name="kaart" :size="16" /> Statistieken</a>
        @endcan
        @auth
          @if(($ongelezenBerichten ?? 0) > 0)
            <a href="{{ route('account.inbox') }}"><x-icon name="gebruiker" :size="16" /> Account <span class="nav-badge" aria-label="{{ $ongelezenBerichten }} ongelezen {{ $ongelezenBerichten === 1 ? 'bericht' : 'berichten' }}">{{ $ongelezenBerichten }}</span></a>
          @else
            <a href="{{ route('account.index') }}"><x-icon name="gebruiker" :size="16" /> Account</a>
          @endif
          @unless(request()->routeIs('beheer.*'))
            @unless(auth()->user()?->isStatsViewer())
              <a class="nav-cta" href="{{ route('aanbieden') }}"><x-icon name="plus" :size="16" /> Bied iets aan</a>
            @endunless
          @endunless
        @else
          @php($meetFrom = $meetFrom ?? (app(\App\Services\ConversionTracker::class)->normalizePath(request()->getPathInfo()) ?: '/'))
          <a href="{{ route('account.inloggen') }}"><x-icon name="gebruiker" :size="16" /> Inloggen</a>
          <a class="nav-cta" href="{{ route('ga.word-lid', ['from' => $meetFrom, 'utm_content' => 'menu']) }}"><x-icon name="plus" :size="16" /> Doe mee</a>
        @endauth
        <span class="menu-sep" aria-hidden="true"></span>
        <a class="app-link" href="{{ route('voor-organisaties.aanmelden') }}" @if(request()->routeIs('voor-organisaties.aanmelden')) aria-current="page" @endif><x-icon name="locatie" :size="16" /> Plek aanmelden</a>
        <a class="app-link" href="{{ route('app') }}" @if(request()->routeIs('app')) aria-current="page" @endif><x-icon name="telefoon" :size="16" /> Gratis planten als app</a>
      </nav>
    </div>
  </header>
  @auth
    @unless(request()->routeIs('beheer.*'))
      @include('partials.postcode-herinnering')
    @endunless
    @if(request()->is('account', 'account/*') && ! request()->is('account/verwijderen', 'account/export', 'account/welkom', 'account/welkom/*', 'account/gesprek', 'account/gesprek/*'))
      @unless(request()->routeIs('beheer.*'))
        @include('partials.volgende-stap')
      @endunless
    @endif
  @endauth
  <main id="inhoud">
    @if(request()->hasSession() && session('status'))
      <div class="wrap" style="padding-top:1rem">
        <p class="flash {{ session('status_level') === 'warn' ? 'flash-warn' : 'flash-ok' }}" role="status">{{ session('status') }}</p>
      </div>
      @if(str_contains((string) session('status'), 'Gelukt, je aanbod staat online!'))
        <div hidden data-app-balk-na-aanbod></div>
      @endif
    @endif
    @if(request()->hasSession() && session('error'))
      <div class="wrap" style="padding-top:1rem">
        <p class="flash flash-error" role="alert">{{ session('error') }}</p>
      </div>
    @endif
    @yield('content')
  </main>
  <footer class="site-footer">
    <div class="wrap footer-grid">
      <div class="footer-merk">
        <a class="footer-brand" href="{{ route('home') }}">{{ $siteName }}</a>
        <p>Gratis planten, stekjes en zaden delen in Nederland en België. Zelf ophalen, en vaak een praatje erbij.</p>
        @auth
          <p><a class="btn footer-cta" href="{{ route('account.index') }}"><x-icon name="gebruiker" :size="16" /> Mijn account</a></p>
        @else
          @php($meetFromFooter = app(\App\Services\ConversionTracker::class)->normalizePath(request()->getPathInfo()) ?: '/')
          <p><a class="btn footer-cta" href="{{ route('ga.word-lid', ['from' => $meetFromFooter, 'utm_content' => 'footer']) }}"><x-icon name="plus" :size="16" /> Doe mee</a></p>
        @endauth
        <p class="footer-app"><a href="{{ route('app') }}"><x-icon name="telefoon" :size="16" /> Gratis planten als app</a></p>
        <p class="footer-contact"><a href="mailto:{{ config('site.contact_email') }}">{{ config('site.contact_email') }}</a></p>
      </div>
      <nav class="footer-links" aria-label="Footer">
        <div class="footer-kolom">
          <h2>Planten vinden</h2>
          <ul>
            <li><a href="{{ route('aanbod') }}">Aanbod en kaart</a></li>
            <li><a href="{{ route('deelplekken') }}">Deelplekken</a></li>
            <li><a href="{{ route('gratis-planten.index') }}">Gratis planten ophalen in jouw stad</a></li>
            <li><a href="{{ route('gratis-tuinplanten') }}">Gratis tuinplanten</a></li>
            <li><a href="{{ route('gratis-zaden') }}">Gratis zaden</a></li>
            <li><a href="{{ route('agenda') }}">Agenda</a></li>
            <li><a href="{{ route('partners') }}">Initiatieven</a></li>
          </ul>
        </div>
        <div class="footer-kolom">
          <h2>Zelf vermeerderen</h2>
          <ul>
            <li><a href="{{ route('vermeerderen') }}">Planten vermeerderen</a></li>
            <li><a href="{{ route('stektips.artikel', ['slug' => 'stekken']) }}">Stekken</a></li>
            <li><a href="{{ route('stektips.artikel', ['slug' => 'scheuren']) }}">Scheuren</a></li>
            <li><a href="{{ route('stektips.artikel', ['slug' => 'zaaien']) }}">Zaaien</a></li>
            <li><a href="{{ route('stektips.artikel', ['slug' => 'snoeien']) }}">Snoeien</a></li>
            <li><a href="{{ route('stektips.index') }}">Tips per plant</a></li>
            <li><a href="{{ route('hulpmiddelen') }}">Hulpmiddelen</a></li>
            <li><a href="{{ route('invasieve-soorten') }}">Invasieve soorten</a></li>
          </ul>
        </div>
        <div class="footer-kolom">
          <h2>Over Gratis planten</h2>
          <ul>
            <li><a href="{{ route('hoe-werkt-het') }}">Hoe werkt het</a></li>
            <li><a href="{{ route('help-mee') }}">Help mee</a></li>
            <li><a href="{{ route('over') }}">Over</a></li>
            <li><a href="{{ route('in-de-media') }}">In de media</a></li>
            <li><a href="{{ route('voor-organisaties') }}">Voor organisaties</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
            <li><a href="{{ route('privacy') }}">Privacy</a></li>
          </ul>
        </div>
      </nav>
    </div>
    <div class="wrap footer-onder">
      <p class="footer-meta">Gratis en zonder reclame · KvK 90397320 · btw NL004813310B95</p>
    </div>
    {{-- Niet zichtbaar voor bezoekers; deploy-smoke (scripts/deploy-hook-upload.sh) grept op «Versie x.y.z». --}}
    <!-- Versie {{ config('site.version') }} -->
  </footer>
  @include('partials.app-balk')
  @auth
    @unless(request()->is('beheer', 'beheer/*', 'feedback', 'account/gesprek', 'account/gesprek/*'))
      @include('partials.feedback-fab')
    @endunless
  @endauth
  @stack('scripts')
</body>
</html>
