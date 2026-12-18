<?php
// Intern CMS-onderdeel, uitsluitend laden vanuit beheer.php.
if (!defined('RC045_BEHEER_MODULES')) { http_response_code(404); exit; }

// Keuzelijst voor de tijd-dropdowns bij woensdag/zaterdag/zondag: elk half uur van
// 06:00 tot 22:00. Ruim genoeg voor elke realistische openingstijd, met een
// vinkje-vriendelijk aantal opties (geen losse minuten).
function contactTijdOpties() {
  $opties = [];
  for ($minuten = 6 * 60; $minuten <= 22 * 60; $minuten += 30) {
    $opties[] = sprintf('%02d:%02d', intdiv($minuten, 60), $minuten % 60);
  }
  return $opties;
}

// De standen die een dag kan hebben. De sleutel gaat naar
// data/contact.json, het label staat in het keuzemenu hieronder. De tekst die
// bezoekers zien staat niet hier maar in de vertalingen van index.html, zodat
// de melding automatisch in het Nederlands, Engels en Duits klopt.
function contactStatusOpties() {
  return [
    'open' => 'Open (normale tijden)',
    'animo' => '🤝 Alleen bij voldoende animo',
    'animo_leden' => '🤝 Alleen bij voldoende animo, en alleen voor leden',
    'leden' => '👥 Alleen open voor leden',
    'bekend_vrijdag' => '📣 Vrijdag voor 20.00 uur maken we de openingstijden bekend',
    'gesloten' => '⛔ Gesloten',
    'onderhoud' => '🔧 Gesloten i.v.m. onderhoud',
    'weer' => '🌧️ Gesloten i.v.m. slecht weer',
  ];
}

// Standen die bij de vaste opzet van een dag horen en dus niet vanzelf mogen
// vervallen. De overige standen zijn tijdelijke afwijkingen en krijgen wel een
// vervalmoment mee.
function contactVasteStanden() {
  return ['open', 'animo', 'animo_leden'];
}

// Vergelijk dezelfde effectieve tijden die het formulier toont, ook bij oude
// contactbestanden en tijdelijke standen die inmiddels zijn verlopen.
function contactBeheerLees($pad, $weekreset = true) {
  $contact = rc045ContactLees($pad, $weekreset);
  $standaard = rc045ContactStandaard()['openingstijden'];
  $statusOpties = contactStatusOpties();
  foreach ($contact['openingstijden'] as $dag => $waarden) {
    $terugval = $standaard[$dag]['status'];
    $status = $waarden['status'];
    if (!isset($statusOpties[$status]) || !empty($waarden['gesloten'])) {
      $status = !empty($waarden['gesloten']) ? 'onderhoud' : $terugval;
    }
    $waarden['status'] = $status;
    $stand = in_array($status, contactVasteStanden(), true) ? $status : rc045ContactStand($waarden, $terugval);
    $contact['openingstijden'][$dag] = [
      'van' => $waarden['van'], 'tot' => $waarden['tot'], 'status' => $stand,
      'status_tot' => in_array($stand, contactVasteStanden(), true) ? '' : $waarden['status_tot'],
    ];
    $blokken = rc045NormaliseerTijdblokken($waarden['tijdblokken'] ?? null, $dag);
    if ($blokken) $contact['openingstijden'][$dag]['tijdblokken'] = $blokken;
  }
  return $contact;
}

function contactUrenBijgewerkt($vorig, $openingstijden) {
  if ($vorig['openingstijden'] == $openingstijden) {
    return $vorig['openingstijden_bijgewerkt'] ?? '';
  }
  return (new DateTimeImmutable('now', new DateTimeZone('Europe/Amsterdam')))->format('d-m-Y H:i');
}

