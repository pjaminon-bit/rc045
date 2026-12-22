<?php
// Alleen tijdelijke fixtures; nooit live data.
date_default_timezone_set('Europe/Amsterdam');
require_once __DIR__ . '/../leden-opslag.php';
require_once __DIR__ . '/../paneel-hulp.php';
require_once __DIR__ . '/../site-contact.php';
require_once __DIR__ . '/../leden-hulp.php';
function verwacht($waar, $melding) {
  if (!$waar) { fwrite(STDERR, $melding . PHP_EOL); exit(1); }
}
$legacy = ['jaar'=>2026, 'jeugd_jaarbedrag'=>50, 'senior_jaarbedrag'=>100, 'jeugd_jaarbedrag_volgend'=>50, 'senior_jaarbedrag_volgend'=>100];
$nov = rekentabelNormaliseer($legacy, new DateTimeImmutable('2026-11-30'));
$dec = rekentabelNormaliseer($legacy, new DateTimeImmutable('2026-12-01'));
$jan = rekentabelNormaliseer($legacy, new DateTimeImmutable('2027-01-01'));
verwacht(rekentabelJaarbedrag($nov,true,2026) === 50.0 && rekentabelJaarbedrag($nov,false,2026) === 100.0, '2026 blijft intact');
verwacht(rekentabelJaarbedrag($nov,true,2027) === 58.0 && rekentabelJaarbedrag($nov,false,2027) === 115.0, '2027 vastgestelde bedragen, ook bij oud serverbestand');
$oudOpgeslagen = array_merge($legacy, ['tariefversie'=>2027, 'inschrijfkosten'=>12, 'extra'=>'behouden']);
$hersteld = rekentabelNormaliseer($oudOpgeslagen, new DateTimeImmutable('2026-12-09'));
verwacht($hersteld['jeugd_jaarbedrag_volgend'] === 58.0 && $hersteld['senior_jaarbedrag_volgend'] === 115.0 && $hersteld['inschrijfkosten'] === 12 && $hersteld['extra'] === 'behouden', 'Oude opgeslagen versie corrigeren, overige instellingen behouden');
verwacht(rekentabelPresentatieJaar($nov, new DateTimeImmutable('2026-11-30')) === 2026 && rekentabelPresentatieJaar($dec, new DateTimeImmutable('2026-12-09')) === 2027 && rekentabelPresentatieJaar($jan, new DateTimeImmutable('2027-01-01')) === 2027, 'Homepage toont aankomend vastgesteld jaar in december');
$latereInvoer = rekentabelMetInvoer($hersteld, ['jaar'=>2026,'jeugd_jaarbedrag'=>50,'senior_jaarbedrag'=>100,'jeugd_jaarbedrag_volgend'=>59,'senior_jaarbedrag_volgend'=>116]);
verwacht(rekentabelNormaliseer($latereInvoer, new DateTimeImmutable('2026-12-09'))['senior_jaarbedrag_volgend'] === 116.0, 'Latere beheerwijziging blijft mogelijk');
verwacht(rekentabelBetaaljaren(new DateTimeImmutable('2026-11-30')) === '2026', 'Betaalreferentie november');
verwacht(rekentabelBetaaljaren(new DateTimeImmutable('2026-12-01')) === '2026 / 2027', 'Betaalreferentie december');
verwacht(rekentabelBetaaljaren(new DateTimeImmutable('2027-01-01')) === '2027', 'Betaalreferentie jaarwisseling');
verwacht(rekentabelBetaaljaren(new DateTimeImmutable('2027-12-31')) === '2027 / 2028', 'Betaalreferentie volgend december');
$jeugdDecember = rekentabelAanmelding($dec,'2015-01-01',new DateTimeImmutable('2026-12-01'));
$seniorDecember = rekentabelAanmelding($dec,'2000-01-01',new DateTimeImmutable('2026-12-01'));
$overgang = rekentabelAanmelding($dec,'2010-07-01',new DateTimeImmutable('2026-12-01'));
verwacht($jeugdDecember['contributie'] === 0.0 && $jeugdDecember['totaal'] === 68.0 && $jeugdDecember['volgend_bedrag'] === 58.0 && $jeugdDecember['volgend_nu_te_betalen'] === true, 'December jeugd');
verwacht($seniorDecember['volgend_bedrag'] === 115.0 && $seniorDecember['totaal'] === 125.0 && $overgang['totaal'] === 125.0 && $overgang['volgend_jeugd'] === false && $overgang['volgend_bedrag'] === 115.0, 'December senior en leeftijdsovergang');
verwacht($jan['jaar'] === 2027 && $jan['jeugd_jaarbedrag'] === 58.0 && $jan['senior_jaarbedrag'] === 115.0 && rekentabelJaarbedrag($jan,true,2026) === 50.0, 'Jaarwisseling bewaart 2026');
verwacht(rekentabelAanmelding($jan,'2015-01-01',new DateTimeImmutable('2027-01-01'))['contributie'] === 53.0, '2027 pro rata bestaande afrondingsregel');
$opgeslagenTarief = rekentabelMetInvoer($jan, ['jaar'=>2027,'jeugd_jaarbedrag'=>58.0,'senior_jaarbedrag'=>115,'jeugd_jaarbedrag_volgend'=>'','senior_jaarbedrag_volgend'=>'']);
verwacht(rekentabelNormaliseer($opgeslagenTarief,new DateTimeImmutable('2027-06-01'))['jeugd_jaarbedrag'] === 58.0, 'Opslag behoudt centen');
$rt = array_merge($rekentabelStandaard, ['jaar' => 2026, 'jeugd_jaarbedrag_volgend' => 60, 'senior_jaarbedrag_volgend' => 120]);
$q = rekentabelAanmelding($rt, '2010-07-01', new DateTimeImmutable('2026-11-28'));
verwacht($q['jeugd'] === true && $q['contributie'] === 4.0 && $q['inschrijfgeld'] === 10.0 && $q['totaal'] === 14.0, 'Jeugd / pro rata november');
verwacht($q['volgend_bedrag'] === 120.0, 'Volgend jaar senior');
$q = rekentabelAanmelding($rt, '2000-01-01', new DateTimeImmutable('2026-12-01'));
verwacht($q['contributie'] === 0.0 && $q['totaal'] === 130.0 && $q['volgend_nu_te_betalen'] === true, 'December inschrijfgeld en volgend jaar');
$q = rekentabelAanmelding($rt, '2011-01-01', new DateTimeImmutable('2026-01-01'));
verwacht($q['jeugd'] === true && $q['volgend_bedrag'] === 120.0, 'Leeftijd op 1 januari');
$q = rekentabelAanmelding($rt, '2010-01-01', new DateTimeImmutable('2026-01-01'));
verwacht($q['jeugd'] === false && $q['contributie'] === 92.0, 'Senior in januari');
$gratis = array_merge($rt, ['jeugd_jaarbedrag' => 0, 'inschrijfkosten' => 0]);
$q = rekentabelAanmelding($gratis, '2015-01-01', new DateTimeImmutable('2026-11-28'));
verwacht($q['totaal'] === 0.0, 'Gratis tarief blijft nul');
// De daadwerkelijke CMS-weergave gebruikt dezelfde bedragen en toont ook onbekende tarieven.
define('RC045_BEHEER_MODULES',true);
$toegestaneTabs = ['rekentabel'];
require __DIR__.'/../beheer-rekentabel.php';
ob_start(); rc045RekentabelToon($dec,$maandNamen,12); $weergave = ob_get_clean();
verwacht(strpos($weergave,'Contributie 2026</th><td>€0</td><td>€0</td>')!==false, 'December lopend jaar nul apart zichtbaar');
verwacht(strpos($weergave,'data-reken-totaal="jeugd">€68</td>')!==false && strpos($weergave,'data-reken-totaal="volwassenen">€125</td>')!==false,'December CMS-totalen gelijk aan aanmelding');
verwacht(strpos($weergave,'Contributie 2028')!==false && strpos($weergave,'Voorlopig: de betreffende contributie voor 2028')!==false,'Onbekend 2028-tarief zichtbaar voorlopig');
$met2028 = $dec; $met2028['jaarbedragen'][2028] = ['jeugd_jaarbedrag'=>61.5,'senior_jaarbedrag'=>0];
ob_start(); rc045RekentabelToon($met2028,$maandNamen,12); $weergave2028 = ob_get_clean();
verwacht(strpos($weergave2028,'data-reken-totaal="jeugd">€71,50</td>')!==false && strpos($weergave2028,'data-reken-totaal="volwassenen">€10</td>')!==false,'Vastgesteld 2028-tarief inclusief nul en centen');
verwacht(strpos($weergave2028,'Voorlopig: de betreffende contributie voor 2028')===false,'Vastgestelde tarieven niet voorlopig');
// Onvolledige of corrupte contactgegevens mogen geen fictieve openingstijden publiceren.
$onbekendRooster = ['van'=>'--:--','tot'=>'--:--','status'=>'bekend_vrijdag','status_tot'=>''];
$onbekendPad = tempnam(sys_get_temp_dir(), 'rc045-uren-');
try {
  foreach (['', '{ongeldige-json', '{}', '{"openingstijden":null}', '{"openingstijden":"ongeldig"}'] as $inhoud) {
    file_put_contents($onbekendPad, $inhoud);
    $gelezen = rc045ContactLees($onbekendPad);
    foreach ($gelezen['openingstijden'] as $waarden) verwacht($waarden === $onbekendRooster, 'Onbruikbaar rooster: tijden onbekend');
    verwacht(rc045OpeningstijdenSchema($gelezen) === [], 'Onbruikbaar rooster: geen SEO-uren');
    verwacht($gelezen['email'] === rc045ContactStandaard()['email'], 'Contactterugval blijft beschikbaar');
  }
  $deel = ['openingstijden'=>[
    'woensdag'=>['van'=>'19:00','tot'=>'22:00','status'=>'animo'],
    'zaterdag'=>['van'=>'10:00'],
    'zondag'=>['van'=>'15:00','tot'=>'10:00','status'=>'open']
  ]];
  file_put_contents($onbekendPad, json_encode($deel));
  $gelezen = rc045ContactLees($onbekendPad);
  verwacht($gelezen['openingstijden']['woensdag']['van'] === '19:00', 'Geldige dag behouden');
  verwacht($gelezen['openingstijden']['zaterdag'] === $onbekendRooster, 'Ontbrekende eindtijd niet aanvullen');
  verwacht($gelezen['openingstijden']['zondag'] === $onbekendRooster, 'Omgekeerde tijd onbekend');
  verwacht(rc045OpeningstijdenSchema($gelezen) === [], 'Geen fictieve weekenduren');
  $deel['openingstijden']['zaterdag'] = ['van'=>'10:00','tot'=>'15:00','status'=>'onbekend'];
  file_put_contents($onbekendPad, json_encode($deel));
  verwacht(rc045ContactLees($onbekendPad)['openingstijden']['zaterdag'] === $onbekendRooster, 'Ongeldige status niet als open beschouwen');
  $deel['openingstijden']['zaterdag'] = ['van'=>'10:00','tot'=>'15:00','status'=>'open'];
  foreach (['31-02-2026 10:00', 'geen datum', ['ongeldig']] as $ongeldigeDatum) {
    $deel['openingstijden_bijgewerkt'] = $ongeldigeDatum;
    file_put_contents($onbekendPad, json_encode($deel));
    $gelezen = rc045ContactLees($onbekendPad);
    verwacht($gelezen['openingstijden']['zaterdag'] === $onbekendRooster, 'Ongeldige publicatiedatum: geen openingstijden');
    verwacht($gelezen['openingstijden_bijgewerkt'] === '', 'Ongeldige publicatiedatum wordt niet weergegeven door PHP');
  }
  unlink($onbekendPad);
  $gelezen = rc045ContactLees($onbekendPad);
  foreach ($gelezen['openingstijden'] as $waarden) verwacht($waarden === $onbekendRooster, 'Ontbrekend bestand: tijden onbekend');
} finally { if (is_file($onbekendPad)) unlink($onbekendPad); }

