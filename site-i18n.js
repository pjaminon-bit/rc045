// RC045 gedeelde taal helpers (gebruikt door elke pagina)

// Deel lopende/afgeronde publieke CMS-verzoeken binnen één document.
// Geen browser- of servercache voor actuele CMS-gegevens; elke paginalaad leest opnieuw.
const rc045PublicJsonRequests = new Map();
function rc045PublicJson(path) {
  if (!rc045PublicJsonRequests.has(path)) {
    const request = fetch(path, { cache: 'no-store' }).then(r => r.ok ? r.json() : null);
    rc045PublicJsonRequests.set(path, request);
    request.catch(() => rc045PublicJsonRequests.delete(path));
  }
  return rc045PublicJsonRequests.get(path);
}


function getInitialLang(translations) {
    // De server bepaalt de initiële taal uit de URL (geen browseropslag).
    var bron = translations || (typeof i18n !== 'undefined' ? i18n : null) || {};
    const lang = document.documentElement.lang;
    return ['nl', 'en', 'de'].includes(lang) && bron[lang] ? lang : 'nl';
  }

function updateLiveDocumentTitle(lang) {
  function meta(name) {
    return document.querySelector('meta[name="rc045-' + name + '-' + lang + '"]')?.content;
  }
  function update(selector, value) {
    var el = document.querySelector(selector);
    if (el && value) el.content = value;
  }
  var title = meta('title'), description = meta('description'), url = meta('url');
  if (title) document.title = title;
  update('meta[name="description"]', description);
  update('meta[property="og:title"]', title);
  update('meta[property="og:description"]', description);
  update('meta[property="og:url"]', url);
  update('meta[name="twitter:title"]', title);
  update('meta[name="twitter:description"]', description);
  var canonical = document.getElementById('canonical-link');
  if (canonical && url) canonical.href = url;
  var locales = {nl:'nl_NL', en:'en_GB', de:'de_DE'};
  update('meta[property="og:locale"]', locales[lang]);
  document.querySelectorAll('meta[property="og:locale:alternate"]').forEach(function (el, i) {
    el.content = Object.keys(locales).filter(function (l) { return l !== lang; }).map(function (l) { return locales[l]; })[i];
  });
}
function rc045UpdateLanguageMenu(lang) {
  document.querySelectorAll('.lang-flag').forEach(function (el) {
    var active = el.dataset.code === lang.toUpperCase();
    el.classList.toggle('active', active);
    if (active) el.setAttribute('aria-current', 'page');
    else el.removeAttribute('aria-current');
  });
  var selected = document.querySelector('.lang-flag.active');
  var flag = document.querySelector('.lang-trigger-flag');
  var code = document.querySelector('.lang-trigger-code');
  if (selected && flag && code) {
    flag.innerHTML = selected.querySelector('.lang-menu-flag').innerHTML;
    code.textContent = selected.dataset.code;
  }
  updateLiveDocumentTitle(lang);
}

function updateInternalLinks(lang) {
    document.querySelectorAll('a[href]').forEach(a => {
      const href = a.getAttribute('href');
      if (a.classList.contains('lang-flag')) return; // vaste crawlbare taalbestemmingen
      // Externe/mailto/tel-links en puur lokale anchors blijven ongemoeid.
      if (!href || href.startsWith('http') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('#')) return;

      // Legacy homepage-links (index.html) worden altijd map-relatief gemaakt.
      // Daardoor wijst dezelfde code op productie naar / en in de testomgeving
      // naar /dev/, zonder hardcoded omgevingspad.
      const isLegacyHomepageLink = href === 'index.html' || href.startsWith('index.html#') || href.startsWith('index.html?');
      const isHomepageLink = href === './' || href.startsWith('./#') || href.startsWith('./?');
      const isHtmlLink = href.endsWith('.html') || href.includes('.html#') || href.includes('.html?');
      if (!isLegacyHomepageLink && !isHomepageLink && !isHtmlLink) return;

      const bronHref = isLegacyHomepageLink ? './' + href.slice('index.html'.length) : href;
      const url = new URL(bronHref, window.location.href);
      if (lang === 'nl') {
        url.searchParams.delete('lang');
      } else {
        url.searchParams.set('lang', lang);
      }

      const newHref = (isLegacyHomepageLink || isHomepageLink)
        ? './' + url.search + url.hash
        : url.pathname.split('/').pop() + url.search + url.hash;
      a.setAttribute('href', newHref);
    });
  }

