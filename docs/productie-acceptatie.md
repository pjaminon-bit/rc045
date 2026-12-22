# RC045 — operationele privacy- en beveiligingsacceptatie

**Intern beheerprotocol.** Geen automatisch akkoord of certificering.
De hoofdsite is in gebruik. Voer alleen de lezende controles uit; geen
nieuwe gebruikers, testaanmeldingen, betalingen, e-mails, of mutaties
in productie. De huidige werking van GoatCounter blijft behouden.

## 1. Productieheaders: voer uit vanaf een normaal netwerk

Het volgende commando is bedoeld voor bash op Debian/Linux (bijvoorbeeld
de bestaande Coolify-host). Het doet vijf HTTPS-HEAD-verzoeken en twee
HTTP-HEAD-verzoeken zonder redirects te volgen. Het leest geen body,
cookies, secrets of ledengegevens en wijzigt geen configuratie.
Alleen geselecteerde responseheaders worden weergegeven. Een
verbinding- of HTTP-fout blijft een fout en mag niet als geslaagd
worden afgevinkt. Deel alleen deze gefilterde uitvoer.

```bash
for url in \
  https://rc045.nl/ \
  https://rc045.nl/aanmelden.html \
  https://rc045.nl/beheer.php \
  https://rc045.nl/leden.php \
  https://rc045.holox.nl/ \
  http://rc045.nl/ \
  http://rc045.holox.nl/
do
  printf '\n=== %s ===\n' "$url"
  if headers="$(curl --silent --show-error --head --connect-timeout 5 --max-time 15 "$url")"; then
    printf '%s\n' "$headers" | grep -Ei '^(HTTP/|location:|content-security-policy(-report-only)?:|strict-transport-security:|x-content-type-options:|x-frame-options:|referrer-policy:|permissions-policy:|x-robots-tag:|x-rc045-origin:|cache-control:)'
  else
    printf 'VERBINDING MISLUKT\n'
  fi
done
```


### Interpretatie

| Controle | Verwacht volgens huidige bronconfiguratie |
| --- | --- |
| HTTP | Redirect naar de juiste HTTPS-hostnaam (301/307/308; geen downgrade); geen doorsturen naar een onbekende host |
| HTTPS homepage/aanmelding | 200; afdwingende Content-Security-Policy, geen vervanging door alleen report-only; geen unsafe-inline/unsafe-eval in script-src; object-src none |
| HTTPS beheer/leden | 200 met inlogpagina zonder sessie; strengere CSP met frame-ancestors none, script-src self, connect-src self; cache-control no-store; noindex/nofollow |
| Beide HTTPS-hostnamen | Strict-Transport-Security, nosniff, Referrer-Policy strict-origin-when-cross-origin en beperkte Permissions-Policy |
| Alternatieve hostnaam | X-Robots-Tag noindex, nofollow op HTTPS |
| Coolify | X-RC045-Origin coolify als die header door de proxy wordt doorgelaten; controleer daarnaast de daadwerkelijke commit in de Coolify-deploymentlog |

Vergelijk de **volledige** CSP-directives met de actuele .htaccess en
scripts/coolify/apache.conf. Beheer/leden moeten framing blokkeren:
controleer CSP en X-Frame-Options samen; bij afwijkende of dubbele
headers de herkomst analyseren, niet klakkeloos een uitzondering
toevoegen. HEAD-resultaten zijn geen bewijs dat elke GET, redirect,
foutpagina of ingelogde route hetzelfde gedrag vertoont.
Noteer datum, gecontroleerde deployment-SHA en uitkomst. Herhaal de
controle met een normale browser zonder extensies: geen formulieren
versturen, alleen bestaande publieke pagina's openen, Network/Console
op CSP-fouten controleren en taal, thema, weer, kaart en fotoboek lezen.
Een logincheck zonder sessie is geen controle van alle gebruikersrechten.

## 2. Privé-oppervlakken en tunnel — uitsluitend afgeschermde beheercontrole

- Controleer de actuele Coolify-deployment-SHA, private Tunnel-ingress en
  afwezigheid van een rechtstreeks publiek bereikbare containerpoort.
  Verander de bestaande netwerk-, Cloudflare- of hostinginstellingen niet.
- Gebruik de bestaande geïsoleerde Apache/HTTP-regressies voor directe
  afscherming van helpers, private bestanden, aliassen en methoden.
  Geen live private bestanden downloaden of lezen.
- Laat de beheerder met bestaande, afgeschermde serverinformatie de
  werkelijke directe netwerkpeer en de route van client-IP vaststellen.
  Een hostnaam of de aanwezigheid van CF-Connecting-IP is geen bewijs
  van vertrouwen. Geen IP's, headers met sessiegegevens, logs of secrets
  in GitHub of chat plaatsen.
- Behoud de huidige login- en aanmeldlimieten totdat peer en
  headerverwerking zijn bevestigd. Een latere proxywijziging vereist
  afzonderlijke fixtures voor vertrouwde/onvertrouwde peer, ongeldige
  en meervoudige headers, IPv4/IPv6 en de bestaande rate limits.
- Controleer met bestaande autorisaties de benodigde beheerrechten.
  Gebruik een afzonderlijke geïsoleerde omgeving voor muterende tests.
  Geen wachtwoorden opnieuw instellen om te testen.

## 3. Privacyverklaring — bestuursbesluit

Gebruik het bestaande [concept](privacyverklaring-concept.md) met
het voorgestelde bewaarbeleid. Bevestig de zeven open besluitpunten,
waaronder officiële verenigingsgegevens, grondslagen, leveranciers
(ook Formspree en mailbox), werkelijke bewaartermijnen, beeldpublicatie
en minderjarigen, browseropslag en de afhandeling van privacyverzoeken.
Bewaar contracten en persoonsgegevens alleen intern, niet in de repo.

Na feitelijke en juridische review pas een afzonderlijke publicatie-PR:
NL/EN/DE, footerlink, informatie direct bij contact en aanmelding,
toegankelijke pagina in beide thema's. Geen generieke toestemmingscheckbox
toevoegen als vervanging voor de informatieplicht. Test de privacyroute
en voorkom publicatie van conceptvelden. Geen automatische verwijdering
of wijziging aan bestaande back-ups.

## 4. Acceptatiestatus

- [x] Bronconfiguratie en exacte CI-resultaten gecontroleerd na #167.
- [x] Read-only publieke steekproef en inlogschermen gecontroleerd.
- [x] GoatCounter werkt volgens de beheerder.
- [ ] Werkelijke HTTP-headers en exacte Coolify-SHA bevestigd.
- [ ] Werkelijke Tunnel-/client-IP-route vastgesteld.
- [ ] Bestuursbesluit en leveranciers-/bewaarbeleid bevestigd.
- [ ] Definitieve privacyverklaring gepubliceerd en getest.
- [ ] Handmatige visuele, toetsenbord- en toegankelijkheidscontrole.

Search Console blijft buiten ingebruikname zolang de beheerder deze
uitstelt. De ontwikkelstop betreft verdere grote functionaliteit; concrete
bevestigde problemen kunnen afzonderlijk worden opgelost.