// Het moment waarop een tijdelijke melding vanzelf vervalt: de eerstvolgende
// keer dat die dag zich voordoet, om 20:00. Wordt de stand op zaterdagochtend
// gezet, dan geldt hij diezelfde zaterdag; wordt hij zaterdagavond na achten
// gezet, dan geldt hij de zaterdag erna. Er wordt een absolute tijd met
// tijdzone weggeschreven, zodat de website hem los van de tijdzone van de
// bezoeker goed vergelijkt.
//
// Uitzondering is de stand 'bekend_vrijdag': die belooft een bekendmaking op
// vrijdag voor 20.00 uur en hoort dus op dat moment te vervallen, niet op de
// dag zelf. Blijft hij anders staan, dan leest een bezoeker op zaterdagochtend
// nog steeds dat het vrijdag bekend wordt.
function contactVervalMoment($dag, $status = '') {
  $engelseDagen = ['woensdag' => 'wednesday', 'zaterdag' => 'saturday', 'zondag' => 'sunday'];
  // Het uur waarop de melding vervalt ligt per dag net na sluitingstijd.
  // Woensdag loopt tot 22:00 en krijgt daarom een later moment dan het weekend.
  $vervalUur = ['woensdag' => 23, 'zaterdag' => 20, 'zondag' => 20];
  if (!isset($engelseDagen[$dag])) return '';
  $engelseDag = $status === 'bekend_vrijdag' ? 'friday' : $engelseDagen[$dag];
  $uur = $status === 'bekend_vrijdag' ? 20 : $vervalUur[$dag];
  $tz = new DateTimeZone('Europe/Amsterdam');
  $nu = new DateTime('now', $tz);
  $verval = (clone $nu)->modify('this ' . $engelseDag)->setTime($uur, 0);
  if ($verval <= $nu) {
    $verval = (clone $nu)->modify('next ' . $engelseDag)->setTime($uur, 0);
  }
  return $verval->format('c');
}

