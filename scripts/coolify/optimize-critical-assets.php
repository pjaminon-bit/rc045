<?php
// Build-only. No uploads, database, or runtime volume.
if (PHP_SAPI !== 'cli' || $argc !== 2) exit(1);
$root=rtrim($argv[1],'/');
$dest=$root.'/images/optimized';
if (!is_dir($dest)) throw new RuntimeException('Run optimize-images.php first.');
function criticalVariant($root,$src,$name,$maxWidth,$quality,$maxBytes,$alpha=false) {
    $source=$root.'/'.$src; $output=$root.'/images/optimized/'.$name.'.webp';
    $image=$alpha ? imagecreatefrompng($source) : imagecreatefromjpeg($source);
    if (!$image) throw new RuntimeException('Cannot decode '.$src);
    $w=min($maxWidth,imagesx($image)); $h=max(1,(int)round(imagesy($image)*$w/imagesx($image)));
    $scaled=imagecreatetruecolor($w,$h);
    if ($alpha) {
        imagealphablending($scaled,false);
        imagesavealpha($scaled,true);
        imagefill($scaled,0,0,imagecolorallocatealpha($scaled,0,0,0,127));
    }
    if (!imagecopyresampled($scaled,$image,0,0,0,0,$w,$h,imagesx($image),imagesy($image))) throw new RuntimeException('Resize failed');
    if (!imagewebp($scaled,$output,$quality)) throw new RuntimeException('WebP failed');
    imagedestroy($scaled); imagedestroy($image);
    clearstatcache(true,$output);
    $bytes=filesize($output);
    if (!$bytes || $bytes >= filesize($source) || $bytes > $maxBytes) throw new RuntimeException($name.' exceeds size budget: '.$bytes);
    echo "$name: $bytes bytes\n";
    return 'images/optimized/'.$name.'.webp?v='.substr(hash_file('sha256',$output),0,16);
}
criticalVariant($root,'rc045-logo.png','logo-144',144,90,60000,true);
criticalVariant($root,'rc045-logo.png','logo-320',320,90,100000,true);
// The existing low-opacity background uses cover: retain original framing.
$small=criticalVariant($root,'images/crawlercollage.jpg','fotoboek-hero-mobile',480,62,150000);
$large=criticalVariant($root,'images/crawlercollage.jpg','fotoboek-hero-desktop',1160,62,500000);
$css="\n/* Build-generated: same background, smaller files. */\n.page-hero-bg { background-image: url('$large'); }\n@media (max-width: 700px) { .page-hero-bg { background-image: url('$small'); } }\n";
if (file_put_contents($root.'/page-styles/fotoboek.css',$css,FILE_APPEND)===false) throw new RuntimeException('Cannot write generated CSS.');
