# RC045 website

Publieke drietalige verenigingswebsite, CMS en ledenadministratie op PHP
en JavaScript, zonder apart applicatieframework.

## Indeling

| Onderdeel | Bestanden |
|---|---|
| Publieke website | index.php, aanmelden.php, ontstaan.php, baanreglement.php, media.php, fotoboek.php, bedankt.php |
| Gedeelde pagina's | site-nav.php, seo-head.php, site-contact.php, site-styles.php, site-i18n.js |
| CMS | beheer.php, beheer-standaarden.php, beheer-hulp.php |
| Leden | leden.php, leden-hulp.php, leden-opslag.php |
| Overige administratie | vergaderingen-opslag.php, taken-opslag.php, operationele-taken-opslag.php, evenementen-opslag.php |
| Auth en opslag | auth.php, data-slot.php, paneel-hulp.php |
| Radio | radio.html, radio-sw.js, be-nowplaying.php, vrt-nowplaying.php, radio-artwork.php |
| Tests | tests/, .github/workflows/ |

## Lokaal ontwikkelen

PHP 8.x, Node.js 22 en (voor browserchecks) Chrome/Chromium. PHP-extensies
GD, cURL en mbstring worden gebruikt voor uploads, vertaling en tekstverwerking.
Start in een aparte checkout met `php -S 127.0.0.1:8123 -t .`. De PHP-testserver
past .htaccess niet toe: gebruik rechtstreeks de .php-URL's, houd deze lokaal en
plaats nooit echte ledengegevens of secrets in de testcheckout.

```sh
php tests/administratie-regressie.php
node --test tests/shared-navigation.test.cjs tests/public-css-centralization.test.cjs tests/contrast-styles.test.cjs
node --check paneel.js
```

## Productie en data

Main wordt via FTPS gepubliceerd. Server-only bestanden (zie .gitignore
en de deploy-excludes) worden uitsluitend op de host beheerd. Plaats echte
wachtwoord-hashes, API-sleutels, ledengegevens en backups nooit in Git.
Openingsuren komen uit data/contact.json; contributie uit data/rekentabel.json.
De bestaande .htaccess en .user.ini worden niet door deployments vervangen.
Zie docs/architectuur.md voor onderhoudsafspraken.
