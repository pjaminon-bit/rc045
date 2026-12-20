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

// Een ontbrekende of onbruikbare dag mag nooit standaardtijden publiceren.
function rc045OnbekendeDaguren() {
  return ['van'=>'--:--', 'tot'=>'--:--', 'status'=>'bekend_vrijdag', 'status_tot'=>''];
}

function rc045OnbekendRooster($contact) {
  foreach (rc045ContactStandaard()['openingstijden'] as $dag => $_) {
    $contact['openingstijden'][$dag] = rc045OnbekendeDaguren();
  }
  return $contact;
}

function rc045VeiligeDaguren($invoer, $standaard) {
  if (!is_array($invoer)) return rc045OnbekendeDaguren();
  $status = array_key_exists('status', $invoer) ? $invoer['status'] : $standaard['status'];
  $statusTot = array_key_exists('status_tot', $invoer) ? $invoer['status_tot'] : '';
  if (!in_array($status, ['open','animo','animo_leden','leden','bekend_vrijdag','gesloten','onderhoud','weer'], true) || !is_string($statusTot)) return rc045OnbekendeDaguren();
  $van = $invoer['van'] ?? '';
  $tot = $invoer['tot'] ?? '';
  $onbekend = $van === '--:--' && $tot === '--:--';
  if ($onbekend) {
    if (!in_array($status, ['bekend_vrijdag','gesloten','onderhoud','weer'], true)) return rc045OnbekendeDaguren();
  } elseif (rc045ContactTijd($invoer) === '' || $van >= $tot) {
    return rc045OnbekendeDaguren();
  }
  return array_replace($standaard, $invoer, ['status'=>$status, 'status_tot'=>$onbekend ? '' : $statusTot]);
}

function rc045ContactLees($pad = null, $weekreset = true) {
  $standaard = rc045ContactStandaard();
  $pad = $pad ?? (__DIR__ . '/data/contact.json');
  $inhoud = is_file($pad) ? @file_get_contents($pad) : false;
  $data = is_string($inhoud) ? json_decode($inhoud, true) : null;
  if (!is_array($data)) $data = [];
  $resultaat = array_replace($standaard, $data);
  $resultaat['openingstijden'] = [];
  $invoerRooster = is_array($data['openingstijden'] ?? null) ? $data['openingstijden'] : [];
  foreach ($standaard['openingstijden'] as $dag => $waarden) {
    $resultaat['openingstijden'][$dag] = rc045VeiligeDaguren($invoerRooster[$dag] ?? null, $waarden);
  }
  if (isset($resultaat['openingstijden_bijgewerkt']) && !is_string($resultaat['openingstijden_bijgewerkt'])) {
    $resultaat['openingstijden_bijgewerkt'] = '';
    $resultaat = rc045OnbekendRooster($resultaat);
  }
  return $weekreset ? rc045Weekrooster($resultaat) : $resultaat;
}