// Leesbare weergave van het vervalmoment voor in het beheerscherm.
function contactVervalTekst($iso) {
  if (!$iso) return '';
  try {
    $moment = new DateTime($iso);
    $moment->setTimezone(new DateTimeZone('Europe/Amsterdam'));
  } catch (Exception $e) {
    return '';
  }
  $dagen = ['Sun' => 'zondag', 'Mon' => 'maandag', 'Tue' => 'dinsdag', 'Wed' => 'woensdag', 'Thu' => 'donderdag', 'Fri' => 'vrijdag', 'Sat' => 'zaterdag'];
  $maanden = [1 => 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december'];
  return ($dagen[$moment->format('D')] ?? '') . ' ' . $moment->format('j') . ' ' . ($maanden[(int)$moment->format('n')] ?? '') . ' om ' . $moment->format('H:i');
}



function kort($tekst, $max) {
  $tekst = trim($tekst);
  return function_exists('mb_substr') ? mb_substr($tekst, 0, $max) : substr($tekst, 0, $max);
}

// Vult $standaard aan met wat er al is opgeslagen in $opgeslagen, maar laat
// een leeg opgeslagen veld NOOIT een goedgevulde standaardtekst overschrijven.
// array_merge() deed dat namelijk wel: als een veld ooit een keer leeg is
// opgeslagen (bv. omdat het formulier op dat moment nog niet compleet was),
// bleef het voorgoed leeg in beheer, ook nadat de standaardtekst in de code
// later weer goed gevuld werd. Dit is de fix voor dat probleem.
function vulStandaardAan($standaard, $opgeslagen) {
  if (!is_array($opgeslagen)) return $standaard;
  $resultaat = $standaard;
  foreach ($standaard as $sleutel => $default) {
    if (!array_key_exists($sleutel, $opgeslagen)) continue;
    $waarde = $opgeslagen[$sleutel];
    if (is_array($default)) {
      // Veld met nl/en/de: per taal apart bekijken, lege taal = standaard
      // erin laten staan in plaats van leegmaken.
      if (!is_array($waarde)) continue;
      foreach ($default as $taal => $standaardTekst) {
        if (isset($waarde[$taal]) && is_string($waarde[$taal]) && trim($waarde[$taal]) !== '') {
          $resultaat[$sleutel][$taal] = $waarde[$taal];
        }
      }
    } else {
      // Los tekstveld (bv. iban_number): alleen overnemen als niet leeg.
      if (is_string($waarde) && trim($waarde) !== '') {
        $resultaat[$sleutel] = $waarde;
      }
    }
  }
  return $resultaat;
}

// Datum tonen als dd-mm-jjjj in beheer-formulieren, opgeslagen blijft overal
// gewoon yyyy-mm-dd (ISO), want daar rekent de rest van de site (homepage,
// sortering, leeftijdsberekening) mee. Was eerst alleen voor Agenda, geldt nu
// voor elk datumveld in beheer.php: Nieuws, Media, Fotoboek, Leden.


// dd-mm-jjjj (of dd/mm/jjjj, of aaneengeschreven als 8 cijfers ddmmjjjj)
// uit een formulier terugzetten naar yyyy-mm-dd. Ongeldige of lege invoer
// wordt gewoon een lege datum.
function datumNaarIso($tekst) {
  $tekst = trim((string) $tekst);
  if (preg_match('#^(\d{2})[/-]?(\d{2})[/-]?(\d{4})$#', $tekst, $m)) {
    $dag = (int) $m[1]; $maand = (int) $m[2]; $jaar = (int) $m[3];
    if (checkdate($maand, $dag, $jaar)) {
      return sprintf('%04d-%02d-%02d', $jaar, $maand, $dag);
    }
  }
  return '';
}

// Zet een tijdgestempelde kopie van $pad in $backupMap voordat schrijfJson()
// de huidige inhoud overschrijft, en ruimt daarna oude kopieën van datzelfde
// bestand op (ouder dan $bewaardagen, met $maxPerBestand als hardstop).
// Een mislukte back-up blokkeert de wijziging om herstel mogelijk te houden.
// maakDataBackup() staat in auth.php: schrijfGebruikers() heeft hem daar ook
// nodig en die functie hoort bij de inlogafhandeling.

function schrijfJson($pad, $data) {
  global $dataBackupMap, $dataBackupBewaardagen, $dataBackupMaxPerBestand;
  $inhoud = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  if ($inhoud === false) return false;
  if (!maakDataBackup($pad, $dataBackupMap, $dataBackupBewaardagen, $dataBackupMaxPerBestand)) return false;
  $map = dirname($pad);
  if (!is_dir($map) && !@mkdir($map, 0755, true) && !is_dir($map)) return false;
  return dataSchrijfAtomair($pad, $inhoud, 0644);
}

// Geeft de beschikbare back-ups van precies één bestand terug (nieuwste
// eerst), als array van ['bestand' => bestandsnaam zonder pad, 'tijd' =>
// unix-timestamp]. $basisnaam is bijv. "fotoboek.json", zonder pad.
function lijstDataBackups($backupMap, $basisnaam) {
  $bestanden = @glob($backupMap . '/*_' . $basisnaam);
  if ($bestanden === false) return [];
  $resultaat = [];
  foreach ($bestanden as $b) {
    $tijd = @filemtime($b);
    if ($tijd === false) continue;
    $resultaat[] = ['bestand' => basename($b), 'tijd' => $tijd];
  }
  usort($resultaat, function($a, $b) { return $b['tijd'] <=> $a['tijd']; });
  return $resultaat;
}

// Leest de afmetingen van een sponsorlogo dat al op de server staat. Die gaan
// mee in sponsors.json, zodat de website width/height op het <img> kan zetten
// en de footer niet verspringt terwijl de logo's laden. Bestaat het bestand
// niet (meer), dan komen er nullen uit en laat de website de attributen weg.
function sponsorLogoAfmetingen($bestandsnaam) {
  global $sponsorMap;
  if ($bestandsnaam === '') return ['width' => 0, 'height' => 0];
  $pad = $sponsorMap . '/' . $bestandsnaam;
  if (!is_file($pad)) return ['width' => 0, 'height' => 0];
  $info = @getimagesize($pad);
  if ($info === false) return ['width' => 0, 'height' => 0];
  return ['width' => (int) $info[0], 'height' => (int) $info[1]];
}

// Verwerkt (optioneel) een geüpload sponsorlogo. Zonder nieuw bestand blijft
// het huidige logo staan. Bij een nieuw bestand: alleen PNG/JPG/WEBP, max 1MB,
// en een echte afbeelding (gecontroleerd met getimagesize, niet alleen de
// bestandsnaam). Het logo krijgt altijd een vaste naam per slot, zodat een
// vervanging het oude bestand netjes overschrijft.
function verwerkSponsorLogo($bestandVeld, $slotIndex, $huidig) {
  global $sponsorMap;
  if (!isset($_FILES[$bestandVeld]) || $_FILES[$bestandVeld]['error'] === UPLOAD_ERR_NO_FILE) {
    // Geen nieuwe upload: afmetingen alsnog van het bestaande bestand lezen,
    // zodat oudere regels zonder die velden bij de eerstvolgende opslag
    // vanzelf worden aangevuld.
    return ['ok' => true, 'logo' => $huidig] + sponsorLogoAfmetingen($huidig);
  }
  $bestand = $_FILES[$bestandVeld];
  if ($bestand['error'] === UPLOAD_ERR_INI_SIZE || $bestand['error'] === UPLOAD_ERR_FORM_SIZE) {
    return ['ok' => false, 'fout' => 'logo is te groot.'];
  }
  if ($bestand['error'] !== UPLOAD_ERR_OK) {
    return ['ok' => false, 'fout' => 'uploaden van het logo is mislukt.'];
  }
  if ($bestand['size'] > 1024 * 1024) {
    return ['ok' => false, 'fout' => 'logo is groter dan 1 MB.'];
  }
  $info = @getimagesize($bestand['tmp_name']);
  if ($info === false) {
    return ['ok' => false, 'fout' => 'bestand is geen geldige afbeelding.'];
  }
  $extensies = [IMAGETYPE_PNG => 'png', IMAGETYPE_JPEG => 'jpg', IMAGETYPE_WEBP => 'webp'];
  if (!isset($extensies[$info[2]])) {
    return ['ok' => false, 'fout' => 'alleen PNG, JPG of WEBP toegestaan.'];
  }
  if (!is_dir($sponsorMap)) {
    mkdir($sponsorMap, 0755, true);
  }
  foreach (glob($sponsorMap . '/sponsor_' . $slotIndex . '.*') as $oud) {
    @unlink($oud);
  }
  $bestandsnaam = 'sponsor_' . $slotIndex . '.' . $extensies[$info[2]];
  if (!move_uploaded_file($bestand['tmp_name'], $sponsorMap . '/' . $bestandsnaam)) {
    return ['ok' => false, 'fout' => 'opslaan van het logo op de server is mislukt.'];
  }
  return ['ok' => true, 'logo' => $bestandsnaam, 'width' => (int) $info[0], 'height' => (int) $info[1]];
}

// ===== Fotoboek: albums en foto's =====

// Maakt van een titel een URL-veilige mapnaam, bijv. "ZomerBBQ 2026" -> "zomerbbq-2026".
function maakSlug($tekst) {
  $tekst = trim($tekst);
  if (function_exists('iconv')) {
    $vertaald = @iconv('UTF-8', 'ASCII//TRANSLIT', $tekst);
    if ($vertaald !== false) $tekst = $vertaald;
  }
  $tekst = strtolower($tekst);
  $tekst = preg_replace('/[^a-z0-9]+/', '-', $tekst);
  $tekst = trim($tekst, '-');
  return $tekst === '' ? 'album' : $tekst;
}

// Zorgt dat een slug uniek is tussen de al bestaande albums (voegt -2, -3, enz. toe).
function uniekeSlug($basisSlug, $bestaandeSlugs) {
  $slug = $basisSlug;
  $i = 2;
  while (in_array($slug, $bestaandeSlugs, true)) {
    $slug = $basisSlug . '-' . $i;
    $i++;
  }
  return $slug;
}

// Verkleint een GD-afbeelding naar max $maxBreedte, alleen indien nodig (nooit vergroten).
function fotoboekSchaalAf($bron, $breedte, $hoogte, $maxBreedte) {
  if ($breedte <= $maxBreedte) {
    $nieuw = imagecreatetruecolor($breedte, $hoogte);
    imagecopy($nieuw, $bron, 0, 0, 0, 0, $breedte, $hoogte);
    return $nieuw;
  }
  $factor = $maxBreedte / $breedte;
  $nieuweBreedte = $maxBreedte;
  $nieuweHoogte = (int) round($hoogte * $factor);
  $nieuw = imagecreatetruecolor($nieuweBreedte, $nieuweHoogte);
  imagecopyresampled($nieuw, $bron, 0, 0, 0, 0, $nieuweBreedte, $nieuweHoogte, $breedte, $hoogte);
  return $nieuw;
}

// Zet een klein, semi-transparant watermerk (RC045-logo + "rc045.nl") rechtsonder
// in de afbeelding. Alleen bedoeld voor de volledige (web) versie, niet de thumbnail.
function fotoboekZetWatermerk($afbeelding, $logoPad) {
  $breedte = imagesx($afbeelding);
  $hoogte  = imagesy($afbeelding);

  $logoHoogte = (int) max(18, min(36, round($hoogte * 0.035)));
  $padding    = (int) round($logoHoogte * 0.45);

  $logo = null;
  if ($logoPad && file_exists($logoPad)) {
    $logoBron = @imagecreatefrompng($logoPad);
    if ($logoBron) {
      $logoBreedteOrig = imagesx($logoBron);
      $logoHoogteOrig  = imagesy($logoBron);
      if ($logoHoogteOrig > 0) {
        $logoBreedte = (int) round($logoHoogte * ($logoBreedteOrig / $logoHoogteOrig));
        $logo = imagecreatetruecolor($logoBreedte, $logoHoogte);
        imagealphablending($logo, false);
        imagesavealpha($logo, true);
        $transparant = imagecolorallocatealpha($logo, 0, 0, 0, 127);
        imagefilledrectangle($logo, 0, 0, $logoBreedte, $logoHoogte, $transparant);
        imagealphablending($logo, true);
        imagecopyresampled($logo, $logoBron, 0, 0, 0, 0, $logoBreedte, $logoHoogte, $logoBreedteOrig, $logoHoogteOrig);
      }
      imagedestroy($logoBron);
    }
  }

  $tekst = 'rc045.nl';
  $lettergrootte = 3; // ingebouwd GD-lettertype, 1 t/m 5; 3 is klein en leesbaar
  $tekstBreedte = imagefontwidth($lettergrootte) * strlen($tekst);
  $tekstHoogte  = imagefontheight($lettergrootte);

  $logoBreedte = $logo ? imagesx($logo) : 0;
  $tussenruimte = $logo ? (int) round($padding * 0.6) : 0;
  $vlakBreedte = $logoBreedte + $tussenruimte + $tekstBreedte + $padding * 2;
  $vlakHoogte  = max($logoHoogte, $tekstHoogte) + $padding;

  $x2 = $breedte - $padding;
  $y2 = $hoogte - $padding;
  $x1 = (int) round($x2 - $vlakBreedte);
  $y1 = (int) round($y2 - $vlakHoogte);

  // subtiel donker vlak achter het watermerk, zodat het op elke foto leesbaar blijft
  imagealphablending($afbeelding, true);
  $vlakKleur = imagecolorallocatealpha($afbeelding, 20, 24, 15, 55);
  imagefilledrectangle($afbeelding, $x1, $y1, $x2, $y2, $vlakKleur);

  $middenY = (int) round(($y1 + $y2) / 2);
  $huidigeX = $x1 + $padding;

  if ($logo) {
    imagecopy($afbeelding, $logo, $huidigeX, $middenY - (int) round(imagesy($logo) / 2), 0, 0, imagesx($logo), imagesy($logo));
    $huidigeX += imagesx($logo) + $tussenruimte;
    imagedestroy($logo);
  }

  $wit = imagecolorallocate($afbeelding, 255, 255, 255);
  imagestring($afbeelding, $lettergrootte, $huidigeX, $middenY - (int) round($tekstHoogte / 2), $tekst, $wit);
}

// Verwerkt een geuploade foto: EXIF-rotatie corrigeren, verkleinen naar een
// volledige (web) versie en een thumbnail, optioneel watermerk toevoegen.
// Slaat beide versies op en geeft de opgeslagen breedte/hoogte terug (nodig
// voor de lightbox op de website).
function verwerkFotoboekFoto($tmpPad, $volledigPad, $thumbPad, $watermerkAan, $logoPad, $maxVolledig, $maxThumb) {
  $info = @getimagesize($tmpPad);
  if ($info === false) return ['ok' => false, 'fout' => 'bestand is geen geldige afbeelding.'];

  switch ($info[2]) {
    case IMAGETYPE_JPEG: $bron = @imagecreatefromjpeg($tmpPad); break;
    case IMAGETYPE_PNG:  $bron = @imagecreatefrompng($tmpPad); break;
    case IMAGETYPE_WEBP: $bron = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPad) : false; break;
    default: $bron = false;
  }
  if (!$bron) return ['ok' => false, 'fout' => 'alleen JPG, PNG of WEBP toegestaan, of bestand kon niet worden geopend.'];

  // EXIF-rotatie corrigeren (mobiele foto's staan vaak "verkeerd om" in de bestandsdata).
  // Niet elke server heeft de exif-extensie aan staan, vandaar de function_exists-check.
  if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
    $exif = @exif_read_data($tmpPad);
    if ($exif && !empty($exif['Orientation'])) {
      if ($exif['Orientation'] === 3) { $gedraaid = imagerotate($bron, 180, 0); imagedestroy($bron); $bron = $gedraaid; }
      elseif ($exif['Orientation'] === 6) { $gedraaid = imagerotate($bron, -90, 0); imagedestroy($bron); $bron = $gedraaid; }
      elseif ($exif['Orientation'] === 8) { $gedraaid = imagerotate($bron, 90, 0); imagedestroy($bron); $bron = $gedraaid; }
    }
  }

  $breedte = imagesx($bron);
  $hoogte  = imagesy($bron);

  $volledig = fotoboekSchaalAf($bron, $breedte, $hoogte, $maxVolledig);
  if ($watermerkAan) fotoboekZetWatermerk($volledig, $logoPad);
  imagejpeg($volledig, $volledigPad, 82);
  $opgeslagenBreedte = imagesx($volledig);
  $opgeslagenHoogte  = imagesy($volledig);
  imagedestroy($volledig);

  $thumb = fotoboekSchaalAf($bron, $breedte, $hoogte, $maxThumb);
  imagejpeg($thumb, $thumbPad, 78);
  imagedestroy($thumb);

  imagedestroy($bron);

  return ['ok' => true, 'width' => $opgeslagenBreedte, 'height' => $opgeslagenHoogte];
}