$rooster = rc045ContactStandaard();
$rooster['openingstijden_bijgewerkt'] = '14-12-2026 09:02';
$tz = new DateTimeZone('Europe/Amsterdam');
$moment = fn($s) => new DateTimeImmutable($s, $tz);
$reset = rc045Weekrooster($rooster, $moment('2026-12-18 13:15'));
verwacht($reset['openingstijden_bijgewerkt'] === '14-12-2026 09:02', 'Vervroegde reset behoudt wijzigingstijd');
foreach ($reset['openingstijden'] as $waarden) {
  verwacht($waarden === ['van'=>'--:--','tot'=>'--:--','status'=>'bekend_vrijdag','status_tot'=>''], 'Alle dagen onbekend');
}
verwacht(rc045TijdblokkenHtml($reset['openingstijden']['zaterdag'], 'zaterdag') === '--:--', 'Eén placeholder');
verwacht(rc045OpeningstijdenSchema($reset, $moment('2026-12-19')) === [], 'Geen fictieve uren in SEO');
$rooster['openingstijden_bijgewerkt'] = '18-12-2026 14:00';
verwacht(rc045Weekrooster($rooster, $moment('2026-12-20 19:59')) === $rooster, 'Zondag voor 20 uur geen reset');
$reset = rc045Weekrooster($rooster, $moment('2026-12-20 20:00'));
verwacht($reset['openingstijden']['zondag']['van'] === '--:--' && $reset['openingstijden_bijgewerkt'] === $rooster['openingstijden_bijgewerkt'], 'Zondag exact 20 uur reset zonder wijzigingstijd');
verwacht(rc045Weekrooster($rooster, $moment('2026-12-26 10:00')) === $reset, 'Geen herleving oude uren na vrijdag');
$rooster['openingstijden_bijgewerkt'] = '20-12-2026 20:00';
verwacht(rc045Weekrooster($rooster, $moment('2026-12-21')) === $rooster, 'Handmatige wijziging op de nieuwe week blijft behouden');
$rooster['openingstijden_bijgewerkt'] = '27-03-2027 10:00';
verwacht(rc045Weekrooster($rooster, $moment('2027-03-28 19:59')) === $rooster, 'Zomertijd voor weekgrens');
verwacht(rc045Weekrooster($rooster, $moment('2027-03-28 20:00'))['openingstijden']['woensdag']['van'] === '--:--', 'Zomertijd na weekgrens');

