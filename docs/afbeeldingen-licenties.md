# Afbeeldingen- en fontlicenties

Alle assets in deze repo voor de publieke site. Geen geheimen of serverpaden.

## Fonts (self-hosted)

| Bestand(en) | Bron | Licentie |
|-------------|------|----------|
| `public/fonts/passion-one-*.woff2` | [Passion One](https://fonts.google.com/specimen/Passion+One) | SIL Open Font License 1.1 |
| `public/fonts/titillium-web-*.woff2` | [Titillium Web](https://fonts.google.com/specimen/Titillium+Web) | SIL Open Font License 1.1 |

CSS: `@font-face` in `resources/css/fonts.css`. Geen Google Fonts CDN.

## Foto’s

| Bestand(en) | Bron | Auteur | Licentie |
|-------------|------|--------|----------|
| `public/assets/images/hero/hero-stekjes-{640,1280,1920}.webp` | [Pexels #4503273](https://www.pexels.com/photo/4503273/) (jonge planten in terracotta potten) | Anna Avilova (EXIF/Artist) | [Pexels License](https://www.pexels.com/license/) — gratis commercieel/niet-commercieel gebruik, geen toestemming vereist; geen herverkoop van de foto als product |
| `public/assets/images/home-v2/*` (homepage) | Pexels + Wikimedia Commons (self-hosted; geen hotlink) | zie `resources/data/foto-credits.json` (maker + bron-URL + licentie per id) | Pexels License of CC BY-SA 4.0; CC BY-SA zichtbaar toegeschreven op de homepage |
| `public/assets/images/tuinverenigingen/dreef-{640,960,1280,1920}.webp` (+ `dreef-1280.jpg` fallback) | [Volkstuin bij de Dreef, Enkhuizen](https://commons.wikimedia.org/wiki/File:20180907_Volkstuin_bij_de_Dreef_Enkhuizen.jpg) (self-hosted WebP-derivaten; geen hotlink) | Gouwenaar | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) — zichtbare naamsvermelding direct onder de foto op `/tuinverenigingen`; geoptimaliseerde derivaten, zelfde bron/licentie |
| `public/assets/images/soorten/*.jpg` (soortfoto's; optioneel `*-desktop.jpg` als bijgesneden hero) | Wikimedia Commons (self-hosted; geen hotlink) | zie `data/soort-afbeeldingen.json` (auteur + bron-URL per bestand; desktop-uitsnede zelfde bron/licentie) | alleen CC0 / Public Domain / CC BY / CC BY-SA — per bestand geverifieerd; zichtbare attribution bij de afbeelding |
| `public/assets/images/soorten/kaart/*.webp` (klein formaat van dezelfde soortfoto, op de kaart bij /aanbod?plant=) | zelfde bestand en bron als de JPG hierboven (self-hosted derivaat; geen nieuwe foto's) | zelfde auteur, licentie en bron-URL in `data/soort-afbeeldingen.json` onder `kaart` | zelfde licentie; zichtbare attribution onder de foto op de kaart |
| `public/assets/images/posters/{algemeen,volkstuin,buurt,bieb,struikroven}-{480,1600}.{jpg,webp}` (posters op /poster en kaarten op /help-mee) | Unsplash: [algemeen](https://unsplash.com/photos/Sh6CfogtXIA), [volkstuin](https://unsplash.com/photos/tbiV-yc903g), [buurt](https://unsplash.com/photos/TBcNquxo1JM) (ook hergebruikt voor struikroven), [bieb](https://unsplash.com/photos/CFQYiGUfQJc) | feey; Zoe Richardson; Anatol Rurac; Kambiz Daneshjou (ook in `MeedoenController::POSTERS`) | [Unsplash License](https://unsplash.com/license) — gratis, ook commercieel; naamsvermelding niet verplicht, staat toch klein op elke poster. Geen Unsplash+-foto’s |
| `public/assets/images/in-de-media/elke-dag-groener-2026-12-02.{jpg,webp}` (preview op `/in-de-media`) | og:image van [Elke Dag Groener — Gratis planten scoren?](https://elkedaggroener.nl/gratis-planten-scoren-zo-maak-je-jouw-huis-en-tuin-groener-zonder-geld-uit-te-geven/) (self-hosted derivaat, 960×644; geen hotlink) | Elke Dag Groener | Redactionele preview; zichtbare bronvermelding «Beeld: Elke Dag Groener» op de kaart |
| `public/assets/images/in-de-media/positief-nieuws-2026-11-09.{jpg,webp}` (preview op `/in-de-media`) | og:image van [Positief nieuws — Een plant over?](https://positief-nieuws.nl/artikelen/2026-11-09/gratis-planten-verbindt-buren/) (self-hosted derivaat; geen hotlink) | Positief nieuws | Redactionele preview; zichtbare bronvermelding «Beeld: Positief nieuws» op de kaart |
| `public/assets/images/in-de-media/moestuinvriend-2026-11-27.{jpg,webp}` (preview op `/in-de-media`) | [Pexels #13533598](https://www.pexels.com/photo/green-seedlings-in-ground-in-pot-13533598/) (jonge groenteplantjes in een kweekbak; self-hosted derivaat, 960×644; geen hotlink). De og:image van het artikel is een typografische deelgraphic (1200×630) en past niet bij de fotoverhouding van de kaarten. | Mateusz Feliksik | [Pexels License](https://www.pexels.com/license/) — zichtbare bronvermelding «Beeld: Mateusz Feliksik / Pexels» op de kaart |
| `public/assets/images/in-de-media/steenbreek-2026-11-24.{jpg,webp}` (preview op `/in-de-media`) | [Pexels #28905465](https://www.pexels.com/photo/charming-urban-street-with-flower-decorated-facades-28905465/) (planten en bloemen voor gevels in een straat; self-hosted derivaat, 960×644; geen hotlink). De og:image van het artikel is een screenshot van de deelplekkenkaart en is als kaartpreview ongeschikt. | Lara Farber | [Pexels License](https://www.pexels.com/license/) — zichtbare bronvermelding «Beeld: Lara Farber / Pexels» op de kaart |
| `public/assets/images/initiatieven/plantenbieb-schiebroek-{480,960}.webp` (foto op `/struikroven`) | [Plantenbieb, Schiebroek, Rotterdam (2021)](https://commons.wikimedia.org/wiki/File:Plantenbieb,_Schiebroek,_Rotterdam_(2021)_01.jpg) (self-hosted WebP; geen hotlink) | Donald Trung Quoc Don | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) — zichtbare credit onder de foto op `/struikroven` |
| `public/assets/images/initiatieven/steenbreek-geveltuin-{480,960}.{webp,jpg}` (foto op `/organisaties/steenbreek`) | [bloeiende-gevel2](https://steenbreek.nl/wp-content/uploads/2025/07/bloeiende-gevel2-1024x683.jpg) op [Inwoners](https://steenbreek.nl/word-steenbreker/inwoners/) (self-hosted derivaat; geen hotlink) | Steenbreek (beeld op hun site; footer vermeldt Beeldbank van de Leefomgeving) | Redactioneel hergebruik met zichtbare credit «Foto: Steenbreek» onder de foto |

Geen foto’s van meerbomen.nu. Geen hotlinking. Herdownloaden/verversen: `php scripts/fetch-soort-afbeeldingen.php`.

## Illustraties (eigen werk)

| Bestand | Beschrijving | Licentie |
|---------|--------------|----------|
| `public/assets/illustrations/hero-planten.svg` | Fallback/decoratieve hero-SVG in bosgroen/mint/oranje | CC0 / Unlicense |
| `public/assets/illustrations/wave-divider.svg` | Golfscheiding naar wit | CC0 / Unlicense |
| `public/assets/illustrations/wave-divider-mint.svg` | Golfscheiding mint | CC0 / Unlicense |
| `public/assets/illustrations/step-stekje.svg` | Stekje-icoon | CC0 / Unlicense |
| `public/assets/illustrations/soort-fallback.svg` | Neutrale fallback wanneer een soort geen geverifieerde foto heeft | CC0 / Unlicense |

## Iconen

| Bron | Bestanden | Licentie |
|------|-----------|----------|
| [Lucide](https://lucide.dev) (subset) | paden in `resources/views/components/icon.blade.php` | ISC — volledige tekst in `docs/LICENSE-LUCIDE.md` |
| Eigen planticonen (`stekje`, `plant`, `zaad`, `ophalen`, …) |zelfde component | CC0 / Unlicense — gemaakt voor dit project |

## Social images (`public/assets/og/`)

Open Graph-afbeeldingen (1200×630) voor delen op WhatsApp, LinkedIn, Facebook enz. Gegenereerd met
`python3 scripts/og-images.py` (of `node scripts/og-images.mjs`); zie [genereren en deployen](og-images.md).

| Bestand | Foto | Licentie |
|---|---|---|
| `standaard.jpg`, `home.jpg`, `hoe-werkt-het.jpg`, `stektips.jpg` | home-v2 Pexels-foto's (delen, stekjes, aanmelden) | Pexels License |
| `aanbod.jpg`, `deelplekken.jpg` | kaartvoorbeeld (home-v2 `kaart`) | ODbL, «© OpenStreetMap-bijdragers» staat in de afbeelding |
| `gratis-planten.jpg`, `stad/*.jpg`, `organisatie/*.jpg` en overige titelkaarten | geen foto (eigen logo) | eigen werk |
| `vermeerderen.jpg` | home-v2 aanmelden | Pexels License |
| `artikel/*.jpg` | eigen hero- of kaartfoto via `resources/data/artikel-fotos.json`, indien aanwezig | Unsplash License; fotograaf staat zichtbaar op de kaart |
| `initiatief/*.jpg` | foto uit `data/uitgelichte-initiatieven.json`, indien aanwezig | bestaande toestemming en bronvermelding; maker staat zichtbaar op de kaart |
| `soort/*.jpg` | soortfoto uit `data/soort-afbeeldingen.json` | licentie van de foto (meestal CC BY-SA); maker + licentie staan zichtbaar in de afbeelding. Als bewerking vallen deze afbeeldingen onder dezelfde licentie. |

Nieuwe soort, stad, artikel of organisatie? Draai `python3 scripts/og-images.py` en neem de beelden en het manifest mee in de wijziging. Tests controleren dekking, afmetingen en bestandsgrootte.

## Badges

`public/assets/badges/*.svg` zijn eigen ontwerpen voor Gratis planten (1 nov 2026), in de
huisstijlkleuren. Geen externe bronnen; vrij te gebruiken onder dezelfde licentie als de site.
