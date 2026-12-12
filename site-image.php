<?php
// The original src remains the fallback and lightbox source. On hosts that
// do not run the optional build step this helper emits nothing.
function rc045ResponsiveImageAttrs(string $source,string $sizes): string {
    static $manifest = null;
    if ($manifest === null) {
        $path = __DIR__.'/images/optimized/manifest.json';
        $raw = is_readable($path) ? @file_get_contents($path) : false;
        $data = $raw === false ? null : json_decode($raw,true);
        $manifest = is_array($data) ? $data : [];
    }
    if (!preg_match('#^images/[a-z0-9_-]+\.jpg$#D',$source)) return '';
    $entry = $manifest[$source] ?? null;
    if (!is_array($entry) || !is_int($entry['width'] ?? null)) return '';
    $parts = [];
    if (!is_array($entry['variants'] ?? null)) return '';
    foreach ($entry['variants'] as $variant) {
        if (!is_array($variant)) continue;
        $path = $variant['path'] ?? '';
        $width = $variant['width'] ?? 0;
        if (is_string($path) && preg_match('#^images/optimized/[a-z0-9_-]+\.webp$#D',$path)
            && is_int($width) && $width>0 && $width<$entry['width'] && is_file(__DIR__.'/'.$path)) {
            $parts[] = $path.' '.$width.'w';
        }
    }
    if (!$parts) return '';
    $parts[] = $source.' '.$entry['width'].'w';
    return ' srcset="'.htmlspecialchars(implode(', ',$parts),ENT_QUOTES,'UTF-8').'" sizes="'.htmlspecialchars($sizes,ENT_QUOTES,'UTF-8').'"';
}

/** Alleen bekende, door de build gegenereerde assets; geen dynamische bestandspaden. */
function rc045CriticalImage(string $key): string {
    $assets = [
        'logo-small'=>['logo-144','rc045-logo.png'],
        'logo-home'=>['logo-320','rc045-logo.png'],
        'fotoboek-mobile'=>['fotoboek-hero-mobile','images/crawlercollage.jpg'],
        'fotoboek-desktop'=>['fotoboek-hero-desktop','images/crawlercollage.jpg'],
    ];
    if (!isset($assets[$key])) throw new InvalidArgumentException('Onbekend asset');
    [$name,$fallback] = $assets[$key];
    $path = 'images/optimized/'.$name.'.webp';
    $file = __DIR__.'/'.$path;
    if (!is_file($file)) return $fallback;
    return $path.'?v='.substr(hash_file('sha256',$file),0,16);
}