// Slaat de in de browser gemaakte video-thumbnail (een los frame uit de video,
// als data-URL meegestuurd door JavaScript) op als volledige en thumb-versie,
// net als bij foto's. Geen watermerk: dit is geen upload van een foto, maar
// een automatisch gegrabt frame uit een video. Komt er geen (geldige)
// thumbnail binnen, dan slaat de video zelf gewoon toch op, alleen zonder
// voorbeeldbeeld; de website toont dan een generiek video-icoon.
function verwerkFotoboekVideoPoster($dataUrl, $volledigPad, $thumbPad, $maxVolledig, $maxThumb) {
  if (!preg_match('#^data:image/(jpeg|jpg|png);base64,(.+)$#s', $dataUrl, $match)) {
    return ['ok' => false, 'width' => 0, 'height' => 0];
  }
  $ruw = base64_decode($match[2], true);
  if ($ruw === false) return ['ok' => false, 'width' => 0, 'height' => 0];

  $bron = @imagecreatefromstring($ruw);
  if (!$bron) return ['ok' => false, 'width' => 0, 'height' => 0];

  $breedte = imagesx($bron);
  $hoogte  = imagesy($bron);

  $volledig = fotoboekSchaalAf($bron, $breedte, $hoogte, $maxVolledig);
  imagejpeg($volledig, $volledigPad, 82);
  $opgeslagenBreedte = imagesx($volledig);
  $opgeslagenHoogte  = imagesy($volledig);
  imagedestroy($volledig);

  $thumb = fotoboekSchaalAf($bron, $breedte, $hoogte, $maxThumb);
  imagejpeg($thumb, $thumbPad, 78);
  imagedestroy($thumb);

  imagedestroy($bron);

  return ['ok' => true, 'width' => $opgeslagenBreedte, 'height' => $opgeslagenHoogte];
}

