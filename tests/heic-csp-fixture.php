<?php
// Uitsluitend testfixture voor de lokale PHP-server; geen upload of gebruikersdata.
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
if (($_GET['mode'] ?? '') === 'strict') {
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; object-src 'none'; script-src 'self'; style-src 'self'; font-src 'self'; img-src 'self' data: blob:; connect-src 'self'; frame-src 'none'; media-src 'self' blob:; worker-src 'self'; form-action 'none'");
}
?><!doctype html>
<html lang="nl"><head><meta charset="utf-8"><title>HEIC-test</title></head>
<body><script src="/fotoboek-heic.js"></script></body></html>
