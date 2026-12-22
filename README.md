# RC045 website

Publieke drietalige verenigingswebsite, CMS en ledenadministratie op PHP
en JavaScript, zonder apart applicatieframework.

## Indeling

| Onderdeel | Bestanden |
|---|---|
| Publieke website | index.php, aanmelden.php, ontstaan.php, baanreglement.php, media.php, fotoboek.php, bedankt.php |
| Landings- en detailpagina's | crawlerbaan.php, basherbaan.php, jump-track.php, gastrijden.php, bericht.php, activiteit.php; gedeelde templates site-landing.php en site-content-detail.php |
| Gedeelde pagina's | site-nav.php, site-footer.php, site-contact.php, site-translations.php, site-translations.json, site-styles.php, site-i18n.js |
| SEO en publieke content | seo-head.php, site-seo.php, site-content.php, sitemap.php, sitemap.xml, robots.txt |
| CMS | beheer.php, beheer-standaarden.php, beheer-hulp.php, beheer-seo.php |
| Leden | leden.php, leden-hulp.php, leden-opslag.php |
| Overige administratie | vergaderingen-opslag.php, taken-opslag.php, operationele-taken-opslag.php, evenementen-opslag.php |
| Auth en opslag | auth.php, data-slot.php, paneel-hulp.php |
| Tests | tests/, .github/workflows/ |

## Lokaal ontwikkelen

PHP 8.x (productie-image: PHP 8.3 met Apache), Node.js 22 en Python 3.
Voor browserchecks worden Chrome/Chromium, Firefox en WebKit gebruikt in CI. PHP-extensies
GD, cURL en mbstring worden gebruikt voor uploads, vertaling en tekstverwerking.
Start in een aparte checkout met `php -S 127.0.0.1:8123 -t .`. De PHP-testserver
past .htaccess niet toe: gebruik rechtstreeks de .php-URL's, houd deze lokaal en
plaats nooit echte ledengegevens of secrets in de testcheckout.

```sh
php tests/administratie-regressie.php
python3 tests/seo-multilingual.py
node --test tests/shared-navigation.test.cjs tests/public-css-centralization.test.cjs tests/contrast-styles.test.cjs
node --check paneel.js
```

De volledige browser-, Apache-, container- en Lighthouse-controles staan in
[.github/workflows/](.github/workflows/). Gebruik voor die controles dezelfde
geïsoleerde, fictieve testdata als CI. De ingebouwde PHP-server is geen
vervanging voor een test van Apache-headers en redirects.

## Productie en data

De productieomgeving is **Coolify**, met https://rc045.nl als canonieke
website. https://rc045.holox.nl is de alternatieve hostnaam; deze hoort
niet afzonderlijk geïndexeerd te worden.

- Coolify bouwt de Docker-image uit de main-branch met [Dockerfile](Dockerfile).
  De build genereert ook de geoptimaliseerde afbeeldingen en fontsubset.
  Bij startup wordt de Git-broncode naar het bestaande dedicated runtimevolume
  op `/var/www/html` gesynchroniseerd. De actuele `.htaccess` komt mee.
- De bestaande [FTPS-workflow](.github/workflows/deploy.yml) naar de oude
  hosting blijft actief. Deze publiceert broncode, niet de actuele
  Coolify-runtimegegevens, en sluit `.htaccess` en `.user.ini` uit.
  Een geslaagde FTPS-deployment bewijst **niet** dat Coolify is bijgewerkt.
- Coolify is de bedoelde enige schrijfomgeving. De oude host is bedoeld
  als standby; controleer de werkelijke standby- en replicatiestatus apart.
  Beschouw deze omgeving niet als een tweede actieve administratie.
- Server-only bestanden en uploadmappen blijven buiten Git en de
  codesynchronisatie, volgens [.dockerignore](.dockerignore),
  [runtime-excludes.txt](scripts/coolify/runtime-excludes.txt) en de
  FTPS-excludes. Openingsuren komen uit `data/contact.json`, contributie
  uit `data/rekentabel.json`. Geen echte persoonsgegevens, credentials,
  wachtwoord-hashes of back-ups in een checkout of testomgeving.

## Controle na merge

1. Controleer de geslaagde PR-workflows op de exacte PR-head en de
   FTPS-workflow op de gemergede main-commit.
2. Controleer afzonderlijk de Coolify-deploymentlog en de gebruikte commit.
   Een webhook of een groene GitHub Action is geen bewijs van een geslaagde
   productie-uitrol op Coolify.
3. Controleer de publieke productiepagina, relevante taalvarianten en
   eventuele gewijzigde bronnen/headers. Bij afgeschermde functies is
   een geautoriseerde controle nodig; verstuur geen testaanmeldingen of
   echte e-mails naar productie.

Zie [Coolify-documentatie](docs/coolify.md) voor de hostingopzet en
[onderhoudsafspraken](docs/architectuur.md) voor de technische architectuur.
De oude migratie- en replicatie-instructies zijn geen opdracht om opnieuw
een migratie uit te voeren.

Zie [integrale eindcontrole (22 december 2026)](docs/eindcontrole.md)
voor het controlebewijs en de resterende operationele acceptatiepunten.
