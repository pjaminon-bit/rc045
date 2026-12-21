<?php
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-css-version.php';
require_once __DIR__ . '/site-image.php';
require_once __DIR__ . '/site-content.php';
$albums = rc045ContentRead('fotoboek');
$albumRequested = array_key_exists('album', $_GET);
$album = $albumRequested ? rc045ContentFind('fotoboek', $_GET['album']) : null;
$albumMissing = $albumRequested && !$album;
if ($albumMissing) { http_response_code(404); header('X-Robots-Tag: noindex'); }
if ($album) $RC045_PAGINAS['fotoboek'] = rc045ContentMeta('fotoboek',$album);
$albumViews = [];
foreach (['nl','en','de'] as $l) {
    $albumViews[$l] = $album ? [
        'title'=>rc045AlbumTitle($album,$l),
        'desc'=>rc045ContentText($album['beschrijving'] ?? '',$l),
        'photos'=>rc045AlbumPhotos($album,$l),
    ] : ['grid'=>rc045AlbumGrid($albums,$l)];
}
$albumView = $albumViews[rc045Taal()];
?><!DOCTYPE html>
<html lang="<?php echo rc045Taal(); ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="fotoboek-legacy.js?v=<?= rc045CssVersion('fotoboek-legacy.js') ?>"></script>
<?php rc045SeoHead('fotoboek', !$albumMissing); ?>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
<link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
<link rel="icon" type="image/png" sizes="48x48" href="favicon-48x48.png">
<link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#1E2C13">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<?php if ($album): ?>
<link rel="stylesheet" href="vendor/photoswipe/photoswipe.css">
<?php endif; ?>
<?php if (rc045CriticalImage('fotoboek-mobile') !== 'images/crawlercollage.jpg'): ?>
<link rel="preload" href="<?= rc045CriticalImage('fotoboek-mobile') ?>" as="image" media="(max-width: 700px)" fetchpriority="high">
<link rel="preload" href="<?= rc045CriticalImage('fotoboek-desktop') ?>" as="image" media="(min-width: 701px)" fetchpriority="high">
<?php else: ?>
<link rel="preload" href="images/crawlercollage.jpg" as="image" fetchpriority="high">
<?php endif; ?>
<link rel="preload" href="<?= rc045PublicFontPreload() ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=fotoboek&amp;v=<?= rc045CssVersion('page-styles/fotoboek.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="https://gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>
<button class="back-to-top" id="backToTop" aria-label="Terug naar boven">↑</button>
<?php $rc045NavPage = 'fotoboek'; require __DIR__ . '/site-nav.php'; ?>
<div class="page-hero">
  <div class="page-hero-bg" id="hero-bg"></div>
  <div class="page-hero-gradient"></div>
  <div class="page-hero-content">
    <?php if ($album): ?><h1 id="album-hero-title"><?= rc045I18nEscape($albumView['title']) ?></h1>
    <?php else: ?><h1 data-i18n="hero.title"><?= rc045I18nText('hero.title','Fotoboek','') ?></h1><?php endif; ?>
    <?php if ($album): ?><p data-i18n="hero.title"><?= rc045I18nText('hero.title','Fotoboek') ?></p>
    <?php else: ?>    <p id="ft-hero-sub" data-i18n="hero.sub"><?= rc045I18nText('hero.sub', 'Foto\'s van onze evenementen en banen, gerangschikt per album. Klik op een album om de foto\'s te bekijken.', 'ft-hero-sub') ?></p><?php endif; ?>
  </div>
</div>
<main class="main" id="main-content">
  <div id="album-grid" class="album-grid"<?= $album ? ' hidden' : '' ?>>
    <?php if ($albumMissing): ?><p class="album-empty" data-i18n="content.missing"><?= rc045I18nText('content.missing','Dit album is niet (meer) beschikbaar.') ?></p><?php endif; ?>
    <?= $album ? '' : $albumView['grid'] ?>
  </div>
  <div id="album-detail" class="album-detail"<?= $album ? '' : ' hidden' ?>>
    <a href="<?= rc045I18nHref('fotoboek.html') ?>" id="back-to-albums" class="back-link" data-i18n="fotoboek.back"><?= rc045I18nText('fotoboek.back', '← Terug naar albums', 'back-to-albums') ?></a>
    <h2 id="album-detail-title" class="album-detail-title" data-i18n="content.photos"><?= rc045I18nText('content.photos','Foto’s en video’s') ?></h2>
    <p id="album-detail-beschrijving" class="album-detail-beschrijving"<?= empty($albumView['desc']) ? ' hidden' : '' ?>><?= rc045I18nEscape($albumView['desc'] ?? '') ?></p>
    <div id="photo-grid" class="photo-grid"><?= $albumView['photos'] ?? '' ?></div>
  </div>
</main>
<?php require __DIR__ . '/site-footer.php'; ?>
<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
  <script type="application/json" id="rc045-i18n-data"><?= rc045I18nJson() ?></script>
<script type="application/json" id="rc045-album-views"><?= rc045ContentJson($albumViews) ?></script>
<script type="application/json" id="rc045-album-missing"><?= $albumMissing ? 'true' : 'false' ?></script>
<script src="fotoboek-page.js?v=<?= rc045CssVersion('fotoboek-page.js') ?>"></script>
<?php if ($album): ?>
<script type="module" src="fotoboek-lightbox.js?v=<?= rc045CssVersion('fotoboek-lightbox.js') ?>"></script>
<?php endif; ?>
</body>
</html>
