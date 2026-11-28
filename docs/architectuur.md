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
