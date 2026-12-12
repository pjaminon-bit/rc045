<?php
// De vier vaste publieke ingangen kiezen de pagina; nooit via queryparameters.
$landings = [
    'crawlerbaan' => ['image' => 'images/crawlergroen.jpg', 'width' => 1920, 'height' => 1080],
    'basherbaan' => ['image' => 'images/basherbocht2.jpg', 'width' => 2048, 'height' => 2048],
    'jump-track' => ['image' => 'images/basherjump.jpg', 'width' => 2048, 'height' => 2048],
    'gastrijden' => ['image' => 'images/crawlergroep.jpg'],
];
if (!isset($rc045LandingPage) || !isset($landings[$rc045LandingPage])) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-css-version.php';
$rc045NavPage = $rc045LandingPage;
$taal = rc045Taal();
$woorden = rc045I18nDictionaries()[$rc045LandingPage];
$landingsVelden = ['title', 'intro', 'heading', 'body', 'prepare'];
foreach ($woorden as $lang => &$vertaling) {
    foreach ($landingsVelden as $veld) {
        $cms = rc045I18nCms('homepage', 'landing_' . str_replace('-', '_', $rc045LandingPage) . '_' . $veld, $lang);
        if (trim($cms) !== '') $vertaling['landing.' . ($veld === 'prepare' ? 'preparation' : $veld)] = $cms;
    }
}
unset($vertaling);
$tekst = static fn($key) => rc045I18nEscape($woorden[$taal][$key]);
$beeld = $landings[$rc045LandingPage];
?><!DOCTYPE html>
<html lang="<?= $taal ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php rc045SeoHead($rc045LandingPage); ?>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">
  <link rel="manifest" href="site.webmanifest">
  <meta name="theme-color" content="#1E2C13">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=landing&amp;v=<?= rc045CssVersion('page-styles/landing.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count" async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= $tekst('skip.main') ?></a>
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'auto'})" aria-label="Terug naar boven">↑</button>
<?php require __DIR__ . '/site-nav.php'; ?>
<main id="main-content">
  <div class="page-hero landing-hero">
    <div class="page-hero-content">
      <h1 id="landing-title" data-i18n="landing.title"><?= $tekst('landing.title') ?></h1>
      <p data-i18n="landing.intro"><?= $tekst('landing.intro') ?></p>
    </div>
  </div>
  <div class="landing-main">
    <div class="landing-layout">
      <div class="landing-copy">
        <h2 data-i18n="landing.heading"><?= $tekst('landing.heading') ?></h2>
        <p data-i18n="landing.body"><?= $tekst('landing.body') ?></p>
        <h2 data-i18n="landing.prepare"><?= $tekst('landing.prepare') ?></h2>
        <p id="landing-preparation" data-i18n="landing.preparation"><?= $tekst('landing.preparation') ?></p>
      </div>
      <figure class="landing-photo">
        <img src="<?= rc045I18nEscape($beeld['image']) ?>"<?php if (isset($beeld['width'])): ?> width="<?= $beeld['width'] ?>" height="<?= $beeld['height'] ?>"<?php endif; ?> alt="<?= $tekst('landing.alt') ?>" id="landing-photo" decoding="async">
      </figure>
    </div>
    <div class="landing-actions">
      <a class="btn btn-primary" href="<?= rc045I18nHref('./#hp-hours-title') ?>" data-i18n="info.hours"><?= $tekst('info.hours') ?></a>
      <a class="landing-link" href="<?= rc045I18nHref('./#lidmaatschap') ?>" data-i18n="landing.rates"><?= $tekst('landing.rates') ?></a>
      <a class="landing-link" href="<?= rc045I18nHref('baanreglement.html') ?>" data-i18n="footer.rules"><?= $tekst('footer.rules') ?></a>
      <a class="landing-link" href="<?= rc045I18nHref('./#contact') ?>" data-i18n="landing.contact"><?= $tekst('landing.contact') ?></a>
      <a class="landing-link" href="<?= rc045I18nHref('aanmelden.html') ?>" data-i18n="nav.join"><?= $tekst('nav.join') ?></a>
    </div>
    <section class="landing-related" aria-labelledby="landing-related-title">
      <h2 id="landing-related-title" data-i18n="landing.related"><?= $tekst('landing.related') ?></h2>
      <div class="landing-related-links">
        <?php foreach (array_keys($landings) as $slug): if ($slug === $rc045LandingPage) continue; ?>
          <a href="<?= rc045I18nHref($slug . '.html') ?>" data-i18n="<?= 'landing.link.' . $slug ?>"><?= $tekst('landing.link.' . $slug) ?></a>
        <?php endforeach; ?>
        <a href="<?= rc045I18nHref('./#baan') ?>" data-i18n="landing.back"><?= $tekst('landing.back') ?></a>
      </div>
    </section>
  </div>
</main>
<?php require __DIR__ . '/site-footer.php'; ?>
<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
<script>
const i18n = <?= json_encode($woorden, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>;
let currentLang = getInitialLang();
function setLang(lang) {
  if (!['nl','en','de'].includes(lang)) return;
  currentLang = lang;
  const t = i18n[lang];
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.dataset.i18n;
    if (t[key]) el.textContent = t[key];
  });
  document.getElementById('landing-photo').alt = t['landing.alt'];
  document.documentElement.lang = lang;
  rc045UpdateLanguageMenu(lang);
  const url = new URL(window.location.href);
  if (lang === 'nl') url.searchParams.delete('lang');
  else url.searchParams.set('lang', lang);
  history.replaceState(null, '', url.pathname + url.search + url.hash);
  updateInternalLinks(lang);
  renderSponsorCta();
  renderNavFooterTeksten();
}
document.getElementById('footer-year').textContent = new Date().getFullYear();
</script>
</body>
</html>
