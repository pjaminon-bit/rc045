<?php require_once __DIR__ . '/seo-head.php'; require_once __DIR__ . '/site-css-version.php'; require_once __DIR__ . '/paneel-hulp.php'; $nu = new DateTimeImmutable('today', new DateTimeZone('Europe/Amsterdam')); $rt = rekentabelLees(null, $nu); $betaaljaren = rekentabelBetaaljaren($nu); ?><!DOCTYPE html>
<html lang="<?php echo rc045Taal(); ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, follow">
<?php rc045SeoHead('bedankt', false); ?>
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
  <link rel="preload" href="<?= rc045PublicFontPreload() ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=bedankt&amp;v=<?= rc045CssVersion('page-styles/bedankt.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>

<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Terug naar boven">↑</button>

<?php $rc045NavPage = 'bedankt'; require __DIR__ . '/site-nav.php'; ?>

<main class="main" id="main-content">
  <div class="bedankt-card">
    <div class="bedankt-icon" id="bd-confirmation-icon" aria-hidden="true" hidden>✅</div>
    <h1 id="bd-title" data-i18n="general.title"><?= rc045I18nText('general.title', 'Betalingsinformatie RC045', 'bd-title') ?></h1>
    <p id="bd-sub" data-i18n="general.sub"><?= rc045I18nText('general.sub', 'Er zijn geen persoonlijke aanmeldgegevens beschikbaar. Gebruik het bedrag dat bij je aanmelding is berekend. Neem bij twijfel contact op met het bestuur.', 'bd-sub') ?></p>

    <div class="stappen" id="bd-confirmation-steps" hidden>
      <div class="stap">
        <div class="stap-num">1</div>
        <div class="stap-text" id="bd-stap1" data-i18n="stap1"><?= rc045I18nText('stap1', 'Maak het volledige verschuldigde bedrag (contributie en eenmalige inschrijfkosten) zo spoedig mogelijk over via onderstaande betaalgegevens.', 'bd-stap1') ?></div>
      </div>
      <div class="stap">
        <div class="stap-num">2</div>
        <div class="stap-text" id="bd-stap2" data-i18n="stap2"><?= rc045I18nText('stap2', 'Wacht op bevestiging van het bestuur per e-mail of WhatsApp.', 'bd-stap2') ?></div>
      </div>
      <div class="stap">
        <div class="stap-num">3</div>
        <div class="stap-text" id="bd-stap3" data-i18n="stap3"><?= rc045I18nText('stap3', 'Je bent van harte welkom op onze baan zodra je lidmaatschap is bevestigd!', 'bd-stap3') ?></div>
      </div>
    </div>

    <div class="iban-card">
      <div class="payment-summary" id="bd-contributie-samenvatting" hidden></div>
      <h4 id="bd-iban-title" data-i18n="iban.title"><?= rc045I18nText('iban.title', 'Betalingsgegevens', 'bd-iban-title') ?></h4>
      <div id="bd-general-payment">
      <?php if ($nu->format('n') === '12'): ?>
      <div class="dec-payment" id="bd-dec-payment">
        <p data-i18n="dec.now"><?= rc045I18nText('dec.now', 'Bij aanmelden in december betaal je direct de inschrijfkosten en de volledige contributie voor het volgende jaar.', '') ?></p>
        <dl class="dec-payment-rows">
          <div><dt><span data-i18n="dec.current"><?= rc045I18nText('dec.current', 'Contributie', '') ?></span> <?= $nu->format('Y') ?></dt><dd><?= euro(0) ?></dd></div>
          <div><dt data-i18n="dec.fee"><?= rc045I18nText('dec.fee', 'Eenmalige inschrijfkosten', '') ?></dt><dd><?= euro($rt['inschrijfkosten']) ?></dd></div>
          <div><dt><span data-i18n="dec.next"><?= rc045I18nText('dec.next', 'Contributie', '') ?></span> <?= (int) $nu->format('Y') + 1 ?> · <span data-i18n="dec.youth"><?= rc045I18nText('dec.youth', 'Jeugdlid', '') ?></span></dt><dd><?= euro(rekentabelJaarbedrag($rt, true, (int) $nu->format('Y') + 1)) ?></dd></div>
          <div><dt><span data-i18n="dec.next"><?= rc045I18nText('dec.next', 'Contributie', '') ?></span> <?= (int) $nu->format('Y') + 1 ?> · <span data-i18n="dec.senior"><?= rc045I18nText('dec.senior', 'Lid', '') ?></span></dt><dd><?= euro(rekentabelJaarbedrag($rt, false, (int) $nu->format('Y') + 1)) ?></dd></div>
        </dl>
        <p class="dec-total-note" data-i18n="dec.total"><?= rc045I18nText('dec.total', 'Maak het totaalbedrag over dat bij je aanmelding is berekend.', '') ?></p>
      </div>
      <?php else: ?>
      <p class="general-payment-note" data-i18n="dec.total"><?= rc045I18nText('dec.total', 'Maak het totaalbedrag over dat bij je aanmelding is berekend.', '') ?></p>
      <?php endif; ?>
      </div>
      <div class="iban-number-row">
        <div class="iban-number" id="iban-number">NL51 RABO 0367 6153 63</div>
        <button class="iban-copy-btn" type="button" data-i18n="iban.copy"><?= rc045I18nText('iban.copy', '📋 Kopieer', '') ?></button>
      </div>
      <div class="iban-detail">
        <span id="bd-iban-name" data-i18n="iban.name"><?= rc045I18nText('iban.name', 'T.n.v. RC045', 'bd-iban-name') ?></span><br>
        <span id="bd-iban-ref" data-i18n="iban.ref"><?= rc045I18nText('iban.ref', 'Vermeld bij overboeking: voornaam + achternaam + "contributie RC045 {betaaljaren}"', 'bd-iban-ref') ?></span>
      </div>
    </div>

    <div class="btn-group">
      <a href="<?= rc045I18nHref('index.html') ?>" class="btn btn-primary" id="bd-btn-home" data-i18n="btn.home"><?= rc045I18nText('btn.home', '🏠 Naar de hoofdpagina', 'bd-btn-home') ?></a>
      <a href="<?= rc045I18nHref('index.html#locatie') ?>" class="btn btn-outline" id="bd-btn-location" data-i18n="btn.location"><?= rc045I18nText('btn.location', '📍 Hoe kom ik er?', 'bd-btn-location') ?></a>
    </div>
  </div>
</main>

<?php require __DIR__ . '/site-footer.php'; ?>

<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
<script src="payment-confirmation.js?v=<?= rc045CssVersion('payment-confirmation.js') ?>"></script>
  <script>
  const i18n = <?= rc045I18nJson() ?>;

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
  const rekentabelJaar = <?php echo json_encode($nu->format('Y')); ?>;
  const persoonlijkeBetaling = window.RC045PaymentConfirmation?.read() || null;
  const betaaljaren = persoonlijkeBetaling ? RC045PaymentConfirmation.years(persoonlijkeBetaling) : <?= json_encode($betaaljaren) ?>;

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

</script>

</body>
</html>
