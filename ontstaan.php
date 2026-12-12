<?php require_once __DIR__ . '/seo-head.php'; require_once __DIR__ . '/site-css-version.php'; require_once __DIR__ . '/site-image.php'; ?><!DOCTYPE html>
<html lang="<?php echo rc045Taal(); ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php rc045SeoHead('ontstaan'); ?>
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
<link rel="preload" href="images/crawlergroen.jpg" as="image">
<link rel="preload" href="<?= rc045PublicFontPreload() ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=ontstaan&amp;v=<?= rc045CssVersion('page-styles/ontstaan.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'auto'})" aria-label="Terug naar boven">↑</button>
<dialog class="lightbox" id="lightbox" aria-label="Foto bekijken">
<button type="button" class="lightbox-close" id="lightbox-close" aria-label="Sluiten" autofocus>×</button>
<img alt="" id="lightbox-img">
</dialog>
<?php $rc045NavPage = 'ontstaan'; require __DIR__ . '/site-nav.php'; ?>
<div class="page-hero">
<div class="page-hero-bg" id="hero-bg"></div>
<div class="page-hero-gradient"></div>
<div class="page-hero-content">
<h1 data-i18n="hero.title"><?= rc045I18nText('hero.title', 'Het ontstaan van RC045', '') ?></h1>
<p id="ont-hero-sub" data-i18n="hero.sub"><?= rc045I18nText('hero.sub', 'Van een vakantie met vrienden tot een bloeiende vereniging, dit is ons verhaal.', 'ont-hero-sub') ?></p>
</div>
</div>
<main class="main" id="main-content">
<div class="story-card">
<p id="ont-story-p1" data-i18n="story.p1"><?= rc045I18nText('story.p1', 'In 2020 zijn wij met een groep vrienden op vakantie geweest waarbij ook enkele RC-auto\'s werden meegenomen. Het RC-virus werd hier al snel overgedragen en kort na deze vakantie had één ieder al snel één of meerdere RC-auto\'s aangeschaft.', 'ont-story-p1') ?></p>
<p id="ont-story-p2" data-i18n="story.p2"><?= rc045I18nText('story.p2', 'Tijdens de zoektocht naar een locatie om te kunnen rijden kwamen wij al snel uit op het grasveld bij sportpark Strijthagen (naast het MTB parcours). Al snel bleek dat hier meer hobbyisten met hun RC-auto hun rondje kwamen rijden.', 'ont-story-p2') ?></p>
<p id="ont-story-p3" data-i18n="story.p3"><?= rc045I18nText('story.p3', 'Dit groeide al snel uit tot een wekelijkse samenkomst op zondag, en de groep hobbyisten én toeschouwers werd steeds groter.', 'ont-story-p3') ?></p>
<p id="ont-story-p4" data-i18n="story.p4"><?= rc045I18nText('story.p4', 'We kregen ook steeds meer aandacht van de media, o.a. RTV Parkstad, Omroep Landgraaf en L1 hebben ons één of meerdere keren bezocht en hebben eraan meegeholpen dat onze activiteiten steeds meer bekendheid kregen.', 'ont-story-p4') ?></p>
<p id="ont-story-p5" data-i18n="story.p5"><?= rc045I18nText('story.p5', 'Door de steeds groter wordende belangstelling en omdat wij één en ander op een goede, gezellige en veilige manier wilden faciliteren hebben wij al snel onze vereniging RC045 opgericht.', 'ont-story-p5') ?></p>
<p id="ont-story-p6" data-i18n="story.p6"><?= rc045I18nText('story.p6', 'In 2022 kregen we de mogelijkheid om een mooi stukje terrein in Eygelshoven te huren. Na heel hard ploeteren konden we daar eindelijk onze RC-baan realiseren.', 'ont-story-p6') ?></p>
<p id="ont-story-p7" data-i18n="story.p7"><?= rc045I18nText('story.p7', 'Nog steeds voegen we optimalisaties en veranderingen door aan onze baan, het is nooit af.', 'ont-story-p7') ?></p>
</div>
<h2 class="photos-title" data-i18n="photos.title"><?= rc045I18nText('photos.title', 'Foto\'s door de jaren heen', '') ?></h2>
<div class="ontstaan-grid">
<button type="button" class="ontstaan-photo-wrap tall lightbox-trigger" aria-haspopup="dialog">
<img width="1024" height="768" src="images/basherbaaneersteaanleg.jpg"<?= rc045ResponsiveImageAttrs('images/basherbaaneersteaanleg.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="Eerste aanleg van de RC045 baan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="960" height="640" src="images/basherbaaneersteaanleghek.jpg"<?= rc045ResponsiveImageAttrs('images/basherbaaneersteaanleghek.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="Plaatsen van het hek tijdens de eerste aanleg" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="1024" height="768" src="images/basherbaaneersteaanleglucht.jpg"<?= rc045ResponsiveImageAttrs('images/basherbaaneersteaanleglucht.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="Luchtfoto van de eerste aanleg van de baan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
</div>
<div class="ontstaan-grid">
<button type="button" class="ontstaan-photo-wrap tall lightbox-trigger" aria-haspopup="dialog">
<img width="2000" height="934" src="images/basherbaaneersteaanlegmaaien.jpg"<?= rc045ResponsiveImageAttrs('images/basherbaaneersteaanlegmaaien.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="Maaien tijdens de eerste aanleg van de baan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="899" height="1599" src="images/basherbaaneersteaanlegtrack.jpg"<?= rc045ResponsiveImageAttrs('images/basherbaaneersteaanlegtrack.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="Aanleg van het parcours" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="1600" height="1066" src="images/crawlerbaaneersteaanleg.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerbaaneersteaanleg.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="Eerste aanleg van de crawlerbaan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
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
const photoLabels = {
  nl: ['Foto bekijken','Sluiten','Eerste aanleg van de RC045 baan','Plaatsen van het hek tijdens de eerste aanleg','Luchtfoto van de eerste aanleg van de baan','Maaien tijdens de eerste aanleg van de baan','Aanleg van het parcours','Eerste aanleg van de crawlerbaan'],
  en: ['View photo','Close','Initial construction of the RC045 track','Installing the fence during initial construction','Aerial photo of the initial track construction','Mowing during initial construction','Construction of the course','Initial construction of the crawler track'],
  de: ['Foto ansehen','Schließen','Erster Bau der RC045-Strecke','Zaunbau während der ersten Bauphase','Luftbild vom ersten Streckenbau','Mähen während der ersten Bauphase','Bau des Parcours','Erster Bau der Crawler-Strecke']
}[lang];
document.getElementById('lightbox').setAttribute('aria-label', photoLabels[0]);
document.getElementById('lightbox-close').setAttribute('aria-label', photoLabels[1]);
document.querySelectorAll('.lightbox-trigger img').forEach((img, i) => { img.alt = photoLabels[i + 2]; });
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
renderSponsorCta();
    renderNavFooterTeksten();
renderOntstaanTekst();
}
// ===== TEKST "HET ONTSTAAN" (data/ontstaan.json, bijwerken via beheer.php) =====
// De ondertitel en de zeven alinea's stonden hiervoor vast in dit bestand.
// De Nederlandse tekst blijft hier ook als vangnet staan (zichtbaar zolang
// het JSON-bestand leeg is of niet laadt), maar data/ontstaan.json overschrijft
// die zodra het bestaat. Leeg gelaten EN/DE valt terug op de Nederlandse tekst,
// zelfde patroon als bij de homepage.
var ontstaanData = null;
var ontstaanVelden = ['hero_sub', 'story_p1', 'story_p2', 'story_p3', 'story_p4', 'story_p5', 'story_p6', 'story_p7'];
function renderOntstaanTekst() {
if (!ontstaanData) return;
ontstaanVelden.forEach(function (veld) {
var bron = ontstaanData[veld];
if (!bron) return;
var tekst = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
if (!tekst) return;
var el = document.getElementById('ont-' + veld.replace(/_/g, '-'));
if (el) el.textContent = tekst;
});
}
fetch('data/ontstaan.json', { cache: 'no-store' })
.then(function (r) { return r.ok ? r.json() : null; })
.then(function (d) {
if (!d) return;
ontstaanData = d;
renderOntstaanTekst();
})
.catch(function () {});
document.getElementById('footer-year').textContent = new Date().getFullYear();
if (currentLang !== 'nl') setLang(currentLang);
else updateInternalLinks('nl');

const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', function() {
backToTop.classList.toggle('visible', window.scrollY > 400);
}, { passive: true });
initRc045PhotoDialog();
</script>
</body>
</html>