// Een effectieve weekreset zonder schrijftoegang of aanpassing van de handmatige datum.
function rc045Weekrooster($contact, $nu = null) {
  $tz = new DateTimeZone('Europe/Amsterdam');
  $nu = ($nu ?? new DateTimeImmutable('now', $tz))->setTimezone($tz);
  $tekst = $contact['openingstijden_bijgewerkt'] ?? '';
  // Oudere geldige roosters zonder wijzigingstijd blijven leesbaar.
  if ($tekst === '') return $contact;
  $bijgewerkt = is_string($tekst) && preg_match('/^\d{2}-\d{2}-\d{4} \d{2}:\d{2}$/D', $tekst)
    ? DateTimeImmutable::createFromFormat('!d-m-Y H:i', $tekst, $tz) : false;
  if (!$bijgewerkt || $bijgewerkt->format('d-m-Y H:i') !== $tekst) {
    $contact['openingstijden_bijgewerkt'] = '';
    return rc045OnbekendRooster($contact);
  }
  $reset = $nu->modify('last sunday')->setTime(20, 0);
  if ((int)$nu->format('N') === 7 && (int)$nu->format('H') >= 20) $reset = $nu->setTime(20, 0);
  // Eenmalige vervroegde reset van de op 18 december aangetroffen publicatie.
  // Een nieuwere handmatige wijziging wordt hierdoor niet overschreven.
  $eenmalig = $nu >= new DateTimeImmutable('2026-12-18 13:15', $tz)
    && $bijgewerkt <= new DateTimeImmutable('2026-12-14 09:02', $tz);
  if (!$eenmalig && $bijgewerkt >= $reset) return $contact;
  return rc045OnbekendRooster($contact);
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
// Eenmalige afwijking voor de eerstvolgende betreffende kalenderdag.
// Het basisrooster blijft onaangetast; vanaf de volgende dag geldt het weer.
function rc045VolgendeOpeningsdatum($dag, $nu = null) {
  $dagen = ['woensdag' => 3, 'zaterdag' => 6, 'zondag' => 7];
  if (!isset($dagen[$dag])) return '';
  $tz = new DateTimeZone('Europe/Amsterdam');
  $vandaag = ($nu ?? new DateTimeImmutable('now', $tz))->setTimezone($tz);
  $afstand = ($dagen[$dag] - (int)$vandaag->format('N') + 7) % 7;
  return $vandaag->modify('+' . $afstand . ' days')->format('Y-m-d');
}

function rc045NormaliseerTijdblokken($invoer, $dag, $nu = null) {
  $datum = rc045VolgendeOpeningsdatum($dag, $nu);
  if ($datum === '' || !is_array($invoer) || ($invoer['datum'] ?? '') !== $datum) return null;
  $blokken = $invoer['blokken'] ?? null;
  if (!is_array($blokken) || count($blokken) < 2 || count($blokken) > 3) return null;
  $resultaat = [];
  $vorigTot = '';
  foreach ($blokken as $blok) {
    if (!is_array($blok)) return null;
    $van = $blok['van'] ?? '';
    $tot = $blok['tot'] ?? '';
    $status = $blok['status'] ?? '';
    if (rc045ContactTijd($blok) === '' || $van >= $tot || $van < $vorigTot || !in_array($status, ['open', 'leden'], true)) return null;
    $resultaat[] = ['van' => $van, 'tot' => $tot, 'status' => $status];
    $vorigTot = $tot;
  }
  return ['datum' => $invoer['datum'], 'blokken' => $resultaat];
}

// Verwerk het beheerformulier: null = uitgeschakeld, false = ongeldige invoer.
function rc045TijdblokkenUitFormulier($invoer, $dag, $nu = null) {
  if (!is_array($invoer)) return false;
  if (empty($invoer['actief'])) return null;
  $blokken = $invoer['blokken'] ?? null;
  if (!is_array($blokken)) return false;
  if (isset($blokken[2]) && is_array($blokken[2]) && ($blokken[2]['van'] ?? '') === '' && ($blokken[2]['tot'] ?? '') === '') {
    unset($blokken[2]);
  }
  $invoer['blokken'] = $blokken;
  return rc045NormaliseerTijdblokken($invoer, $dag, $nu) ?? false;
}

function rc045Tijdblokken($waarden, $dag, $nu = null) {
  $afwijking = rc045NormaliseerTijdblokken($waarden['tijdblokken'] ?? null, $dag, $nu);
  return $afwijking['blokken'] ?? [];
}

function rc045TijdblokkenDatumHtml($waarden, $dag) {
  if (!rc045Tijdblokken($waarden, $dag)) return '';
  $datum = $waarden['tijdblokken']['datum'];
  return '<small class="hours-block-date">' . htmlspecialchars(substr($datum, 8, 2) . '-' . substr($datum, 5, 2)) . '</small>';
}

function rc045TijdblokkenHtml($waarden, $dag) {
  $blokken = rc045Tijdblokken($waarden, $dag);
  if (!$blokken) {
    if (($waarden['van'] ?? '') === '--:--' && ($waarden['tot'] ?? '') === '--:--') return '--:--';
    return htmlspecialchars(rc045ContactTijd($waarden));
  }
  $labels = [
    'nl' => ['open' => 'Iedereen', 'leden' => 'Alleen voor leden'],
    'en' => ['open' => 'Everyone', 'leden' => 'Members only'],
    'de' => ['open' => 'Alle', 'leden' => 'Nur für Mitglieder'],
  ];
  $taal = function_exists('rc045Taal') ? rc045Taal() : 'nl';
  $html = '';
  foreach ($blokken as $blok) {
    $toegang = $blok['status'] === 'leden' ? 'is-leden' : 'is-openbaar';
    $html .= '<span class="hours-block"><span>' . htmlspecialchars(rc045ContactTijd($blok)) . '</span><small class="hours-access ' . $toegang . '">' . htmlspecialchars(($labels[$taal] ?? $labels['nl'])[$blok['status']]) . '</small></span>';
  }
  return $html;
}

function rc045OpeningstijdenSchema($contact, $nu = null) {
  $schema = [];
  foreach (['zaterdag' => 'Saturday', 'zondag' => 'Sunday'] as $dag => $engels) {
    $waarden = $contact['openingstijden'][$dag] ?? [];
    if (!is_array($waarden)) continue;
    $blokken = rc045Tijdblokken($waarden, $dag, $nu);
    if ($blokken) {
      foreach ($blokken as $blok) {
        if ($blok['status'] !== 'open') continue;
        $datum = $waarden['tijdblokken']['datum'];
        $schema[] = ['@type'=>'OpeningHoursSpecification', 'dayOfWeek'=>$engels, 'opens'=>$blok['van'], 'closes'=>$blok['tot'], 'validFrom'=>$datum, 'validThrough'=>$datum];
      }
      continue;
    }
    if (rc045ContactStand($waarden, 'open', $nu) !== 'open' || rc045ContactTijd($waarden) === '') continue;
    $schema[] = ['@type'=>'OpeningHoursSpecification', 'dayOfWeek'=>$engels, 'opens'=>$waarden['van'], 'closes'=>$waarden['tot']];
  }
  return $schema;
}
