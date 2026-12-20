const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);
const landingGuestNotes = JSON.parse(document.getElementById('rc045-guest-notes').textContent);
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
