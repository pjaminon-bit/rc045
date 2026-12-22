# RC045 op Coolify

## Huidige situatie

Sinds de productiecutover draait rc045.nl op Coolify met dezelfde
main-branch als de bestaande FTPS-publicatie naar de oude host (Centio).
De alternatieve hostnaam rc045.holox.nl wijst naar de publieke website en
hoort niet apart geïndexeerd te worden. De Docker-image bevat geen
productiedata of secrets; deze staan in het dedicated runtimevolume.

Coolify is de bedoelde enige schrijfomgeving. FTPS-publicatie naar de
oude hosting is een afzonderlijke code-deployment, niet de Coolify-uitrol
of een bewijs van actuele datareplicatie. De werkelijk ingestelde webhook,
standby-marker, replicatietimer en proxyconfiguratie moeten afzonderlijk
in de afgeschermde beheeromgeving worden gecontroleerd.

**De oorspronkelijke migratie- en replicatie-instructies hieronder zijn
naslag voor de hostingopzet. Voer ze niet opnieuw uit op de bestaande
productieomgeving.** Er is geen wijziging aan bestaande configuratie,
back-up-, herstel- of replicatieprocedures beoogd.

## Coolify-configuratie

- Public Repository: https://github.com/pjaminon-bit/rc045
- Branch main, Dockerfile /Dockerfile, base directory /, interne poort 80.
- Dedicated **Volume Mount**, destination path /var/www/html, storage name
  rc045-runtime. Gebruik een nieuw leeg volume; deel dit niet met andere apps.
- Advanced: Container naming = Consistent name (no rolling updates).
  Geen replicas of parallelle preview-deployments op dit volume. Een korte
  onderbreking tijdens herdeploy is een gevolg van deze opzet.
- De oorspronkelijke inrichting begon met https://rc045.holox.nl; productie
  gebruikt nu https://rc045.nl. De container accepteert de oorspronkelijke HTTPS-indicatie in
  CF-Visitor voor de drie bekende hostnamen wanneer de tussenproxy
  X-Forwarded-Proto op http zet. Gebruik uitsluitend private Tunnel-ingress,
  geen publieke port mapping. Dwing HTTPS ook af aan de Cloudflare-edge. Beveilig de testomgeving met Cloudflare Access voordat echte
  gegevens worden geïmporteerd. De testhost krijgt ook noindex.
- Health check: HTTP GET / met header X-Forwarded-Proto: https (of de
  ingebouwde Docker-healthcheck). Controleer dat de healthcheck geen redirect
  naar de productiehost volgt.
- De beoogde automatische deployment gebruikt een GitHub push-webhook
  met signature secret voor main. Controleer de bestaande instelling en
  deploymentlog; richt geen tweede webhook in op basis van dit document.

## Opslag (oorspronkelijke inrichting en migratienaslag)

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
met main. Controleer daarna de publieke productiewebsite en relevante
gewijzigde functies. Gebruik geen echte testaanmeldingen of ledengegevens
in de testomgeving.
Een succesvolle webhook-levering alleen bewijst nog geen succesvolle deployment.

## Eenrichtingsreplicatie naar Centio (bestaande procedure, niet opnieuw uitvoeren)

Na bevestigde cutover blijft Coolify de enige schrijfomgeving. De standby-marker
data-backups/.rc045-standby blokkeert beheer, ledenpagina en registratie op
Centio. Controleer dit rechtstreeks op de Centio-origin, niet via de nieuwe DNS.
Een gewone GET van de publieke site blijft beschikbaar. Wacht tot bestaande
verzoeken zijn afgerond voordat de eerste gegevensvergelijking plaatsvindt.

Installeer op de Coolify-host (Python 3.11+) de drie bestanden uit scripts/coolify
(sync-runtime.py en beide systemd-units). Gebruik configure om de FTPS-gegevens
uitsluitend lokaal in /etc/rc045-sync/config.json (root, 0600) te bewaren.
De GitHub-secret is niet uitleesbaar via GitHub. Gebruik zo nodig een apart
FTPS-account met toegang tot alleen de RC045-webroot.

1. Bevestig eerst de publieke route en veilige Centio-origin.
2. Voer freeze-centio --confirm-live-coolify uit. Controleer Centio 503 op
   de beheer- en ledenpagina en het registratie-endpoint.
3. Voer baseline --archive /home/pascal/rc045-migratie/rc045-runtime.tar.gz uit.
   Dit vergelijkt Centio met de oorspronkelijke export, niet met mogelijk
   nieuwere Coolify-data. Bij verschillen stoppen en handmatig reconciliëren.
4. Voer audit uit (leest en vergelijkt alle gerepliceerde bestanden).
5. Pas daarna touch /var/lib/rc045-sync/enabled en handmatig sync uitvoeren.
   Controleer het resultaat en activeer vervolgens de systemd-timer.
6. Monitor systemctl status rc045-sync.timer en journalctl -u rc045-sync.service.

De replicatie kopieert CMS-JSON, foto's, sponsorlogo's, gebruikersconfiguratie
en administraties. Sessies, lockouts, aanmeldlimieten, lokale logboeken en
historische backups blijven per host gescheiden. Nieuwe onbekende bestanden
worden niet blind gepubliceerd. Uitvoering gebruikt TLS, gecontroleerde
bestandshashes, afgeschermde tijdelijke uploads en rename zonder delete-fallback.
Bij remote drift stopt de taak. Volledige audit kan handmatig worden uitgevoerd;
normale cycles gebruiken MLSD metadata voor ongewijzigde bestanden.
De preimages worden lokaal bewaard in /var/lib/rc045-sync/recovery; maak ook een
externe backup en spreek een bewaartermijn af. Verwijderde bestanden blijven
in de afgeschermde Centio-backupmap. Geen automatische failover; stop de timer
en verwijder enabled voordat Centio ooit weer schrijfomgeving wordt.
Bij gedeeltelijk mislukte replicatie eerst herstellen/auditen.
Een succesvolle synchronisatie is geen transactionele snapshot over FTPS:
een storing tijdens replicatie kan handmatig herstel vereisen.
