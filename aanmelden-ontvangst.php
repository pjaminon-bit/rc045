<?php
// ============================================================
// RC045 aanmeldingen ontvangen
// ------------------------------------------------------------
// De aanmelding wordt eerst opgeslagen. Daarna verstuurt de browser
// de e-mail via Formspree. Herhaalde inzendingen worden herkend.

// Dit is een openbaar bereikbaar adres. Er is geen inlog en dus ook
// geen csrf-token mogelijk. De afscherming zit in: alleen POST, het
// verborgen honeypotveld, een limiet per ip-adres, harde lengte-
// grenzen op elk veld en een controle op dubbele inzendingen.
// ============================================================

require_once __DIR__ . '/standby.php';
rc045StandbyStop(true);

date_default_timezone_set('Europe/Amsterdam');
header('X-Robots-Tag: noindex, nofollow');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/leden-opslag.php';
require_once __DIR__ . '/paneel-hulp.php';

$pogingenBestand = __DIR__ . '/aanmelden-pogingen.php';
$maxPerUurPerIp  = 5;
$dubbelVenster   = 24 * 60 * 60; // zelfde mailadres binnen een dag: niet nog eens toevoegen

function antwoord($status, $tekst, $extra = []) {
  http_response_code($status);
  echo json_encode(array_merge(['ok' => $status < 400, 'melding' => $tekst], $extra), JSON_UNESCAPED_UNICODE);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  antwoord(405, 'Alleen POST.');
}

// Verwerp array-invoer en onredelijk grote velden voordat PHP stringfuncties gebruikt.
foreach (['website','voornaam','achternaam','email','mobiel','geboortedatum','straat','huisnummer','postcode','stad','land','akkoord_reglement','akkoord_betaling','contributiebedrag'] as $veld) {
  if (isset($_POST[$veld]) && (!is_string($_POST[$veld]) || strlen($_POST[$veld]) > 2000)) {
    antwoord(400, 'Ongeldige invoer.');
  }
}

// ===== Honeypot =====
// Het veld "website" staat verborgen in het formulier. Een echte bezoeker
// laat het leeg, veel bots vullen alles in. Bewust een net antwoord, zodat
// een bot niet leert dat hij herkend is.
if (trim($_POST['website'] ?? '') !== '') {
  antwoord(200, 'Ontvangen.');
}

// ===== Limiet per ip-adres =====
function pogingenLezen($pad) {
  if (!is_file($pad)) return [];
  $ruw = file_get_contents($pad);
  if ($ruw === false) return [];
  $start = strpos($ruw, '{');
  if ($start === false) return [];
  $json = json_decode(substr($ruw, $start), true);
  return is_array($json) ? $json : [];
}

function pogingenSchrijven($pad, $pogingen) {
  $json = json_encode((object) $pogingen, JSON_UNESCAPED_UNICODE);
  return $json !== false && dataSchrijfAtomair($pad, "<?php exit; ?>\n" . $json);
}

$ip = $_SERVER['REMOTE_ADDR'] ?? 'onbekend';
$sleutel = hash('sha256', $ip); // geen ip-adressen op schijf
$nu = time();
$slot = dataSlotOpen();
$pogingen = pogingenLezen($pogingenBestand);

// Alles ouder dan een uur opruimen.
foreach ($pogingen as $k => $tijden) {
  $pogingen[$k] = array_values(array_filter((array) $tijden, function ($t) use ($nu) {
    return $t > $nu - 3600;
  }));
  if (count($pogingen[$k]) === 0) unset($pogingen[$k]);
}

if (isset($pogingen[$sleutel]) && count($pogingen[$sleutel]) >= $maxPerUurPerIp) {
  antwoord(429, 'Te veel aanmeldingen achter elkaar. Probeer het later opnieuw.');
}
$pogingen[$sleutel][] = $nu;
if (!pogingenSchrijven($pogingenBestand, $pogingen)) antwoord(503, 'Aanmelden is tijdelijk niet beschikbaar.');

// ===== Velden overnemen =====
// De namen links komen uit aanmelden.html, rechts staan de velden van
// het ledenbestand. Alles wordt in ledenNormaliseer() nog afgekapt op
// de maximale lengte per veld.
$voornaam   = trim($_POST['voornaam'] ?? '');
$achternaam = trim($_POST['achternaam'] ?? '');
$email      = trim($_POST['email'] ?? '');
$telefoon   = trim($_POST['mobiel'] ?? '');

if ($voornaam === '' || $achternaam === '') {
  antwoord(400, 'Voornaam en achternaam zijn verplicht.');
}
if ($email === '' && $telefoon === '') {
  antwoord(400, 'Vul een mailadres of een telefoonnummer in.');
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  antwoord(400, 'Dat mailadres ziet er niet geldig uit.');
}

