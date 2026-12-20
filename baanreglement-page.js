const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);
  let currentLang = getInitialLang();

  const artikelen = [...document.querySelectorAll('details.artikel')];
  document.querySelector('.artikel-actions').hidden = false;
  document.getElementById('br-open-all').addEventListener('click',()=>artikelen.forEach(el=>el.open=true));
  document.getElementById('br-close-all').addEventListener('click',()=>artikelen.forEach(el=>el.open=false));
  function openArtikelHash() {
    const id = location.hash.slice(1);
    const doel = id && document.getElementById(id);
    const artikel = doel && doel.closest('details.artikel');
    if (artikel) { artikel.open=true; requestAnimationFrame(()=>doel.scrollIntoView({block:'start'})); }
  }
  openArtikelHash();
  window.addEventListener('hashchange',openArtikelHash);
  let printStand;
  window.addEventListener('beforeprint',()=>{printStand=artikelen.map(el=>el.open);artikelen.forEach(el=>el.open=true);});
  window.addEventListener('afterprint',()=>{if(printStand)artikelen.forEach((el,i)=>el.open=printStand[i]);printStand=null;});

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
  renderSponsorCta();
    renderNavFooterTeksten();
  renderBaanreglementTekst();
}

// ===== TEKST BAANREGLEMENT (data/baanreglement.json, bijwerken via beheer.php) =====
// De ondertitel, introtekst en de tien artikelen stonden hiervoor vast in dit
// bestand. Die Nederlandse tekst blijft hier ook als vangnet staan (zichtbaar
// zolang het JSON-bestand leeg is of niet laadt), maar data/baanreglement.json
// overschrijft die zodra het bestaat. Leeg gelaten EN/DE valt terug op de
// Nederlandse tekst. Elk artikel is in beheer één tekstvak: een lege regel
// erin wordt hier weer als aparte alinea getoond (de losse bullets/
// subartikelen van hiervoor zijn dus samengevoegd tot gewone alinea's).
var baanreglementData = null;
var baanreglementArtikelen = [2, 3, 4, 5, 6, 7, 8, 9, 10];
function renderBaanreglementTekst() {
  if (!baanreglementData) return;
  function tekstVoor(veld) {
    var bron = baanreglementData[veld];
    if (!bron) return '';
    var t = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
    return t;
  }
  function zetTekst(id, veld) {
    var tekst = tekstVoor(veld);
    if (!tekst) return;
    var el = document.getElementById(id);
    if (el) el.textContent = tekst;
  }
  zetTekst('br-hero-sub', 'hero_sub');
  zetTekst('br-intro-bold', 'intro_bold');
  zetTekst('br-intro-text', 'intro_text');
  zetTekst('br-a1-title', 'a1_title');

  // Artikel 1 wordt net als de overige artikelen volledig vanuit Beheer geladen.
  var artikel1Body = document.getElementById('br-a1-text');
  var artikel1Tekst = tekstVoor('a1_body');
  if (artikel1Body && artikel1Tekst) {
    artikel1Body.innerHTML = '';
    artikel1Tekst.split(/\n\s*\n/).map(function (a) { return a.trim(); }).filter(Boolean).forEach(function (alinea) {
      var paragraaf = document.createElement('p');
      paragraaf.textContent = alinea;
      artikel1Body.appendChild(paragraaf);
    });
  }

  baanreglementArtikelen.forEach(function (n) {
    zetTekst('br-a' + n + '-title', 'a' + n + '_title');
    var tekst = tekstVoor('a' + n + '_body');
    if (!tekst) return;
    var body = document.getElementById('br-a' + n + '-body');
    if (!body) return;
    var alineas = tekst.split(/\n\s*\n/).map(function (a) { return a.trim(); }).filter(Boolean);
    if (!alineas.length) return;
    body.innerHTML = '';
    alineas.forEach(function (alinea) {
      var p = document.createElement('p');
      p.textContent = alinea;
      body.appendChild(p);
    });
  });
}
fetch('data/baanreglement.json', { cache: 'no-store' })
  .then(function (r) { return r.ok ? r.json() : null; })
  .then(function (d) {
    if (!d) return;
    baanreglementData = d;
    renderBaanreglementTekst();
  })
  .catch(function () {});

document.getElementById('footer-year').textContent = new Date().getFullYear();

// Pas opgeslagen/URL-taal direct toe en update links bij eerste load
if (currentLang !== 'nl') setLang(currentLang);
else updateInternalLinks('nl');

