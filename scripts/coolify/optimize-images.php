<?php
// Build-only: derive smaller WebP variants of repository-owned photos.
// Never read/write runtime albums, sponsor uploads or production data.
if (PHP_SAPI !== 'cli' || $argc !== 2) exit(1);
$root = rtrim($argv[1], '/');
if (!function_exists('imagewebp')) throw new RuntimeException('GD WebP ontbreekt.');
$files = [
    'crawlergroep.jpg','basherbaaneersteaanleglucht.jpg','crawlercollage.jpg','crawlercollage2.jpg',
    'crawlercollage3.jpg','crawlercollage4.jpg','crawlergroen.jpg','crawlerblauw.jpg','crawlerobstakel.jpg',
    'basherjump.jpg','basherbocht2.jpg','basherjumpen.jpg','basherbaaneersteaanleg.jpg',
    'basherbaaneersteaanleghek.jpg','basherbaaneersteaanlegmaaien.jpg','basherbaaneersteaanlegtrack.jpg',
    'crawlerbaaneersteaanleg.jpg'
];
$dest = $root.'/images/optimized';
if (!is_dir($dest) && !mkdir($dest,0755,true)) throw new RuntimeException('Geen uitvoermap.');
$manifest = [];
foreach ($files as $file) {
    $source = $root.'/images/'.$file;
    if (!is_file($source)) throw new RuntimeException('Ontbrekende bronfoto: '.$file);
    $size = getimagesize($source);
    if (!$size || $size[2] !== IMAGETYPE_JPEG) throw new RuntimeException('Geen JPEG: '.$file);
    // Do not change the browser's orientation of EXIF-rotated originals.
    $exif = function_exists('exif_read_data') ? @exif_read_data($source) : null;
    if (is_array($exif) && (int)($exif['Orientation'] ?? 1) !== 1) continue;
    $original = imagecreatefromjpeg($source);
    if (!$original) throw new RuntimeException('Kan JPEG niet openen: '.$file);
    $width = imagesx($original); $height = imagesy($original);
    $hash = substr(hash('sha256','rc045-webp-v1:'.hash_file('sha256',$source)),0,16);
    $variants = [];
    foreach ([480,960,1600] as $target) {
        if ($target >= $width) continue;
        $h = max(1,(int)round($height*$target/$width));
        $scaled = imagescale($original,$target,$h,IMG_BICUBIC_FIXED);
        if (!$scaled) throw new RuntimeException('Kan foto niet schalen.');
        $name = pathinfo($file,PATHINFO_FILENAME).'-'.$hash.'-'.$target.'.webp';
        $path = $dest.'/'.$name;
        if (!imagewebp($scaled,$path,82)) throw new RuntimeException('WebP-opslag mislukt.');
        imagedestroy($scaled);
        if (filesize($path) >= filesize($source)) { unlink($path); continue; }
        $variants[] = ['path'=>'images/optimized/'.$name,'width'=>$target];
    }
    imagedestroy($original);
    if ($variants) $manifest['images/'.$file] = ['width'=>$width,'variants'=>$variants];
}
if (!$manifest) throw new RuntimeException('Geen bruikbare WebP-varianten gemaakt.');
if (file_put_contents($dest.'/manifest.json',json_encode($manifest,JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR)."\n") === false) throw new RuntimeException('Manifest kon niet worden opgeslagen.');
echo 'WebP-varianten voor '.count($manifest)." bronfoto’s.\n";
