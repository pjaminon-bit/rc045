<?php
// ============================================================
// RC045 gedeelde hulpjes voor beheer.php en leden.php
// ------------------------------------------------------------
// Kleine dingen die allebei de afgeschermde pagina's nodig hebben: hoe een
// datum en een bedrag getoond worden, de maandnamen, en de contributie-
// bedragen met de pro-ratatabel. Die laatste worden in beheer.php beheerd
// (tabblad Rekentabel) en in leden.php alleen gelezen, bij het berekenen van
// de contributie van een lid.
// ============================================================

require_once __DIR__ . '/data-slot.php';

// jjjj-mm-dd naar dd-mm-jjjj. Ongeldig of leeg blijft leeg.
function datumWeergave($iso) {
  if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string) $iso, $m)) {
    return $m[3] . '-' . $m[2] . '-' . $m[1];
  }
  return '';
}

function euro($bedrag) {
  $s = number_format($bedrag, 2, ',', '.');
  if (substr($s, -3) === ',00') $s = substr($s, 0, -3);
  return '€' . $s;
}

$maandNamen  = [1 => 'Januari', 2 => 'Februari', 3 => 'Maart', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Augustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'December'];

// Vastgestelde tarieven per kalenderjaar. Een bestaand serverbestand blijft
// leidend voor 2026 en voor latere expliciete wijzigingen via beheer.
$rekentabelStandaard = [
  'jaar' => 2026,
  'inschrijfkosten' => 10,
  'jeugd_jaarbedrag' => 50,
  'senior_jaarbedrag' => 100,
  'jeugd_leeftijd_tot' => 15,
  'jeugd_jaarbedrag_volgend' => 58.0,
  'senior_jaarbedrag_volgend' => 115,
];

function rekentabelGeldigBedrag($bedrag) {
  return is_numeric($bedrag) && (float) $bedrag >= 0 && is_finite((float) $bedrag);
}

// Kies het exacte jaar of het laatste bekende tarief ervoor. De actuele
// velden blijven voor oude aanroepers bruikbaar; historische jaren blijven
// beschikbaar na de automatische jaarwisseling.
function rekentabelJaarbedrag($rt, $jeugd, $jaar = null) {
  $sleutel = $jeugd ? 'jeugd_jaarbedrag' : 'senior_jaarbedrag';
  $jaar = $jaar === null ? (int) $rt['jaar'] : (int) $jaar;
  $basis = (int) $rt['jaar'];
  if ($jaar === $basis) return (float) $rt[$sleutel];
  if ($jaar === $basis + 1 && rekentabelGeldigBedrag($rt[$sleutel . '_volgend'] ?? null)) {
    return (float) $rt[$sleutel . '_volgend'];
  }
  $geschiedenis = $rt['jaarbedragen'] ?? [];
  if (rekentabelGeldigBedrag($geschiedenis[$jaar][$sleutel] ?? null)) return (float) $geschiedenis[$jaar][$sleutel];
  if ($jaar > $basis + 1 && rekentabelGeldigBedrag($rt[$sleutel . '_volgend'] ?? null)) return (float) $rt[$sleutel . '_volgend'];
  return (float) $rt[$sleutel];
}

