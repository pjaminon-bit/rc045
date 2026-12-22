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
- Serverbeheer: houd de interne CMS-modules afgeschermd in de actuele
  .htaccess. De modules hebben een eigen guard. Coolify neemt de Git-versie
  van .htaccess mee; de oude FTPS-workflow niet. Zie [Coolify](coolify.md).

- Publieke vertalingen staan in `site-translations.json`; `site-translations.php` gebruikt hetzelfde woordenboek server-side en levert het aan de bestaande JavaScript-taalwissel. Voeg nieuwe sleutels in alle drie de talen toe. De URL is leidend: zonder taalparameter Nederlands, `?lang=en` Engels, `?lang=de` Duits. CMS-tekst heeft voorrang met dezelfde Nederlandse fallback als de bestaande browserweergave. Gebruik `rc045I18nText()` voor tekst en `rc045I18nHref()` voor publieke links; nieuws-, agenda- en fotoboekgegevens worden server-side gerenderd uit hun bestaande CMS-bestanden en hergebruikt bij taalwisseling.
- `python3 tests/seo-multilingual.py` controleert de oorspronkelijke HTML met geïsoleerde fictieve CMS-data (zonder JavaScript).

- De vaste landingspagina’s `crawlerbaan`, `basherbaan`, `jump-track` en `gastrijden` delen `site-landing.php` en `page-styles/landing.css`. De hoofdtitels en introducties komen uit de bestaande Homepage-instellingen: `track_f1`–`track_f3`, `track_detail_1`–`track_detail_3` en `guest_title`, `guest_text`, `guest_note`. De landingspagina’s delen daarnaast de locatie-/route-informatie (`track_p1`, `track_p2`, `track_region`). Alleen verdiepende teksten (tussenkop, baaninformatie, bezoekvoorbereiding) en SEO-metadata worden apart beheerd. Alle velden staan in `data/homepage.json`; geen tweede contentbestand. Alleen vaste PHP-ingangen kiezen een pagina; geen route uit gebruikersinvoer. Metadata heeft standaardwaarden in `seo-head.php` en is per taal overschrijfbaar in het CMS, URLs in `sitemap.xml`, met dezelfde canonieke redirects en taalregels als de andere pagina’s. De bezoekerspagina’s linken naar de actuele tarieven, openingstijden en het reglement in plaats van deze gegevens te dupliceren.

- `site-content.php` leest uitsluitend `data/nieuws.json`, `data/agenda.json`, `data/fotoboek.json` en `data/media.json`. Nieuws en agenda krijgen een vaste publieke ID: bestaande items zonder ID krijgen een deterministische afleiding (datum, Nederlandse titel en botsingsnummer), die bij de eerstvolgende CMS-opslag wordt vastgelegd; nieuwe items krijgen een willekeurige ID. De detail-URL blijft daarna gelijk bij tekstwijziging en sortering. Fotoalbums gebruiken hun bestaande slug. `sitemap.php` voegt publieke items aan de statische basis toe op `/sitemap.xml`. Verwijderde items en verborgen albums geven 404/noindex op hun detail-URL; bestaande hash-links worden in de browser doorgeleid. De mediakaarten behouden hun externe perslinks en worden eveneens server-side geleverd. Er is geen publieke schrijfoperatie, geen duplicaat van CMS-gegevens en geen wijziging aan bestaande upload-/bewaarlogica. Event-markup uitsluitend bij expliciete toekomstige open dagen met een geldige datum; nieuws met een geldige datum krijgt Article-markup.

- Centraal SEO-beheer (`beheer.php#seo`, expliciet gebruikersrecht SEO) gebruikt `site-seo.php` en hetzelfde `data/homepage.json` als de oude landingspagina-instellingen. De bestaande `landing_*_meta_title`/`meta_description`-sleutels blijven intact; nieuwe statische pagina’s gebruiken `seo_<pagina>_*`, dynamische items `seo_item_<sha256 van canoniek pad>_*`. Alleen een bestaande cataloguspagina is bewerkbaar; de SEO-formulieren wijzigen uitsluitend hun eigen velden onder het bestaande centrale slot, met CSRF, rechten, back-up en logboek. Het homepageformulier behoudt SEO-sleutels. Lege velden vallen terug op de automatische metadata (NL-override heeft dezelfde bestaande terugval naar EN/DE); geen kopie van dynamische inhoud. Afbeeldingen zijn beperkt tot de bestaande RC045-keuzelijst en de eigen standaardcover. Indexeerbaarheid blijft technisch bepaald, niet door een CMS-toggle. Controles betreffen metadata en sitemap, niet werkelijke Google-indexstatus.

