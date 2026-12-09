# Parallel hosten op Coolify

Centio blijft via de bestaande FTPS-workflow publiceren. De Docker-image
gebruikt dezelfde main-branch en bevat geen productiedata of secrets.
De testomgeving moet eerst zonder echte ledengegevens worden getest.

## Coolify-configuratie

- Public Repository: https://github.com/pjaminon-bit/rc045
- Branch main, Dockerfile /Dockerfile, base directory /, interne poort 80.
- Dedicated **Volume Mount**, destination path /var/www/html, storage name
  rc045-runtime. Gebruik een nieuw leeg volume; deel dit niet met andere apps.
- Advanced: Container naming = Consistent name (no rolling updates).
  Geen replicas of parallelle preview-deployments op dit volume. Een korte
  onderbreking tijdens herdeploy is bewust acceptabel voor deze tijdelijke host.
- Begin met https://rc045.holox.nl; pas Cloudflare Tunnel en proxy-headers
  daarop aan. De container accepteert de oorspronkelijke HTTPS-indicatie in
  CF-Visitor voor de drie bekende hostnamen wanneer de tussenproxy
  X-Forwarded-Proto op http zet. Gebruik uitsluitend private Tunnel-ingress,
  geen publieke port mapping. Dwing HTTPS ook af aan de Cloudflare-edge. Beveilig de testomgeving met Cloudflare Access voordat echte
  gegevens worden geïmporteerd. De testhost krijgt ook noindex.
- Health check: HTTP GET / met header X-Forwarded-Proto: https (of de
  ingebouwde Docker-healthcheck). Controleer dat de healthcheck geen redirect
  naar de productiehost volgt.
- Automatische deployment: configureer een manual GitHub push webhook,
  met signature secret, voor main. Activeer deze pas na de eerste tests.

## Opslag

De huidige PHP-code gebruikt vaste paden relatief aan de webroot en
atomische vervanging van bestanden. Daarom mounten we één dedicated
webrootvolume. Bij startup synchroniseert rsync de Git-broncode, verwijdert
verouderde code en laat alle paden in scripts/coolify/runtime-excludes.txt
ongemoeid. De startup weigert een niet-leeg ongemarkeerd volume of een
ontbrekende mount. Importeer data pas nadat het nieuwe volume is geïnitialiseerd.
Geen andere server-only bestanden in de webroot plaatsen zonder eerst de
exclusions en Apache-afscherming te beoordelen.

Maak een aparte back-up van de Centio-data en de Coolify-runtime buiten
de Coolify-server. Kopieer uitsluitend de bekende server-only bestanden
en uploadmappen, inclusief configuratie, via een beveiligde verbinding,
nooit naar Git. Controleer de bestanden op onverwachte symlinks, vergelijk
de productie-.htaccess en PHP-instellingen en controleer eigenaarschap
(www-data) en permissies. Het volume zelf is geen back-up.

Voor de productiecutover moeten ledenadministratie, beheer, uploads,
aanmeldingen, eventuele externe mail/formulierintegraties, vertalingen,
directe afscherming van privébestanden en een herdeploy getest zijn.
Stop writes op Centio tijdens de finale export/import en DNS-cutover.
Na cutover is Coolify de enige schrijfomgeving. Centio krijgt wel dezelfde
broncode maar geen live datasync. Voor terugval eerst writes stoppen en
de actuele runtimegegevens terugkopiëren; alleen DNS terugzetten zou
leden- en CMS-wijzigingen kunnen verliezen. Laat MX/SPF/DKIM/DMARC ongemoeid.

## Webhook-controle

Controleer na een merge naar main zowel de FTPS-workflow in GitHub Actions
als de deploymentlog in Coolify. Vergelijk de commit-SHA van beide deployments
met main. Controleer daarna de testwebsite en de geïmporteerde CMS-inhoud.
Een succesvolle webhook-levering alleen bewijst nog geen succesvolle deployment.
