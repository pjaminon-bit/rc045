<?php
// De vier vaste publieke ingangen kiezen de pagina; nooit via queryparameters.
$landings = [
    'crawlerbaan' => ['image' => 'images/crawlergroen.jpg', 'width' => 1920, 'height' => 1080],
    'basherbaan' => ['image' => 'images/basherbocht2.jpg', 'width' => 2048, 'height' => 2048],
    'jump-track' => ['image' => 'images/basherjump.jpg', 'width' => 2048, 'height' => 2048],
    'gastrijden' => ['image' => 'images/crawlergroep.jpg', 'width' => 2048, 'height' => 1152],
];
if (!isset($rc045LandingPage) || !isset($landings[$rc045LandingPage])) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-css-version.php'; require_once __DIR__ . '/site-image.php';
$rc045NavPage = $rc045LandingPage;
$taal = rc045Taal();
$woorden = rc045I18nDictionaries()[$rc045LandingPage];
$landingsVelden = ['heading', 'body', 'prepare'];
$trackNummers = ['basherbaan' => 1, 'crawlerbaan' => 2, 'jump-track' => 3];
$isGast = $rc045LandingPage === 'gastrijden';
$gastNotities = [];
$shared = $isGast
    ? ['landing.title' => ['guest_title', 'guest.title'], 'landing.intro' => ['guest_text', 'guest.text']]
    : ['landing.title' => ['track_f' . $trackNummers[$rc045LandingPage], 'track.f' . $trackNummers[$rc045LandingPage]],
       'landing.intro' => ['track_detail_' . $trackNummers[$rc045LandingPage], 'track.detail.' . $trackNummers[$rc045LandingPage]]];
$shared += [
    'landing.location' => ['nav_location', 'nav.location'],
    'landing.region' => ['track_region', 'track.region'],
    'landing.route' => ['track_p2', 'track.p2'],
    'landing.trackinfo' => ['track_p1', 'track.p1'],
];
foreach ($woorden as $lang => &$vertaling) {
    foreach ($shared as $key => [$veld, $sleutel]) {
        $vertaling[$key] = rc045HomepageSharedText($veld, $sleutel, $lang);
    }
    foreach ($trackNummers as $slug => $n) {
        $vertaling['landing.link.' . $slug] = rc045HomepageSharedText('track_f' . $n, 'track.f' . $n, $lang);
    }
    $vertaling['landing.link.gastrijden'] = rc045HomepageSharedText('guest_title', 'guest.title', $lang);
    if ($isGast) $gastNotities[$lang] = rc045I18nNotes('guest_note', 'guest.notes', $lang, true);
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
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="preload" href="<?= rc045PublicFontPreload() ?>" as="font" type="font/woff2" crossorigin>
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
      <p id="landing-intro" data-i18n="landing.intro"><?= $tekst('landing.intro') ?></p>
    </div>
  </div>
  <div class="landing-main">
    <div class="landing-layout">
      <div class="landing-copy">
        <h2 data-i18n="landing.heading"><?= $tekst('landing.heading') ?></h2>
        <p id="landing-body" data-i18n="landing.body"><?= $tekst('landing.body') ?></p>
        <?php if ($isGast): ?>
        <ul class="landing-guest-notes" id="landing-guest-notes"><?= $gastNotities[$taal] ?></ul>
        <?php endif; ?>
        <h2 data-i18n="landing.prepare"><?= $tekst('landing.prepare') ?></h2>
        <p id="landing-preparation" data-i18n="landing.preparation"><?= $tekst('landing.preparation') ?></p>
      </div>
      <figure class="landing-photo">
        <img src="<?= rc045I18nEscape($beeld['image']) ?>"<?= rc045ResponsiveImageAttrs($beeld['image'], '(max-width: 760px) 100vw, 45vw') ?><?php if (isset($beeld['width'])): ?> width="<?= $beeld['width'] ?>" height="<?= $beeld['height'] ?>"<?php endif; ?> alt="<?= $tekst('landing.alt') ?>" id="landing-photo" decoding="async" fetchpriority="high">
      </figure>
    </div>
    <section class="landing-location" aria-labelledby="landing-location-title">
      <h2 id="landing-location-title" data-i18n="landing.location"><?= $tekst('landing.location') ?></h2>
      <?php if (!$isGast): ?>
      <p id="landing-trackinfo" data-i18n="landing.trackinfo"><?= $tekst('landing.trackinfo') ?></p>
      <?php endif; ?>
      <p id="landing-region" data-i18n="landing.region"><?= $tekst('landing.region') ?></p>
      <p id="landing-regional-search" data-i18n="landing.regional.search"><?= $tekst('landing.regional.search') ?></p>
      <p id="landing-route" data-i18n="landing.route"><?= $tekst('landing.route') ?></p>
    </section>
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
const landingGuestNotes = <?= json_encode($gastNotities, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>;
let currentLang = getInitialLang();
function setLang(lang) {
  if (!['nl','en','de'].includes(lang)) return;
  currentLang = lang;
  const t = i18n[lang];
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.dataset.i18n;
    if (t[key]) el.textContent = t[key];
  });
  const guestNotes = document.getElementById('landing-guest-notes');
  if (guestNotes) guestNotes.innerHTML = landingGuestNotes[lang];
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
