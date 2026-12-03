@extends('layouts.site')

@section('title', $title)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)

@section('content')
<section class="section wrap prose">
  <nav class="stektips-breadcrumbs" aria-label="Broodkruimels">
    <ol>
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><span aria-current="page">Gratis zaden</span></li>
    </ol>
  </nav>

  <h1 class="page-title">Gratis zaden ophalen</h1>
  <p class="section-intro">
    Gratis zaden bestellen of laten opsturen gebeurt hier niet. Je haalt zaden zelf op: bij een zadenbibliotheek in de buurt, of bij iemand die zaden deelt via het aanbod.
  </p>

  <h2>Zadenbibliotheken</h2>
  <p>
    Op de kaart staan nu {{ $zadenbibliotheekAantal }} zadenbibliotheken in Nederland en België.
    Dat zijn vaste plekken — vaak in een bibliotheek of bij een tuin — waar je kosteloos zaden kunt meenemen, ruilen en zelf geoogste zaden weer kunt inbrengen.
    Elke locatie heeft een eigen collectie; wat er ligt, hangt af van wat mensen terugbrengen.
  </p>
  <p>
    Bekijk ze op de <a href="{{ route('deelplekken', ['type' => 'zaadbibliotheek']) }}">deelplekkenkaart, gefilterd op zadenbibliotheek</a>.
    Meer over het netwerk lees je bij <a href="{{ route('organisaties.show', ['slug' => 'zadenbibliotheek-nederland']) }}">Zadenbibliotheek Nederland</a>.
  </p>

  <h2>Hoe werkt een zadenbibliotheek?</h2>
  <ul>
    <li>Je neemt zakjes zaden mee zonder te betalen.</li>
    <li>Bij voorkeur breng je later zelf geoogste zaden terug, of je ruilt wat je over hebt.</li>
    <li>Regels kunnen per locatie verschillen (bijvoorbeeld hoeveel zakjes per bezoek). Die staan op de bronpagina van die plek.</li>
    <li>Er gaat niets per post: je komt langs tijdens de openingstijden van die locatie.</li>
  </ul>

  <h2>Zaden van leden in de buurt</h2>
  <p>
    Op <a href="{{ route('aanbod') }}">het aanbod</a> zetten mensen ook zaden klaar om op te halen. Zoek op plaats of plantnaam en spreek een ophaalmoment af. Contactgegevens zie je pas als jullie allebei ja zeggen.
  </p>

  <h2>Zelf zaaien</h2>
  <p>
    Wil je weten wanneer en hoe je zaait? Lees <a href="{{ route('stektips.artikel', ['slug' => 'zaaien']) }}">zaaien</a> in de stektips.
  </p>

  <p class="home-actions">
    <a class="btn" href="{{ route('deelplekken', ['type' => 'zaadbibliotheek']) }}">Zadenbibliotheken op de kaart</a>
    <a class="btn btn-secondary" href="{{ route('aanbod') }}">Aanbod met zaden</a>
  </p>
</section>
@endsection
