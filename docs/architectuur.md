# Onderhoudsafspraken

- Houd CMS-standaarden in beheer-standaarden.php en algemene CMS-functies in
  beheer-hulp.php. De bestanden voeren geen wijzigingen uit bij direct bezoek.
- Houd contactstandaarden en server-side SEO-openingstijden in site-contact.php.
- Zet gedeelde administratieopslag in data-slot.php; de vijf domeinbestanden
  behouden hun eigen schema en openbare functies. Een wijziging van dataformaat
  vereist een expliciete migratie en hersteltest.
- Houd het lees-wijzig-schrijf-proces onder dataSlotOpen()/dataSlotDicht().
  Neem het centrale slot nooit twee keer in hetzelfde verzoek.
- Gebruik tests met fictieve fixtures; gebruik geen productiegegevens.
- De twee identieke bochtfoto's kwamen dubbel in de carousel voor. De dubbele
  slide is verwijderd. De oude bestandsnaam blijft voorlopig beschikbaar:
  CMS-inhoud en externe links op de host zijn niet vanuit Git te controleren.
- Grote templates zijn nog niet volledig opgesplitst. Vermijd een
  alles-in-één herschrijving; splits per functioneel onderdeel, met regressietests.
- Radio.html en de bijbehorende radiocode vallen buiten deze audit; behoud de afzonderlijke radioworkflows.
- Wijzig de intervalberekening voor terugkerende taken pas nadat is vastgesteld
  of kalendermaanden of vaste dagintervallen de bedoelde bedrijfsregel zijn.
- Serverbeheer: scherm ook de nieuwe interne CMS-modules af in de server-side
  .htaccess als die handmatig wordt bijgewerkt. De modules hebben een eigen guard.

- Publieke vertalingen staan in `site-translations.json`; `site-translations.php` gebruikt hetzelfde woordenboek server-side en levert het aan de bestaande JavaScript-taalwissel. Voeg nieuwe sleutels in alle drie de talen toe. De URL is leidend: zonder taalparameter Nederlands, `?lang=en` Engels, `?lang=de` Duits. CMS-tekst heeft voorrang met dezelfde Nederlandse fallback als de bestaande browserweergave. Gebruik `rc045I18nText()` voor tekst en `rc045I18nHref()` voor publieke links; dynamische nieuws-, agenda- en fotoboekgegevens behouden vooralsnog hun eigen renderflow.
- `python3 tests/seo-multilingual.py` controleert de oorspronkelijke HTML met geïsoleerde fictieve CMS-data (zonder JavaScript).

- De vaste landingspagina’s `crawlerbaan`, `basherbaan`, `jump-track` en `gastrijden` delen `site-landing.php` en `page-styles/landing.css`. Hun 28 NL/EN/DE content- en metadatavelden zijn onderdeel van de bestaande Homepage-instellingen en `data/homepage.json`. Alleen vaste PHP-ingangen kiezen een pagina; geen route uit gebruikersinvoer. Metadata heeft standaardwaarden in `seo-head.php` en is per taal overschrijfbaar in het CMS, URLs in `sitemap.xml`, met dezelfde canonieke redirects en taalregels als de andere pagina’s. De bezoekerspagina’s linken naar de actuele tarieven, openingstijden en het reglement in plaats van deze gegevens te dupliceren.
