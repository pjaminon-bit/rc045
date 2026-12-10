<?php require_once __DIR__ . '/seo-head.php'; require_once __DIR__ . '/site-css-version.php'; ?><!DOCTYPE html>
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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=ontstaan&amp;v=<?= rc045CssVersion('page-styles/ontstaan.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link">Naar hoofdinhoud</a>
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Terug naar boven">↑</button>
<dialog class="lightbox" id="lightbox" aria-label="Foto bekijken">
<button type="button" class="lightbox-close" id="lightbox-close" aria-label="Sluiten" autofocus>×</button>
<img alt="" id="lightbox-img">
</dialog>
<?php $rc045NavPage = 'ontstaan'; require __DIR__ . '/site-nav.php'; ?>
<div class="page-hero">
<div class="page-hero-bg" id="hero-bg"></div>
<div class="page-hero-gradient"></div>
<div class="page-hero-content">
<h1 data-i18n="hero.title">Het ontstaan van RC045</h1>
<p id="ont-hero-sub" data-i18n="hero.sub">Van een vakantie met vrienden tot een bloeiende vereniging, dit is ons verhaal.</p>
</div>
</div>
<main class="main" id="main-content">
<div class="story-card">
<p id="ont-story-p1" data-i18n="story.p1">In 2020 zijn wij met een groep vrienden op vakantie geweest waarbij ook enkele RC-auto's werden meegenomen. Het RC-virus werd hier al snel overgedragen en kort na deze vakantie had één ieder al snel één of meerdere RC-auto's aangeschaft.</p>
<p id="ont-story-p2" data-i18n="story.p2">Tijdens de zoektocht naar een locatie om te kunnen rijden kwamen wij al snel uit op het grasveld bij sportpark Strijthagen (naast het MTB parcours). Al snel bleek dat hier meer hobbyisten met hun RC-auto hun rondje kwamen rijden.</p>
<p id="ont-story-p3" data-i18n="story.p3">Dit groeide al snel uit tot een wekelijkse samenkomst op zondag, en de groep hobbyisten én toeschouwers werd steeds groter.</p>
<p id="ont-story-p4" data-i18n="story.p4">We kregen ook steeds meer aandacht van de media, o.a. RTV Parkstad, Omroep Landgraaf en L1 hebben ons één of meerdere keren bezocht en hebben eraan meegeholpen dat onze activiteiten steeds meer bekendheid kregen.</p>
<p id="ont-story-p5" data-i18n="story.p5">Door de steeds groter wordende belangstelling en omdat wij één en ander op een goede, gezellige en veilige manier wilden faciliteren hebben wij al snel onze vereniging RC045 opgericht.</p>
<p id="ont-story-p6" data-i18n="story.p6">In 2022 kregen we de mogelijkheid om een mooi stukje terrein in Eygelshoven te huren. Na heel hard ploeteren konden we daar eindelijk onze RC-baan realiseren.</p>
<p id="ont-story-p7" data-i18n="story.p7">Nog steeds voegen we optimalisaties en veranderingen door aan onze baan, het is nooit af.</p>
</div>
<h2 class="photos-title" data-i18n="photos.title">Foto's door de jaren heen</h2>
<div class="ontstaan-grid">
<button type="button" class="ontstaan-photo-wrap tall lightbox-trigger" aria-haspopup="dialog">
<img width="1024" height="768" src="images/basherbaaneersteaanleg.jpg" alt="Eerste aanleg van de RC045 baan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="960" height="640" src="images/basherbaaneersteaanleghek.jpg" alt="Plaatsen van het hek tijdens de eerste aanleg" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="1024" height="768" src="images/basherbaaneersteaanleglucht.jpg" alt="Luchtfoto van de eerste aanleg van de baan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
</div>
<div class="ontstaan-grid">
<button type="button" class="ontstaan-photo-wrap tall lightbox-trigger" aria-haspopup="dialog">
<img width="2000" height="934" src="images/basherbaaneersteaanlegmaaien.jpg" alt="Maaien tijdens de eerste aanleg van de baan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="899" height="1599" src="images/basherbaaneersteaanlegtrack.jpg" alt="Aanleg van het parcours" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
<button type="button" class="ontstaan-photo-wrap lightbox-trigger" aria-haspopup="dialog">
<img width="1600" height="1066" src="images/crawlerbaaneersteaanleg.jpg" alt="Eerste aanleg van de crawlerbaan" class="ontstaan-photo" loading="lazy" decoding="async">
</button>
</div>
</main>
<footer class="footer">
<div class="footer-inner">
<div class="footer-top">
<div class="footer-brand">
<img width="400" height="423" src="rc045-logo.png" alt="RC045" loading="lazy" decoding="async">
<p id="footer-brand-text" data-i18n="footer.brand">Een gezellige vereniging voor liefhebbers van elektrisch aangedreven RC-auto's in de regio Zuid-Limburg. Voor beginners én ervaren rijders.</p>
<div class="footer-social">
<a href="https://www.facebook.com/rc045/" target="_blank" title="Facebook" aria-label="RC045 op Facebook" id="footer-facebook-link">
<img src="https://upload.wikimedia.org/wikipedia/commons/b/b9/2023_Facebook_icon.svg" alt="" width="28" height="28" aria-hidden="true" loading="lazy" decoding="async">
</a>
<span title="Instagram (binnenkort)" class="footer-social-soon" aria-label="Instagram binnenkort beschikbaar">
<img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="" width="28" height="28" aria-hidden="true" loading="lazy" decoding="async">
</span>
</div>
</div>
<div class="footer-col">
<h4 id="footer-nav-title" data-i18n="footer.nav">Navigatie</h4>
<ul>
<li><a href="index.html#over-ons" id="footer-link-about" data-i18n="nav.about">Over ons</a></li>
<li><a href="ontstaan.html" id="footer-link-origin" data-i18n="footer.origin">Het ontstaan</a></li>
<li><a href="media.html" id="footer-link-media" data-i18n="footer.media">Media</a></li>
<li><a href="fotoboek.html" id="footer-link-photobook" data-i18n="footer.photobook">Fotoboek</a></li>
<li><a href="index.html#activiteiten" id="footer-link-calendar" data-i18n="footer.calendar">Activiteitenkalender</a></li>
</ul>
</div>
<div class="footer-col">
<h4 id="footer-join-title" data-i18n="footer.join">Meedoen</h4>
<ul>
<li><a href="aanmelden.html" id="footer-link-become" data-i18n="footer.become">Lid worden</a></li>
<li><a href="index.html#lidmaatschap" id="footer-link-guesttag" data-i18n="guest.tag">Gastrijden</a></li>
<li><a href="baanreglement.html" id="footer-link-rules" data-i18n="footer.rules">Baanreglement</a></li>
<li><a href="index.html#contact" id="footer-link-sponsor" data-i18n="footer.sponsor">Sponsoring</a></li>
<li><a href="index.html#contact" id="footer-link-contact" data-i18n="nav.contact">Contact</a></li>
</ul>
</div>
</div>
<div class="footer-sponsors">
<div class="footer-sponsors-title" id="footer-sponsors-title" data-i18n="footer.sponsors.title">Met dank aan onze sponsoren</div>
<div class="footer-sponsors-grid" id="sponsors-grid">
<!-- Sponsors worden hier ingevuld vanuit data/sponsors.json, bij te werken via beheer.php -->
</div>
<p class="footer-sponsors-cta" id="footer-sponsors-cta"></p>
</div>
<div class="footer-bottom">
<span>© 2021 – <span id="footer-year"></span> RC045 · Bashers of the South</span>
<span><span id="footer-credit-text" data-i18n="footer.credit">Website door</span> <a class="footer-credit-link" href="mailto:pjaminon@me.com?subject=Website%20RC045">Pascal Jaminon</a></span>
</div>
</div>
</footer>
<script src="site-i18n.js"></script>
  <script>
const i18n = {
nl: {
'nav.about': 'Over ons', 'nav.membership': 'Lidmaatschap', 'nav.track': 'De baan',
'nav.location': 'Locatie', 'nav.photobook': 'Fotoboek', 'nav.contact': 'Contact', 'nav.join': 'Lid worden',
'footer.brand': 'Een gezellige vereniging voor liefhebbers van elektrisch aangedreven RC-auto\'s in de regio Zuid-Limburg. Voor beginners én ervaren rijders.',
'footer.nav': 'Navigatie', 'footer.origin': 'Het ontstaan', 'footer.media': 'Media', 'footer.photobook': 'Fotoboek', 'footer.calendar': 'Activiteitenkalender', 'footer.join': 'Meedoen',
'footer.become': 'Lid worden', 'footer.rules': 'Baanreglement', 'footer.sponsor': 'Sponsoring',
'footer.sponsors.title': 'Met dank aan onze sponsoren',
'footer.credit': 'Website door',
'guest.tag': 'Gastrijden',
'hero.title': 'Het ontstaan van RC045',
'hero.sub': 'Van een vakantie met vrienden tot een bloeiende vereniging, dit is ons verhaal.',
'story.p1': 'In 2020 zijn wij met een groep vrienden op vakantie geweest waarbij ook enkele RC-auto\'s werden meegenomen. Het RC-virus werd hier al snel overgedragen en kort na deze vakantie had één ieder al snel één of meerdere RC-auto\'s aangeschaft.',
'story.p2': 'Tijdens de zoektocht naar een locatie om te kunnen rijden kwamen wij al snel uit op het grasveld bij sportpark Strijthagen (naast het MTB parcours). Al snel bleek dat hier meer hobbyisten met hun RC-auto hun rondje kwamen rijden.',
'story.p3': 'Dit groeide al snel uit tot een wekelijkse samenkomst op zondag, en de groep hobbyisten én toeschouwers werd steeds groter.',
'story.p4': 'We kregen ook steeds meer aandacht van de media, o.a. RTV Parkstad, Omroep Landgraaf en L1 hebben ons één of meerdere keren bezocht en hebben eraan meegeholpen dat onze activiteiten steeds meer bekendheid kregen.',
'story.p5': 'Door de steeds groter wordende belangstelling en omdat wij één en ander op een goede, gezellige en veilige manier wilden faciliteren hebben wij al snel onze vereniging RC045 opgericht.',
'story.p6': 'In 2022 kregen we de mogelijkheid om een mooi stukje terrein in Eygelshoven te huren. Na heel hard ploeteren konden we daar eindelijk onze RC-baan realiseren.',
'story.p7': 'Nog steeds voegen we optimalisaties en veranderingen door aan onze baan, het is nooit af.',
'photos.title': 'Foto\'s door de jaren heen', 'photo.placeholder': 'Foto volgt'
},
en: {
'nav.about': 'About us', 'nav.membership': 'Membership', 'nav.track': 'The track',
'nav.location': 'Location', 'nav.photobook': 'Photo book', 'nav.contact': 'Contact', 'nav.join': 'Become a member',
'footer.brand': 'A friendly club for enthusiasts of electrically powered RC cars in the South Limburg region. For beginners and experienced riders alike.',
'footer.nav': 'Navigation', 'footer.origin': 'Our history', 'footer.media': 'Media', 'footer.photobook': 'Photo book', 'footer.calendar': 'Events calendar', 'footer.join': 'Get involved',
'footer.become': 'Become a member', 'footer.rules': 'Track regulations', 'footer.sponsor': 'Sponsorship',
'footer.sponsors.title': 'With thanks to our sponsors',
'footer.credit': 'Website by',
'guest.tag': 'Guest riding',
'hero.title': 'The origin of RC045',
'hero.sub': 'From a holiday with friends to a thriving club, this is our story.',
'story.p1': 'In 2020 we went on holiday together with a group of friends, bringing along a few RC cars. The RC virus spread quickly here, and shortly after this holiday everyone soon had one or more RC cars of their own.',
'story.p2': 'While searching for a location to drive, we soon found the grass field at Sportpark Strijthagen (next to the MTB course). It quickly became clear that other hobbyists were already coming there with their RC cars too.',
'story.p3': 'This soon grew into a weekly gathering on Sundays, and the group of hobbyists and spectators kept getting bigger.',
'story.p4': 'We also received more and more media attention. RTV Parkstad, Omroep Landgraaf, and L1 visited us on several occasions and helped our activities become increasingly well known.',
'story.p5': 'Because of the growing interest, and because we wanted to facilitate everything in a proper, friendly, and safe way, we soon founded our club RC045.',
'story.p6': 'In 2022 we got the opportunity to rent a beautiful piece of land in Eygelshoven. After a lot of hard work, we were finally able to build our RC track there.',
'story.p7': 'We are still adding improvements and changes to our track, it is never truly finished.',
'photos.title': 'Photos through the years', 'photo.placeholder': 'Photo coming soon'
},
de: {
'nav.about': 'Über uns', 'nav.membership': 'Mitgliedschaft', 'nav.track': 'Die Strecke',
'nav.location': 'Standort', 'nav.photobook': 'Fotobuch', 'nav.contact': 'Kontakt', 'nav.join': 'Mitglied werden',
'footer.brand': 'Ein freundlicher Verein für Liebhaber von elektrisch angetriebenen RC-Autos in der Region Südlimburg. Für Anfänger und erfahrene Fahrer.',
'footer.nav': 'Navigation', 'footer.origin': 'Unsere Geschichte', 'footer.media': 'Medien', 'footer.photobook': 'Fotobuch', 'footer.calendar': 'Veranstaltungskalender', 'footer.join': 'Mitmachen',
'footer.become': 'Mitglied werden', 'footer.rules': 'Streckenreglement', 'footer.sponsor': 'Sponsoring',
'footer.sponsors.title': 'Mit Dank an unsere Sponsoren',
'footer.credit': 'Website von',
'guest.tag': 'Gastfahren',
'hero.title': 'Die Entstehung von RC045',
'hero.sub': 'Von einem Urlaub mit Freunden zu einem blühenden Verein, das ist unsere Geschichte.',
'story.p1': 'Im Jahr 2020 waren wir mit einer Gruppe von Freunden gemeinsam im Urlaub und hatten dabei auch einige RC-Autos mitgenommen. Das RC-Virus wurde hier schnell übertragen, und kurz nach diesem Urlaub hatte bald jeder eines oder mehrere RC-Autos gekauft.',
'story.p2': 'Bei der Suche nach einem Ort zum Fahren landeten wir schnell auf der Wiese beim Sportpark Strijthagen (neben der MTB-Strecke). Schnell stellte sich heraus, dass auch andere Hobbyisten hier mit ihren RC-Autos ihre Runden drehten.',
'story.p3': 'Daraus wuchs schnell ein wöchentliches Treffen sonntags, und die Gruppe von Hobbyisten und Zuschauern wurde immer größer.',
'story.p4': 'Wir bekamen auch immer mehr Aufmerksamkeit von den Medien, u.a. haben uns RTV Parkstad, Omroep Landgraaf und L1 mehrmals besucht und dazu beigetragen, dass unsere Aktivitäten immer bekannter wurden.',
'story.p5': 'Wegen des wachsenden Interesses und weil wir alles auf eine gute, gesellige und sichere Weise gestalten wollten, gründeten wir bald unseren Verein RC045.',
'story.p6': 'Im Jahr 2022 bekamen wir die Möglichkeit, ein schönes Stück Gelände in Eygelshoven zu mieten. Nach harter Arbeit konnten wir dort endlich unsere RC-Strecke verwirklichen.',
'story.p7': 'Wir fügen unserer Strecke noch immer Verbesserungen und Änderungen hinzu, sie ist nie wirklich fertig.',
'photos.title': 'Fotos im Laufe der Jahre', 'photo.placeholder': 'Foto folgt'
}
};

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
document.querySelectorAll('.lang-flag').forEach(btn => { btn.classList.remove('active'); btn.setAttribute('aria-pressed', 'false'); });
const activeBtn = document.querySelector(`.lang-flag[onclick="setLang('${lang}')"]`);
activeBtn.classList.add('active');
activeBtn.setAttribute('aria-pressed', 'true');
document.documentElement.lang = lang;
localStorage.setItem('rc045_lang', lang);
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
const heroBg = document.getElementById('hero-bg');
window.addEventListener('scroll', function() {
const scrollY = window.scrollY;
if (scrollY < window.innerHeight * 1.2) heroBg.style.transform = `translateY(${scrollY * 0.5}px)`;
}, { passive: true });
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', function() {
backToTop.classList.toggle('visible', window.scrollY > 400);
}, { passive: true });
const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');
const lightboxClose = document.getElementById('lightbox-close');
let photoOpener = null;
let previousOverflow = '';
document.querySelectorAll('.lightbox-trigger').forEach(button => {
  button.addEventListener('click', function() {
    if (lightbox.open) return;
    const img = this.querySelector('img');
    photoOpener = this;
    previousOverflow = document.body.style.overflow;
    lightboxImg.src = img.src; lightboxImg.alt = img.alt;
    lightbox.classList.add('open');
    lightbox.showModal();
    document.body.style.overflow = 'hidden';
    lightboxClose.focus();
  });
});
function finishLightboxClose() {
  const opener = photoOpener;
  photoOpener = null;
  lightbox.classList.remove('open');
  document.body.style.overflow = previousOverflow;
  if (opener) opener.focus();
}
function closeLightbox() {
  if (!lightbox.open) return;
  lightbox.close();
  finishLightboxClose();
}
lightboxClose.addEventListener('click', closeLightbox);
lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
lightbox.addEventListener('cancel', e => {
  e.preventDefault();
  closeLightbox();
});
lightbox.addEventListener('keydown', e => {
  if (e.key === 'Tab') { e.preventDefault(); lightboxClose.focus(); }
});
// Native close events are asynchronous; ignore a stale event after reopening.
lightbox.addEventListener('close', () => {
  if (!lightbox.open && photoOpener) finishLightboxClose();
});
</script>
</body>
</html>