foreach (['geboortedatum','straat','huisnummer','postcode','stad','land'] as $veld) {
  if (trim($_POST[$veld] ?? '') === '') antwoord(400, 'Vul alle verplichte velden in.');
}
$geboortedatum = trim($_POST['geboortedatum']);
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $geboortedatum) || !ledenGeldigeDatum($geboortedatum) || $geboortedatum > date('Y-m-d')) {
  antwoord(400, 'Ongeldige geboortedatum.');
}
if (!in_array($_POST['land'], ['Nederland','België','Duitsland','Anders'], true)) antwoord(400, 'Ongeldig land.');
if ($telefoon !== '' && !preg_match('/^\+?[0-9\s()\-]+$/D', $telefoon)) antwoord(400, 'Ongeldig telefoonnummer.');
if ($telefoon !== '' && strlen(preg_replace('/\D/', '', $telefoon)) < 9) antwoord(400, 'Ongeldig telefoonnummer.');
if (($_POST['akkoord_reglement'] ?? '') !== 'ja' || ($_POST['akkoord_betaling'] ?? '') !== 'ja') {
  antwoord(400, 'Beide akkoordverklaringen zijn verplicht.');
}

// Vanaf hier wordt het ledenbestand gelezen, aangevuld en teruggeschreven.
// Dat moet als geheel onder het slot: anders kan een aanmelding die
// binnenkomt terwijl het bestuur net een lid opslaat, of terwijl er een
// tweede aanmelding binnenkomt, het werk van de ander overschrijven. Het
// slot valt vanzelf weg als dit script eindigt, ook via antwoord().
$data = ledenLees();

// Tarieven worden nooit uit door de bezoeker aanpasbare bedragen afgeleid.
$quote = rekentabelAanmelding(rekentabelLees(), $geboortedatum);
if ($quote === null) antwoord(400, 'Contributie kan niet worden berekend.');

// Herhaalde inzending van dezelfde persoon binnen een dag is idempotent,
// ook zonder e-mail. Een gezinslid met hetzelfde contactadres is geen dubbel.
$klein = function ($s) { return function_exists('mb_strtolower') ? mb_strtolower(trim((string) $s), 'UTF-8') : strtolower(trim((string) $s)); };
$cijfers = function ($s) { return preg_replace('/\D/', '', (string) $s); };
foreach ($data['leden'] as $lid) {
  $aangemaakt = strtotime($lid['aangemaakt'] ?? '');
  if ($aangemaakt === false || $aangemaakt <= $nu - $dubbelVenster || ($lid['bron'] ?? '') !== 'aanmeldformulier') continue;
  if ($klein($lid['voornaam'] ?? '') !== $klein($voornaam) || $klein($lid['achternaam'] ?? '') !== $klein($achternaam)
      || ($lid['geboortedatum'] ?? '') !== $geboortedatum) continue;
  $zelfdeMail = $email !== '' && $klein($lid['email'] ?? '') === $klein($email);
  $zelfdeTelefoon = $telefoon !== '' && $cijfers($lid['telefoon'] ?? '') === $cijfers($telefoon);
  if ($zelfdeMail || $zelfdeTelefoon) {
    antwoord(200, 'Ontvangen.', ['contributie' => $lid['aanmelding_contributie'] ?? $quote]);
  }
}

list($straat, $huisnummer) = ledenSplitsAdres($_POST['straat'] ?? '', $_POST['huisnummer'] ?? '');

$lid = ledenNormaliseer([
  'voornaam'       => $voornaam,
  'achternaam'     => $achternaam,
  'geboortedatum'  => $_POST['geboortedatum'] ?? '',
  'straat'         => $straat,
  'huisnummer'     => $huisnummer,
  'postcode'       => $_POST['postcode'] ?? '',
  'gemeente'       => $_POST['stad'] ?? '',
  'land'           => $_POST['land'] ?? '',
  'telefoon'       => $telefoon,
  'email'          => $email,
  'status'         => 'nieuw',
  'inschrijfdatum' => date('Y-m-d'),
]);

$lid['nummer'] = ledenVolgendNummer($data);
$lid['bron'] = 'aanmeldformulier';
$lid['aanmelding_akkoord'] = ['reglement' => true, 'betaling' => true, 'tijd' => date('c')];

// Bewaar contributie en inschrijfgeld afzonderlijk, nog niet betaald.
$lid['aanmelding_contributie'] = $quote;
$lid = ledenZetContributie($lid, $quote['jaar'], [
  'status' => 'open', 'bedrag' => $quote['contributie'], 'inschrijfgeld' => $quote['inschrijfgeld'],
  'betaald_op' => '', 'opmerking' => 'Serverberekening bij aanmelding; te verifiëren.'
]);

// December: het volgende jaar is direct verschuldigd, maar nog niet ontvangen.
if ($quote['volgend_nu_te_betalen']) {
  $lid = ledenZetContributie($lid, $quote['volgend_jaar'], [
    'status'=>'open', 'bedrag'=>$quote['volgend_bedrag'], 'inschrijfgeld'=>0,
    'betaald_op'=>'', 'opmerking'=>'Jaarcontributie volgend jaar; direct verschuldigd bij aanmelding.'
  ]);
}
$data['leden'][] = $lid;
$data['volgnummer'] = $lid['nummer'];

$opgeslagen = ledenSchrijf($data);
dataSlotDicht($slot);

if (!$opgeslagen) {
  antwoord(500, 'Opslaan mislukt.');
}

antwoord(200, 'Ontvangen.', ['contributie' => $quote]);
