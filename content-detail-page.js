const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);
const contentViews = JSON.parse(document.getElementById('rc045-content-views').textContent);
let currentLang = getInitialLang();
function setLang(lang) {
  if (!contentViews[lang]) return;
  currentLang = lang;
  const t = i18n[lang], view = contentViews[lang];
  document.querySelectorAll('[data-i18n]').forEach(el => { if (t[el.dataset.i18n]) el.textContent = t[el.dataset.i18n]; });
  for (const [id,key] of Object.entries({'content-title':'title','content-description':'desc','content-date':'date','content-tag':'tag','content-past':'past','content-external':'external'})) {
    const el = document.getElementById(id); if (el) el.textContent = view[key];
  }
  document.documentElement.lang = lang;
  rc045UpdateLanguageMenu(lang);
  const schema = document.getElementById('content-structured');
  if (schema) {
    const data = JSON.parse(schema.textContent);
    if (data['@type'] === 'Article') { data.headline = view.title; data.mainEntityOfPage = document.getElementById('canonical-link').href; }
    else { data.name = view.title; data.url = document.getElementById('canonical-link').href; }
    data.description = view.desc;
    schema.textContent = JSON.stringify(data);
  }
  const url = new URL(window.location.href);
  if (lang === 'nl') url.searchParams.delete('lang'); else url.searchParams.set('lang',lang);
  history.replaceState(null,'',url.pathname+url.search+url.hash);
  updateInternalLinks(lang);
  renderSponsorCta(); renderNavFooterTeksten();
}
document.getElementById('footer-year').textContent = new Date().getFullYear();
