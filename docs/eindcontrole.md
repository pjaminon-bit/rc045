# Integrale eindcontrole RC045 — 22 december 2026

Dit is de afsluiting van het ontwikkeltraject (fasen 0–8), geen verklaring
dat alle operationele, juridische of beveiligingsrisico's zijn opgelost.
De gecontroleerde baseline is main `853f291100a6af7a8b6dd18c4e78e25587e79179`, na merge
van [PR #163](https://github.com/pjaminon-bit/rc045/pull/163).
De PR-head was `59e02c1cb97970f7c5dcc4b04a0f71d375160a78`.

## Resultaten per fase

| Fase | Resultaat op codeniveau | Resterende verificatie |
| --- | --- | --- |
| 0 Skills | Projectregels, UI- en ECC-skills vastgelegd | Bestaande versiepins behouden |
| 1 Openingstijden | Rooster, weekreset, afwijkende tijdsblokken en veilige fallback | Actueel rooster blijft CMS-inhoud |
| 2 CSP | Volledige bronpolicy en lokale regressies geslaagd | Werkelijke productieheaders en externe diensten |
| 3 Privacy | Interne routes afgeschermd, lokaal socialicoon, inventaris | Bestuursbevestiging privacytekst en vertrouwde proxy |
| 4 UI/toegankelijkheid | Navigatie, formulierfeedback, status en fotocarousel verbeterd; browserchecks groen | Handmatige visuele integrale controle, zoom en echte hulpmiddelen |
| 5 CMS/leden | Bulkselectie, mobiele acties, feedback, submitblokkade en mailretry verbeterd | Geautoriseerde productiecontrole; geen absolute idempotentiegarantie |
| 6 SEO/performance | Servermetadata, taalroutes, sitemap en regressies groen; fotoboek geoptimaliseerd | Search Console, veldmetingen en volledige externe linkcontrole |
| 7 Onderhoudbaarheid | Hostingdocumentatie, MIT-notices, centrale URL-opbouw | HEIC-codecversies, licentie- en kwetsbaarheidsaudit |
| 8 Eindcontrole | Alle getriggerde CI-jobs groen, publieke steekproef uitgevoerd | Open punten hieronder; geen productieacceptatieverklaring |

## Controlebewijs

Alle negen jobs in de vier PR-workflows voor #163 zijn geslaagd:

- [Administratie](https://github.com/pjaminon-bit/rc045/actions/runs/50996210034):
  PHP-administratieregressie, Node (2 geslaagd, 0 gefaald) en HTTP-regressie.
- [Coolify container](https://github.com/pjaminon-bit/rc045/actions/runs/50996209897):
  container-/runtimecontroles en negen Python-tests geslaagd.
- [Publieke navigatie](https://github.com/pjaminon-bit/rc045/actions/runs/50996209955):
  validate (o.a. 9 technische en 15 meertalige SEO-tests), viewport,
  registratie en Chromium, Firefox, WebKit geslaagd. Browserlogs bevestigen
  zeven publieke pagina's in NL/EN/DE, licht/donker en smal/tablet/desktop,
  plus Android in Chromium en iPhone in WebKit. Volledige CSP voor gemockte
  externe bronnen, contact, aanmelding, login en fictieve mastersessie groen.
- [Lighthouse](https://github.com/pjaminon-bit/rc045/actions/runs/50996209927):
  mobiel en desktop geslaagd.
- [Main FTPS-deployment](https://github.com/pjaminon-bit/rc045/actions/runs/50996868368):
  geslaagd. Dit is niet het bewijs van Coolify-uitrol.

Er is geen nieuwe lokale volledige testsuite uitgevoerd; de resultaten
hierboven komen uit de werkelijke GitHub Actions-logs. Geen echte leden,
aanmeldingen, betalingen, e-mails, productiebestanden of wachtwoorden gebruikt.
Geen integrale beoordeling van CI-screenshots of 200% zoom uitgevoerd.

## Laatste Lighthouse-labmeting

| Pagina | Mobiele score | Mobiele LCP | Desktopscore | Desktop-LCP |
| --- | ---: | ---: | ---: | ---: |
| Homepage | 99 | 1,74 s | 100 | 0,43 s |
| Crawlerbaan | 100 | 1,38 s | 100 | 0,52 s |
| Aanmelden | 100 | 1,53 s | 100 | 0,43 s |
| Fotoboek (fixture) | 97 | 2,55 s | 99 | 0,98 s |

Alle scores bleven gelijk aan de baseline van #163. Het mobiele fotoalbum
blijft rond de LCP-grens van 2,5 s. Het is één synthetische labrun per
pagina; geen garantie op werkelijke Core Web Vitals, INP of ranking.

## Publieke productiecontrole

Op 22 december 2026 zijn negen publieke URL's read-only opgevraagd:
home NL/EN/DE, aanmelden, fotoboekoverzicht, Engels albumdetail,
sitemap, bedanktpagina en alternatieve hostnaam rc045.holox.nl.
Alle opvragingen leverden inhoud. Canonicals en talen kwamen overeen
met de gevraagde publieke pagina's. De sitemap bevatte 75 unieke
URL's op rc045.nl, zonder bedanktpagina. Bedankt had noindex, follow
en geen canonical; de alternatieve host verwees canoniek naar rc045.nl.
Eerdere steekproeven in #160 omvatten ook nieuws-, agenda- en landingspagina's.

De leescontrole bewijst niet dat de exacte main-commit op Coolify draait.
De deploymentlog en actieve HTTP-responseheaders zijn niet beschikbaar
via de gebruikte uitleesfunctie; rechtstreeks curl vanuit de lokale
testruntime strandde op DNS-resolutie. Geen claims over werkelijke
productie-CSP of X-Robots-Tag op de alternatieve host.

## Openstaande punten voor operationele acceptatie

| Prioriteit | Punt | Vereiste controle / eigenaar |
| --- | --- | --- |
| Hoog | Coolify-uitrol en CSP | Beheerder vergelijkt deployment-SHA met main, controleert HTTPS, CSP en preview-noindex op beide hostnamen |
| Hoog | Privacyverklaring | Bestuur bevestigt verwerking, bewaartermijnen, ontvangers, verwerkers en rechten; daarna pas publicatie NL/EN/DE |
| Hoog | HEIC-herkomst | Exacte libheif/libde265-versies, corresponderende bron en LGPL-notices achterhalen; versiegebonden beveiligingsadvies beoordelen. Zie vendor/heic2any/RC045-worker.md |
| Hoog | Client-IP | Geautoriseerde controle van REMOTE_ADDR en vertrouwde directe proxy; geen blind vertrouwen in doorgestuurde headers |
| Normaal | Afgeschermde werking | Beheerder controleert bestaande configuratie/rechten en representatieve flows; mutaties alleen in geïsoleerde testomgeving |
| Normaal | Hostingstatus | Bestaande standby, replicatie en webhook controleren; geen migratie, herstelactie of gewijzigde configuratie op basis van dit verslag |
| Normaal | Visuele acceptatie | Handmatig beide thema's, drie talen, smal/desktop, 200% zoom, toetsenbord en schermlezer controleren |
| Normaal | SEO/velddata | Search Console, CrUX indien beschikbaar, externe links en daadwerkelijke sociale previews controleren |

Bij onbevestigde Formspree-ontvangst kan een handmatige retry nog een
dubbele e-mail opleveren. Browservergrendeling voorkomt herhaalde POST
binnen hetzelfde document, niet over verschillende tabbladen. Na herladen
vervalt de tijdelijke mailretry-status; bestaande serverdeduplicatie blijft
van kracht. Zie [architectuur](architectuur.md).

De ontwikkelronde wordt hiermee administratief afgesloten met bovenstaande
open punten. Alleen nieuwe aantoonbare bevindingen of expliciete opdrachten
rechtvaardigen verdere runtimewijzigingen. Geen automatische merge.


## Aanvullende operationele controle — 22 december 2026 (na fase 9)

Baseline main `ca0d31190201b8e93918dc4fddbdd83fd2c9b887`, na merge van
[PR #167](https://github.com/pjaminon-bit/rc045/pull/167). De vier
PR-workflows op head `8d6470e55e734d5036bfb4b3163fe1ea7a6b4527` zijn
als success gecontroleerd: [administratie](https://github.com/pjaminon-bit/rc045/actions/runs/51087724844),
[container](https://github.com/pjaminon-bit/rc045/actions/runs/51087724665),
[publieke navigatie](https://github.com/pjaminon-bit/rc045/actions/runs/51087724972)
en [Lighthouse](https://github.com/pjaminon-bit/rc045/actions/runs/51087724839).
GoatCounter werkt volgens terugmelding van de beheerder na #166.
Google Search Console is toegevoegd op codeniveau, maar niet geconfigureerd
of live getest; de beheerder heeft ingebruikname uitgesteld.

Een nieuwe externe, uitsluitend lezende steekproef leverde de homepage
op beide hostnamen en het aanmeldformulier. Beide publieke pagina's op
rc045.nl hebben geen link naar een privacyverklaring. Beheer en leden
tonen zonder authenticatie uitsluitend hun inloginterface met
noindex/nofollow in de HTML-metadata. Geen formulieren verstuurd, geen
accounts gebruikt. Deze controle zegt niets over de volledige
server-side autorisatie, actieve CSP-headers, cookies of proxyroute.
Rechtstreekse curl-opvraging vanuit de testruntime kon beide hostnamen
niet resolven. De uitleestool biedt geen raw HTTP-responseheaders.

De bestaande [privacyverklaring](privacyverklaring-concept.md) bevat nu
ook een concreet voorgesteld bewaarbeleid ter besluitvorming. Het blijft
intern en wordt niet gepubliceerd vóór bestuursvaststelling. Gebruik
voor de resterende productiecontrole het
[controleprotocol](productie-acceptatie.md); geen herinrichting of
beveiligingswijziging uitsluitend op basis van een ontbrekende meting.
