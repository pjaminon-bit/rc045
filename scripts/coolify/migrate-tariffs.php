<?php
// CLI-only migration; installed outside the webroot and run as www-data.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit(1); }
require_once '/var/www/html/standby.php';
require_once '/var/www/html/paneel-hulp.php';
if (rc045IsStandby()) exit(0);
$pad = '/var/www/html/data/rekentabel.json';
$slot = dataSlotOpen();
try {
    if (is_link($pad)) throw new RuntimeException('Unexpected tariff symlink');
    $bestaand = [];
    if (file_exists($pad)) {
        $raw = file_get_contents($pad);
        $bestaand = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($bestaand)) throw new RuntimeException('Invalid tariff configuration');
        if ((int) ($bestaand['tariefversie'] ?? 0) >= 202701) exit(0);
    }
    $rt = rekentabelLees($pad);
    if (!dataBackupKopie($pad, '/var/www/html/data-backups', 90, 200)) {
        throw new RuntimeException('Tariff backup failed');
    }
    $json = json_encode($rt, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    if (!dataSchrijfAtomair($pad, $json . "\n", 0644)) {
        throw new RuntimeException('Tariff migration write failed');
    }
    echo "RC045: definitieve contributie 2027 opgeslagen.\n";
} finally {
    dataSlotDicht($slot);
}