// Zet alsnog een watermerk op een foto die al eerder (zonder watermerk) is
// geüpload. Werkt rechtstreeks op de al opgeslagen volledige (web) versie,
// er wordt niet opnieuw geschaald. De thumbnail blijft ongemoeid, net als bij
// nieuwe uploads. Kan niet ongedaan gemaakt worden: het origineel zonder
// watermerk is niet bewaard.
function fotoboekWatermerkBestaandeFoto($volledigPad, $logoPad) {
  $info = @getimagesize($volledigPad);
  if ($info === false || $info[2] !== IMAGETYPE_JPEG) return false;
  $bron = @imagecreatefromjpeg($volledigPad);
  if (!$bron) return false;
  fotoboekZetWatermerk($bron, $logoPad);
  $ok = imagejpeg($bron, $volledigPad, 82);
  imagedestroy($bron);
  return $ok;
}

// Verwijdert een map met alle inhoud (album verwijderen inclusief foto's en thumbnails).
function verwijderMapRecursief($pad) {
  if (!is_dir($pad)) return;
  foreach (scandir($pad) as $item) {
    if ($item === '.' || $item === '..') continue;
    $volledig = $pad . '/' . $item;
    if (is_dir($volledig)) verwijderMapRecursief($volledig);
    else @unlink($volledig);
  }
  @rmdir($pad);
}

