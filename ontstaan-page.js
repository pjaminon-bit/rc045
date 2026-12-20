const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);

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
