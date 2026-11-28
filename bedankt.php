<?php require_once __DIR__ . '/seo-head.php'; require_once __DIR__ . '/site-css-version.php'; require_once __DIR__ . '/paneel-hulp.php'; $nu = new DateTimeImmutable('today', new DateTimeZone('Europe/Amsterdam')); $rt = rekentabelLees(); ?><!DOCTYPE html>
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
    <div class="bedankt-icon">🏎️</div>
    <h1 id="bd-title" data-i18n="title">Welkom bij RC045!</h1>
    <p id="bd-sub" data-i18n="sub">Je aanmelding is ontvangen. Het bestuur neemt zo snel mogelijk contact met je op om je aanmelding te bevestigen.</p>

    <div class="stappen">
      <div class="stap">
        <div class="stap-num">1</div>
        <div class="stap-text" id="bd-stap1" data-i18n="stap1">Maak de contributie over via onderstaande gegevens. Vermeld je naam duidelijk.</div>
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

    <?php if ($nu->format('n') === '12'): ?>
    <div class="iban-card">
      <div data-i18n="dec.now">December: alleen de eenmalige inschrijfkosten overmaken.</div>
      <strong><?php echo euro($rt['inschrijfkosten']); ?> (<?php echo $nu->format('Y'); ?>)</strong>
      <div data-i18n="dec.next">Jaarcontributie volgend jaar (nog niet overmaken):</div>
      <div><?php echo (int) $nu->format('Y') + 1; ?> · <span data-i18n="dec.youth">Jeugd</span> <?php echo euro(rekentabelJaarbedrag($rt, true, (int) $nu->format('Y') + 1)); ?> · <span data-i18n="dec.senior">Senior</span> <?php echo euro(rekentabelJaarbedrag($rt, false, (int) $nu->format('Y') + 1)); ?></div>
    </div>
    <?php endif; ?>
    <div class="iban-card">
      <h4 id="bd-iban-title" data-i18n="iban.title">Betalingsgegevens</h4>
      <div class="iban-number-row">
        <div class="iban-number" id="iban-number">NL51 RABO 0367 6153 63</div>
        <button class="iban-copy-btn" type="button" data-i18n="iban.copy">📋 Kopieer</button>
      </div>
      <div class="iban-detail">
        <span id="bd-iban-name" data-i18n="iban.name">T.n.v. RC045</span><br>
        <span id="bd-iban-ref" data-i18n="iban.ref">Vermeld bij overboeking: voornaam + achternaam + "contributie RC045 {jaar}"</span>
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
  <script>
  const i18n = {
    nl: {
      'dec.now': "December: alleen de eenmalige inschrijfkosten overmaken.", 'dec.next': "Jaarcontributie volgend jaar (nog niet overmaken):", 'dec.youth': "Jeugd", 'dec.senior': "Senior",
      'nav.back': '← Terug naar de site',
      'title': 'Welkom bij RC045!',
      'sub': 'Je aanmelding is ontvangen. Het bestuur neemt zo snel mogelijk contact met je op om je aanmelding te bevestigen.',
      'stap1': 'Maak de contributie over via onderstaande gegevens. Vermeld je naam duidelijk.',
      'stap2': 'Wacht op bevestiging van het bestuur per e-mail of WhatsApp.',
      'stap3': 'Je bent van harte welkom op onze baan zodra je lidmaatschap is bevestigd!',
      'iban.title': 'Betalingsgegevens', 'iban.name': 'T.n.v. RC045',
      'iban.ref': 'Vermeld bij overboeking: voornaam + achternaam + "contributie RC045 {jaar}"',
      'iban.copy': '📋 Kopieer',
      'iban.copied': 'Gekopieerd!',
      'btn.home': '🏠 Naar de hoofdpagina', 'btn.location': '📍 Hoe kom ik er?'
    },
    en: {
      'dec.now': "December: transfer only the one-time registration fee.", 'dec.next': "Next year's annual membership fee (not due yet):", 'dec.youth': "Youth", 'dec.senior': "Senior",
      'nav.back': '← Back to the site',
      'title': 'Welcome to RC045!',
      'sub': 'Your registration has been received. The board will contact you as soon as possible to confirm your membership.',
      'stap1': 'Transfer the membership fee using the details below. Include your name clearly.',
      'stap2': 'Wait for confirmation from the board by email or WhatsApp.',
      'stap3': 'You are very welcome at our track once your membership is confirmed!',
      'iban.title': 'Payment details', 'iban.name': 'In the name of RC045',
      'iban.ref': 'Reference: first name + last name + "contributie RC045 {jaar}"',
      'iban.copy': '📋 Copy',
      'iban.copied': 'Copied!',
      'btn.home': '🏠 Go to the homepage', 'btn.location': '📍 How to find us?'
    },
    de: {
      'dec.now': "Dezember: nur die einmalige Anmeldegebühr überweisen.", 'dec.next': "Jahresbeitrag für das Folgejahr (noch nicht fällig):", 'dec.youth': "Jugend", 'dec.senior': "Senior",
      'nav.back': '← Zurück zur Website',
      'title': 'Willkommen bei RC045!',
      'sub': 'Deine Anmeldung ist eingegangen. Der Vorstand wird sich so schnell wie möglich bei dir melden, um deine Mitgliedschaft zu bestätigen.',
      'stap1': 'Überweise den Mitgliedsbeitrag mit den untenstehenden Angaben. Gib deinen Namen deutlich an.',
      'stap2': 'Warte auf die Bestätigung des Vorstands per E-Mail oder WhatsApp.',
      'stap3': 'Du bist herzlich willkommen auf unserer Strecke, sobald deine Mitgliedschaft bestätigt ist!',
      'iban.title': 'Zahlungsdaten', 'iban.name': 'Auf den Namen RC045',
      'iban.ref': 'Verwendungszweck: Vorname + Nachname + "contributie RC045 {jaar}"',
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
      navigator.clipboard.writeText(ibanRaw).then(gelukt).catch(function() {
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

  // ===== REKENTABEL-JAAR (data/rekentabel.json, bewerkbaar via beheer.php) =====
  // Alleen het jaartal is hier nodig, voor de betaalreferentie hieronder.
  // Startwaarde gelijk aan wat voorheen hardcoded stond.
  const rekentabelJaar = <?php echo json_encode($nu->format('Y')); ?>;

  function vulRekentabelTokens(tekst) {
    if (!tekst) return tekst;
    return String(tekst).replace(/\{jaar\}/g, rekentabelJaar);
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
    localStorage.setItem('rc045_lang', lang);
    updateInternalLinks(lang);
    renderNavFooterTeksten();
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
  var bedanktVelden = ['title', 'sub', 'stap1', 'stap2', 'stap3', 'iban_title', 'iban_name', 'iban_ref', 'btn_home', 'btn_location'];
  function renderBedanktGegevens() {
    if (!bedanktGegevens) return;
    if (bedanktGegevens.iban_number) {
      ibanRaw = String(bedanktGegevens.iban_number).replace(/\s+/g, '');
      var numEl = document.getElementById('iban-number');
      if (numEl) numEl.textContent = bedanktGegevens.iban_number;
    }
    bedanktVelden.forEach(function (veld) {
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

</script>

</body>
</html>
