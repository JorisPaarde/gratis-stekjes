@extends('layouts.site')

@section('title', $title)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)

@section('content')
<section class="section wrap prose">
  <nav class="stektips-breadcrumbs" aria-label="Broodkruimels">
    <ol>
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><span aria-current="page">Gratis tuinplanten</span></li>
    </ol>
  </nav>

  <h1 class="page-title">Gratis tuinplanten, vaste planten en struiken</h1>
  <p class="section-intro">
    Tweedehands planten gratis vinden kan dichtbij: bij leden in de buurt, via plantenasiels die tuinplanten aannemen, of bij een Struikroofactie. Je haalt alles zelf op; er gaat niets de post in.
  </p>

  <h2>Bij mensen in de buurt</h2>
  <p>
    Op <a href="{{ route('aanbod') }}">het aanbod</a> zetten mensen planten, stekjes en zaden die ze kwijt willen. Zoek op plaats of postcode en spreek een ophaalmoment af. Straatadressen staan niet openbaar. Meer per stad vind je op <a href="{{ route('gratis-planten.index') }}">gratis planten ophalen in jouw stad</a>, bijvoorbeeld in
    <a href="{{ route('gratis-planten.show', ['stad' => 'utrecht']) }}">Utrecht</a>,
    <a href="{{ route('gratis-planten.show', ['stad' => 'amersfoort']) }}">Amersfoort</a>,
    <a href="{{ route('gratis-planten.show', ['stad' => 'haarlem']) }}">Haarlem</a>
    of <a href="{{ route('gratis-planten.show', ['stad' => 'leiden']) }}">Leiden</a>.
  </p>

  <h2>Plantenasiels met tuinplanten</h2>
  <p>
    Niet elk plantenasiel neemt tuinplanten aan. <a href="{{ route('organisaties.show', ['slug' => 'plantenasiel-zeist']) }}">Plantenasiel Zeist</a> doet dat wel: daar kun je tuinplanten brengen en tijdens de openingstijden gratis ophalen. Andere asielen, zoals Leiden en Haarlem, richten zich op kamerplanten — check hun pagina of site vóór je langskomt.
  </p>

  <h2>Struikroven</h2>
  <p>
    Bij sloop of renovatie verdwijnt vaak gezond groen. Via <a href="{{ route('struikroven') }}">Struikroven</a> helpen buurtbewoners planten uit de grond te halen voor een tweede leven in hun eigen tuin. Meedoen is gratis; er is geen vaste uitgifteplek en je moet meestal aanmelden voor een actie.
  </p>

  <h2>Zelf vermeerderen: veel vaste planten kun je scheuren</h2>
  <p>
    Heb je zelf een pol die te groot wordt? Scheuren levert meteen sterke planten op om weg te geven. Lees hoe dat werkt bij <a href="{{ route('stektips.artikel', ['slug' => 'scheuren']) }}">scheuren</a> en in de <a href="{{ route('stektips.index') }}">tips per plant</a>.
  </p>
  <p>Soorten die zich makkelijk laten vermeerderen (en waar een tippagina voor is):</p>
  <ul>
    <li><a href="{{ route('stektips.show', ['slug' => 'hosta']) }}">Hosta stekken</a> — scheuren</li>
    <li><a href="{{ route('stektips.show', ['slug' => 'daglelie']) }}">Daglelie stekken</a> — scheuren</li>
    <li><a href="{{ route('stektips.show', ['slug' => 'ooievaarsbek']) }}">Ooievaarsbek stekken</a> — scheuren of basale stek</li>
    <li><a href="{{ route('stektips.show', ['slug' => 'sedum']) }}">Sedum stekken</a> — bladstek, stek of scheuren</li>
    <li><a href="{{ route('stektips.show', ['slug' => 'munt']) }}">Munt stekken</a> — stek in water</li>
    <li><a href="{{ route('stektips.show', ['slug' => 'aardbei']) }}">Aardbei stekken</a> — uitlopers</li>
    <li><a href="{{ route('stektips.show', ['slug' => 'framboos']) }}">Framboos stekken</a> — worteluitlopers</li>
    <li><a href="{{ route('stektips.show', ['slug' => 'zwarte-bes']) }}">Zwarte bes stekken</a> — winterstek</li>
  </ul>

  <h2>Zaden en meer</h2>
  <p>
    Op zoek naar gratis zaden? Ga naar <a href="{{ route('gratis-zaden') }}">gratis zaden</a>.
    Wil je het grotere plaatje (planten, stekjes én zaden) per stad? Start bij <a href="{{ route('gratis-planten.index') }}">gratis planten</a>.
  </p>

  <p class="home-actions">
    <a class="btn" href="{{ route('aanbod') }}">Bekijk het aanbod</a>
    <a class="btn btn-secondary" href="{{ route('account.registreren') }}">Zelf iets aanbieden</a>
  </p>
</section>
@endsection
