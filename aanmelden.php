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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=aanmelden&amp;v=<?= rc045CssVersion('page-styles/aanmelden.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link">Naar hoofdinhoud</a>

<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Terug naar boven">↑</button>

<!-- ===== NAV ===== -->
<?php $rc045NavPage = 'aanmelden'; require __DIR__ . '/site-nav.php'; ?>

<!-- ===== HERO ===== -->
<div class="page-hero">
  <div class="page-hero-bg" id="hero-bg"></div>
  <div class="page-hero-gradient"></div>
  <div class="page-hero-content">
    <div class="section-label" id="am-hero-label" data-i18n="hero.label">Lidmaatschap</div>
    <h1 id="am-hero-title" data-i18n="hero.title">Aanmelden als lid</h1>
    <p id="am-hero-sub" data-i18n="hero.sub">Vul het formulier in om je aan te melden bij RC045. Na ontvangst nemen we zo snel mogelijk contact met je op.</p>
  </div>
</div>

<!-- ===== MAIN ===== -->
<main class="main" id="main-content">

  <!-- Contributie berekening -->
  <div class="contributie-card" id="contributie-card">
    <p class="contributie-placeholder" id="am-contrib-placeholder" data-i18n="contrib.placeholder">Vul je geboortedatum in om de contributie te berekenen.</p>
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
      <div class="form-section-title" id="am-form-personal" data-i18n="form.personal">Persoonsgegevens</div>
      <div class="form-grid">
        <div class="form-group">
          <label for="voornaam"><span data-i18n="form.firstname">Voornaam</span> <span class="req">*</span></label>
          <input type="text" id="voornaam" name="voornaam">
          <div class="field-error" id="voornaam-error" data-i18n="err.required">Dit veld is verplicht</div>
        </div>
        <div class="form-group">
          <label for="achternaam"><span data-i18n="form.lastname">Achternaam</span> <span class="req">*</span></label>
          <input type="text" id="achternaam" name="achternaam">
          <div class="field-error" id="achternaam-error" data-i18n="err.required">Dit veld is verplicht</div>
        </div>
        <div class="form-group full">
          <label for="geboortedatum"><span data-i18n="form.dob">Geboortedatum</span> <span class="req">*</span></label>
          <div class="geboortedatum-rij">
            <input type="text" id="geboortedatum" inputmode="numeric" autocomplete="bday" maxlength="14" placeholder="dd / mm / jjjj" aria-describedby="geboortedatum-hint geboortedatum-error" aria-required="true">
            <button type="button" class="geboortedatum-kalender" id="geboortedatum-kalenderknop" aria-label="Datum kiezen uit kalender" title="Datum kiezen uit kalender">📅</button>
            <input type="date" id="geboortedatum-kalender" class="geboortedatum-native" tabindex="-1" aria-hidden="true" lang="nl" max="<?php echo htmlspecialchars($tarieven['vandaag']); ?>">
          </div>
          <input type="hidden" name="geboortedatum" id="geboortedatum-iso">
          <div class="datum-hint" id="geboortedatum-hint" data-i18n="form.dob.hint">Bijvoorbeeld 31 / 12 / 2000</div>
          <div class="field-error" id="geboortedatum-error" data-i18n="err.dob">Vul een geldige geboortedatum in (geen toekomstige datum).</div>
          <div class="jeugdlid-badge" id="jeugdlid-badge"></div>
        </div>
      </div>

      <!-- Adres -->
      <div class="form-section-title" id="am-form-address" data-i18n="form.address">Adresgegevens</div>
      <div class="form-grid">
        <div class="form-group">
          <label for="straat"><span data-i18n="form.street">Straat</span> <span class="req">*</span></label>
          <input type="text" id="straat" name="straat">
          <div class="field-error" id="straat-error" data-i18n="err.required">Dit veld is verplicht</div>
        </div>
        <div class="form-group">
          <label for="huisnummer"><span data-i18n="form.number">Huisnummer</span> <span class="req">*</span></label>
          <input type="text" id="huisnummer" name="huisnummer">
          <div class="field-error" id="huisnummer-error" data-i18n="err.required">Dit veld is verplicht</div>
        </div>
        <div class="form-group">
          <label for="postcode"><span data-i18n="form.postcode">Postcode</span> <span class="req">*</span></label>
          <input type="text" id="postcode" name="postcode">
          <div class="field-error" id="postcode-error" data-i18n="err.required">Dit veld is verplicht</div>
        </div>
        <div class="form-group">
          <label for="stad"><span data-i18n="form.city">Woonplaats</span> <span class="req">*</span></label>
          <input type="text" id="stad" name="stad">
          <div class="field-error" id="stad-error" data-i18n="err.required">Dit veld is verplicht</div>
        </div>
        <div class="form-group full">
          <label for="land"><span data-i18n="form.country">Land</span> <span class="req">*</span></label>
          <select id="land" name="land">
            <option value="Nederland" selected>Nederland</option>
            <option value="België">België</option>
            <option value="Duitsland">Duitsland</option>
            <option value="Anders">Anders</option>
          </select>
        </div>
      </div>

      <!-- Contactgegevens -->
      <div class="form-section-title" id="am-form-contact" data-i18n="form.contact">Contactgegevens</div>
      <div class="form-grid">
        <div class="form-group full">
          <label for="email"><span data-i18n="form.email">E-mailadres</span></label>
          <input type="email" id="email" name="email">
          <div class="melding warning" id="email-warning"><span data-i18n="warn.email">⚠️ Vul een geldig e-mailadres in (bijv. naam@voorbeeld.nl)</span></div>
        </div>
        <div class="form-group full">
          <label for="mobiel"><span data-i18n="form.mobile">Mobiel nummer</span></label>
          <div class="phone-row">
            <select id="landcode" name="landcode">
              <option value="+31">🇳🇱 +31</option>
              <option value="+32">🇧🇪 +32</option>
              <option value="+49">🇩🇪 +49</option>
            </select>
            <input type="tel" id="mobiel" name="_mobiel_input">
            <input type="hidden" id="mobiel-combined" name="mobiel">
          </div>
          <div class="melding warning" id="mobiel-warning"><span data-i18n="warn.mobile">⚠️ Vul een geldig mobiel nummer in (minimaal 9 cijfers)</span></div>
        </div>
        <div class="form-group full">
          <div class="melding warning" id="contact-warning"><span data-i18n="warn.contact">⚠️ We hebben een e-mailadres of mobiel nummer van je nodig om contact op te nemen</span></div>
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
      <div class="form-section-title" id="am-form-agreement" data-i18n="form.agreement">Akkoordverklaring</div>
      <div class="akkoord-group">
        <input type="checkbox" id="akkoord-reglement" name="akkoord_reglement" value="ja">
        <label for="akkoord-reglement">
          <span data-i18n="form.agree1a">Ik ga akkoord met het</span> <a href="baanreglement.html" data-i18n="form.agree1link">baanreglement</a> <span data-i18n="form.agree1b">van RC045 en verklaar dit gelezen en begrepen te hebben.</span> <span class="agreement-required-mark">*</span>
        </label>
      </div>
      <div class="akkoord-group" style="margin-top: 10px;">
        <input type="checkbox" id="akkoord-betaling" name="akkoord_betaling" value="ja">
        <label for="akkoord-betaling">
          <span data-i18n="form.agree2">Ik ga akkoord met de contributieverplichting en zal het verschuldigde bedrag z.s.m. overmaken naar</span> <span class="iban-copy-wrap"><strong id="am-iban-number-inline">NL51 RABO 0367 6153 63</strong><button class="iban-copy-btn" type="button" data-i18n="iban.copy">📋 Kopieer</button></span> <span data-i18n="form.agree2b">t.n.v. RC045, onder vermelding van mijn voor- en achternaam + "contributie RC045 {betaaljaren}".</span> <span class="agreement-required-mark">*</span>
        </label>
      </div>

      <!-- Meldingen -->
      <div class="melding warning" id="akkoord-warning" style="margin-top:12px;"><span data-i18n="warn.agree">⚠️ Je dient akkoord te gaan met beide verklaringen om je te kunnen aanmelden.</span></div>
      <div class="melding error" id="form-error" style="margin-top:12px;"><span data-i18n="warn.error">❌ Er ging iets mis. Probeer het opnieuw of mail naar bestuur@rc045.nl</span></div>
      <div class="melding success" id="form-success" style="margin-top:12px;">
        <span id="am-success-title" data-i18n="success.title">✅ Aanmelding ontvangen! We nemen zo snel mogelijk contact met je op.</span><br><br>
        <span style="font-size:14px; font-weight:400;"><span id="am-success-sub" data-i18n="success.sub">Vergeet niet de contributie over te maken via de betalingsinstructies hierboven.</span></span><br>
        <a href="bedankt.html" data-i18n="bedankt.full">Bekijk de volledige betalingsgegevens</a>
      </div>

      <button type="submit" class="btn btn-primary" id="submit-btn" data-i18n="form.submit">Aanmelden bij RC045 →</button>

    </form>
  </div>

  <div class="faq-card" id="faq-card">
    <div class="faq-title" id="am-faq-title" data-i18n="faq.title">Veelgestelde vragen</div>
    <div id="faq-items">
      <!-- Vragen worden hier ingevuld vanuit data/faq.json, bij te werken via beheer.php -->
    </div>
  </div>

</main>

<!-- ===== FOOTER ===== -->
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

<!-- Bedankt-overlay. Wordt geopend door openBedankt() zodra het formulier
     succesvol is verstuurd. Staat standaard verborgen via .modal-overlay. -->
<div class="modal-overlay" id="bedankt-modal" role="dialog" aria-modal="true" aria-labelledby="bedankt-modal-title">
  <div class="modal-card">
    <button type="button" class="modal-close" id="bedankt-close" aria-label="Sluiten">&times;</button>

    <div class="modal-icon" aria-hidden="true">✅</div>
    <h2 id="bedankt-modal-title" data-i18n="bedankt.title">Welkom bij RC045!</h2>
    <p class="modal-sub" id="bd-sub" data-i18n="bedankt.sub">Je aanmelding is ontvangen. Het bestuur neemt zo snel mogelijk contact met je op om je aanmelding te bevestigen.</p>

    <div class="modal-stappen">
      <div class="modal-stap">
        <div class="modal-stap-num" aria-hidden="true">1</div>
        <div class="modal-stap-text" id="bd-stap1" data-i18n="bedankt.stap1">Maak het volledige verschuldigde bedrag (contributie en eenmalige inschrijfkosten) zo spoedig mogelijk over via onderstaande betaalgegevens.</div>
      </div>
      <div class="modal-stap">
        <div class="modal-stap-num" aria-hidden="true">2</div>
        <div class="modal-stap-text" id="bd-stap2" data-i18n="bedankt.stap2">Wacht op bevestiging van het bestuur per e-mail of WhatsApp.</div>
      </div>
      <div class="modal-stap">
        <div class="modal-stap-num" aria-hidden="true">3</div>
        <div class="modal-stap-text" id="bd-stap3" data-i18n="bedankt.stap3">Je bent van harte welkom op onze baan zodra je lidmaatschap is bevestigd!</div>
      </div>
    </div>

    <div class="iban-card">
      <div class="payment-summary" id="bd-contributie-samenvatting" hidden></div>
      <h4 id="bd-iban-title" data-i18n="iban.title">Betalingsgegevens</h4>
      <div class="iban-copy-wrap">
        <div class="iban-number" id="am-iban-number-modal">NL51 RABO 0367 6153 63</div>
        <button type="button" class="iban-copy-btn" data-i18n="iban.copy">📋 Kopieer</button>
      </div>
      <div class="iban-detail">
        <span id="bd-iban-name" data-i18n="iban.name">T.n.v. RC045</span><br>
        <span id="bd-iban-ref" data-i18n="iban.ref">Vermeld bij overboeking: voornaam + achternaam + "contributie RC045 {betaaljaren}"</span>
      </div>
    </div>

    <a class="modal-payment-link" href="bedankt.html" data-i18n="bedankt.full">Bekijk de volledige betalingsgegevens</a>
    <div class="modal-btns">
      <a href="index.html" class="modal-btn modal-btn-primary" id="bd-btn-home" data-i18n="bedankt.home">🏠 Naar de hoofdpagina</a>
      <a href="index.html#locatie" class="modal-btn modal-btn-outline" id="bd-btn-location" data-i18n="bedankt.location">📍 Hoe kom ik er?</a>
    </div>
  </div>
</div>

<script src="site-i18n.js"></script>
<script src="payment-confirmation.js?v=<?= rc045CssVersion('payment-confirmation.js') ?>"></script>
  <script>
  // ===== VERTALINGEN =====
  const i18n = {
    nl: {
      'nav.about': 'Over ons', 'nav.membership': 'Lidmaatschap', 'nav.track': 'De baan',
      'nav.location': 'Locatie', 'nav.photobook': 'Fotoboek', 'nav.contact': 'Contact', 'nav.join': 'Lid worden', 'footer.credit': 'Website door', 'footer.brand': 'Een gezellige vereniging voor liefhebbers van elektrisch aangedreven RC-auto\'s in de regio Zuid-Limburg. Voor beginners én ervaren rijders.',
      'footer.nav': 'Navigatie', 'footer.origin': 'Het ontstaan', 'footer.media': 'Media', 'footer.photobook': 'Fotoboek', 'footer.calendar': 'Activiteitenkalender', 'footer.join': 'Meedoen',
      'footer.become': 'Lid worden', 'footer.rules': 'Baanreglement', 'footer.sponsor': 'Sponsoring', 'footer.sponsors.title': 'Met dank aan onze sponsoren', 'guest.tag': 'Gastrijden',
      'hero.label': 'Lidmaatschap', 'hero.title': 'Aanmelden als lid',
      'hero.sub': 'Vul het formulier in om je aan te melden bij RC045. Na ontvangst nemen we zo snel mogelijk contact met je op.',
      'contrib.placeholder': 'Vul je geboortedatum in om de contributie te berekenen.',
      'form.dob.hint': "Bijvoorbeeld 31 / 12 / 2000", 'err.dob': "Vul een geldige geboortedatum in (geen toekomstige datum).", 'form.dob.calendar': "Datum kiezen uit kalender",
      'form.personal': 'Persoonsgegevens', 'form.address': 'Adresgegevens',
      'form.contact': 'Contactgegevens', 'form.agreement': 'Akkoordverklaring',
      'form.firstname': 'Voornaam', 'form.lastname': 'Achternaam',
      'form.dob': 'Geboortedatum', 'form.street': 'Straat',
      'form.number': 'Huisnummer', 'form.postcode': 'Postcode',
      'form.city': 'Woonplaats', 'form.country': 'Land',
      'form.email': 'E-mailadres', 'form.mobile': 'Mobiel nummer',
      'form.agree1a': 'Ik ga akkoord met het', 'form.agree1link': 'baanreglement',
      'form.agree1b': 'van RC045 en verklaar dit gelezen en begrepen te hebben.',
      'form.agree2': 'Ik ga akkoord met de contributieverplichting en zal het verschuldigde bedrag z.s.m. overmaken naar',
      'form.agree2b': 't.n.v. RC045, onder vermelding van mijn voor- en achternaam + "contributie RC045 {betaaljaren}".',
      'iban.title': 'Betalingsgegevens', 'iban.name': 'T.n.v. RC045',
      'iban.ref': 'Vermeld bij overboeking: voornaam + achternaam + "contributie RC045 {betaaljaren}"',
      'iban.copy': '📋 Kopieer', 'iban.copied': 'Gekopieerd!',
      'bedankt.title': 'Welkom bij RC045!',
      'bedankt.sub': 'Je aanmelding is ontvangen. Het bestuur neemt zo snel mogelijk contact met je op om je aanmelding te bevestigen.',
      'bedankt.stap1': 'Maak het volledige verschuldigde bedrag (contributie en eenmalige inschrijfkosten) zo spoedig mogelijk over via onderstaande betaalgegevens.',
      'bedankt.stap2': 'Wacht op bevestiging van het bestuur per e-mail of WhatsApp.',
      'bedankt.stap3': 'Je bent van harte welkom op onze baan zodra je lidmaatschap is bevestigd!',
      'bedankt.home': '🏠 Naar de hoofdpagina', 'bedankt.location': '📍 Hoe kom ik er?',
      'bedankt.close': 'Sluiten', 'bedankt.full': 'Bekijk de volledige betalingsgegevens',
      'form.sent': '✓ Aanmelding verzonden', 'form.sending': '⏳ Aanmelding verzenden...',
      'faq.title': 'Veelgestelde vragen',
      'form.submit': 'Aanmelden bij RC045 →',
      'err.required': 'Dit veld is verplicht.',
      'warn.contact': '⚠️ We hebben een e-mailadres of mobiel nummer van je nodig om contact op te nemen.',
      'warn.email': '⚠️ Vul een geldig e-mailadres in (bijv. naam@voorbeeld.nl).',
      'warn.mobile': '⚠️ Vul een geldig mobiel nummer in (minimaal 9 cijfers).',
      'warn.agree': '⚠️ Je dient akkoord te gaan met beide verklaringen om je te kunnen aanmelden.',
      'warn.error': '❌ Er ging iets mis. Probeer het opnieuw of mail naar bestuur@rc045.nl',
      'success.title': '✅ Aanmelding ontvangen! We nemen zo snel mogelijk contact met je op.',
      'success.sub': 'Vergeet niet de contributie over te maken via de betalingsinstructies hierboven.',
      'jeugd.badge': '🎯 Jeugdlid (t/m {leeftijd} jaar)', 'senior.badge': '✓ Lid ({leeftijdplus}+)',
      'contrib.jeugd': 'Jeugdlid', 'contrib.senior': 'Lid',
      'contrib.inschrijving': 'inschrijving in', 'contrib.prorata': 'je betaalt vanaf', 'contrib.label': 'Contributie',
      'contrib.inschrijfkosten': 'Eenmalige inschrijfkosten', 'contrib.totaal': 'Totaal over te maken',
      'contrib.volledig': 'Contributie {jaarnext}', 'contrib.niet_overmaken': 'nog niet over te maken', 'contrib.nu_overmaken': 'nu over te maken',
    },
    en: {
      'nav.about': 'About us', 'nav.membership': 'Membership', 'nav.track': 'The track',
      'nav.location': 'Location', 'nav.photobook': 'Photo book', 'nav.contact': 'Contact', 'nav.join': 'Become a member', 'footer.credit': 'Website by', 'footer.brand': 'A friendly club for enthusiasts of electrically powered RC cars in the South Limburg region. For beginners and experienced riders alike.',
      'footer.nav': 'Navigation', 'footer.origin': 'Our history', 'footer.media': 'Media', 'footer.photobook': 'Photo book', 'footer.calendar': 'Events calendar', 'footer.join': 'Get involved',
      'footer.become': 'Become a member', 'footer.rules': 'Track regulations', 'footer.sponsor': 'Sponsorship', 'footer.sponsors.title': 'With thanks to our sponsors', 'guest.tag': 'Guest riding',
      'hero.label': 'Membership', 'hero.title': 'Register as a member',
      'hero.sub': 'Fill in the form to register with RC045. We will contact you as soon as possible after receiving your registration.',
      'contrib.placeholder': 'Enter your date of birth to calculate the membership fee.',
      'form.dob.hint': "For example 31 / 12 / 2000", 'err.dob': "Enter a valid date of birth (not a future date).", 'form.dob.calendar': "Choose a date from the calendar",
      'form.personal': 'Personal details', 'form.address': 'Address details',
      'form.contact': 'Contact details', 'form.agreement': 'Declaration of agreement',
      'form.firstname': 'First name', 'form.lastname': 'Last name',
      'form.dob': 'Date of birth', 'form.street': 'Street',
      'form.number': 'House number', 'form.postcode': 'Postcode',
      'form.city': 'City', 'form.country': 'Country',
      'form.email': 'Email address', 'form.mobile': 'Mobile number',
      'form.agree1a': 'I agree to the', 'form.agree1link': 'track regulations',
      'form.agree1b': 'of RC045 and declare that I have read and understood them.',
      'form.agree2': 'I agree to the membership fee obligation and will transfer the amount due as soon as possible to',
      'form.agree2b': 'in the name of RC045, quoting my first and last name plus "contributie RC045 {betaaljaren}".',
      'iban.title': 'Payment details', 'iban.name': 'In the name of RC045',
      'iban.ref': 'Reference: first name + last name + "contributie RC045 {betaaljaren}"',
      'iban.copy': '📋 Copy', 'iban.copied': 'Copied!',
      'bedankt.title': 'Welcome to RC045!',
      'bedankt.sub': 'Your registration has been received. The board will contact you as soon as possible to confirm your membership.',
      'bedankt.stap1': 'Transfer the full amount due (membership fee and one-time registration fee) as soon as possible using the payment details below.',
      'bedankt.stap2': 'Wait for confirmation from the board by email or WhatsApp.',
      'bedankt.stap3': 'You are very welcome at our track once your membership is confirmed!',
      'bedankt.home': '🏠 Go to the homepage', 'bedankt.location': '📍 How to find us?',
      'bedankt.close': 'Close', 'bedankt.full': 'View the full payment details',
      'form.sent': '✓ Registration sent', 'form.sending': '⏳ Sending registration...',
      'faq.title': 'Frequently asked questions',
      'form.submit': 'Register with RC045 →',
      'err.required': 'This field is required.',
      'warn.contact': '⚠️ We need an email address or mobile number to contact you.',
      'warn.email': '⚠️ Please enter a valid email address (e.g. name@example.com).',
      'warn.mobile': '⚠️ Please enter a valid mobile number (at least 9 digits).',
      'warn.agree': '⚠️ You must agree to both declarations in order to register.',
      'warn.error': '❌ Something went wrong. Please try again or email bestuur@rc045.nl',
      'success.title': '✅ Registration received! We will contact you as soon as possible.',
      'success.sub': 'Don\'t forget to transfer the membership fee using the payment instructions above.',
      'jeugd.badge': '🎯 Youth member (up to {leeftijd})', 'senior.badge': '✓ Member ({leeftijdplus}+)',
      'contrib.jeugd': 'Youth member', 'contrib.senior': 'Member',
      'contrib.inschrijving': 'registration in', 'contrib.prorata': 'you pay from', 'contrib.label': 'Membership fee',
      'contrib.inschrijfkosten': 'One-time registration fee', 'contrib.totaal': 'Total to transfer',
      'contrib.volledig': 'Membership fee {jaarnext}', 'contrib.niet_overmaken': 'not due yet', 'contrib.nu_overmaken': 'due now',
    },
    de: {
      'nav.about': 'Über uns', 'nav.membership': 'Mitgliedschaft', 'nav.track': 'Die Strecke',
      'nav.location': 'Standort', 'nav.photobook': 'Fotobuch', 'nav.contact': 'Kontakt', 'nav.join': 'Mitglied werden', 'footer.credit': 'Website von', 'footer.brand': 'Ein freundlicher Verein für Liebhaber von elektrisch angetriebenen RC-Autos in der Region Südlimburg. Für Anfänger und erfahrene Fahrer.',
      'footer.nav': 'Navigation', 'footer.origin': 'Unsere Geschichte', 'footer.media': 'Medien', 'footer.photobook': 'Fotobuch', 'footer.calendar': 'Veranstaltungskalender', 'footer.join': 'Mitmachen',
      'footer.become': 'Mitglied werden', 'footer.rules': 'Streckenreglement', 'footer.sponsor': 'Sponsoring', 'footer.sponsors.title': 'Mit Dank an unsere Sponsoren', 'guest.tag': 'Gastfahren',
      'hero.label': 'Mitgliedschaft', 'hero.title': 'Als Mitglied anmelden',
      'hero.sub': 'Fülle das Formular aus, um dich bei RC045 anzumelden. Nach Eingang melden wir uns so schnell wie möglich bei dir.',
      'contrib.placeholder': 'Gib dein Geburtsdatum ein, um den Mitgliedsbeitrag zu berechnen.',
      'form.dob.hint': "Zum Beispiel 31 / 12 / 2000", 'err.dob': "Gib ein gültiges Geburtsdatum ein (kein zukünftiges Datum).", 'form.dob.calendar': "Datum aus dem Kalender wählen",
      'form.personal': 'Persönliche Daten', 'form.address': 'Adressdaten',
      'form.contact': 'Kontaktdaten', 'form.agreement': 'Einverständniserklärung',
      'form.firstname': 'Vorname', 'form.lastname': 'Nachname',
      'form.dob': 'Geburtsdatum', 'form.street': 'Straße',
      'form.number': 'Hausnummer', 'form.postcode': 'Postleitzahl',
      'form.city': 'Wohnort', 'form.country': 'Land',
      'form.email': 'E-Mail-Adresse', 'form.mobile': 'Handynummer',
      'form.agree1a': 'Ich stimme dem', 'form.agree1link': 'Streckenreglement',
      'form.agree1b': 'von RC045 zu und erkläre, es gelesen und verstanden zu haben.',
      'form.agree2': 'Ich stimme der Beitragspflicht zu und überweise den fälligen Betrag schnellstmöglich an',
      'form.agree2b': 'lautend auf RC045, unter Angabe meines Vor- und Nachnamens sowie "contributie RC045 {betaaljaren}".',
      'iban.title': 'Zahlungsdaten', 'iban.name': 'Auf den Namen RC045',
      'iban.ref': 'Verwendungszweck: Vorname + Nachname + "contributie RC045 {betaaljaren}"',
      'iban.copy': '📋 Kopieren', 'iban.copied': 'Kopiert!',
      'bedankt.title': 'Willkommen bei RC045!',
      'bedankt.sub': 'Deine Anmeldung ist eingegangen. Der Vorstand wird sich so schnell wie möglich bei dir melden, um deine Mitgliedschaft zu bestätigen.',
      'bedankt.stap1': 'Überweise den gesamten fälligen Betrag (Mitgliedsbeitrag und einmalige Anmeldegebühr) so bald wie möglich mit den untenstehenden Zahlungsdaten.',
      'bedankt.stap2': 'Warte auf die Bestätigung des Vorstands per E-Mail oder WhatsApp.',
      'bedankt.stap3': 'Du bist herzlich willkommen auf unserer Strecke, sobald deine Mitgliedschaft bestätigt ist!',
      'bedankt.home': '🏠 Zur Hauptseite', 'bedankt.location': '📍 Wie komme ich hin?',
      'bedankt.close': 'Schließen', 'bedankt.full': 'Alle Zahlungsdaten anzeigen',
      'form.sent': '✓ Anmeldung gesendet', 'form.sending': '⏳ Anmeldung wird gesendet...',
      'faq.title': 'Häufig gestellte Fragen',
      'form.submit': 'Bei RC045 anmelden →',
      'err.required': 'Dieses Feld ist erforderlich.',
      'warn.contact': '⚠️ Wir benötigen eine E-Mail-Adresse oder Handynummer, um dich zu kontaktieren.',
      'warn.email': '⚠️ Bitte gib eine gültige E-Mail-Adresse ein (z.B. name@beispiel.de).',
      'warn.mobile': '⚠️ Bitte gib eine gültige Handynummer ein (mindestens 9 Ziffern).',
      'warn.agree': '⚠️ Du musst beiden Erklärungen zustimmen, um dich anmelden zu können.',
      'warn.error': '❌ Etwas ist schiefgelaufen. Bitte versuche es erneut oder schreibe an bestuur@rc045.nl',
      'success.title': '✅ Anmeldung erhalten! Wir werden uns so schnell wie möglich bei dir melden.',
      'success.sub': 'Vergiss nicht, den Mitgliedsbeitrag gemäß den obigen Zahlungsanweisungen zu überweisen.',
      'jeugd.badge': '🎯 Jugendmitglied (bis {leeftijd} Jahre)', 'senior.badge': '✓ Mitglied ({leeftijdplus}+)',
      'contrib.jeugd': 'Jugendmitglied', 'contrib.senior': 'Mitglied',
      'contrib.inschrijving': 'Anmeldung im', 'contrib.prorata': 'du zahlst ab', 'contrib.label': 'Mitgliedsbeitrag',
      'contrib.inschrijfkosten': 'Einmalige Anmeldegebühr', 'contrib.totaal': 'Gesamt zu überweisen',
      'contrib.volledig': 'Mitgliedsbeitrag {jaarnext}', 'contrib.niet_overmaken': 'noch nicht fällig', 'contrib.nu_overmaken': 'jetzt fällig',
    }
  };

  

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
    document.querySelectorAll('.lang-flag').forEach(btn => { btn.classList.remove('active'); btn.setAttribute('aria-pressed', 'false'); });
    const activeBtn = document.querySelector(`.lang-flag[onclick="setLang('${lang}')"]`);
    activeBtn.classList.add('active');
    activeBtn.setAttribute('aria-pressed', 'true');
    var sluitKnop = document.getElementById('bedankt-close');
    if (sluitKnop) sluitKnop.setAttribute('aria-label', t['bedankt.close'] || 'Sluiten');
    document.documentElement.lang = lang;
    localStorage.setItem('rc045_lang', lang);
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
    renderBedanktModalTekst();
  }

  // ===== TEKST AANMELDPAGINA (data/aanmelden.json, bewerkbaar via beheer.php) =====
  // Hero, contributie-instructie, formulierkoppen, bevestigingsmelding en FAQ-titel
  // gebruiken deze standaardteksten tenzij data/aanmelden.json ze overschrijft.
  var aanmeldenData = null;
  var aanmeldenVelden = ['hero_label', 'hero_title', 'hero_sub', 'contrib_placeholder', 'form_personal', 'form_address', 'form_contact', 'form_agreement', 'success_title', 'success_sub', 'faq_title'];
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

  // ===== BEDANKT-OVERLAY EN IBAN (data/bedankt.json, bewerkbaar via beheer.php) =====
  // De overlay die opent na een geslaagde aanmelding toont dezelfde tekst en
  // betaalgegevens als bedankt.html, dus die lezen hier bewust hetzelfde
  // bestand: één plek in beheer om de IBAN of tekst aan te passen, in plaats
  // van twee plekken die uit elkaar kunnen gaan lopen. ibanRaw (zonder
  // spaties) wordt ook gebruikt door de kopieerknoppen hieronder.
  var bedanktModalData = null;
  var ontvangenContributie = null;
  var ibanGeformatteerd = 'NL51 RABO 0367 6153 63';
  var bedanktModalVelden = ['sub', 'stap2', 'stap3', 'iban_title', 'iban_name', 'btn_home', 'btn_location'];
  function renderBedanktModalTekst() {
    renderBetaalsamenvatting();
    if (!bedanktModalData) return;
    if (bedanktModalData.iban_number) {
      ibanGeformatteerd = bedanktModalData.iban_number;
      var inlineEl = document.getElementById('am-iban-number-inline');
      if (inlineEl) inlineEl.textContent = ibanGeformatteerd;
      var modalNumEl = document.getElementById('am-iban-number-modal');
      if (modalNumEl) modalNumEl.textContent = ibanGeformatteerd;
    }
    var titelBron = bedanktModalData.title;
    if (titelBron) {
      var titel = (titelBron[currentLang] && String(titelBron[currentLang]).trim()) ? titelBron[currentLang] : (titelBron.nl || '');
      var titelEl = document.getElementById('bedankt-modal-title');
      if (titel && titelEl) titelEl.textContent = titel;
    }
    bedanktModalVelden.forEach(function (veld) {
      var bron = bedanktModalData[veld];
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
      bedanktModalData = d;
      renderBedanktModalTekst();
    })
    .catch(function () {});

  document.getElementById('footer-year').textContent = new Date().getFullYear();

  // Vult {jaar}/{leeftijd}-tokens in de rauwe (Nederlandse) HTML-tekst in,
  // ook als setLang() hieronder wordt overgeslagen (nl-standaardgeval).
  vulTokensInDOM();

  // Pas opgeslagen/URL-taal direct toe en update links bij eerste load
  if (currentLang !== 'nl') setLang(currentLang);
  else updateInternalLinks('nl');

  // ===== PARALLAX =====
  const heroBg = document.getElementById('hero-bg');
  window.addEventListener('scroll', function() {
    const scrollY = window.scrollY;
    if (scrollY < window.innerHeight * 1.2) heroBg.style.transform = `translateY(${scrollY * 0.5}px)`;
  }, { passive: true });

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
  function renderBetaalsamenvatting() {
    const el = document.getElementById('bd-contributie-samenvatting');
    if (!el || !ontvangenContributie) return;
    const q = ontvangenContributie;
    const jaren = String(q.jaar) + (q.volgend_nu_te_betalen ? ' / ' + q.volgend_jaar : '');
    document.getElementById('bd-iban-ref').textContent = i18n[currentLang]['iban.ref'].replace('{betaaljaren}', jaren);
    if (window.RC045PaymentConfirmation?.render(el, q, currentLang)) return;
    el.hidden = false;
    el.replaceChildren();
    contributieRegels(ontvangenContributie).forEach((regel,i) => {
      const rij = document.createElement(i === 3 ? 'strong' : 'div');
      rij.textContent = regel;
      el.appendChild(rij);
    });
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

  form.addEventListener('submit', async function(e) {
    e.preventDefault();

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
      firstErrorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
      firstErrorEl.focus();
      return;
    }

    // Email + mobiel: minimaal één verplicht, en als ingevuld moet het geldig zijn
    const email = document.getElementById('email').value.trim();
    const mobielInput = document.getElementById('mobiel').value.trim();
    const mobielCijfers = mobielInput.replace(/[\s\-()]/g, '');

    if (!email && !mobielInput) {
      contactWarning.style.display = 'block';
      document.getElementById('email').scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      emailWarning.style.display = 'block';
      setInputError('email', true);
      document.getElementById('email').scrollIntoView({ behavior: 'smooth', block: 'center' });
      document.getElementById('email').focus();
      return;
    }
    setInputError('email', false);

    if (mobielInput && (!/^\d+$/.test(mobielCijfers) || mobielCijfers.length < 9)) {
      mobielWarning.style.display = 'block';
      setInputError('mobiel', true);
      document.getElementById('mobiel').scrollIntoView({ behavior: 'smooth', block: 'center' });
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
      akkoordWarning.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // Verzenden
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
      ontvangenContributie = q;
      renderBetaalsamenvatting();
      const res = await fetch(form.action, {
        method: 'POST',
        body: gegevens,
        headers: { 'Accept': 'application/json' }
      });
      if (res.ok) {
        // Alleen na een geslaagde aanmelding; geen persoonsgegevens of URL-parameters.
        window.RC045PaymentConfirmation?.save(q);
        var tt = i18n[currentLang] || i18n.nl;
        // Knop blijft uitgeschakeld staan, zodat er niet twee keer wordt verzonden.
        btn.setAttribute('data-i18n', 'form.sent');
        btn.textContent = tt['form.sent'];
        btn.disabled = true;
        // Bevestiging blijft ook in de pagina staan nadat de overlay is gesloten.
        formSuccess.style.display = 'block';
        // Voorheen telde GoatCounter de weergave van bedankt.html als aanmelding.
        // De overlay is geen paginaweergave, dus die telling gebeurt nu hier.
        if (window.goatcounter && typeof window.goatcounter.count === 'function') {
          window.goatcounter.count({ path: 'aanmelding-verzonden', title: 'Aanmelding verzonden', event: true });
        }
        openBedankt();
      } else {
        throw new Error();
      }
    } catch {
      const fout = formError.querySelector('span');
      if (fout) {
        const berichten = {nl:'Je aanmelding is opgeslagen, maar de e-mail aan het bestuur kon niet worden verzonden. Probeer opnieuw of mail bestuur@rc045.nl.',en:'Your registration was saved, but the email to the board could not be sent. Please retry or email bestuur@rc045.nl.',de:'Deine Anmeldung wurde gespeichert, aber die E-Mail an den Vorstand konnte nicht gesendet werden. Bitte erneut versuchen oder an bestuur@rc045.nl schreiben.'};
        fout.textContent = opgeslagen ? (berichten[currentLang] || berichten.nl) : (i18n[currentLang] || i18n.nl)['warn.error'];
      }
      formError.style.display = 'block';
      btn.textContent = (i18n[currentLang] || i18n.nl)['form.submit'];
      btn.disabled = false;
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

  // ===== BEDANKT-OVERLAY =====
  // Een laag binnen de pagina, geen apart venster: popupblokkers grijpen hier
  // niet in. Valt terug op bedankt.html als de overlay om wat voor reden dan
  // ook niet in de pagina staat.
  var bedanktModal = document.getElementById('bedankt-modal');
  var bedanktVorigeFocus = null;

  function openBedankt() {
    if (!bedanktModal) { window.location.href = 'bedankt.html' + (currentLang === 'nl' ? '' : '?lang=' + encodeURIComponent(currentLang)); return; }
    bedanktVorigeFocus = document.activeElement;
    bedanktModal.classList.add('open');
    document.body.style.overflow = 'hidden'; // achtergrond niet mee laten scrollen
    var sluit = document.getElementById('bedankt-close');
    if (sluit) sluit.focus();
    document.addEventListener('keydown', bedanktToetsen);
  }

  function sluitBedankt() {
    if (!bedanktModal) return;
    bedanktModal.classList.remove('open');
    document.body.style.overflow = '';
    document.removeEventListener('keydown', bedanktToetsen);
    if (bedanktVorigeFocus && typeof bedanktVorigeFocus.focus === 'function') bedanktVorigeFocus.focus();
  }

  function bedanktToetsen(e) {
    if (e.key === 'Escape') { sluitBedankt(); return; }
    if (e.key !== 'Tab') return;
    // Focus binnen de overlay houden zolang die openstaat
    var velden = bedanktModal.querySelectorAll('button, a[href]');
    if (!velden.length) return;
    var eerste = velden[0];
    var laatste = velden[velden.length - 1];
    if (e.shiftKey && document.activeElement === eerste) { e.preventDefault(); laatste.focus(); }
    else if (!e.shiftKey && document.activeElement === laatste) { e.preventDefault(); eerste.focus(); }
  }

  if (bedanktModal) {
    document.getElementById('bedankt-close').addEventListener('click', sluitBedankt);
    // Klik naast de kaart sluit de overlay
    bedanktModal.addEventListener('click', function(e) { if (e.target === bedanktModal) sluitBedankt(); });
  }

  // ===== IBAN KOPIEER KNOP (formulier en overlay) =====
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
      navigator.clipboard.writeText(ibanGeformatteerd).then(gelukt).catch(function() {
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
