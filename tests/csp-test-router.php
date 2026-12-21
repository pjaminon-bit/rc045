<?php
// Only for the existing local CI PHP server. Apache remains the production router.
declare(strict_types=1);
if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$worker = $path === '/vendor/heic2any/rc045-decoder-worker.js';
$public = $path === '/' || preg_match('~^/(?:index|aanmelden|ontstaan|baanreglement|media|fotoboek|bedankt|crawlerbaan|basherbaan|jump-track|gastrijden|bericht|activiteit)\.(?:php|html)$~D', $path);
if (!$worker && !$public) {
    return false;
}
$file = $worker ? basename($path) : ($path === '/' ? 'index.php' : preg_replace('~\.html$~D', '.php', basename($path)));

// Use the exact enforced Apache policy, not a separately maintained copy.
$config = file_get_contents($root . '/.htaccess');
preg_match_all('~<FilesMatch "([^"]+)">\R\s*Header always set Content-Security-Policy "([^"]+)"\R\s*</FilesMatch>~', $config, $matches, PREG_SET_ORDER);
foreach ($matches as $match) {
    if (preg_match('~' . $match[1] . '~D', $file)) {
        header('Content-Security-Policy: ' . $match[2]);
        if ($worker) {
            header('Content-Type: application/javascript; charset=utf-8');
            readfile($root . '/vendor/heic2any/rc045-decoder-worker.js');
        } else {
            require $root . '/' . $file;
        }
        return true;
    }
}
// A missing enforced policy is a test configuration error, not a silent fallback.
http_response_code(500);
echo 'CI CSP policy missing';
return true;
