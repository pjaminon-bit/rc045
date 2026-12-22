<?php
// De statische basis blijft in Git; alleen bestaande publieke CMS-items
// worden op het moment van opvragen toegevoegd. Geen schrijfoperaties.
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-content.php';
header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: no-cache');
header('X-Robots-Tag: noindex');
$base = file_get_contents(__DIR__ . '/sitemap.xml');
if ($base === false || !str_contains($base,'</urlset>')) { http_response_code(500); exit; }
$xml = static fn($s) => htmlspecialchars($s,ENT_XML1 | ENT_QUOTES,'UTF-8');
echo str_replace('</urlset>','',$base);
foreach (['nieuws','agenda','fotoboek'] as $type) {
    foreach (rc045ContentRead($type) as $item) {
        $path = '/'.rc045ContentPath($type,$item);
        $urls = [];
        foreach (array_keys($RC045_TALEN) as $lang) $urls[$lang] = rc045CanonicalUrl($path,$lang);
        foreach ($urls as $url) {
            echo "  <url>\n    <loc>".$xml($url)."</loc>\n";
            foreach ($urls + ['x-default'=>$urls['nl']] as $lang=>$href) echo '    <xhtml:link rel="alternate" hreflang="'.$lang.'" href="'.$xml($href).'" />'."\n";
            echo "  </url>\n";
        }
    }
}
echo "</urlset>\n";
