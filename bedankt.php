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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=bedankt&amp;v=<?= rc045CssVersion('page-styles/bedankt.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link">Naar hoofdinhoud</a>

<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Terug naar boven">↑</button>

<?php $rc045NavPage = 'bedankt'; require __DIR__ . '/site-nav.php'; ?>

<main class="main" id="main-content">
  <div class="bedankt-card">
    <div class="bedankt-icon" id="bd-confirmation-icon" aria-hidden="true" hidden>✅</div>
    <h1 id="bd-title" data-i18n="general.title">Betalingsinformatie RC045</h1>
    <p id="bd-sub" data-i18n="general.sub">Er zijn geen persoonlijke aanmeldgegevens beschikbaar. Gebruik het bedrag dat bij je aanmelding is berekend. Neem bij twijfel contact op met het bestuur.</p>

    <div class="stappen" id="bd-confirmation-steps" hidden>
      <div class="stap">
        <div class="stap-num">1</div>
        <div class="stap-text" id="bd-stap1" data-i18n="stap1">Maak het volledige verschuldigde bedrag (contributie en eenmalige inschrijfkosten) zo spoedig mogelijk over via onderstaande betaalgegevens.</div>
      </div>
      <div class="stap">
        <div class="stap-num">2</div>
        <div class="stap-text" id="bd-stap2" data-i18n="stap2">Wacht op bevestiging van het bestuur per e-mail of WhatsApp.</div>
      </div>
      <div class="stap">
        <div class="stap-num">3</div>
        <div class="stap-text" id="bd-stap3" data-i18n="stap3">Je bent van harte welkom op onze baan zodra je lidmaatschap is bevestigd!</div>
      </div>
    </div>

    <div class="iban-card">
      <div class="payment-summary" id="bd-contributie-samenvatting" hidden></div>
      <h4 id="bd-iban-title" data-i18n="iban.title">Betalingsgegevens</h4>
      <div id="bd-general-payment">
      <?php if ($nu->format('n') === '12'): ?>
      <div class="dec-payment" id="bd-dec-payment">
        <p data-i18n="dec.now">Bij aanmelden in december betaal je direct de inschrijfkosten en de volledige contributie voor het volgende jaar.</p>
        <dl class="dec-payment-rows">
          <div><dt><span data-i18n="dec.current">Contributie</span> <?= $nu->format('Y') ?></dt><dd><?= euro(0) ?></dd></div>
          <div><dt data-i18n="dec.fee">Eenmalige inschrijfkosten</dt><dd><?= euro($rt['inschrijfkosten']) ?></dd></div>
          <div><dt><span data-i18n="dec.next">Contributie</span> <?= (int) $nu->format('Y') + 1 ?> · <span data-i18n="dec.youth">Jeugdlid</span></dt><dd><?= euro(rekentabelJaarbedrag($rt, true, (int) $nu->format('Y') + 1)) ?></dd></div>
          <div><dt><span data-i18n="dec.next">Contributie</span> <?= (int) $nu->format('Y') + 1 ?> · <span data-i18n="dec.senior">Lid</span></dt><dd><?= euro(rekentabelJaarbedrag($rt, false, (int) $nu->format('Y') + 1)) ?></dd></div>
        </dl>
        <p class="dec-total-note" data-i18n="dec.total">Maak het totaalbedrag over dat bij je aanmelding is berekend.</p>
      </div>
      <?php else: ?>
      <p class="general-payment-note" data-i18n="dec.total">Maak het totaalbedrag over dat bij je aanmelding is berekend.</p>
      <?php endif; ?>
      </div>
      <div class="iban-number-row">
        <div class="iban-number" id="iban-number">NL51 RABO 0367 6153 63</div>
        <button class="iban-copy-btn" type="button" data-i18n="iban.copy">📋 Kopieer</button>
      </div>
      <div class="iban-detail">
        <span id="bd-iban-name" data-i18n="iban.name">T.n.v. RC045</span><br>
        <span id="bd-iban-ref" data-i18n="iban.ref">Vermeld bij overboeking: voornaam + achternaam + "contributie RC045 {betaaljaren}"</span>
      </div>
    </div>

    <div class="btn-group">
      <a href="index.html" class="btn btn-primary" id="bd-btn-home" data-i18n="btn.home">🏠 Naar de hoofdpagina</a>
      <a href="index.html#locatie" class="btn btn-outline" id="bd-btn-location" data-i18n="btn.location">📍 Hoe kom ik er?</a>
    </div>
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
<script src="payment-confirmation.js?v=<?= rc045CssVersion('payment-confirmation.js') ?>"></script>
  <script>
  const i18n = {
    nl: {
      'dec.now': "Bij aanmelden in december betaal je direct de inschrijfkosten en de volledige contributie voor het volgende jaar.", 'dec.current': "Contributie", 'dec.fee': "Eenmalige inschrijfkosten", 'dec.next': "Contributie", 'dec.youth': "Jeugdlid", 'dec.senior': "Lid", 'dec.total': "Maak het totaalbedrag over dat bij je aanmelding is berekend.",
      'nav.back': '← Terug naar de site',
      'general.title': 'Betalingsinformatie RC045', 'general.sub': 'Er zijn geen persoonlijke aanmeldgegevens beschikbaar. Gebruik het bedrag dat bij je aanmelding is berekend. Neem bij twijfel contact op met het bestuur.',
      'title': 'Welkom bij RC045!',
      'sub': 'Je aanmelding is ontvangen. Het bestuur neemt zo snel mogelijk contact met je op om je aanmelding te bevestigen.',
      'stap1': 'Maak het volledige verschuldigde bedrag (contributie en eenmalige inschrijfkosten) zo spoedig mogelijk over via onderstaande betaalgegevens.',
      'stap2': 'Wacht op bevestiging van het bestuur per e-mail of WhatsApp.',
      'stap3': 'Je bent van harte welkom op onze baan zodra je lidmaatschap is bevestigd!',
      'iban.title': 'Betalingsgegevens', 'iban.name': 'T.n.v. RC045',
      'iban.ref': 'Vermeld bij overboeking: voornaam + achternaam + "contributie RC045 {betaaljaren}"',
      'iban.copy': '📋 Kopieer',
      'iban.copied': 'Gekopieerd!',
      'btn.home': '🏠 Naar de hoofdpagina', 'btn.location': '📍 Hoe kom ik er?'
    },
    en: {
      'dec.now': "When joining in December, the registration fee and the full membership fee for the following year are due immediately.", 'dec.current': "Membership fee", 'dec.fee': "One-time registration fee", 'dec.next': "Membership fee", 'dec.youth': "Youth member", 'dec.senior': "Member", 'dec.total': "Transfer the total amount calculated during registration.",
      'nav.back': '← Back to the site',
      'general.title': 'RC045 payment information', 'general.sub': 'No personal registration details are available. Use the amount calculated during registration. If in doubt, contact the board.',
      'title': 'Welcome to RC045!',
      'sub': 'Your registration has been received. The board will contact you as soon as possible to confirm your membership.',
      'stap1': 'Transfer the full amount due (membership fee and one-time registration fee) as soon as possible using the payment details below.',
      'stap2': 'Wait for confirmation from the board by email or WhatsApp.',
      'stap3': 'You are very welcome at our track once your membership is confirmed!',
      'iban.title': 'Payment details', 'iban.name': 'In the name of RC045',
      'iban.ref': 'Reference: first name + last name + "contributie RC045 {betaaljaren}"',
      'iban.copy': '📋 Copy',
      'iban.copied': 'Copied!',
      'btn.home': '🏠 Go to the homepage', 'btn.location': '📍 How to find us?'
    },
    de: {
      'dec.now': "Bei einer Anmeldung im Dezember sind die Anmeldegebühr und der volle Mitgliedsbeitrag für das Folgejahr sofort fällig.", 'dec.current': "Mitgliedsbeitrag", 'dec.fee': "Einmalige Anmeldegebühr", 'dec.next': "Mitgliedsbeitrag", 'dec.youth': "Jugendmitglied", 'dec.senior': "Mitglied", 'dec.total': "Überweise den bei der Anmeldung berechneten Gesamtbetrag.",
      'nav.back': '← Zurück zur Website',
      'general.title': 'Zahlungsinformationen RC045', 'general.sub': 'Es sind keine persönlichen Anmeldedaten verfügbar. Verwende den bei der Anmeldung berechneten Betrag. Wende dich im Zweifelsfall an den Vorstand.',
      'title': 'Willkommen bei RC045!',
      'sub': 'Deine Anmeldung ist eingegangen. Der Vorstand wird sich so schnell wie möglich bei dir melden, um deine Mitgliedschaft zu bestätigen.',
      'stap1': 'Überweise den gesamten fälligen Betrag (Mitgliedsbeitrag und einmalige Anmeldegebühr) so bald wie möglich mit den untenstehenden Zahlungsdaten.',
      'stap2': 'Warte auf die Bestätigung des Vorstands per E-Mail oder WhatsApp.',
      'stap3': 'Du bist herzlich willkommen auf unserer Strecke, sobald deine Mitgliedschaft bestätigt ist!',
      'iban.title': 'Zahlungsdaten', 'iban.name': 'Auf den Namen RC045',
      'iban.ref': 'Verwendungszweck: Vorname + Nachname + "contributie RC045 {betaaljaren}"',
      'iban.copy': '📋 Kopieren',
      'iban.copied': 'Kopiert!',
      'btn.home': '🏠 Zur Hauptseite', 'btn.location': '📍 Wie komme ich hin?'
    }
  };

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
    document.querySelectorAll('.lang-flag').forEach(btn => { btn.classList.remove('active'); btn.setAttribute('aria-pressed', 'false'); });
    const activeBtn = document.querySelector(`.lang-flag[onclick="setLang('${lang}')"]`);
    activeBtn.classList.add('active');
    activeBtn.setAttribute('aria-pressed', 'true');
    document.documentElement.lang = lang;
    try { localStorage.setItem('rc045_lang', lang); } catch (_) { /* opslag geblokkeerd */ }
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