$contact = rc045ContactStandaard();
verwacht(count(rc045OpeningstijdenSchema($contact)) === 2, 'Normale weekenduren');
$contact['openingstijden']['zaterdag']['status'] = 'onderhoud';
verwacht(count(rc045OpeningstijdenSchema($contact)) === 1, 'Gesloten dag niet in SEO-schema');
$contact['openingstijden']['zaterdag']['status_tot'] = '2026-01-01T20:00:00+01:00';
verwacht(count(rc045OpeningstijdenSchema($contact, new DateTimeImmutable('2026-01-02'))) === 2, 'Verlopen sluiting');
$contact = rc045ContactStandaard();
$dag = new DateTimeImmutable('2026-12-13 12:00:00', new DateTimeZone('Europe/Amsterdam'));
$afwijking = ['datum'=>'2026-12-13','blokken'=>[
  ['van'=>'10:00','tot'=>'14:00','status'=>'open'],
  ['van'=>'15:00','tot'=>'19:00','status'=>'leden']
]];
$contact['openingstijden']['zondag']['tijdblokken'] = $afwijking;
verwacht(count(rc045Tijdblokken($contact['openingstijden']['zondag'], 'zondag', $dag)) === 2, 'Twee eenmalige tijdsblokken');
$schema = rc045OpeningstijdenSchema($contact, $dag);
verwacht(count($schema) === 2 && $schema[1]['opens'] === '10:00' && $schema[1]['closes'] === '14:00' && $schema[1]['validThrough'] === '2026-12-13', 'SEO vermeldt alleen openbare uren op evenementdatum');
verwacht(rc045Tijdblokken($contact['openingstijden']['zondag'], 'zondag', $dag->modify('+1 day')) === [], 'Afwijking vervalt na evenement');
verwacht(rc045OpeningstijdenSchema($contact, $dag->modify('+1 day'))[1]['closes'] === '15:00', 'Normaal rooster hersteld');
$overlap = $afwijking;
$overlap['blokken'][1]['van'] = '13:59';
verwacht(rc045NormaliseerTijdblokken($overlap, 'zondag', $dag) === null, 'Overlap geweigerd');
verwacht(rc045NormaliseerTijdblokken($afwijking, 'zaterdag', $dag) === null, 'Verkeerde weekdag geweigerd');
$ongeldig = $afwijking;
$ongeldig['blokken'][1]['status'] = 'onbekend';
verwacht(rc045NormaliseerTijdblokken($ongeldig, 'zondag', $dag) === null, 'Onbekende toegang geweigerd');
// Test de echte formulierstructuur met een leeg optioneel derde blok.
$vrijdag = $dag->modify('-2 days');
$formulier = $afwijking;
$formulier['actief'] = '1';
$formulier['blokken'][] = ['van'=>'','tot'=>'','status'=>'open'];
parse_str(http_build_query(['tijdblokken'=>['zondag'=>$formulier]]), $post);
$opgeslagenBlokken = rc045TijdblokkenUitFormulier($post['tijdblokken']['zondag'], 'zondag', $vrijdag);
verwacht($opgeslagenBlokken === $afwijking, 'Zondag: twee blokken uit formulier met leeg derde blok');
$contact['openingstijden']['zondag']['tijdblokken'] = $opgeslagenBlokken;
$contactPad = tempnam(sys_get_temp_dir(), 'rc045-contact-');
try {
  verwacht(dataSchrijfAtomair($contactPad, json_encode($contact)), 'Zondag: tijdelijke contactopslag');
  $herlezen = rc045ContactLees($contactPad);
  verwacht($herlezen['openingstijden']['zondag']['tijdblokken'] === $afwijking, 'Zondag: blokken na opslag opnieuw gelezen');
  verwacht($herlezen['openingstijden']['zondag']['tot'] === '15:00', 'Regulier rooster blijft behouden');
} finally { unlink($contactPad); }
$formulier['blokken'][2]['van'] = '19:30';
verwacht(rc045TijdblokkenUitFormulier($formulier, 'zondag', $vrijdag) === false, 'Half ingevuld derde blok geweigerd');
$formulier['blokken'][2]['tot'] = '20:00';
verwacht(count(rc045TijdblokkenUitFormulier($formulier, 'zondag', $vrijdag)['blokken']) === 3, 'Volledig derde blok geaccepteerd');
unset($formulier['actief']);
verwacht(rc045TijdblokkenUitFormulier($formulier, 'zondag', $vrijdag) === null, 'Expliciet uitgeschakelde uitzondering niet opgeslagen');
verwacht(ledenCsvVeiligeCel('=1+1') === "'=1+1", 'CSV-formule afschermen');
$map = sys_get_temp_dir() . '/rc045-test-' . bin2hex(random_bytes(6));
mkdir($map, 0700);
try {
  $pad = $map . '/data.json';
  $store = $map . '/intern.php';
  verwacht(dataLeesAdministratie($store, 'leden', ['leden'=>[]]) === ['leden'=>[]], 'Ontbrekend bestand gebruikt standaard');
  verwacht(dataSchrijfAdministratie($store, "<?php exit; ?>\n", ['leden'=>[['nummer'=>1]],'volgnummer'=>1]), 'Gedeelde administratieopslag');
  $gelezen = dataLeesAdministratie($store, 'leden', []);
  verwacht($gelezen['volgnummer'] === 1 && count($gelezen['leden']) === 1, 'Gedeelde administratie correct gelezen');
  unlink($store);
  verwacht(dataSchrijfAtomair($pad, '{"test":1}'), 'Eerste opslag');
  verwacht(!dataSchrijfAtomair($pad, false), 'Ongeldige encoding geweigerd');
  verwacht(file_get_contents($pad) === '{"test":1}', 'Origineel intact');
  verwacht(dataBackupKopie($pad, $map . '/backup', 90, 200), 'Backup 1');
  verwacht(dataSchrijfAtomair($pad, '{"test":2}'), 'Tweede opslag');
  verwacht(dataBackupKopie($pad, $map . '/backup', 90, 200), 'Backup 2');
  $kopieen = glob($map . '/backup/*_data.json');
  verwacht(count($kopieen) === 2, 'Geen overschrijving bij dezelfde seconde');
  $inhoud = array_map('file_get_contents', $kopieen);
  verwacht(in_array('{"test":1}', $inhoud, true) && in_array('{"test":2}', $inhoud, true), 'Beide backups intact');
} finally {
  foreach (glob($map . '/backup/*') ?: [] as $bestand) unlink($bestand);
  if (is_dir($map . '/backup')) rmdir($map . '/backup');
  if (is_file($map . '/data.json')) unlink($map . '/data.json');
  if (is_file($map . '/intern.php')) unlink($map . '/intern.php');
  rmdir($map);
}
// Website-statistieken: uitsluitend een fictieve providerresponse.
$toegestaneTabs = ['statistieken'];
require __DIR__.'/../beheer-statistieken.php';
verwacht(rc045StatsDays('1')===1 && rc045StatsDays('7')===7 && rc045StatsDays('30')===30 && rc045StatsDays('365')===365, 'Alle vier statistiekperiodes');
foreach (['0','-1','366','30.0',[],null] as $input) verwacht(rc045StatsDays($input)===null,'Ongeldige periode niet opvragen');
verwacht(rc045StatsToken('fixture-token')==='fixture-token' && rc045StatsToken("fixture\r\nHeader: injected")===null && rc045StatsToken(false)===null, 'Tokenvalidatie');
$statsNow = new DateTimeImmutable('2026-01-02T18:00:00+01:00');
$statsRanges = rc045StatsPeriods(7,$statsNow);
verwacht($statsRanges['current']===['start'=>'2025-12-26T00:00:00Z','end'=>'2026-01-01T23:00:00Z'], 'Volledige UTC-dagen over de jaargrens');
verwacht($statsRanges['previous']===['start'=>'2025-12-19T00:00:00Z','end'=>'2025-12-25T23:00:00Z'], 'Even lange vorige periode zonder overlap');
$statsCalls = 0;
$statsFixture = [
  'current'=>['total'=>12,'stats'=>[['day'=>'2025-12-31','daily'=>5],['day'=>'2026-01-01','daily'=>7]]],
  'previous'=>['total'=>8],
  'hits'=>['hits'=>[['path'=>'/<script>alert(1)</script>?private=fixture','count'=>6],['path'=>'event','event'=>true,'count'=>2]]],
  'toprefs'=>['stats'=>[['name'=>'https://example.test/?secret=fixture','count'=>4]]],
  'locations'=>['stats'=>[]], 'sizes'=>['stats'=>[['name'=>'320','count'=>0]]],
  'languages'=>['stats'=>[['name'=>'nl','count'=>6]]],
  'systems'=>['stats'=>[['name'=>'broken','count'=>'bad']]],
];
$statsData = rc045StatsData(7,static function($queries) use (&$statsCalls,$statsFixture,$statsRanges) {
    $statsCalls++;
    verwacht(count($queries)===8 && $queries['current']===['total',$statsRanges['current']] && $queries['previous']===['total',$statsRanges['previous']], 'Vaste providerqueries');
    verwacht($queries['hits'][1]['limit']===10 && $queries['languages'][0]==='languages', 'Begrensde detailqueries');
    return $statsFixture;
},$statsNow);
verwacht($statsCalls===1 && $statsData['total']===12 && $statsData['previous']===8 && $statsData['change']===50.0,'Totaal en vergelijking');
verwacht(count($statsData['hits'])===1 && $statsData['hits'][0]['label']==='/<script>alert(1)</script>', 'Events en querywaarden niet tonen');
verwacht($statsData['toprefs'][0]['label']==='https://example.test/' && $statsData['locations']===[] && $statsData['systems']===null,'Verwijzerquery, lege en ongeldige response');
verwacht($statsData['sizes'][0]['count']===0 && count($statsData['trend'])===2,'Nul blijft nul; trend uit providerdata');
$statsZero = rc045StatsData(1,static fn($q)=>['current'=>['total'=>0,'stats'=>[]],'previous'=>['total'=>0]],$statsNow);
verwacht($statsZero['total']===0 && $statsZero['change']===null && $statsZero['trend']===[],'Geen fictieve groei bij nul');
$statsMissing = rc045StatsData(30,static fn($q)=>[],$statsNow);
verwacht($statsMissing['total']===null && $statsMissing['trend']===null && $statsMissing['hits']===null,'Providerfout is onbekend, geen nul');
$statsYear = rc045StatsTrend(['stats'=>[['day'=>'2026-01-01','daily'=>2],['day'=>'2026-01-02','daily'=>3]]],365);
verwacht($statsYear===[['label'=>'2026-01','count'=>5]],'Jaartrend per maand');
ob_start(); rc045StatsRender(true,7,$statsData); $statsMarkup = ob_get_clean();
verwacht(str_contains($statsMarkup,'id="stats-total">12</dd>') && str_contains($statsMarkup,'+50,0%'),'Echte cijfers in dashboard');
verwacht(str_contains($statsMarkup,'&lt;script&gt;') && !str_contains($statsMarkup,'<script>alert') && !str_contains($statsMarkup,'secret=fixture'),'Providertekst veilig weergegeven');
verwacht(str_contains($statsMarkup,'Geen gegevens voor deze periode.') && str_contains($statsMarkup,'Niet beschikbaar.'),'Afzonderlijke leeg- en foutstatus');
ob_start(); rc045StatsRender(false,30,null); $statsMarkup = ob_get_clean();
verwacht(str_contains($statsMarkup,'koppeling is nog niet ingesteld') && !str_contains($statsMarkup,'id="stats-total"'),'Geen sleutel: geen fictieve cijfers');
// GoatCounter: maximaal drie parallelle verzoeken en een pauze per groep.
// De tests gebruiken geen echte token, netwerk of wachttijd.
$statsBatches = []; $statsPauses = 0;
$batchRequests = array_fill_keys(['current','previous','hits','toprefs','locations','sizes','languages','systems'],['total',[]]);
$batchResult = rc045StatsFetchBatches($batchRequests,
    static function($batch) use (&$statsBatches) {
        $statsBatches[] = array_keys($batch);
        $result = array_fill_keys(array_keys($batch),['total'=>0]);
        if (isset($batch['toprefs'])) { unset($result['toprefs']); $result['_errors'] = ['toprefs'=>'rate_limit']; }
        return $result;
    },
    static function() use (&$statsPauses) { $statsPauses++; });
