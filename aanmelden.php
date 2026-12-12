<?php
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-css-version.php';
require_once __DIR__ . '/paneel-hulp.php';
date_default_timezone_set('Europe/Amsterdam');
$rt = rekentabelLees();
$jaar = (int) date('Y');
$tarieven = [
  'jaar' => $jaar, 'maand' => (int) date('n'), 'vandaag' => date('Y-m-d'), 'betaaljaren' => rekentabelBetaaljaren(),
  'grens' => (int) $rt['jeugd_leeftijd_tot'], 'inschrijfgeld' => round((float) $rt['inschrijfkosten'], 2),
  'senior' => rekentabelJaarbedrag($rt, false, $jaar), 'jeugd' => rekentabelJaarbedrag($rt, true, $jaar),
  'seniorVolgend' => rekentabelJaarbedrag($rt, false, $jaar + 1), 'jeugdVolgend' => rekentabelJaarbedrag($rt, true, $jaar + 1),
  'tabelSenior' => rekentabelProRata(rekentabelJaarbedrag($rt, false, $jaar)), 'tabelJeugd' => rekentabelProRata(rekentabelJaarbedrag($rt, true, $jaar)),
];
?><!DOCTYPE html>
<html lang="<?php echo rc045Taal(); ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php rc045SeoHead('aanmelden'); ?>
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
  <link rel="stylesheet" href="page-styles.php?page=aanmelden&amp;v=<?= rc045CssVersion('page-styles/aanmelden.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>

<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'auto'})" aria-label="Terug naar boven">↑</button>

<!-- ===== NAV ===== -->
<?php $rc045NavPage = 'aanmelden'; require __DIR__ . '/site-nav.php'; ?>

<!-- ===== HERO ===== -->
<div class="page-hero">
  <div class="page-hero-bg" id="hero-bg"></div>
  <div class="page-hero-gradient"></div>
  <div class="page-hero-content">
    <h1 id="am-hero-title" data-i18n="hero.title"><?= rc045I18nText('hero.title', 'Aanmelden als lid', 'am-hero-title') ?></h1>
    <p id="am-hero-sub" data-i18n="hero.sub"><?= rc045I18nText('hero.sub', 'Vul het formulier in om je aan te melden bij RC045. Na ontvangst nemen we zo snel mogelijk contact met je op.', 'am-hero-sub') ?></p>
  </div>
</div>