// Crawlbare taallinks; bij een normale klik blijft de taalwissel zonder reload.
(function () {
  function init() {
    var wrap = document.getElementById('lang-switch');
    if (!wrap) return;
    wrap.classList.add('lang-js');
    var trigger = wrap.querySelector('.lang-trigger');
    var vlag = wrap.querySelector('.lang-trigger-flag');
    var code = wrap.querySelector('.lang-trigger-code');
    var opties = wrap.querySelectorAll('.lang-flag');

    function toonKeuze() {
      var actief = wrap.querySelector('.lang-flag.active') || opties[0];
      if (!actief) return;
      // De vlag komt uit het bijbehorende menu-item (een kleine SVG, geen
      // emoji): Windows heeft in Chrome/Edge/Brave geen vlag-emoji's in het
      // systeemlettertype, dus die zouden daar als losse letters verschijnen.
      var actiefVlag = actief.querySelector('.lang-menu-flag');
      vlag.innerHTML = actiefVlag ? actiefVlag.innerHTML : '';
      code.textContent = actief.getAttribute('data-code') || '';
    }

    function zetOpen(aan) {
      wrap.classList.toggle('open', aan);
      trigger.setAttribute('aria-expanded', aan ? 'true' : 'false');
    }

    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      zetOpen(!wrap.classList.contains('open'));
    });

    Array.prototype.forEach.call(opties, function (btn) {
      // Een gewone link blijft bruikbaar zonder JavaScript en bij Ctrl/Cmd-klik.
      btn.addEventListener('click', function (event) {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0 || typeof window.setLang !== 'function') return;
        event.preventDefault();
        window.setLang(btn.dataset.code.toLowerCase());
        zetOpen(false);
        toonKeuze();
        updateLiveDocumentTitle(document.documentElement.lang || 'nl');
        trigger.focus();
      });
    });

    function buitenaf(e) { if (!wrap.contains(e.target)) zetOpen(false); }
    document.addEventListener('click', buitenaf);
    document.addEventListener('touchstart', buitenaf, { passive: true });
    document.addEventListener('keydown', function (e) {
      if ((e.key === 'Escape' || e.key === 'Esc') && wrap.classList.contains('open')) { zetOpen(false); trigger.focus(); }
    });

    toonKeuze();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