verwacht($statsBatches===[['current','previous','hits'],['toprefs','locations','sizes'],['languages','systems']] && $statsPauses===2,'Providerlimiet: groepen van maximaal drie, twee pauzes en totalen eerst');
verwacht(isset($batchResult['current'],$batchResult['systems']) && $batchResult['_errors']===['toprefs'=>'rate_limit'],'Succesvolle groepen behouden bij gedeeltelijke fout');
$statsBatches = []; $statsPauses = 0;
$rejected = rc045StatsFetchBatches($batchRequests,
    static function($batch) use (&$statsBatches) { $statsBatches[]=array_keys($batch); return ['_errors'=>['current'=>'forbidden']]; },
    static function() use (&$statsPauses) { $statsPauses++; });
verwacht(count($statsBatches)===1 && $statsPauses===0 && $rejected['_errors']['current']==='forbidden','Stop na ontbrekende leesrechten');
foreach (['unauthorized'=>'401','forbidden'=>'403','rate_limit'=>'429','bad_request'=>'400'] as $error=>$code) {
    $failed = rc045StatsData(7,static fn($q)=>['_errors'=>['current'=>$error]],$statsNow);
    verwacht($failed['total']===null && $failed['total_error']===$error,'Veilige foutcode behouden');
    ob_start(); rc045StatsRender(true,7,$failed); $failedMarkup = ob_get_clean();
    verwacht(str_contains($failedMarkup,'HTTP '.$code),'Herkenbare providerfout');
}
verwacht(!str_contains(rc045StatsErrorMessage('fixture-secret'),'fixture-secret'),'Onbekende fout geeft nooit onbewerkte tekst');
// Search Console: vaste property, read-only JWT en fictieve Google-data.
verwacht(rc045GscProperty(false)==='sc-domain:rc045.nl' && rc045GscProperty('https://rc045.nl/')==='https://rc045.nl/' && rc045GscProperty('https://example.test/')===null,'Alleen eigen Search Console-property');
verwacht(rc045GscDays('90')===90 && rc045GscDays('1')===null && rc045GscDays([])===null,'Google-periode gevalideerd');
$gscNow = new DateTimeImmutable('2026-01-02T03:00:00Z');
verwacht(rc045GscPeriod(7,$gscNow)===['startDate'=>'2025-12-23','endDate'=>'2025-12-29'],'Pacific Time en drie overgeslagen kalenderdagen');
$key = openssl_pkey_new(['private_key_type'=>OPENSSL_KEYTYPE_RSA,'private_key_bits'=>2048]);
verwacht($key!==false && openssl_pkey_export($key,$pem),'Fictieve RSA-sleutel');
$fakeCredentials = ['type'=>'service_account','client_email'=>'fixture@rc045-test.iam.gserviceaccount.com','private_key'=>$pem,'token_uri'=>'https://oauth2.googleapis.com/token'];
$creds = rc045GscCredentials(json_encode($fakeCredentials));
verwacht($creds!==null && rc045GscCredentials(json_encode(array_replace($fakeCredentials,['token_uri'=>'https://example.test/'])))===null,'Vaste OAuth-doelhost');
$jwt = rc045GscAssertion($creds,1700000000);
verwacht(is_string($jwt),'JWT ondertekend');
[$h,$p,$sig] = explode('.',$jwt);
$decode = static fn($s)=>base64_decode(strtr($s,'-_','+/'),true);
$claim = json_decode($decode($p),true);
verwacht($claim['scope']==='https://www.googleapis.com/auth/webmasters.readonly' && $claim['aud']==='https://oauth2.googleapis.com/token' && $claim['exp']-$claim['iat']===300 && !isset($claim['sub']),'Korte read-only JWT zonder impersonatie');
verwacht(openssl_verify($h.'.'.$p,$decode($sig),openssl_pkey_get_details($key)['key'],OPENSSL_ALGO_SHA256)===1,'JWT-handtekening correct');
$gscRequests = [];
$gscMetrics = ['clicks'=>12.0,'impressions'=>240.0,'ctr'=>0.05,'position'=>4.2];
$gscData = rc045GscData(7,static function($request) use (&$gscRequests,$gscMetrics) {
    $gscRequests[] = $request;
    return ['data'=>['rows'=>[isset($request['dimensions']) ? $gscMetrics+['keys'=>['<script>fixture</script>']] : $gscMetrics]]];
},$gscNow);
verwacht(count($gscRequests)===4 && !isset($gscRequests[0]['dimensions']) && $gscRequests[0]['rowLimit']===1 && $gscRequests[0]['dataState']==='final' && $gscRequests[1]['dimensions']===['query'] && $gscRequests[2]['dimensions']===['page'] && $gscRequests[3]['dimensions']===['device'],'Losse totalen en beperkte toplijsten');
verwacht($gscData['total']===$gscMetrics && $gscData['queries'][0]['label']==='<script>fixture</script>','Google-getallen en labels behouden');
ob_start(); rc045GscRender(true,7,$gscData); $gscMarkup=ob_get_clean();
verwacht(str_contains($gscMarkup,'id="gsc-clicks">12</dd>') && str_contains($gscMarkup,'id="gsc-ctr">5,00%</dd>') && str_contains($gscMarkup,'id="gsc-position">4,2</dd>'),'Google-kerncijfers');
verwacht(str_contains($gscMarkup,'&lt;script&gt;fixture') && !str_contains($gscMarkup,'<script>fixture'),'Veilige zoektermen');
$gscFailed = rc045GscData(30,static fn($request)=>['error'=>'forbidden'],$gscNow);
verwacht($gscFailed['total']===null && $gscFailed['errors']===['total'=>'forbidden'],'Stop na geweigerde toegang');
$gscEmpty = rc045GscData(30,static fn($request)=>['data'=>[]],$gscNow);
verwacht($gscEmpty['total']===[] && $gscEmpty['queries']===[],'Lege Google-response geen fictieve nul');
verwacht(rc045GscMetrics(['clicks'=>0,'impressions'=>0,'ctr'=>0,'position'=>0])!==null && rc045GscMetrics(['clicks'=>0])===null,'Nul en ontbrekend onderscheiden');
ob_start(); rc045GscRender(false,30,null); $gscMarkup=ob_get_clean();
verwacht(str_contains($gscMarkup,'Search Console-koppeling is nog niet ingesteld') && !str_contains($gscMarkup,'id="gsc-clicks"'),'Onafhankelijke configuratiemelding');
echo "Administratieregressietests geslaagd.\n";
