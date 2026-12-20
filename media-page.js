const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);
const mediaViews = JSON.parse(document.getElementById('rc045-media-views').textContent);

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
