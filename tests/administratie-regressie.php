<?php
// Alleen tijdelijke fixtures; nooit live data.
date_default_timezone_set('Europe/Amsterdam');
require_once __DIR__ . '/../leden-opslag.php';
require_once __DIR__ . '/../paneel-hulp.php';
function verwacht($waar, $melding) {
  if (!$waar) { fwrite(STDERR, $melding . PHP_EOL); exit(1); }
}
$rt = array_merge($rekentabelStandaard, ['jaar' => 2026, 'jeugd_jaarbedrag_volgend' => 60, 'senior_jaarbedrag_volgend' => 120]);
$q = rekentabelAanmelding($rt, '2010-07-01', new DateTimeImmutable('2026-11-28'));
verwacht($q['jeugd'] === true && $q['contributie'] === 4.0 && $q['inschrijfgeld'] === 10.0 && $q['totaal'] === 14.0, 'Jeugd / pro rata november');
verwacht($q['volgend_bedrag'] === 120.0, 'Volgend jaar senior');
$q = rekentabelAanmelding($rt, '2000-01-01', new DateTimeImmutable('2026-12-01'));
verwacht($q['contributie'] === 0.0 && $q['totaal'] === 10.0, 'December alleen inschrijfgeld');
$q = rekentabelAanmelding($rt, '2011-01-01', new DateTimeImmutable('2026-01-01'));
verwacht($q['jeugd'] === true && $q['volgend_bedrag'] === 120.0, 'Leeftijd op 1 januari');
$q = rekentabelAanmelding($rt, '2010-01-01', new DateTimeImmutable('2026-01-01'));
verwacht($q['jeugd'] === false && $q['contributie'] === 92.0, 'Senior in januari');
$gratis = array_merge($rt, ['jeugd_jaarbedrag' => 0, 'inschrijfkosten' => 0]);
$q = rekentabelAanmelding($gratis, '2015-01-01', new DateTimeImmutable('2026-11-28'));
verwacht($q['totaal'] === 0.0, 'Gratis tarief blijft nul');
$map = sys_get_temp_dir() . '/rc045-test-' . bin2hex(random_bytes(6));
mkdir($map, 0700);
try {
  $pad = $map . '/data.json';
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
  rmdir($map);
}
echo "Administratieregressietests geslaagd.\n";
