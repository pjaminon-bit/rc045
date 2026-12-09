<?php
// ============================================================
// RC045 slot om lees-wijzig-schrijf heen
// ------------------------------------------------------------
// Alle databestanden van de vereniging zijn JSON (of PHP met JSON erin) en
// worden gelezen, in het geheugen aangepast en daarna in hun geheel
// teruggeschreven. LOCK_EX op file_put_contents() beschermt alleen dat
// laatste stukje. Twee verzoeken die vlak na elkaar binnenkomen lezen dan
// allebei dezelfde versie en de tweede schrijft het werk van de eerste
// stilzwijgend weg.
//
// Dit bestand geeft één slot voor alle databestanden samen. Niet één per
// bestand: een enkele opslagactie raakt er vaak meerdere tegelijk (een lid
// dat aan een commissie wordt gekoppeld, een taak bij een vergadering), en
// met losse sloten kunnen twee verzoeken elkaar dan alsnog klemzetten.
// Kort vasthouden dus, en altijd weer vrijgeven.
//
// Gebruik:
//
//   $slot = dataSlotOpen();
//   ... lezen, aanpassen, schrijven ...
//   dataSlotDicht($slot);
//
// Neem het slot nooit twee keer in hetzelfde verzoek: de tweede aanvraag
// wacht dan op zichzelf. In beheer.php en leden.php zit het om het hele
// opslaan-blok heen, dus binnen zo'n blok is er niets meer te doen.
//
// Lukt het openen of vergrendelen niet, dan stopt de schrijfrequest met 503.
// Bewust fail-closed: een zichtbare, tijdelijke opslagfout is veiliger dan
// stil doorgaan zonder lock en daardoor wijzigingen van een ander verliezen.
//
// Het lockbestand staat in data-backups/, want die map is server-only.
// ============================================================

function dataSlotPad() {
  return __DIR__ . '/data-backups/.data.lock';
}

// Stopt een schrijfrequest veilig wanneer de centrale lock niet beschikbaar
// is. Voor het openbare JSON-endpoint blijft de response ook geldig JSON.
function dataSlotStop($reden) {
  error_log('[RC045] data-slot niet beschikbaar: ' . $reden);
  if (!headers_sent()) {
    http_response_code(503);
    header('Retry-After: 5');
    header('Cache-Control: no-store');
  }

  $tekst = 'Opslaan is tijdelijk niet beschikbaar. Probeer het over enkele seconden opnieuw.';
  $json = false;
  foreach (headers_list() as $header) {
    if (stripos($header, 'Content-Type:') === 0 && stripos($header, 'application/json') !== false) {
      $json = true;
      break;
    }
  }
  echo $json
    ? json_encode(['ok' => false, 'melding' => $tekst], JSON_UNESCAPED_UNICODE)
    : $tekst;
  exit;
}

// Geeft altijd een werkelijk vergrendeld bestandshandvat terug. Kan dat niet,
// dan beëindigt dataSlotStop() de schrijfrequest met HTTP 503.
function dataSlotOpen() {
  require_once __DIR__ . '/standby.php';
  if (rc045IsStandby()) dataSlotStop('reserveomgeving');
  $pad = dataSlotPad();
  $map = dirname($pad);
  if (!is_dir($map) && !@mkdir($map, 0755, true)) {
    dataSlotStop('lockmap kon niet worden aangemaakt');
  }
  $handvat = @fopen($pad, 'c');
  if ($handvat === false) {
    dataSlotStop('lockbestand kon niet worden geopend');
  }
  if (!flock($handvat, LOCK_EX)) {
    fclose($handvat);
    dataSlotStop('flock(LOCK_EX) mislukt');
  }
  if (rc045IsStandby()) { dataSlotDicht($handvat); dataSlotStop('reserveomgeving'); }
  return $handvat;
}

// Geeft het slot weer vrij.
function dataSlotDicht($handvat) {
  if (!$handvat) return;
  flock($handvat, LOCK_UN);
  fclose($handvat);
}


// Schrijf in dezelfde map, zodat rename() atomair is. Het bestaande
// bestand blijft intact bij een mislukte encoding, korte write of rename.
function dataSchrijfAtomair($pad, $inhoud, $standaardMode = 0600) {
  if (!is_string($inhoud)) return false;
  $map = dirname($pad);
  if (!is_dir($map)) return false;
  $tmp = @tempnam($map, '.rc045-');
  if ($tmp === false) return false;
  try {
    if (dirname($tmp) !== realpath($map)) return false;
    $mode = is_file($pad) ? (@fileperms($pad) & 0777) : $standaardMode;
    if (@file_put_contents($tmp, $inhoud, LOCK_EX) !== strlen($inhoud)) return false;
    if (!@chmod($tmp, $mode)) return false;
    return @rename($tmp, $pad);
  } finally {
    if (is_file($tmp)) @unlink($tmp);
  }
}

// Alleen een ontbrekend bestand is nieuw.
function dataLeesFout($pad) {
  dataSlotStop('onleesbaar of ongeldig databestand: ' . basename($pad));
}

function dataBackupKopie($pad, $map, $bewaardagen, $maxAantal) {
  if (!file_exists($pad)) return true;
  if (!is_file($pad)) return false;
  if (!is_dir($map) && !@mkdir($map, 0755, true) && !is_dir($map)) return false;
  $inhoud = @file_get_contents($pad);
  if ($inhoud === false) return false;
  $basis = basename($pad);
  $doel = $map . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(6)) . '_' . $basis;
  if (!dataSchrijfAtomair($doel, $inhoud)) return false;
  $bestanden = glob($map . '/*_' . $basis);
  if ($bestanden === false) return true;
  usort($bestanden, function ($a, $b) {
    return (@filemtime($a) <=> @filemtime($b)) ?: strcmp($a, $b);
  });
  $grens = time() - $bewaardagen * 86400;
  $over = [];
  foreach ($bestanden as $bestand) {
    if ($bestand !== $doel && @filemtime($bestand) < $grens) @unlink($bestand);
    else $over[] = $bestand;
  }
  while (count($over) > $maxAantal) {
    $bestand = array_shift($over);
    if ($bestand !== $doel) @unlink($bestand);
  }
  return true;
}


// Eén opslagformaat voor alle vijf interne administraties. De lege
// standaardstructuur blijft bij het domeinbestand, net als het veldschema.
function dataLeesAdministratie($pad, $sleutel, array $standaard) {
  if (!file_exists($pad)) return $standaard;
  $ruw = @file_get_contents($pad);
  if ($ruw === false) dataLeesFout($pad);
  $start = strpos($ruw, '{');
  if ($start === false) dataLeesFout($pad);
  $json = json_decode(substr($ruw, $start), true);
  if (!is_array($json) || !isset($json[$sleutel]) || !is_array($json[$sleutel])) dataLeesFout($pad);
  $json['volgnummer'] = isset($json['volgnummer']) ? (int) $json['volgnummer'] : 0;
  return $json;
}

function dataSchrijfAdministratie($pad, $voorloop, array $data, $backup = null) {
  $data['updated'] = date('c');
  $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  if ($json === false) return false;
  if ($backup !== null && !$backup()) return false;
  return dataSchrijfAtomair($pad, $voorloop . $json);
}
