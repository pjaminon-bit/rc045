<?php
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-css-version.php';
require_once __DIR__ . '/site-content.php';
$mediaItems = rc045ContentRead('media');
$mediaViews = [];
foreach (['nl','en','de'] as $l) $mediaViews[$l] = rc045MediaCards($mediaItems,$l);
?><!DOCTYPE html>
<html lang="<?php echo rc045Taal(); ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php rc045SeoHead('media'); ?>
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
<link rel="preload" href="images/crawlergroep.jpg" as="image">
<link rel="preload" href="<?= rc045PublicFontPreload() ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=media&amp;v=<?= rc045CssVersion('page-styles/media.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'auto'})" aria-label="Terug naar boven">↑</button>
<?php $rc045NavPage = 'media'; require __DIR__ . '/site-nav.php'; ?>
<div class="page-hero">
  <div class="page-hero-bg" id="hero-bg"></div>
  <div class="page-hero-gradient"></div>
  <div class="page-hero-content">
    <h1 data-i18n="hero.title"><?= rc045I18nText('hero.title', 'Media', '') ?></h1>
    <p id="mt-hero-sub" data-i18n="hero.sub"><?= rc045I18nText('hero.sub', 'Voordat wij een eigen baan hadden, gaf de media ons veelvuldig aandacht. Hier vind je een overzicht van die berichtgevingen.', 'mt-hero-sub') ?></p>
  </div>
</div>
<main class="main" id="main-content">
  <div class="media-grid" id="media-grid">
    <?= $mediaViews[rc045Taal()] ?>
  </div>
</main>
<?php require __DIR__ . '/site-footer.php'; ?>
<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
  <script>
const i18n = <?= rc045I18nJson() ?>;
const mediaViews = <?= rc045ContentJson($mediaViews) ?>;

let currentLang = getInitialLang();
function setLang(lang) {
  currentLang = lang;
  const t = i18n[lang];
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (t[key]) el.textContent = t[key];
  });
  rc045UpdateLanguageMenu(lang);
  document.documentElement.lang = lang;
  try { localStorage.setItem('rc045_lang', lang); } catch (_) { /* opslag geblokkeerd */ }
  const currentUrl = new URL(window.location.href);
  if (lang === 'nl') currentUrl.searchParams.delete('lang');
  else currentUrl.searchParams.set('lang', lang);
  history.replaceState(null, '', currentUrl.pathname + currentUrl.search + currentUrl.hash);
  updateInternalLinks(lang);
  renderMedia();
  renderSponsorCta();
    renderNavFooterTeksten();
  renderMediaTekst();
}
// ===== ONDERTITEL (data/media-pagina.json, bewerkbaar via beheer.php) =====
var mediaTekstData = null;
function renderMediaTekst() {
  if (!mediaTekstData) return;
  var bron = mediaTekstData.hero_sub;
  if (!bron) return;
  var tekst = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
  if (!tekst) return;
  var el = document.getElementById('mt-hero-sub');
  if (el) el.textContent = tekst;
}
fetch('data/media-pagina.json', { cache: 'no-store' })
  .then(function (r) { return r.ok ? r.json() : null; })
  .then(function (d) {
    if (!d) return;
    mediaTekstData = d;
    renderMediaTekst();
  })
  .catch(function () {});
document.getElementById('footer-year').textContent = new Date().getFullYear();
if (currentLang !== 'nl') setLang(currentLang);
else updateInternalLinks('nl');

// Ook de bestaande externe persverwijzingen komen direct uit de CMS-bron.
function renderMedia() {
  const view = mediaViews[currentLang];
  if (typeof view === 'string') document.getElementById('media-grid').innerHTML = view;
}
</script>
</body>
</html>