// ===== THEMAKEUZE (licht / donker) =====
// Zet data-thema op <html> en plaatst zelf een knop naast de taalkiezer, zodat
// geen enkele pagina aangepast hoeft te worden. Drie standen: systeem (volgt de
// instelling van het apparaat), licht en donker. De keuze staat in sessionStorage,
// zodat elk nieuw bezoek weer met de OS instelling begint en een eerdere
// handmatige keuze niet voor altijd blijft hangen. Alle kleuren horen bij dit
// thema staan in styles.css.
(function () {
  var SLEUTEL = 'rc045_thema';
  var STANDEN = ['systeem', 'licht', 'donker'];
  var ICONEN = { systeem: '🌓', licht: '☀️', donker: '🌙' };
  var TEKST = {
    nl: { systeem: 'Thema: systeem', licht: 'Thema: licht', donker: 'Thema: donker' },
    en: { systeem: 'Theme: system', licht: 'Theme: light', donker: 'Theme: dark' },
    de: { systeem: 'Thema: System', licht: 'Thema: hell', donker: 'Thema: dunkel' }
  };
  var donkerQuery = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  var knop = null;

  function gekozenStand() {
    var opgeslagen = null;
    try { opgeslagen = sessionStorage.getItem(SLEUTEL); } catch (e) { /* privémodus */ }
    return STANDEN.indexOf(opgeslagen) === -1 ? 'systeem' : opgeslagen;
  }

  // Vertaalt de gekozen stand naar wat er daadwerkelijk getoond wordt.
  function toepassen() {
    var stand = gekozenStand();
    var donker = stand === 'donker' || (stand === 'systeem' && donkerQuery && donkerQuery.matches);
    document.documentElement.setAttribute('data-thema', donker ? 'donker' : 'licht');
    werkKnopBij(stand);
  }

  function werkKnopBij(stand) {
    if (!knop) return;
    var taal = document.documentElement.lang;
    var tekst = (TEKST[taal] || TEKST.nl)[stand];
    knop.textContent = ICONEN[stand];
    knop.setAttribute('aria-label', tekst);
    knop.setAttribute('title', tekst);
  }

  function volgende() {
    var nu = STANDEN.indexOf(gekozenStand());
    var nieuw = STANDEN[(nu + 1) % STANDEN.length];
    try { sessionStorage.setItem(SLEUTEL, nieuw); } catch (e) { /* privémodus */ }
    toepassen();
  }

  function init() {
    var taalKiezer = document.getElementById('lang-switch');
    if (taalKiezer && taalKiezer.parentNode) {
      // Taalkiezer en themaknop samen in een omhulsel, zodat de navigatiebalk
      // evenveel directe kinderen houdt en de verdeling niet verschuift.
      var omhulsel = document.createElement('div');
      omhulsel.className = 'nav-tools';
      knop = document.createElement('button');
      knop.type = 'button';
      knop.className = 'thema-switch';
      knop.addEventListener('click', volgende);
      taalKiezer.parentNode.insertBefore(omhulsel, taalKiezer);
      omhulsel.appendChild(knop);
      omhulsel.appendChild(taalKiezer);

      // Label meeveranderen als de bezoeker van taal wisselt.
      Array.prototype.forEach.call(taalKiezer.querySelectorAll('.lang-flag'), function (b) {
        b.addEventListener('click', function () { werkKnopBij(gekozenStand()); });
      });
    }
    toepassen();
  }

  // Zo vroeg mogelijk toepassen, nog voor de rest van de pagina klaar is.
  toepassen();

  // Meeveranderen als de systeeminstelling wisselt en de bezoeker op 'systeem' staat.
  if (donkerQuery) {
    if (donkerQuery.addEventListener) donkerQuery.addEventListener('change', toepassen);
    else if (donkerQuery.addListener) donkerQuery.addListener(toepassen);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

// ===== MOBIEL MENU =====
// Stond eerder op zes pagina's apart, met kleine onderlinge verschillen: op
// twee pagina's werd aria-expanded niet bijgewerkt en op een pagina ontbrak
// { passive: true } bij de scroll-listener. Nu overal gelijk.
(function () {
  function init() {
    var knop = document.getElementById('hamburger');
    var links = document.querySelector('.nav-links');
    var balk = document.getElementById('main-nav');
    if (!knop || !links) return;

    knop.addEventListener('click', function () {
      var open = links.classList.toggle('open');
      knop.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    function sluit() {
      links.classList.remove('open');
      knop.setAttribute('aria-expanded', 'false');
    }

    window.addEventListener('scroll', sluit, { passive: true });
    document.addEventListener('touchstart', function (e) {
      if (balk && !balk.contains(e.target)) sluit();
    }, { passive: true });

    // Niet opnieuw openvallen bij het terugschalen van desktop naar mobiel.
    var desktop = window.matchMedia('(min-width: 1201px)');
    if (desktop.addEventListener) desktop.addEventListener('change', sluit);
    else if (desktop.addListener) desktop.addListener(sluit);

    links.addEventListener('click', function (e) {
      if (e.target.closest('a')) sluit();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && links.classList.contains('open')) {
        sluit();
        knop.focus();
      }
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

// ===== TERUG NAAR BOVEN =====
(function () {
  function init() {
    var knop = document.getElementById('backToTop');
    if (!knop) return;
    knop.addEventListener('click', function () {
      var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var behavior = !reduced && knop.dataset.scrollBehavior === 'smooth' ? 'smooth' : 'auto';
      window.scrollTo({top: 0, behavior: behavior});
    });
    window.addEventListener('scroll', function () {
      knop.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

// ===== SPONSORS IN DE FOOTER (data/sponsors.json, bijwerken via beheer.php) =====
// De "sponsor worden?"-tekst onder de logo's is vertaald met NL-terugval. Het
// woord "contactformulier" (of de vertaling ervan) wordt automatisch een link;
// dat gebeurt puur op basis van dat woord in de tekst.
// renderSponsorCta staat bewust buiten de functie hieronder: elke pagina roept
// hem aan vanuit setLang(), zodat de tekst bij een taalwissel meegaat.
var sponsorCtaData = null;
var sponsorCtaDefault = {
  nl: 'Sponsor worden? Neem contact op via het contactformulier.',
  en: 'Want to become a sponsor? Get in touch via the contact form.',
  de: 'Sponsor werden? Kontaktieren Sie uns über das Kontaktformular.'
};
var sponsorCtaKeyword = { nl: 'contactformulier', en: 'contact form', de: 'Kontaktformular' };
// Op de homepage staat het contactformulier op dezelfde pagina, elders niet.
// Zowel /, index.html en index.php behandelen we als homepage; eventuele oude
// index.html-links worden door updateInternalLinks() map-relatief gemaakt.
var sponsorContactLink = (function () {
  var bestand = window.location.pathname.split('/').pop().toLowerCase();
  var isHomepage = bestand === '' || bestand === 'index.html' || bestand === 'index.php';
  return isHomepage ? '#contact' : './#contact';
})();

function sponsorTaal() {
  // currentLang hoort bij het paginascript, dat pas na dit bestand draait.
  // Zolang dat er nog niet is, terugvallen op het lang-attribuut.
  try {
    if (typeof currentLang === 'string' && currentLang) return currentLang;
  } catch (e) { /* nog niet gedefinieerd */ }
  return document.documentElement.lang || 'nl';
}

function renderSponsorCta() {
  var el = document.getElementById('footer-sponsors-cta');
  if (!el) return;
  var taal = sponsorTaal();
  var bron = sponsorCtaData || sponsorCtaDefault;
  var tekst = bron[taal] || bron.nl || sponsorCtaDefault[taal] || sponsorCtaDefault.nl;
  var keyword = sponsorCtaKeyword[taal] || sponsorCtaKeyword.nl;
  el.textContent = '';
  var idx = tekst.toLowerCase().indexOf(keyword.toLowerCase());
  if (idx === -1) {
    el.textContent = tekst;
    return;
  }
  el.appendChild(document.createTextNode(tekst.slice(0, idx)));
  var a = document.createElement('a');
  a.href = sponsorContactLink;
  a.textContent = tekst.slice(idx, idx + keyword.length);
  el.appendChild(a);
  el.appendChild(document.createTextNode(tekst.slice(idx + keyword.length)));
}

(function () {
  if (!document.getElementById('footer-sponsors-cta') && !document.getElementById('sponsors-grid')) return;

  rc045PublicJson('data/sponsors.json')
    .then(function (d) {
      if (d && d.cta) sponsorCtaData = d.cta;
      renderSponsorCta();

      if (!d || !Array.isArray(d.items) || d.items.length === 0) return;
      var grid = document.getElementById('sponsors-grid');
      if (!grid) return;
      var versie = d.updated ? ('?v=' + encodeURIComponent(d.updated)) : '';

      d.items.forEach(function (sp) {
        if (!sp || !sp.name || !sp.logo) return;

        var img = document.createElement('img');
        img.src = 'images/sponsors/' + encodeURIComponent(sp.logo) + versie;
        img.alt = sp.name;
        img.className = 'footer-sponsor-logo';
        img.loading = 'lazy';
        img.decoding = 'async';
        // Afmetingen staan in sponsors.json (beheer.php leest ze uit bij het
        // opslaan). Daarmee reserveert de browser meteen de juiste breedte, zodat
        // de footer niet verspringt zodra de logo's binnen zijn. Oudere regels
        // zonder die velden blijven gewoon werken.
        if (sp.width > 0 && sp.height > 0) {
          img.width = sp.width;
          img.height = sp.height;
        }

        var kaart = document.createElement('div');
        kaart.className = 'footer-sponsor-card';
        kaart.appendChild(img);

        if (sp.url && /^https?:\/\//i.test(sp.url)) {
          var link = document.createElement('a');
          link.href = sp.url;
          link.target = '_blank';
          link.rel = 'noopener noreferrer';
          link.style.display = 'contents';
          link.appendChild(kaart);
          grid.appendChild(link);
        } else {
          grid.appendChild(kaart);
        }
      });
    })
    .catch(function () { renderSponsorCta(); });
})();

// ===== NAVIGATIEMENU & FOOTER (data/homepage.json, bijwerken via beheer.php:
// tabblad Homepage, groepen "Navigatiemenu" en "Footer") =====
// Het publieke navigatiemenu staat centraal in site-nav.php. Iedere
// publieke pagina geeft alleen haar paginanaam door voor de actieve link
// en de juiste homepage-ankers. De teksten van menu en footer komen uit
// data/homepage.json. Lege EN/DE-waarden vallen terug op het Nederlands.
var navFooterData = null;
var navFooterVelden = {
  'nav-about': 'nav_about', 'footer-link-about': 'nav_about',
  'nav-membership': 'nav_membership',
  'nav-track': 'nav_track',
  'nav-location': 'nav_location',
  'nav-photobook': 'nav_photobook',
  'nav-contact': 'nav_contact', 'footer-link-contact': 'nav_contact',
  'nav-join': 'nav_join',
  'footer-brand-text': 'footer_brand',
  'footer-nav-title': 'footer_nav',
  'footer-link-origin': 'footer_origin',
  'footer-link-media': 'footer_media',
  'footer-link-photobook': 'footer_photobook',
  'footer-link-calendar': 'footer_calendar',
  'footer-join-title': 'footer_join',
  'footer-link-become': 'footer_become',
  'footer-link-guesttag': 'guest_tag',
  'footer-link-rules': 'footer_rules',
  'footer-link-sponsor': 'footer_sponsor',
  'footer-sponsors-title': 'footer_sponsors_title',
  'footer-credit-text': 'footer_credit'
};
function renderNavFooterTeksten() {
  if (!navFooterData) return;
  var taal = sponsorTaal();
  Object.keys(navFooterVelden).forEach(function (elId) {
    var bron = navFooterData[navFooterVelden[elId]];
    if (!bron) return;
    var tekst = (bron[taal] && String(bron[taal]).trim()) ? bron[taal] : (bron.nl || '');
    if (!tekst) return;
    var el = document.getElementById(elId);
    if (el) el.textContent = tekst;
  });
}
(function () {
  rc045PublicJson('data/homepage.json')
    .then(function (d) {
      if (!d) return;
      navFooterData = d;
      renderNavFooterTeksten();
    })
    .catch(function () {});
})();

// ===== FACEBOOK-LINK IN DE FOOTER (data/contact.json) =====
// De homepage haalt contact.json toch al op voor de openingstijden en zet de
// link daar zelf; die zet rc045EigenContact zodat we hier niet dubbel ophalen.
(function () {
  function init() {
    if (window.rc045EigenContact) return;
    var el = document.getElementById('footer-facebook-link');
    if (!el) return;
    rc045PublicJson('data/contact.json')
      .then(function (d) { if (d && d.facebook) el.href = d.facebook; })
      .catch(function () {});
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

// Publieke interface-iconen. Alleen bekende voorvoegsels in UI-elementen worden
// vervangen; vrije inhoud, sponsorlogo's, foto's, vlaggen en galerijen blijven intact.
(function () {
  const shapes = {"📣":"<path d='m3 11 14-5v12L3 13v-2zM17 8l4-2v12l-4-2M6 14l2 6h3l-2-5'/>","🕐":"<circle cx='12' cy='12' r='9'/><path d='M12 7v5l3 2'/>","🕙":"<circle cx='12' cy='12' r='9'/><path d='M12 7v5l-4-2'/>","⚡":"<path d='m13 2-9 12h7l-1 8 10-12h-7l1-8z'/>","🏔":"<path d='m2 20 7-13 4 7 3-5 6 11H2zM6 12l3 2 2-2'/>","🚀":"<path d='M12 15 9 12c2-6 7-9 12-9 0 5-3 10-9 12zM9 12 4 13l-2 4 7-1M12 15l-1 7 4-2 1-5M4 20l3-3'/><circle cx='16' cy='8' r='1.5'/>","👨‍👩‍👧":"<circle cx='8' cy='7' r='3'/><circle cx='17' cy='8' r='2.5'/><path d='M2 21v-3a6 6 0 0 1 12 0v3M16 14a5 5 0 0 1 6 5v2'/>","👥":"<circle cx='8' cy='7' r='3'/><circle cx='17' cy='8' r='2.5'/><path d='M2 21v-3a6 6 0 0 1 12 0v3M16 14a5 5 0 0 1 6 5v2'/>","☀":"<circle cx='12' cy='12' r='4'/><path d='M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2M19 5l-2 2M7 17l-2 2'/>","🌤":"<path d='M12 3v2M5 5l2 2M3 11h2M17 5l-2 2M8 11a4 4 0 0 1 7-3'/><path d='M7 20h12a3 3 0 0 0 0-6 5 5 0 0 0-10-1A3.5 3.5 0 0 0 7 20z'/>","⛅":"<path d='M12 3v2M5 5l2 2M3 11h2M17 5l-2 2M8 11a4 4 0 0 1 7-3'/><path d='M7 20h12a3 3 0 0 0 0-6 5 5 0 0 0-10-1A3.5 3.5 0 0 0 7 20z'/>","☁":"<path d='M6 19h13a4 4 0 0 0 0-8 7 7 0 0 0-13-1 4.5 4.5 0 0 0 0 9z'/>","🌫":"<path d='M5 13h14a3 3 0 0 0 0-6 5 5 0 0 0-10-1 4 4 0 0 0-4 7zM3 17h18M5 21h14'/>","🌦":"<path d='M6 13h13a3 3 0 0 0 0-6 5 5 0 0 0-10-1 3.5 3.5 0 0 0-3 7zM8 16l-2 4m7-4-2 4m7-4-2 4'/>","🌧":"<path d='M6 13h13a3 3 0 0 0 0-6 5 5 0 0 0-10-1 3.5 3.5 0 0 0-3 7zM8 16l-2 4m7-4-2 4m7-4-2 4'/>","❄":"<path d='M12 2v20M3.3 7l17.4 10M3.3 17 20.7 7M9 3l3 3 3-3M9 21l3-3 3 3M3 11l4-1-1-4M21 13l-4 1 1 4M3 13l4 1-1 4M21 11l-4-1 1-4'/>","⛈":"<path d='M6 13h13a3 3 0 0 0 0-6 5 5 0 0 0-10-1 3.5 3.5 0 0 0-3 7zM12 15l-3 4h4l-1 3'/>","💨":"<path d='M3 8h13a3 3 0 1 0-3-3M2 12h18a2 2 0 1 1-2 2M4 16h9a3 3 0 1 1-3 3'/>","💧":"<path d='M12 3c3 5 6 8 6 12a6 6 0 0 1-12 0c0-4 3-7 6-12z'/>","🤝":"<path d='m2 10 5-5 4 3m11 2-5-5-4 2-5 5 3 3 3-3 6 6-3 3-9-5-6-6zM17 17l-3 3'/>","⛔":"<circle cx='12' cy='12' r='9'/><path d='M6 12h12'/>","🔧":"<path d='M15 3a6 6 0 0 0-6 8L3 17a3 3 0 0 0 4 4l6-6a6 6 0 0 0 8-7l-4 4-4-4z'/>","📍":"<path d='M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z'/><circle cx='12' cy='10' r='3'/>","✉":"<rect x='3' y='5' width='18' height='14' rx='2'/><path d='m3 7 9 6 9-6'/>","⚠":"<path d='M12 3 2 20h20L12 3zM12 9v5m0 3v.1'/>","✅":"<circle cx='12' cy='12' r='9'/><path d='m8 12 3 3 5-6'/>","✓":"<path d='m5 12 4 4L19 6'/>","❌":"<circle cx='12' cy='12' r='9'/><path d='m9 9 6 6m0-6-6 6'/>","⏳":"<path d='M6 3h12M6 21h12M7 3v4l10 10v4M17 3v4L7 17v4'/>","📅":"<rect x='3' y='5' width='18' height='16' rx='2'/><path d='M7 3v4m10-4v4M3 10h18'/>","📋":"<rect x='6' y='5' width='13' height='16' rx='2'/><rect x='9' y='3' width='7' height='4' rx='1'/>","🏎":"<path d='M3 15v-3l3-5h12l3 5v3M3 15h18v4h-3v-2H6v2H3v-4zM7 12h.1m9.9 0h.1M6 7l-1 5h14l-1-5'/>","🏠":"<path d='m3 11 9-8 9 8M5 10v11h14V10M10 21v-7h4v7'/>","🎯":"<circle cx='12' cy='12' r='9'/><circle cx='12' cy='12' r='5'/><circle cx='12' cy='12' r='1'/>","📺":"<rect x='3' y='6' width='18' height='14' rx='2'/><path d='m8 2 4 4 4-4M9 23h6'/>","📰":"<rect x='4' y='3' width='16' height='18' rx='2'/><path d='M8 7h8M8 11h3m3 0h2M8 15h3m3 0h2M8 18h8'/>"};
  const keys = Object.keys(shapes).sort((a,b)=>b.length-a.length);
  const targets = '.announce-bar-icon,.feature-card-icon,#weather-icon,.weather-detail,#hp-hours-title,#hp-update-label,.hours-closed-note,.info-closed-note,.address-card-icon,.channel-icon,.agenda-card-time,.melding,.melding [data-i18n],#form-btn,#submit-btn,.geboortedatum-kalender,.iban-copy-btn,.modal-icon,.bedankt-icon,.modal-btn,.bedankt-card .btn,.jeugdlid-badge,.media-logo';
  const ns = 'http://www.w3.org/2000/svg';
  function convert(el) {
    if (!el || !el.matches(targets)) return;
    const first = Array.from(el.childNodes).find(n=>n.nodeType===3 && n.nodeValue.trim());
    if (!first) return;
    const raw = first.nodeValue.trimStart();
    const key = keys.find(k=>raw.startsWith(k));
    if (!key) return;
    const rest = raw.slice(key.length).replace(/^\uFE0F?\s*/, '');
    const existing = el.querySelector(':scope > svg.rc045-ui-icon');
    if (existing) existing.remove();
    const svg = document.createElementNS(ns,'svg');
    svg.setAttribute('class','rc045-ui-icon'); svg.setAttribute('viewBox','0 0 24 24');
    svg.setAttribute('aria-hidden','true'); svg.setAttribute('focusable','false');
    svg.setAttribute('fill','none'); svg.setAttribute('stroke','currentColor');
    svg.setAttribute('stroke-width','1.8'); svg.setAttribute('stroke-linecap','round'); svg.setAttribute('stroke-linejoin','round');
    // Uitsluitend vaste, hierboven gedefinieerde SVG-paden, nooit CMS-inhoud.
    svg.innerHTML = shapes[key];
    first.nodeValue = rest ? ' '+rest : '';
    el.insertBefore(svg,first);
  }
  function scan(node) {
    if (node.nodeType===3) { convert(node.parentElement); return; }
    if (node.nodeType!==1) return;
    convert(node);
    node.querySelectorAll(targets).forEach(convert);
  }
  function init() {
    document.querySelectorAll(targets).forEach(convert);
    // Vertalingen en dynamische gegevens zetten textContent opnieuw. Beperk de
    // verwerking tot gewijzigde nodes en de expliciete lijst UI-elementen.
    new MutationObserver(records=>records.forEach(r=>{
      convert(r.target.nodeType===1?r.target:r.target.parentElement);
      if (r.type==='childList') r.addedNodes.forEach(scan);
    })).observe(document.body,{subtree:true,childList:true,characterData:true});
  }
  if (document.readyState==='loading') document.addEventListener('DOMContentLoaded',init,{once:true}); else init();
})();

// Gedeelde native fotodialoog voor pagina's met semantische fotoknoppen.
function initRc045PhotoDialog() {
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
}
