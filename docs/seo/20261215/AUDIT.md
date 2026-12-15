# Broncontrole en uitgangssituatie

Broncode: origin/staging b8c94e3d, vóór deze wijzigingen. Routes staan in routes/web.php. Title-opbouw loopt via layouts/site.blade.php en App\Support\SeoTitle (merksuffix alleen als de totale title ≤60 tekens blijft). Canonicals komen uit de controller. Live curl naar gratisplanten.nl faalde op DNS; dit is een repo-audit, geen bevestiging van live openingstijden of database-inhoud.

## Renderpaden

- Home: PageController::home → config/homepage.php → pages/home.blade.php. Dynamisch aanbod via HomeOverzicht; tekst in config/Blade.
- Steden: GratisPlantenController::index/show → StadCatalogus/Steden + data/steden.json → pages/gratis-planten-index/stad.blade.php. Aanbod/deelplekken dynamisch uit DB; FAQ en asielkoppeling uit services/config. Stadtitle standaard “Gratis planten en stekjes in {naam}”; meta varieert met aanbod, plaats/provincie; geen vaste voorraad.
- Organisaties: OrganisatieController::show → Organisaties + InitiatiefPaginas → data/organisaties.json en config/seo.php. Leiden/Haarlem hebben eigen views; overige generieke pages/organisatie-show. Initiatiefteksten komen in deze branch uit JSON, niet uit DB. Zonder JSON-organisatie alleen een bestaande publieke Vereniging uit DB; anders 404. Struikroven redirect op basis van initiatiefslug, Plant voor Plant expliciete 301 in routes.
- Soort: StektipsController::show → Stektips → data/stektips.json (synchroon met soorten/{slug}.json) → pages/stektips-show.blade.php. Title gebruikt seo_title of naam + werkwoord + gratis-aanbodnaam; H1 h1 of naam + werkwoord + “zo doe je het”. Meta gebruikt override of gegenereerde soort/methodebeschrijving (max 160). Stappen komen al uit wanneer/welk_hout/lengte_snit/water_grond/licht/water/klaar. H2’s: Stap voor stap, Alles op een rij, Verwante soorten, Gerelateerde artikelen. Links naar verwanten, artikelen, aanbod en hub.
- Kennisbank: StektipsController::artikel/vermeerderen → Kennisbank → data/kennisbank/*.json → pages/stektips-artikel.blade.php en partials. Titel/H1/meta en inhoud uit JSON. [[slug|anker]] is artikellink; [[@soort/slug|anker]] is soortlink.
- Stektips-hub: StektipsController::index → pages/stektips-index.blade.php; title/meta uit controller, soorten/artikelen via services, zoek- en categoriefilters; canonical kale hub.
- Deelplekken: DeelplekkenController → pages/deelplekken.blade.php + data/deelplekken-faq.json; publiek zichtbare DB-plekken, filters/kaart en bronlinks. JSON wordt via bestaande seeder geïmporteerd; geen live import uitgevoerd.
- Aanbod: ZoekenController → pages/aanbod.blade.php; title/H1/meta afhankelijk van plantfilter, DB-zoekresultaten via AanbodSearch. Geen wijziging van ledenaanbod.
- Hulpmiddelen: ContentPageController::hulpmiddelen → pages/hulpmiddelen.blade.php; vaste tekst over wilgenwater, stekpoeder, bakjes, grond en gereedschap; links naar betreffende artikelen.
- Initiatieven: PageController::partners → pages/partners.blade.php, organisaties/initiatiefconfig; gids met bronlinks, acties en organisatieverwijzingen.
- Invasieve soorten: InvasieveSoortenController → pages/invasieve-soorten.blade.php + InvasieveSoorten service/data. Title met bestaand aantal, H1 “Invasieve exoten: deze planten deel je niet”; lijst, uitleg en externe bronlinks. Geen juridische wijzigingen gedaan.

## Inhoud vóór wijziging per geselecteerde pagina

### /

Past bij delen en zoeken; title benadrukte delen, terwijl zoekers een plant willen vinden.

Bron: `config/homepage.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
'heading' => 'Gratis planten, stekjes en zaden bij jou in de buurt',
'title' => 'Gratis planten en stekjes delen in je buurt', // zoekwoordenonderzoek (UniquePageTitlesTest)
'description' => 'Deel gratis planten, stekjes en zaden met mensen bij jou in de buurt in Nederland en België. Zoek op plaats, postcode of plant, haal het zelf op of bied zelf iets aan.',
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 id="hero-titel" class="home-hero-heading">{{ $heading }}</h1>
<h2 id="hoe-titel">Zo werkt het</h2>
<h3><span class="home-stap-num" aria-hidden="true">1</span> Zoek of bied aan</h3>
<h3><span class="home-stap-num" aria-hidden="true">2</span> Stuur een bericht</h3>
<h3><span class="home-stap-num" aria-hidden="true">3</span> Spreek af en haal op</h3>
<h2 id="terecht-titel">Hier kun je nu al terecht</h2>
<h3 class="home-subkop">Net aangeboden</h3>
<h2 id="waarom-titel">Waarom Gratis planten</h2>
<h2 id="doe-mee-titel">Doe mee, het is gratis</h2>
<h2 id="ook-meedoen-titel">Hier kun je ook aan meedoen</h2>
<a href="{{ route('vermeerderen') }}">Zoek je hoe je een plant vermeerdert?</a>
<a href="{{ route('gratis-planten.index') }}">Gratis planten ophalen in jouw stad</a>
<a href="{{ route('gratis-tuinplanten') }}">gratis tuinplanten</a>
<a href="{{ route('gratis-zaden') }}">gratis zaden</a>
<a href="{{ route('invasieve-soorten') }}">Bekijk de lijst</a>
<a href="{{ $plek['url'] }}">{{ \Illuminate\Support\Str::ucfirst($plek['label']) }}</a>
<a href="{{ route('voor-organisaties.aanmelden') }}">Meld hem aan</a>
<a class="btn" href="{{ route('aanbod') }}"><x-icon name="kaart" :size="18" /> Open de kaart</a>
<a class="btn btn-secondary" href="{{ route('gratis-planten.index') }}">Gratis planten ophalen in jouw stad</a>
<a href="{{ route('aanbod') }}">Bekijk al het aanbod op de kaart</a>
<a href="{{ route('over') }}">Lees meer over het idee</a>
<a class="btn btn-on-dark" href="{{ route('help-mee') }}"><x-icon name="delen" :size="18" /> Help mee</a>
<a href="{{ $f['bron_url'] }}" rel="noopener noreferrer">{{ $f['maker'] }}</a>
<a href="{{ $f['licentie_url'] }}" rel="noopener noreferrer license">{{ $f['licentie'] }}</a>
<a href="https://www.openstreetmap.org/copyright" rel="noopener noreferrer">OpenStreetMap</a>
```

### /organisaties/plantenasiel-leiden

Goede bezoekinformatie; donatie en particulier aanbod moeten duidelijk uit elkaar blijven.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

```json
{
  "slug": "plantenasiel-leiden",
  "naam": "Plantenasiel Leiden",
  "type": "plantenasiel",
  "plaats": "Leiden",
  "website": "https://www.gagoed.nl/plantenasiel-leiden/",
  "bron_url": "https://www.gagoed.nl/plantenasiel-leiden/",
  "kort": "Plantenasiel in Broedplaats Hazewind (Hazewindsteeg 2, Leiden). Open vrijdag 14.00 tot 17.00 uur en de eerste zaterdag van de maand 13.00 tot 16.00 uur. Oude planten brengen of een plant ophalen voor een vrijwillige donatie.",
  "deelplek_slugs": [
    "leiden-plantenasiel"
  ],
  "links": [
    {
      "label": "Facebook",
      "url": "https://www.facebook.com/plantshelterleiden"
    },
    {
      "label": "Instagram",
      "url": "https://www.instagram.com/plantenasielleiden/"
    }
  ],
  "initiatief": {
    "pagina_titel": "Plantenasiel Leiden",
    "intro_titel": "Thuisloze kamerplanten en plantenliefhebbers",
    "intro_tekst": "Het plantenasiel Leiden is een plek waar thuisloze kamerplanten en plantenliefhebbers bij elkaar worden gebracht. Plekje over in de vensterbank? Of wil je juist van een plant af? Dan kun je hier terecht.\n\nJe brengt oude planten heen, waar ze met zorg worden opgevangen. Je kunt er ook een nieuwe plant ophalen voor een vrijwillige donatie.",
    "praktisch_tekst": "Broedplaats Hazewind\nHazewindsteeg 2, Leiden\n\nElke vrijdagmiddag open tussen 14.00 en 17.00 uur.\nElke eerste zaterdag van de maand open tussen 13.00 en 16.00 uur.",
    "ruilen_tekst": "Je kunt oude planten heen brengen, waar ze worden opgevangen.\n\nJe kunt er ook een nieuwe plant halen voor een vrijwillige donatie.",
    "korte_naam": "Plantenasiel Leiden",
    "site_url": "https://www.gagoed.nl/plantenasiel-leiden/",
    "site_link_tekst": "Meer over Plantenasiel Leiden"
  },
  "meta_description": "Plantenasiel Leiden in Broedplaats Hazewind: kamerplanten brengen of ophalen voor een vrijwillige donatie. Vrijdag en eerste zaterdag van de maand."
}
```

### /organisaties/plantenasiel-haarlem

Goede kamerplant-intentie; voorwaarden en reserveren staan al in JSON.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

```json
{
  "slug": "plantenasiel-haarlem",
  "naam": "Plantenasiel Haarlem",
  "type": "plantenasiel",
  "plaats": "Haarlem",
  "website": "https://plantenasielhaarlem.nl/",
  "bron_url": "https://plantenasielhaarlem.nl/contact/",
  "kort": "Plantenasiel voor kamerplanten in wijkcentrum Alleman. Open op dinsdagavond van 19.00 tot 21.00 uur. Adoptie voor een vrijwillige bijdrage; een plant of verzorgingsmaterialen zijn ook welkom als bijdrage.",
  "deelplek_slugs": [
    "haarlem-plantenasiel"
  ],
  "meta_description": "Plantenasiel Haarlem vangt kamerplanten op en biedt ze aan voor adoptie. Dinsdagavond open in wijkcentrum Alleman; vrijwillige bijdrage in geld, planten of verzorgingsmaterialen.",
  "links": [
    {
      "label": "Facebook",
      "url": "https://www.facebook.com/plantenasielhaarlem/"
    },
    {
      "label": "Instagram",
      "url": "https://www.instagram.com/plantenasielhaarlem/"
    }
  ],
  "initiatief": {
    "pagina_titel": "Plantenasiel Haarlem",
    "intro_titel": "Een tweede thuis voor kamerplanten",
    "intro_tekst": "Plantenasiel Haarlem vangt kamerplanten op die niet meer in hun huis kunnen blijven. Bijvoorbeeld omdat een plant te groot wordt, het niet goed doet of de eigenaar erop uitgekeken is. Gezonde planten krijgen een nieuw thuis via adoptie.\n\nHet asiel bestaat sinds begin 2018. Sinds 2020 draait een groepje vrijwilligers het asiel, niet uit op winst maar vanuit duurzaamheid en liefde voor planten.",
    "praktisch_tekst": "Wijkcentrum Alleman\nJan Sluyterslaan 11, 2033 TM Haarlem\nDinsdagavond van 19.00 tot 21.00 uur\n\nBus 2 stopt bij halte Beatrixplein; vanaf daar is het ongeveer 250 meter lopen. In de omgeving kun je gratis parkeren.",
    "ruilen_tekst": "Alle kamerplanten en stekjes zijn beschikbaar voor adoptie voor een vrijwillige bijdrage. Bij het asiel ruil je een plant voor een andere plant, of voor spullen die helpen bij de verzorging. Denk aan een zak aarde, buitenpotten, sierpotten, turfvrije potgrond of plantenvoeding. Materialen zijn daarom ook een manier om bij te dragen als geld doneren niet kan.\n\nReserveren kan niet. Hoe vaker je langskomt, hoe groter de kans dat er een plant voor je bij zit. Op hun site vind je het actuele aanbod en tips voor de verzorging.",
    "korte_naam": "Plantenasiel Haarlem",
    "site_url": "https://plantenasielhaarlem.nl/",
    "site_link_tekst": "Meer over Plantenasiel Haarlem",
    "meta_description": "Plantenasiel Haarlem vangt kamerplanten op en biedt ze aan voor adoptie. Dinsdagavond open in wijkcentrum Alleman; vrijwillige bijdrage in geld, planten of verzorgingsmaterialen."
  }
}
```

### /gratis-planten/utrecht

Lokaal aanbod past; plantenasiel-intentie hoort bij Het Plantenhuis.

```json
{
  "naam": "Utrecht",
  "slug": "utrecht",
  "provincie": "Utrecht",
  "lat": 52.0907,
  "lng": 5.1214,
  "straal_km": 15,
  "intro": "Hier vind je gratis planten in Utrecht en binnen ongeveer 15 km eromheen. Zoek wat bij je past of bied zelf een stekje aan. Wil je verder zoeken? Dat kan op de aanbodkaart."
}
```

Bestaande H2’s: Actueel aanbod (conditioneel), Kaart rond stad, Plantenasiel stad (op feitelijke data), Nabije steden, Veelgestelde vragen. Interne links: aanbod/plaats, deelplekken/plaats/type, nabije steden en stedenindex. Amersfoort heeft een specifieke FAQ met verwijzing naar Zeist; Utrecht een configuratielink naar Het Plantenhuis.

### /stektips/artikel/stekpoeder

Zelf maken-intentie vraagt onderscheid tussen poeder en wilgenwater; professionele teelt is een andere intentie.

Bron: `data/kennisbank/stekpoeder.json`.

```json
{
  "titel": "Stekpoeder: gebruiken, zelf maken en alternatieven",
  "seo_title": "Stekpoeder gebruiken en zelf maken — wanneer niet nodig",
  "h1": "Stekpoeder: gebruiken, zelf maken en alternatieven",
  "meta_description": "Wat stekpoeder doet, hoe je het gebruikt, hoe je een natuurlijk alternatief maakt (wilgenwater) en wanneer timing en stekgrond genoeg zijn.",
  "samenvatting": "Wat stekpoeder doet, hoe je het gebruikt, hoe je een natuurlijk alternatief maakt (wilgenwater) en wanneer timing en stekgrond genoeg zijn.",
  "inhoud": [
    {
      "type": "p",
      "tekst": "Stekpoeder is meestal talk met een synthetisch auxine (vaak IBA, indolboterzuur). In de gangbare teelt helpt het stekken sneller en gelijkmatiger te wortelen — vooral bij moeilijk te stekken houtige gewassen. De RHS noemt hormone rooting compound als optie bij winterhoutstek."
    },
    {
      "type": "h2",
      "tekst": "Stekpoeder gebruiken"
    },
    {
      "type": "p",
      "tekst": "Gebruik stekpoeder spaarzaam en alleen op verse snijvlakken. Dip het onderste uiteinde licht in het poeder, tik overtollig poeder af en zet de stek meteen in luchtige stekgrond. Te veel poeder helpt niet beter. Bij makkelijke soorten (wilg, munt, veel kamerplanten en bessen) is stekpoeder vaak overbodig: goede timing en stekgrond doen het werk."
    },
    {
      "type": "h2",
      "tekst": "Stekpoeder zelf maken"
    },
    {
      "type": "p",
      "tekst": "Een huisgemaakt alternatief is wilgenwater: week jonge wilgentwijgen in water en gebruik dat vocht bij het stekken. Wilgen bevatten natuurlijke stoffen die beworteling kunnen stimuleren. Exacte dosering verschilt per plant; zie [[wilgenwater|wilgenwater]] voor de werkwijze. Zelf poeder mengen met chemicaliën thuis is niet nodig en niet aan te raden."
    },
    {
      "type": "h2",
      "tekst": "Beperkingen en biologische context"
    },
    {
      "type": "p",
      "tekst": "In de biologische teelt zijn synthetische stekpoeders niet toegestaan. WUR-onderzoek zocht naar biologische formuleringen (onder meer natuurlijk IAA via bacteriën). Resultaten varieerden per gewas: soms dicht bij IBA, soms duidelijk minder. Conclusie voor thuis: stekpoeder is geen magie en geen must voor makkelijke soorten."
    },
    {
      "type": "h2",
      "tekst": "Wanneer het niet nodig is"
    },
    {
      "type": "ol",
      "items": [
        "Juiste seizoen en methode (kalender).",
        "Gezond, jong materiaal en schone snede.",
        "Luchtige, peat-free stekgrond en vochtigheid zonder natte voeten.",
        "Mild: wilgenwater als huisgemaakte stimulans.",
        "Pas bij hardnekkige soorten: spaarzaam commercieel stekpoeder overwegen."
      ]
    },
    {
      "type": "p",
      "tekst": "Op Gratis planten geef ik de voorkeur aan methoden die je met snoeihout en hergebruikte bakjes kunt delen — zonder afhankelijkheid van wegwerpproducten."
    }
  ]
}
```

### /gratis-planten

Past bij ophalen per stad; miste uitleg vóór de lange stedenlijst.

Bron: `app/Http/Controllers/GratisPlantenController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
$title = 'Gratis planten ophalen in jouw stad';
$metaDescription = 'Gratis planten en stekjes ophalen of afhalen per stad in Nederland en België. Ook tweedehands tuinplanten: kies je plaats en haal ze zelf op.';
'title' => $title,
'description' => $metaDescription,
$title = $catalogus->pageTitle($city);
$metaDescription = $catalogus->metaDescription($city);
'title' => $title,
'description' => $metaDescription,
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="page-title">{{ $title }}</h1>
<h2 id="land-{{ \Illuminate\Support\Str::slug($land) }}">{{ $land }}</h2>
<h3 id="prov-{{ \Illuminate\Support\Str::slug($land.'-'.$provincie) }}">{{ $provincie }}</h3>
<a href="{{ route('gratis-tuinplanten') }}">gratis tuinplanten</a>
<a href="{{ route('gratis-zaden') }}">gratis zaden</a>
<a href="{{ route('gratis-planten.show', ['stad' => $v['slug']]) }}">{{ $v['naam'] }}</a>
<a href="#land-{{ \Illuminate\Support\Str::slug($land) }}">{{ $land }}</a>
<a href="{{ route('aanbod') }}" data-gp-zoek-kaart>Zoek op de kaart</a>
<a href="{{ route('gratis-planten.show', ['stad' => $s['slug']]) }}" title="Gratis planten in {{ $s['naam'] }}">{{ $s['naam'] }}</a>
<a href="{{ route('aanbod') }}">aanbod op de kaart</a>
<a href="{{ route('deelplekken') }}">vaste deelplekken</a>
<a href="{{ route('account.aanbod') }}">Bied iets aan</a>
<a href="{{ route('account.registreren') }}">Maak een account</a>
```

### /organisaties/eetbaargoed

Kwekerij, geen plantenasiel; geen gratis aanbod beloven.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

```json
{
  "slug": "eetbaargoed",
  "naam": "Eetbaargoed",
  "type": "initiatief",
  "plaats": "Vaassen",
  "website": "https://www.eetbaargoed.nl/",
  "bron_url": "https://www.eetbaargoed.nl/",
  "kort": "Kwekerij gericht op bijzondere eetbare planten (onder andere honingbes). Bezoek alleen op afspraak volgens hun site; geen plantenasiel op mijn kaart.",
  "deelplek_slugs": []
}
```

### /deelplekken

Past bij plantenbieb/plantenbibliotheek; kaart plus filters en FAQ al aanwezig.

Bron: `app/Http/Controllers/DeelplekkenController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
'title' => 'Deze deelplek is weg',
$title = 'Plantenasiel, plantenbieb en ruilkastje in je buurt';
$metaDescription = 'Vind een plantenasiel, plantenbieb, ruilkast of zadenbibliotheek bij jou in de buurt. Overzicht voor Nederland en België.';
'description' => $metaDescription,
'title' => $title,
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="deelplekken-titel">Vind een deelplek in de buurt</h1>
<h2>{{ $plek->naam }}</h2>
<h2 id="faq-titel">Veelgestelde vragen</h2>
<a class="dp-chip {{ $filters['type'] === '' ? 'is-actief' : '' }}" href="{{ route('deelplekken') }}">Alles</a>
<a class="dp-chip {{ $filters['type'] === $key ? 'is-actief' : '' }}" href="{{ route('deelplekken', ['type' => $key]) }}">{{ $meervoud[$key] ?? $label }}</a>
<a class="btn btn-secondary" href="{{ route('voor-organisaties.aanmelden') }}">Plek aanmelden</a>
<a href="{{ route('deelplekken') }}">Toon alle deelplekken</a>
<a href="{{ route('deelplekken') }}">Toon alles</a>
<a href="{{ $plek->bron_url }}" rel="noopener noreferrer" target="_blank">{{ $bronLabel($plek) }}</a>
<a href="{{ url($f['link']['pad']) }}">{{ $f['link']['label'] }}</a>
<a href="{{ route('organisaties.show', ['slug' => 'plantenasiel-leiden']) }}">plantenasiel Leiden</a>
<a href="{{ route('organisaties.show', ['slug' => 'plantenasiel-haarlem']) }}">plantenasiel Haarlem</a>
<a href="{{ route('gratis-planten.index') }}">gratis planten per stad</a>
<a href="{{ route('voor-organisaties.aanmelden') }}">Plek aanmelden</a>
<a href="{{ route('aanbod') }}">aanbodkaart</a>
```

### /organisaties/plant-voor-plant

Deze URL heeft al een expliciete 301 naar /initiatieven#organisaties.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

Geen organisatie in JSON. Plant voor Plant heeft expliciete redirect; Ons Buiten vereist onbekende publieke DB-vereniging.

### /gratis-planten/rotterdam

Lokale kaart en asielblok passen; winkeltermen bewijzen geen gratis aanbod.

```json
{
  "naam": "Rotterdam",
  "slug": "rotterdam",
  "provincie": "Zuid-Holland",
  "lat": 51.9244,
  "lng": 4.4777,
  "straal_km": 18,
  "intro": "Gratis planten in Rotterdam vind je hier bij mensen in de buurt, niet in een winkel. Je haalt ze zelf op en de enige tegenprestatie is een praatje. Straatadressen staan niet op de site."
}
```

Bestaande H2’s: Actueel aanbod (conditioneel), Kaart rond stad, Plantenasiel stad (op feitelijke data), Nabije steden, Veelgestelde vragen. Interne links: aanbod/plaats, deelplekken/plaats/type, nabije steden en stedenindex. Amersfoort heeft een specifieke FAQ met verwijzing naar Zeist; Utrecht een configuratielink naar Het Plantenhuis.

### /stektips/artikel/bladstek

Stappen en fouten al goed; bezoekers moeten weten dat niet elk blad geschikt is.

Bron: `data/kennisbank/bladstek.json`.

```json
{
  "titel": "Bladstek: zo stek je uit één blad",
  "seo_title": "Bladstek: zo stek je kamerplanten uit één blad",
  "h1": "Bladstek: zo stek je uit één blad",
  "meta_description": "Bladstek: zo stek je kamerplanten en vetplanten uit één blad. Wat je nodig hebt, wanneer, stappen en fouten die stekken laten rotten.",
  "samenvatting": "Bladstek: zo stek je kamerplanten en vetplanten uit één blad. Heel blad of een bladdeel in luchtige stekgrond — stap voor stap.",
  "inhoud": [
    {
      "type": "p",
      "tekst": "Bij bladstek gebruik je een heel blad of een bladdeel. Dat werkt vooral bij tere kamerplanten en succulenten: onder meer begonia, kaaps viooltje, peperomia, sansevieria, echeveria, kalanchoë en jadeplant."
    },
    {
      "type": "h2",
      "tekst": "Wat je nodig hebt"
    },
    {
      "type": "ul",
      "items": [
        "Gezond, volgroeid blad zonder schade of plaag",
        "Luchtige stekgrond of peat-free zaaimix, eventueel met scherp zand",
        "Schone schaar of mes",
        "Kleine potjes of een tray; optioneel een doorzichtige afdekplaat of zak voor luchtvochtigheid"
      ]
    },
    {
      "type": "h2",
      "tekst": "Wanneer"
    },
    {
      "type": "p",
      "tekst": "Lente en zomer, als planten actief groeien. In de winter is het trager en mislukt het vaker door te weinig licht en te koude grond."
    },
    {
      "type": "h2",
      "tekst": "Stappen"
    },
    {
      "type": "ul",
      "items": [
        "Kies gezond blad. Bij twijfel: liever één goed blad dan drie zwakke.",
        "Heel blad met steel: basis net in de stekgrond (kaaps viooltje, peperomia).",
        "Bladdeel: snijd bij sansevieria horizontale stukjes (± 5 cm) met de onderkant naar beneden; bij begonia kun je nerven inkerven of vierkantjes met nerf vastzetten.",
        "Succulenten: snijvlak eerst een dag laten indrogen (callus) voor je plant.",
        "Medium licht vochtig houden, ± 20 °C, geen felle zon. Lucht regelmatig.",
        "Plantjes pas oppotten als ze groot genoeg zijn om zelfstandig te groeien."
      ]
    },
    {
      "type": "h2",
      "tekst": "Veelgemaakte fouten"
    },
    {
      "type": "ul",
      "items": [
        "Te nat: bladstekken rotten sneller dan stengelstekken.",
        "Bij sansevieria de stek ondersteboven zetten — dan komen er geen wortels.",
        "Succulenten meteen in natte grond zonder callus.",
        "Te vroeg verspenen, vóór er echt nieuwe plantjes en wortels zijn."
      ]
    },
    {
      "type": "p",
      "tekst": "Te nat = rotten. Verwijder bedorven blad. Jonge plantjes zijn ideaal om gratis door te geven."
    }
  ]
}
```

### /stektips/jostabes

Bestaande soortvelden geven stappen; snippets en extra keuzetoelichting kunnen concreter.

Bron: `soorten/jostabes.json`; algemene rendering hierboven.

```json
{
  "naam": "Jostabes",
  "kort": "Winterstek, mag tot 1 m lang zijn",
  "methode": "Winterstek, mag tot 1 m lang zijn",
  "wanneer": "Nov–feb",
  "lengte_snit": "Onder net onder een knop, boven recht of schuin; enkele knoppen boven de grond houden",
  "water_grond": "Grond of pot; ongeveer twee derde diep inzetten",
  "klaar": "Najaar na het stekken",
  "verwanten": [
    "zwarte-bes",
    "rode-bes"
  ]
}
```

### /organisaties/struikroven

Redirect naar /struikroven vanuit JSON-configuratie; actieagenda en voorwaarden staan daar al.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

```json
{
  "slug": "struikroven",
  "naam": "Stichting Struikroven",
  "type": "initiatief",
  "plaats": "Nederland",
  "website": "https://struikroven.nu",
  "bron_url": "https://struikroven.nu/werkwijze",
  "kort": "Stichting die planten redt uit wijken die gesloopt of vernieuwd worden. Tijdens Struikroofacties (seizoen september tot en met april) graven bewoners gratis planten uit voor hun eigen tuin of buurt. Het lokale team bestaat uit zo’n 50 Struikrovers. Er is geen vaste uitgifteplek; aanmelden is meestal nodig en sommige acties zijn alleen voor bewoners uit de buurt. Ze nemen geen planten van particulieren aan. Begonnen in 2017 als buurtinitiatief in Eindhoven, nu actief in heel Nederland; eerste Belgische actie in Houthalen-Helchteren (december 2025).",
  "deelplek_slugs": [],
  "meta_description": "Stichting die planten redt bij sloop en vernieuwing. Struikrovers organiseren Struikroofacties (september tot en met april); geen vaste uitgifteplek.",
  "links": [
    {
      "label": "Bekijk hun actieagenda",
      "url": "https://struikroven.nu/agenda"
    },
    {
      "label": "Planten delen na een actie",
      "url": "/struikroven"
    }
  ],
  "gerelateerde_slugs": [
    "meerbomen-nu"
  ],
  "initiatief": {
    "slug": "struikroven",
    "pagina_titel": "Struikroven redt planten van de sloop",
    "intro_titel": "Wat is Struikroven?",
    "intro_tekst": "Bij sloop, renovatie en nieuwbouw verdwijnt vaak al het groen uit tuinen en plantsoenen, terwijl het om volwassen planten gaat die karakter geven aan een buurt en waar ook insecten in leven. Struikroven redt wat er te redden valt, in opdracht en met toestemming van gemeenten, woningcorporaties, projectontwikkelaars of sloopbedrijven. Tijdens struikroofacties halen buurtbewoners samen de planten uit de grond en geven ze een tweede leven in hun eigen tuin, op hun balkon, in de buurt of in een logeertuin.\n\nMeedoen is gratis en iedereen is welkom, jong en oud. In Utrecht sloten de gemeente, woningcorporaties en Struikroven een Roverspact, zodat struikroven daar onderdeel wordt van sloop- en bouwprojecten. Inmiddels zijn er ook roverspacten in drie andere gemeenten.",
    "korte_naam": "Struikroven",
    "aanmeld_param": "struikrover",
    "aanmeld_label": "Ik ben Struikrover",
    "site_url": "https://struikroven.nl",
    "site_link_tekst": "Meer over Struikroven",
    "agenda_url": "https://struikroven.nu/agenda",
    "acties_leeg_tekst": "Er staan nu geen Struikroven-acties gepland op deze agenda. Zodra er iets bij komt, zie je het hier.",
    "leden_titel": "",
    "leden_intro": "",
    "kopieertekst": "",
    "meta_description": "Struikroven redt planten bij sloop en vernieuwing. Via Gratis planten deel je overgebleven planten, stekjes en zaden gratis met iemand in de buurt.",
    "secties": [
      {
        "type": "tip",
        "titel": "Struikroven en Gratis planten vullen elkaar aan",
        "tekst": "Struikroofacties zijn er niet zo vaak, en dan staan de planten maar op één dag op één plek klaar. Daartussen vind je vraag en aanbod van particulieren hier, het hele jaar door. Daarom wijzen Struikroven en Gratis planten naar elkaar."
      },
      {
        "type": "h2",
        "tekst": "Wat zoek je?"
      },
      {
        "type": "kaarten",
        "items": [
          {
            "titel": "Meedoen met een Struikroofactie",
            "wanneer": "vooral september tot en met april",
            "illustratie": "scheuren",
            "tekst": "Kijk in de agenda van Struikroven of er een actie bij jou in de buurt is. Aanmelden is meestal nodig, en sommige acties zijn alleen voor bewoners uit die buurt."
          },
          {
            "titel": "Tussendoor planten halen",
            "wanneer": "het hele jaar",
            "illustratie": "delen",
            "tekst": "Geen actie in de buurt? Op Gratis planten geven mensen planten, stekjes en zaden weg. Zoek op je postcode."
          },
          {
            "titel": "Zelf planten over",
            "wanneer": "het hele jaar",
            "illustratie": "grond",
            "tekst": "Struikroven neemt geen planten van particulieren aan. Zet ze op Gratis planten, dan haalt iemand uit de buurt ze bij je op."
          },
          {
            "titel": "Struikroven in jouw wijk",
            "wanneer": "bij sloop of renovatie",
            "illustratie": "afleggen",
            "tekst": "Werk je bij een gemeente, woningcorporatie of aannemer en gaat er groen verdwijnen? Neem contact op met Stichting Struikroven."
          }
        ]
      },
      {
        "type": "h2",
        "tekst": "Geredde plant thuis? Zo slaat hij aan"
      },
      {
        "type": "stappen",
        "items": [
          {
            "titel": "Plant hem zo snel mogelijk",
            "tekst": "Liefst dezelfde dag. Houd de kluit vochtig en uit de zon tot hij de grond in gaat."
          },
          {
            "titel": "Maak een ruim plantgat",
            "tekst": "Twee keer zo breed als de kluit, en zet de plant even diep als hij stond."
          },
          {
            "titel": "Geef flink water",
            "tekst": "Direct na het planten, en de eerste weken bij droog weer elke paar dagen."
          },
          {
            "titel": "Te veel meegenomen?",
            "tekst": "Struiken laten zich vaak goed scheuren of stekken. Wat je over hebt, deel je weer via Gratis planten."
          }
        ]
      }
    ]
  }
}
```

### /stektips/wilg

Bestaande soortvelden geven stappen; snippets en extra keuzetoelichting kunnen concreter.

Bron: `soorten/wilg.json`; algemene rendering hierboven.

```json
{
  "naam": "Wilg",
  "kort": "Lange stekken (0,5–2 m) direct in de volle grond; ook de bron van wilgenwater",
  "methode": "Lange stekken (0,5–2 m) direct in de volle grond; ook de bron van wilgenwater",
  "wanneer": "Nov–feb",
  "lengte_snit": "Onder schuin afsnijden; diep in vochtige grond steken",
  "water_grond": "Direct in volle grond; grond losmaken helpt beworteling",
  "klaar": "Vaak al in het voorjaar na winterstek, bij uitlopen van knoppen",
  "verwanten": [
    "zwarte-vlier"
  ]
}
```

### /gratis-planten/amersfoort

Vraag naar plantenasiel past beperkt; FAQ verwijst al eerlijk naar Zeist.

```json
{
  "naam": "Amersfoort",
  "slug": "amersfoort",
  "provincie": "Utrecht",
  "lat": 52.1561,
  "lng": 5.3878,
  "straal_km": 12,
  "intro": "Hier vind je gratis planten in Amersfoort. Uitdelen en ophalen is gratis, met een praatje als enige tegenprestatie. Contactgegevens zien jullie pas als jullie allebei ja zeggen."
}
```

Bestaande H2’s: Actueel aanbod (conditioneel), Kaart rond stad, Plantenasiel stad (op feitelijke data), Nabije steden, Veelgestelde vragen. Interne links: aanbod/plaats, deelplekken/plaats/type, nabije steden en stedenindex. Amersfoort heeft een specifieke FAQ met verwijzing naar Zeist; Utrecht een configuratielink naar Het Plantenhuis.

### /organisaties/plantenasiel-zeist

Tuinplanten en netwerk van locaties beantwoorden de intentie.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

```json
{
  "slug": "plantenasiel-zeist",
  "naam": "Plantenasiel Zeist",
  "type": "plantenasiel",
  "plaats": "Zeist",
  "website": "https://www.plantenasielzeist.nl/",
  "bron_url": "https://www.plantenasielzeist.nl/plantenasielen/",
  "kort": "Netwerk van plantenasielen in en rond Zeist (onder andere De Boswerf, De Dieptetuin, De Brink, Lab Lou, Weggeefwinkel) plus een locatie in Den Dolder. Tuinplanten brengen en gratis halen tijdens openingstijden.",
  "deelplek_slugs": [
    "zeist-boswerf",
    "zeist-dieptetuin",
    "zeist-de-brink",
    "zeist-lab-lou",
    "zeist-weggeefwinkel",
    "den-dolder-eigen-oogst"
  ],
  "meta_description": "Netwerk van plantenasielen in en rond Zeist: tuinplanten brengen en gratis halen tijdens openingstijden."
}
```

### /stektips/zwarte-vlier

Intentie al gedekt met winterstek, vlierbes-synoniem en concrete methode.

Bron: `soorten/zwarte-vlier.json`; algemene rendering hierboven.

```json
{
  "naam": "Zwarte vlier",
  "meta_description": "Zwarte vlier (vlierbes, Sambucus nigra) stekken: winterstek van eenjarig hout, stap voor stap. Daarna kun je stekjes gratis delen.",
  "kort": "Winterstek van eenjarig hout",
  "methode": "Winterstek van eenjarig hout",
  "wanneer": "Nov–feb",
  "lengte_snit": "Circa 15–30 cm; onder onder een knop, boven schuin",
  "water_grond": "Grond of pot; twee derde diep",
  "klaar": "Najaar na het stekken",
  "inhoud": [
    {
      "type": "p",
      "tekst": "Zwarte vlier stekken — ook bekend als vlier stekken of vlierbes stekken — doe je met winterstek van eenjarig hout (Sambucus nigra). Van november tot februari steek je slapende takken diep in de grond. Stekpoeder is niet nodig; in het najaar erna kun je stekjes gratis delen."
    }
  ],
  "verwanten": [
    "wilg"
  ]
}
```

### /stektips/honingbes

Bestaande soortvelden geven stappen; snippets en extra keuzetoelichting kunnen concreter.

Bron: `soorten/honingbes.json`; algemene rendering hierboven.

```json
{
  "naam": "Honingbes",
  "kort": "Stek of afleggen; twee rassen nodig",
  "methode": "Zachthoutstek, winterhoutstek of afleggen",
  "wanneer": "Zachthout mei–jun; winterhout nov–feb",
  "lengte_snit": "±10–15 cm stek",
  "water_grond": "Stekgrond of grond; licht vochtig",
  "klaar": "Na beworteling",
  "verwanten": [
    "blauwe-bes",
    "rode-bes",
    "kamperfoelie"
  ]
}
```

### /organisaties/amateurtuindersvereniging-ons-buiten-haarlem

Niet in organisatie-JSON of seeders; controller kan publieke DB-vereniging tonen, anders 404. Live status niet verifieerbaar.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

Geen organisatie in JSON. Plant voor Plant heeft expliciete redirect; Ons Buiten vereist onbekende publieke DB-vereniging.

### /gratis-planten/ede

Aanbodpagina, geen gemeentelijk aanplantprogramma.

```json
{
  "naam": "Ede",
  "slug": "ede",
  "provincie": "Gelderland",
  "lat": 52.0403,
  "lng": 5.665,
  "straal_km": 14,
  "intro": "Rond Ede zie je gratis planten in een ruim gebied. Het idee is eenvoudig: wat je over hebt geef je door, wat je mist haal je op. Een praatje hoort erbij, een prijskaartje niet."
}
```

Bestaande H2’s: Actueel aanbod (conditioneel), Kaart rond stad, Plantenasiel stad (op feitelijke data), Nabije steden, Veelgestelde vragen. Interne links: aanbod/plaats, deelplekken/plaats/type, nabije steden en stedenindex. Amersfoort heeft een specifieke FAQ met verwijzing naar Zeist; Utrecht een configuratielink naar Het Plantenhuis.

### /aanbod

Zoekkaart past bij beschikbaar aanbod, niet bij zaden kopen of leveranciers.

Bron: `app/Http/Controllers/ZoekenController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
$title = $plant !== ''
$heading = $plant !== ''
$metaDescription = $plant !== ''
'title' => $title,
'heading' => $heading,
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="page-title">{{ $heading ?? $title }}</h1>
<h2 id="plant-aanbod-titel" class="stektips-related-title">Aanbod met “{{ $plant }}”, dichtstbij jouw adres</h2>
<h2 id="plant-aanbod-titel" class="stektips-related-title">Aanbod met “{{ $plant }}”, nieuwste eerst</h2>
<h2 id="plant-aanbod-titel" class="stektips-related-title">Aanbod met “{{ $plant }}” (alle plaatsen)</h2>
<a href="{{ route('deelplekken') }}">vaste plekken</a>
<a href="{{ route('deelplekken', ['type' => 'zaadbibliotheek']) }}">zadenbibliotheken</a>
<a href="{{ route('gratis-planten.index') }}">gratis planten per stad</a>
<a href="{{ route('aanbod', ['plant' => $suggestie]) }}">{{ $suggestie }}</a>
<a href="{{ route('account.profiel') }}">je profiel</a>
<a href="{{ route('account.inloggen') }}">Log in</a>
<a href="{{ route('account.registreren') }}">maak een account</a>
```

### /vermeerderen

Algemene methoden passen gedeeltelijk bij tulpen; stengelstek zou verkeerde verwachting geven.

Bron: `data/kennisbank/vermeerderen.json`.

```json
{
  "titel": "Planten vermeerderen: alle manieren op een rij",
  "seo_title": "Planten vermeerderen: stekken, scheuren, zaaien en afleggen",
  "h1": "Planten vermeerderen",
  "meta_description": "Planten vermeerderen: stekken, scheuren, zaaien, afleggen en enten op een rij. Welke manier past bij jouw plant, en wat je over hebt deel je gratis.",
  "samenvatting": "Van één plant twee, tien of honderd maken, zonder iets te kopen. Stekken, scheuren, zaaien, afleggen en meer: welke manier past bij jouw plant, en wanneer doe je het?",
  "inhoud": [
    {
      "type": "p",
      "tekst": "Vermeerderen is van één plant meer planten maken. Dat kan op veel manieren, en bijna allemaal zijn ze gratis. Het mooiste: wat je over hebt, geef je weg aan iemand in de buurt. [[@aanbod|Kijk wat er gratis in de buurt wordt aangeboden]], of zoek een [[@zadenbibliotheken|zadenbibliotheek in de buurt]]."
    },
    {
      "type": "tip",
      "titel": "Welke manier?",
      "tekst": "Kijk naar de plant zelf. Groeit hij als een pol, dan scheur je. Heeft hij stengels of takken, dan stek je. Maakt hij zaad, dan zaai je. Raken lange takken de grond, dan leg je af."
    },
    {
      "type": "h2",
      "tekst": "Zes manieren om te vermeerderen"
    },
    {
      "type": "kaarten",
      "items": [
        {
          "titel": "Stekken",
          "wanneer": "bijna het hele jaar",
          "illustratie": "kopstek",
          "tekst": "Een stukje stengel, blad of tak laten wortelen. Voor kamerplanten, kruiden, struiken en bessen.",
          "slug": "stekken"
        },
        {
          "titel": "Scheuren",
          "wanneer": "voorjaar en najaar",
          "illustratie": "scheuren",
          "tekst": "Een pol in stukken delen, elk stuk met wortels. De snelste manier voor vaste planten, grassen en veel kruiden.",
          "slug": "scheuren"
        },
        {
          "titel": "Zaaien",
          "wanneer": "februari tot en met oktober",
          "illustratie": "zaaien",
          "tekst": "Uit zaad komt een hele nieuwe plant. Voor bloemen, groente en kruiden, en zaad oogsten kost niets.",
          "slug": "zaaien"
        },
        {
          "titel": "Afleggen",
          "wanneer": "voorjaar en najaar",
          "illustratie": "afleggen",
          "tekst": "Een tak laten wortelen terwijl hij nog aan de moederplant vastzit. Bijna altijd raak, ook bij lastige struiken.",
          "slug": "afleggen"
        },
        {
          "titel": "Uitlopers en kindjes",
          "wanneer": "zomer",
          "illustratie": "uitloper",
          "tekst": "Aardbei, graslelie en aloë maken zelf jonge plantjes. Losmaken en oppotten is genoeg.",
          "slug": "uitlopers"
        },
        {
          "titel": "Enten",
          "wanneer": "winter en zomer",
          "illustratie": "enten",
          "tekst": "Voor fruitbomen van een vast ras. Iets voor gevorderden, met een onderstam en een scherp mes.",
          "slug": "fruitbomen-enten"
        }
      ]
    },
    {
      "type": "h2",
      "tekst": "Wat kun je nu vermeerderen?"
    },
    {
      "type": "nu"
    },
    {
      "type": "h2",
      "tekst": "Welke manier past bij jouw plant?"
    },
    {
      "type": "ul",
      "items": [
        "Groeit hij als een pol of bos, zoals hosta, bieslook of siergras? Scheuren.",
        "Heeft hij stengels of takken, zoals lavendel, pothos of vlinderstruik? Stekken.",
        "Maakt hij zaad, zoals goudsbloem, tomaat of akelei? Zaaien.",
        "Raken lange, soepele takken de grond, zoals bij braam, klimop of hazelaar? Afleggen.",
        "Maakt hij uitlopers of kindjes, zoals aardbei, graslelie of aloë? Losmaken en oppotten.",
        "Een fruitboom van een bepaald ras? Enten, want uit een pit komt een ander ras."
      ]
    },
    {
      "type": "p",
      "tekst": "Per plant staat precies wat werkt bij de [[@stektips|tips per plant]]: zoek je plant op en je ziet de beste manier en het beste moment. Veelgezocht: [[@soort/hortensia|hortensia stekken]], [[@soort/monstera|monstera stekken]], [[@soort/laurier|laurier stekken]], [[@soort/salie|salie stekken]], [[@soort/klimop|klimop stekken]], [[@soort/scindapsus|scindapsus stekken]], [[@soort/anthurium|anthurium stekken]], [[@soort/zwarte-vlier|zwarte vlier stekken]] en [[@soort/zwarte-vlier|vlier stekken]]."
    },
    {
      "type": "h2",
      "tekst": "Wat kun je wanneer doen?"
    },
    {
      "type": "kalender",
      "titel": "Vermeerderkalender",
      "rijen": [
        {
          "label": "Kopstek",
          "maanden": [
            4,
            5,
            6
          ],
          "kleur": "groen"
        },
        {
          "label": "Halfrijpe stek",
          "maanden": [
            7,
            8,
            9
          ],
          "kleur": "oranje"
        },
        {
          "label": "Winterhoutstek",
          "maanden": [
            1,
            2,
            11,
            12
          ],
          "kleur": "bruin"
        },
        {
          "label": "Scheuren",
          "maanden": [
            3,
            4,
            9,
            10
          ],
          "kleur": "groen"
        },
        {
          "label": "Voorzaaien binnen",
          "maanden": [
            2,
            3,
            4
          ],
          "kleur": "licht"
        },
        {
          "label": "Buiten zaaien",
          "maanden": [
            4,
            5,
            6
          ],
          "kleur": "licht"
        },
        {
          "label": "Zaad oogsten",
          "maanden": [
            7,
            8,
            9,
            10
          ],
          "kleur": "oranje"
        },
        {
          "label": "Uitlopers en kindjes",
          "maanden": [
            6,
            7,
            8,
            9
          ],
          "kleur": "groen"
        },
        {
          "label": "Afleggen",
          "maanden": [
            3,
            4,
            9,
            10
          ],
          "kleur": "bruin"
        }
      ],
      "noot": "Indicatief voor Nederland en België. De oranje rand is de huidige maand. Volg vooral de plant en het weer."
    },
    {
      "type": "h2",
      "tekst": "Makkelijk om mee te beginnen"
    },
    {
      "type": "soorten",
      "items": [
        "munt",
        "pothos",
        "hosta",
        "bieslook",
        "aardbei",
        "wilg",
        "lavendel",
        "basilicum"
      ]
    },
    {
      "type": "h2",
      "tekst": "Voedselbos"
    },
    {
      "type": "p",
      "tekst": "Eetbare struiken, kruiden en bomen die goed passen in een voedselbos of eetbare tuin. Filter alle voedselbos-tips via [[@stektips|het overzicht]] met tag voedselbos."
    },
    {
      "type": "soorten",
      "items": [
        "sleedoorn",
        "daslook",
        "meidoorn",
        "hondsroos",
        "bosaardbei",
        "aardpeer",
        "mierikswortel",
        "eeuwig-moes"
      ]
    },
    {
      "type": "h2",
      "tekst": "Inheems"
    },
    {
      "type": "p",
      "tekst": "Nederlandse en Belgische wilde planten om te zaaien of te scheuren. Bij giftige soorten staat dat duidelijk vermeld. Filter via tag inheems in [[@stektips|het overzicht]]."
    },
    {
      "type": "soorten",
      "items": [
        "gewone-margriet",
        "knoopkruid",
        "moerasspirea",
        "grote-kattenstaart",
        "akelei",
        "vingerhoedskruid",
        "gele-lis",
        "dotterbloem"
      ]
    },
    {
      "type": "h2",
      "tekst": "Snoeien en vermeerderen"
    },
    {
      "type": "p",
      "tekst": "Snoeisel is vaak perfect stekmateriaal. Lees bij [[snoeien|snoeien]] wanneer je wat knipt, en bij [[snoeiafval-als-stek|snoeiafval als stek]] hoe je er nieuwe planten van maakt."
    },
    {
      "type": "videos",
      "titel": "Kijk hoe het moet",
      "intro": "Nederlandstalige video's die laten zien hoe makkelijk gratis planten maken is.",
      "items": [
        {
          "id": "mLB4MWKLLzE",
          "titel": "Gratis planten: zaaien en stekken",
          "kanaal": "Tuinmanieren"
        },
        {
          "id": "F6TSnwGjVuU",
          "titel": "Gratis planten: vermeerderen en zaaien in de herfst",
          "kanaal": "Tuinmanieren"
        },
        {
          "id": "E0KPdbgFaLw",
          "titel": "Hoe stekken en zaaien in juli en augustus?",
          "kanaal": "Tuinmanieren"
        },
        {
          "id": "eBXdt0yzlew",
          "titel": "Gratis planten: afleggen",
          "kanaal": "Tuinmanieren"
        }
      ]
    }
  ]
}
```

### /stektips/kattenkruid

Bestaande soortvelden geven stappen; snippets en extra keuzetoelichting kunnen concreter.

Bron: `soorten/kattenkruid.json`; algemene rendering hierboven.

```json
{
  "naam": "Kattenkruid",
  "kort": "Scheuren of kopstek",
  "methode": "Scheuren, kopstek of zaaien",
  "wanneer": "Scheuren mrt–apr; stek mei–jun",
  "lengte_snit": "Pol met wortels; kopstek ±8–10 cm",
  "water_grond": "Luchtige grond; niet te nat",
  "klaar": "Na aanslaan",
  "verwanten": [
    "lavendel",
    "ooievaarsbek",
    "salie"
  ]
}
```

### /initiatieven

Organisatiegids, geen primair aanbodoverzicht.

Bron: `app/Http/Controllers/PageController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
$title = (string) config('homepage.meta.title', 'Gratis planten en stekjes delen in je buurt');
$heading = (string) ($hero['heading'] ?? 'Gratis planten, stekjes en zaden bij jou in de buurt');
$metaDescription = (string) config('homepage.meta.description', config('site.description'));
'title' => $title,
'heading' => $heading,
'description' => $metaDescription,
'title' => 'Privacy',
'title' => 'Contact',
'title' => 'Gratis planten als app',
'title' => 'Stijlgids',
'description' => (string) config('site.description'),
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="page-title">{{ $h1 }}</h1>
<h2 id="doe-mee">Doe mee</h2>
<h3>@if($titelUrl)<a href="{{ $titelUrl }}">{{ $init['naam'] }}</a>@else{{ $init['naam'] }}@endif</h3>
<h2 id="agenda">Agenda</h2>
<h2 id="organisaties">Organisaties en initiatieven</h2>
<h3><a href="{{ $org['url'] }}">{{ $org['naam'] }}</a></h3>
<h3 id="verenigingen">Verenigingen van leden</h3>
<a href="{{ $titelUrl }}">{{ $init['naam'] }}</a>
<a href="{{ $actie['url'] }}" @if($actie['extern']) rel="noopener noreferrer" target="_blank" @endif>{{ $actie['label'] }}</a>
<a href="{{ $event->url }}" rel="noopener noreferrer" target="_blank">{{ $event->titel }}</a>
<a class="btn btn-secondary" href="{{ route('agenda') }}"><x-icon name="kalender" :size="16" /> Hele agenda met filters</a>
<a href="{{ route('partners') }}#organisaties" @class(['dp-chip', 'is-actief' => $soort === '']) @if($soort === '') aria-current="true" @endif>Alles <span>{{ array_sum($tellingen) }}</span></a>
<a href="{{ route('partners', ['soort' => $key]) }}#organisaties" @class(['dp-chip', 'is-actief' => $soort === $key]) @if($soort === $key) aria-current="true" @endif>{{ $label }} <span>{{ $tellingen[$key] ?? 0 }}</span></a>
<a href="{{ $org['url'] }}">{{ $org['naam'] }}</a>
<a href="{{ $v->url() }}">{{ $v->naam }}</a>
<a href="{{ route('account.verenigingen') }}">Koppel je account</a>
<a href="{{ route('deelplekken') }}">deelplekken</a>
<a href="{{ route('aanbod') }}">aanbodkaart</a>
<a href="{{ route('voor-organisaties') }}">voor organisaties</a>
```

### /organisaties/plantenasiel-houten

Bekende locatie staat in JSON; meer voorwaarden ontbreken.

Bron: data/organisaties.json + config/seo.php (overrides gaan voor); zie renderpad en besluit in PLAN.

```json
{
  "slug": "plantenasiel-houten",
  "naam": "Plantenasiel Houten",
  "type": "plantenasiel",
  "plaats": "Houten",
  "website": "https://www.uitinhouten.nl/organisaties/90/plantenasiel-houten/",
  "bron_url": "https://www.uitinhouten.nl/organisaties/90/plantenasiel-houten/",
  "kort": "Plantenasiel bij De Krachtfabriek (Dijkhoeve 1, Houten), vermeld via Uit in Houten.",
  "deelplek_slugs": [
    "houten-plantenasiel"
  ]
}
```

### /stektips/kiwibes

Bestaande soortvelden geven stappen; snippets en extra keuzetoelichting kunnen concreter.

Bron: `soorten/kiwibes.json`; algemene rendering hierboven.

```json
{
  "naam": "Kiwibes",
  "kort": "Winterstek, of zomerstek onder hoge luchtvochtigheid",
  "methode": "Winterstek, of zomerstek onder hoge luchtvochtigheid",
  "wanneer": "Nov of zomer",
  "lengte_snit": "Winterstek circa 15–30 cm; onder onder een knop. Zomerstek: top met enkele bladeren, onderste bladeren weg",
  "water_grond": "Winterstek in grond/pot (twee derde diep). Zomerstek in stekgrond, luchtig en vochtig houden",
  "klaar": "Bij zichtbare wortels en nieuwe groei; winterstek vaak pas het volgende seizoen",
  "verwanten": [
    "druif"
  ]
}
```

### /stektips?categorie=stekken

Hub helpt kiezen; hosta scheur je volgens soortdata.

Bron: `app/Http/Controllers/StektipsController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
$title = 'Stektips: planten stekken en snoeien';
$metaDescription = 'Leer planten stekken en snoeien, maak wilgenwater en deel gratis stekjes. Tips per soort, van monstera tot vijg.';
'title' => $title,
'description' => $metaDescription,
$heading = (string) ($artikel['h1'] ?? $artikel['titel']);
'title' => $pageTitle,
'heading' => $heading,
$title = $titleOverride !== ''
$heading = $headingOverride !== ''
$metaDescription = $metaOverride;
$metaDescription = mb_strlen($metaWithLatijn, 'UTF-8') <= 160 ? $metaWithLatijn : $metaWithoutLatijn;
$metaDescription = mb_substr($metaWithoutLatijn, 0, 157, 'UTF-8').'…';
'title' => $title,
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="stektips-titel">{{ $title }}</h1>
<h2 id="beginners-titel">Makkelijk om mee te beginnen</h2>
<h2 class="stektips-alle-titel">{{ $hasActiveFilters ? 'Resultaten' : 'Alle stektips en artikelen' }}</h2>
<h2 class="stektips-entry-title">{{ $entry['titel'] }}</h2>
<h2 class="stektips-entry-title">{{ $entry['titel'] }}</h2>
<h2 id="faq-titel">Veelgestelde vragen over stekken</h2>
<h2 class="stektips-proef-title"><a href="{{ route('stektips.show', ['slug' => 'herfstolijfwilg']) }}">Jouw eigen proef</a></h2>
<a href="{{ route('stektips.index') }}">Wis zoekopdracht en filters</a>
<a href="{{ route('vermeerderen') }}">planten vermeerderen</a>
<a href="{{ route('stektips.artikel', ['slug' => 'stekpoeder']) }}">stekpoeder</a>
<a href="{{ route('stektips.artikel', ['slug' => 'bladstek']) }}">bladstek</a>
<a href="{{ route('stektips.show', ['slug' => 'anthurium']) }}">anthurium stekken</a>
<a href="{{ route('stektips.show', ['slug' => 'laurier']) }}">laurier stekken</a>
<a href="{{ route('aanbod') }}">gratis in de buurt</a>
<a href="{{ route('stektips.show', ['slug' => $suggestie['slug']]) }}">{{ $suggestie['naam'] }}</a>
<a href="{{ route('stektips.index') }}">Toon alles</a>
<a href="{{ route('stektips.index') }}">Toon alles</a>
<a href="{{ url($f['link']['pad']) }}">{{ $f['link']['label'] }}</a>
<a href="{{ route('stektips.show', ['slug' => 'herfstolijfwilg']) }}">Jouw eigen proef</a>
<a href="{{ route('stektips.show', ['slug' => 'herfstolijfwilg']) }}">herfstolijfwilg</a>
<a href="{{ route('stektips.artikel', ['slug' => 'wilgenwater']) }}">wilgenwater</a>
<a href="{{ route('hulpmiddelen') }}">Hulpmiddelen</a>
```

### /stektips/anthurium

Uitgebreide instructie al aanwezig, flamingoplant ontbreekt in kop.

Bron: `soorten/anthurium.json`; algemene rendering hierboven.

```json
{
  "naam": "Anthurium",
  "seo_title": "Anthurium stekken: scheuren of stek met wortel",
  "h1": "Anthurium stekken: zo doe je het",
  "meta_description": "Anthurium stekken: scheuren of stek met wortelstuk bij het verpotten. Wat je nodig hebt, wanneer, stappen en veelgemaakte fouten.",
  "kort": "Scheuren of stek met wortelstuk",
  "methode": "Scheuren of stek met wortelstuk",
  "wanneer": "Lente",
  "lengte_snit": "Bij verpotten een stuk met wortel en blad scheiden",
  "water_grond": "Luchtige, open potgrond; licht vochtig",
  "klaar": "Na aanslaan van nieuwe groei",
  "inhoud": [
    {
      "type": "p",
      "tekst": "Anthurium vermeerder je vooral door te scheuren of een stek met wortelstuk te nemen. Een los blad of stengel zonder wortel slaat zelden aan. Doe het bij voorkeur bij het verpotten in de lente, als de plant toch al uit de pot komt."
    },
    {
      "type": "h2",
      "tekst": "Wat je nodig hebt"
    },
    {
      "type": "ul",
      "items": [
        "Een gezonde anthurium met meerdere scheuten of een stevige wortelkluit",
        "Luchtige, open potgrond (bijvoorbeeld aroid-mix of potgrond met extra bark/perliet)",
        "Schone potten met drainagegaten",
        "Een schoon mes of snoeischaar"
      ]
    },
    {
      "type": "h2",
      "tekst": "Stappen"
    },
    {
      "type": "ol",
      "items": [
        "Haal de plant voorzichtig uit de pot en schud overtollige aarde los.",
        "Zoek natuurlijke scheidingen: stukken met eigen wortels én minstens één blad of groeipunt.",
        "Deel of snijd daar, zonder dunne wortels onnodig te scheuren.",
        "Zet elk deel in verse, luchtige grond. Druk licht aan en geef spaarzaam water.",
        "Zet op een heldere plek zonder felle zon. Nieuwe groei is het teken dat het is aangeslagen."
      ]
    },
    {
      "type": "h2",
      "tekst": "Wanneer"
    },
    {
      "type": "p",
      "tekst": "Lente is het beste moment: de plant groeit weer aan en herstelt sneller. In de winter liever niet, tenzij een plant echt uit elkaar valt in de pot."
    },
    {
      "type": "h2",
      "tekst": "Veelgemaakte fouten"
    },
    {
      "type": "ul",
      "items": [
        "Alleen een blad of stengel zonder wortel stekken — dat werkt bij anthurium meestal niet.",
        "Te natte grond na het delen: wortels rotten snel in dichte, kletsnatte potgrond.",
        "Direct felle zon: blad verbrandt; helder licht zonder middagzon is genoeg."
      ]
    },
    {
      "type": "p",
      "tekst": "Als een deel is aangeslagen, kun je het gratis doorgeven via het aanbod in de buurt."
    }
  ],
  "verwanten": [
    "lepelplant",
    "philodendron"
  ]
}
```

### /stektips/forsythia

Duitse hegterm is geen duidelijke vraag naar stekken; instructie staat al compleet.

Bron: `soorten/forsythia.json`; algemene rendering hierboven.

```json
{
  "naam": "Forsythia",
  "kort": "Winterhoutstek: zeer makkelijk",
  "methode": "Winterhoutstek, zachthoutstek of afleggen",
  "wanneer": "Winterhout nov–feb; zachthout mei–jun",
  "lengte_snit": "Winterhout ±20 cm; onder onder knop, boven recht",
  "water_grond": "Grond of pot; ongeveer twee derde diep",
  "klaar": "Na beworteling het volgende seizoen",
  "verwanten": [
    "sering",
    "rode-kornoelje",
    "liguster"
  ]
}
```

### /stektips

Hub helpt kiezen; hosta scheur je volgens soortdata.

Bron: `app/Http/Controllers/StektipsController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
$title = 'Stektips: planten stekken en snoeien';
$metaDescription = 'Leer planten stekken en snoeien, maak wilgenwater en deel gratis stekjes. Tips per soort, van monstera tot vijg.';
'title' => $title,
'description' => $metaDescription,
$heading = (string) ($artikel['h1'] ?? $artikel['titel']);
'title' => $pageTitle,
'heading' => $heading,
$title = $titleOverride !== ''
$heading = $headingOverride !== ''
$metaDescription = $metaOverride;
$metaDescription = mb_strlen($metaWithLatijn, 'UTF-8') <= 160 ? $metaWithLatijn : $metaWithoutLatijn;
$metaDescription = mb_substr($metaWithoutLatijn, 0, 157, 'UTF-8').'…';
'title' => $title,
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="stektips-titel">{{ $title }}</h1>
<h2 id="beginners-titel">Makkelijk om mee te beginnen</h2>
<h2 class="stektips-alle-titel">{{ $hasActiveFilters ? 'Resultaten' : 'Alle stektips en artikelen' }}</h2>
<h2 class="stektips-entry-title">{{ $entry['titel'] }}</h2>
<h2 class="stektips-entry-title">{{ $entry['titel'] }}</h2>
<h2 id="faq-titel">Veelgestelde vragen over stekken</h2>
<h2 class="stektips-proef-title"><a href="{{ route('stektips.show', ['slug' => 'herfstolijfwilg']) }}">Jouw eigen proef</a></h2>
<a href="{{ route('stektips.index') }}">Wis zoekopdracht en filters</a>
<a href="{{ route('vermeerderen') }}">planten vermeerderen</a>
<a href="{{ route('stektips.artikel', ['slug' => 'stekpoeder']) }}">stekpoeder</a>
<a href="{{ route('stektips.artikel', ['slug' => 'bladstek']) }}">bladstek</a>
<a href="{{ route('stektips.show', ['slug' => 'anthurium']) }}">anthurium stekken</a>
<a href="{{ route('stektips.show', ['slug' => 'laurier']) }}">laurier stekken</a>
<a href="{{ route('aanbod') }}">gratis in de buurt</a>
<a href="{{ route('stektips.show', ['slug' => $suggestie['slug']]) }}">{{ $suggestie['naam'] }}</a>
<a href="{{ route('stektips.index') }}">Toon alles</a>
<a href="{{ route('stektips.index') }}">Toon alles</a>
<a href="{{ url($f['link']['pad']) }}">{{ $f['link']['label'] }}</a>
<a href="{{ route('stektips.show', ['slug' => 'herfstolijfwilg']) }}">Jouw eigen proef</a>
<a href="{{ route('stektips.show', ['slug' => 'herfstolijfwilg']) }}">herfstolijfwilg</a>
<a href="{{ route('stektips.artikel', ['slug' => 'wilgenwater']) }}">wilgenwater</a>
<a href="{{ route('hulpmiddelen') }}">Hulpmiddelen</a>
```

### /invasieve-soorten

Overzicht met bronlinks en uitleg past bij lijst-intentie.

Bron: `app/Http/Controllers/InvasieveSoortenController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
'title' => 'Invasieve exoten: '.$aantal.' planten die je niet deelt',
'heading' => 'Invasieve exoten: deze planten deel je niet',
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="page-title"><x-icon name="waarschuwing" :size="28" /> {{ $heading }}</h1>
<h2>Wat kun je wel doen?</h2>
<h2>Lijst ({{ $aantal }} soorten)</h2>
<h3>{{ $soort['nederlandse_naam'] }}</h3>
<h2>Bronnen</h2>
<h2>Niet opgenomen</h2>
<a href="{{ route('stektips.index', ['tag' => 'inheems']) }}">inheemse planten</a>
<a href="{{ $soort['bron_url'] ?? 'https://www.nvwa.nl/onderwerpen/plant/invasieve-exoten/unielijst-invasieve-exoten' }}" rel="noopener noreferrer">Bron (NVWA)</a>
<a href="{{ $bron['url'] }}" rel="noopener noreferrer">{{ $bron['naam'] }}</a>
<a href="https://www.nvwa.nl/onderwerpen/plant/invasieve-exoten/unielijst-invasieve-exoten" rel="noopener noreferrer">NVWA: Unielijst invasieve exoten</a>
<a href="https://eur-lex.europa.eu/legal-content/NL/TXT/?uri=CELEX:02016R1141-20250807" rel="noopener noreferrer">EUR-Lex: Uitvoeringsverordening (EU) 2016/1141</a>
<a class="btn" href="{{ route('account.aanbod') }}">Naar mijn aanbod</a>
<a class="btn btn-secondary" href="{{ route('hoe-werkt-het') }}">Hoe werkt het</a>
```

### /gratis-planten/den-haag

Lokale kaart past; geen nieuwe plantenasielgegevens afleiden uit één vertoning.

```json
{
  "naam": "Den Haag",
  "slug": "den-haag",
  "provincie": "Zuid-Holland",
  "lat": 52.0705,
  "lng": 4.3007,
  "straal_km": 15,
  "intro": "Rond Den Haag kun je gratis planten delen of ophalen. Op de kaart staat alleen een globale plek. Contactgegevens zien jullie pas als jullie allebei ja zeggen, zo kun je rustig meedoen."
}
```

Bestaande H2’s: Actueel aanbod (conditioneel), Kaart rond stad, Plantenasiel stad (op feitelijke data), Nabije steden, Veelgestelde vragen. Interne links: aanbod/plaats, deelplekken/plaats/type, nabije steden en stedenindex. Amersfoort heeft een specifieke FAQ met verwijzing naar Zeist; Utrecht een configuratielink naar Het Plantenhuis.

### /gratis-planten/groningen

Lokale kaart past; geen nieuwe plantenasielgegevens afleiden uit één vertoning.

```json
{
  "naam": "Groningen",
  "slug": "groningen",
  "provincie": "Groningen",
  "lat": 53.2194,
  "lng": 6.5665,
  "straal_km": 15,
  "intro": "Gratis planten in Groningen beginnen vaak met een stekje op een vensterbank. Hier zie je wat er nu in de buurt te halen is. Zie je niets dat past? Als je zelf iets aanbiedt, help je de buurt verder."
}
```

Bestaande H2’s: Actueel aanbod (conditioneel), Kaart rond stad, Plantenasiel stad (op feitelijke data), Nabije steden, Veelgestelde vragen. Interne links: aanbod/plaats, deelplekken/plaats/type, nabije steden en stedenindex. Amersfoort heeft een specifieke FAQ met verwijzing naar Zeist; Utrecht een configuratielink naar Het Plantenhuis.

### /stektips/monstera

Vage term monster is onvoldoende om intentie te bepalen; stekinstructie is goed.

Bron: `soorten/monstera.json`; algemene rendering hierboven.

```json
{
  "naam": "Monstera",
  "kort": "Stengelstek met knoop in water of aarde",
  "methode": "Stek in water of aarde (stengelstek met knoop)",
  "wanneer": "Lente–zomer",
  "lengte_snit": "Knip net onder een knoop en laat de snede even opdrogen",
  "water_grond": "In water tot je wortels ziet, of meteen in luchtige potgrond",
  "klaar": "Als je wortels ziet (in water) of nieuwe groei (in aarde)",
  "inhoud": [
    {
      "type": "p",
      "tekst": "Monstera (Monstera deliciosa) vermeerder je met een stengelstek die minstens één knoop heeft — liefst met blad of een luchtwortel. In water of luchtige potgrond wortelt die knoop meestal goed in lente en zomer. Zo maak je van één rank meerdere planten om weg te geven."
    }
  ],
  "verwanten": [
    "philodendron",
    "pothos",
    "syngonium"
  ]
}
```

### /stektips/kiwibes?utm_source=facebook&utm_medium=social&utm_campaign=kiwibes-link-in-post&utm_content=9

Bestaande soortvelden geven stappen; snippets en extra keuzetoelichting kunnen concreter.

Bron: `soorten/kiwibes.json`; algemene rendering hierboven.

```json
{
  "naam": "Kiwibes",
  "kort": "Winterstek, of zomerstek onder hoge luchtvochtigheid",
  "methode": "Winterstek, of zomerstek onder hoge luchtvochtigheid",
  "wanneer": "Nov of zomer",
  "lengte_snit": "Winterstek circa 15–30 cm; onder onder een knop. Zomerstek: top met enkele bladeren, onderste bladeren weg",
  "water_grond": "Winterstek in grond/pot (twee derde diep). Zomerstek in stekgrond, luchtig en vochtig houden",
  "klaar": "Bij zichtbare wortels en nieuwe groei; winterstek vaak pas het volgende seizoen",
  "verwanten": [
    "druif"
  ]
}
```

### /stektips/salie

Salvia kan meerdere soorten bedoelen; pagina gaat over Salvia officinalis.

Bron: `soorten/salie.json`; algemene rendering hierboven.

```json
{
  "naam": "Salie",
  "seo_naam": "Salie (salvia)",
  "kort": "Jonge scheuten in stekgrond, afdekken",
  "methode": "Jonge scheuten in stekgrond, afdekken",
  "wanneer": "Voorjaar",
  "lengte_snit": "Circa 5–10 cm zachte of halfrijpe stek; knip onder een knoop, onderste bladeren weg",
  "water_grond": "Stekgrond; afdekken (zak of kweekbak) voor hoge luchtvochtigheid",
  "klaar": "Bij stevige wortels en nieuwe groei (vaak enkele weken)",
  "inhoud": [
    {
      "type": "p",
      "tekst": "Salie (salvia, Salvia officinalis) stek je in het voorjaar vanaf jonge, niet-bloeiende scheuten. Zachte of halfrijpe stekken van zo’n vijf tot tien centimeter wortelen in stekgrond onder een afdekzak of kweekbak. Zo houd je dezelfde geur en smaak als de moederplant."
    }
  ],
  "verwanten": [
    "rozemarijn",
    "lavendel",
    "munt"
  ]
}
```

### /hulpmiddelen

Algemene materialenlijst; receptintentie wilgenwater hoort bij het specifieke artikel.

Bron: `app/Http/Controllers/ContentPageController.php` (controllerregels kunnen ook andere methoden tonen; renderpad hierboven specificeert de pagina).

```php
'title' => 'Hoe werkt gratis planten delen',
'title' => 'Wilgenwater en hulpmiddelen voor stekjes',
'title' => 'Wie zit er achter '.config('site.name'),
$title = 'Gratis planten in de media';
'title' => $title,
$title = 'Gratis tuinplanten, vaste planten en struiken';
'title' => $title,
$title = 'Gratis zaden ophalen bij zadenbibliotheken';
'title' => $title,
'description' => $description,
'description' => $row['kaart_tekst'],
'description' => $description,
```

Koppen en interne/verwijzende links vóór wijziging:

```blade
<h1 class="page-title">{{ $title }}</h1>
<h3><a href="{{ route('stektips.artikel', ['slug' => 'wilgenwater']) }}">Wilgenwater</a></h3>
<h3><a href="{{ route('stektips.artikel', ['slug' => 'stekpoeder']) }}">Stekpoeder</a></h3>
<h3>Bakjes en potten</h3>
<h3><a href="{{ route('stektips.artikel', ['slug' => 'stekgrond-zelf-maken']) }}">Substraat</a></h3>
<h3>Gereedschap</h3>
<a href="{{ route('stektips.artikel', ['slug' => 'wilgenwater']) }}">Wilgenwater</a>
<a href="{{ route('stektips.artikel', ['slug' => 'stekpoeder']) }}">Stekpoeder</a>
<a href="{{ route('stektips.artikel', ['slug' => 'wilgenwater']) }}">duurzamer alternatief</a>
<a href="{{ route('stektips.artikel', ['slug' => 'stekgrond-zelf-maken']) }}">Substraat</a>
<a href="{{ route('stektips.index') }}">Naar stektips</a>
```