// Zet legacy data om zonder bij een publiek GET-verzoek te schrijven.
// De definitieve bedragen voor 2027 worden één keer ingevoerd (versie 202701);
// een latere expliciete beheerwijziging wordt niet stil overschreven.
function rekentabelNormaliseer(array $data, $datum = null) {
  global $rekentabelStandaard;
  $datum = $datum ?? new DateTimeImmutable('today', new DateTimeZone('Europe/Amsterdam'));
  $actueel = (int) $datum->format('Y');
  $rt = array_merge($rekentabelStandaard, $data);
  $basis = (int) $rt['jaar'];
  $sleutels = ['jeugd_jaarbedrag', 'senior_jaarbedrag'];
  $historie = [2026 => ['jeugd_jaarbedrag'=>50.0,'senior_jaarbedrag'=>100.0],
               2027 => ['jeugd_jaarbedrag'=>58.0,'senior_jaarbedrag'=>115.0]];
  if (isset($rt['jaarbedragen']) && is_array($rt['jaarbedragen'])) {
    foreach ($rt['jaarbedragen'] as $j => $waarden) {
      if (!is_array($waarden) || !preg_match('/^\d{4}$/D', (string) $j)) continue;
      foreach ($sleutels as $s) {
        if (array_key_exists($s, $waarden) && $waarden[$s] === null) $historie[(int) $j][$s] = null;
        elseif (rekentabelGeldigBedrag($waarden[$s] ?? null)) $historie[(int) $j][$s] = (float) $waarden[$s];
      }
    }
  }
  foreach ($sleutels as $s) {
    $historie[$basis][$s] = (float) $rt[$s];
    // Alleen expliciet in de opgeslagen data aanwezige volgende bedragen.
    if (rekentabelGeldigBedrag($data[$s . '_volgend'] ?? null)) $historie[$basis+1][$s] = (float) $data[$s . '_volgend'];
  }
  if (($data['tariefversie'] ?? 0) < 202701) {
    $historie[2027] = ['jeugd_jaarbedrag'=>58.0, 'senior_jaarbedrag'=>115.0];
  }
  ksort($historie, SORT_NUMERIC);
  foreach ($sleutels as $s) {
    $bedrag = (float) $rt[$s];
    foreach ($historie as $j => $waarden) {
      if ($j > $actueel) break;
      if (isset($waarden[$s])) $bedrag = $waarden[$s];
    }
    $rt[$s] = $bedrag;
    $rt[$s . '_volgend'] = $historie[$actueel+1][$s] ?? '';
  }
  $rt['jaar'] = $actueel;
  $rt['jaarbedragen'] = $historie;
  $rt['tariefversie'] = max(202701, (int) ($data['tariefversie'] ?? 0));
  return $rt;
}

// Toon in december het volgende vastgestelde jaar op de homepage.
function rekentabelPresentatieJaar($rt, $datum = null) {
  $datum = $datum ?? new DateTimeImmutable('today', new DateTimeZone('Europe/Amsterdam'));
  $jaar = (int) $datum->format('Y');
  if ((int) $datum->format('n') === 12 &&
      rekentabelGeldigBedrag($rt['jeugd_jaarbedrag_volgend'] ?? null) &&
      rekentabelGeldigBedrag($rt['senior_jaarbedrag_volgend'] ?? null)) {
    return $jaar + 1;
  }
  return $jaar;
}

// Bewaar historie en ook onbekende configuratievelden bij opslaan via beheer.
function rekentabelMetInvoer($bestaand, $nieuw) {
  $rt = array_replace($bestaand, $nieuw);
  $jaar = (int) $nieuw['jaar'];
  foreach (['jeugd_jaarbedrag','senior_jaarbedrag'] as $s) {
    $rt['jaarbedragen'][$jaar][$s] = (float) $nieuw[$s];
    if (rekentabelGeldigBedrag($nieuw[$s . '_volgend'])) $rt['jaarbedragen'][$jaar+1][$s] = (float) $nieuw[$s . '_volgend'];
    else $rt['jaarbedragen'][$jaar+1][$s] = null;
  }
  return $rt;
}

// De pro-ratatabel: wie in maand $m lid wordt betaalt naar rato van de
// resterende maanden. December is null, dan betaal je niets meer voor dit
// jaar.
function rekentabelProRata($jaarbedrag) {
  $tabel = [];
  for ($m = 1; $m <= 11; $m++) {
    $tabel[$m] = (int) round($jaarbedrag * (12 - $m) / 12);
  }
  $tabel[12] = null;
  return $tabel;
}


