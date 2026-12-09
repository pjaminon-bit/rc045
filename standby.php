<?php
// The role is controlled only by an operator-managed server-side file.
function rc045IsStandby(): bool {
    return file_exists(__DIR__ . '/data-backups/.rc045-standby');
}
function rc045StandbyStop(bool $json = false): void {
    if (!rc045IsStandby()) return;
    http_response_code(503);
    header('Cache-Control: no-store');
    header('Retry-After: 60');
    if ($json) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'melding' => 'Deze reserveomgeving accepteert tijdelijk geen wijzigingen.']);
    } else {
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Deze reserveomgeving accepteert tijdelijk geen wijzigingen.';
    }
    exit;
}