- Performance: Apache comprimeert bekende publieke tekstbronnen (geen beheer-/aanmeld-/betaalpagina’s); alleen expliciete publieke statische bestanden krijgen kortere browsercache, bestaande hashgebonden CSS-cache blijft intact. Lokale Inter Variable is dezelfde bestaande OFL-fontbron als in het paneel; Poppins blijft via de bestaande Google-fontbron voor behoud van alle gewichten. Per document delen homepage/nav/footer dezelfde CMS-JSON-request, zonder data over paginaladingen heen te cachen. Actuele mededelingen staan al in de eerste server-HTML. Coolify genereert bij de build kleinere WebP-varianten van vaste bronfoto’s; originele JPEG blijft in src en de lightbox. Geen beeldconversie bij bezoekersverzoeken of van runtime uploads. Andere hosts zonder gegenereerde manifest gebruiken de originelen. Lighthouse is een synthetische labmeting, geen veldmeting van INP/Core Web Vitals.

- `.github/workflows/lighthouse-performance.yml` meet met vastgezette Lighthouse 13.8.0 en dezelfde Chrome-runner vóór/na, mobiel en desktop, homepage, crawlerbaan, aanmelden en albumdetail. Alleen lokale testcontainers met fictieve CMS-data; externe verzoeken naar fonts/analytics/weer/kaart/social-iconen zijn geblokkeerd. De rapporten bevatten score, FCP, LCP, CLS, TBT, lokale transferbytes en requests; ruwe JSON als workflow-artifact. Timing- en payloadregressies zijn signalen bij de eerste enkele labmeting, geen arbitraire harde scoregate; ontbrekende/ongeldige metingen en verkeerde URLs falen wel. De bestaande harde tests controleren assetgroottes, Apache headers, fonts en dubbele CMS-requests. Werkelijke INP en 75e-percentiel CWV vereisen velddata, bijvoorbeeld CrUX/Search Console.