// Dezelfde tariefbron voor aanmeldpagina, administratie en ontvangst.
function rekentabelLees($pad = null, $datum = null) {
  global $rekentabelStandaard;
  $pad = $pad ?? (__DIR__ . '/data/rekentabel.json');
  if (!file_exists($pad)) return rekentabelNormaliseer([], $datum);
  $inhoud = @file_get_contents($pad);
  $data = is_string($inhoud) ? json_decode($inhoud, true) : null;
  if (!is_array($data)) dataLeesFout($pad);
  $rt = array_merge($rekentabelStandaard, $data);
  foreach (['inschrijfkosten', 'jeugd_jaarbedrag', 'senior_jaarbedrag'] as $veld) {
    if (!is_numeric($rt[$veld]) || (float) $rt[$veld] < 0 || !is_finite((float) $rt[$veld])) dataLeesFout($pad);
  }
  foreach (['jeugd_jaarbedrag_volgend', 'senior_jaarbedrag_volgend'] as $veld) {
    if ($rt[$veld] !== '' && $rt[$veld] !== null && (!is_numeric($rt[$veld]) || (float) $rt[$veld] < 0 || !is_finite((float) $rt[$veld]))) dataLeesFout($pad);
  }
  if (!filter_var($rt['jaar'], FILTER_VALIDATE_INT) || !filter_var($rt['jeugd_leeftijd_tot'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]])) dataLeesFout($pad);
  return rekentabelNormaliseer($data, $datum);
}

// In december zijn beide kalenderjaren onderdeel van de betaalreferentie.
function rekentabelBetaaljaren($datum = null) {
  $datum = $datum ?? new DateTimeImmutable('today', new DateTimeZone('Europe/Amsterdam'));
  $jaar = (int) $datum->format('Y');
  return (string) $jaar . ((int) $datum->format('n') === 12 ? ' / ' . ($jaar + 1) : '');
}

// Alleen bekende verouderde standaardzinnen vervangen; overige CMS-inhoud behouden.
function rekentabelFaqCorrecties() {
  return [
    'Schrijf je in december in? Dan betaal je alleen de eenmalige inschrijfkosten van €10; de volledige contributie voor het volgende jaar hoeft dan nog niet te worden overgemaakt.' => 'Schrijf je in december in? Dan betaal je geen contributie voor het lopende jaar, maar wel direct de eenmalige inschrijfkosten en de volledige contributie voor het volgende jaar.',
    'Joining in December? Then you only pay the one-time registration fee of €10; the full membership fee for the following year does not need to be transferred yet.' => 'Joining in December? You pay no membership fee for the current year, but the one-time registration fee and the full membership fee for the following year are due immediately.',
    'Wenn du im Dezember beitrittst, zahlst du nur die einmalige Anmeldegebühr von €10; der volle Mitgliedsbeitrag für das nächste Jahr muss dann noch nicht überwiesen werden.' => 'Wenn du im Dezember beitrittst, zahlst du keinen Mitgliedsbeitrag für das laufende Jahr, aber die einmalige Anmeldegebühr und den vollen Mitgliedsbeitrag für das nächste Jahr sofort.',
  ];
}

function rekentabelAanmelding($rt, $geboortedatum, $datum = null) {
  $datum = $datum ?? new DateTimeImmutable('today', new DateTimeZone('Europe/Amsterdam'));
  $jaar = (int) $datum->format('Y');
  $maand = (int) $datum->format('n');
  $lid = ['geboortedatum' => $geboortedatum];
  $jeugd = ledenIsJeugd($lid, $rt['jeugd_leeftijd_tot'], $jaar);
  $jeugdVolgend = ledenIsJeugd($lid, $rt['jeugd_leeftijd_tot'], $jaar + 1);
  if ($jeugd === null || $jeugdVolgend === null) return null;
  $tabel = rekentabelProRata(rekentabelJaarbedrag($rt, $jeugd, $jaar));
  $contributie = (float) ($tabel[$maand] ?? 0);
  $inschrijfkosten = round((float) $rt['inschrijfkosten'], 2);
  $volgendBedrag = round(rekentabelJaarbedrag($rt, $jeugdVolgend, $jaar + 1), 2);
  $volgendNu = $maand === 12;
  return ['jaar' => $jaar, 'jeugd' => $jeugd, 'contributie' => $contributie,
    'inschrijfgeld' => $inschrijfkosten, 'totaal' => round($contributie + $inschrijfkosten + ($volgendNu ? $volgendBedrag : 0), 2),
    'volgend_jaar' => $jaar + 1, 'volgend_jeugd' => $jeugdVolgend,
    'volgend_bedrag' => $volgendBedrag, 'volgend_nu_te_betalen' => $volgendNu];
}
