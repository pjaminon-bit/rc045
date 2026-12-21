const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);
const albumViews = JSON.parse(document.getElementById('rc045-album-views').textContent);
const albumMissing = JSON.parse(document.getElementById('rc045-album-missing').textContent);

let currentLang = getInitialLang();
// PHP levert de albuminhoud al in de taal van de URL. Vervang media alleen
// bij een echte taalwisseling, niet bij initialisatie of dezelfde taal.
let renderedAlbumLang = document.documentElement.lang;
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
  renderFotoboekView();
  renderSponsorCta();
    renderNavFooterTeksten();
  renderFotoboekTekst();
}
// ===== ONDERTITEL (data/fotoboek-pagina.json, bewerkbaar via beheer.php) =====
var fotoboekTekstData = null;
function renderFotoboekTekst() {
  if (!fotoboekTekstData) return;
  var bron = fotoboekTekstData.hero_sub;
  if (!bron) return;
  var tekst = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
  if (!tekst) return;
  var el = document.getElementById('ft-hero-sub');
  if (el) el.textContent = tekst;
}
// Alleen het albumoverzicht toont deze bewerkbare ondertitel.
if (document.getElementById('ft-hero-sub')) {
  fetch('data/fotoboek-pagina.json', { cache: 'no-store' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (d) {
      if (!d) return;
      fotoboekTekstData = d;
      renderFotoboekTekst();
    })
    .catch(function () {});
}
document.getElementById('footer-year').textContent = new Date().getFullYear();
if (currentLang !== 'nl') setLang(currentLang);
else updateInternalLinks('nl');

function renderFotoboekView() {
  const view = albumViews[currentLang];
  if (!view || renderedAlbumLang === currentLang) return;
  if (Object.hasOwn(view, 'photos')) {
    document.getElementById('album-hero-title').textContent = view.title;
    const desc = document.getElementById('album-detail-beschrijving');
    desc.textContent = view.desc;
    desc.hidden = !view.desc;
    document.getElementById('photo-grid').innerHTML = view.photos;
  } else {
    const grid = document.getElementById('album-grid');
    grid.innerHTML = view.grid;
    if (albumMissing) {
      const message = document.createElement('p');
      message.className = 'album-empty';
      message.textContent = i18n[currentLang]['content.missing'];
      grid.prepend(message);
    }
  }
  renderedAlbumLang = currentLang;
}
