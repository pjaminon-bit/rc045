<?php
// Gedeelde standaardwaarden voor contact en openingstijden.
function rc045ContactStandaard() {
  return [
    'adres_straat' => 'Wijngaardsberg 26',
    'adres_postcode_plaats' => '6464 EZ Eygelshoven',
    'openingstijden' => [
      // 'status' bepaalt of de dag normaal open is, alleen voor leden open is,
      // alleen bij voldoende animo doorgaat of dicht is, en met welke melding.
      // 'status_tot' is het moment waarop een tijdelijke melding vanzelf vervalt:
      // na afloop van de betreffende dag. De van/tot blijven altijd bewaard.
      'woensdag' => ['van' => '19:00', 'tot' => '22:00', 'status' => 'animo', 'status_tot' => ''],
      'zaterdag' => ['van' => '10:00', 'tot' => '15:00', 'status' => 'open', 'status_tot' => ''],
      'zondag' => ['van' => '10:00', 'tot' => '15:00', 'status' => 'open', 'status_tot' => ''],
    ],
    'lidmaatschap_vanaf' => 'Vanaf €50/jaar',
    'email' => 'bestuur@rc045.nl',
    'facebook' => 'https://www.facebook.com/rc045/',
  ];
}

function rc045ContactLees($pad = null) {
  $standaard = rc045ContactStandaard();
  $pad = $pad ?? (__DIR__ . '/data/contact.json');
  if (!is_file($pad)) return $standaard;
  $inhoud = @file_get_contents($pad);
  $data = is_string($inhoud) ? json_decode($inhoud, true) : null;
  if (!is_array($data)) return $standaard;
  $resultaat = array_replace($standaard, $data);
  $resultaat['openingstijden'] = $standaard['openingstijden'];
  foreach ($standaard['openingstijden'] as $dag => $waarden) {
    $invoer = $data['openingstijden'][$dag] ?? null;
    if (!is_array($invoer)) continue;
    $resultaat['openingstijden'][$dag] = array_replace($waarden, $invoer);
  }
  return $resultaat;
}
function rc045ContactStand($dag, $terugval = 'open', $nu = null) {
  $status = $dag['status'] ?? '';
  if (!in_array($status, ['animo','animo_leden','leden','bekend_vrijdag','gesloten','onderhoud','weer'], true)) {
    if (!empty($dag['gesloten'])) $status = 'onderhoud';
    else return $terugval;
  }
  if (in_array($status, ['animo','animo_leden'], true)) return $status;
  $tot = $dag['status_tot'] ?? '';
  if (is_string($tot) && $tot !== '') {
    try {
      $verval = new DateTimeImmutable($tot, new DateTimeZone('Europe/Amsterdam'));
      if (($nu ?? new DateTimeImmutable('now')) > $verval) return $terugval;
    } catch (Exception $e) { /* ongeldige vervaldatum: stand blijft gelden */ }
  }
  return $status;
}
function rc045ContactTijd($dag) {
  $van = $dag['van'] ?? '';
  $tot = $dag['tot'] ?? '';
  if (!is_string($van) || !is_string($tot) || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $van) || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $tot)) return '';
  return $van . ' – ' . $tot;
}
function rc045OpeningstijdenSchema($contact, $nu = null) {
  $schema = [];
  foreach (['zaterdag' => 'Saturday', 'zondag' => 'Sunday'] as $dag => $engels) {
    $waarden = $contact['openingstijden'][$dag] ?? [];
    if (!is_array($waarden) || rc045ContactStand($waarden, 'open', $nu) !== 'open' || rc045ContactTijd($waarden) === '') continue;
    $schema[] = ['@type'=>'OpeningHoursSpecification', 'dayOfWeek'=>$engels, 'opens'=>$waarden['van'], 'closes'=>$waarden['tot']];
  }
  return $schema;
}
