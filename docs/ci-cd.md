# CI/CD en branchbeveiliging

## Controles en deployment

Alle pull requests krijgen de administratie- en navigatiecontroles. De workflow
**RC045 - FTPS deployment** roept dezelfde workflows op voor de exacte commit
die naar productie gaat. Alleen een geslaagde run op main kan uploaden; een
verouderde commit wordt vlak voor de upload geweigerd. De handmatige FTP-test
is alleen op main beschikbaar en deelt het productieslot met de deployment.
Radio-smoketests zonder externe diensten zijn onderdeel van de administratiecheck.
Externe radio-stream- en artworkcontroles blijven diagnostisch (niet blokkerend).

## Eenmalig in GitHub instellen

Repository Settings → Rules → Rulesets (of Settings → Branches):

- Doelbranch: main. Regel actief maken.
- Pull request verplicht; geen verplichte tweede reviewer zolang er één beheerder is.
- Force pushes en verwijderen van main blokkeren.
- Vereis de succesvolle PR-checks voor administratie, validate en viewport
  (gebruik exact de namen die GitHub toont na de eerste geslaagde PR-run).
- Geen pathfilters voor deze verplichte checks. Geen deploymentcheck verplicht
  maken: die hoort alleen op main te draaien.

Deze instellingen kunnen niet via een pull request worden geactiveerd.
Controleer ook of de FTP-secrets alleen beschikbaar zijn voor vertrouwde
workflows; gebruik desgewenst een GitHub Environment met branchrestrictie main
na verificatie van de bestaande secretconfiguratie.

## Herstel

Bij rood: niet mergen; lees de joblog en corrigeer de broncode. Bij een
productiefout: maak een revert-PR, test die en merge naar main. Herstel
server-only data uitsluitend met een gecontroleerde back-up; een Git-revert
herstelt geen ledengegevens. .htaccess en .user.ini zijn handmatig beheerde
serverbestanden en worden niet via FTPS overschreven.
