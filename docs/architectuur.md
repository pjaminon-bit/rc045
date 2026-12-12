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

- Publieke vertalingen staan in `site-translations.json`; `site-translations.php` gebruikt hetzelfde woordenboek server-side en levert het aan de bestaande JavaScript-taalwissel. Voeg nieuwe sleutels in alle drie de talen toe. De URL is leidend: zonder taalparameter Nederlands, `?lang=en` Engels, `?lang=de` Duits. CMS-tekst heeft voorrang met dezelfde Nederlandse fallback als de bestaande browserweergave. Gebruik `rc045I18nText()` voor tekst en `rc045I18nHref()` voor publieke links; nieuws-, agenda- en fotoboekgegevens worden server-side gerenderd uit hun bestaande CMS-bestanden en hergebruikt bij taalwisseling.
- `python3 tests/seo-multilingual.py` controleert de oorspronkelijke HTML met geïsoleerde fictieve CMS-data (zonder JavaScript).

- De vaste landingspagina’s `crawlerbaan`, `basherbaan`, `jump-track` en `gastrijden` delen `site-landing.php` en `page-styles/landing.css`. De hoofdtitels en introducties komen uit de bestaande Homepage-instellingen: `track_f1`–`track_f3`, `track_detail_1`–`track_detail_3` en `guest_title`, `guest_text`, `guest_note`. De landingspagina’s delen daarnaast de locatie-/route-informatie (`track_p1`, `track_p2`, `track_region`). Alleen verdiepende teksten (tussenkop, baaninformatie, bezoekvoorbereiding) en SEO-metadata worden apart beheerd. Alle velden staan in `data/homepage.json`; geen tweede contentbestand. Alleen vaste PHP-ingangen kiezen een pagina; geen route uit gebruikersinvoer. Metadata heeft standaardwaarden in `seo-head.php` en is per taal overschrijfbaar in het CMS, URLs in `sitemap.xml`, met dezelfde canonieke redirects en taalregels als de andere pagina’s. De bezoekerspagina’s linken naar de actuele tarieven, openingstijden en het reglement in plaats van deze gegevens te dupliceren.

- `site-content.php` leest uitsluitend `data/nieuws.json`, `data/agenda.json`, `data/fotoboek.json` en `data/media.json`. Nieuws en agenda krijgen een vaste publieke ID: bestaande items zonder ID krijgen een deterministische afleiding (datum, Nederlandse titel en botsingsnummer), die bij de eerstvolgende CMS-opslag wordt vastgelegd; nieuwe items krijgen een willekeurige ID. De detail-URL blijft daarna gelijk bij tekstwijziging en sortering. Fotoalbums gebruiken hun bestaande slug. `sitemap.php` voegt publieke items aan de statische basis toe op `/sitemap.xml`. Verwijderde items en verborgen albums geven 404/noindex op hun detail-URL; bestaande hash-links worden in de browser doorgeleid. De mediakaarten behouden hun externe perslinks en worden eveneens server-side geleverd. Er is geen publieke schrijfoperatie, geen duplicaat van CMS-gegevens en geen wijziging aan bestaande upload-/bewaarlogica. Event-markup uitsluitend bij expliciete toekomstige open dagen met een geldige datum; nieuws met een geldige datum krijgt Article-markup.

- Centraal SEO-beheer (`beheer.php#seo`, expliciet gebruikersrecht SEO) gebruikt `site-seo.php` en hetzelfde `data/homepage.json` als de oude landingspagina-instellingen. De bestaande `landing_*_meta_title`/`meta_description`-sleutels blijven intact; nieuwe statische pagina’s gebruiken `seo_<pagina>_*`, dynamische items `seo_item_<sha256 van canoniek pad>_*`. Alleen een bestaande cataloguspagina is bewerkbaar; de SEO-formulieren wijzigen uitsluitend hun eigen velden onder het bestaande centrale slot, met CSRF, rechten, back-up en logboek. Het homepageformulier behoudt SEO-sleutels. Lege velden vallen terug op de automatische metadata (NL-override heeft dezelfde bestaande terugval naar EN/DE); geen kopie van dynamische inhoud. Afbeeldingen zijn beperkt tot de bestaande RC045-keuzelijst en de eigen standaardcover. Indexeerbaarheid blijft technisch bepaald, niet door een CMS-toggle. Controles betreffen metadata en sitemap, niet werkelijke Google-indexstatus.

- Performance: Apache comprimeert bekende publieke tekstbronnen (geen beheer-/aanmeld-/betaalpagina’s); alleen expliciete publieke statische bestanden krijgen kortere browsercache, bestaande hashgebonden CSS-cache blijft intact. Lokale Inter Variable is dezelfde bestaande OFL-fontbron als in het paneel; Poppins blijft via de bestaande Google-fontbron voor behoud van alle gewichten. Per document delen homepage/nav/footer dezelfde CMS-JSON-request, zonder data over paginaladingen heen te cachen. Actuele mededelingen staan al in de eerste server-HTML. Coolify genereert bij de build kleinere WebP-varianten van vaste bronfoto’s; originele JPEG blijft in src en de lightbox. Geen beeldconversie bij bezoekersverzoeken of van runtime uploads. Andere hosts zonder gegenereerde manifest gebruiken de originelen. Lighthouse is een synthetische labmeting, geen veldmeting van INP/Core Web Vitals.