<!-- ===== MAIN ===== -->
<main class="main" id="main-content">

  <!-- Contributie berekening -->
  <div class="contributie-card" id="contributie-card">
    <p class="contributie-placeholder" id="am-contrib-placeholder" data-i18n="contrib.placeholder"><?= rc045I18nText('contrib.placeholder', 'Vul je geboortedatum in om de contributie te berekenen.', 'am-contrib-placeholder') ?></p>
    <div id="contributie-content"></div>
  </div>

  <!-- Formulier -->
  <div class="form-card">
    <form id="aanmeld-form" action="https://formspree.io/f/mgobjlkl" method="POST" novalidate>
      <div class="hp-field" aria-hidden="true">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>

      <!-- Persoonsgegevens -->
      <h2 class="form-section-title" id="am-form-personal" data-i18n="form.personal"><?= rc045I18nText('form.personal', 'Persoonsgegevens', 'am-form-personal') ?></h2>
      <div class="form-grid">
        <div class="form-group">
          <label for="voornaam"><span data-i18n="form.firstname"><?= rc045I18nText('form.firstname', 'Voornaam', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="voornaam" name="voornaam">
          <div class="field-error" id="voornaam-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'voornaam-error') ?></div>
        </div>
        <div class="form-group">
          <label for="achternaam"><span data-i18n="form.lastname"><?= rc045I18nText('form.lastname', 'Achternaam', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="achternaam" name="achternaam">
          <div class="field-error" id="achternaam-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'achternaam-error') ?></div>
        </div>
        <div class="form-group full">
          <label for="geboortedatum"><span data-i18n="form.dob"><?= rc045I18nText('form.dob', 'Geboortedatum', '') ?></span> <span class="req">*</span></label>
          <div class="geboortedatum-rij">
            <input type="text" id="geboortedatum" inputmode="numeric" autocomplete="bday" maxlength="14" placeholder="dd / mm / jjjj" aria-describedby="geboortedatum-hint geboortedatum-error" aria-required="true">
            <button type="button" class="geboortedatum-kalender" id="geboortedatum-kalenderknop" aria-label="Datum kiezen uit kalender" title="Datum kiezen uit kalender">📅</button>
            <input type="date" id="geboortedatum-kalender" class="geboortedatum-native" tabindex="-1" aria-hidden="true" lang="nl" max="<?php echo htmlspecialchars($tarieven['vandaag']); ?>">
          </div>
          <input type="hidden" name="geboortedatum" id="geboortedatum-iso">
          <div class="datum-hint" id="geboortedatum-hint" data-i18n="form.dob.hint"><?= rc045I18nText('form.dob.hint', 'Bijvoorbeeld 31 / 12 / 2000', 'geboortedatum-hint') ?></div>
          <div class="field-error" id="geboortedatum-error" data-i18n="err.dob"><?= rc045I18nText('err.dob', 'Vul een geldige geboortedatum in (geen toekomstige datum).', 'geboortedatum-error') ?></div>
          <div class="jeugdlid-badge" id="jeugdlid-badge"></div>
        </div>
      </div>

      <!-- Adres -->
      <h2 class="form-section-title" id="am-form-address" data-i18n="form.address"><?= rc045I18nText('form.address', 'Adresgegevens', 'am-form-address') ?></h2>
      <div class="form-grid">
        <div class="form-group">
          <label for="straat"><span data-i18n="form.street"><?= rc045I18nText('form.street', 'Straat', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="straat" name="straat">
          <div class="field-error" id="straat-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'straat-error') ?></div>
        </div>
        <div class="form-group">
          <label for="huisnummer"><span data-i18n="form.number"><?= rc045I18nText('form.number', 'Huisnummer', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="huisnummer" name="huisnummer">
          <div class="field-error" id="huisnummer-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'huisnummer-error') ?></div>
        </div>
        <div class="form-group">
          <label for="postcode"><span data-i18n="form.postcode"><?= rc045I18nText('form.postcode', 'Postcode', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="postcode" name="postcode">
          <div class="field-error" id="postcode-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'postcode-error') ?></div>
        </div>
        <div class="form-group">
          <label for="stad"><span data-i18n="form.city"><?= rc045I18nText('form.city', 'Woonplaats', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="stad" name="stad">
          <div class="field-error" id="stad-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'stad-error') ?></div>
        </div>
        <div class="form-group full">
          <label for="land"><span data-i18n="form.country"><?= rc045I18nText('form.country', 'Land', '') ?></span> <span class="req">*</span></label>
          <select id="land" name="land">
            <option value="Nederland" selected>Nederland</option>
            <option value="België">België</option>
            <option value="Duitsland">Duitsland</option>
            <option value="Anders">Anders</option>
          </select>
        </div>
      </div>

      <!-- Contactgegevens -->
      <h2 class="form-section-title" id="am-form-contact" data-i18n="form.contact"><?= rc045I18nText('form.contact', 'Contactgegevens', 'am-form-contact') ?></h2>
      <div class="form-grid">
        <div class="form-group full">
          <label for="email"><span data-i18n="form.email"><?= rc045I18nText('form.email', 'E-mailadres', '') ?></span></label>
          <input type="email" id="email" name="email">
          <div class="melding warning" id="email-warning"><span data-i18n="warn.email"><?= rc045I18nText('warn.email', '⚠️ Vul een geldig e-mailadres in (bijv. naam@voorbeeld.nl)', '') ?></span></div>
        </div>
        <div class="form-group full">
          <label for="mobiel"><span data-i18n="form.mobile"><?= rc045I18nText('form.mobile', 'Mobiel nummer', '') ?></span></label>
          <div class="phone-row">
            <select id="landcode" name="landcode">
              <option value="+31">🇳🇱 +31</option>
              <option value="+32">🇧🇪 +32</option>
              <option value="+49">🇩🇪 +49</option>
            </select>
            <input type="tel" id="mobiel" name="_mobiel_input">
            <input type="hidden" id="mobiel-combined" name="mobiel">
          </div>
          <div class="melding warning" id="mobiel-warning"><span data-i18n="warn.mobile"><?= rc045I18nText('warn.mobile', '⚠️ Vul een geldig mobiel nummer in (minimaal 9 cijfers)', '') ?></span></div>
        </div>
        <div class="form-group full">
          <div class="melding warning" id="contact-warning"><span data-i18n="warn.contact"><?= rc045I18nText('warn.contact', '⚠️ We hebben een e-mailadres of mobiel nummer van je nodig om contact op te nemen', '') ?></span></div>
        </div>
      </div>

      <!-- Verborgen velden voor Formspree -->
      <input type="hidden" id="jeugdlid-hidden" name="jeugdlid">
      <input type="hidden" id="contributiebedrag-hidden" name="contributiebedrag">
      <input type="hidden" name="contributiejaar">
      <input type="hidden" name="contributiejaren">
      <input type="hidden" name="contributie">
      <input type="hidden" name="inschrijfgeld">
      <input type="hidden" name="totaalbedrag">
      <input type="hidden" name="volgend_jaar">
      <input type="hidden" name="volgend_bedrag">
      <input type="hidden" name="volgend_jeugdlid">
      <input type="hidden" name="volgend_nu_te_betalen">

      <!-- Akkoord -->
      <h2 class="form-section-title" id="am-form-agreement" data-i18n="form.agreement"><?= rc045I18nText('form.agreement', 'Akkoordverklaring', 'am-form-agreement') ?></h2>
      <div class="akkoord-group">
        <input type="checkbox" id="akkoord-reglement" name="akkoord_reglement" value="ja">
        <label for="akkoord-reglement">
          <span data-i18n="form.agree1a"><?= rc045I18nText('form.agree1a', 'Ik ga akkoord met het', '') ?></span> <a href="<?= rc045I18nHref('baanreglement.html') ?>" data-i18n="form.agree1link"><?= rc045I18nText('form.agree1link', 'baanreglement', '') ?></a> <span data-i18n="form.agree1b"><?= rc045I18nText('form.agree1b', 'van RC045 en verklaar dit gelezen en begrepen te hebben.', '') ?></span> <span class="agreement-required-mark">*</span>
        </label>
      </div>
      <div class="akkoord-group" style="margin-top: 10px;">
        <input type="checkbox" id="akkoord-betaling" name="akkoord_betaling" value="ja">
        <label for="akkoord-betaling">
          <span data-i18n="form.agree2"><?= rc045I18nText('form.agree2', 'Ik ga akkoord met de contributieverplichting en zal het verschuldigde bedrag z.s.m. overmaken naar', '') ?></span> <span class="iban-copy-wrap"><strong id="am-iban-number-inline">NL51 RABO 0367 6153 63</strong><button class="iban-copy-btn" type="button" data-i18n="iban.copy"><?= rc045I18nText('iban.copy', '📋 Kopieer', '') ?></button></span> <span data-i18n="form.agree2b"><?= rc045I18nText('form.agree2b', 't.n.v. RC045, onder vermelding van mijn voor- en achternaam + "contributie RC045 {betaaljaren}".', '') ?></span> <span class="agreement-required-mark">*</span>
        </label>
      </div>

      <!-- Meldingen -->
      <div class="melding warning" id="akkoord-warning" style="margin-top:12px;"><span data-i18n="warn.agree"><?= rc045I18nText('warn.agree', '⚠️ Je dient akkoord te gaan met beide verklaringen om je te kunnen aanmelden.', '') ?></span></div>
      <div class="melding error" id="form-error" style="margin-top:12px;"><span data-i18n="warn.error"><?= rc045I18nText('warn.error', '❌ Er ging iets mis. Probeer het opnieuw of mail naar bestuur@rc045.nl', '') ?></span></div>
      <div class="melding success" id="form-success" style="margin-top:12px;">
        <span id="am-success-title" data-i18n="success.title"><?= rc045I18nText('success.title', '✅ Aanmelding ontvangen! We nemen zo snel mogelijk contact met je op.', 'am-success-title') ?></span><br><br>
        <span style="font-size:14px; font-weight:400;"><span id="am-success-sub" data-i18n="success.sub"><?= rc045I18nText('success.sub', 'Vergeet niet de contributie over te maken via de betalingsinstructies hierboven.', 'am-success-sub') ?></span></span><br>
        <a href="<?= rc045I18nHref('bedankt.html') ?>" data-i18n="bedankt.full"><?= rc045I18nText('bedankt.full', 'Bekijk de volledige betalingsgegevens', '') ?></a>
      </div>

      <button type="submit" class="btn btn-primary" id="submit-btn" data-i18n="form.submit"><?= rc045I18nText('form.submit', 'Aanmelden bij RC045 →', 'submit-btn') ?></button>

    </form>
  </div>

  <div class="faq-card" id="faq-card">
    <h2 class="faq-title" id="am-faq-title" data-i18n="faq.title"><?= rc045I18nText('faq.title', 'Veelgestelde vragen', 'am-faq-title') ?></h2>
    <div id="faq-items">
      <!-- Vragen worden hier ingevuld vanuit data/faq.json, bij te werken via beheer.php -->
    </div>
  </div>

</main>

<!-- ===== FOOTER ===== -->
<?php require __DIR__ . '/site-footer.php'; ?>

<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
<script src="payment-confirmation.js?v=<?= rc045CssVersion('payment-confirmation.js') ?>"></script>
  <script>
  // ===== VERTALINGEN =====
  const i18n = <?= rc045I18nJson() ?>;

  

  let currentLang = getInitialLang();
  const maandNamenNL = ['januari','februari','maart','april','mei','juni','juli','augustus','september','oktober','november','december'];
  const maandNamenEN = ['January','February','March','April','May','June','July','August','September','October','November','December'];
  const maandNamenDE = ['Januar','Februar','März','April','Mai','Juni','Juli','August','September','Oktober','November','Dezember'];

  function getMaandNamen() {
    return currentLang === 'en' ? maandNamenEN : currentLang === 'de' ? maandNamenDE : maandNamenNL;
  }

  // Tarieven komen rechtstreeks uit dezelfde PHP-rekentabel als de administratie.
  const tarieven = <?php echo json_encode($tarieven, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
  const rekentabelJaar = String(tarieven.jaar);
  const rekentabelLeeftijdGrens = tarieven.grens;
  const rekentabelInschrijfkosten = tarieven.inschrijfgeld;
  const volledigeContributieSenior = tarieven.senior;
  const volledigeContributieJeugd = tarieven.jeugd;
  const volgendJaarContributieSenior = tarieven.seniorVolgend;
  const volgendJaarContributieJeugd = tarieven.jeugdVolgend;
  const tabelSenior = tarieven.tabelSenior;
  const tabelJeugd = tarieven.tabelJeugd;

  // Het bedrag dat een nieuw lid volgend jaar betaalt: het apart ingestelde
  // bedrag voor dat jaar, of anders dat van dit jaar.
  function contributieVolgendJaar(isJeugd) {
    if (isJeugd) {
      return volgendJaarContributieJeugd !== null ? volgendJaarContributieJeugd : volledigeContributieJeugd;
    }
    return volgendJaarContributieSenior !== null ? volgendJaarContributieSenior : volledigeContributieSenior;
  }

  // Vervangt {jaar}/{jaarnext}/{leeftijd}/{leeftijdplus} in een vertaalde
  // tekst door de actuele rekentabelwaarden. Een string zonder die tokens
  // komt ongewijzigd terug.
  function vulRekentabelTokens(tekst) {
    if (!tekst) return tekst;
    return String(tekst)
      .replace(/\{betaaljaren\}/g, tarieven.betaaljaren)
      .replace(/\{jaar\}/g, rekentabelJaar)
      .replace(/\{jaarnext\}/g, String(Number(rekentabelJaar) + 1))
      .replace(/\{leeftijd\}/g, rekentabelLeeftijdGrens)
      .replace(/\{leeftijdplus\}/g, rekentabelLeeftijdGrens + 1);
  }

  // Ververst alle data-i18n-elementen die nog de rauwe (Nederlandse)
  // HTML-tekst tonen: nodig omdat setLang('nl') bij eerste load bewust wordt
  // overgeslagen (zie "if (currentLang !== 'nl')" verderop), dus die
  // elementen krijgen hun tokens pas hier vervangen.
  function vulTokensInDOM() {
    document.querySelectorAll('[data-i18n]').forEach(el => {
      el.textContent = vulRekentabelTokens(el.textContent);
    });
  }

  function setLang(lang) {
    currentLang = lang;
    const t = i18n[lang];
    const kalenderknop = document.getElementById('geboortedatum-kalenderknop');
    kalenderknop.setAttribute('aria-label', t['form.dob.calendar']);
    kalenderknop.title = t['form.dob.calendar'];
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
    berekenContributie();
    renderFaq();
    renderSponsorCta();
    renderNavFooterTeksten();
    renderAanmeldenTekst();
  }

  // ===== TEKST AANMELDPAGINA (data/aanmelden.json, bewerkbaar via beheer.php) =====
  // Hero, contributie-instructie, formulierkoppen, bevestigingsmelding en FAQ-titel
  // gebruiken deze standaardteksten tenzij data/aanmelden.json ze overschrijft.
  var aanmeldenData = null;
  var aanmeldenVelden = ['hero_title', 'hero_sub', 'contrib_placeholder', 'form_personal', 'form_address', 'form_contact', 'form_agreement', 'success_title', 'success_sub', 'faq_title'];
  function renderAanmeldenTekst() {
    if (!aanmeldenData) return;
    aanmeldenVelden.forEach(function (veld) {
      var bron = aanmeldenData[veld];
      if (!bron) return;
      var tekst = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
      if (!tekst) return;
      var el = document.getElementById('am-' + veld.replace(/_/g, '-'));
      if (el) el.textContent = vulRekentabelTokens(tekst);
    });
  }
  fetch('data/aanmelden.json', { cache: 'no-store' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (d) {
      if (!d) return;
      aanmeldenData = d;
      renderAanmeldenTekst();
    })
    .catch(function () {});

  // De bankrekening blijft op het formulier en de bevestigingspagina uit hetzelfde CMS komen.
  var ibanGeformatteerd = 'NL51 RABO 0367 6153 63';
  fetch('data/bedankt.json', { cache: 'no-store' })
    .then(r => r.ok ? r.json() : null)
    .then(d => {
      if (!d || !d.iban_number) return;
      ibanGeformatteerd = d.iban_number;
      document.getElementById('am-iban-number-inline').textContent = ibanGeformatteerd;
    }).catch(() => {});

  document.getElementById('footer-year').textContent = new Date().getFullYear();

  // Vult {jaar}/{leeftijd}-tokens in de rauwe (Nederlandse) HTML-tekst in,
  // ook als setLang() hieronder wordt overgeslagen (nl-standaardgeval).
  vulTokensInDOM();

  // Pas opgeslagen/URL-taal direct toe en update links bij eerste load
  if (currentLang !== 'nl') setLang(currentLang);
  else updateInternalLinks('nl');



  function bedragTekst(bedrag) {
    const locale = {nl:'nl-NL',en:'en-GB',de:'de-DE'}[currentLang] || 'nl-NL';
    return new Intl.NumberFormat(locale, {style:'currency',currency:'EUR', minimumFractionDigits:Number.isInteger(Number(bedrag)) ? 0 : 2, maximumFractionDigits:2}).format(Number(bedrag));
  }

  function contributieRegels(q) {
    const t = i18n[currentLang];
    const volgendCategorie = q.volgend_jeugd ? t['contrib.jeugd'] : t['contrib.senior'];
    return [
      t['contrib.label'] + ' ' + q.jaar + ': ' + bedragTekst(q.contributie),
      t['contrib.inschrijfkosten'] + ': ' + bedragTekst(q.inschrijfgeld),
      t['contrib.label'] + ' ' + q.volgend_jaar + ' (' + volgendCategorie + '): ' + bedragTekst(q.volgend_bedrag) + ' (' + t[q.volgend_nu_te_betalen ? 'contrib.nu_overmaken' : 'contrib.niet_overmaken'] + ')',
      t['contrib.totaal'] + ': ' + bedragTekst(q.totaal)
    ];
  }
  // Gebruik uitsluitend de door de server berekende bedragen voor Formspree.
  function formspreeGegevens(form, q) {
    const gegevens = new FormData(form);
    gegevens.set('contributiejaar', q.jaar);
    gegevens.set('contributiejaren', q.jaar + ' en ' + q.volgend_jaar);
    gegevens.set('contributie', Number(q.contributie).toFixed(2));
    gegevens.set('inschrijfgeld', Number(q.inschrijfgeld).toFixed(2));
    gegevens.set('totaalbedrag', Number(q.totaal).toFixed(2));
    gegevens.set('volgend_jaar', q.volgend_jaar);
    gegevens.set('volgend_bedrag', Number(q.volgend_bedrag).toFixed(2));
    gegevens.set('volgend_jeugdlid', q.volgend_jeugd ? 'Ja' : 'Nee');
    gegevens.set('volgend_nu_te_betalen', q.volgend_nu_te_betalen ? 'Ja' : 'Nee');
    gegevens.set('jeugdlid', q.jeugd ? 'Ja' : 'Nee');
    gegevens.set('contributiebedrag', contributieRegels(q).join('; '));
    return gegevens;
  }
  // De zichtbare datum is altijd dag/maand/jaar, ongeacht browserlocale.
  // ISO blijft de enige interne en verzonden datumvorm.
  function geboortedatumNaarIso(tekst) {
    tekst = String(tekst || '').trim();
    let m = /^(\d{1,2})\s*[\/.-]\s*(\d{1,2})\s*[\/.-]\s*(\d{4})$/.exec(tekst);
    if (!m) m = /^(\d{2})(\d{2})(\d{4})$/.exec(tekst);
    if (!m) return '';
    const dag = Number(m[1]), maand = Number(m[2]), jaar = Number(m[3]);
    if (jaar < 1 || maand < 1 || maand > 12 || dag < 1) return '';
    const d = new Date(0);
    d.setUTCFullYear(jaar, maand - 1, dag);
    if (d.getUTCFullYear() !== jaar || d.getUTCMonth() !== maand - 1 || d.getUTCDate() !== dag) return '';
    const iso = m[3] + '-' + String(maand).padStart(2, '0') + '-' + String(dag).padStart(2, '0');
    return iso <= tarieven.vandaag ? iso : '';
  }
  function geboortedatumWeergave(iso) {
    return iso.split('-').reverse().join(' / ');
  }
  function synchroniseerGeboortedatum() {
    const veld = document.getElementById('geboortedatum');
    const iso = geboortedatumNaarIso(veld.value);
    document.getElementById('geboortedatum-iso').value = iso;
    return iso;
  }

  function berekenContributie() {
    const t = i18n[currentLang];
    const maandNamen = getMaandNamen();
    const geboortedatum = synchroniseerGeboortedatum();
    const contentEl = document.getElementById('contributie-content');
    const instructie = document.getElementById('am-contrib-placeholder');
    const badge = document.getElementById('jeugdlid-badge');
    if (!geboortedatum || geboortedatum > tarieven.vandaag) {
      instructie.hidden = false;
      badge.className = 'jeugdlid-badge';
      badge.textContent = '';
      contentEl.replaceChildren();
      document.getElementById('jeugdlid-hidden').value = '';
      document.getElementById('contributiebedrag-hidden').value = '';
      return;
    }
    const jaar = tarieven.jaar;
    const maand = tarieven.maand;
    const leeftijdOpPeildatum = y => Math.max(0, y - Number(geboortedatum.slice(0,4)) - (geboortedatum.slice(5) === '01-01' ? 0 : 1));
    const isJeugd = leeftijdOpPeildatum(jaar) <= rekentabelLeeftijdGrens;
    const isJeugdVolgend = leeftijdOpPeildatum(jaar + 1) <= rekentabelLeeftijdGrens;
    const tabel = isJeugd ? tabelJeugd : tabelSenior;
    const contributie = tabel[maand] ?? 0;
    const volgendBedrag = contributieVolgendJaar(isJeugdVolgend);
    const volgendNu = maand === 12;
    const huidigTotaal = Math.round((contributie + rekentabelInschrijfkosten) * 100) / 100;
    const totaal = Math.round((huidigTotaal + (volgendNu ? volgendBedrag : 0)) * 100) / 100;
    const q = {jaar, jeugd:isJeugd, contributie, inschrijfgeld:rekentabelInschrijfkosten, totaal,
      volgend_jaar:jaar+1, volgend_jeugd:isJeugdVolgend, volgend_bedrag:volgendBedrag, volgend_nu_te_betalen:volgendNu};
    badge.className = 'jeugdlid-badge ' + (isJeugd ? 'jeugd' : 'senior');
    badge.textContent = vulRekentabelTokens(isJeugd ? t['jeugd.badge'] : t['senior.badge']);
    document.getElementById('jeugdlid-hidden').value = isJeugd ? 'Ja' : 'Nee';
    const regels = contributieRegels(q);
    document.getElementById('contributiebedrag-hidden').value = regels.join('; ');
    instructie.hidden = true;
    contentEl.replaceChildren();
    const grid = document.createElement('div');
    grid.className = 'contributie-jaren';
    function jaarKolom(j, bedrag, jeugd, regels, status) {
      const col = document.createElement('div');
      col.className = 'contributie-jaar';
      const kop = document.createElement('h4');
      kop.textContent = t['contrib.label'] + ' ' + j;
      const prijs = document.createElement('div');
      prijs.className = 'contributie-bedrag';
      prijs.textContent = bedragTekst(bedrag);
      const sub = document.createElement('div');
      sub.className = 'contributie-sub';
      sub.textContent = (jeugd ? t['contrib.jeugd'] : t['contrib.senior']) + (status ? ' · ' + status : '');
      const details = document.createElement('div');
      details.className = 'contributie-breakdown';
      regels.forEach(([naam, waarde, toelichting]) => {
        const rij = document.createElement('div');
        rij.className = 'contributie-detail';
        const label = document.createElement('span');
        label.textContent = naam;
        const bedrag = document.createElement('span');
        bedrag.className = 'contributie-detail-bedrag';
        bedrag.textContent = bedragTekst(waarde);
        rij.append(label, bedrag);
        if (toelichting) {
          const noot = document.createElement('small');
          noot.className = 'contributie-detail-noot';
          noot.textContent = toelichting;
          rij.appendChild(noot);
        }
        details.appendChild(rij);
      });
      col.append(kop, prijs, sub, details);
      return col;
    }
    const prorata = maand !== 12 ? t['contrib.prorata'] + ' ' + maandNamen[maand] : '';
    grid.append(
      jaarKolom(jaar, huidigTotaal, isJeugd, [
        [t['contrib.label'], contributie, prorata],
        [t['contrib.inschrijfkosten'], rekentabelInschrijfkosten]
      ], t['contrib.inschrijving'] + ' ' + maandNamen[maand-1]),
      jaarKolom(jaar + 1, volgendBedrag, isJeugdVolgend, [
        [t['contrib.label'], volgendBedrag]
      ], t[volgendNu ? 'contrib.nu_overmaken' : 'contrib.niet_overmaken'])
    );
    const samenvatting = document.createElement('div');
    samenvatting.className = 'contributie-totaal';
    const label = document.createElement('strong');
    label.textContent = t['contrib.totaal'];
    const prijs = document.createElement('strong');
    prijs.textContent = bedragTekst(totaal);
    samenvatting.append(label, prijs);
    contentEl.append(grid, samenvatting);
  }

  const datumVeld = document.getElementById('geboortedatum');
  const datumKalender = document.getElementById('geboortedatum-kalender');
  const datumKnop = document.getElementById('geboortedatum-kalenderknop');
  datumVeld.addEventListener('input', berekenContributie);
  datumVeld.addEventListener('change', berekenContributie);
  datumVeld.addEventListener('blur', function() {
    const iso = synchroniseerGeboortedatum();
    if (iso) datumVeld.value = geboortedatumWeergave(iso);
    setFieldError('geboortedatum', datumVeld.value.trim() !== '' && !iso);
  });
  datumKnop.addEventListener('click', function() {
    datumKalender.value = synchroniseerGeboortedatum();
    if (typeof datumKalender.showPicker === 'function') {
      try { datumKalender.showPicker(); return; } catch (e) {}
    }
    datumKalender.focus();
    datumKalender.click();
  });
  datumKalender.addEventListener('change', function() {
    datumVeld.value = datumKalender.value ? geboortedatumWeergave(datumKalender.value) : '';
    berekenContributie();
    setFieldError('geboortedatum', datumVeld.value !== '' && !synchroniseerGeboortedatum());
  });
  // Ook bij herstel door de browser (autofill/terugknop).
  window.addEventListener('pageshow', berekenContributie);

  // ===== FORMULIER VALIDATIE & VERZENDING =====
  const form = document.getElementById('aanmeld-form');
  const verplichteVelden = ['voornaam', 'achternaam', 'geboortedatum', 'straat', 'huisnummer', 'postcode', 'stad'];

  function setFieldError(id, hasError) {
    const input = document.getElementById(id);
    const group = input.closest('.form-group');
    input.setAttribute('aria-invalid', hasError ? 'true' : 'false');
    if (hasError) {
      input.classList.add('input-error');
      group.classList.add('has-error');
    } else {
      input.classList.remove('input-error');
      group.classList.remove('has-error');
    }
  }

  let aanmeldingBezig = false;
  let aanmeldingVerzonden = false;
  form.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (aanmeldingBezig || aanmeldingVerzonden) return;

    // Honeypot: als dit verborgen veld is ingevuld, is het een bot. Stilletjes niets doen.
    if (document.getElementById('website').value.trim() !== '') {
      return;
    }

    const btn = document.getElementById('submit-btn');
    const emailWarning = document.getElementById('email-warning');
    const mobielWarning = document.getElementById('mobiel-warning');
    const contactWarning = document.getElementById('contact-warning');
    const akkoordWarning = document.getElementById('akkoord-warning');
    const formError = document.getElementById('form-error');
    const formSuccess = document.getElementById('form-success');

    // Reset alle meldingen
    [emailWarning, mobielWarning, contactWarning, akkoordWarning, formError, formSuccess].forEach(el => el.style.display = 'none');
    verplichteVelden.forEach(id => setFieldError(id, false));

    let firstErrorEl = null;

    // Check verplichte tekstvelden
    verplichteVelden.forEach(id => {
      const val = document.getElementById(id).value.trim();
      if (!val || (id === 'geboortedatum' && !synchroniseerGeboortedatum())) {
        setFieldError(id, true);
        if (!firstErrorEl) firstErrorEl = document.getElementById(id);
      }
    });

    if (firstErrorEl) {
      firstErrorEl.scrollIntoView({ behavior: 'auto', block: 'center' });
      firstErrorEl.focus();
      return;
    }

    // Email + mobiel: minimaal één verplicht, en als ingevuld moet het geldig zijn
    const email = document.getElementById('email').value.trim();
    const mobielInput = document.getElementById('mobiel').value.trim();
    const mobielCijfers = mobielInput.replace(/[\s\-()]/g, '');

    if (!email && !mobielInput) {
      contactWarning.style.display = 'block';
      document.getElementById('email').scrollIntoView({ behavior: 'auto', block: 'center' });
      return;
    }

    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      emailWarning.style.display = 'block';
      setInputError('email', true);
      document.getElementById('email').scrollIntoView({ behavior: 'auto', block: 'center' });
      document.getElementById('email').focus();
      return;
    }
    setInputError('email', false);

    if (mobielInput && (!/^\d+$/.test(mobielCijfers) || mobielCijfers.length < 9)) {
      mobielWarning.style.display = 'block';
      setInputError('mobiel', true);
      document.getElementById('mobiel').scrollIntoView({ behavior: 'auto', block: 'center' });
      document.getElementById('mobiel').focus();
      return;
    }
    setInputError('mobiel', false);

    // Combineer landcode + mobiel
    document.getElementById('mobiel-combined').value = '';
    if (mobielInput) {
      const landcode = document.getElementById('landcode').value;
      document.getElementById('mobiel-combined').value = landcode + ' ' + mobielInput;
    }

    // Akkoord validatie
    const akkoordReglement = document.getElementById('akkoord-reglement').checked;
    const akkoordBetaling = document.getElementById('akkoord-betaling').checked;
    if (!akkoordReglement || !akkoordBetaling) {
      akkoordWarning.style.display = 'block';
      akkoordWarning.scrollIntoView({ behavior: 'auto', block: 'center' });
      return;
    }

    // Verzenden
    aanmeldingBezig = true;
    btn.textContent = (i18n[currentLang] || i18n.nl)['form.sending'];
    btn.disabled = true;

    window.RC045PaymentConfirmation?.clear();
    let opgeslagen = false;
    try {
      const lokaal = await fetch('aanmelden-ontvangst.php', {
        method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' }
      });
      const registratie = await lokaal.json();
      if (!lokaal.ok || !registratie.ok || !registratie.contributie) throw new Error('Opslaan mislukt');
      opgeslagen = true;
      const q = registratie.contributie;
      const gegevens = formspreeGegevens(form, q);
      const res = await fetch(form.action, {
        method: 'POST',
        body: gegevens,
        headers: { 'Accept': 'application/json' }
      });
      if (res.ok) {
        // Beide inzendingen zijn geslaagd. Vergrendel vóór statistieken/navigatie.
        aanmeldingVerzonden = true;
        window.RC045PaymentConfirmation?.save(q);
        var tt = i18n[currentLang] || i18n.nl;
        btn.setAttribute('data-i18n', 'form.sent');
        btn.textContent = tt['form.sent'];
        // Alleen een inline vangnet als navigatie niet lukt, geen tweede bevestigingsscherm.
        formSuccess.style.display = 'block';
        const bestemming = 'bedankt.html?lang=' + encodeURIComponent(currentLang);
        formSuccess.querySelector('a').href = bestemming;
        // Alleen echte inzendingen tellen als conversie, geen bezoeken aan bedankt.html.
        try {
          if (window.goatcounter && typeof window.goatcounter.count === 'function') {
            window.goatcounter.count({ path: 'aanmelding-verzonden', title: 'Aanmelding verzonden', event: true });
          }
        } catch (_) { /* statistieken mogen een aanmelding nooit blokkeren */ }
        // Vervang de ingediende formulierpagina in de geschiedenis.
        window.location.replace(bestemming);
      } else {
        throw new Error();
      }
    } catch {
      // Een navigatiefout mag een geslaagde aanmelding niet opnieuw activeerbaar maken.
      if (aanmeldingVerzonden) return;
      const fout = formError.querySelector('span');
      if (fout) {
        const berichten = {nl:'Je aanmelding is opgeslagen, maar de e-mail aan het bestuur kon niet worden verzonden. Probeer opnieuw of mail bestuur@rc045.nl.',en:'Your registration was saved, but the email to the board could not be sent. Please retry or email bestuur@rc045.nl.',de:'Deine Anmeldung wurde gespeichert, aber die E-Mail an den Vorstand konnte nicht gesendet werden. Bitte erneut versuchen oder an bestuur@rc045.nl schreiben.'};
        fout.textContent = opgeslagen ? (berichten[currentLang] || berichten.nl) : (i18n[currentLang] || i18n.nl)['warn.error'];
      }
      formError.style.display = 'block';
      btn.textContent = (i18n[currentLang] || i18n.nl)['form.submit'];
      btn.disabled = false;
    } finally {
      aanmeldingBezig = false;
    }
  });
  // ===== FAQ (native knop: klik, Enter en spatie) =====
  document.getElementById('faq-card').addEventListener('click', function(e) {
    var vraag = e.target.closest('button.faq-question');
    if (!vraag || !this.contains(vraag)) return;
    var antwoord = document.getElementById(vraag.getAttribute('aria-controls'));
    if (!antwoord) return;
    var open = vraag.getAttribute('aria-expanded') !== 'true';
    vraag.setAttribute('aria-expanded', String(open));
    antwoord.hidden = !open;
    vraag.closest('.faq-item').classList.toggle('open', open);
  });

  // ===== VEELGESTELDE VRAGEN (data/faq.json, bijwerken via beheer.php) =====
  // Nederlands is verplicht per vraag; Engels/Duits vallen terug op Nederlands
  // als het bestuur die niet heeft ingevuld. renderFaq() tekent opnieuw bij
  // elke taalwissel (aangeroepen vanuit setLang), met de dan geldende taal.
  var faqData = null;

  function renderFaq() {
    if (!faqData) return;
    var container = document.getElementById('faq-items');
    // Behoud opengeklapte vragen bij taalwissels (zelfde itemindex).
    var openIndices = new Set(Array.from(container.querySelectorAll('.faq-question[aria-expanded="true"]'), function(btn) {
      return btn.dataset.faqIndex;
    }));
    container.innerHTML = ''; // eigen container, alleen door onszelf gevuld
    faqData.forEach(function(item, index) {
      if (!item || !item.q) return;

      // Ondersteunt zowel het oude platte formaat (q/a als tekst, van vóór
      // de talenvelden) als het huidige formaat ({nl,en,de}), zodat er nooit
      // "undefined" verschijnt als data/faq.json nog niet opnieuw is opgeslagen.
      var qIsTekst = typeof item.q === 'string';
      var vraagNl = qIsTekst ? item.q : (item.q.nl || '');
      if (!vraagNl || !String(vraagNl).trim()) return;

      var vraagTekst = vraagNl;
      var antwoordTekst = qIsTekst ? (item.a || '') : '';

      if (!qIsTekst) {
        vraagTekst = (item.q[currentLang] && String(item.q[currentLang]).trim()) ? item.q[currentLang] : vraagNl;
        var antwoordBron = (typeof item.a === 'object' && item.a) ? item.a : { nl: item.a || '' };
        antwoordTekst = (antwoordBron[currentLang] && String(antwoordBron[currentLang]).trim()) ? antwoordBron[currentLang] : (antwoordBron.nl || '');
      }

      var open = openIndices.has(String(index));
      var wrap = document.createElement('div');
      wrap.className = open ? 'faq-item open' : 'faq-item';
      var vraag = document.createElement('button');
      vraag.type = 'button'; // niet het aanmeldformulier verzenden
      vraag.className = 'faq-question';
      vraag.id = 'faq-question-' + index;
      vraag.dataset.faqIndex = String(index);
      vraag.setAttribute('aria-expanded', String(open));
      vraag.setAttribute('aria-controls', 'faq-answer-' + index);
      vraag.textContent = vraagTekst;
      var antwoord = document.createElement('div');
      antwoord.className = 'faq-answer';
      antwoord.id = 'faq-answer-' + index;
      antwoord.hidden = !open;
      // Ook reeds opgeslagen oude standaardantwoorden volgen de actuele betaalregeling.
      const correcties = <?= json_encode(rekentabelFaqCorrecties(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      antwoord.textContent = Object.entries(correcties).reduce((tekst, [oud, nieuw]) => String(tekst).replaceAll(oud, nieuw), antwoordTekst);
      wrap.appendChild(vraag);
      wrap.appendChild(antwoord);
      container.appendChild(wrap);
    });
  }

  fetch('data/faq.json', { cache: 'no-store' })
    .then(function(r) { return r.ok ? r.json() : []; })
    .then(function(items) {
      faqData = Array.isArray(items) ? items : [];
      renderFaq();
    })
    .catch(function() { faqData = []; });



  // ===== INPUT ERROR STYLING =====
  function setInputError(id, hasError) {
    const el = document.getElementById(id);
    if (hasError) el.classList.add('input-error');
    else el.classList.remove('input-error');
  }

  // ===== IBAN KOPIEER KNOP (formulier) =====
  // Gebruikt ibanGeformatteerd (zie hierboven), dat wordt bijgewerkt zodra
  // data/bedankt.json geladen is, zodat een gewijzigd IBAN-nummer via beheer
  // ook meteen hier klopt.
  document.querySelectorAll('.iban-copy-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      var t = i18n[currentLang] || i18n.nl;
      var orig = btn.textContent;
      var gelukt = function() {
        btn.textContent = '✓ ' + (t['iban.copied'] || 'Gekopieerd!');
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = orig; btn.classList.remove('copied'); }, 2000);
      };
      (navigator.clipboard ? navigator.clipboard.writeText(ibanGeformatteerd) : Promise.reject()).then(gelukt).catch(function() {
        // Terugval voor browsers zonder clipboard-API (of zonder https)
        var hulp = document.createElement('textarea');
        hulp.value = ibanGeformatteerd;
        hulp.style.position = 'fixed';
        hulp.style.opacity = '0';
        document.body.appendChild(hulp);
        hulp.select();
        try { document.execCommand('copy'); gelukt(); } catch (err) { /* stil falen */ }
        document.body.removeChild(hulp);
      });
    });
  });
</script>

</body>
</html>