- Performance vervolg (PR na #122): ruwe mobiele Lighthouse-rapporten wezen op InterVariable 352 kB, het logo 166 kB als LCP op home en crawlercollage 742 kB als LCP op fotoboek. De Coolify-build maakt een Latin-subset van hetzelfde variabele Inter-font (OFL behouden, glyphs en variabele assen gecontroleerd), behoudt volledig Inter voor overige tekens, en voegt een contentgeversioneerde font-face toe aan de build-CSS. Originele PNG blijft beschikbaar; transparante WebP-logo's van 144/320 px worden gedeeld tussen nav/footer/hero. Het fotoboek krijgt de bestaande achtergrond in mobiel/desktop formaat met overeenkomende high-priority preloads. Geen beeld- of fontgeneratie tijdens requests, geen wijziging aan geüploade albums of gegevens. Andere hosting gebruikt originele assets. Harde maximale bestandsgroottes in build/containerchecks, opnieuw Lighthouse op dezelfde routes. Collage-sizes volgen twee/vier kolommen; carousel behoudt uitgestelde src zonder srcset vooraf.

- De Lighthouse-samenvatting rapporteert nu ook het LCP-element en de drie grootste lokale bronnen per pagina. In de follow-up controleert ze daadwerkelijk het gebruik van de fontsubset, het juiste logo en de responsive fotoboekachtergrond. De oorspronkelijke volledige Inter blijft beschikbaar voor andere tekens; als deze ook wordt geladen verschijnt een waarschuwing. Timing blijft een labindicatie, zonder harde single-run-timinggate.

- De fontbuild meet meerdere dekkingniveaus vóór publicatie: eerst Latin Extended-A, vervolgens Latin-1, daarna de vereiste publieke NL/EN/DE-tekens en gangbare naamaccenten. Standaard OpenType-vormgeving en tabellarische cijfers blijven aanwezig; ongebruikte stilistische varianten worden niet geforceerd meegenomen. Alleen als laatste poging mogen legacy-hints wegvallen, zonder wijziging van de variabele assen. De grens van 130.000 bytes blijft hard. Elke poging logt de werkelijke grootte. Unicode-ranges van subset en volledige fallback zijn gebaseerd op de werkelijke cmap, zodat ontbrekende emoji niet onnodig het volledige font laten laden. Geen wijzigingen aan de originele OFL-fontbron of CMS-styles.

## Content Security Policy — huidige status en historie

De actuele bronpolicy is volledig afdwingend (fase 2C.2), met afzonderlijke
policies voor publieke documenten, beheer/leden en de HEIC-worker. Er is
geen report-only-policy meer. De latere fase 3B heeft de Wikimedia-bron
verwijderd. De precieze toegestane bronnen staan in `.htaccess`; de
lokale Apache- en browserregressies gebruiken deze configuratie.
De daadwerkelijke productieheaders blijven een afzonderlijk verificatiepunt.
Coolify synchroniseert `.htaccess` vanuit de image; FTPS sluit deze uit.

De onderstaande fasen zijn historische ontwikkelstappen, niet de huidige
instructie om de CSP terug te zetten.

### Content Security Policy (historische fase 2A)

- `.htaccess` levert uitsluitend `Content-Security-Policy-Report-Only` aan de publieke HTML/PHP-documenten en afzonderlijk aan beheer/leden. De bestaande afgedwongen anti-framing-CSP in `auth.php` blijft ongewijzigd. De afzonderlijke radiotoepassing, API-responses, JSON, uploads en statische bestanden vallen buiten de nieuwe policy.
- Publiek: lokale bronnen, bestaande Formspree-formulieren (form-action en connect-src), Open-Meteo, OpenStreetMap, Google Fonts, GoatCounter en Wikimedia-iconen zijn expliciet opgenomen. Beheer/leden gebruiken een beperktere lokale policy, met blob-URL's voor de bestaande beeldverwerking. Geen brede externe wildcard en geen `unsafe-inline` of `unsafe-eval` als oplossing. Bestaande inline scripts/styles en eventueel ontbrekende dynamische externe bronnen zullen daarom browserwaarschuwingen geven; dat is bedoeld. Report-only verandert de toegestane functionaliteit nog niet.
- Er is bewust geen rapportage-endpoint of externe collector geconfigureerd: controleer meldingen in de browserconsole of met lokale geïsoleerde browsertests. Gebruik uitsluitend fictieve gegevens voor tests, ook bij formulieren en beheer. Geen daadwerkelijke Formspree-inzending tijdens een test. Browserrapporten kunnen URL's bevatten en worden niet verzameld of naar derden verstuurd door deze policy.
- Voor een volgende, afzonderlijke handhavings-PR: inventariseer meldingen en alle dynamische bronnen; verplaats inline code of gebruik gecontroleerde hashes/nonces waar passend; test de publieke en ingelogde stromen, beide thema's, NL/EN/DE, Formspree met gemockte requests, kaart, weer, analytics, albums en beheeruploads. Pas een afdwingende header pas toe als de functionele controles slagen. Geen wijziging aan bestaande formulierverwerking, rechten of runtimegegevens.
- Coolify neemt de bijgewerkte `.htaccess` mee in de image en synchroniseert deze bij start. De oude FTPS-workflow sluit `.htaccess` bewust uit; op die host wordt deze wijziging niet automatisch uitgerold. Verifieer na merge de echte HTTP-headers op de actieve productiehost (niet alleen de workflowstatus). `tests/seo-technical.py` controleert de headers met echte lokale Apache-routes en fixtures, inclusief uitsluiting van radio/assets.

### HEIC-compatibiliteit vóór handhaving

- De eerste echte browserproef bevestigde dat de oude blob-worker onder een strikte script-CSP in Chromium en Firefox op dynamische codegeneratie vastliep. WebKit bereikte ook zonder CSP geen resultaat binnen de oude timeout. De losse decoder is daarom als same-origin worker ingericht zonder de vier dynamische bindingswrappers; de bestaande heic2any-bundel blijft als bron behouden. Zie `vendor/heic2any/RC045-worker.md` voor herkomst, aanpassingen en licentie-aandachtspunt.
- `fotoboek-heic.js` start een afzonderlijke worker per conversie en beëindigt deze bij succes, fout of timeout. De hoofdthread maakt van de teruggegeven RGBA-buffer dezelfde JPEG (kwaliteit 0,85); de uploadflow, servercontrole en batchverwerking blijven intact. Er is geen `unsafe-eval`, blob-worker of externe conversiedienst nodig voor HEIC. De oorspronkelijke foutafhandeling blijft als terugval behouden.
- De onafhankelijke 32×32 HEIC-fixture bevat geen persoonsgegevens. De Node-regressietest vergelijkt de echte decoderuitvoer pixel voor pixel, schakelt dynamische codegeneratie uit bij de nieuwe worker en controleert afwijzing van corrupte invoer. In de browsermatrix worden beide conversies (baseline en strikte CSP) nu hard gecontroleerd: MIME, JPEG-signatuur en werkelijk gedecodeerde afmetingen. De fixture wordt via de echte lokale PHP-server geleverd, niet via een gemockt document. Geen echte uploads of externe requests.
- Handhaving van de productie-CSP blijft een aparte stap, pas na succesvolle browser- en integratiecontroles. De worker krijgt tijdens die stap ook een afzonderlijke strikte responsepolicy; de documentpolicy geldt niet automatisch voor een statisch workerbestand.


### CSP fase 2C.1 — eerste afdwingende laag

- De bestaande brede report-only-policy blijft beschikbaar voor observatie van stylesheets, fonts, afbeeldingen, verbindingen, frames, media en workers. Daarnaast dwingt Apache op de publieke documenten `base-uri 'self'`, `object-src 'none'`, `script-src 'self' https://gc.zgo.at`, `form-action 'self' https://formspree.io` en `frame-ancestors 'self'` af. Beheer en leden hebben alleen lokale script- en formulierbronnen en `frame-ancestors 'none'`; de bestaande auth-header blijft staan.
- De lokale HEIC-decoderworker krijgt zijn eigen afdwingende scriptbeleid, zonder inline/eval-uitzondering. Geen wijziging aan codec, uploadverwerking, Formspree, toegangsrechten, openingstijden of radio/PWA.
- Het bestaande lokale PHP-testserverrouterbestand leest uitsluitend de afgedwongen FilesMatch-policies uit de werkelijke .htaccess, zodat de bestaande Chromium/Firefox/WebKit-matrix en registratie-/navigatietests dezelfde scriptpolicy gebruiken als de beoogde productie. De worker krijgt ook in de browserproef zijn eigen CSP-header. De echte Apache-fixture controleert beide beleidslagen, de routevarianten en uitsluiting van gewone assets. De CI-workflows blijven dezelfde verplichte controles uitvoeren; uitsluitend hun lokale testserverrouter is gedeeld.
- Voor fase 2C.2: valideer de volledige bronpolicy onder handhaving, inclusief stylesheets, dynamische beeldbronnen, kaart/weer/analytics, gemockte Formspree-inzendingen en beheerfuncties. Externe requests in CI blijven gemockt of geblokkeerd; echte externe dienstcompatibiliteit en actieve Coolify-responseheaders afzonderlijk controleren. Geen brede `unsafe-inline` of `unsafe-eval` toestaan om tests te laten slagen.


### CSP fase 2C.2 — volledige bronpolicy

- De eerder geobserveerde publieke en beheerbronlijsten uit fase 2A worden nu volledig afgedwongen. De identieke report-only-header vervalt; de afzonderlijke HEIC-workerpolicy en bestaande anti-framing-CSP uit auth.php blijven ongewijzigd. Geen extra wildcard of inline/eval-uitzondering. Formspree blijft toegestaan voor publieke formulierbestemmingen én fetch; beheer blijft lokaal.
- De werkelijke Apache-regressie controleert de volledige directives voor publieke/afgeschermde routes op beide hosts, inclusief de bestaande uitzonderingen voor radio en gewone assets. De lokale browserrouter leest dezelfde beleidsregel uit .htaccess. In de Chromium/Firefox/WebKit-matrix worden de bekende externe bronnen volledig gemockt: Google Fonts, GoatCounter, Open-Meteo, Wikimedia, OpenStreetMap en Formspree. De echte contact- en aanmeldhandlers doen uitsluitend onderschepte requests met fictieve waarden, inclusief lokale registratie en betalingsbevestiging. Een niet-toegestane scriptbron moet door de browser worden geweigerd.
- Voor beheer/leden rendert de browserfixture de echte PHP-templates (inlogscherm en fictieve mastersessie) in een tijdelijke kopie van uitsluitend projectbron en synthetische fixtures. Geen productieconfiguratie, gebruikersgegevens of back-ups worden gekopieerd. De browser gebruikt de volledige beheerpolicy voor deze HTML en echte lokale CSS/JS; bestaande functionele beheerfixtures krijgen dezelfde policy. Geen echte formulier-POST of login op productie.
- De volledige handhaving mag pas worden gemerged na groen op alle vereiste CI-jobs. De mocks verifiëren de browserpolicy en lokale integratiecode, niet de beschikbaarheid of toekomstige wijzigingen van externe diensten. Na de merge zijn de werkelijke Coolify-responseheaders en productiecompatibiliteit afzonderlijke verificatiepunten.


### Fase 3A — interne HTTP-oppervlakken en privacy-inventaris

- De acht aanvullende interne PHP-includes (site-contact, site-footer, site-nav, site-css-version, standby, beheer-standaarden, beheer-hulp en leden-hulp) worden door Apache geweigerd bij rechtstreeks HTTP-verzoek. Ook de bestaande .html-herschrijving wordt getest. PHP-includes vanuit de applicatie blijven werken; publieke pagina's, CSS-endpoints, Formspree en de aanmeld- en vertaalendpoints zijn ongewijzigd. Dit is defense-in-depth, geen constatering dat deze acht bestanden eerder persoonsgegevens uitlekten.
- De aanmeldroute slaat naam, adres, geboortedatum, contactgegevens, akkoordstatus en contributieberekening op in de afgeschermde ledenadministratie. De browser stuurt de bestaande aanmeldgegevens vervolgens via Formspree; het publieke contactformulier gebruikt Formspree rechtstreeks. Voor de privacyverklaring moet het bestuur de werkelijke bewaartermijnen, ontvangers, verwerkersafspraken, rechtsgrond en afhandeling van verzoeken bevestigen. De broncode alleen toont geen volledige organisatorische afspraken of instellingen bij externe diensten. Publiceer geen onbevestigde privacyclaims.
- De bestaande rate limits voor aanmelden en inloggen gebruiken REMOTE_ADDR. Dit is correct als Apache het werkelijke clientadres ziet, maar achter een reverse proxy mogelijk een gedeeld proxyadres. De repository bevestigt niet welke directe netwerkpeer de productiecontainer werkelijk ziet. Verifieer die via een geautoriseerde, afgeschermde beheercontrole voordat een expliciete vertrouwde proxyconfiguratie wordt ingericht. Vertrouw geen CF-Connecting-IP of X-Forwarded-For uitsluitend op basis van Host of de aanwezigheid van een header; voeg geen openbare IP-diagnose toe. Tot die verificatie blijven de bestaande limieten ongewijzigd.
- Volgende privacymaatregelen: lokale socialmedia-iconen, bevestigde privacytekst en veilige proxyconfiguratie. Geen MFA-invoering of back-up/herstelwijzigingen in deze fase.


### Fase 3B — lokale socialmedia-iconen

- De publieke footer laadt één lokaal, zelfstandig SVG-icoon voor de bestaande Facebook-link. Het inactieve Instagram-item is verwijderd; de bestaande link, toegankelijke naam, afmetingen en footeropmaak blijven behouden. De SVG is een kleine lokale hertekening van het herkenbare blauwe Facebook-symbool, geen bytekopie van de voormalige Wikimedia-afbeelding. Het merk dient uitsluitend ter identificatie van de gelinkte Facebook-pagina.
- De publieke CSP staat Wikimedia niet meer toe als afbeeldingsbron. Andere eerder toegestane bronnen, Formspree en de beheercode blijven ongewijzigd. Geen externe verbinding voor het footericoon; Facebook wordt pas geopend wanneer de bezoeker op de bestaande link klikt.
- De regressiecontrole verifieert het lokale bestand, de bestaande link, afwezigheid van het inactieve item en de beperktere CSP. De bestaande browsermatrix controleert de echte lokale afbeelding (gedecodeerd en same-origin) in plaats van de voormalige Wikimedia-mock. Alle overige integratie- en beveiligingschecks blijven actief.

## Onderhoudsstatus en resterende verificatie

- Fase 5: de ledenlijst beperkt bulkselecties tot zichtbare rijen; de mobiele
  bewerkacties en formulierfeedback zijn toegankelijker. Native beheer-POST's
  blokkeren herhaalde verzending binnen hetzelfde document, niet over meerdere
  tabbladen of op serverniveau. Bij een bevestigde lokale aanmelding herhaalt
  het formulier alleen de e-mail met de oorspronkelijke gegevens en berekening.
  De tijdelijke retry-status vervalt bij herladen; Formspree kan bij een
  onbevestigde ontvangst alsnog een dubbele mail ontvangen. Geen nieuwe
  persistente browseropslag of gewijzigde dataschema's.
- Fase 6: het fotoalbum behoudt bestaande servermarkup bij dezelfde taal,
  laadt PhotoSwipe alleen bij een geopend album en haalt de overzichtsondertitel
  alleen op waar die wordt getoond. De meertalige SEO-regressie controleert
  dynamische canonicals, wederkerige hreflang, metadata, structured data en
  exacte sitemaplidmaatschappen. Zoekmachine-indexering en veldmetingen worden
  hiermee niet bewezen.
- Afhankelijkheden: de HEIC-worker blijft de aangepaste bestaande decoder.
  De oorspronkelijke wrapperbundel is herleid tot heic2any 0.0.4;
  de MIT-notices voor heic2any en gifshot zijn toegevoegd. De exacte upstream
  codecversie en volledige bron- en licentie-inventaris zijn nog niet
  vastgesteld; zie [RC045-worker.md](../vendor/heic2any/RC045-worker.md).
  Beschouw dit niet als afgeronde licentie-audit. Vervang of herdistribueer
  geen andere decoder zonder afzonderlijke compatibiliteits- en licentiereview.
- Open: productie-CSP/previewheaders, vertrouwde proxyconfiguratie,
  bestuursbevestiging van privacygegevens, Search Console en veldmetingen,
  en de afgeschermde productie-eindcontrole. Geen wijzigingen aan deze
  instellingen op basis van uitsluitend een broncode- of CI-controle.


## Website-statistieken (GoatCounter)

Het CMS heeft een afzonderlijk leesrecht 'Statistieken'. Het masteraccount
heeft toegang; andere accounts krijgen dit alleen na expliciete toewijzing
in Gebruikers. De module heeft zowel een include-guard als de bestaande
Apache-afscherming. Geen nieuwe publieke API-route of trackingcode.

In GoatCounter (https://rc045.goatcounter.com/) maak je bij je account onder
API een token aan met uitsluitend leesrechten voor Statistics. Voeg dit
in de bestaande Coolify-app toe als **runtime**-omgevingsvariabele
**RC045_GOATCOUNTER_TOKEN**. Geen buildvariabele, repositorybestand,
browseropslag of sleutel in de URL. Deel de sleutel niet in een chat of PR.
Herstart/herdeploy de app via de bestaande procedure nadat de runtime-
variabele is ingesteld. De code wijzigt zelf geen hostinginstellingen.
Op de oude FTPS-host is geen token nodig. Zonder geldig geconfigureerd
token toont het tabblad een melding en maakt het geen API-verzoeken.

Via het tabblad wordt op verzoek een periode van 1, 7, 30 of 365 volledige
UTC-dagen (exclusief vandaag) opgehaald, inclusief even lange vorige
periode. Er worden maximaal acht GET-verzoeken aan het vaste GoatCounter-
domein gedaan, in groepen van maximaal drie parallelle verzoeken met
minimaal 1,1 seconde pauze tussen groepen (GoatCounter: vier verzoeken
per seconde). TLS, maximaal 6 seconden per verzoek, geen redirects en
een begrensde response. Geen globale limiter over gelijktijdige sessies;
een HTTP 429 blijft mogelijk. Veilige vaste foutmeldingen onderscheiden
401, 403, 429, ongeldige requests, transport- en providerfouten. Geen
ruwe providerresponse of sleutel in de foutmelding. De API-sleutel blijft in de
server-side Authorization-header. Er is geen permanente statistiekenopslag
of nieuw gegevensschema. De view is no-store via auth.php. Fouten,
ontbrekende gegevens en echte nul worden onderscheiden.

Bron: https://www.goatcounter.com/help/api en
https://www.goatcounter.com/api.html. De totals tellen bezoeken inclusief
events volgens GoatCounter, niet unieke personen over de hele periode.
De trend gebruikt de aangeleverde dagtotalen, bij 365 dagen gegroepeerd
per maand. De detailtabellen tonen maximaal tien resultaten, geen
exhaustieve verdeling; browsertaal is niet de gekozen taalversie.
Schermformaten en besturingssystemen zijn geen betrouwbare exacte
mobiel/desktopclassificatie. Zoekopdrachten en zoekmachinevertoningen
vereisen een afzonderlijke Search Console-koppeling. Er is geen
verandering aan de publieke meetcode of privacyverklaring; actuele
data en tokenrechten moeten na deployment apart gecontroleerd worden.


### Google Search Console (fase 9B)

De afzonderlijke Google-sectie in Statistieken gebruikt hetzelfde expliciete
CMS-leesrecht. Beide diensten hebben een eigen periodeformulier; normaal
wordt uitsluitend de via het formulier gekozen dienst benaderd.
Google vraagt 7, 30, 90 of 365 dagen op in Pacific Time, met einddatum drie
kalenderdagen voor vandaag en dataState=final. Google kan ook oudere dagen
nog niet volledig rapporteren. Totalen voor klikken, vertoningen, CTR en
gemiddelde positie komen uit een ongedimensioneerd verzoek; de maximaal
tien zoekopdrachten, landingspagina's en apparaatcategorieën worden los
opgevraagd. Apparaatcijfers gaan alleen over Google-zoekverkeer.

**Eenmalige configuratie, pas na geslaagde CI en merge:**

1. Maak in Google Cloud een project/serviceaccount aan en activeer de
   Google Search Console API. Geen Cloud IAM-projectrol nodig voor deze
   Search Console-leesactie.
2. Geef het serviceaccount (client_email) bij Search Console > Instellingen
   > Gebruikers en rechten minimaal de benodigde leesrechten op de bestaande
   RC045-property. Begin met beperkte gebruiker; geen eigenaar maken.
3. Maak, als de organisatie dit toestaat, een JSON-sleutel voor dit specifieke
   serviceaccount. Bewaar deze alleen in de bestaande beveiligde omgeving.
   Zet de volledige inhoud als runtimevariabele RC045_GSC_SERVICE_ACCOUNT_JSON
   in Coolify, letterlijk zonder interpolatie en niet beschikbaar tijdens build.
   De JSON-escape-sequenties in private_key moeten intact blijven. Geen bestand
   in de repository, chat, logs, openbare documentroot of CI.
4. De standaardproperty is sc-domain:rc045.nl. Als de bestaande Search
   Console-property een URL-prefix is, zet RC045_GSC_PROPERTY op
   https://rc045.nl/. Alleen deze twee waarden zijn toegestaan.
5. Herdeploy de bestaande Coolify-app. Controleer de Google-sectie in het
   CMS en vergelijk een periode met de Search Console-interface.

De serviceaccount-JWT gebruikt native OpenSSL (RSA SHA-256), alleen de scope
webmasters.readonly, een geldigheid van vijf minuten, geen impersonatie en
het vaste Google OAuth-tokenendpoint. De tijdelijke bearer-token blijft
alleen in het geheugen van één PHP-request. Maximaal één tokenuitwisseling
en vier Search Analytics-verzoeken per Google-opvraging, elk met een
timeout van vier seconden, TLS-verificatie, geen redirects, begrensde
response en vaste veilige fouten. Geen achtergrondjob of opslag van
zoektermen, extra trackingdienst, nieuwe dependency of publieke API-route.
Bij uitgeschakelde sleutelgeneratie geen beleid versoepelen; beoordeel dan
een afzonderlijke OAuth-oplossing.

Documentatie: https://developers.google.com/identity/protocols/oauth2/service-account
en https://developers.google.com/webmaster-tools/v1/searchanalytics/query.
