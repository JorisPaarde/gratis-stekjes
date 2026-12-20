# Changelog

Alle noemenswaardige wijzigingen in dit project. Formaat: [Keep a Changelog](https://keepachangelog.com/nl/1.1.0/),
versies volgens [Semantic Versioning](https://semver.org/lang/nl/).

## [0.90.35] - 2026-12-20

### Added

- Foto’s versturen in de inbox-chat, met voorbeeld en privéopslag. Afbeeldingen
  worden gecontroleerd en opnieuw opgeslagen zonder EXIF- of locatiegegevens.

### Fixed

- Verstuurde berichten en foto’s verschijnen direct in het gesprek zonder herladen.
  Snel achter elkaar antwoorden werkt ook; terugkeren naar het gesprek gebruikt
  geen oude paginacache en versturen zonder verwijzende pagina komt goed terug.

## [0.90.34] - 2026-12-19

### Added

- Eigen deelbeelden (og:image) voor 290 pagina's, zodat links op sociale media en in
  chats een passende afbeelding tonen; controle via scripts/check-og-images.php.

## [0.90.33] - 2026-12-19

### Changed

- SEO-verbeteringen uit Search Console (posities 4-8 en 9-15, klikratio): betere titels,
  omschrijvingen, ophaaluitleg en verwijzingen per zoekintentie; besluiten over
  kannibalisatie vastgelegd in `docs/seo/20261215/`.

## [0.90.32] - 2026-12-18

### Changed

- Fruitbomen enten: tip bij «Entmes en entwas» over goede enttangen (zoals Scionon
  GraftingSystems) als veiliger alternatief voor een vlijmscherp entmes. De tip
  heeft het anker `#enttang`.

## [0.90.31] - 2026-12-18

### Changed

- Fruitbomen enten: tip bij «Enthout knippen en bewaren» om enthout niet in een
  koelkast met fruit te bewaren (fruit geeft ethyleen af). Het blok heeft het
  anker `#enthout-bewaren`.

## [0.90.30] - 2026-12-15

### Added

- Dertien Natuurstad-tuinen in Rotterdam op de deelplekkenkaart, elk met een
  zadenruilkast, plus de organisatiepagina Stichting Natuurstad Rotterdam
  (`/organisaties/natuurstad`). Openingstijden staan er alleen bij als
  Natuurstad ze noemt (Geelkruid en Valkenburgsingel hebben er geen).
  Bron: https://www.natuurstad.nl/

## [0.90.29] - 2026-12-13

### Added

- Beheer `/beheer/verenigingen`: actie «Vraag stellen» aan de aanmaker (standaardtekst
  aanpasbaar), badge «Vraag verstuurd», optionele reden bij verbergen, en automatische
  mail bij afwijzen/verbergen (vriendelijke standaardtekst of eigen reden).
- Herbruikbare `VerenigingModeratie`-service voor goedkeuren/verbergen + mails.
- Artisan `verenigingen:pending` (`--json`, `--notify-webhook`) en
  `verenigingen:set-status {id} {goedgekeurd|verborgen}` (`--reden=`).

### Changed

- Goedkeuren/verbergen van verenigingen loopt via dezelfde moderatie-service als de
  Artisan-commando’s (geen dubbele mail-logica in de controller).

## [0.90.28] - 2026-12-09

### Changed

- Entpagina's (fruitbomen-enten, onderstammen-per-fruitboom) leesbaarder:
  «Kort gezegd» bovenaan, techniekkeuze als kaarten op mobiel, per techniek een
  feitenregel (wanneer, dikte, past bij), stappen met tekeningen inklapbaar
  (op mobiel dicht, behalve de Engelse plakenting), veelgemaakte fouten als
  kader, nazorg uitklapbaar, inhoudsopgave inklapbaar op mobiel en grotere
  tekst. Onderstammen: snel antwoord per fruit bovenaan en de meidoorn-vraag
  als korte lijst.
- Redactionele noot over «aanschuinen» verwijderd uit de zoogenten-sectie.
- Ronde 2: Engelse plakenting (standaard, beste keuze voor beginners) staat nu vóór plakenten; kaarten op mobiel compacter (label naast waarde); onderstam «per fruit in detail» en bronnen inklapbaar op mobiel; losse nazorg-regel samengevoegd.
- Ronde 3: labelkolom in de mobiele kaarten breder (geen afgebroken «ONDERSTAMMEN»); in «Voordat je gaat enten» zijn «Drie woorden» en «Enthout knippen» inklapbaar op mobiel.

## [0.90.27] - 2026-12-09

### Changed

- Productierelease van de stadspagina-hulpcontent uit 0.90.19 (#516):
  hulpblok bij 0 aanbiedingen, «Zo haal je een plant op» en «Zo geef je een
  plant weg», en extra FAQ over meenemen en verzending.

## [0.90.26] - 2026-12-09

### Fixed

- Onderstammen-boomgrootte: leesbare legenda onder de plaat, «Bekijk groot»
  naar de volle webp, alt-tekst met alle zeven onderstammen.

## [0.90.25] - 2026-12-09

### Fixed

- Onderstammen-boomgrootte: bijschrift en alt beginnen bij M27 (zeer zwak).

## [0.90.24] - 2026-12-09

### Changed

- Entstap-tekeningen en onderstammen-boomgrootte: webp i.p.v. svg; bredere
  tekeningkolom zodat labels leesbaar blijven.

## [0.90.23] - 2026-12-09

### Fixed

- Stap-SVG’s enten: vaste bijschriftstrook, labels met lijntje, anatomie
  (lange schuine overlap, tong, spleet/wig, T-oculatie, chip, zoogenten) en
  boomgrootte zonder stam door de kroon.

## [0.90.22] - 2026-12-09

### Added

- Stap-voor-stap SVG-illustraties bij elke genummerde entstap in Fruitbomen
  enten (42 stuks, eigen werk, consistente vlakke stijl).
- Boomgrootte-vergelijking (M9→zaailing) op Onderstammen per fruitboom.

## [0.90.21] - 2026-12-09

### Fixed

- Spelling en grammatica in Fruitbomen enten en Onderstammen per fruitboom
  (o.a. d/t in kop «Wat wortelt…», Engelse plakenting, het snijvlak, één of
  meer/twee, halverwege de zomer, cambiumlagen/elkaar, naslagwerken,
  Van Diepen, eDepot).

## [0.90.20] - 2026-12-09

### Added

- Kennisbank-blokken `tabel` en `tekening` (scrollbare tabel + tekening-placeholder
  die later met `foto` of `src` te wisselen is).
- FAQ + FAQPage-schema op kennisbankartikelen met een `faq`-veld.

### Changed

- Artikel Fruitbomen enten uitgebreid met enttechnieken (stappen, fouten,
  tekening-placeholders), overzichtstabel en FAQ; links naar onderstammen en
  /vermeerderen.
- Artikel Onderstammen per fruitboom uitgebreid met naslagtabel, eerlijke
  meidoorn-passage en sectie «Onderstammen zelf kweken».

## [0.90.19] - 2026-12-06

### Added

- Stadspagina's (`/gratis-planten/{stad}`): bij 0 aanbiedingen een hulpblok
  «Staat er nog niets in {stad}?»; na de kaart (en optioneel plantenasiel)
  de blokken «Zo haal je een plant op» en «Zo geef je een plant weg»;
  FAQ aangevuld met meenemen en verzending (NL én BE). Amersfoort-FAQ en
  Belgische zadenbib-FAQ blijven zoals ze waren (geen wederzijds-contactzin
  op BE).

## [0.90.18] - 2026-12-04

### Added

- Stadspagina's (`/gratis-planten/{stad}`): bovenaan één regel met het
  echte aantal aanbiedingen rond de stad (zelfde straal als de kaart), of
  een eerlijke lege staat («Nu staat er niets online rond Breda. Zet jij
  iets neer, dan zien je buren het hier.»). De knop «Zelf iets aanbieden»
  staat eronder.
- Blok «Plantenasiel {stad}» op stadspagina's zonder eigen organisatieblok:
  staat er een asiel in de stad zelf, dan met adres en links; anders staat
  er eerlijk dat er hier nog geen is, met het dichtstbijzijnde bekende
  asiel (hemelsbrede afstand, tot 80 km) en een link om er een aan te
  melden. Geen blok voor Belgische steden zonder asiel.
- `/gratis-planten`: regel «Veel gezocht» (Amsterdam, Rotterdam, Utrecht,
  Den Haag) en de provincies staan dichtgeklapt (details/summary, werkt
  zonder scripts; het zoekveld klapt provincies met treffers open).
- `/deelplekken`: legenda onder de kaart (ruit = vaste deelplek, rondje =
  tijdelijk evenement).

### Changed

- Twee vaste linklabels voor plekken: «Over deze plek» (infokaart op de
  site) en «Website van de plek» (externe link). Vervangt Meer info, Meer
  informatie, Bron en Website in lijsten, popups en de infokaart.
- Kaart op de stadspagina: deelplekken zijn echt een ruit (was een rondje
  door een CSS-volgorde) en hebben een andere kleur dan aanbod; legenda
  noemt de vorm. Markers hebben een titel voor toetsenbord en
  schermlezers.
- `/deelplekken`: korte intro; de uitleg met bekende plekken en tips staat
  onder de lijst.
- Homepage: tweede «Word lid»-knop onder «Zo werkt het» weggehaald.
- STEKchallenge: teksten op de homepage en op `/stekchallenge` doen niet
  meer alsof de stekmaand loopt; de workshop-knop van 8 november verdwijnt
  na die datum.
- Fotocredit bij jostabes en kerstroos ingekort tot alleen de naam.
- `/organisaties/plantenasiel-leiden`: tweede tijdenblok («Langskomen in
  Leiden») weggehaald; de tijden staan al bovenaan.

## [0.90.17] - 2026-12-04

### Added

- Opens-teller voor korte deellinks: elke keer dat een mens `/s/{code}`
  opent, telt de site +1 per post en per dag (tabel `post_link_opens`,
  alleen aantallen). Bots, link-previews (o.a. facebookexternalhit,
  Facebot), HEAD-verzoeken, lege user-agents en prefetch tellen niet
  mee. Geen IP, cookie of user-agent opgeslagen.
- Kolom **Opens** (totaal, vandaag, laatste 7 dagen) op `/beheer/posts`.

### Changed

- De redirect van `/s/{code}` blijft gelijk (302 naar dezelfde
  UTM-URL); een fout in de teller breekt de redirect niet.

## [0.90.16] - 2026-12-03

### Fixed

- Broodkruimels op `/gratis-tuinplanten` en `/gratis-zaden` stonden als
  genummerde lijst, omdat die stijl alleen in het stektips-stylesheet
  zat. De stijl staat nu in de gedeelde site-stylesheet, zodat alle
  pagina's met die broodkruimels eruitzien als op de stektips-pagina's.
- De knoppenrij (`.home-actions`) op diezelfde pagina's (en op `/aanbod`)
  gebruikt nu ook de gedeelde stijl, in plaats van alleen het
  home-stylesheet.

## [0.90.15] - 2026-12-03

### Added

- `/gratis-tuinplanten`: landingspagina over gratis tuinplanten, vaste
  planten en struiken (leden, plantenasiel Zeist, Struikroven, scheuren),
  met links vanaf home, footer en `/gratis-planten`.
- `/gratis-zaden`: landingspagina over ophalen bij zadenbibliotheken en
  leden; aantal plekken dynamisch uit deelplekken-data; geen bestellen
  of opsturen.
- Plantenasiel Utrecht (`/organisaties/plantenhuis-utrecht`): rijke pagina
  met openingstijden en bereikbaarheid uit plantenasiel.nl; title/meta
  noemen «Plantenasiel Utrecht».
- Amersfoort-stadspagina: FAQ dat er (bij ons weten) geen plantenasiel is,
  met afstand tot Zeist uit coördinaten en link naar Plantenasiel Zeist;
  Houten en Utrecht genoemd omdat die in de data staan.

### Changed

- Plantenasiel Leiden: uitgebreider in de lijn van Haarlem (bezoek,
  brengen/ophalen, plant aanbieden), alleen met info uit Goed Leiden /
  bestaande data.
- Stektips anthurium en laurier: title/H1/meta beginnen met de zoekterm;
  vollere stappen, benodigdheden en veelgemaakte fouten. Bladstek-artikel
  idem; interne links vanaf `/stektips` met anker «anthurium stekken» /
  «laurier stekken».

## [0.90.14] - 2026-12-02

### Added

- Op /in-de-media een nieuwe vermelding: Elke Dag Groener (2 december
  2026, «Gratis planten scoren? Zo maak je jouw huis en tuin groener
  zonder geld uit te geven»), met lokale og-preview en bronvermelding.
  Kaarttekst via optioneel veld `tekst` (inhoud artikel, zonder de kop
  te herhalen).

## [0.90.13] - 2026-11-30

### Fixed

- Soort-meta: latijn komt in dezelfde haakjes als een bestaande
  `seo_naam` (bijv. «Salie (salvia, Salvia officinalis)»), geen
  «(salvia) (Salvia officinalis)».
- Hortensia-intro: «Softwood» → «Zacht stek in de late lente».
- `/aanbod`-intro: «Versturen doen we niet» → «Opsturen gebeurt niet».

## [0.90.12] - 2026-11-30

### Changed

- `/stektips?categorie=…` (en andere filters) canonicaliseert naar `/stektips`,
  zodat filter-URL’s niet apart in de index blijven staan.
- Interne links vanaf `/stektips` en `/vermeerderen` naar soortpagina’s met
  anker «{soort} stekken» (salie: «Salie (salvia) stekken»; zwarte vlier ook
  «vlier stekken»). Hub linkt ook naar stekpoeder en bladstek.
- Soortpagina’s hortensia, monstera, laurier, salie, klimop, scindapsus,
  anthurium en zwarte vlier: korte soortspecifieke intro; zwarte vlier-meta
  noemt vlier/vlierbes/Sambucus nigra.
- `/aanbod`: title, H1 en meta noemen gratis zaden; intro linkt naar
  zadenbibliotheken en benadrukt zelf ophalen (geen versturen).
- Plantenasiel Leiden en Haarlem: title/meta met adres en openingstijden
  (uit bestaande brontekst); tijden direct onder de H1. Interne links vanaf
  `/deelplekken` en de stadspagina’s Leiden/Haarlem.
- Home houdt merkzoekwoorden; zichtbare link «Gratis planten ophalen in jouw
  stad» naar `/gratis-planten`. Die landingspagina krijgt ophalen/afhalen-meta.
- Stekpoeder: title/H1/meta en H2’s «gebruiken» en «zelf maken» vóór
  alternatieven. Bladstek-meta noemt «bladstek» en de werkwijze.

## [0.90.11] - 2026-11-30

### Fixed

- De deploy-route voor `gp:samenvoegen-vereniging-nop-emmeloord` stond niet
  in de CSRF-uitzonderingen, waardoor de dry-run/apply-workflow op productie
  HTTP 419 gaf en niet draaide. De route is nu uitgezonderd, net als de
  andere `/deploy/*`-routes.

## [0.90.10] - 2026-11-30

### Added

- Eenmalig, idempotent commando `gp:samenvoegen-vereniging-nop-emmeloord` (via
  workflow «Samenvoegen Groei & Bloei NOP/Emmeloord», dry-run of apply) voegt
  de dubbele vereniging Groei & Bloei Noordoostpolder/Urk samen: koppelingen
  van id 7 (plaats Noordoostpolder) gaan naar id 6 (plaats Emmeloord), zonder
  dubbele rijen; daarna verdwijnt id 7. Aanbod hangt aan het lid en volgt
  automatisch. Geen mail aan leden. Uitvoer en logs bevatten alleen ids en
  aantallen.
- 301 van `/organisaties/groei-bloei-noordoostpolderurk-noordoostpolder` naar
  `/organisaties/groei-bloei-noordoostpolderurk-emmeloord`.

## [0.90.9] - 2026-11-30

### Changed

- Op /in-de-media hebben de kaarten van Moestuinvriend en Stichting
  Steenbreek een fotopreview met bronvermelding, in plaats van het
  groene typografische vlak. Kaartteksten ongewijzigd.

## [0.90.8] - 2026-11-30

### Fixed

- Op /in-de-media hebben de fotopreview en het groene typografische vlak
  op tablet en desktop dezelfde hoogte, zodat datum, medium en titel in
  één rij op één lijn staan. De foto vult dat vlak; de bronregel ligt
  over de onderkant van de foto.

## [0.90.7] - 2026-11-30

### Added

- Op /in-de-media twee nieuwe vermeldingen, nieuwste eerst: Moestuinvriend
  (27 november 2026, «Gratis zaden en plantjes in je buurt») en Stichting
  Steenbreek (24 november 2026, «Gratis planten: buren verbinden en samen
  de wereld groener maken»). Kaarten zonder eigen beeld tonen de bestaande
  typografische preview met de naam van het medium.

## [0.90.6] - 2026-11-30

### Changed

- Een echte cron-run voor onbevestigde accounts logt nu ook de voorraad
  (onbevestigd_actief, op_dag_7, op_dag_14, op_dag_20_of_ouder en de
  overige aantallen), ná het versturen en opruimen. Alleen aantallen,
  geen persoonsgegevens.

### Fixed

- "Cron queue & expiry" telt een HTTP 200 zonder geldige JSON (bijvoorbeeld
  de Imunify-wachtpagina "One moment, please…") niet meer als geslaagd.

## [0.90.5] - 2026-11-28

### Changed

- Deploys en backups geven alleen nog een foutmelding (en een mail) als er echt
  iets mis is. Blokkeert de hostingbeveiliging (Imunify) het adres van de
  GitHub-computer waarop de taak draait, dan start de taak vanzelf opnieuw op
  een andere computer (maximaal 3 keer). Dat geldt voor "Deploy staging
  (cPanel)", "Deploy production (HTTPS hook)" en "Encrypted backups".
  Een echte fout (verkeerd token, mislukte migratie, kapotte backup) blijft
  direct rood. De deploy-hook geeft bij zo'n blokkade nu exitcode 75, de
  zelftest dekt dat.
- "Onbevestigd-verwijderen dry-run" probeert bij een Imunify-403 tot 3 keer.
- "Cron queue & expiry" logt het blok `unverified_deletions` (sent_dag7,
  sent_dag14, sent, purged, failed, skipped) nu volledig, alleen aantallen.

### Fixed

- Kaartpopup op de stadspagina's (/gratis-planten/<stad>) heeft nu dezelfde
  opmaak als op /deelplekken: sluitknop 44×44, titel valt niet onder de ×
  en het popup is nooit breder of hoger dan de kaart (ook niet onder de
  zoomknoppen). De popupopmaak staat nu in één gedeeld stylesheet. Bij een
  lange aanbodlijst blijven titel en sluitknop staan en scrolt alleen de
  lijst, met een zachte fade onderaan zolang er meer te zien is.
- Op de stadskaart staan alle markers in beeld (bijvoorbeeld Rotterdam op een
  smal scherm); er wordt niet verder dan zoomniveau 14 ingezoomd.

## [0.90.4] - 2026-11-28

### Fixed

- In het venster "Meer info" van een deelplek (en in het kaartpopup)
  breken tijden en dagen niet meer midden in het bereik. "10–12.30 u",
  "15–19 u" en "Di–vr" blijven op één regel.
- In het kaartpopup is de sluitknop (×) nu 44×44 groot en valt hij niet meer
  over de titel van de deelplek (bijvoorbeeld "Zadenbib Bibliotheek Laarne").
  Op een smal scherm is het popup nooit breder dan de kaart; een lange titel
  loopt dan door op een tweede regel.

## [0.90.3.1] - 2026-11-29

### Fixed

- De pin van de plantenbieb van Oost & Co in Schiedam staat nu op de gevel
  aan Lorentzlaan 3, 3112 KE Schiedam. De kaart gebruikt hier de exacte
  coördinaten (51.917578, 4.415965), omdat de gewone afronding de pin
  ongeveer 47 meter te noordelijk zette.
  Bron: https://www.oostpactdoor.nl/de-plantenbieb-van-morten

## [0.90.3] - 2026-11-28

### Added

- Zadenbib Bibliotheek Laarne op de deelplekkenkaart (Keistraat 5, Laarne),
  samen met Velt. Gratis zaden, maximaal 4 zakjes per bezoeker. Vanaf
  september in winterslaap; zaden inbrengen kan wel. Openingstijden van de
  bib staan in de beschrijving.
  Bron: https://laarne.bibliotheek.be/en/node/281

## [0.90.2] - 2026-11-28

### Changed

- De schakelaar `UNVERIFIED_DELETION_ENABLED` kan nu via een GitHub
  variable in de server-.env worden gezet, net als de
  activatieherinnering. Staat de variable niet, dan blijft de
  schakelaar uit.

## [0.90.1] - 2026-11-28

### Fixed

- Op /aanbod?plant= zat de vermeerderkaart (lege staat) tegen de
  filterpills aan. Daaronder staat nu dezelfde 1rem als tussen het
  zoekformulier en de kaart, en tussen de pills en de landkaart.

## [0.90.0] - 2026-11-28

### Added

- Onbevestigde accounts: extra herinneringen op dag 7 en dag 14, daarna
  de verwijdermail op dag 20 en opruimen 7 dagen later. Accounts met
  aanbod of berichten worden overgeslagen. Alles achter de schakelaar
  `UNVERIFIED_DELETION_ENABLED` (standaard uit). De herinnering na
  24 uur blijft zoals die is. `gp:onbevestigd-verwijderen --dry-run`
  telt per moment: dag 7, dag 14, dag 20 of ouder, te verwijderen,
  overgeslagen met aanbod of berichten, en zonder beide. Het
  deploy-endpoint staat bij de CSRF-uitzonderingen, zodat de dry-run
  vanaf GitHub zonder sessie werkt.

## [0.89.5] - 2026-11-27

### Fixed

- De extra marge onderaan de kaart van 0.89.4 zoomde op 390 px te ver
  uit, waardoor je weer grote bolletjes zag. De strakkere zoom van
  0.89.3 is terug, met alleen de beveiliging dat bolletjes binnen het
  kaartvak blijven. Namen blijft zichtbaar, zonder overlap.

## [0.89.4] - 2026-11-27

### Fixed

- Op 390 px viel het zuidelijkste bolletje in België (Namen) over de
  onderrand van de kaart. De beginuitsnede houdt nu meer ruimte onderaan,
  en bolletjes blijven binnen het kaartvak.

## [0.89.3] - 2026-11-27

### Changed

- Clustering op /aanbod en /deelplekken: op mobiel vult Nederland en
  België de kaart beter (minder lege buurlanden). De bolletjes zijn op
  smalle schermen kleiner (32–44 px, dunnere evenement-ring) zodat ze
  elkaar niet meer bedekken, en je ziet nog steeds duidelijk meer
  regio's dan de oude 6 of 7 bolletjes.

## [0.89.2] - 2026-11-27

### Fixed

- De voorbeelden bij «Wanneer is de plek open?» passen nu op een smal
  scherm (360 en 390 px).
- In Meer info staat de openingstijd in de rij Openingstijden. Is er
  niets ingevuld, dan is die rij weg. Geen aparte zin «Open: …» erbij.

## [0.89.1] - 2026-11-27

### Changed

- Clustering op de kaarten van /aanbod en /deelplekken is minder grof: op
  mobiel zie je bij de beginzoom van Nederland meer losse bolletjes
  (maxClusterRadius 40 in plaats van 55). Dicht bij elkaar blijven ze
  samengevoegd, zodat de kaart overzichtelijk en snel blijft.

## [0.89.0] - 2026-11-27

### Added

- Plek aanmelden is makkelijker te vinden: een zin in de intro van
  /deelplekken, een knop bij een zoekopdracht zonder resultaat (boven
  de kaart) en een link in het menu op de telefoon, onder Doe mee.
  Allemaal naar het bestaande formulier. Bestaande aanmeldlinks
  (homepage, voettekst en de vraag op /deelplekken) gaan daar nu
  ook heen.
- Op het formulier kun je optioneel aangeven wanneer de plek open is
  (altijd, op vaste dagen of in een seizoen). Die regel is na
  goedkeuring te zien bij Meer info, en in beheer bij de aanmelding.

## [0.88.1] - 2026-11-27

### Changed

- De oranje knop «Bied … aan» op de kaart bij /aanbod?plant= is vervangen
  door de bestaande soortfoto (Wikimedia Commons, zelfde credit als op
  de stektip), als WebP in kaartformaat. Staat er geen foto, dan blijft
  de kaart zonder beeld. Aanbieden is een tekstlink «Zelf aanbieden»
  naast «Bekijk de tip». Zonder tip en zonder foto blijft alleen de zin
  met een tekstlink over.


## [0.88.0] - 2026-11-27

### Added

- Voorstel voor onbevestigde accounts: na 20 dagen en 3 herinneringen een
  mail dat het account wordt verwijderd, en na 7 dagen opruimen (inclusief
  gekoppelde data, via de bestaande AVG-wisfunctie). Standaard uit, ook in
  de cron. Artisan `gp:onbevestigd-verwijderen` is dry-run (alleen aantallen,
  geen e-mailadressen of namen); `--uitvoeren` verstuurt en verwijdert.
  Staging-telling via `POST /deploy/onbevestigd-verwijderen`. Nog niet naar
  productie en geen cron op productie.

## [0.87.1] - 2026-11-27

### Fixed

- De kaart «zo maak je er meer van» bleef onzichtbaar nadat de pagina
  was geladen: het zoekscript verborg de hele plantsectie, inclusief
  die kaart. Nu verdwijnt alleen de server-lijst (de JS-lijst toont
  die resultaten). Staat de plant er nog niet op, dan blijft de kaart
  bovenaan zichtbaar; is er wél aanbod, dan komt ze onder de
  resultaten.

## [0.87.0] - 2026-11-27

### Added

- Bij zoeken op een plant op /aanbod zie je een kaart met hoe je er meer
  van maakt, uit de bestaande stektips (methode en beste tijd). Staat die
  plant er nog niet op, dan nodigt de kaart je uit om die zelf aan te
  bieden, met een knop naar het aanbiedformulier (plant al ingevuld).
  Is er wél aanbod, dan staat de kaart kleiner onder de resultaten. Van
  planten zonder stektip zie je geen tip, wel de uitnodiging om aan te
  bieden. Link naar de bestaande stektip-pagina als die er is.

## [0.86.2] - 2026-11-27

### Added

- Plantenbieb Hoogeloon op de deelplekkenkaart (Heuvelseweg 10). Open van
  1 april tot 1 oktober, op woensdag en zaterdag van 10 tot 17 uur,
  tegelijk met bezoektuin Buitenparadijsje (van Lenneke Van de Sande).
  Website: https://www.buitenparadijsje.com/

## [0.86.1] - 2026-11-27

### Fixed

- Zolang de balk «Ook als app» zichtbaar is, schuift de onderkant van
  de pagina eronder vandaan. De laatste footerregel en knoppen onderaan
  blijven zo bereikbaar, ook boven de iPhone-veilige zone.

## [0.86.0] - 2026-11-27

### Added

- Gratis planten als app: in het mobiele menu (onder Doe mee, na een lijn)
  en in de footer staat de link «Gratis planten als app». Niet in het
  menu op groot scherm. De pagina /app toont per situatie één scherm:
  op Android «Installeer de app», op iPhone in Safari drie stappen, op
  de computer de uitleg om het op je telefoon te doen, in een andere
  browser «Open deze pagina in Safari of Chrome», en als de app al
  open is «Je hebt de app al». Op Mijn account verwijst het
  beginscherm-blok naar die pagina.
- Balk «Ook als app» met «Installeren» (op iPhone «Hoe?») en een
  sluitkruis. De balk komt zo’n anderhalve seconde na «Gelukt, je
  aanbod staat online!» of bij een tweede bezoek na de eerste keer
  scrollen, wat het eerst gebeurt. Nooit bij het eerste bezoek, nooit
  meer vanzelf na wegklikken, en nooit als de app al open is. De
  Feedback-knop is weg zolang de balk staat.

### Fixed

- In het open menu op een smal scherm schemerde de tekst van de
  homepage door het paneel. De achtergrond van het menu is nu helemaal
  dekkend.

## [0.85.1] - 2026-11-27

### Added

- In beheer, bij Verenigingen, kun je de naam van een vereniging wijzigen.
  De link naar de pagina blijft hetzelfde.


## [0.85.0] - 2026-11-25

### Changed

- Badges op Mijn account zijn klikbaar, behaald en nog niet behaald. Een tik
  op een nog niet behaalde badge brengt je naar de plek waar je hem kunt
  halen: postcode of adres op je profiel (met anker en focus op dat veld),
  het aanbiedformulier, het aanbod (om een bericht te sturen), je inbox of
  een nieuw ervaringsformulier. Behaalde badges gaan naar dezelfde plek.
  Oprichtersbadges, Pionier en Vaste plant kun je niet zelf invullen; die
  wijzen naar een korte uitleg op dezelfde pagina. Elke tegel is een link
  met hover- en focusstaat en een tikvlak van minstens 44 px.

## [0.84.10] - 2026-11-25

### Fixed

- Gesprekspagina: na versturen zette Safari de oude scrollpositie terug
  (vaak onderaan, waar het vak eerder stond). Het vak staat nu bovenaan,
  maar zou dan alsnog buiten beeld vallen. Bij `load` en `pageshow` springt
  de pagina opnieuw naar het invoervak, ook in een korte iPhone-viewport
  met de melding «Bericht verstuurd».

## [0.84.9] - 2026-11-25

### Changed

- Gesprekspagina: het invoervak staat bovenaan, direct onder de kop «Gesprek
  met …» en de woonplaatsregel, op mobiel en desktop. De berichten staan
  nieuwste eerst, pal onder het vak; oudere berichten staan eronder. Tips,
  contact en melden blijven in het inklapblok, onder de berichten, zodat het
  nieuwste bericht niet naar beneden wordt geduwd. Bij openen en na versturen
  krijgt het vak focus (`autofocus` plus `focus()` in JS). Op iOS opent het
  toetsenbord daarbij meestal pas na een tik.
- De chat-shell met invoervak onderaan en het meescrollen naar het laatste
  bericht zijn weg. De fade van 0.84.8 (tegen een afgeknipte regel onder de
  panelen) is daarmee overbodig en verwijderd. Na versturen springt de pagina
  naar boven, zodat het vak ook in een korte Safari-viewport (met
  browserbalk en de melding «Bericht verstuurd») in beeld blijft.

## [0.84.8] - 2026-11-25

### Fixed

- Gesprekspagina: als je naar het laatste bericht scrollt, werd een restje van
  het bericht daarboven hard afgeknipt, pal onder de info-panelen. Daar zit nu
  een korte overgang naar de achtergrond, zodat die rand niet meer als een
  afgeknipte regel oogt.

## [0.84.7] - 2026-11-25

### Fixed

- Gesprekspagina op desktop: de drie info-panelen (Veiligheidstips, Verder
  contact, Melden of blokkeren) bleven onzichtbaar, omdat de mobiele
  samenvatting een gesloten `<details>` is en de inhoud dan niet toont.
  Op brede schermen gaat die samenvatting nu open, zodat de panelen weer
  onder elkaar staan.
- Tijdens typen schuift de berichtenlijst mee, zodat het laatste bericht
  niet onder het groter wordende invoervak verdwijnt.

## [0.84.6] - 2026-11-25

### Fixed

- In het aanbod-detailvenster kwam de laatste regel (zoals «Beschikbaar tot»)
  onder de actiebalk tevoorschijn, en op een lang aanbod vielen «Afstand» en
  de datums achter de knoppen weg. De balk sluit nu aan op de onderkant, de
  foto is iets lager, zodat de velden en knoppen samen in beeld blijven.

## [0.84.5] - 2026-11-25

### Fixed

- Gesprekspagina op mobiel: de drie info-panelen staan achter één knop
  («Tips, contact en instellingen»), zodat er meer berichten in beeld passen.
  Het typvak krijgt meer ruimte naast een compactere «Verstuur»-knop, en
  tussen het laatste bericht en het vak zit duidelijkere ruimte. Op desktop
  blijven de drie panelen gewoon onder elkaar zichtbaar.

## [0.84.4] - 2026-11-25

### Fixed

- In het aanbod-detailvenster blijven «Stuur bericht» en «Sluiten» onderaan in beeld,
  ook als er veel velden en een grote foto staan.

## [0.84.3] - 2026-11-25

### Added

- Oprichtersbadge «Een van de eerste 200» (tin, zelfde stijl als 10/50/100). Gaat
  automatisch naar de eerste 200 leden op volgorde van aanmelden; wie al een
  hogere tier heeft (10/50/100) ziet alleen die. Geen losse toekenning of
  backfill: het lidnummer wordt berekend.

### Fixed

- Beheerders in `ADMIN_DASHBOARD_EMAILS` kregen geen lidnummer, en zagen daardoor
  de oprichtersbadge («Een van de eerste 10/50/100/200», met «Je bent lid nummer
  …») niet op hun eigen account. Zij tellen nog steeds niet mee voor andere
  leden (nummers schuiven niet), maar krijgen zelf wél een lidnummer. Stats-lezers
  blijven buiten de telling.

## [0.84.2] - 2026-11-25

### Added

- Aanbod-detailvenster geldt nu overal waar aanbodregels staan: zoek- en
  postcoderesultaten, stadspagina's, soort-/plantlijsten, verenigingspagina's,
  deelplekkaarten en kaartpopups. Eén gedeelde component (`aanbod-detail.js` +
  Blade-partials), geen kopieën.
- Het venster toont alle nuttige velden die al in de data zitten, lege velden
  blijven weg: volledige omschrijving, aantal, catalogussoort (+ andere namen
  en stektips-link), plaats en afstand, geplaatst/beschikbaar tot, aanbieder
  (voornaam, geen e-mail of straat) en eventueel lidmaatschap. Bij meerdere
  foto's kun je wisselen. Deelplekken en evenementen hebben een eigen venster
  met beschrijving, adres, datum en bronlink (openingstijden alleen als die in
  de data staan; die kolom bestaat nog niet).

### Fixed

- Als «Stuur bericht» niet kan (bijvoorbeeld je eigen aanbod) zie je nu een
  duidelijke melding op de pagina waar je vandaan kwam, in plaats van stil
  terug te vallen op `/aanbod`.
- Zoeken op een kale postcode zonder land («8102», «8102 AB») werd als vrije tekst naar
  Nominatim gestuurd, dat «8102» als huisnummer las: zoeken op 8102 gaf Enschede in plaats van
  Raalte (`/api/zoeken?q=8102`, ook op productie). De geocoder probeert zo'n postcode nu eerst
  als Nederlandse postcode via PDOK; vindt PDOK niets (bijv. een Belgische postcode), dan blijft
  de oude route gelden.
- Hero-zoekveld: een typfout in een plantnaam («monstra») gaf een willekeurige plaats
  (Nominatim gaf «1860 Meise»). Als de invoer dicht bij een plantnaam ligt en het gevonden
  label niet op wat is getypt lijkt, toont de lege staat nu «Bedoelde je Monstera?».

## [0.84.1] - 2026-11-25

### Changed

- Gesprekspagina (`/account/gesprek/{id}`): chat-layout zodat het berichtvak op
  mobiel meteen in beeld staat. Berichten scrollen naar het laatste, het
  invoervak blijft onderaan (ook boven het toetsenbord via `visualViewport`).
  Autofocus alleen op desktop; op iOS/aanraakschermen niet, zodat het
  toetsenbord niet vanzelf opengaat en de laatste berichten wegduwt.
  Veiligheidstips, verder contact en melden/blokkeren staan in inklapbare
  blokken. Footer en feedbackknop zijn op deze pagina verborgen.

## [0.84.0] - 2026-11-25

### Added

- Hero-zoekveld op de homepage zoekt nu op plaats, postcode én plant, in één veld
  (`/aanbod?zoek=`). `App\Services\ZoekIntent` herkent: postcode, bekende stad, plantnaam /
  volksnaam / Latijnse naam (`plantensoorten.json`), een woord uit het aanbod (bv. «vetplant»)
  of een combinatie als «monstera haarlem» (ook «haarlem monstera», «monstera in Haarlem»,
  «8102 monstera»), en stuurt door naar de bestaande `?q=` en `?plant=`. Rest gaat via de
  geocoder (PDOK/Nominatim, gecachet; max. 30 opzoekingen per uur per IP vanuit het hero-veld).
- Nette lege staat op `/aanbod` voor invoer die geen plaats of plant is: «Ik vond geen plaats
  of plant met “…”», met «Bedoelde je …?» uit de plantencatalogus en gewoon het nieuwste
  aanbod en de kaart eronder.
- Statusregel bij plaats + plant: «Rond Haarlem: 2 aanbod met “monstera”».

### Changed

- Plant zoeken (`/aanbod?plant=`, `/api/zoeken?plant=`) vindt nu ook aanbod onder een andere
  naam van dezelfde soort (volksnaam, synoniem, Latijnse naam) en via het gekozen soort-id:
  «gatenplant» vindt ook «Monstera». Accent- en hoofdletterongevoelig.
- Teksten hero (homepage en «Ik zoek een plant» op /hoe-werkt-het): label «Wat of waar zoek je?»
  (was «Wat is er bij jou in de buurt?»), placeholder «Plaats, postcode of plant», hulpregel
  met voorbeelden, meta-description «Zoek op plaats, postcode of plant». Het veld heet nu `zoek`
  en vult het browser-postcode-autocomplete niet meer in; `?q=` en `?plant=` blijven werken.
- Bij plaats + plant verbergt de pagina de server-lijst «alle plaatsen», zodat er geen dubbele
  lijst staat.

## [0.83.0] - 2026-11-25

### Added

- Zoekresultaten (`/aanbod`): tik op een aanbodregel (foto of tekst, bv. «Te geef vetplant
  (4 stuks)») en je ziet meer info met een grote foto in een detailvenster: type, omschrijving,
  aantal, wie en waar (alleen plaats, geen adres), eventueel meerdere foto's en «Stuur bericht».
  Op mobiel schuift het venster van onderen in, op desktop staat het in het midden. Sluiten kan
  met de knop, ×, Esc, een tik naast het venster of de terugknop van de telefoon.
  «Stuur bericht» blijft ook in de lijst direct bruikbaar. Het venster gebruikt alleen gegevens
  die de zoekresultaten al tonen; er is geen aparte detailpagina of nieuwe openbare URL.

## [0.82.3] - 2026-11-25

### Fixed

- Staging had geen `SMTP_*` in de GitHub Environment, waardoor de deploy de repo-secrets
  (andere mailbox) schreef. Bevestigingsmails stonden in `mail_log` op ok maar kwamen niet
  aan (sinds 16 nov). Staging gebruikt nu dezelfde mailbox als productie
  (`mail.gratisplanten.nl` / info@). Zie `AGENTS.md`.

## [0.82.2] - 2026-11-25

### Added

- Statische afbeelding `public/img/nieuwsbrief/editie-1-kaart.jpg` (kaartbeeld voor nieuwsbrief
  editie 1), bereikbaar op `/img/nieuwsbrief/editie-1-kaart.jpg`. Verder geen wijzigingen aan de site.

## [0.82.1] - 2026-11-25

### Fixed

- Brevo-webhook `POST /webhooks/brevo/{token}` uitgezonderd van CSRF-validatie: Brevo
  stuurt geen sessie/token en kreeg daardoor een 419 in plaats van de afmelding te
  verwerken (gevonden bij de browsertest op staging).

## [0.82.0] - 2026-11-25

### Changed

- Nieuwsbrief wordt **opt-out** (bouwt voort op PR #338): bevestigde, actieve leden
  staan standaard aan, nieuwe leden krijgen het vinkje standaard aan bij registreren,
  en op het profiel kun je je afmelden (vinkje weg + Opslaan). Geen double opt-in en
  geen Brevo-DOI-mail meer. Onbevestigde accounts worden niet meegenomen.
- Migratie `2026_11_25_140000_newsletter_opt_out_backfill`: kolom
  `newsletter_opt_out_at` (zelf afgemeld, voorkomt her-aanzetten) en eenmalige,
  idempotente zet van bevestigde, actieve leden zonder keuze op aan.
  `php artisan gp:nieuwsbrief-backfill --dry-run` toont alleen het aantal.
- Brevo-sync zet alleen contacten op lijst 6 (upsert); verstuurt nooit een mail of
  campagne. Een afmelding in Brevo (blacklist/uitgeschreven) wint van de site.
  `BREVO_SYNC_ENABLED` (standaard uit) bepaalt of de site Brevo aanroept, zodat
  staging de echte lijst niet raakt.
- Brevo-webhook (`POST /webhooks/brevo/{token}`) zet de vlag uit bij `unsubscribed`,
  `spam` en `contactDeleted`; beveiligd met token. Zie `docs/nieuwsbrief.md` (o.a. de
  stap om de webhook-URL bij de productie-release om te zetten, en de afmeldlink-eis
  voor campagnes).
- Privacyverklaring: nieuwe sectie «Nieuwsbrief en Brevo» (opt-out, Brevo als
  verwerker, afmelden) en bijgewerkte grondslag/bewaartermijn.

## [0.81.18] - 2026-11-25

### Changed

- Eeuwig moes: aparte, bijgesneden desktopfoto voor de brede hero, gecentreerd
  op bladrozet en stengels (zelfde Commons-origineel van FarceRéjeane,
  CC BY-SA 4.0). De bestaande foto blijft op mobiel. Optioneel veld
  `desktop` in `data/soort-afbeeldingen.json`; andere soorten zonder dat
  veld blijven ongewijzigd (`<picture>` met media-query vanaf 700px).

## [0.81.17] - 2026-11-25

### Fixed

- Aanbod-knop en SEO-tekst op stektips-pagina's volgt de vermeerdering: «stekjes»
  als de soort te stekken is, «zaad» als die alleen via zaad gaat, anders
  «plantjes» (scheuren, uitlopers, enten, knollen). Zelfde woordkeuze op de
  aanbodpagina met plantfilter.

## [0.81.16] - 2026-11-25

### Added

- Palmkool (`Brassica oleracea var. palmifolia`) als soort en stektip, met de
  Commons-foto die eerder per abuis bij eeuwig moes stond (Frank Vincentz,
  CC BY-SA 3.0). Synoniemen: cavolo nero, zwarte kool, Toscaanse kool,
  Nero di Toscana. Vermeerderen via zaad.

## [0.81.15] - 2026-11-25

### Fixed

- Eeuwig moes: verkeerde Commons-foto (palmkool / Ostfriesische Palme) vervangen
  door echte eeuwig-moesfoto (FarceRéjeane, CC BY-SA 4.0). Latijnse naam overal
  `Brassica oleracea var. ramosa` i.p.v. `palmifolia`. OG-afbeelding opnieuw
  gegenereerd met maker + licentie.

## [0.81.14] - 2026-11-24

### Changed

- `/organisaties/steenbreek` uitgewerkt naar dezelfde opbouw als Struikroven /
  STEKchallenge: intro met logo + geveltuin-beeld, secties «Wat Steenbreek doet»
  en «Meedoen» (tegels eruit, geveltuin, straatactie/tegelruiltaxi, NK
  Tegelwippen 2026; seizoen is afgelopen), tip naar hun artikel over Gratis planten. Alleen tekst en
  beeld van steenbreek.nl; gids-korttekst bijgewerkt.

## [0.81.13] - 2026-11-24

### Added

- Stichting Steenbreek op `/organisaties/steenbreek` (gids `/initiatieven`):
  leuze «Minder steen, méér groen», ondersteuning bij vergroenen van tuinen en
  straten, start in 2015 als Operatie Steenbreek met «Tegel eruit, plant erin»,
  ruim 200 gemeenten, link naar hun artikel over Gratis planten. Logo uit hun
  eigen site-header (`steenbreek.nl`). Alleen feiten van hun pagina’s.

## [0.81.12] - 2026-11-23

### Fixed

- Zadenbibliotheken: overzichts-URL
  `zadenbibliotheeknederland.nl/locaties/` vervangen door de eigen website uit
  de store-locator (Agile Store Locator), gekoppeld op naam/plaats; alleen HTTP
  200 na redirects. Aalten → poortvangelre.nl, De Klepel (Den Bosch) →
  denboschnoord.nl. Gedeelde overzichten: Namen en Alkmaar per vestiging
  gekoppeld; Antwerpen (Cloudflare 403) en Noord-Limburg blijven overzicht.
- Linklabel: overzichts-URL (gedeeld door >1 plek of pad zoals `/locaties/`)
  heet nu «Bron», nooit «Website». Label server-side als `bron_label` in de
  API (kaart/zoeken/stad). Strengere `similar_text`-drempel voor «Website».

### Added

- `scripts/koppel-zadenbib-websites.py` + rapport
  `data/imports/zadenbib-website-koppeling.json` (herbruikbaar).

## [0.81.11] - 2026-11-23

### Added

- `/organisaties/plantenasiel-leiden`: rijkere pagina (zelfde structuur als
  Haarlem) met alleen feiten uit hun eigen bronnen: wat het asiel is, brengen
  of ophalen met vrijwillige donatie, openingstijden, adres Broedplaats
  Hazewind, links naar Facebook/Instagram, en link naar de deelplekkenkaart.
  Geen FAQ en geen «wat mag je wel/niet brengen» (niet in hun bronnen
  gevonden). SEO title/meta uit 0.81.10 ongewijzigd.

## [0.81.10] - 2026-11-23

### Changed

- SEO (Search Console): title en meta description van Plantenasiel Haarlem en
  Plantenasiel Leiden herschreven op «planten brengen of ophalen» (config
  `seo.organisaties`, geen DB-edit). og:title en og:description volgen mee.

### Added

- Stadspagina’s Leiden en Utrecht: interne link naar de organisatiepagina
  (Plantenasiel Leiden / Het Plantenhuis), via `seo.stad_related_organisatie`.

## [0.81.9] - 2026-11-17

### Fixed

- Deploy (staging én productie, zelfde `scripts/deploy-hook-upload.sh`): tijdelijke storingen bij
  de HTTPS-hook worden nu met backoff opnieuw geprobeerd (6 pogingen, 20-60 s ertussen, ruim
  4 minuten) in plaats van 4 pogingen in 90 s. Het gaat om de Imunify360-bot-protection (HTTP 403 zonder
  hook-foutcode), 429, gateway-5xx en time-outs of connection resets. De upload van chunks wordt
  ook herhaald (idempotent); de finish alleen bij een 403/429 vóór de hook. Echte fouten
  (hook-foutcode zoals `forbidden`, 4xx anders dan de challenge, mislukte migratie) falen direct.
  Zo krijgt niemand een alarmmail over een storing die vanzelf overgaat.

## [0.81.8] - 2026-11-17

### Fixed

- E-mails: de bevestigingsmail (en wachtwoord-reset en de andere knopmails) werd op iPhone breder
  dan het scherm door de lange, ondertekende fallback-URL, waardoor iOS Mail alles klein schaalde.
  De fallback is nu een korte link («Werkt de knop niet? Gebruik dan deze link in je browser.»);
  in de platte-tekstversie blijft de volledige URL staan.
- E-mails: de container is maximaal 600px breed en past zich aan het scherm aan (was vast 570px),
  en lange woorden of URL's breken af in plaats van de mail op te rekken.

## [0.81.7] - 2026-11-17

### Fixed

- Beheer deelplekken, bevestigingspagina: geen «verborgen» meer in de tekst bij aanmeldingen
  in beoordeling of afgewezen; per plek staat nu de statuschip.

## [0.81.6] - 2026-11-17

### Changed

- Beheer deelplekken: duidelijke statuschip per rij (In beoordeling, Afgewezen, Verborgen,
  Zichtbaar). Aanmeldingen in beoordeling en afgewezen aanmeldingen blijven verwijderbaar.

### Fixed

- Beheer: statusmelding stond dubbel (layout en beheer-nav toonden allebei dezelfde melding).

## [0.81.5] - 2026-11-17

### Added

- Beheer > Verenigingen: verborgen verenigingen van leden definitief verwijderen
  (enkel en bulk), met bevestigingspagina, alleen voor beheerders. Verenigingen uit de
  vaste lijst (`json_slug`) blijven verborgen, zodat ze niet terugkomen bij een nieuwe
  koppeling. Koppelingen met leden verdwijnen, ledenaccounts blijven.

### Changed

- Beheer deelplekken: kortere introtekst, geen gedachtestreepjes in nieuwe teksten.

## [0.81.4] - 2026-11-17

### Fixed

- Beheer deelplekken: «Bekijken», «Verwijderen» en de checkboxes zijn op mobiel minstens
  44 px hoog/breed met ruimte ertussen; desktop ongewijzigd.

## [0.81.3] - 2026-11-17

### Added

- Spaarzame interne links tussen contentpagina’s (aanbod, hoe-werkt-het, stektips,
  vermeerderen, deelplekken, contact, help-mee, tuinverenigingen, struikroven,
  gratis-planten, invasieve-soorten); kennisbank-token `@zadenbibliotheken` →
  `/deelplekken?type=zaadbibliotheek`. Feature-test controleert anker + doel-200.

## [0.81.2] - 2026-11-17

### Fixed

- Beheer: ruimte onder de statusmelding (melding plakte aan de paginatitel).
- Data: tijdelijke staging-testrijen `zz-testplek-verwijderen-*` weer uit `deelplekken.json`
  (waren alleen voor de verwijder-check; tombstones voorkomen terugkeer).

## [0.81.1] - 2026-11-17

### Fixed

- Beheer verwijderen: bevestigingsvinkje staat naast het label (niet gecentreerd erboven)
  en het formulier is net zo breed als het waarschuwingsblok.

## [0.81.0] - 2026-11-17

### Added

- Beheer: overzicht/detail van deelplekken (`/beheer/deelplekken`) met filter
  «Alleen verborgen», checkboxes + «Selectie verwijderen», en knop Verwijderen
  alleen bij `visible=false`.
- Server-side bevestigingspagina («Weet je het zeker?») voor enkelvoudig en
  bulk-verwijderen; toont naam + plaats (of aantal + namen).
- Tombstone-tabel `deelplek_tombstones`: verwijderde slugs komen niet terug via
  `DeelplekkenSeeder` bij deploy.
- Publieke legacy-URL `/deelplekken/{slug}`: tombstone → HTTP 410; bestaande
  zichtbare slug → 301 naar `/deelplekken`; onbekend → 404. (Geen canonieke
  detailpagina’s — lijst/kaart blijft leidend.)

### Changed

- Na verwijderen: rij weg, stad-cataloguscache geleegd; weg uit API/kaart/
  stadspagina’s. Geen FK-relaties op deelplekken; contact_email verdwijnt met
  de rij.

## [0.80.3] - 2026-11-17

### Added

- Productierelease met alleen de spaarzame interne links uit 0.81.3 (#376); de
  verwijderknop voor verborgen deelplekken (0.81.0–0.81.2, 0.81.4) zat er bewust niet in.

## [0.80.2] - 2026-11-16

### Changed

- Filterchip op `/deelplekken` heet nu «Evenementen» (was «Uitdeeldagen»); de URL
  `?type=uitdeeldagen` blijft werken. Cluster-aria-label noemt nu «waarvan N evenement(en)».

## [0.80.1] - 2026-11-16

### Added

- Marker clustering op `/deelplekken` en de deelplekkenlaag op `/aanbod`
  (Leaflet.markercluster 1.5.3 via unpkg, zelfde globale `L` als Leaflet-CDN;
  GP-clusterbubbels in Vite-CSS). Uitgezoomd: bolletjes met aantal; klik/inzoomen
  splitst (`zoomToBoundsOnClick` + spiderfy bij gelijke coördinaten). Clusters met
  uitdeeldagen krijgen evenement-accent + aria-label «N plekken, waarvan M uitdeeldag».
  Lijst «Op de kaart» gebruikt `zoomToShowLayer` zodat popups ook vanuit een cluster openen.
- Filterchip «Uitdeeldagen» op `/deelplekken` (`?type=uitdeeldagen`): alleen tijdelijke
  evenementen in lijst + kaart.

### Fixed

- Mobiele popup (390): `autoPanPaddingTopLeft` + offset zodat zoomknoppen (+/−) titel/badge
  niet meer overlappen.
- Popuptypografie: site-font (Titillium), vet titel, kleinere grijze meta, huisstijl-link.
- Popup op 390: Leaflet-marge op `<p>` (17px) overschreven, `maxWidth` 260 / `maxHeight` 280,
  en cluster-laag `removeOutsideVisibleBounds: false` zodat een popup op touch niet direct
  weer sluit wanneer autoPan de pin even buiten beeld schuift.

## [0.80.0] - 2026-11-16

### Added

- Deelplekken: 120 nieuwe vaste plekken (ZBN 2026 + research 16 nov; geen
  Middelburg-ZB / Roeach / privé-woonadressen volgens BAG), types voedselbos/tuinvereniging in gebruik;
  seeder behoudt `visible=false`.
- Tijdelijke evenementen op `/deelplekken` en `/api/deelplekken` (scopeOpKaart:
  zichtbaar, met lat/lon, tot einddatum, start ≤ vandaag+1 maand).
- Evenementvelden `start_tijd`/`eind_tijd` (+ adres/omschrijving), types
  `bomenhub` en `stekchallenge`; import `gp:import-meerbomen-uitdeeldagen`
  + workflow_dispatch (24 uitdeeldagen, Schaarsbergen 2×).
- Lijst `/deelplekken` (en zoek-plekken): «Laad meer» per 12 items; kaartpins
  blijven allemaal zichtbaar.

## [0.79.13] - 2026-11-16

### Changed

- Goedkeuringsmails vereniging/deelplek: gedachtestreep vervangen door twee zinnen
  («… goedgekeurd. Je vereniging/deelplek staat nu op …»).

## [0.79.12] - 2026-11-16

### Added

- Goedkeuringsmail bij eerste approve van een lid-vereniging (aan `created_by`)
  en bij goedkeuring van een deelplek-aanmelding (aan contact-e-mail), via
  SafeMail + `approval_mailed_at` (idempotent; geen backfill-mails).

## [0.79.11] - 2026-11-14

### Changed

- `/struikroven`: op 1024–1279 plantenbieb 5:6 (`object-position: 50% 80%`);
  «Meer over Struikroven» tapdoel 44px via padding/negatieve margin.

## [0.79.10] - 2026-11-14

### Changed

- `/struikroven`: spacing-polish — 16px boven «Meer over Struikroven» (geen
  optelling met alinea-margin), logo↔H2 20px op tablet/desktop en 16px op 390.

## [0.79.9] - 2026-11-14

### Changed

- `/struikroven`: intro UX 0.79.9 — logo op eigen rij (144×72 / 120×60), alinea
  in tweeën na «logeertuin», grid 7/5 vanaf 1024 met gap 48px, vierkante
  plantenbieb-crop (1:1, object-position 50% 60%), tipblok-afstand 40/48px.
  «Wat zoek je?» ongemoeid (gedeeld kennisbank-blok).

## [0.79.8] - 2026-11-14

### Changed

- `/struikroven`: desktop-intro v3 — tekst/foto 55/45 boven uitgelijnd, liggende
  plantenbieb-foto (4:3), klein logo naast de H2 als één kopblok.

## [0.79.7] - 2026-11-14

### Changed

- `/struikroven`: intro-polish — link direct onder de alinea, tekstkolom verticaal
  gecentreerd t.o.v. de foto, vaste spacing H1↔intro (~28px) en logo↔H2 (~16px).

## [0.79.6] - 2026-11-14

### Changed

- `/struikroven`: desktop-intro herwerkt — logo + «Wat is Struikroven?» links,
  plantenbieb-foto rechts (gelijke kolomhoogte, ~7/5), tipblok weer volle breedte
  eronder. Geen logo-kaartje meer. Mobiel gestapeld ongewijzigd in opbouw.

## [0.79.5] - 2026-11-14

### Added

- `/struikroven`: echte plantenbieb-foto (Schiebroek, Rotterdam) naast het tipblok
  «Struikroven en Gratis planten vullen elkaar aan», met CC BY-SA 4.0-credit
  (Donald Trung Quoc Don / Wikimedia Commons) en regel in `docs/afbeeldingen-licenties.md`.

## [0.79.4] - 2026-11-14

### Changed

- `/struikroven`: «Wie zijn de Struikrovers» en «Wat is Struikroven» samengevoegd tot
  één kop en alinea (zonder jaartallen/historie); link «Meer over Struikroven» naar
  https://struikroven.nl. Sectie «Voor Struikrovers» (poster/flyer/nieuwsbrieftekst)
  van de pagina gehaald; Struikrover-vinkje, beheer-telling en agenda-import ongewijzigd.
- Kleurenlogo Struikroven (merkbeeld ongewijzigd, witruimte bijgesneden + webp) op een
  wit kaartje met rand bovenaan `/struikroven` (max. ~220 px / ~180 px op smal).

## [0.79.3] - 2026-11-10

### Added

- Mint-API `POST /api/internal/post-logs`: optioneel veld `target_path` (intern
  pad zoals `/tuinverenigingen` of `/stektips/kiwibes`). Korte link `/s/{code}`
  en `tracking_url` landen daar met dezelfde UTM-parameters. Zonder veld: bestaand
  gedrag (`/ga/word-lid`). Ongeldige/open-redirect-waarden → **422**. Kolom
  `post_logs.target_path` (nullable); beheer/posts toont het doelpad.

### Fixed

- Conversietest «unieke bezoekers … deels opgeschoonde week»: vaste mid-week
  `setTestNow`, zodat de «oude» dag niet meer samenvalt met vandaag (CI-flake
  op dinsdag).

## [0.79.2] - 2026-11-09

### Added

- Activatie-tipmail (~2 dagen na e-mailbevestiging) voor bevestigde leden zonder
  aanbod: max. 1× via Laravel/SafeMail/Hoasted SMTP (nooit Resend). Config-vlag
  default uit; alleen `email_verified_at >= ACTIVATION_REMINDER_ENABLED_AT`
  (geen terugwerkende kracht). Staging deelt `REMINDER_TEST_RECIPIENTS`
  (fail-closed). Cron-job `activation_reminders` + artisan
  `gp:activatie-herinnering --dry-run` (alleen aantallen) / `--send`.
- Afmelden: profielvinkje + ondertekende link/`List-Unsubscribe` in de mail.
- Beheer: telling Activatieherinnering (mail_log) op gebruikerslijst/detail.
  Privacytekst bijgewerkt.
- Deploy schrijft optioneel `ACTIVATION_REMINDER_*` + `REMINDER_TEST_RECIPIENTS`
  uit GitHub vars/secrets naar de server-`.env` (ontbreekt → behoud/default uit).
- Workflow `activatie-herinnering-dry-run` (`workflow_dispatch`, staging|production):
  alleen `--dry-run` via `POST /deploy/activatie-herinnering`, nooit versturen.
- Ongeldige/verlopen tipmail-afmeldlink: nette GP-pagina (403) i.p.v. kale fout.
- Activatie-tipmail: multipart HTML (GP mail-layout + knop «Zet je eerste
  stekje online», linktekst «Zet ze uit») + plaintext met URL’s. Begroeting
  zonder voornaam: «Hoi!» i.p.v. «Hoi,».
- Mail-theme (centraal): geen `word-break: break-all` meer op gewone tekst
  (alleen `.break-all` / lange URL’s → `overflow-wrap: anywhere`). Knop
  `primary` in forest-groen `#1f4d2b`, wit label, min. 44px. Raakt alle
  MailMessage-/markdown-mails: o.a. bevestiging, bevestigingsherinnering,
  activatie-tipmail, wachtwoordreset, e-mailwijziging, account-bestaat-al,
  deelplek-/vereniging-/partner-mails.

## [0.79.1] - 2026-11-09

### Fixed

- Trechter: `form_start` telt max. 1× per bezoek/flow (server-dedup op
  flow-id + sessionStorage op de registratiepagina). Herladen na een
  validatiefout telt niet opnieuw — trechter bovenin minder opgeblazen.
- Trechter: `countInRange` gebruikt één telbron per Amsterdam-kalenderdag
  (raw als die dag nog raw heeft, anders `conversion_daily`). Geen mengen
  van dagcijfers met UTC-ruwe events over een deels geaggregeerde periode.

### Changed

- Beheer trechter-UI: label «Meting vanaf 5 november 2026» + uitleg dat
  formulierstart max. 1× per flow telt. Tijdzone overal Europe/Amsterdam.

## [0.79.0] - 2026-11-09

### Fixed

- Registreren: na een fout blijft het wachtwoord leeg (geen wachtwoord in HTML).
  Bij het veld staat nu «Vul je wachtwoord opnieuw in». Scroll + focus naar het
  eerste foutveld (handig op 390 px). Honeypot / te-snel / throttle ongewijzigd.

### Added

- Beheer `/beheer/statistieken`: botval-teller per dag, formulier en reden
  (honeypot / te snel). Geen e-mail, geen IP, geen persoonsgegevens. Telt mee
  via `form.bot_rejected` → tabel `form_bot_daily`.

## [0.78.36] - 2026-11-09


### Added

- Beheer `/beheer/statistieken` trechter: maandweergave naast week. Wissel via
  Maand/Week (standaard maand). Maandtotalen tellen op dag-/eventniveau
  (Europe/Amsterdam), niet per hele week over de maandgrens. Zelfde drempel
  van 30 formulierstarts, nu over de maand. Lopende periode: badge «lopend» +
  «tot en met 9 november» (NL). Lege periodes vóór de eerste met data worden
  verborgen (gaten tussen dataperiodes blijven). Feature-tests voor
  maandgrens, drempel, lopende maand en trim.

## [0.78.35] - 2026-11-09

### Fixed

- Registreren: intermitterend leeg formulier na te snelle submit op staging
  (file-sessie + parallelle lsphp-requests wissen flash). Reproduceerbaar
  ~30% bij snelle Playwright-fills; `form.bot_rejected`/too_fast wél, flash niet.
- Vangnet: redirect met alleen `?fout=snel` / `?fout=teveel` (geen e-mail in
  query). View toont NL-melding ook zonder sessie-flash; e-mail via `old()` als
  flash er is. Throttle-vangnet: «Probeer het straks opnieuw.»
- Session lock (`Route::block`) op GET/POST `/account/registreren` tegen
  parallelle sessie-writes (`CACHE_STORE=file` op staging/prod via deploy).

## [0.78.34] - 2026-11-09

### Fixed

- `/meet/event` (sendBeacon) draait in sessieloze middlewaregroep `beacon`
  (EncryptCookies + bindings, géén StartSession). Voorkomt race waarbij een
  late beacon-sessie-save geflashte validatiefouten/old input op
  `/account/registreren` overschreef (leeg formulier zonder melding).
- `StartSessionWhenNeeded` weigert `meet/*` sowieso (vangnet).
- Alleen het registratieformulier vuurt nu `sendBeacon`; andere formulieren
  hadden deze race niet. Feature-test: late sessie-write wist flash; na fix
  blijft melding + `form_start`-telling intact.

## [0.78.33] - 2026-11-09

### Fixed

- Registreren: elke afwijzing (te snel, validatie, throttle, postcode/geo) redirect
  expliciet naar `/account/registreren` met zichtbare foutmelding. `back()` /
  `previous()` kon zonder Referer naar `/` gaan; flash verdween dan en het
  formulier leek leeg bij een volgende poging (o.a. tweede snelle submit).
- Throttle-kopie: «Even te veel pogingen. Probeer het over een minuut opnieuw.»
  (dynamisch via `ThrottleMessage`). E-mail/land/postcode blijven behouden;
  wachtwoord/honeypot/`form_started` nooit in old input.
- Feature-test: twee te snelle submits + throttle zonder Referer.

## [0.78.32] - 2026-11-09

### Fixed

- Honeypot autofill-proof: veld `gp_hp_stem` (geen website/url/name/email),
  `autocomplete=off` + `data-1p-ignore` / `data-lpignore` / `data-bwignore` /
  `data-form-type=other`. Legacy `website` blijft server-side honeypot voor
  gecachte HTML. Alle formulieren met `partials.honeypot` (+ help-mee).
- Registreren te snel (honeypot leeg): geen nep-succes, formulier terug met
  «Dat ging erg snel. Klik nog een keer op Account maken.», zonder wachtwoord
  in old input; `form_started` opnieuw via partial. Honeypot gevuld blijft
  nep-succes naar bevestiging-nodig.
- Logregel `form.bot_rejected` (reden `honeypot`|`too_fast`, zonder e-mail/PII)
  bij registratie-afwijzing.

## [0.78.31] - 2026-11-09

### Added

- Beheer `/beheer/gebruikers` en detail: bij onbevestigde leden zichtbaar hoe
  vaak ze zijn herinnerd. Eerste geslaagde VerifyEmailDutch = aanmelding;
  latere VerifyEmailDutch (Herstuur/bulk) + VerifyEmailReminderDutch =
  herinneringen. Tekst «1× bij aanmelding + N herinneringen» / «alleen bij
  aanmelding», laatste tijd Europe/Amsterdam, mislukte apart. Detailrij
  «Herinnerd». Eén groupBy-query, geen N+1.

## [0.78.30] - 2026-11-09

### Fixed

- Autocomplete / autofill op `/account/registreren` (en gedeelde auth-formulieren):
  stabiele `id` + `label for`, `autocomplete` (`email` / `new-password` /
  `country` / `postal-code`; inloggen `username` + `current-password`),
  `inputmode`/`autocapitalize`/`spellcheck` voor e-mail en postcode, en
  `passwordrules="minlength: 10;"` passend bij de serverregel. Geen
  `autocomplete="off"` op kernvelden. Regressietest
  `RegisterAutocompleteTest`.
- `.form [hidden] { display: none !important }` zodat optionele velden
  (o.a. «Anders, namelijk» op registreren) echt verborgen blijven; `.form label
  { display: grid }` overschreef eerder het HTML-`hidden`-attribuut.

## [0.78.29] - 2026-11-09

### Changed

- Geen exacte deelplekken-aantallen meer op de site (home, `/deelplekken`,
  `/in-de-media`, `/aanbod`-status, automatische stad-intro’s/meta, BE-stadintros).
  Vervangen door tekst zonder getal («steeds meer», «elke week komen er nieuwe
  deelplekken bij»). Aantallen van aanbod/planten blijven.
- `/in-de-media`-kaarten: vaste vorm «wie is het medium» + «plaatste artikel
  over Gratis planten met kop …» (`over_medium` i.p.v. artikelsamenvatting).
  Positief nieuws-tekst herschreven op basis van hun over-pagina; vastgelegd in
  `CONTEXT.md` en `docs/in-de-media.md`.

## [0.78.28] - 2026-11-09

### Changed

- `/tuinverenigingen`: kop en intro leggen nu uit waaróm een vereniging meedoet
  (minder op de composthoop, ook voor wie er niet is, nieuwe leden op weg, geen
  werk voor het bestuur) in plaats van de accountstappen. Account- en
  e-mailuitleg staat alleen nog in «Zo doen jullie mee»; nieuwe sectie
  «Waarom meedoen?» na de foto; stap 3 noemt de poster met QR-code. Title en
  meta description zonder «plantmateriaal»/accountjargon.

## [0.78.27] - 2026-11-09

### Changed

- «In de media» ook in het hoofdmenu / uitklapmenu (na «Help mee»), naast de
  bestaande footerkolom «Over Gratis planten» (direct onder «Over»).

## [0.78.26] - 2026-11-09

### Changed

- `/in-de-media` redactieblok: bereik in woorden zonder exact cijfer
  («veel plantenliefhebbers in heel Nederland en België»).

## [0.78.25] - 2026-11-09

### Changed

- `/in-de-media` opnieuw gevuld: warme intro, mediakaarten links uitgelijnd
  met de titel, blok «Voor redacties» (contact + kernfeiten uit bestaande
  site-teksten; deelplekken-aantal dynamisch), optionele logo/OG-download,
  en afsluitende «Doe mee»-CTA. Footer, sitemap en SEO blijven.

## [0.78.24] - 2026-11-09

### Fixed

- Vaste stadspagina’s uit `data/steden.json` (47 steden) blijven altijd
  geïndexeerd en staan altijd in sitemap, overzicht en nabije-steden-links —
  ook zonder aanbod of deelplek. Automatische steden houden drempelgedrag
  (`GP_STAD_AANBOD_MIN`, default 1; onder de drempel 301 naar `/gratis-planten`).

## [0.78.23] - 2026-11-09

### Changed

- `/in-de-media`: klikbare mediakaarten (medium, titel, datum, optionele
  preview + bronvermelding). Alleen paginatitel + kaartjes; intro en
  «Ben je journalist?» weg. Optioneel `image`/`image_webp` in
  `data/in-de-media.json`; Positief nieuws met lokale og-preview.

## [0.78.22] - 2026-11-09

### Added

- Korte deellinks voor social posts: elke `post_logs`-rij krijgt een unieke
  `short_code` (5 tekens, zonder 0/O/1/I/L). `GET /s/{code}` → 302 naar
  `/ga/word-lid?utm_…` met dezelfde UTM als de lange mint-URL. Mint-API
  response bevat `short_url` + `short_code` (achterwaarts compatibel).
  `/beheer/posts` toont de korte link kopieerbaar. Zie `docs/post-log-mint.md`
  en `docs/README.md`.

### Changed

- SEO: `/s/` heeft `X-Robots-Tag: noindex` (geen robots.txt-Disallow, zodat
  Facebook’s crawler OG-tags van de doelpagina kan lezen); niet in sitemap.
- Meting: `/s/` telt niet als pageview of `cta_click` — meting blijft op
  `/ga/word-lid` (geen dubbeltelling).


## [0.78.21] - 2026-11-09

### Added

- Pagina `/in-de-media` («Gratis planten in de media») met vermeldingen uit
  `data/in-de-media.json` (nieuwste eerst). Footerlink, sitemap, SEO/OG +
  CollectionPage/ItemList-schema. Docs: `docs/in-de-media.md`.
- Eerste vermelding: Positief nieuws, 9 november 2026.

## [0.78.20] - 2026-11-09

### Added

- Automatische stadspagina’s `/gratis-planten/{slug}` zodra een plaats minstens
  1 actieve publieke aanbieding of zichtbare deelplek heeft (`GP_STAD_AANBOD_MIN`,
  default 1). Catalogus met 1-uurs-cache; vaste steden uit `steden.json` blijven
  onder dezelfde URL bereikbaar (onder de drempel: noindex, uit sitemap/interne
  links). Automatische steden onder de drempel: 301 naar `/gratis-planten`.
- Artisan `gp:steden-aanbod` (read-only) + `POST /deploy/steden-aanbod` +
  workflow `steden-aanbod.yml` (plaatsnamen + aantallen, geen PII).

### Changed

- Sitemap en overzicht `/gratis-planten` tonen geïndexeerde (nieuwe) steden naast
  de vaste lijst; intros/titles van vaste steden ongewijzigd. Automatische steden
  krijgen een sjabloonintro met enkelvoud/meervoud en unieke meta-description.

## [0.78.19] - 2026-11-09

### Changed

- Stats-trechter: percentages in Nederlandse notatie met komma en één decimaal (`52,8%`).
- Stap Registratiepagina toont de verhouding als «x per klik» (geen percentage; bij 0 klikken «–»); aria/title-labels volgen mee. Formulier gestart blijft percentage t.o.v. registratiepagina.

## [0.78.18] - 2026-11-09

### Changed

- Stats-trechter «per week»: weken als `<details>` — alleen de laatste volledige week standaard open; dichte summary toont weeklabel + kerngetallen (bezoekers → klik → eerste aanbod).
- Trechterstappen als compacte icooncellen (4 per rij op smal, 8 op breed) met inline SVG, `title`/`aria-label` per cel, en één legenda boven het blok. «Te weinig data» en conversiepercentages blijven.

## [0.78.17] - 2026-11-09

### Fixed

- Stats-trechter op mobiel: staplabels zichtbaar bij elk getal (gestapelde weekrijen); «te weinig data» legt de echte drempel uit (minder dan N formulierstarts deze week).

## [0.78.14] - 2026-11-08

### Added

- Stadspagina /gratis-planten/den-helder (+ social image). Den Helder is de enige plaats met live aanbod die nog geen stadspagina had.

## [0.78.12] - 2026-11-07

### Fixed

- Registratie wist session-flag `association_resend_hint` (hint van eerdere onbevestigde association-login mag geen nieuwe first-mail ondermijnen).

## [0.78.11] - 2026-11-07

### Fixed

- Resend-hint op bevestigingspagina alleen na login van bestaand onbevestigd account met association-intended (session-flag); niet na nieuw registreren (eerste signed mail blijft geldig).
- `SafeIntended::sanitize`: absolute URL alleen t.o.v. huidige request-root (geen tweede `app.url`-herkomst).

## [0.78.10] - 2026-11-07

### Fixed

- `SafeIntended::peek`/`remember`/`normalizeSession` tolereren requests zonder session store (VerifyEmailDutch in mail/CLI/tests); geen RuntimeException meer.

## [0.78.9] - 2026-11-07

### Fixed

- Welkom «Verder»: geen algemene `intended()` meer — alleen exact `/account/verenigingen`, anders weer `/account` (aanbieden-onboarding ongewijzigd).
- `/tuinverenigingen` uit gedeelde audience-`series()` gehaald zodat serienav op `/volkstuinen` e.d. niet wijzigt; eigen route + sitemap blijven.

### Changed

- Bevestigingspagina: bij association-intended korte uitleg om via bestaande «Stuur opnieuw» een nieuwe signed link te vragen (oude inbox-link brengt je niet automatisch bij Mijn verenigingen). Geen nieuwe state, geen autosend.

## [0.78.8] - 2026-11-07

### Changed

- `/tuinverenigingen` eerste viewport: compacte belofte + accountuitleg + e-mailbevestiging-note + primaire CTA vóór hero; langere intro en stappen erna. Geen «automatisch»-belofte in zichtbare copy (return blijft testgedekt).
- E-mailbevestiging: gebonden return naar `/account/verenigingen` via signed query-flag `vereniging=1` (werkt in verse browser/mail-app); welkom-bypass alleen voor die exacte bestemming — overige onboarding (o.a. `/aanbieden`) ongewijzigd.

## [0.78.7] - 2026-11-07

### Added

- Bestuur-landingspagina `/tuinverenigingen` (expliciete route vóór initiatief-catch-all; reserved slug): copy voor toevoegen via persoonlijk account → Mijn verenigingen; primaire CTA «Voeg jullie vereniging toe»; `/volkstuinen` blijft ledenuitleg.
- Hero-foto Volkstuinen bij de Dreef (Enkhuizen, Gouwenaar / Wikimedia Commons, CC BY-SA 4.0): self-hosted WebP 640/960/1280/1920 + JPG-fallback, zichtbare attributie met bron- en licentielinks onder de foto.
- Veilige return-URL (`next` / `url.intended`) door registreren, e-mailbevestiging en inloggen (`App\Support\SafeIntended`): alleen same-site relatieve paden; open redirects geweigerd. Gast-CTA naar `/account/verenigingen` landt na geverifieerde auth automatisch daar (welkom-anti-loop blijft voor het standaardpad).

### Changed

- Welkom «Verder naar mijn account» eert een veilige intended return i.p.v. altijd `/account`.

## [0.78.2] - 2026-11-06

### Added

- Interne mint-API `POST /api/internal/post-logs` (header `X-Post-Log-Token` / env `POST_LOG_MINT_TOKEN`) zodat plantjes en Grok Bot per FB/IG-post een `post_logs`-rij + tracking-URL minten zonder handmatig `/beheer/posts`. Zie `docs/post-log-mint.md`.
- Veld `titel` op `post_logs` (verplicht bij mint en beheer-form); beheer-index toont titel, tracking-/social-links en conversiekolommen per post.

### Changed

- `PostLog::trackingUrl()` wijst naar `/ga/word-lid?utm_…` (was `/?utm_…`), zodat CTA’s via bestaande `cta_click`-meting lopen.
- Beheer postlogboek: copy read-first (mint via API; handmatig toevoegen blijft fallback).

## [0.78.1] - 2026-11-06

### Fixed

- Permanente redirect `/registreren` → `/account/registreren` (301), zodat oude/FB-links niet meer 404 geven.

## [0.78.0] - 2026-11-05

### Added

- Zoekmeting op het aanbod (`aanbod_search`): **alleen** via `/api/zoeken` (met `q` en/of `plant`; niet `?recent=1`). Opslag zonder PII: modus (`locatie`/`plant`/`beide`), typefilter, resultaatbucket (`0`/`1-5`/`6-20`/`21+`), geocode-vlag, bron (`zelf`/`auto`), en alleen canonieke NL-plantennaam bij `Plantensoorten::resolveExact` — nooit ruwe plaats/postcode of vrije planttekst. Niet in `FUNNEL_TYPES`; zelfde bot-skip en 30-dagen-retentie als de meetset. Frontend: `bron=auto` alleen bij SEO/`plant_filter`-paginalaad; `?q=` (homepage) en formulierzoeken = `bron=zelf`.
- Beheerpanel op `/beheer/statistieken`: zoekacties deze week (hoofdtelling = zelf; auto apart), % lege resultaten, modus-split, top 10 catalogusplanten met leeg-aandeel.

### Changed

- Privacytekst: aanbodzoeken genoemd bij conversiemeting (geen plaats-/vrijetekst-opslag).

## [0.77.0] - 2026-11-05

### Added

- Eenmalig welkomstscherm na de eerste e-mailbevestiging (`GET /account/welkom`): knop naar `/aanbieden`, link naar het openbare aanbod, escape «Verder naar mijn account» (`/account/welkom/verder`). Datumveld `users.welcome_shown_at` (bestaande geverifieerde leden krijgen backfill, zodat zij het scherm nooit zien). Markeren gebeurt altijd bij show/cta/verder (ook WhatsApp/bot-UA); alleen de conversiemeting blijft bot-gated.
- Conversie-events `welcome_view` en `welcome_cta_click` (server-side bij auth). Bewust **niet** in de publieke trechter-`FUNNEL_TYPES` (dashboard blijft `email_verified` → `first_offer`); wel meetbaar naast de trechter. `first_offer` ongewijzigd.
- AVG-export bevat `welcome_shown_at`; bij accountverwijdering verdwijnt het veld mee met de userrij.

### Changed

- Na eerste geldige bevestiging + auto-login: redirect naar `/account/welkom` in plaats van direct `/account`. Herhaalde bevestiging of opnieuw inloggen toont het scherm niet opnieuw. Daarna blijft `VolgendeStap` leidend op `/account`.
- Recovery: `GET /account` en geslaagde login sturen hooguit 1× per sessie door naar welkom (`welcome_recovery_done`), zodat een mislukte mark geen permanente loop geeft.
- Privacytekst: welkomstscherm-events genoemd bij conversiemeting.

## [0.76.0] - 2026-11-05

### Added

- Duidelijke knop «Word lid» bovenaan én na de uitleg op `/`, `/aanbod` en `/hoe-werkt-het` (ingelogd: «Bied iets aan»), via `/ga/word-lid` met `utm_content` per plek.
- Korter aanmeldformulier: e-mail, wachtwoord (toon/verberg, geen herhaling), postcode (NL/BE) plus de twee verplichte vinkjes. Optioneel «Hoe heb je ons gevonden?» (uit 0.75.0). Voornaam/bijnaam volgt op het profiel; tijdelijke weergavenaam «Lid».
- Bevestigingslink is eenmalig en tijdgebonden: na gebruik geen auto-login meer; verse browser/sessie logt wel direct in. Vriendelijkere 419-pagina voor verlopen formulieren (o.a. Facebook/Instagram in-app).
- Optionele herinneringsmail na 24 uur voor onbevestigde accounts (config-vlag default uit; alleen accounts ná `VERIFICATION_REMINDER_ENABLED_AT`; allowlist `REMINDER_TEST_RECIPIENTS` voor staging). Via bestaande cron, SafeMail en mail_log — nooit Resend.
- Initiatiefvinkjes (Struikrover, STEKchallenge) verplaatst naar het profiel.

### Changed

- Privacytekst: postcode bij aanmelden, tijdelijke naam «Lid» en de 24-uursherinnering (achter vlag) genoemd.

## [0.75.0] - 2026-11-05

### Added

- Privacyvriendelijke conversiemeting (release A): events `cta_click`, `register_view`, `form_start`, `validation_error`, `form_submit`, `account_created`, `email_verified`, `first_offer` in `conversion_events`, dagtotalen in `conversion_daily`.
- CTA-route `/ga/word-lid` en beacon `/meet/event` (CSRF-vrij, rate-limit); functionele flow-cookie (7 dagen); dagelijkse visitor-hash zonder IP-opslag.
- Bron bij account: first-touch UTM/referrer + optioneel «Hoe heb je ons gevonden?» op registreren.
- Beheer postlogboek (`/beheer/posts`) met UTM-linkgenerator en conversie per post/groep.
- Dashboardtrechter per week op `/beheer/statistieken` (ook voor stats-lezer), validatiefouten, apparaat/bron; onder 30 formulierstarts «te weinig data» i.p.v. percentages.
- Cron-job `conversion_aggregate` (ook `gp:conversion-aggregate`): aggregeert en wist ruwe events na 30 dagen.

### Changed

- Label «bezoekers» bij pageview-tellingen heet nu «pageviews».
- `/privacy` beschrijft conversiemeting, flow-cookie, retentie en dat er geen cookiebanner nodig is.
- Header-/footer-/home-CTA’s lopen via `/ga/word-lid` (tekst blijft «Doe mee» / «Maak gratis een account» tot 0.76.0).

## [0.74.0] - 2026-11-05


### Changed

- /initiatieven heeft nu een gids «Organisaties en initiatieven» uit `data/organisaties.json`, met filter op soort (initiatief, plantenasiel, zadenbibliotheek, voedselbos, tuinvereniging) en de verenigingen van leden. De handgeschreven kaarten (Voedselbosbouw, MeerBomen Nu, «Andere links») zijn weg.
- /organisaties stuurt met 301 door naar /initiatieven#organisaties; de losse lijstpagina is weg en staat niet meer in de sitemap.

## [0.73.0] - 2026-11-05

### Added

- Eigen pagina /agenda met stekjesmarkten, plantenruilbeurzen en ruildagen (filters op type en provincie).
- Tabs Deelplekken · Agenda · Initiatieven bovenaan die drie pagina's.

### Changed

- Menu: «Deelplekken» heet nu «Plekken & initiatieven» en is actief op deelplekken, agenda, initiatieven en organisatie-/initiatiefpagina's. Footer heeft een link naar Agenda.
- /initiatieven gaat over meedoen en vaste initiatieven, met de eerstvolgende 3 evenementen en een link naar /agenda. Oude filterlinks /initiatieven?type=… en ?provincie=… sturen met 301 door naar /agenda.
- Agendafilter past op smalle schermen.

## [0.72.0] - 2026-11-05

### Changed

- Initiatiefpagina's (/struikroven, /stekchallenge, Plantenasiel Haarlem) komen nu uit `data/organisaties.json` (veld `initiatief`), niet meer uit de database. Bewerken gaat via de JSON.
- /struikroven toont nu ook de uitlegblokken (wat is Struikroven, wat zoek je, geredde plant thuis).
- Link «Over de stichting» / «Over Carpe Vitam» weg: die stuurde in een rondje terug naar dezelfde pagina.

### Removed

- Beheerscherm /beheer/organisaties, het model OrganisatieInitiatief en de tabel `organisatie_initiatieven` (migratie verwijdert hem).

## [0.71.2] - 2026-11-05

### Changed

- Productiehotfix 0.69.2 samengevoegd; Plantenasiel Haarlem heeft nu ook op staging een echte tussenkop voor het aanbieden van planten.

## [0.71.1] - 2026-11-05

### Changed

- Rijkere organisatiepagina voor Plantenasiel Haarlem op `/organisaties/plantenasiel-haarlem`: eigen verhaal, openingstijden, adres, bereikbaarheid, adoptie met vrijwillige bijdrage of verzorgingsmaterialen, links naar site en socials, en verwijzing naar Gratis planten voor planten weggeven.
- Beheerbare intro-, praktijk- en ruiltekst voor deze organisatie; idempotente dataseed zonder initiatief-slug, zodat de bestaande URL behouden blijft. Geen foto vanwege ontbrekende gebruikstoestemming.

## [Unreleased]

### Added

- (volgende PRs).

## [0.71.0] - 2026-11-05

### Added

- Eigen pagina **/stekchallenge** (zelfde lijn als /struikroven): november is stekmaand, aftrap stekworkshop 8 nov in Elim, meedoen gratis in heel Nederland. Drie acties bovenaan (workshop volgen, workshop geven, contact). Beelden van Carpe Vitam (toestemming Dewy, 5 nov): groepsfoto als hero en op home-/initiatieven-kaartjes, Dewy met stekje bij het verhaal, campagnebanner klein in het materiaalblok. Credit «Foto: Carpe Vitam».
- Agenda: workshop 8 november Elim als evenement gekoppeld aan Carpe Vitam, zichtbaar onder «Komende STEKchallenge-acties».
- Aanmeldvinkje «Ik doe mee aan de STEKchallenge» (users.stekchallenge), met telling in beheer.
- A4-poster en A5-flyer `/poster?voor=stekchallenge` met QR naar gratisplanten.nl/stekchallenge.
- Organisatie Carpe Vitam in organisaties.json; sitemap en /organisaties/carpe-vitam leiden naar /stekchallenge.
- Homepagekaartje en /initiatieven#stekchallenge linken naar /stekchallenge (groepsfoto i.p.v. plantpot-tekening).

## [0.70.2] - 2026-11-05

### Changed

- Homepagekaartjes «Hier kun je ook aan meedoen»: hele kaart is één link naar /initiatieven#stekchallenge of #struikroven, toegankelijke naam = titel, duidelijke hover- en focus-visible-stijl.

### Fixed

- «Doe mee»-badge op /initiatieven vult niet meer de hele breedte van het kaartje; scroll-margin-top op de ankers.
- /struikroven: lijst «Komende Struikroven-acties» springt nu in zoals «Voor Struikrovers», zonder grote witruimte tussen de acties.

## [0.70.1] - 2026-11-05

### Changed

- «Hier kun je ook aan meedoen» (homepage) en «Doe mee» op /initiatieven: echte beelden op de kaartjes, met toestemming (5 nov 2026). Struikroven: foto Utrecht 2024 (Marjolein Vinkenoog); STEKchallenge: tekening plantje in pot (Carpe Vitam). Vaste verhouding 4:3, object-fit cover, webp 400/800 met srcset, width/height, loading=lazy, Nederlandse alt-teksten en naamsvermelding. Geen logo's.

## [0.70.0] - 2026-11-05

### Added

- Homepage: blok **«Hier kun je ook aan meedoen»** onder «Doe mee», met kaartjes STEKchallenge (Carpe Vitam) en Struikroven naar /initiatieven.
- /initiatieven: **«Doe mee»**-blok bovenaan met STEKchallenge (workshop volgen 8 nov in Elim, zelf een workshop geven, contact) en Struikroven (struikroven.nu en de eigen pagina). De workshop-link verdwijnt na 8 november vanzelf. Struikroven staat niet meer dubbel in de gewone lijst.
- `data/uitgelichte-initiatieven.json` + `App\Services\UitgelichteInitiatieven`. Nog geen logo's of foto's (wacht op toestemming).

## [0.69.2] - 2026-11-05

### Changed

- Plantenasiel Haarlem heeft een eigen, rijkere pagina met praktische informatie, adoptie- en ruilregels, aanbieden van planten en een verwijzing naar Gratis planten.

## [0.69.1] - 2026-11-04

### Fixed

- Catalogus-identiteit: zes bestaande `plantensoorten`-ids die in 0.69.0 een andere
  Latijnse soort kregen, teruggezet naar de master-soort (o.a. Patagonisch ijzerhard /
  *Verbena bonariensis*, Grote margriet / *Leucanthemum × superbum*, genus-entries
  Klokjesbloem / Longkruid / Sleutelbloem, Artisjok / *Cynara cardunculus*).
  Soortspecifieke tips en foto’s verhuisd naar nieuwe entries (Echt ijzerhard, Gewone
  margriet, Ruig klokje, Gevlekt longkruid, Gulden sleutelbloem) met 301’s vanaf de
  oude tip-slugs. Kattestaart houdt tip/foto; naam hersteld.

## [0.69.0] - 2026-11-04

### Added

- Veertig nieuwe stektip-pagina’s voor voedselbos- en inheemse planten (o.a. sleedoorn,
  daslook, meidoorn, aardpeer, knoopkruid, gewone margriet, vingerhoedskruid met giftig-
  waarschuwing). Tags `voedselbos` en `inheems` in plantzoeker/catalogus; filter op
  `/stektips` en secties op `/vermeerderen`. Elke nieuwe soortfoto met Wikimedia-
  licentie, sha256-allowlist en `?h=`-cachebuster (voortbordurend op 0.66.5).

## [0.68.2] - 2026-11-04

### Changed

- Ledenupdate-mail: bij een naam die op een e-mailadres lijkt een voornaam afleiden uit het
  deel vóór @ (eerste deel, zonder cijfers, hoofdletter); lijkt dat geen naam (generiek woord,
  initialen, te kort) dan «Hoi,». User-record blijft ongewijzigd; log toont alleen het
  aanheftype (naam/afgeleid/zonder naam), nooit naam of adres.
- Dry-run toont alle regels per lid (id, lidnummer, tier, postcode-zin, aanhef) plus
  samenvatting en faalt pas aan het eind bij een blokkerende fout.

## [0.68.1] - 2026-11-04

### Added

- Eenmalige ledenupdate-mail via site-SMTP (`MAIL_*`, from info@gratisplanten.nl /
  «Gratis planten»; nooit Resend): artisan `gp:ledenupdate-mail`
  (`--dry-run` standaard, `--ids`, `--send --id=N`), tabel `ledenupdate_mails`
  (idempotent per user), `POST /deploy/ledenupdate-mail` (mode dry-run|ids|send)
  + workflow `ledenupdate-mail.yml` (target staging|production, mode dry-run|send;
  send: dry-run → ids-guard → één-voor-één met pauze 180–240s). Ontvangers:
  active+verified `User::members()` minus admins/stats-lezer. Output zonder
  e-mail- of straatadressen; postcode-alinea alleen zonder geldige postcode.

## [0.68.0] - 2026-11-04

### Added

- Na login: dismissible postcode-herinneringsbanner voor leden zonder geldige
  postcode («Vul je postcode in, dan zie je wat er bij jou in de buurt is» →
  `/account/profiel`). Wegklikken geldt alleen voor de sessie; bij volgende
  login opnieuw tot er een geldige postcode is.
- `User::hasValidPostcode()` / `postcodeValidityReason()` (0.65.0-regel +
  plaatslabel/geocode) als centrale check voor later buurtzoeken.
- Artisan `gp:postcode-herinnering-lijst` (lees-only, stuurt geen mail) +
  `POST /deploy/postcode-herinnering-lijst` + workflow
  `postcode-herinnering-lijst.yml` (`target` staging|production, geen apply). Met `--alle` (standaard via
  endpoint/workflow) ook overzicht van alle leden: postcode ja/nee, lidnummer,
  oprichters-tier (10/50/100/geen), aantallen en id's met lidnummer > 100.

## [0.67.0] - 2026-11-04

### Changed

- Aantal bij aanbod is verplicht: geheel getal, standaard 1, minimaal 1, maximaal 99 (niet meer optioneel/leeg).
- Bestaande NULL-waarden worden via migratie op 1 gezet; kolom daarna `NOT NULL DEFAULT 1` (MySQL/MariaDB-safe).
- Aantal alleen tonen als het hoger is dan 1 (`3 stuks`): zoeklijst/kaartpopup (zoals eerder), aanbodkaart op home, en detail/plantlijst. Bij 1 niets.
- Mijn aanbod −/+: bij 0 blijft het aanbod offline; er wordt geen 0 (en geen NULL) meer opgeslagen — aantal blijft 1.

## [0.66.5] - 2026-11-04

### Fixed

- Soortfoto’s: regressiebescherming tegen verkeerde Wikimedia-treffers (zoals de
  Cassis-schelp bij Zwarte bes in 0.25.0). Elke goedgekeurde soortfoto heeft nu een
  `sha256`-allowlist; CI faalt bij ontbrekend/dubbel bestand, mismatch key/slug/pad,
  of stille bytevervanging. Soort-URL’s krijgen `?h=`-cachebuster; de service worker
  haalt `/assets/images/soorten/` en `/assets/og/` network-first. Het fetch-script
  weigert schelp-/shell-treffers.

### Notes

- Op prod toont `/stektips/zwarte-bes` al Ribes nigrum (Jerzy Opioła); de schelp was
  niet meer reproduceerbaar op site/OG/staging. Deze release voorkomt terugkeer.

## [0.66.4] - 2026-11-04

### Added

- Eenmalige Struikroven-agenda-import: vastgelegde JSON
  `data/imports/struikroven-agenda-2026-11-04.json` (komende acties vanaf 4 nov 2026),
  artisan `gp:import-struikroven-agenda` (dry-run zonder `--apply`; idempotent op bron-URL + datum;
  Struikroven-vlag `organisatie_slug=struikroven`), `POST /deploy/import-struikroven-agenda` +
  workflow `import-struikroven-agenda.yml` (`target` staging|production, `apply` default false).
- Evenementen: optionele `lat`/`lon` (geocode van plaats/adres bij import) voor kaart/JSON-LD.

## [0.66.3] - 2026-11-04

### Fixed

- Locatie-lookup (centraal in `LocationGeocoder` / `PdokGeocoder`): kale NL-PC4
  (2033/2037→Haarlem, 5688→Oirschot) krijgt betrouwbaar een woonplaats via PDOK
  `fq=type:postcode` (meest voorkomende woonplaats bij meerdere treffers; incomplete
  cache zonder woonplaats wordt genegeerd). BE-postcode via gestructureerde Nominatim
  (`postalcode`+`country`, nette User-Agent; gemeente/stad vóór deelgemeente —
  3370→Boutersem). NL-plaatsnaam zonder postcode krijgt PC4 via PDOK
  (Spierdijk→1641). `gp:normaliseer-locaties` gebruikt forward lookup voor plaatsnamen
  en pauzeert standaard 1 s (Nominatim ≤1 req/s). Twijfellijst blijft id · label · land · reden.

## [0.66.2] - 2026-11-04

### Changed

- Master (prod 0.66.1) teruggemerged in staging.

## [0.66.1] - 2026-11-04

### Added

- `/initiatieven`: organisaties met een gevulde `initiatief_slug` krijgen automatisch een soft-card (korte intro) die naar `/{slug}` linkt (bijv. Struikroven → `/struikroven`). Organisaties zonder pagina ongewijzigd.

## [0.66.0] - 2026-11-04

### Added

- Initiatiefpagina’s per organisatie: in beheer (Inhoud → Organisaties) kun je per org een optionele `initiatief_slug` zetten met intro, aanmeldvinkje, site/agenda-link en kopieertekst. Publieke URL: `/{slug}` (catch-all, alleen bestaande slugs; anders 404).
- Tabel `organisatie_initiatieven` (migratie + seed Struikroven uit de 0.64.1-teksten).
- Poster/flyer generiek: `/poster?voor={slug}` en `&formaat=a5` met QR `bron=poster-{slug}` / `bron=flyer-{slug}`.

### Changed

- Organisatie mét initiatief-slug: `/organisaties/{org-slug}` doet 301 naar `/{slug}`; links op organisaties-index, voor-organisaties, gerelateerde orgs en sitemap gaan rechtstreeks naar `/{slug}`. Zonder slug blijft alles zoals voorheen.
- Aanmeldvinkje op registreren is generiek per initiatief (`?struikrover=1` blijft werken).
- `/struikroven` blijft inhoudelijk gelijk aan 0.64.1 (zelfde teksten, volgorde en links).

## [0.65.0] - 2026-11-04

### Added

- Profiel: verplichte postcode (NL `1234`/`1234 AB`, BE 4 cijfers) met automatisch
  ingevulde plaats ter bevestiging; fallback «Weet je je postcode niet?» (alleen plaatsnaam).
- Kolommen `users.postcode_gebied` en `users.woonplaats`; openbaar label altijd
  «postcodegebied plaats» (bijv. `1326 Almere`), nooit volledige postcode of huisnummer.
- Beheer `/beheer/gebruikers`: kolommen land + «postcode · plaats», filter «Zonder locatie».
- Artisan `gp:normaliseer-locaties` (standaard dry-run; schrijven met `--no-dry-run`) +
  `POST /deploy/normaliseer-locaties` + workflow `normaliseer-locaties.yml`
  (`target` staging|production, `apply` alleen bij expliciet true).
- Geocodefouten/timeouts: `Log::warning` met land + invoertype (geen persoonsgegevens).

### Changed

- PDOK/Nominatim: woonplaats meenemen bij postcode-zoeken; reverse-geocode voor normalisatie.

## [0.64.1] - 2026-11-04

### Changed

- `/struikroven` is één samenhangende pagina: eerst wie Struikroven is, dan meedoen-knoppen, «Zo werkt het», komende acties, en materiaal voor Struikrovers (A4-poster, A5-flyer, kopieertekst).

### Added

- A5-flyer `/poster?voor=struikroven&formaat=a5` (zelfde foto-stijl, QR met `bron=flyer-struikroven`, printbaar op A5).
- Organisatiepagina Struikroven: link «Planten delen na een actie» naar `/struikroven`.

## [0.64.0] - 2026-11-04

### Added

- Samenwerking Struikroven: landingspagina `/struikroven` met knoppen zoeken/aanbieden, korte uitleg en komende acties uit `/beheer/agenda` (organisatie-koppeling).
- Vinkje «Ik ben Struikrover» bij aanmelden (voorgevinkt via `/struikroven`); telling op beheer-overzicht en statistieken.
- Poster `/poster?voor=struikroven` (A4, QR naar `https://gratisplanten.nl/struikroven?bron=poster-struikroven`).

### Changed

- Organisatiepagina Struikroven: websitelinks naar `https://struikroven.nu`.
- Printbare posters (`/poster?voor=…`): QR en leesbaar adres altijd naar productie (`canonical_host`), niet naar lokale/staging `APP_URL`.

## [0.63.1] - 2026-11-04

### Changed

- Teaser-blokken «Net aangeboden» (homepage) en «Actueel aanbod» (stadspagina’s) blijven verborgen tot er minstens 8 actieve aanbiedingen mét foto in de scope zijn (`GP_RECENT_AANBOD_MIN`, default 8). Reden: een bijna lege fotogrid (zoals 2 kaartjes) schrikt af; bij 8 ziet het er levendig uit. Op stadspagina’s blijven CTAs («Zelf iets aanbieden» / «Zoek verder») en de kaart staan, zonder lege kop.

## [0.63.0] - 2026-11-04

### Changed

- Favicon en app-iconen vervangen door het nieuwe logo-icoon (kiemplantje in groene cirkel); SVG-favicon toegevoegd; icoonlinks krijgen ?v=versie tegen cache.

## [0.62.0] - 2026-11-04

### Added

- /help-mee, Deel een bericht: vierde kopieerblok 'Onder een snoeipost'.

## [0.61.1] - 2026-11-04

### Fixed

- Kortere placeholder in de plantzoeker, zodat hij op mobiel (390) niet afkapt.

## [0.61.0] - 2026-11-04

### Added

- Plantzoeker 'Welke plant wil je vermeerderen?' direct onder de titel op /vermeerderen en /stektips; zoekt ook op andere namen (vrouwentong, gatenplant) en vangt tikfouten op (monstra). Bij precies één plant direct naar die pagina, bij 0 resultaten 'Bedoel je …?' (#218).
- Tekstlink 'Zoek je hoe je een plant vermeerdert?' op de homepage onder het postcodeveld (#218).
- Andere namen voor de plantpagina's die ze nog misten (#217).

### Fixed

- Sanseveria heet nu overal Sansevieria; /stektips/sanseveria stuurt met een 301 door naar /stektips/sansevieria (#217).
- Sitemap bevat nu alle 36 artikelen (#217).

## [0.60.0] - 2026-11-03

### Changed

- **/help-mee: postersectie.** Elke poster is nu een duidelijke kaart met een klein
  voorbeeld van de poster en de knop «Bekijk en print poster». Op mobiel staan de kaarten
  onder elkaar met het voorbeeld links.
- **/poster: nieuwe opmaak met foto.** Bovenaan een echte foto per poster, daaronder kop,
  QR-code met «Scan mij», de 3 stappen en een donkergroene balk met het adres. Print op één
  A4 (staand), achtergrondkleuren printen mee. Tip in beeld: kies A4 en marges «Geen».

### Added

- Vier foto’s van Unsplash (Unsplash License), lokaal in `public/assets/images/posters/`
  (480 en 1600 px, webp + jpg). Maker en bron staan in `MeedoenController::POSTERS`, klein op
  de poster en in `docs/afbeeldingen-licenties.md`.
- Tests voor de posterkaarten, de foto’s en de fotocredit.

## [0.59.0] - 2026-11-03

### Added

- **/aanbod: alleen op plant zoeken.** Het 1e veld («Postcode of plaats») is niet meer
  verplicht. Vul je alleen het 2e veld («Plant, stekje of zaad») in, dan zoekt de site alleen
  op dat veld (`/api/zoeken?plant=…` zonder `q`, geen geocoding) en sorteert op afstand vanaf
  de opgeslagen coördinaten van het ingelogde lid. Fallback voor gasten en leden zonder adres:
  nieuwste eerst, met een hint om in te loggen of een adres in te vullen. De site gebruikt
  geen browserlocatie, dus die vraagt de site ook nu niet. De API en HTML tonen alleen
  `afstand_km`, nooit het adres of de coördinaten van de zoeker (`meta` heeft `modus`,
  `plant`, `sortering`, `reden`). Werkt ook zonder JS (server-side lijst op `/aanbod?plant=`).
  Zoeken met het 1e veld of met beide velden werkt zoals voorheen; beide leeg geeft nog 400.

## [0.58.2] - 2026-11-03

### Fixed

- Artisan `gp:herbereken-postcodes`: herberekent lat/lon van NL-leden met een postcode als
  locatie (4 cijfers) via de gefixte `PdokGeocoder`. Idempotent (alleen bij verschil), fout per
  postcode = overslaan + loggen, pauze tussen PDOK-verzoeken. Draait eenmalig via migratie
  `2026_11_03_140000_herbereken_postcode_coordinaten` bij de deploy en breekt die nooit.
  Leden hoeven hun profiel dus niet opnieuw op te slaan. Aanbod heeft geen eigen coördinaten.

## [0.58.1] - 2026-11-03

### Fixed

- Zoeken: aanbod van leden met een NL-postcode zonder letters (bijv. `2037`) of met spatie
  (`2037 KB`) stond op de verkeerde plek. PDOK gaf dan de woonplaats met dezelfde code
  (2037 = Nederweert) i.p.v. de postcode (Haarlem), waardoor het aanbod bij «haarlem» op
  141 km viel en buiten de lijst bleef. `PdokGeocoder` zoekt postcodes nu met
  `fq=type:postcode`; migratie wist de foute postcode-regels uit `geocode_cache`.
  Bestaande leden met zo'n postcode slaan hun profiel één keer opnieuw op.

## [0.58.0] - 2026-11-03

### Added

- **/help-mee** vindbaar vanuit drie plekken: «Help mee» in het hoofdmenu (desktop én
  mobiel hamburgermenu; er is geen aparte tabstrip), in de footerkolom «Over Gratis
  planten», en op de homepage in het bestaande Doe-mee-blok (korte zin + knop «Help mee»,
  copy uit de help-mee-pagina). Overige doelgroeppagina’s blijven buiten menu/footer.

## [0.57.0] - 2026-11-03

### Added

- Rol **stats_viewer** (`users.is_stats_viewer`): leest alleen `/beheer/statistieken`
  (Gate `see-stats` = admin óf stats_viewer). Overige `/beheer`-routes, POST/DELETE en
  `/stijlgids` blijven admin-only. Geen beheerknoppen in de navigatie; accountmenu-link
  «Statistieken» alleen voor stats_viewer/admin. Stats-pagina toont geen persoonsgegevens;
  feedbacklinks alleen voor admins.
- Stats_viewer telt niet mee in leden-/signup-/actief-tellingen (statistieken, beheeroverzicht,
  mijlpalen), staat niet in openbare lijsten/kaart/aanbieders, plaatst geen aanbod, en
  pageviews van dit account worden niet geregistreerd.
- Artisan `gp:stats-lezer {email}` (idempotent; wachtwoord uit env `GP_PLANTJES_PASSWORD`)
  + `POST /deploy/stats-lezer` + workflow `stats-lezer.yml` (`target` staging|production;
  secrets `GP_PLANTJES_EMAIL`, `GP_PLANTJES_PASSWORD`, `DEPLOY_TOKEN`). Production pas na
  merge naar master + prod-deploy.

## [0.56.0] - 2026-11-03

### Added

- Vier plantenasiels weer zichtbaar op kaart/deelplekken/stadspagina’s: Haarlem, Leiden, Houten
  en Het Plantenhuis Utrecht. Ze vragen alleen een vrijwillige bijdrage/donatie (FAQ: dat mag);
  adressen en coördinaten bleven uit de bestaande seed. Plantaardig Middelburg blijft verborgen
  (asielplanten worden verkocht in de stadstuinwinkel). Deploy-seed (`DeelplekkenSeeder`) is
  idempotent en draait via de bestaande deploy-hook.

### Fixed

- **/deelplekken provinciefilter**: toont altijd alle 12 NL-provincies (Fryslân i.p.v. Friesland,
  passend bij de data) plus Belgische provincies uit zichtbare deelplekken. Oorzaak: filter
  kwam alleen uit distinct DB-waarden, waardoor o.a. Noord-Brabant en Zuid-Holland ontbraken
  zolang daar geen zichtbare plek stond.
- **/initiatieven**: lege agenda zonder «nog geen data»; korte zin + feedbacklink.
- Stadspagina’s renderen aanbod al server-side in Blade (SEO); test bewaakt dat de HTML-lijst
  het aanbod bevat als er aanbod is (lege staat blijft bij echt geen aanbod).

## [0.55.1] - 2026-11-03

### Fixed

- «Meer over dit onderwerp»: elk kaartje heeft nu een eigen, passende Unsplash-foto (27 kaartartikelen; o.a. vlinderstruik, olijfboom, rozen, een herkenbare vijg, uitlopers, zaaien, afleggen). Geen lege kaartjes meer en geen dubbele foto's (lavendel twee keer, appel drie keer). Oorzaak: kaartjes leenden de foto van de eerste gerelateerde soort; nu komt de foto uit het artikel-fotomanifest (`kaart_voor`), zonder terugval. Responsive `<picture>` (AVIF/WebP/JPG 480/800, lazy, alt-tekst); makers in de credits per pagina. `KaartFotosTest` bewaakt dat elk kaartje een unieke foto heeft.

## [0.55.0] - 2026-11-03

### Added

- Pijler **Uitlopers, kindjes en bollen** (/stektips/artikel/uitlopers): uitlopers, kindjes, worteluitlopers, broedbolletjes; kalender, stappenplan, soorten met foto, 4 NL-video's.
- Hub /vermeerderen: blok **«Wat kun je nu vermeerderen?»** met de groepen van deze maand (uit nu-te-stekken), en rij «Uitlopers en kindjes» in de kalender.
- Filter **«Manier of onderwerp»** op /stektips: bij een manier (stekken, scheuren, zaaien, afleggen, uitlopers, enten) ook de soorten waarvoor die werkt. Manieren per soort afgeleid uit de tekst (`Stektips::methodes()`), later te overschrijven met veld `methodes`.

## [0.54.0] - 2026-11-02

### Added

- Hub **/vermeerderen** «Planten vermeerderen»: zes manieren als kaarten, «welke manier past bij jouw plant?», vermeerderkalender, makkelijke soorten en video's. Oude /stektips/artikel/vermeerderen → 301.
- Nieuwe pijlers **Scheuren en delen**, **Zaaien en zaad oogsten** (bloemen, kruiden én moestuin) en **Afleggen en marcotteren**, elk met kaarten, kalender, stappenplan, soorten met foto en geverifieerde NL-video's.
- Illustraties scheuren, zaaien, zaad, uitloper en enten. Interne links `[[@stektips|…]]` in tekstblokken.

### Changed

- Menu: «Stektips» wordt **«Vermeerderen»**; footerkolom «Zelf vermeerderen» met Stekken, Scheuren, Zaaien, Snoeien en Tips per plant.
- Categorieën: Stekken, Scheuren, Zaaien, Afleggen, Snoeien, Enten, Natuurlijk bewortelen, Permacultuur («Vermeerderen overig» verdeeld). Kruimelpad via Vermeerderen.

## [0.53.0] - 2026-11-02

### Added

- Echte Unsplash-foto’s op `/stektips/artikel/stekken` en `/stektips/artikel/snoeien`: hero, methodekaarten, stappen, vergelijking, sectiefoto’s en zelf-gehoste video-posters (AVIF/WebP/JPG via `<picture>`, lazy behalve hero). SVG blijft op winterhoutstek, afleggen, snoeisnede en de plastic-zak-stap. Credits onderaan elk artikel; geen ytimg vóór klik.

## [0.52.1] - 2026-11-02

### Changed

- Stektips-video's vervangen door best bekeken en best gewaardeerde NL-video's: stekken + Groei & Bloei «Winterstekken maken» en Tuinmanieren «Afleggen» (i.p.v. Tuinen.nl sedum en Tip van Lodewijk); snoeien + Tuinmanieren «Wat snoei je in maart?» (i.p.v. Hendrik Jan, 1,4k views).

## [0.52.0] - 2026-11-02

### Added

- Stektips-artikelen: rijke blokken (methodekaarten met eigen illustraties, stekkalender per maand, stappenplan, water-vs-grond, soorten met foto, snoeikalender met «nu», tips) en «Op deze pagina»-navigatie.
- Nederlandstalige YouTube-video's (Het Klokhuis, Tuinmanieren, Tuinen.nl, 247Green, Hendrik Jan) als klik-om-te-laden via youtube-nocookie; CSP `frame-src` alleen dat domein; privacyverklaring bijgewerkt.
- Subartikelen als kaarten met foto of illustratie; «Bied het gratis aan»-blok onderaan.

### Changed

- /stektips/artikel/stekken en /snoeien volledig herschreven en opnieuw ingedeeld.

## [0.51.0] - 2026-11-02

### Added

- Aantal bij aanbod (optioneel, 1–99): in het formulier, zichtbaar in zoeken en op de kaart («5 stuks»). In Mijn aanbod snel aanpassen met − / +; bij 0 gaat het aanbod offline («Weer online» zet het terug).

### Changed

- Mijn aanbod: compacte kaarten (foto links, titel, status), acties op één regel; «Verlengen» alleen als het binnen 14 dagen verloopt of offline is; «Verwijderen» als rode tekstlink.

## [0.50.0] - 2026-11-02

### Changed

- Beheermenu: 5 hoofdtabs zonder scrollen (Overzicht · Gebruikers · Keuren · Inbox · Statistieken). Keuren (verenigingen, deelplekken, ervaringen) en Inbox (meldingen, feedback) tonen hun onderdelen als subtabs met tellers; de hoofdtab springt naar het onderdeel met werk. Agenda en Kaartmarkers via een linkje onderaan het Overzicht.

## [0.49.0] - 2026-11-02

### Added

- «Bied iets aan» altijd binnen één tik: oranje hoofdknop in het menu (ingelogd), op mobiel naast «Menu», grote knop bovenaan Mijn account.
- Nieuwe pagina /aanbieden met alleen het formulier; na plaatsen terug met «Nog iets over?». Zonder locatie eerst profiel, daarna automatisch terug.

### Changed

- «Uitloggen» uit het menu (staat op Mijn account). Volgende-stap «eerste stekje» wijst naar /aanbieden.
- Beheer: geen «Bied iets aan»-knop en geen volgende-stap-balk.

## [0.48.1] - 2026-11-02

### Changed

- /over: logischer volgorde voor bezoekers (eerst wat de site is, dan wie, waarom, en tot slot meedoen met knoppen en «Volg mij»).

## [0.48.0] - 2026-11-02

### Added

- /help-mee vernieuwd: printbare posters met QR (algemeen, volkstuin, buurt, bieb), stekjeslabels (8 per A4), drie deelberichten met kopieerknop, deelknoppen Facebook/WhatsApp/LinkedIn, «Volg mij» (via SOCIAL_* env), partnersectie met aanvraagformulier (mail naar beheer, niets opgeslagen).
- /over: «Wie zit er achter Gratis planten?» met foto en persoonlijk verhaal, incl. link naar MensenrechtenMens 2018.

## [0.47.2] - 2026-11-02

### Fixed

- **Bevestigingsvragen in /beheer:** de knoppen «Maak pionier» en «Blokkeren» op /beheer/gebruikers/{id}
  braken op een naam met een aanhalingsteken (' of "). De tekst gaat nu via `Js::from()`, net als bij
  «Maak beheerder» / «Beheerder af».
- **Lid-ID's niet meer te raden:** /beheer/gebruikers/{id} (en de POST-acties eronder) gaf een 404 voor
  een niet-bestaand ID en een redirect voor een bestaand ID. De beheer-check draait nu vóór de
  route-model binding, dus gasten en gewone leden krijgen altijd dezelfde redirect naar /beheer.

## [0.47.1] - 2026-11-01

### Added

- **Knop «Maak beheerder» / «Beheerder af»** op /beheer/gebruikers/{id} (alleen voor beheerders,
  met bevestiging, POST + CSRF). Nieuwe kolom `users.is_admin` (standaard uit, niet mass-assignable);
  een geverifieerd account met `is_admin` krijgt toegang tot /beheer, naast `ADMIN_DASHBOARD_EMAILS`.
  Je kunt je eigen beheerdersvlag niet uitzetten. Er heeft nooit eerder zo'n knop bestaan (alleen een
  leeskolom «Beheertoegang», 0.26.5 → weg in 0.30.4).

### Fixed

- **Beheermenu op iPhone:** de tabstrip in /beheer ging op iOS Safari op en neer bij het scrollen.
  Oorzaak: `overflow-x: auto` maakt `overflow-y` impliciet `auto`, en de tabs (3px onderrand met
  -2px marge) waren 2px hoger dan de strip, dus de strip was een beetje verticaal scrollbaar.
  Nu `overflow-y: hidden`, vaste tabhoogte, geen negatieve marge, de lijn als inset-schaduw,
  `overscroll-behavior-x: contain` en `touch-action: pan-x pan-y`, zodat de pagina verticaal
  blijft scrollen en de strip alleen horizontaal.

## [0.47.0] - 2026-11-01

### Added

- **Oprichtersbadges:** «Een van de eerste 10» (goud), «eerste 50» (zilver) en «eerste 100»
  (brons), met eigen SVG's. Ze gaan op volgorde van aanmelden; beheerders tellen niet mee.
  - Bestaande leden krijgen ze automatisch, want het lidnummer wordt berekend.
  - Je ziet alleen de hoogste tier, met «Je bent lid nummer 7».
  - Vertrekt een eerder lid, dan schuift de rest op en gaat niemand achteruit.
  - Wie later lid wordt, ziet ze niet, want ze zijn niet meer te halen.

## [0.46.0] - 2026-11-01

### Changed

- **Beheer opnieuw ingedeeld:** één lange pagina wordt tabbladen. Elke tab heeft een teller voor
  wat op je wacht: Overzicht · Gebruikers · Verenigingen · Aanmeldingen · Meldingen · Ervaringen ·
  Feedback · Agenda · Kaartmarkers · Statistieken. Elk onderdeel heeft een eigen URL
  (`/beheer/gebruikers`, `/beheer/verenigingen`, …). Na een actie kom je terug op het juiste
  onderdeel. Bij inloggen met je account staat er geen dubbele «Uitloggen» meer.
- **Overzicht** (`/beheer/overzicht`):
  - «Aandacht nodig»: kaarten voor onbevestigd (> 2 dagen), mislukte mails (7 dagen), wachtende
    verenigingen, aanmeldingen, meldingen, ervaringen, ongelezen feedback en naam = e-mail.
  - «In het kort»: leden, actief, aanbod en gesprekken.
  - Nieuwste leden en laatste mailfouten.
- **Gebruikers** (`/beheer/gebruikers`):
  - Zoeken op naam, plaats, e-mail of ID (de zoekterm gaat via de sessie, zoals in 0.45.0, en
    staat dus niet in de URL). E-mail staat in de lijst onder de naam.
  - Filters: onbevestigd, mail mislukt, met aanbod, zonder plek, naam = e-mail, inactief 90 d,
    geblokkeerd.
  - Sorteren op nieuwste, laatst actief, meeste aanbod of naam. 50 per pagina.
  - Kolommen: plaats, status als label, lid sinds, laatst actief, aanbod (actief/totaal),
    gesprekken en laatste mail in gewone taal.
  - Op mobiel: kaarten.
  - Knop om alle onbevestigde leden (> 2 dagen) opnieuw te mailen (max. 25 per keer, eens per
    uur).
- **Mail in gewone taal:** «Bevestigingsmail · Mailserver niet bereikbaar» in plaats van
  `VerifyEmailDutch` en Symfony-fouten. De technische melding staat in een uitklapper.

### Added

- **Detailpagina per gebruiker** (`/beheer/gebruikers/{id}`):
  - Profiel: e-mail, plaats, of adres en telefoon ingevuld zijn, lid sinds, bevestigd, laatst
    actief, berichtmail, gesprekken, overdrachten en verenigingen.
  - Badges, aanbod met status en de laatste 10 mails.
  - Acties: bevestigingsmail opnieuw, maak pionier, naam terugzetten naar «Lid», blokkeren of
    deblokkeren (logt uit). Verwijderen staat apart in een rood blok.
  - Berichtinhoud zie je niet.
- **Laatst actief:** `users.last_seen_at`, bijgewerkt hooguit één keer per uur per lid.
- Verenigingen tonen hun status als gekleurd label.

## [0.45.0] - 2026-11-01

### Added

- **Gebruikersoverzicht in het beheer** op `/beheer/gebruikers` (link «Gebruikers» in het beheermenu).
  Per account: naam, e-mail, aanmelddatum, aantal aanbiedingen en verdiende badges. Nieuwste eerst,
  25 per pagina.
  - Zoeken op naam of e-mail (server-side, hoofdletters tellen niet mee). De zoekterm gaat via POST
    naar de sessie en staat dus nooit in de URL, access-logs of browsergeschiedenis. Er wordt niets
    gelogd.
  - Alleen voor beheerders (zelfde `admin`-middleware als `/beheer`); gast en gewoon lid gaan naar de
    beheer-login. Headers `X-Robots-Tag: noindex, nofollow`, `Cache-Control: no-store, private` en
    `Referrer-Policy: no-referrer`.

## [0.44.0] - 2026-11-01

### Added

- **Volledig adres in het profiel** (optioneel, versleuteld):
  - Postcode + huisnummer: straat en plaats worden tijdens het typen automatisch ingevuld via de PDOK
    Locatieserver (alleen NL; België vul je zelf in). Lookup-route `/account/adres-zoeken`, max.
    30 per minuut.
  - Het adres is nooit openbaar. Het staat in een gesprek pas na wederzijds «ja», en alleen als
    «Deel mijn adres» aan staat (standaard aan), met een link naar de kaart.
  - Openbaar staat alleen het postcodegebied: bij een volledige NL-postcode alleen de 4 cijfers.
- **Volgende stap bovenaan elke accountpagina:** ongelezen berichten, dan postcode, dan eerste
  aanbod, daarna de eerstvolgende badge, met plaatje en knop. Niet op de pagina waar de knop
  heen gaat.
- **Badge «Profiel compleet»:** naam, plek en adres ingevuld.
- **Bestaand e-mailadres bij aanmelden:** het scherm blijft gelijk (geen enumeratie), maar de
  eigenaar krijgt een mail met inlog- en wachtwoordlink (max. 1 per uur).

### Changed

- **Namen zijn uniek** (hoofdletters en spaties tellen niet mee). Bij een bezette naam verschijnt
  tijdens het typen een melding met klikbare vrije varianten («Bert2», «Bert3») of de tip om een
  letter toe te voegen. Ook bij opslaan wordt dit gecontroleerd, bij registreren en op het profiel
  (`/naam-check`, max. 40 per minuut). Bestaande dubbele namen blijven geldig zolang iemand zijn
  naam niet wijzigt.
- **Namen:** een voornaam mag geen e-mailadres meer zijn (geen «@» en geen maildomein zoals
  «gmail.com»); ook live gemeld tijdens het typen. Het e-mailadres hoort bij het account, maar is
  nooit de gebruikersnaam. Bestaande accounts met een e-mailadres
  als naam worden openbaar als «Lid» getoond; in /beheer staat erbij «(e-mail als naam)».
  Inbox en gesprek tonen de plaats erbij («Jan · 2011»).
- Privacyverklaring en AVG-inventaris bijgewerkt voor het adres.

## [0.43.3] - 2026-11-01

### Added

- Beheer, feedback: bij elke melding een knop «Verwijderen». Na een bevestigingsvraag wordt de
  melding definitief gewist (alleen voor de beheerder, met CSRF). De tellers voor ongelezen en
  totaal lopen daarna direct mee.

## [0.43.2] - 2026-11-01

### Fixed

- Beheer, statistieken: de feedbackkaart toont als groot getal het aantal **ongelezen**
  (oranje als er iets is), met het totaal klein ernaast. Eerder stond het totaal groot, waardoor
  gelezen feedback er nog als nieuw uitzag. De link «Feedback» bovenaan /beheer heeft een teller
  voor ongelezen.

## [0.43.1] - 2026-11-01

### Added

- **Deelplekken:** zeven zadenbibliotheken in bibliotheken in Fryslân op de kaart: Akkrum-Nes,
  Jubbega, Heerenveen, Balk, Bolsward, Lemmer en Sneek. Ze staan ook bij Zadenbibliotheek
  Nederland op de organisatiepagina.

## [0.43.0] - 2026-11-01

### Added

- **Verenigingen:** leden koppelen hun account aan een volkstuin, tuinvereniging, buurttuin of
  andere vereniging via **Mijn verenigingen** (max. 5 per lid).
  - Kiezen uit de lijst: goedgekeurde verenigingen plus de organisaties uit `data/organisaties.json`,
    die dan direct gekoppeld zijn.
  - Staat hij er niet bij, dan voegt het lid hem toe met plaats en soort. Hij wacht dan op
    goedkeuring in /beheer (sectie «Verenigingen van leden»), en de beheerder krijgt een mail.
  - Lidmaatschap is pas openbaar als het lid het vinkje «Toon bij mijn aanbod» aanzet (standaard
    uit). Dan staat «Lid van …» bij het aanbod: op de kaart, in de lijst en op stadspagina's.
- **Verenigingspagina** op `/organisaties/{slug}`: aantal gekoppelde leden (geen namen) en het
  aanbod van leden die hun lidmaatschap tonen. Bij organisaties uit de vaste lijst komt dit blok
  op de bestaande pagina. Goedgekeurde verenigingen staan in /organisaties en in de sitemap.
- **Poster met QR-code** (`/organisaties/{slug}/poster`): printbare A4 voor het clubhuis. De QR
  wordt in de browser gemaakt met de npm-bibliotheek `qrcode`. /volkstuinen verwijst ernaar.
- Privacyverklaring, AVG-inventaris, gegevensexport en account wissen bijgewerkt.

## [0.42.0] - 2026-11-01

### Added

- **Badges met plaatjes** op Mijn account (eigen SVG's in de huisstijl, `public/assets/badges/`):
  Geworteld, Eerste stekje, Eerste praatje, Eerste overdracht, Gulle gever (5× weggeven),
  Stekjesheld (10×), Verbinder (3 overdrachten), Verteller (ervaring) en Vaste plant (1 jaar lid).
  Nog niet verdiende badges zijn grijs, met wat je nog moet doen («Nog 4 keer weggeven te gaan»).
  Geen ranglijst.
- **Pionier**: exclusieve gouden badge voor het lid dat als allereerste iets weggaf. Er is er
  maar één. De migratie kent hem eenmalig toe aan het vroegste uitdeel-aanbod (beheerders
  uitgezonderd); in /beheer kun je hem met «Maak pionier» naar een ander lid verplaatsen.

### Changed

- Blok «Mijlpalen» op Mijn account heet nu «Badges» en is een raster met plaatjes. «5 gedeeld»
  heet nu «Gulle gever» en telt alleen weggegeven aanbod; «Eerste ervaring» heet «Verteller».

## [0.41.0] - 2026-11-01

### Changed

- **/gratis-planten:** zoekveld dat de stedenlijst filtert (zonder treffer: «Staat jouw plaats er
  niet bij? Zoek op de kaart», met je zoekterm), spronglinks Nederland en België, en links met
  alleen de stadsnaam (volledige titel als `title`) met een groter tikvlak.
- **Stadspagina's:**
  - Bij geen aanbod een knop «Zoek in de omgeving» (/aanbod?q=stad) naast aanbieden.
  - Legenda en uitleg bij de kaart: die toont ook vaste deelplekken.
  - Afstanden «van het centrum».
  - Het aparte plantenasielblok bovenaan is opgegaan in het deelplekkenblok («Plantenasiel en
    deelplekken in of bij …», met link naar plantenasiels).
  - «Heel Utrecht» heet nu «Alle deelplekken in de provincie Utrecht».

### Fixed

- **Deploy (hook):** init probeert bij een 403/429/5xx zonder hook-foutcode (blokkade vóór de hook)
  tot vier keer opnieuw en logt het serverantwoord. Een echte tokenfout wordt niet herhaald.

## [0.40.0] - 2026-11-01

### Changed

- **Soortpagina's (alle 106): eerst hoe je het doet.** Onder de foto een strook «In het kort»
  (methode, moeilijkheid, beste tijd) en daarna genummerde stappen uit de bestaande velden:
  moment, wat je nodig hebt, knippen/delen/zaaien, laten wortelen, verzorgen, klaar om te delen.
  Stapnamen volgen het werkwoord (stekken, scheuren, zaaien). De uitgebreide uitleg volgt daarna,
  de naslagtabel staat onder «Alles op een rij», en bewortelen en aanbod komen pas na de
  instructie.
- **Stektip-artikelen:** het blok «Natuurlijk bewortelen» en de aanbodknop staan onder de tekst in
  plaats van ervoor. Labels «Geschikt voor beginners», «Plek: Binnen en buiten» en «Beste periode:
  lente en zomer» in plaats van interne velden.
- Lopende tekst op stektip-pagina's in een leeskolom van ±70 tekens.

## [0.39.0] - 2026-11-01

### Added

- **Teller voor ongelezen berichten** (nr. 17): oranje getal bij «Account» in het menu (linkt dan naar
  de inbox), «2 nieuw» per gesprek in de inbox en bij Inbox op Mijn account. Een gesprek openen
  markeert de berichten van de ander als gelezen. Inbox staat op nieuwste bericht.
- **Berichtmail uitzetten** (nr. 19): vinkje op het profiel en een link onderaan elke berichtmail
  (ondertekend, zonder inloggen; de link toont eerst een knop, zodat mailscanners niets uitzetten).
  Ook als `List-Unsubscribe`-header. Nieuwe kolom `users.berichtmail` (standaard aan), in de
  gegevensexport.

### Changed

- **Berichtmail** met de voornaam van de afzender in onderwerp en tekst, waar het gesprek over gaat
  (plantnaam of aanbodtekst) en een directe link naar het gesprek. Nog steeds zonder berichtinhoud
  of contactgegevens.
- **Bundelen** (nr. 18): na een mail volgt geen nieuwe zolang de ontvanger het gesprek niet opende
  (maximaal 24 uur).
- **Mail-log** (nr. 16): berichtmails gaan via `SafeMail` en komen met ok/mislukt in `mail_log`;
  ze worden na de response verstuurd. Eerder werd een mislukte mail stil genegeerd.
- Migratie zet `read_at` van bestaande berichten op hun verzendtijd, zodat de teller op 0 begint.
- Privacyverklaring en AVG-inventaris bijgewerkt.

## [0.38.1] - 2026-11-01

### Changed

- **Alleen echt gratis deelplekken zichtbaar** (gratis-check 31 okt, vervangt PR #104): 12 plekken
  die een betaling of bijdrage vragen of waarover twijfel is, staan op `visible: false` met
  `verborgen_reden` (`niet-gratis` of `twijfel`). Ze worden niet verwijderd en verdwijnen van
  /deelplekken, de kaart, de API, de homepage-tellingen en de stadspagina's. Organisatiepagina's
  blijven bestaan, zonder kaartkoppeling. De Delftse ruilkast (al verborgen) kreeg ook een reden.
- Adrescorrecties: Zadenbibliotheek Joure (postcode 8501 AN, bron BMF) en Zadenbibliotheek
  Utrecht (postcode 3565 MD, bron Ons Genot).

## [0.38.0] - 2026-11-01

### Added

- **Social images** (Open Graph, 1200×630) in de huisstijl i.p.v. het app-icoon van 512×512:
  eigen beeld voor home, aanbod, stektips, deelplekken, hoe werkt het en het stedenoverzicht; per stektip
  (106) met de soortfoto en zichtbare naamsvermelding; per stad (46). Pagina's zonder eigen beeld krijgen
  `standaard.jpg`. Ook `og:image:width/height/type/alt`.
- `scripts/og-images.mjs` om de beelden opnieuw te genereren (Playwright). Uitleg en licenties in
  `docs/afbeeldingen-licenties.md`.

### Changed

- `site.og_image` is nu de standaard social image; het logo voor schema.org staat apart in `site.logo`.

## [0.37.0] - 2026-11-01

### Changed

- **/stektips**: zoekveld «Welke plant wil je stekken?» direct onder de titel; overige filters achter
  «Meer filters»; onderwerpkaarten compact met korte, volledige zinnen; rij «Makkelijk om mee te
  beginnen» met foto; zonder filters de eerste 24 resultaten en de rest achter «Toon alle»;
  mobiel: onderwerpen horizontaal scrollen, resultaten in twee kolommen.
- **/deelplekken**: kop «Vind een deelplek in de buurt» met uitleg eronder (zoekwoorden in titel en
  intro behouden); compacte zoekbalk (plaats, provincie); type-chips met aantallen; kaart op volle
  breedte; plekken als raster van compacte kaarten met «Op de kaart»; bronlink heet «Website» bij de
  eigen site van een plek en anders «Meer informatie»; controledatum leesbaar.

### Added

- **Veelgestelde vragen** met FAQPage-schema: 10 vragen over stekken op /stektips
  (`data/stektips-faq.json`) en 7 over plantenasiels, plantenbiebs en zadenbibliotheken op
  /deelplekken (`data/deelplekken-faq.json`), gekozen op vragen die in Google terugkomen. Alleen op de
  pagina zonder filters. Gedeelde helper `App\Support\Faq`.

## [0.36.0] - 2026-10-31

### Changed

- Stektips: 78 nieuwe soortfoto's van Wikimedia Commons, allemaal met het oog gecontroleerd. 6 foto's
  die de plant niet lieten zien (o.a. zeeschelpen bij zwarte bes) en 14 zwakke foto's vervangen; de 58
  soorten zonder foto hebben er nu een. Alle 106 stektips hebben een foto met naamsvermelding.
- `scripts/fetch-soort-afbeeldingen.php` neemt de eerste zoektreffer niet meer ongezien over: nieuwe
  kandidaten krijgen status «te_bekijken», staan buiten de publieke map en worden pas getoond na
  goedkeuring. Bestaande foto's worden niet overschreven.

## [0.35.0] - 2026-10-31

### Changed

- **Footer**: donkergroen, met merk, korte zin, «Doe mee»/«Mijn account» en contactmail links, en drie
  kolommen «Planten vinden», «Zelf stekken» en «Over Gratis planten» i.p.v. één rij van 13 links.
  KvK en btw klein onderaan; versie blijft als HTML-commentaar (deploy-smoke).
- **/hoe-werkt-het** opnieuw opgezet: drie spelregels met icoon (het praatje als uitnodiging), twee
  routes met foto, «Ik zoek een plant» (kijken zonder account, zoekveld) en «Ik geef een plant
  weg» (één account, 60 dagen zichtbaar, geen invasieve soorten), en een blok «Veilig en privé».

## [0.34.1] - 2026-10-31

### Fixed

- Homepage «Doe mee»: ruimte tussen tekst en knoppen (marge werd overschreven door `.home-signup p`);
  lange knoppen duwen de foto niet meer uit beeld.

## [0.34.0] - 2026-10-31

### Changed

- **Nieuwe homepage**, op basis van homepage v2 (PR #126, hero B) samengevoegd met de onderdelen
  van 0.32/0.33. Geen feature-vlag meer: dit is de homepage.
  - Hero met foto (volkstuin), kop «Gratis planten, stekjes en zaden bij jou in de buurt»,
    tagline «Meer groen, meer contact», **zoekveld als hoofdactie** en «Maak gratis een account».
  - «Zo werkt het»: drie stappen met elk een foto (op mobiel compact naast elkaar).
  - «Hier kun je nu al terecht»: tellingen per soort deelplek, kaartvoorbeeld, nieuwste aanbod.
  - «Waarom Gratis planten»: korte versie van het verhaal van /over, met foto.
  - «Nu te stekken» als plantkaarten met foto; «Doe mee» als donkere band met foto.
  - Rustiger beeld: geen groen titelvlak in de hero, koppen niet meer in hoofdletters, geen kaartranden
    bij de stappen; fotocredits (CC BY-SA) in één regel onderaan.
  - Weggelaten t.o.v. PR #126: blokken «Nederland en België», organisatielijst en vaste
    vermeerdertips (vervangen door seizoensplantkaarten); de bijbehorende foto's zijn verwijderd.
  - Paginatitel blijft «Gratis planten en stekjes delen in je buurt» (zoekwoordenonderzoek).

## [0.33.0] - 2026-10-31

### Changed

- `/aanbod` opnieuw opgezet:
  - **Zoekbalk op één regel** (postcode/plaats, plant optioneel, Zoek); de keuze
    uitdelen/ophalen is weg uit de zoekbalk (badges «Te geef»/«Gezocht» staan bij de resultaten).
  - **Filters als chips** i.p.v. een kader met vinkjes; soorten zonder plekken worden verborgen.
  - **Kaart op volle breedte**, resultaten eronder in een raster (3/2/1 kolommen).
  - Na zoeken **één lijst op afstand**: aanbod en plekken door elkaar, dichtstbij eerst
    (een zadenbibliotheek op 15 km staat dus boven aanbod op 38 km); begrensd met «Toon meer».
  - **Aanbod per lid samengevoegd**: één kaart met regels en «Stuur bericht» per regel, en één
    marker per lid.
  - Compacte plekkaarten: naam + afstand, type en plaats, adres klein, «Op de kaart» en «Website».
  - «Op de kaart» zoomt in en opent de popup; zoekplek als eigen marker; kaartuitsnede rond de
    dichtstbijzijnde resultaten.
- «Nu te stekken» (home + aanbod): rij plantkaarten met foto (max. 6, foto eerst, naamsvermelding
  onder elke foto) die naar de stektip linken; lange teksten, losse labels en RHS-bronnen staan
  alleen nog op de stektip-pagina's.

## [0.32.1] - 2026-10-31

### Changed

- Tekstronde 2 (0.31.2) naar productie, bovenop homepage v3 (0.32.0). Bij overlap blijft
  homepage v3 leidend (homepage-bestanden en `resources/js/zoeken.js` gelijk aan #138).

## [0.32.0] - 2026-10-31

### Added

- Homepage: zoekveld in de hero («Wat is er bij jou in de buurt?») → `/aanbod?q=…`, dat direct
  zoekt en inzoomt.
- Homepage: blok «Hier kun je nu al terecht» met maximaal 6 nieuwste aanbiedingen (alleen als
  er aanbod is; mobiel compact, max. 4) en tellingen per soort deelplek («55 zadenbibliotheken»).
  Zonder aanbod en plekken verdwijnt het blok (geen lege staat). Werkt ook zonder DB-tabellen.
- `/api/zoeken?recent=1`: nieuwste publieke aanbod zonder locatie (max. 24, geen geocoding).

### Changed

- `/aanbod`: lijst in twee begrensde groepen (aanbod, plekken) met «Toon meer»; na zoeken op
  afstand gesorteerd met km. Zonder zoekopdracht: nieuw aanbod + deelplekken i.p.v. lege lijst.
  Weinig aanbod → meer plekken zichtbaar, veel aanbod → plekken compact.
- Homepage ingekort: «Waarom?», «Veilig delen», «Initiatieven» en «Verder kijken» weg
  (pagina's blijven bestaan en staan in de footer); «Hoe werkt het» van 5 naar 3 stappen;
  «Doe mee» één keer, met pijlen en drie kolommen.
- Header-menu: Aanbod · Hoe werkt het · Stektips · Deelplekken · Inloggen · Doe mee.
  Overige links (Hulpmiddelen, Initiatieven, Over, Privacy, …) in de footer.
- Typografie: H3 en kaarttitels in de broodtekstletter (Passion One alleen nog H1/H2).
- Nu te stekken: intro zonder «(tijdzone Europe/Amsterdam)»; plantlabels zonder stektip zijn
  gewone tekst (geen knop-vorm).
- Footer: versienummer niet meer zichtbaar (staat als HTML-commentaar voor de deploy-smoke).

### Fixed

- Nu te stekken: plantlabels linken weer naar hun stektip en «alle stektips» verschijnt weer
  (de check zocht nog naar oude Blade-/HTML-bestanden), waardoor «Tips per soort volgen
  binnenkort» onterecht zichtbaar was.
- `/aanbod`: aanbod in de lijst stond in omgekeerde volgorde (verste eerst).

## [0.31.3] - 2026-10-31

### Changed

- Naam van de eigenaar en zijn bedrijf weg uit lopende tekst: /over («Ik maak en beheer …»
  zonder naam en bedrijf), /contact (zin «project van …» weg) en de ondertekening van alle
  mails (meldingen en mailtemplates: «Groet, Gratis planten»). Alleen /privacy noemt nog de
  verantwoordelijke, omdat dat wettelijk moet. Ik-vorm blijft.
- Test `GeenEigenaarsnaamTest` bewaakt dat de naam alleen op /privacy staat.

## [0.31.2] - 2026-10-31

### Changed

- Tekstronde 2 (Claude, nagelopen): paginatitels, Google-omschrijvingen en H1's van
  publieke pagina's (niet de homepage), o.a. /hoe-werkt-het («Hoe werkt gratis planten
  delen», zelf ophalen) en /hulpmiddelen («Wilgenwater en hulpmiddelen voor stekjes");
  stadsomschrijvingen «ongeveer N km» i.p.v. «~N km».
- Vragen en antwoorden op de stadspagina's: «zelf ophalen», «bij benadering», «als jullie
  allebei ja zeggen»; «als die beschikbaar is» weg.
- Privacy: «Laatst bijgewerkt» i.p.v. «Datum van deze concepttekst»; afgeronde
  coördinaten en Nominatim kort uitgelegd (inhoud ongewijzigd).
- Teksten in kaart- en zoekscripts (foutmeldingen, lege staten, zoekstatus).
- Nagelopen: /hulpmiddelen, /initiatieven en organisatiepagina's («Niet te bezoeken via
  mijn kaart», «onze» → «mijn»), /help-mee, /natuur, /verbinding, /ervaringen.
- Typelabel «Zadenbibliotheek» (sleutel `zaadbibliotheek` ongewijzigd); «Bijv.» voluit in
  formulieren.

## [0.31.1] - 2026-10-31

### Fixed

- Deploy-smoke telt alleen zichtbare deelplekken (`visible` niet false) uit
  `data/deelplekken.json`, net als `/api/deelplekken`. Sinds 0.31.0 staan
  Delft/Groesbeek op `visible: false`, waardoor de smoke 81 verwachtte en de API
  terecht 79 gaf.

## [0.31.0] - 2026-10-31

### Added

- Organisatiepagina Het Bomenproject (`/organisaties/het-bomenproject`).
- Deelplekken uit scan 31 okt 2026: Plantenruilbib Hulshout, De Roverstuin Utrecht
  (Beton-T), 12 Groningse zadenbibliotheken, Zadenbibliotheek OBA Spaarndammerbuurt,
  4 plantenbiebs Torhout.
- Optionele `visible`-vlag in `data/organisaties.json` (verborgen orgs uit lijst,
  sitemap en show).

### Changed

- Stekjesroute verborgen (`visible: false`); gekoppelde ruilkasten Delft/Groesbeek
  op `visible: false` (niet op kaart/API/sitemap).
- Oude URL `/organisaties/plant-voor-plant` → 301 naar `/organisaties`.

### Removed

- Plant voor Plant (MEC Maarssen) uit organisaties, deelplekken en uitnodigingenlijst
  (geen duidelijk gratis aanbod).

## [0.30.5] - 2026-10-31

### Changed

- Tekstopschoning (Claude) van de meest bezochte pagina's: home (onder de hero), aanbod,
  hoe werkt het, contact, stektips, invasieve soorten, deelplekken, gratis planten +
  stadspagina's (42 stadsintro's), privacy (alleen leesbaarheid), over, voor organisaties,
  volkstuinen, registreren, inloggen en header/footer. Werktaal weg, warmer en eenvoudiger,
  zaden genoemd waar het past, meer uitnodiging om een account te maken.
- Mijn aanbod: fotohint «Voor je privacy haal ik de locatie uit je foto’s.»
- Profielpagina: locatiehint in de ik-vorm («Ik bewaar alleen ongeveer waar je woont…»).
- Profielpagina: hint bij onleesbaar telefoonnummer in gewone woorden.
- `soorten/monstera.json` gelijkgetrokken met de nieuwe monstera-tekst in `data/stektips.json`.

## [0.30.4] - 2026-10-31

### Fixed

- Beheer-feedback (`/beheer/feedback`) crashte met `DecryptException` / «The MAC is
  invalid» wanneer `feedback.body` met een andere `APP_KEY` was versleuteld (ruwe
  import via `StekjesDataMigrator` behoudt ciphertext van de oude host). Encrypted
  casts in beheer/berichten (`feedback.body`, `messages.body`, `reports.reason`,
  `deelplekken.contact_email`, `users.telefoon`) gebruiken `SafeEncrypted`: bij
  decrypt-fout `null` + `isUnreadable()`, views tonen «Inhoud niet leesbaar».
- Deploy-hook: bestaande server-`APP_KEY` en `APP_PREVIOUS_KEYS` worden **nooit**
  overschreven. Timestamped unieke `.env.backup-…` (mode 0600, max 10) naast de shared
  `.env` (buiten docroot). CI faalt op letterlijke merge-conflictmarkeringen.
- Onleesbare `telefoon` / `contact_email`: geen mail naar onleesbaar adres; profiel
  wist ciphertext niet bij leeg formulier.

### Changed

- Beheer-gebruikerslijst: kolom «Beheertoegang» verwijderd (alleen weergave;
  `ADMIN_DASHBOARD_EMAILS` / Dashboard-toegang ongewijzigd).
- Beheer: gebruiker verwijderen via bevestigingspagina (typ `VERWIJDER`); hergebruikt
  `AvgService::purgeUserAccount()`. Eigen account geblokkeerd; geen mail; log zonder
  e-mailadres. Route binnen admin-middleware + throttle.
- `/stijlgids` niet meer publiek: achter admin-middleware (gast → beheer-login), niet in
  sitemap, geen links; uit route-audit en audit-crawl gehaald.

## [0.30.3] - 2026-10-31

### Changed

- Publieke copy zonder ontwikkel-/SEO-werktaal: stektips-intro, pijler-/soortpagina-zinnen,
  meta-descriptions, CTA’s, stijlgids, registratie, account (mijlpalen + beginscherm),
  aanbodhints, profielpagina, privacy en kennisbankteksten herschreven naar gewone
  bezoekerszinnen; footer toont geen zichtbare `noindex` meer.
- Snoeikalender: «streng vorst» → «strenge vorst».

## [0.30.1] - 2026-10-31

### Added

- Organisatiepagina Stichting Struikroven (`/organisaties/struikroven`): initiatief
  dat planten redt bij sloop/vernieuwing; Struikrovers; actieagenda-link; geen
  deelplekken op de kaart.
- Optionele `links` en `gerelateerde_slugs` in `data/organisaties.json`; kruislink
  Struikroven ↔ MeerBomen Nu (samenwerking).

## [0.30.0] - 2026-10-31

### Added

- 58 nieuwe stektips-soortpagina’s (buiten, eetbaar, tuin): o.a. laurier, basilicum,
  klimop, appel, braam, pioenroos, eucalyptus — totaal 106 soortpagina’s.
- 7 kennisbank-artikelen: fruitbomen-enten (incl. familieboom-H2), onderstammen per
  fruitboom, marcotteren, zomerstek/halfhoutstek, wortelstek, fruitboom uit pit of
  zaad, kruiden vermeerderen.
- Soortpagina’s: optionele `seo_naam` / `seo_werkwoord` (bijv. pioen scheuren,
  eucalyptus zaaien, vijg(enboom)) en `inhoud`-blokken voor long-tail tussenkoppen
  (in water, wanneer).
- Nu-te-stekken: enten- en afleggen-groepen; methodes `enten` en `afleggen`.

### Changed

- Upgrades: vijg (titel/H1 Vijg(enboom)), rode bes (aalbes-synoniem), hortensia /
  lavendel / rozemarijn (H2 in water + wanneer), scheuren-en-afleggen (H2 afleggen
  planten), vermeerderen (link naar fruitbomen-enten).
- plantensoorten.json: slugs + meta (`met_stektips_pagina` 106); ontbrekende soorten
  toegevoegd (geen pampagras; herfstaster ≠ struikaster).

## [0.29.2] - 2026-10-31

### Fixed

- LiteSpeed/lsphp bleef na HTTPS-hook-deploy vaak oude release serveren (footer-smoke
  «versie ontbreekt»; op prod bleef 0.27.2 zichtbaar terwijl 0.29.1 gedeployed was).
  Oorzaak: `touch()` op `~/.lsphp_restart.txt` sloeg niet aan; hosting bevestigde dat
  **herschrijven van de inhoud** in de account-home wél herstart. Hook doet nu ná de
  swap: unlink+verse inhoud in kandidaat-homes (`home_dir` / `dirname(app_dir)` /
  `dirname(docroot)` / `$HOME`), entrypoint-mtimes bumpen (`.htaccess` alleen mtime,
  geen rewrite-wijziging), hook self-update uit de release, `index.php` naar de
  absolute release-map i.p.v. symlink `current`.
- Migrate/seed draaide soms op stale lsphp (oude `DeelplekkenSeeder` → o.a. 32 BE-rijen
  ontbraken). Primair: hook-action `migrate` runt artisan **CLI** in de nieuwe
  release-map. Fallback: eerst footer-versie afwachten, dan pas `POST /deploy/run`
  (weigeren als version ≠ artefact). `/deploy/run` herschrijft ook de lsphp-marker +
  `opcache_reset` en retourneert `deelplekken_count`.

### Changed

- Upload-smoke: footer-versie tot 6×10s met lsphp-rewrite-retry; daarna
  `/api/deelplekken` count ≥ rijen in `data/deelplekken.json`; robots-check ongewijzigd.
- Nieuw beveiligd docroot-endpoint `deploy-lsphp-restart.php` (Bearer
  `DEPLOY_HOOK_TOKEN`) als vangnet wanneer de server nog een oude hook heeft.

## [0.29.1] - 2026-10-31

### Fixed

- Stadspagina-kaart: `STEKJES_STAD` gebruikt `@json(...)` i.p.v. `{{ json_encode(...) }}`, zodat namen niet meer als `&quot;…&quot;` in het script belanden (lege Leaflet-kaart / `Unexpected token '&'`).
- Meta description `/account/inloggen` verlengd naar 70–160 tekens (ik-vorm).

### Changed

- NL-stadintro’s met «we» herschreven naar ik-vorm (Apeldoorn, Haarlemmermeer, Zwolle, Maastricht, Ede, Emmen, Delft, Venlo, Hilversum, Almelo, Schiedam, Lelystad); snapshot-fixture bijgewerkt.

## [0.29.0] - 2026-10-31

### Added

- Belgische stadspagina’s batch 1: Antwerpen, Brussel, Namen en Lommel (`/gratis-planten/{stad}`), met echte zadenbibs uit `data/deelplekken.json`.
- `steden.json`: optioneel `country` (NL default / BE); provincie `Limburg (BE)` voor Noord-Limburg.
- Index `/gratis-planten` groepeert op land (Nederland / België) daarna provincie; BE-titles noemen zaden; FAQ met zadenbib-vragen.
- Sitemap neemt de vier BE-URL’s automatisch op met `<lastmod>` (mtime `steden.json`).

### Changed

- `Steden::validateJson` gebruikt de NL+BE-bbox (49.4–53.7 / 2.4–7.4), gelijk aan Deelplekken.
- `nearby()` beperkt tot hetzelfde land; schema `inLanguage` `nl-BE` op BE-stadspagina’s.

## [0.28.2] - 2026-10-31

### Changed

- Privacyverklaring: Belgische AVG/GBA-info (toezichthouder, klachtroute) en kort blok «Gebruik en recht»; teksten in ik-vorm.

## [0.28.1] - 2026-10-31

### Fixed

- Kaartmarkers voor aanbod op `/aanbod` en stadspagina’s: `L.divIcon` i.p.v. standaard Leaflet-icoon (unpkg `marker-icon.png`), zodat CSP `img-src` markers niet meer blokkeert na zoeken.

## [0.28.0] - 2026-10-31

### Added

- Site-brede `og:image` + `twitter:card` (bestaand logo `assets/icons/icon-512.png`, absolute URL via APP_URL).
- JSON-LD Organization op de home (naam «Gratis planten», url, logo) met `areaServed` NL én BE; zelfde areaServed op relevante CollectionPage/WebPage-schema’s.
- `<lastmod>` in `sitemap.xml` op basis van echte bestands-`mtime` / `updated_at` (niet «nu»).

### Changed

- Canonical en `og:url` altijd uit `APP_URL` (`URL::forceRootUrl`), nooit uit de request-host (voorkomt www-dubbele indexatie).
- Filter-URL’s (`?plant=`, `?plaats=` / `?type=` / `?provincie=`) canonicaliseren naar de kale pagina.
- Meta descriptions die te kort (<70) of te lang (>160) waren bijgewerkt (privacy, contact, help-mee, aanmelden, stektips, kennisbank, organisaties).

### Fixed

- `noindex` op `/account/*`; 301 van `/index.php` en `/index.php/*` naar `/` resp. het pad zonder `index.php`; geen canonical op foutpagina’s.
- Sessie-/XSRF-cookies alleen op account, beheer, feedback, CSRF-formulieren of bij bestaande sessiecookie — publieke GET’s (`/`, `/aanbod`, stadspagina’s) blijven zonder `Set-Cookie` (cachebaar).

## [0.27.3] - 2026-10-31

### Added

- 32 Belgische zadenbibs/grainothèques als deelplekken (`data/deelplekken.json`, type `zaadbibliotheek`, `country: BE`).
- `DeelplekkenSeeder` leest `country` en `visible` uit de JSON-rij (default NL / true).
- Stadspagina’s slaan JSON-rijen met `visible: false` over.
- Pest: NL-snapshot ongewijzigd, BE-country na seeden, verborgen rij niet op stadspagina.


## [0.27.2] - 2026-10-31

### Fixed

- Kaart `/aanbod` en `/deelplekken`: hoger kaartvak (360px mobiel, 480px desktop), `zoomSnap: 0.25`, minder padding, en contain-zoom (`getBoundsZoom(…, false)`) zodat heel NL+BE strak in beeld blijft (geen afsnijden; i.p.v. zoom 5 / cover).
- `public/.htaccess`: www→kaal en http→https voor `gratisplanten.nl` / `www` (vóór PHP; staging ongemoeid). Voorkomt dat een deploy handmatige prod-regels weghaalt.

## [0.27.1] - 2026-10-31

### Fixed

- Kaart op `/aanbod` en `/deelplekken`: beginview direct bij `L.map(…).fitBounds(NL+BE)`, zodat tiles en markers laden (regressie 0.27.0: `whenReady` vuurde niet zonder view).
- Zoeken (bijv. postcode `9000`): kaart zoomt rond het resultaat en niet verder uit dan NL+BE.

## [0.27.0] - 2026-10-31

### Added

- Werkgebied uitgebreid naar **heel België** (naast Nederland). Belgische postcodes 1000–9999 (4 cijfers) zijn geldig; Franstalige plaatsnamen worden overgenomen zoals de geocoder ze geeft (geen Franse sitevertaling).
- Landveld `country` (NL/BE) op accounts, deelplekken, kaartmarkers en geocode-cache; migratie zet bestaande rijen op NL. Formulieren krijgen landkeuze (default NL).
- Belgische postcodes naast NL `1234 AB`: validatie, genormaliseerde opslag en weergave per land.
- Locatiezoeken/geocoding: Nominatim met `countrycodes=nl,be` naast PDOK (NL).
- Pest: unit-tests postcode/land, migratietest `country`, feature/E2E met Belgische adressen (Gent 9000, Liège 4000, Namur 5000).

### Changed

- Kaart (aanbod + deelplekken): beginuitsnede via `fitBounds` zodat NL + heel België op desktop én mobiel in beeld zijn.
- Teksten/meta/SEO/privacy/deelplekken-H1: werkgebied «Nederland» → «Nederland en België» (geen Belgisch-juridische claims toegevoegd).

## [0.26.6] - 2026-10-31

### Removed

- Privacyverklaring: concept-banner («Concept – nog niet definitief») verwijderd.

## [0.26.5] - 2026-10-31

### Added

- Hoofdmenu-link **Dashboard** → `/beheer/overzicht` (Gate `see-admin-dashboard`), alleen bij `session('admin_ok')` of een geverifieerd account waarvan `users.email` in `stekjes.admin_dashboard_emails` staat (env `ADMIN_DASHBOARD_EMAILS`; leeg → fallback `admin_email`). Geen match op weergavenaam.
- Zelfde Gate geeft dat account toegang tot alle `/beheer`-routes zonder apart beheerwachtwoord; wachtwoord-login blijft fallback. GET `/beheer` redirect dan direct naar overzicht. Beheer-uitloggen wist alleen `admin_ok`, niet de account-sessie.
- Deploy (staging-cpanel, prod-hook, production) schrijft optioneel `ADMIN_DASHBOARD_EMAILS` naar `.env` (alleen als secret gezet, gemaskeerd); hook behoudt bestaande waarde bij lege upload.
- Beheer-gebruikers tabel: kolom **Beheertoegang** (ja/nee via `AdminDashboard::userMayAccess`, zonder e-mail tonen).

### Changed

- `AdminAuth` accepteert `admin_ok` óf Gate `see-admin-dashboard`.

## [0.26.3] - 2026-10-31

### Fixed

- Herhaalde stekjes→prod-import van dezelfde bron (nieuwe export, andere `exported_at`/package-sha) telt niets opnieuw: `import_id_maps` (bron-tabel + bron-id, voor `page_views` ook `date|path`) seedt de merge, zodat users/mail_log/geocode/page_views en overige tabellen `al_aanwezig` (of overgeslagen) worden i.p.v. opnieuw samengevoegd/toegevoegd. Idempotentie op bron-inhoud, niet op export-tijdstip. Bestaande prod-data blijft onaangeroerd (geen deletes/overschrijven).

### Changed

- `source_fingerprint` is gebaseerd op manifest table-hashes (+ files tar), zonder `exported_at`. Exact dezelfde package-sha blijft `already_imported`; een her-export met andere sha doorloopt de merge via maps zodat dry-run 0 toevoegen/optellen toont.

### Added

- Pest: twee imports met verschillende `exported_at` → tweede run alles `al_aanwezig`/overgeslagen, page_views-sum gelijk.

## [0.26.2] - 2026-10-31

### Fixed

- Samenvoeg-import herkent kopieën van de mislukte v0.24.12-run (die IDs behield en door MySQL `ALTER … AUTO_INCREMENT` al deels committe): zelfde id + dezelfde sleutelinhoud (`created_at` + tabel-specifieke sleutelvelden) → `al_aanwezig`, id→id mapping, geen verdubbeling. Zelfde id met andere inhoud blijft een echte prod-rij; bron krijgt een nieuw id.
- `page_views`: exacte id+date+path+count-kopie wordt niet opnieuw opgeteld; optellen alleen voor bronrijen die nog geen zo’n kopie zijn.

### Changed

- Response/workflow-log per tabel: extra teller `al_aanwezig` naast `prod_voor`/`bron`/`toegevoegd`/`samengevoegd`/`overgeslagen`/`prod_na`.

### Added

- Pest: gedeeltelijke eerdere import zonder verdubbeling; id-botsing behoudt prod; page_views-kopie zonder dubbele optelling; tweede run blijft `already_imported`.

## [0.26.1] - 2026-10-31

### Fixed

- Dataverhuis-import (`POST /deploy/import`): echte import faalde met HTTP 409 `PDOException` doordat dry-run alleen telde en de echte import `ALTER TABLE … AUTO_INCREMENT` *binnen* een MySQL-transactie deed (DDL = implicit commit → Laravel `commit()` faalt). Samenvoeg-import gebruikt nu nieuwe auto-increment IDs (geen ALTER in de transactie) en dry-run voert **exact dezelfde writes** uit in een rollback-transactie.
- Bij fout: veilige diagnose in JSON + `storage/logs` (SQLSTATE, driver-code, tabel, kolom; nooit waarden/e-mail/PII).

### Changed

- Import is een **samenvoeg-import** (geen replace): niets op prod wissen/truncaten/overschrijven. Records worden toegevoegd met **ID-remap** + FK-mapping. Zelfde e-mail (case-insensitive) → prod-account behouden, lege velden aanvullen, gerelateerde rijen aan prod-id koppelen. `geocode_cache`: bestaande `query_key` overslaan. `page_views`: counts **optellen** per date+path.
- Response/dry-run per tabel: `prod_voor`, `bron`, `toegevoegd`, `samengevoegd`, `overgeslagen`, `prod_na` (+ `sum_voor`/`sum_na` voor page_views). Herhaling met dezelfde package-sha → `already_imported` (geen dubbele writes/optellingen).

### Added

- Tabellen `import_runs` + `import_id_maps` voor idempotentie (package-sha + bron-fingerprint + oud→nieuw keys); migratie `2026_10_31_140000` (na evenementen/`0.26.0`).
- Export/merge omvat ook `aanbod_fotos`, `ervaringen`, `milestones_sent`, `evenementen`, `page_views` (niet: sessions/cache/jobs/migrations/import_*).
- Pest: samenvoegen met bestaande prod-data, duplicaat-e-mail, page_views optellen, tweede poging = `already_imported`, dry-run = zelfde stats zonder schrijven; 0.24.2-fixture; veilige diagnose.

## [0.26.0] - 2026-10-31

### Added

- PWA: web app manifest (`/manifest.webmanifest`, naam «Gratis planten», theme/background uit palet, iconen 192/512 + maskable, `start_url` `/`, `display` standalone, `lang` nl).
- Handgeschreven service worker (`public/sw.js`): precache app-shell met cacheversie uit `VERSION`, network-first voor HTML, cache-first voor gehashte Vite-assets; nooit account/berichten/admin, POST, `/cron`, `/deploy`, `/media` of `/media-uploads`; oude caches opruimen bij activate.
- Nederlandse offline-pagina (`public/offline.html`).
- Accountpagina: blok «Zet Gratis planten op je beginscherm» (iPhone Safari / Android Chrome) plus installatieknop via `beforeinstallprompt` — ik-vorm, geen pushmeldingen.
- Pest: manifest-route, layout-header/CSP (`worker-src`/`manifest-src`), account-installatieblok.

## [0.25.0] - 2026-10-31

### Added

- Versleutelde backups afgerond: `EncryptedBackupService` maakt DB-dump (mysqldump of PDO-fallback) + `storage/app/public` als AES-256-CBC (GPB1), met rolling retentie (`BACKUP_RETAIN_DAYS`, default 30).
- HTTP-endpoint `GET /cron/backup` (zelfde `X-Cron-Token` als `/cron`): backup draaien, `?list=1`, ciphertext downloaden (`?download=db|storage|<basename>`).
- Artisan `backup:decrypt` voor restore; workflow `backup.yml` (dagelijks) trekt staging+prod ciphertext en bewaart die 30 dagen als GitHub-artifact (off-site, zonder sleutel in logs).
- Deploy schrijft optioneel `BACKUP_ENCRYPTION_KEY` / `BACKUP_RETAIN_DAYS`; hook behoudt bestaande backup-sleutel als de upload leeg is (zelfde patroon als `APP_KEY`).
- Docs `docs/backups.md` (restore-procedure) + Pest-tests (encrypt/decrypt-roundtrip, retentie, endpoint-auth, path-traversal).
- Aanbodfoto’s: tot 3 JPEG/PNG/WebP per item (max. 8 MB), mime+decode-check, EXIF-oriëntatie, server-side herschrijven (GD of Imagick) zonder EXIF/GPS, resize/thumbnail, random namen buiten de webroot, rate-limit, media-route. Plantensoort optioneel als er een foto is. Foto’s op kaart/lijst met alt-tekst; wissen bij aanbod- of accountverwijdering (AVG); privacytekst bijgewerkt.
- Soortfoto’s op stektips-index en soortpagina’s: 48 self-hosted Wikimedia Commons-beelden met geverifieerde CC0/CC-BY/CC-BY-SA + zichtbare attribution (`data/soort-afbeeldingen.json`); neutrale SVG-fallback.
- Tests op unieke `<title>`-tags op kernroutes, soort- en stadspagina’s.
- Plantensoorten-catalogus: 337→309 zichtbaar (28 verborgen, records behouden); tag `voedselbos` (94) + API `?tag=voedselbos`; criteria in `docs/plantensoorten-selectie.md`.
- Doelgroep-landingspagina’s (niet in hoofdmenu/footer, wél in sitemap + SEO/OG/canonical/WebPage-schema): `/volkstuinen`, `/help-mee`, `/natuur`, `/verbinding` — gedeelde Blade-component `x-audience-page`, Nederlandse ik-vorm; titles/H1/CTA’s uit SEO-zoektermen + marketingadvies 31 okt.
- `/volkstuinen`: “Stekjes delen binnen je eigen volkstuin”; CTA “Zet het eerste stekje van jouw tuin online”; bestuur: QR-poster later (geen belofte dat die al bestaat); aanmelden via `/voor-organisaties/aanmelden` of contact.
- `/natuur`: “Meer groen, zonder één plant te kopen” rond inheemse/bijen-/vlinderplanten; CTA “Bied je snoeiafval aan als stek”.
- `/verbinding`: “Leer je buren kennen via een stekje”; CTA “Kijk wat je buren weggeven”.
- `/help-mee`: “Breng jij mensen graag bij elkaar?”; CTA “Meld je als verbinder: 2 uur per maand, stoppen kan altijd” via bestaand contact/feedback (geen eigen mailflow).
- Homepage-CTA “Ik help op een andere manier” linkt naar `/help-mee` (geen “binnenkort”-badge meer).
- Ervaringen delen: ingelogd lid plaatst korte tekst (max. 500), optionele foto via gedeelde `ImageProcessor` (jpeg/png/webp, max. 8 MB, finfo + decode-check, opnieuw encoden zonder EXIF/GPS, resize ~1600px), optionele koppeling soort/aanbod, plaatsnaam alleen gemeenteniveau. Status `pending` tot goedkeuring in `/beheer/ervaringen`. Publieke `/ervaringen` (noindex zolang leeg, niet in menu); homepage-blok achter `ERVARINGEN_HOME_BLOCK_ENABLED` (default uit). Lid kan eigen ervaring wissen; meegenomen in AVG-export en account-verwijdering. Privacytekst bijgewerkt.
- Overdracht afronden in gesprek (na wederzijds contact) + uitnodiging om ervaring te delen.
- Mijlpaalmail “eerste stekje” bij eerste aanbod of eerste afgeronde overdracht (Blade-template, ik-vorm). **Hard uit** via `MILESTONE_MAIL_ENABLED=false`: niets queue’en/versturen, alleen log `zou_versturen` zonder PII. Idempotent via `milestones_sent`. Badges op accountpagina (eerste stekje, 5 gedeeld, eerste ervaring) zonder punten/ranglijst.
- `/initiatieven` heeft een agenda 2026: evenementen (stekjesmarkt / plantenruilbeurs / ruildag / overig) met startdatum, optionele einddatum, plaats+provincie, organisator, externe link, bron/laatst gecontroleerd; komende items chronologisch per maand, filter op provincie/type, verlopen in inklapbaar *Geweest*, lege staat met link naar feedback; vaste ruilinitiatieven blijven als tweede sectie.
- Beheer: toevoegen/bewerken/verbergen van agenda-evenementen (geen verzonnen seed-data).
- SEO: title *Stekjesmarkt, plantenruilbeurs en ruilinitiatieven*, H1 *Plantenruilbeurzen, stekjesmarkten en initiatieven*, schema.org Event JSON-LD per komend evenement; `/initiatieven` blijft in de sitemap. Menu-label ongewijzigd.

### Changed

- `AGENTS.md` / `.env.example` / AVG-inventaris: backup-secrets en open punt (sleutel zetten) bijgewerkt.
- SEO-titels, H1’s en meta volgens keywordonderzoek (`docs/seo/doelgroep-titles-keywords.md` §2–3): home (“Gratis planten en stekjes … in je buurt”), stadspagina’s (“Gratis planten en stekjes in {Stad}”), soortpagina’s (“{Soort} stekken en gratis stekjes” / H1 “…: zo doe je het”, Geranium en Pannenkoekplant behouden), /deelplekken (plantenasiel vooraan), /invasieve-soorten (“Invasieve exoten” + echt aantal), /aanbod, /initiatieven en kennisbank-pijlers. Merk-suffix ` · Gratis planten` alleen als de title ≤60 tekens blijft (`SeoTitle`).
- Stadspagina’s tonen een blok “Plantenasiel in {Stad}” alleen als er in de data een plantenasiel mét die plaatsnaam staat (niets verzonnen); link naar `/deelplekken` gefilterd op stad + type.


## [0.24.12] - 2026-10-31

### Fixed

- Migratie: resolve-script draait via `bash` omdat /tmp op de oude server noexec is (exit 126).

## [0.24.11] - 2026-10-31

### Fixed

- `migrate-stekjes-to-prod.yml`: APP_DIR niet meer hard als sibling `stekjes-staging-app`. Optionele input `old_app_dir` (check op `artisan`); anders read-only SSH-autodetect via `scripts/resolve-old-staging-app-dir.sh` — eerst absoluut pad uit `DEPLOY_PATH/index.php` (`require …/vendor/autoload.php`, zoals `/home/…/gratisplanten-staging-app`), inclusief `__DIR__ . '/../…'`; anders precies één kandidaat onder siblings/`~/*` met artisan (nooit `app-prod`/`app-staging`). Logt gekozen APP_DIR + fingerprint VERSION/APP_URL-host.

## [0.24.10] - 2026-10-31

### Fixed

- Na release-swap blijven langlopende LiteSpeed/lsphp-processen soms de vorige release serveren (opcache/realpath via symlink `current`). Die oude release had nog `config:cache` met het oude `DEPLOY_TOKEN` → `POST /deploy/run` 403 na token-rotatie (footer toonde ook de oude versie). Hook doet nu na swap: touch van `~/.lsphp_restart.txt` (home via optionele config `home_dir`, anders `dirname(app_dir)`), `clearstatcache(true)` + `opcache_reset()` (best-effort), en wist `bootstrap/cache/config.php` + `routes.php`/`routes-*.php` in vorige releases (niet `packages.php`/`services.php`). Upload-script wacht kort op lsphp-recycle en retry’t HTTP 403 als “mogelijk stale proces” (5×, 30s).

## [0.24.9] - 2026-10-30

### Fixed

- `migrate-stekjes-to-prod.yml`: geen `environment: production` meer (env-secrets overschreven repo-SSH/DB met oude plain-PHP prod). Repo-level `DEPLOY_*` + optioneel `DB_HOST`/`DB_NAME`/`DB_USER`/`DB_PASS`; APP_DIR altijd sibling van `DEPLOY_PATH` (niet `STAGING_APP_DIR`/cPanel). Prod-auth via repo-secret `PROD_DEPLOY_TOKEN`, BASE_URL default `https://gratisplanten.nl`. Artisan-export leest oude app-`.env` (DB-secrets niet verplicht).

## [0.24.8] - 2026-10-30

### Fixed

- Staging-deploy faalde vóór upload: verify op `public/robots.txt` in de zip gebruikte regex `(^|/)public/robots.txt$`, maar `unzip -l` toont spaties vóór de naam (geen leading `/`) → false negative + harde fail. Nu check via `zipinfo -1` / `awk '{print $NF}'`, plus expliciete `zip … public/robots.txt` na het archiveren.

## [0.24.7] - 2026-10-30

### Fixed

- `robots.txt` landde niet in de docroot na `/deploy/run` (schrijf ging vermoedelijk naar release-`public/`). Nu build-time: `scripts/write-robots-txt.sh` (staging disallow-all, productie allow + `Sitemap: https://gratisplanten.nl/sitemap.xml`) → `public/robots.txt` in de zip; hook sync’t die naar de docroot. `/deploy/run` schrijft nog secundair naar de echte docroot via `SCRIPT_FILENAME`/`index.php` en faalt met 500 + message bij mislukte write/verify. Smoke checkt dat `/robots.txt` geen hosting-fallback (“To customize…”) is. Lege stray `public/` in de docroot wordt verwijderd.

## [0.24.6] - 2026-10-30

### Added

- Dataverhuis-tooling oude SSH-staging → prod: `php artisan stekjes:export-data` (JSON/zip + optionele `files.tar`, manifest met counts/sha256; geen sessions/cache/jobs/seed-deelplekken).
- Import: `stekjes:import-data` + token-endpoints `POST /deploy/import/init|chunk|import` (alleen bij `DEPLOY_IMPORT_ENABLED=true`, zelfde `DEPLOY_TOKEN`); migrate-first, schema-drift (alleen gemeenschappelijke kolommen, `dropped_columns`), weigert non-admin users tenzij `force`, admin-merge op e-mail+zelfde id, behoud PKs/password hashes, reset auto-increment; response alleen counts.
- Fallback `stekjes:export-from-mysqldump` + client `scripts/stekjes-import-upload.sh` (chunked, geen PII in logs).
- Handmatige workflow `migrate-stekjes-to-prod.yml` (environment `production`, `confirm=VERHUIS`, `dry_run`); SSH naar oude staging, export alleen op de runner (geen artifact), daarna prod-import. `deploy-staging.yml` blijft retired/disabled.

### Changed

- `AGENTS.md` / `.env.example`: secrets en stappen voor eenmalige VERHUIS gedocumenteerd.
- `deploy-prod-hook.yml`: `workflow_dispatch` input `import_enabled` → env `IMPORT_ENABLED` → `DEPLOY_IMPORT_ENABLED` in `.env` (geen handmatige prod-`.env`-edit; tag-pushes blijven `false`).
- Migrate dry-run logt fingerprint van oude staging: `VERSION` + `APP_URL`-host (geen PII) ter verificatie van repo-level `DB_*`/`DEPLOY_*`.

## [0.24.5] - 2026-10-30

### Fixed

- Pre-prod docroot: `DirectoryIndex index.php` in `public/.htaccess` zodat cPanel’s `index.html` niet wint van Laravel; deploy-hook verwijdert alleen de cPanel-placeholder `index.html` (“Domein gereserveerd” / niet uit `public/`), behoudt `.user.ini`/`php.ini`/`cgi-bin` en overschrijft een verse `robots.txt` niet.
- Hosting server-wide `robots.txt` schaduwde de Laravel-route: `POST /deploy/run` schrijft nu de env-aware app-output (staging disallow-all, productie allow + sitemap) als statisch `robots.txt` in de docroot.
- `deploy-hook-upload.sh`: retry met backoff (5×, 5s/10s/…) op `POST /deploy/run` bij 404/5xx/connectie na release-swap (opcache/fs-timing).

## [0.24.4] - 2026-10-30

### Added

- HTTPS deploy-hook voor cPanel noshell (geen `:2083`/UAPI): `deploy/hook/deploy-hook.php` + `lib.php`, config buiten docroot (`~/.deploy/<env>.php` met token-hash), chunked upload (5 MiB + sha256), release-swap met behoud van `storage/` en `.env`, daarna `POST /deploy/run` + smoke.
- `scripts/deploy-hook-upload.sh` (artefact-zip, `.env` via `dotenv-quote.sh`, Bearer-upload, migrate, smoke; duidelijke `::error::` + INSTALL-stappen bij hook-404).
- `scripts/make-deploy-hook-config.sh` (random token → `gh secret set DEPLOY_HOOK_TOKEN`, print alleen config met hash).
- Workflow `deploy-prod-hook.yml` (tags `v*.*.*` / `workflow_dispatch`, environment `production`, secrets `PROD_*`); draait niet op merges naar staging.
- `deploy/hook/INSTALL.md` (eenmalige cPanel File Manager-stappen) + Pest/self-test voor auth, chunks/checksums en storage-behoud.

### Changed

- `deploy-staging-cpanel.yml` gebruikt alleen HTTPS-hook (geen force-push `deploy-staging`, geen UAPI-retries). Branch `deploy-staging` blijft bestaan maar wordt niet meer aangestuurd.
- Docs (`AGENTS.md`, `README`, `docs/INSTALL.md`, `CONTRIBUTING`): secretnamen en flow bijgewerkt; `CPANEL_*` legacy.

## [0.24.3] - 2026-10-30

### Added

- Staging-deploy via cPanel Git Version Control + UAPI (workflow `deploy-staging-cpanel.yml`): build `vendor` + `public/build`, force-push naar branch `deploy-staging` met gegenereerde `.cpanel.yml` (niet op `staging`/`master`), `VersionControl::update`/`VersionControlDeployment`, `.env` via Fileman, `POST /deploy/run` (Bearer `DEPLOY_TOKEN`, hash_equals, rate limit, alleen staging of `DEPLOY_ENDPOINT_ENABLED`), smoke (200/noindex/versie).
- `scripts/cpanel-deploy.sh` (handmatig / vaste machine bij Imunify-blokkade op `:2083`) met retries/backoff en duidelijke fout bij 403/non-JSON; `scripts/cpanel-deploy-staging.sh` voor cPanel deploy-tasks (app buiten docroot, `public/` → docroot, behoud `.env`/storage/uploads).
- 301 van `gratisstekjes.nl` / `www.gratisstekjes.nl` → `https://gratisplanten.nl` (pad+query), middleware + `.htaccess`; uit op staging/local/testing.
- `AGENTS.md` met cPanel-instellingen en GitHub secretnamen. Pest voor deploy-endpoint en canonical-host.

### Changed

- Oude SSH `deploy-staging.yml` retired: alleen `workflow_dispatch` + `ALLOW_LEGACY_SSH_STAGING=1` (anders hard fail). Environment `staging` deelt nu gratisplanten-DB/URL — actieve route is `deploy-staging-cpanel.yml`.
- cPanel-secrets: exact `CPANEL_HOST`/`USER`/`API_TOKEN`, `DEPLOY_TOKEN`, `STAGING_BASE_URL`, `STAGING_DB_*`; repo `SITE_NAME`/`SMTP_*`/`CRON_TOKEN`/`ADMIN_PASSWORD`. Geen `APP_KEY`-secret. Serverpaden vast in workflow/script. Noshell: `POST /deploy/run` is leidend voor migrate/cache.

## [0.24.2] - 2026-10-30

### Changed

- Feedbackknop: zachte bounce-animatie (2–3× bij laden, hoogstens één herhaling na ~20s, daarna stil; uit bij `prefers-reduced-motion`); tip/speech-bubble op hover en toetsenbordfocus (“Gratis planten is nog in opbouw…”) met `aria-describedby`; op touch één keer per sessie ~5s zichtbaar (sessionStorage, wegklikbaar), safe-area en geen horizontale scroll op 390px.
- Feedbackformulier: kalmere card-layout (label, spacing, primair + Terug); copy zonder “geen mail / geen tracking”. Privacy-regel over feedback eveneens zonder die formulering; overige privacy-tekst ongewijzigd.
- Beheer `/beheer/feedback`: alleen kaarten op alle schermbreedtes (geen tabel/kolommen); meta (datum Europe/Amsterdam + pad), leesbare tekst, statusbadge nieuw/gelezen, “Markeer gelezen”; ongelezen visueel duidelijker; max. leesbreedte op desktop.

### Added

- Pest: formulier zonder “tracking”; beheer zonder `<table>`; knop met tip/`aria-describedby`.

## [0.24.1] - 2026-10-30

### Fixed

- Beheer-feedback op smal scherm (`<640px`): items als kaarten (datum + pad op één regel, volle tekst met normale wrapping, status + “Markeer gelezen” onderaan) i.p.v. een geperste tabelkolom; vanaf 640px blijft de tabel.

## [0.24.0] - 2026-10-30

### Added

- Feedback voor ingelogde leden: zwevende knop (rechtsonder, safe-area, toetsenbordtoegankelijk) op publieke en accountpagina’s (niet voor gasten, niet op `/beheer`); formulier op `/feedback` (werkt zonder JS) met textarea, verborgen `page_path`, CSRF + honeypot, rate-limit 5/uur/lid. Succesmelding: “Dank je, ik lees alles zelf.” Geen mail, geen tracking, geen extra cookies.
- Tabel `feedback` (`user_id` nullable FK `nullOnDelete`, `page_path`, encrypted `body` zoals berichten, `read_at`, timestamps).
- Beheer `/beheer/feedback` (admin-auth, noindex): nieuwste eerst, datum Europe/Amsterdam, pad + ontsleutelde tekst, zonder naam/e-mail; markeer gelezen. Link vanaf beheer-overzicht.
- Statistieken-KPI “Feedback” (totaal + ongelezen, sparkline, link naar `/beheer/feedback`).
- Privacy: korte regel over feedback; bij accountwissen blijft feedback geanonimiseerd.
- Pest: gast ziet geen knop / kan niet posten; lid kan indienen (body encrypted in DB); rate-limit; admin toont plaintext; gast redirect van beheer; dashboard toont count.

## [0.23.3] - 2026-10-30

### Fixed

- Beheer-statistieken KPI-grid: `align-items: start` zodat een opengeklapte kaart buren niet meerekkt; op smal scherm (`≤719px`) neemt een open kaart de volle rij.
- Overzichtsgrafiek x-as: labels met minimale tussenruimte; laatste datum blijft, overlappende voorganger valt weg.

## [0.23.2] - 2026-10-30

### Changed

- Beheer-statistieken (`/beheer/statistieken`) visueler: KPI-kaarten met groot cijfer + inline-SVG sparkline, uitklapbare SVG-charts (`<details>`), overzichtsgrafiek (aanmeldingen + bezoekers, 30 dagen) standaard open; donuts voor bevestigd/onbevestigd en leden-met-aanbod; horizontale staven voor top pagina’s. Geen externe chart-libs/CDN/JS. Tabellen geminimaliseerd (per-dag pageviews alleen in ingeklapte sectie).
- Lidmetrics: **Leden** (`users` count) en **Leden die iets aangeboden hebben** (`COUNT(DISTINCT aanbod.user_id)` — ooit ≥1 listing, elke status). Geen uitdelers/ophalers-split, geen ophaalmeting.
- Site-copy: één accounttype — homepage Doe-mee, registreren, hoe-werkt-het en over spreken niet meer van aparte uitdeler-/ophaler-accounts of rolkeuze bij registratie. Listing-type uitdelen/ophalen blijft (wat je plaatst), geen accountrol.

### Added

- Pest: statistieken renderen met SVG-charts (admin), lege data zonder fouten, guest redirect; homepage zonder `rol=`-links.

## [0.23.1] - 2026-10-30

### Changed

- Beheer-statistieken (`/beheer/statistieken`) opnieuw vormgegeven in huisstyle: KPI-kaarten in responsive grid (incl. bezoekers vandaag), CSS-staafdiagrammen voor aanmeldingen (30 dagen) en pageviews (14 dagen), zebra-tabellen met uitgelijnde aantallen, collapsible per-dag-breakdown, mobile-first (2 kolommen op smal scherm, tabellen scrollen in eigen container). Geen externe chart-libs/CDN/JS. Auth, noindex en privacy (alleen aggregaten) ongewijzigd.

## [0.23.0] - 2026-10-30

### Added

- Beheer-statistiekenpagina `/beheer/statistieken` (zelfde admin-sessie als `/beheer`): aggregaten voor aanmeldingen (totaal + per dag, 30 dagen met CSS-balken), bevestigd/onbevestigd, uitdelers vs ophalers (uitdeler = ≥1 aanbod; anders ophaler/alleen-account), aanbiedingen (totaal + actief), berichten, en pageviews. Alleen aggregaten — geen namen of e-mailadressen. noindex (meta + `X-Robots-Tag`); niet in sitemap; link vanaf beheer-overzicht.
- Privacy-vriendelijke paginateller: tabel `page_views` (`date`, `path`, `count`, unique date+path), middleware op GET HTML 200 voor publieke webroutes. Geen cookies/sessie/IP/UA/querystring; pad genormaliseerd en begrensd; bot-UA en `/beheer*`, `/account*`, assets, robots/sitemap uitgesloten. DB-fouten worden gelogd zonder de pagina te breken.
- Pest-tests voor admin-auth, aggregaten zonder PII, teller-increment, uitsluitingen, bot-UA en geen Set-Cookie door de teller.

## [0.22.3] - 2026-10-29

### Added

- `mail_log`-tabel + model: na elke SafeMail-verzendpoging een regel (`type`, `ok`/`fail`, korte `safeSummary`-fout, optioneel `user_id`). Geen e-mailadres of andere persoonsgegevens.
- Beheer: per gebruiker bevestigd ja/nee, laatste mailstatus (type/ok-fout/tijdstip Europe/Amsterdam) en knop “Bevestigingsmail opnieuw sturen” (POST+CSRF, admin, rate limit).
- Cron purge van `mail_log` ouder dan 90 dagen (AVG-retentie).
- Pest-regressie: dotenv-quote rondtrip voor waarde met `#` (`QUOTE_TEST_VALUE=voor#na`).

### Changed

- E-mailverificatie geldig 24 uur (`auth.verification.expire` 60 → 1440); bevestigingsmail noemt die geldigheid.
- Deploy `.env`-schrijven (`scripts/dotenv-quote.sh`): double-quoted waarden met escape van `\`, `"` en `$` (i.p.v. single quotes), zodat `#`/spaties/`=`/`'` in secrets (o.a. `MAIL_PASSWORD`) correct blijven.

### Fixed

- SMTP-fouten na registratie blijven zichtbaar via `mail_log` / beheer (niet alleen `laravel.log`).

## [0.22.2] - 2026-10-29

### Fixed

- `/account/aanbod`: empty-check via `count()` (array- en Collection-veilig); Blade-syntax blijft zonder aan-tekst geplakte `@endif` (regreszie van staging-log 17:34).
- `/organisaties/{slug}`: controller geeft altijd een Support Collection; view gebruikt `count($deelplekken)` i.p.v. `isNotEmpty()` (voorkomt 500 bij kale array, staging-log 18:09).
- Zelfde Collection/array-veilige `count()`-checks in inbox- en beheer-views; mailtemplate expiry zonder aan woord geplakte `@if`.

### Added

- CI + Pest: `php artisan view:cache` compileert alle Blade-views (syntaxfouten falen in CI).
- Feature-tests: `/account/aanbod` met/zonder aanbod; organisatiepagina met/zonder deelplekken.

## [0.22.1] - 2026-10-29

### Changed

- Plantensoort-zoekranking: exacte naam → naam begint-met → synoniem/Latijn begint-met → bevat (bijv. `monst` zet Monstera vóór Apenmaskerplant).
- Autocomplete: bij openen geen optie gemarkeerd; eerste ArrowDown markeert de eerste; Enter zonder markering laat vrije invoer staan.
- Synoniem-treffer toont het synoniem in de suggestie (`match`-veld in `/api/plantensoorten`).
- Sitetekst in ik-vorm (o.a. `/account/bevestiging-nodig`: “Ik heb je … gestuurd”); test faalt op zichtbaar “We hebben” / “wij” in views.

## [0.22.0] - 2026-10-29

### Added

- Autocomplete voor plantensoort bij stekje aanbieden: catalogus `data/plantensoorten.json` (48 stektips + gangbare NL tuin-/kamer-/moestuinplanten), JSON-zoekendpoint `/api/plantensoorten` (named rate limit 60/min per IP), toegankelijke combobox (WAI-ARIA), optionele koppeling `aanbod.plantensoort_id` (suggestie of exacte server-side match op naam/synoniem/Latijn; vrije invoer blijft mogelijk). Vite-JS + fetch naar eigen domein (CSP `connect-src 'self'`; geen externe scripts behalve bestaande unpkg-toelating).
- Pest-tests voor endpoint, koppeling, vrije invoer, invasieve check, rate limit en CSP-compatibiliteit.

### Changed

- Aanbodformulier: plantensoort-veld met progressive enhancement (zonder JS gewoon tekstveld); invasieve-soortencheck dekt gekozen suggesties, synoniemen, Latijnse namen en vrije invoer.

## [0.21.0] - 2026-10-29

### Added

- AVG-inventaris (`docs/avg-inventaris.md`) op basis van code/migraties/config, met gaten gemarkeerd.
- Security-headers middleware: HTTPS-afdwingen op staging/productie, HSTS (≥1 jaar + includeSubDomains), CSP, X-Content-Type-Options, Referrer-Policy, X-Frame-Options, Permissions-Policy; sessiecookies secure+httponly+samesite.
- Versleutelde opslag (Laravel encrypted casts) voor berichtinhoud, telefoon, deelplek-contact-e-mail en meldingsreden; e-mail blijft plaintext (login/uniek) — gemotiveerd in inventaris.
- Log-processor `MaskPersonalDataProcessor` maskeert e-mail/IP in logs.
- Artisan `backup:database-encrypted` + `docs/backups.md` (server-cron/off-site opslag blijft open punt).
- Rate-limit op aanbod plaatsen; throttle op wachtwoord-reset-POST.

### Changed

- Privacyverklaring sluit aan op inventaris (gegevens, grondslag, cookies, derden, rechten met links naar export/wissen); JP Web Creation + KvK/btw + concept-banner; ik-vorm. Geen privéadres/telefoon op de site (in lijn met 0.20.3).
- Account wissen ruimt ook password-reset-tokens en sessies op; export bevat `fotos[]` (leeg zolang geen upload) en ontsleutelde berichten via Eloquent.
- Deelplek-aanmelding slaat geen straatadres op (alleen postcode-4 + plaats; coords afgerond).

## [0.20.3] - 2026-10-29

### Changed

- Privéadres (Bernadottelaan 273, 2037 GR Haarlem) en telefoon (06 21 22 88 84 / tel:+316…) verwijderd van privacy en overal elders; KvK 90397320, btw NL004813310B95, JP Web Creation en `info@gratisplanten.nl` blijven.
- Footer toont KvK en btw (zichtbaar op homepage en overige pagina’s).

### Added

- Pest-test scant views/content-JSON/config op Bernadottelaan en privételefoon-schrijfwijzen; HTTP-test checkt `/` en `/privacy`.

## [0.20.2] - 2026-10-29

### Fixed

- Permacultuur-pillarkaart op `/stektips` (hub `/stektips/artikel/permacultuur-gilde-voedselbos`); test dwingt alle vijf pijlers af.

### Changed

- Snoeikalender op pijler Snoeien: twaalf maandregels i.p.v. zes groepen.

## [0.20.1] - 2026-10-29

### Added

- Contactpagina `/contact` + footerlink; sitemap en config `site.contact_email` (default `info@gratisplanten.nl`).

### Changed

- Privacy: verwerkingsverantwoordelijke met openbare JP Web Creation-gegevens (adres, KvK, btw, telefoon) van jpwebcreation.nl; concept-banner zonder placeholders; sitecontact overal `info@gratisplanten.nl` (geen `info@jpwebcreation.nl` in views); mail-from default idem.


## [0.20.0] - 2026-10-29

### Added

- SEO-pijlers op `/stektips`: Stekken, Snoeien (+ snoeikalender), Natuurlijk bewortelen, Permacultuur, Vermeerderen overig — afgestemd op `docs/seo/stektips-keywords.md`.
- Top-pagina’s: hortensia/vlinderstruik/lavendel/olijfboom/rozen/vijg snoeien (+ stekken waar geen soortpagina); pijlers stekken & snoeien; monstera stekken in water; stekpoeder↔wilgenwater via pijler Natuurlijk bewortelen.
- Verplichte interne links: snoei→stek, stek→wilgenwater + `/aanbod?plant=X`; feature-test `KennisbankSeoLinksTest`.
- Aanbod: query `plant` filtert op aanbodtekst (server-side + API); `q` blijft postcode/plaats.

### Changed

- Kennisbank-categorieën hernoemd naar de vijf pijlers; bestaande artikelslugs ongewijzigd (geen breaking redirects).
- Soortpagina’s hortensia/lavendel/monstera/vijg dienen als stekpagina (geen dubbele content).
- Kennisbank-artikelen in ik-vorm (geen we/wij/ons/onze); test dekt `data/kennisbank/*.json`, `soorten/*.json` en `data/stektips.json`.

## [0.19.1] - 2026-10-29

### Changed

- Privacy (`/privacy`): volledige concept-AVG-verklaring op basis van wat de app doet (accounts, aanbod, berichten, organisatie-aanmeldingen, sessies/rate-limits, geocode-cache, SMTP/Hoasted, retentie/cron, export/wissen); zichtbaar gemarkeerd als **Concept – nog niet definitief**; KvK/adres als `[in te vullen door Joris]`.
- Over (`/over`): wie (Joris), waarom (delen i.p.v. weggooien/kopen), hoe het werkt, gratis en zonder reclame.
- Initiatieven (`/initiatieven`): feitelijke korte beschrijvingen i.p.v. “Volgt binnenkort” (o.a. Stekjesroute, Velt, Zadenbibliotheek, Voedsel uit het Bos, Netwerk Voedselbosbouw, Permacultuur Nederland, Eetbaargoed).
- Feature-test faalt als “Volgt binnenkort” nog in views/data/soorten staat (inclusief stektips-data); lege stektip-rijen worden verborgen i.p.v. die placeholder.
- Privacy, over en initiatieven in strikte ik-vorm (geen we/wij/ons/onze); test controleert dat op die drie pagina’s.

## [0.19.0] - 2026-10-29

### Added

- Kennisbank op `/stektips`: 11 artikelen (JSON in `data/kennisbank/*.json`) over stekmethoden, timing, wortelbevordering, snoeien en permacultuur — elk met ≥1 geverifieerde bron-URL.
- Artikelpagina’s op `/stektips/artikel/{slug}` (padsegment `artikel` voorkomt botsing met soort-slugs; zie `docs/kennisbank-urls.md`).
- Overzicht `/stektips` met server-side zoeken en filters (categorie, seizoen, maand, binnen/buiten, soort); 48 soortpagina’s blijven op `/stektips/{slug}` en zijn filterbaar.
- Breadcrumbs, schema.org Article/HowTo JSON-LD, blok “Gerelateerde artikelen” (ook op soortpagina’s); stekpoeder verwijst naar wilgenwater als duurzamer alternatief.
- Sitemap uitgebreid met kennisbank-URL’s; tests voor filter/zoek/artikel/related/bronnen.

## [0.18.0] - 2026-10-29

### Added

- Stektip-velden gevuld voor alle 48 soorten (geen lege tipvelden / geen “Volgt binnenkort” meer op soortpagina’s); per soort ≥1 geverifieerde bron (o.a. RHS, WUR, Vlaco).
- Unit-test `StektipsCompletenessTest`: faalt bij lege tipvelden, placeholdertekst of ontbrekende bron-URL; controleert sync `soorten/*.json` ↔ `data/stektips.json`.

### Changed

- Route-audit: monstera toont nu Bronnen (gevuld); Ervaringen blijven verborgen zolang leeg.

## [0.17.2] - 2026-10-29

### Added

- Route-audit feature test: alle publieke routes + soort-/stad-/organisatiepagina’s (leeg) en account/beheer (gevuld via `DemoSeeder`) moeten HTTP-status onder 500 blijven; inclusief `/organisaties/{slug}` onder `config:cache` + `route:cache` met `APP_DEBUG=false`.
- `AanbodFactory` + `DemoSeeder` voor lokale gevulde audits (gebruikers, aanbod, berichten).
- Auditrapport `docs/audit-2026-10-29.md` + helper-scripts `scripts/audit-crawl.php` en `scripts/audit-mobile.mjs`.

### Changed

- Stektips: “Joris' eigen proef” linkt naar `/stektips/herfstolijfwilg`; Bronnen gevuld vanuit `nu-te-stekken` waar beschikbaar; lege Ervaringen/Bronnen-rijen worden verborgen i.p.v. “Volgt binnenkort”.
- Vriendelijkere empty states voor zoeken zonder treffers, mijn aanbod, inbox en beheer-lijsten.
- Mobiel: min. 44px touch targets op knoppen/nav; tabellen scrollen horizontaal i.p.v. layout te breken; overflow-x op body begrensd.
- `DatabaseSeeder` seeded alleen nog verplichte deelplekken (demo-data via `DemoSeeder`).

### Fixed

- Route-audit: `/beheer` zonder `ADMIN_PASSWORD` is bewust HTTP 503 — test verwacht dat expliciet i.p.v. generiek <500 (CI faalde daarop).

## [0.17.1] - 2026-10-29

### Fixed

- `/organisaties/{slug}` gaf HTTP 500 als een organisatie geen `deelplek_slugs` had (o.a. Velt): de view riep `isNotEmpty()` aan op een lege PHP-array i.p.v. een Collection. Controller geeft nu altijd een Collection; feature-test dekt alle slugs met `config:cache` + `route:cache` en `APP_DEBUG=false`.

## [0.17.0] - 2026-10-29

### Added

- Uitnodiging voor organisaties: publieke pagina `/voor-organisaties`, aanmeldformulier (honeypot + rate limit + PDOK-geocoding), pending → admin goedkeuren/afwijzen; pas na goedkeuring zichtbaar op `/deelplekken` en stadspagina’s.
- Bevestigingsmail aan de aanmelder + admin-melding via SafeMail (SMTP); geen mail naar derden buiten de aanmelder.
- Organisatiepagina’s (`/organisaties`, `/organisaties/{slug}`) met korte feitelijke tekst en bronlink; koppeling naar deelplekken waar van toepassing.
- `docs/uitnodigingen.md`: contactpunten + concept-uitnodigingstekst — **alleen voorbereiding, niets versturen**.
- Deelplek-types `voedselbos` en `tuinvereniging`; footer- en deelplekken-links naar voor organisaties.

## [0.16.0] - 2026-10-29

### Added

- Stektips uitgebreid met ~32 sier- en kamerplanten (o.a. monstera, pothos, sanseveria, pilea, vetplanten, geranium, fuchsia, hortensia, lavendel); licht/water, SEO-titel, verwante soorten, link naar aanbod.
- Feature tests: elke soortpagina 200 + sitemap; geen EU-Unielijst-soorten in stektips (via `InvasieveSoorten` / `data/niet-aanbieden.json`).

## [0.15.4] - 2026-10-29

### Added

- Eigen aanbod verwijderen vanaf `/account/aanbod` (knop **Verwijderen**, CSRF + `confirm('Weet je het zeker?')`, flash “Aanbod verwijderd.”). Verwijderde items verdwijnen uit zoek-API, kaart en stadspagina’s.

## [0.15.3] - 2026-10-29

### Fixed

- Transactionele account-mails (registratie/bevestiging, reset, e-mailwijziging) gaan via `SafeMail` na de HTTP-response (`app()->terminating`), niet via de database-queue — geen wachten op SMTP en geen afhankelijkheid van cron.
- `cron.yml` pingt staging én productie elk apart, elke 15 minuten (was 1×/dag met fallback die staging overslaat).


## [0.15.2] - 2026-10-29

### Fixed

- Deelplekken worden bij staging- en productie-deploy idempotent geladen (`db:seed --class=DeelplekkenSeeder --force` na migrate), zodat `/deelplekken` niet leeg blijft na een verse deploy.

## [0.15.1] - 2026-10-29

### Fixed

- `/account/aanbod` gaf HTTP 500: Blade liet `@endif` plakken aan `verborgen` zonder woordgrens, waardoor de template niet compileerde.
- Aanbod plaatsen via `POST /account/aanbod/nieuw` (`account.aanbod.store`); oude `POST /account/aanbod` blijft werken.

## [0.15.0] - 2026-10-29

### Added

- SEO-stadspagina’s **Gratis planten in [stad]** (`/gratis-planten/{slug}`) voor ~40 grootste gemeenten, plus overzicht `/gratis-planten` per provincie.
- Brondata in `data/steden.json` (CI-validatie); per stad unieke intro, actueel aanbod binnen straal, kaartuitsnede, deelplekken in/bij de stad (uit `data/deelplekken.json`), nabije steden, FAQ + FAQPage-schema en canonical.
- Sitemap-, footer- en homepage-link (“Gratis planten in jouw stad”).


## [0.14.1] - 2026-10-29

### Fixed

- E-mailwijziging: bevestigingsmail gaat naar het nieuwe/pending adres (`Notification::route`), niet naar het oude via `$user->notify()`.
- Accountmails (bevestiging, reset, e-mailwijziging, melding oud adres) staan op de database-queue (`ShouldQueue`); cron verwerkt `queue:work` al elke minuut.
- Data-export en site lezen versie uit het `VERSION`-bestand (geen hardcoded `config/site.php`-string meer).

## [0.14.0] - 2026-10-29

### Added

- Landelijk overzicht **deelplekken** (`/deelplekken`): plantenasiels, plantenbiebs, ruilkasten, stekjesruilpunten en zaadbibliotheken, met filter op type/provincie/plaats, bronlink per plek en markers (ruit-icoon) op de aanbodkaart.
- Brondata in `data/deelplekken.json` (CI-validatie) + migratie/seeder `deelplekken`.
- Sitemap, navigatie, footer en homepage-link; SEO-title/description over plantenasiel/plantenbieb/ruilkast bij jou in de buurt.

## [0.13.5] - 2026-10-29

### Added

- Controle op invasieve Unielijst-soorten bij aanbod plaatsen en wijzigen (server-side; optionele client-side tip tijdens typen).
- Uitlegpagina `/invasieve-soorten` met de 47 NVWA terrestrische + water-/oeverplanten uit `data/niet-aanbieden.json`, in sitemap en footer.
- Aanbod wijzigen (eigen items) met dezelfde validatie als plaatsen.

### Changed

- Homepage “Veilig delen”: link naar de lijst i.p.v. “Lijst binnenkort”.
- VERSION **0.13.5**.

## [0.13.4] - 2026-10-29

### Fixed

- Mail opnieuw versturen (bevestiging, wachtwoord-vergeten, e-mailwijziging): max 1 per 60 s en 5 per uur per adres én per IP, met NL-wachttijdmelding en e-mailveld blijft gevuld.
- Accountmails: Nederlandse subcopy/footer; actielink één keer met `word-break: break-all` (geen dubbele URL meer).

## [0.13.3] - 2026-10-29

### Fixed

- Deploy leest `.env`-waarden via `dotenv_env_get` (strip quotes), zodat legacy-reset niet meer faalt op `APP_ENV='staging'`.
- Duidelijke foutmelding als de APP_ENV-check faalt.

## [0.13.2] - 2026-10-29

### Fixed

- Deploy schrijft `.env`-secrets als single-quoted dotenv-waarden (`scripts/dotenv-quote.sh`), zodat `#`/`!`/`$`/spaties in o.a. `MAIL_PASSWORD` niet meer worden afgekapt door phpdotenv (SMTP 535).
- Na `.env`-schrijven: `config:clear` vóór `config:cache`.

## [0.13.1] - 2026-10-29

### Fixed

- Registratie crasht niet meer (500) als SMTP faalt: account blijft bestaan, NL-waarschuwing + resend.
- Opnieuw registreren / resend voor onbevestigde accounts (zelfde wachtwoord) stuurt opnieuw een bevestigingsmail.
- Deploy schrijft `MAIL_SCHEME` (Laravel 12; `smtps`/`smtp`) i.p.v. genegeerde `MAIL_ENCRYPTION`; `MAIL_FROM` valt terug op `SMTP_USER` (Hoasted).
- Registratievalidatie toont alle fouten tegelijk.
- Gestylede Nederlandse foutpagina’s: 404, 419, 429, 500.
- Cron verwerkt database-queue (`queue:work --stop-when-empty`).
- Workflow `staging-tail-exceptions` (handmatig, geredigeerde ERROR-regels).

## [0.13.0] - 2026-10-29

### Added

- Wachtwoord vergeten / reset (Nederlandse mail, geen e-mailenumeratie).
- Wachtwoord wijzigen (huidig wachtwoord vereist; andere sessies uitloggen).
- E-mailadres wijzigen met herbevestiging: nieuw adres pas actief na link; melding naar oud adres.
- “Onthoud mij” bij inloggen.
- Nederlandse framework-vertalingen (`lang/nl`: auth, passwords, validation, pagination); `APP_LOCALE` default `nl`.
- Throttle-meldingen met wachttijd (login, registratie, wachtwoordreset, verificatie opnieuw).
- Mijn account-hub met overzicht van alle accountinstellingen.

### Changed

- Account verwijderen: wachtwoordbevestiging i.p.v. het woord “verwijder”.
- Niet-bevestigde login → duidelijk bevestigingsscherm met resend-knop.
- VERSION **0.13.0**.

## [0.12.0] - 2026-10-29

### Changed

- Zichtbare naam **Partners** → **Initiatieven** (nav, homepage, pagina, footer, kaartlegenda, meta/OG, structured data, sitemap).
- URL `/initiatieven` (canonical/sitemap); `/partners` en `/partners/*` geven **301** naar het `/initiatieven`-equivalent.
- Teksten neutraal: initiatieven waar we naar linken, geen officiële partnerschappen. Icoon `initiatief` (alias `partner` blijft).
- Kaarttype-label `partner` → zichtbaar **Initiatief**; beheerheading **Kaartmarkers**.

## [0.11.2] - 2026-10-29

### Fixed

- Menu-knop: `.nav-toggle` uit de icons `display:inline-flex`-groep gehaald zodat `@media (min-width:1200px){display:none}` niet meer overschreven wordt.
- Warn-card / safety: wit (`#FFFFFF`) met oranje linkerrand `4px #E8833A`, ink-tekst; peach `#fff1e4` verwijderd.

## [0.11.1] - 2026-10-29

### Fixed

- Header: `white-space: nowrap` op logo/nav/CTA; nav-iconen alleen in hamburgermenu; breakpoint volle nav **1200px** (Menu-knop niet parallel zichtbaar).
- `.page-title`: witte tekst op bosgroen (specifieker dan `.section h1`) — o.a. `/stijlgids` weer leesbaar.
- Waarschuwingsblok “Veilig delen”: mint/oranje-tint `#fff1e4`, ink-tekst, oranje icoon; peach/rood-bruine resten opgeruimd.

## [0.11.0] - 2026-10-29

### Added

- Hero-foto (Pexels, Anna Avilova) als WebP 640/1280/1920 met `srcset`/`sizes`.
- Iconenset: Lucide (ISC) + eigen planticonen; Blade-component `<x-icon name="…" />`.
- Interne `/stijlgids` (noindex, niet in nav/sitemap) met kleuren- en iconenoverzicht.
- `docs/LICENSE-LUCIDE.md`; licenties bijgewerkt in `docs/afbeeldingen-licenties.md`.

### Changed

- Palet: bosgroen `#1F4D2B`, mint `#E6F2E1`, oranje `#E8833A` (CTA’s met donkere tekst voor AA).
- Teal/peach/coral verwijderd uit tokens, component-CSS, SVG’s en theme-kleuren.
- Contrasttests afgestemd op het nieuwe palet; VERSION **0.11.0**.

## [0.10.0] - 2026-10-29

### Added

- Design documentatie: `docs/design-stijl.md` (palet, fonts, sectie-/knop-/kaartpatronen) en `docs/afbeeldingen-licenties.md`.
- Self-hosted webfonts **Passion One** + **Titillium Web** (OFL) onder `public/fonts/`.
- Eigen SVG-illustraties: hero-achtergrond, golfscheiders, stekje-icoon.

### Changed

- Visuele stijl naar meerbomen.nu-achtig ritme: teal/coral/peach, witte rustvlakken, pill-knoppen, display-koppen, full-bleed hero, genummerde stappen, afwisselende sectievlakken — zonder hun logo/teksten/foto’s.
- Layout en bestaande Blade-pagina’s (home, privacy, auth, account + contentpagina’s) bijgewerkt; Google Fonts CDN verwijderd.
- Theme/PWA-kleuren en contrasttests afgestemd op nieuwe tokens (WCAG AA).

## [0.9.1] - 2026-10-29

### Fixed

- Deploy schrijft `ADMIN_PASSWORD` naar `.env` (via `env:`, zelfde patroon als `CRON_TOKEN`; waarde niet gelogd).
- Beheerlogin `POST /beheer` rate-limited (`throttle:5,1`).

## [0.9.0] - 2026-10-29

### Added

- SEO-content: `/hoe-werkt-het`, `/hulpmiddelen`, `/over`, `/doe-mee` → registreren.
- Stektips-index + 16 soortpagina’s uit `data/stektips.json`; component-CSS `stektips.css`.
- `/sitemap.xml`; navigatie linkt naar stektips/hulpmiddelen/over.

## [0.8.0] - 2026-10-29

### Added

- AVG: JSON-export (`/account/export`) en account verwijderen (`/account/verwijderen`); privacyverklaring bijgewerkt.
- Beheer `/beheer` (session + `ADMIN_PASSWORD`): CRUD partnermarkers (PDOK), meldingen-afhandeling wanneer `reports` bestaat.
- Component-CSS `admin.css`.

## [0.7.0] - 2026-10-29

### Added

- Service + `/api/nu-te-stekken` voor maandkalender uit `data/nu-te-stekken.json` (Europe/Amsterdam).
- “Nu te stekken”-blok op home en aanbod (methode, tip, planten, bron); component-CSS `resources/css/nu-te-stekken.css`.

## [0.6.0] - 2026-10-29

### Added

- Tabel `partner_markers` + `/api/partners` (zichtbare markers, type-filter, afgeronde lat/lon, geen `bron`).
- Partnerspagina `/partners` (Voedselbosbouw, MeerBomen Nu + overige links); component-CSS `resources/css/partners.css`.
- Navigatie/homepage linken naar partnerspagina; kaartfilters blijven via bestaande `zoeken.js` / `aanbod.css`.

## [0.5.0] - 2026-10-29

### Added

- Beveiligd `/cron` (`X-Cron-Token`): herinneringsmails 7 dagen vóór aanbod-verloop + geocode-cache purge.
- Eenklik `/account/aanbod-verlengen?token=` (ondertekend, eenmalig); GitHub Actions daily cron wijst naar `/cron`.

## [0.4.0] - 2026-10-29

### Added

- Berichten rond aanbod: inbox, gesprek starten, chatten; e-mail/telefoon alleen na wederzijds “ja”.
- Melden en blokkeren; rate limit op berichten; `NewMessageMail` via SMTP (geen berichtinhoud, geen andermans adres).
- Component-CSS `resources/css/berichten.css`.


## [0.3.0] - 2026-10-29

### Added

- Design documentatie: `docs/design-stijl.md` (palet, fonts, sectie-/knop-/kaartpatronen) en `docs/afbeeldingen-licenties.md`.
- Self-hosted webfonts **Passion One** + **Titillium Web** (OFL) onder `public/fonts/`.
- Eigen SVG-illustraties: hero-achtergrond, golfscheiders, stekje-icoon.

### Changed

- Visuele stijl naar meerbomen.nu-achtig ritme: teal/coral/peach, witte rustvlakken, pill-knoppen, display-koppen, full-bleed hero, genummerde stappen, afwisselende sectievlakken — zonder hun logo/teksten/foto’s.
- Layout, homepage, privacy, auth- en accountpagina’s bijgewerkt; Google Fonts CDN verwijderd.
- Theme/PWA-kleuren en contrasttests afgestemd op nieuwe tokens (WCAG AA).

## [0.2.0] - 2026-10-29

### Added

- Accounts met **double opt-in**: registreren → bevestigingsmail → pas daarna inloggen/`/account`.
- Routes: `/account/registreren`, `/account/inloggen`, `/account/uitloggen`, `/account/bevestiging-nodig`, signed `/account/bevestigen/{id}/{hash}`, `/account`.
- Anti-abuse: CSRF, honeypot, minimale invultijd, rate limits, geen e-mailenumeratie, wegwerpdomeinen-lijst, wachtwoord ≥10, akkoord gratis + privacy.
- Nederlandse verificatiemail (`VerifyEmailDutch`).

### Changed

- Homepage “Doe mee”: uitdelen/ophalen linken naar registreren; helper blijft *binnenkort*.
- Navigatie: Inloggen / Doe mee of Account / Uitloggen.

## [0.1.2] - 2026-10-29

### Fixed

- Homepage **Doe mee**-paneel: conflicterende CSS zette een lichte `--card`-achtergrond terwijl kop/tekst wit bleven (onleesbaar). Donker groen paneel + lichte tekst hersteld; zichtbaar zonder JS.
- Motion: `rise`-animaties alleen bij `prefers-reduced-motion: no-preference`; basistoestand `opacity: 1` (geen opacity:0-start zonder fallback); reduced-motion forceert zichtbaarheid.
- WCAG AA: `--accent-text` / `--accent-on-dark` voor kleine “binnenkort”-labels op licht en donker.

### Changed

- Deploy rsync: `storage/app/` (en productie ook `storage/backups/`) uitgesloten van `--delete`, zodat uploads/backups op de server blijven.

## [0.1.1] - 2026-10-29

### Added

- Staging-only legacy DB-reset in `deploy-staging.yml`: bij plain-PHP schema (`schema_migrations`, of `users` zonder Laravel-migratierij `0001_01_01_000000_create_users_table`) eerst mysqldump naar `storage/backups/legacy-<timestamp>.sql.gz` (chmod 600, buiten webroot), daarna alle tabellen droppen; daarna normaal `migrate --force`. Guards: `APP_ENV=staging` + `STAGING_DB_*` secrets. Nooit in productie-workflow.

### Changed

- Staging session/cache → `file` zodat de homepage geen DB nodig heeft om te renderen (queue blijft database).
- Deploy-layout aangescherpt: app (zonder `public/`) → `APP_DIR` / `STAGING_APP_DIR`; inhoud `public/` → docroot; gegenereerde `index.php` zet `usePublicPath(__DIR__)` voor asset()/Vite. Docroot `--delete` excludes alleen `.well-known/` en `cgi-bin/`; rsync spaart `storage/backups/`.

## [0.1.0] - 2026-10-29

### Added

- Laravel 12-basis (PHP 8.2): Blade, Vite-build in CI, MySQL op server, SQLite in tests, queue/session/cache via database-tabellen (standaard Laravel-migraties).
- Gepolijste homepage: hero **Gratis planten**, waarom, Doe mee (CTAs gemarkeerd *binnenkort*), hoe het werkt, veilig delen / invasieve soorten-notitie, partners Voedselbosbouw.org en MeerBomen Nu (eigen woorden), optioneel “Nu te stekken” uit datafile, title/meta/canonical/OG + schema.org `WebSite`.
- Privacyverklaring (statische Blade-port van de AVG-tekst).
- Staging: `APP_ENV=staging` / `NOINDEX` → `X-Robots-Tag` + meta robots + `robots.txt` Disallow. Productie indexeerbaar.
- Deploy: aparte private app-map per environment; `public/` → docroot met `index.php` naar de app; `.env` uit secrets; `APP_KEY` eenmalig op de server als secret ontbreekt; `migrate --force` + config/route/view-cache; acme-challenge en rsync-excludes behouden. Productie via GitHub Environment `production` (tag `v*.*.*`).

### Changed

- Runtime van plain PHP + statische HTML-build naar Laravel. SITE_NAME / APP_NAME configureerbaar (default Gratis planten); geen hardcoded domeinen in code of workflows.
