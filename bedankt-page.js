const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);

  // ===== IBAN KOPIEER KNOP =====
  // Zelfde patroon als op aanmelden.html: knoptekst wisselt tijdelijk naar
  // een bevestiging in plaats van een los icoon te wisselen. ibanRaw (zonder
  // spaties) is een aparte, aanpasbare variabele omdat het IBAN-nummer via
  // beheer.php gewijzigd kan worden (data/bedankt.json, zie verderop).
  let ibanRaw = 'NL51RABO0367615363';
  document.querySelectorAll('.iban-copy-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      var t = i18n[currentLang] || i18n.nl;
      var orig = btn.textContent;
      var gelukt = function() {
        btn.textContent = '✓ ' + (t['iban.copied'] || 'Gekopieerd!');
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = orig; btn.classList.remove('copied'); }, 2000);
      };
      (navigator.clipboard ? navigator.clipboard.writeText(ibanRaw) : Promise.reject()).then(gelukt).catch(function() {
        var hulp = document.createElement('textarea');
        hulp.value = ibanRaw;
        hulp.style.position = 'fixed';
        hulp.style.opacity = '0';
        document.body.appendChild(hulp);
        hulp.select();
        try { document.execCommand('copy'); gelukt(); } catch (err) { /* stil falen */ }
        document.body.removeChild(hulp);
      });
    });
  });

  

  let currentLang = getInitialLang();

  // De betaalreferentie volgt dezelfde kalenderregel als de aanmeldpagina.
  const rekentabelJaar = JSON.parse(document.getElementById('rc045-payment-year').textContent);
  const persoonlijkeBetaling = window.RC045PaymentConfirmation?.read() || null;
  const betaaljaren = persoonlijkeBetaling ? RC045PaymentConfirmation.years(persoonlijkeBetaling) : JSON.parse(document.getElementById('rc045-payment-years').textContent);

  function renderPersoonlijkeBetaling() {
    if (!persoonlijkeBetaling) return;
    if (RC045PaymentConfirmation.render(document.getElementById('bd-contributie-samenvatting'), persoonlijkeBetaling, currentLang)) {
      document.getElementById('bd-general-payment').hidden = true;
      document.getElementById('bd-confirmation-icon').hidden = false;
      document.getElementById('bd-confirmation-steps').hidden = false;
      const t = i18n[currentLang];
      document.getElementById('bd-title').textContent = t.title;
      document.getElementById('bd-sub').textContent = t.sub;
    }
  }

  function vulRekentabelTokens(tekst) {
    if (!tekst) return tekst;
    return String(tekst).replace(/\{betaaljaren\}/g, betaaljaren).replace(/\{jaar\}/g, rekentabelJaar);
  }

  function vulTokensInDOM() {
    document.querySelectorAll('[data-i18n]').forEach(el => {
      el.textContent = vulRekentabelTokens(el.textContent);
    });
  }

  function setLang(lang) {
    currentLang = lang;
    const t = i18n[lang];
    document.querySelectorAll('[data-i18n]').forEach(el => {
      const key = el.getAttribute('data-i18n');
      if (t[key]) el.textContent = vulRekentabelTokens(t[key]);
    });
    rc045UpdateLanguageMenu(lang);
    document.documentElement.lang = lang;
    try { localStorage.setItem('rc045_lang', lang); } catch (_) { /* opslag geblokkeerd */ }
    const currentUrl = new URL(window.location.href);
    if (lang === 'nl') currentUrl.searchParams.delete('lang');
    else currentUrl.searchParams.set('lang', lang);
    history.replaceState(null, '', currentUrl.pathname + currentUrl.search + currentUrl.hash);
    updateInternalLinks(lang);
    renderNavFooterTeksten();
    renderPersoonlijkeBetaling();
    renderBedanktGegevens();
  }

  // ===== INHOUD BEDANKT-PAGINA (data/bedankt.json, bewerkbaar via beheer.php) =====
  // De titel, introtekst, drie stappen en betaalgegevens stonden hiervoor
  // vast in dit bestand. Die tekst blijft hier ook als vangnet staan
  // (zichtbaar zolang het JSON-bestand leeg is of niet laadt), maar
  // data/bedankt.json overschrijft die zodra het bestaat. iban_ref bevat het
  // {jaar}-token, dat wordt hier net als de rest van de pagina vervangen door
  // het actuele contributiejaar.
  var bedanktGegevens = null;
  var bedanktVelden = ['title', 'sub', 'stap2', 'stap3', 'iban_title', 'iban_name', 'btn_home', 'btn_location'];
  function renderBedanktGegevens() {
    if (!bedanktGegevens) return;
    if (bedanktGegevens.iban_number) {
      ibanRaw = String(bedanktGegevens.iban_number).replace(/\s+/g, '');
      var numEl = document.getElementById('iban-number');
      if (numEl) numEl.textContent = bedanktGegevens.iban_number;
    }
    bedanktVelden.forEach(function (veld) {
      if (!persoonlijkeBetaling && (veld === 'title' || veld === 'sub')) return;
      var bron = bedanktGegevens[veld];
      if (!bron) return;
      var tekst = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
      if (!tekst) return;
      var el = document.getElementById('bd-' + veld.replace(/_/g, '-'));
      if (el) el.textContent = vulRekentabelTokens(tekst);
    });
  }
  fetch('data/bedankt.json', { cache: 'no-store' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (d) {
      if (!d) return;
      bedanktGegevens = d;
      renderBedanktGegevens();
    })
    .catch(function () {});

  document.getElementById('footer-year').textContent = new Date().getFullYear();

  vulTokensInDOM();
  if (currentLang !== 'nl') setLang(currentLang);
  else updateInternalLinks('nl');
  renderPersoonlijkeBetaling();

