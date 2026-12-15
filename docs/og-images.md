# Social images

De kaarten volgen de bestaande conventie `public/assets/og/*.jpg`: 1200×630,
progressieve JPEG, minder dan 300.000 bytes. Huisstijl: `resources/css/site.css`,
Passion One en Titillium Web uit `public/fonts/`, logo uit `public/favicon.svg`.
Er worden geen afbeeldingen of fonts gedownload door de generator.

## Opnieuw genereren

Eenmalig in een Python 3-omgeving (met systeemlibrary Cairo):

```sh
python3 -m pip install -r scripts/requirements-og.txt
python3 scripts/og-images.py
php scripts/check-og-images.php
```

`node scripts/og-images.mjs` blijft werken als ingang voor hetzelfde Python-script.
Playwright is niet meer nodig. Op de ontwikkelbox gebruikt het script bij ontbrekende
Brotli dezelfde voorgeïnstalleerde lettertypen onder
`/usr/share/fonts/truetype/sand-box/google/`; met de requirements gebruikt het de
WOFF2-bestanden uit de repo.

De generator leest steden en organisaties uit `data/`, artikelen uit
`data/kennisbank/`, en soorten uit zowel `data/stektips.json` als `soorten/*.json`.
Initiatiefpagina's volgen `initiatief.slug` in `data/organisaties.json`.
Goedgekeurde soortfoto's komen uit `data/soort-afbeeldingen.json`; artikelen
gebruiken hun eigen `foto` of `kaart_voor` uit
`resources/data/artikel-fotos.json`. Initiatieven gebruiken hun foto uit
`data/uitgelichte-initiatieven.json` als die lokaal beschikbaar is. De bestaande homefoto's
en kaart worden hergebruikt. Organisaties en steden krijgen titelkaarten zonder
foto die ten onrechte een concrete locatie zou suggereren.

Optioneel één groep of slug:

```sh
python3 scripts/og-images.py stad utrecht
python3 scripts/og-images.py soort jostabes
python3 scripts/og-images.py organisatie
python3 scripts/og-images.py artikel
```

Draai na nieuwe content altijd de volledige generator. Identieke beeldbytes worden
niet opnieuw geschreven. Het manifest is deterministisch, ook bij deelgeneratie;
de resolver controleert of het geselecteerde bestand echt bestaat.
Verwijderde slugs laten hun oude JPEG staan, maar verdwijnen uit het manifest.

## Metadata en schema

`App\Support\SocialImage` kiest voor de layout:

1. Expliciete Blade-sectie `og_image` (lokaal bestaand beeld of absolute HTTPS-URL).
2. Gegenereerd beeld voor het request-pad uit `manifest.json` (queryfilters tellen niet mee).
3. Bij ontbrekende slugkaarten: `gratis-planten.jpg`, `stektips.jpg` of `organisaties.jpg`.
4. `standaard.jpg`, altijd een groot beeld. Lokale logo-iconen worden geweigerd.

De layout zet OG/Twitter-beeld, afmetingen, MIME-type, alt en
`twitter:card=summary_large_image`. Publieke pagina's zonder eigen robotsregel
krijgen `max-image-preview:large`; bestaande noindex-regels blijven gelden. URL's gebruiken de ingestelde `APP_URL` met
HTTPS en nooit de request-host. Voor externe expliciete kaarten geldt de afspraak
1200×630 (de server downloadt geen externe beelden om afmetingen te bepalen).

Bestaande eigen Article-, HowTo-, Organization-, LocalBusiness-, WebSite- en
paginanodes krijgen dezelfde `image`. Geneste auteurs, bronverwijzingen en
lijstitems worden niet overschreven. Initiatiefpagina's hebben één JSON-LD-script.

## Vastleggen en deployen

Laat de aanroeper **alle gegenereerde JPEG's en `manifest.json` samen met de code
committen**. Er is geen generatie op de hosting nodig en geen CI-wijziging nodig:
`_deploy-staging-attempt.yml` en `_deploy-prod-attempt.yml` bouwen de app;
`scripts/deploy-hook-upload.sh` neemt `public/` volledig mee in het zipartefact;
de hook synchroniseert deze bestanden naar de docroot. `public/assets/og/` is niet
uitgesloten of genegeerd. Nieuwe content vraagt dus regenereren en het meenemen
van de output in dezelfde wijziging.

## Controle

```sh
php scripts/check-og-images.php
php artisan test --compact --filter=SocialImagesTest
```

De eerste controle heeft geen Laravel/vendor nodig: alle manifestbeelden,
afmetingen, bestandsgrootten, het OG/Twitter-fragment uit de echte layout,
schema-afbeeldingen en expliciete/slug/groeps/generieke fallbacks.
`tests/Feature/SocialImagesTest.php` controleert echte HTTP-responses en JSON-LD
voor de verschillende paginasoorten. Zonder `vendor/` kan alleen de eerste
controle en PHP-syntaxcontrole lokaal draaien.

Metadata biedt beelden aan crawlers aan; bestaande platformcaches moeten na de
uiteindelijke deploy opnieuw worden opgehaald. De uiteindelijke keuze van een
beeld in Google blijft aan Google.
