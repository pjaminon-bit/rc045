<?php require_once __DIR__ . '/seo-head.php'; require_once __DIR__ . '/site-css-version.php'; ?><!DOCTYPE html>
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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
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
    <!-- Kaarten worden hier ingevuld vanuit data/media.json, bij te werken via beheer.php -->
  </div>
</main>
<?php require __DIR__ . '/site-footer.php'; ?>
<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
  <script>
const i18n = <?= rc045I18nJson() ?>;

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

// ===== MEDIA / PERSBERICHTEN (data/media.json, bijwerken via beheer.php) =====
  // Nederlands is verplicht per kaart; Engels/Duits vallen terug op Nederlands
  // als het bestuur die niet heeft ingevuld. renderMedia() tekent opnieuw bij
  // elke taalwissel (aangeroepen vanuit setLang), zodat de datumnotatie klopt.
  var mediaMaanden = {
    nl: ['januari','februari','maart','april','mei','juni','juli','augustus','september','oktober','november','december'],
    en: ['January','February','March','April','May','June','July','August','September','October','November','December'],
    de: ['Januar','Februar','März','April','Mai','Juni','Juli','August','September','Oktober','November','Dezember']
  };
  function mediaFormatDatum(datumStr) {
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(datumStr || '');
    if (!m) return '';
    var maanden = mediaMaanden[currentLang] || mediaMaanden.nl;
    var dag = parseInt(m[3], 10);
    var maand = maanden[parseInt(m[2], 10) - 1];
    return currentLang === 'de' ? (dag + '. ' + maand + ' ' + m[1]) : (dag + ' ' + maand + ' ' + m[1]);
  }

  var mediaData = null;
  function renderMedia() {
    if (!mediaData) return;
    var grid = document.getElementById('media-grid');
    if (!grid) return;
    grid.innerHTML = '';

    mediaData.forEach(function(mi) {
      if (!mi) return;
      var titelNl = (mi.title && mi.title.nl) || '';
      if (!titelNl.trim()) return;

      var titelTekst = (mi.title[currentLang] && mi.title[currentLang].trim()) ? mi.title[currentLang] : titelNl;
      var descBron = mi.desc || { nl: '' };
      var descTekst = (descBron[currentLang] && descBron[currentLang].trim()) ? descBron[currentLang] : (descBron.nl || '');
      var linktekstBron = mi.linktekst || { nl: '' };
      var linktekstTekst = (linktekstBron[currentLang] && linktekstBron[currentLang].trim()) ? linktekstBron[currentLang] : (linktekstBron.nl || '');

      var kaart = document.createElement('div');
      kaart.className = 'media-card';

      var logo = document.createElement('div');
      logo.className = 'media-logo';
      logo.textContent = mi.icoon || '📺';

      var body = document.createElement('div');
      body.className = 'media-body';

      var datumEl = document.createElement('div');
      datumEl.className = 'media-date';
      datumEl.textContent = mediaFormatDatum(mi.date);

      var bronEl = document.createElement('div');
      bronEl.className = 'media-source';
      bronEl.textContent = mi.bron || '';

      var titelEl = document.createElement('h2');
      titelEl.className = 'media-title';
      titelEl.textContent = titelTekst;

      var descEl = document.createElement('div');
      descEl.className = 'media-desc';
      descEl.textContent = descTekst;

      body.appendChild(datumEl);
      body.appendChild(bronEl);
      body.appendChild(titelEl);
      body.appendChild(descEl);

      if (mi.link) {
        var linkEl = document.createElement('a');
        linkEl.href = mi.link;
        linkEl.target = '_blank';
        linkEl.rel = 'noopener noreferrer';
        linkEl.className = 'media-link';
        linkEl.textContent = linktekstTekst;
        body.appendChild(linkEl);
      }

      kaart.appendChild(logo);
      kaart.appendChild(body);
      grid.appendChild(kaart);
    });
  }

  fetch('data/media.json', { cache: 'no-store' })
    .then(function(r) { return r.ok ? r.json() : []; })
    .then(function(items) {
      mediaData = Array.isArray(items) ? items : [];
      renderMedia();
    })
    .catch(function() { mediaData = []; });
</script>
</body>
</html>
