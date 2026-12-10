---
name: rc045-design
description: Projectspecifieke ontwerp-, implementatie- en kwaliteitsregels voor de RC045 verenigingswebsite, CMS en ledenadministratie. Lees bij iedere wijziging of review; bij visueel werk ook frontend-design en design-taste-frontend.
---

# RC045 Design

## Prioriteit en identiteit
Expliciete opdracht en veiligheid > bestaande functionaliteit en data-integriteit > RC045-huisstijl > generieke designprincipes. RC045 is een RC-autovereniging in Kerkrade: een herkenbare, praktische site voor leden en bezoekers, geen generieke SaaS- of marketingtemplate. Behoud het bestaande logo, fotografie, kleuren en herkenbare navigatie. Gebruik echte verenigingsinformatie en beelden; geen verzonnen feiten, generieke stockbeelden of decoratieve effecten zonder doel.

Deze originele projectskill is geïnspireerd op RADIO's projectskill; zij neemt de radioplayer, radiokleuren en specifieke radiocomponenten niet over. Lees de twee upstream designskills zoals beschreven in AGENTS.md. Pas hun principes van typografie, duidelijke hiërarchie, uitlijning, rustige interactie, echte beelden en browserverificatie toe; hun verplichte marketingheroes, shaders, layoutloterijen en templates zijn geen RC045-eis. Voer geen redesign uit bij een installatie- of documentatieverzoek.

## Bestaand systeem als bron van waarheid
De actuele broncode is leidend: styles.css voor gedeelde publieke tokens en componenten; page-styles/ voor pagina-specifieke regels; site-nav.php en site-i18n.js voor gedeelde navigatie en vertalingen. Lees de daadwerkelijke CMS-stijlen voordat je die aanpast. Geen nieuwe concurrerende globale overrides of een tweede designstelsel.

| Rol | Licht | Donker |
| --- | --- | --- |
| Achtergrond --bg | #FAF6EC | #14180F |
| Oppervlak --white | #FFFFFF | #1C2116 |
| Kop --heading | #1E2C13 | #F2EEE2 |
| Tekst --text | #2A3818 | #E3DFD1 |
| Gedempt --muted | #6A7560 | #98A18C |
| Accent --teal | #3A7A77 | #458E8A |
| Accenttekst --teal-dark | #2D6260 | #7FC2BE |
| Rand --border | #DDD8C0 | #2E3626 |

Dit is een momentopname van styles.css, geen nieuw palet. Gebruik de bestaande variabelen, niet de hexwaarden in afzonderlijke componenten. Controleer ook --text-body, status-, focus- en contrasttokens. Verander tokens alleen na expliciete opdracht en review van alle afhankelijke pagina's.

- Poppins voor koppen; Inter voor lopende tekst, formulieren, openingstijden en metadata volgens de bestaande componenten. Gelijke rol betekent gelijke grootte, gewicht en regelhoogte. Geen extra lettertypen zonder reden.
- Hergebruik --panel-radius (16px), --panel-radius-mobile (14px), --control-radius (10px), --panel-padding (24px), --panel-padding-large (32px), --page-gutter (24px), --section-space (72px), --section-space-mobile (56px) en bestaande schaduw- en focustokens. Dit zijn bestaande waarden, geen reden om alle uitzonderingen te verwijderen.
- Gebruik rustige, doelgerichte vlakken, gedeelde contentranden, consistente tussenruimte en tabellarische cijfers waar tijden of bedragen worden vergeleken. Laat lange tekst netjes afbreken; test ook Duits.
- Respecteer licht/donker, toegankelijk contrast, zichtbare toetsenbordfocus, reduced motion en bruikbare aanraakdoelen. Verwijder geen bediening om een layout passend te krijgen.

## Componentcontract
- Navigatie/footer: dezelfde structuur, taalkeuze, actieve staat en mobiele bediening op alle publieke pagina's. Behoud de bestaande Lid worden-accentuering tenzij anders gevraagd.
- Openingstijden: status en bolletje verticaal centreren naast de titel; uniforme dag-/tijdtypografie, tijden rechts uitlijnen, subtiele functionele statuslabels. Algemene vrijdagmelding onder laatst bijgewerkt, niet in een afzonderlijke dagrij. CMS-standen en tijdslogica blijven leidend; behoud informatieknoppen, ledenbeperkingen en automatische vervalmomenten.
- Kaarten/mededelingen: alleen betekenisvolle kleuren en labels; vermijd onnodige bubbels, dubbele koppen, opvallende balken en willekeurige schaduwen. Foto's houden hun bedoelde beeldverhouding.
- Aanmelden/bedankt: consistente formulieren, validatie, foutfeedback en bevestiging; behoud tariefberekening, jaarlogica, betalingsinformatie, registratie en alle bestaande stappen. Geen verzonnen bedragen of succesmeldingen.
- CMS/ledenadministratie: compacte, overzichtelijke functionele bediening, leesbare tabellen, duidelijke labels, geen verstopte acties; behoud rechten, opslag, historie, validatie en bevestiging van destructieve acties. Geen echte data in testfixtures.

## Werkwijze
1. Lees actuele bron en relevante PR's; bepaal doel, scope, eigenaar van componenten en risico's.
2. Bij visuele wijzigingen: formuleer een compact ontwerpplan (typografie, kleuren/tokens, layout, responsive gedrag). Maak uitsluitend de kleinste coherente wijziging; geen nevenredesign.
3. Bekijk de diff en volg [quality gate](references/quality-gate.md). Beoordeel echte screenshots wanneer uiterlijk verandert; controleer beide thema's en alle relevante pagina's.
4. Open PR met exacte scope, checks, resultaten en niet uitgevoerde verificaties. Geen stilzwijgende wijzigingen in functionaliteit, data of security; niet mergen bij openstaande vereiste checks.
5. Na een door de gebruiker geautoriseerde merge: verifieer main/deployment en actuele live weergave waar toegang dit toelaat. Geen claim van live resultaat alleen op basis van een workflow.
