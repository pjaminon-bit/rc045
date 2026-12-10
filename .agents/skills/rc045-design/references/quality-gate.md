# RC045 kwaliteitscontrole

## Voor iedere PR
- Controleer de actuele main en relevante openstaande PR's; beperk de diff tot de opdracht.
- Gebruik bestaande testworkflows, geen productiegegevens of secrets. PHP 8.x, Node 22 en bestaande Chrome/Playwright-opstelling; zie README.
- Controleer PHP-syntaxis van gewijzigde bestanden en JS-syntaxis waar toepasselijk. Gebruik de bestaande administratie- en navigatieworkflows zonder checks te verwijderen of te versoepelen.
- Controleer de daadwerkelijke resultaten op de nieuwste PR-head, inclusief de bestaande browserjobs. Pending, skipped of failed is geen bewijs van een geslaagde vereiste check. Niet automatisch mergen.
- Bij uitsluitend documentatie/skills: controleer paden, pinning, licenties, publicatie-excludes en diff; visuele screenshots zijn niet nodig als runtime/UI niet verandert. Meld niet-uitgevoerde checks expliciet.

## Bij ontwerp- of layoutwijzigingen
- Test relevante pagina's op 320, 390, 768, 1024 en 1440 CSS-px, plus bestaande breakpointtests; licht/donker en NL/EN/DE. Controleer ook 200% zoom, lange tekst en toetsenbordbediening.
- Gebruik de bestaande tests in .github/workflows/site-navigation-check.yml: shared-navigation, public-css-centralization, contrast-styles, CSS syntax, responsive-navigation, registration-accessibility en cross-browser-layout (Chromium, Firefox, WebKit).
- Controleer screenshots voor/na: contentranden, kop/statusuitlijning, regelhoogte, knoppen, tabellen, contrast, overflow, focus, reduced motion en correcte interactieve staten. Screenshots genereren is niet hetzelfde als ze beoordelen.
- Test functionele regressies: navigatie/taal/thema, openingstijden inclusief verschillende CMS-statussen, formulieren, aanmeld-/bedankflow en overige geraakte functies. Test alleen met fictieve fixtures; geen echte aanmeldingen of transacties.
- Voeg waar nodig een gerichte regressietest toe. De upstream Taste marketinggate is geen vervanging van de RC045-checks; meld of deze is toegepast en waarom.

## Oplevering
PR vermeldt scope, gewijzigde bestanden, tests met concrete resultaten, beperkingen, niet-geteste handmatige controles en eventuele data-impact. Beoordeel de actuele head-SHA; geen mergeadvies voordat de vereiste checks groen zijn. Na geautoriseerde merge: verifieer main-workflow en live uitrol apart.
