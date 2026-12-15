# Content voor database — 15 december 2026

Er is niets live gewijzigd. Alle aangepaste algemene teksten, plantinstructies en organisatiegegevens komen uit Blade/config/JSON in de repo. Actueel ledenaanbod, agenda’s en publieke verenigingen kunnen uit de database komen.

## /organisaties/amateurtuindersvereniging-ons-buiten-haarlem

Deze slug ontbreekt in data/organisaties.json en de seeders. OrganisatieController valt terug op VerenigingService::publiek; alleen als die een publieke vereniging zonder json_slug vindt verschijnt pages.vereniging-show. Anders is dit een 404. Door ontbrekende live toegang is niet vastgesteld welke situatie geldt. Geen vereniging aanmaken, activeren of bestaande gegevens overschrijven op basis van GSC alleen.

Als de eigenaar bevestigt dat deze publieke vereniging bestaat, kan onderstaande alinea als aanvulling op de beschrijving dienen (niet als vervanging van onbekende bestaande inhoud):

> Zoek je informatie over Amateurtuindersvereniging Ons Buiten Haarlem? Bekijk de verenigingsinformatie en de eigen website voor actuele contact- en bezoekafspraken. Zoek je vooral een gratis plant of stekje in de buurt? Bekijk dan gratis planten en stekjes in Haarlem en spreek met de aanbieder af wanneer je kunt ophalen.

Interne link voor de laatste zin: anker **gratis planten en stekjes in Haarlem**, URL **/gratis-planten/haarlem**.

Voorgestelde title voor een latere repo-aanpassing, uitsluitend na bevestiging van de naam: **Amateurtuindersvereniging Ons Buiten Haarlem**.
Voorgestelde meta description: **Informatie over Amateurtuindersvereniging Ons Buiten Haarlem. Bekijk contact- en bezoekafspraken via de vereniging of zoek gratis planten in de buurt.**

De verenigingtemplate/controller gebruikt nu naam/plaats voor title/meta; er is geen bewezen apart DB-veld voor een SEO-title of description. Deze twee voorstellen dus niet in een verzonnen databaseveld opslaan. Voor invoering is een afzonderlijke gerichte codewijziging nodig. Geen openingstijden, adres, lidmaatschap, activiteiten of beschikbaar aanbod toegevoegd.
