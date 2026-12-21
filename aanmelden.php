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
        async src="https://gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>

<button class="back-to-top" id="backToTop" aria-label="Terug naar boven">↑</button>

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
          <input type="text" id="voornaam" name="voornaam" autocomplete="given-name" aria-required="true" aria-describedby="voornaam-error">
          <div class="field-error" id="voornaam-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'voornaam-error') ?></div>
        </div>
        <div class="form-group">
          <label for="achternaam"><span data-i18n="form.lastname"><?= rc045I18nText('form.lastname', 'Achternaam', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="achternaam" name="achternaam" autocomplete="family-name" aria-required="true" aria-describedby="achternaam-error">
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
          <input type="text" id="straat" name="straat" autocomplete="address-line1" aria-required="true" aria-describedby="straat-error">
          <div class="field-error" id="straat-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'straat-error') ?></div>
        </div>
        <div class="form-group">
          <label for="huisnummer"><span data-i18n="form.number"><?= rc045I18nText('form.number', 'Huisnummer', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="huisnummer" name="huisnummer" aria-required="true" aria-describedby="huisnummer-error">
          <div class="field-error" id="huisnummer-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'huisnummer-error') ?></div>
        </div>
        <div class="form-group">
          <label for="postcode"><span data-i18n="form.postcode"><?= rc045I18nText('form.postcode', 'Postcode', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="postcode" name="postcode" autocomplete="postal-code" aria-required="true" aria-describedby="postcode-error">
          <div class="field-error" id="postcode-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'postcode-error') ?></div>
        </div>
        <div class="form-group">
          <label for="stad"><span data-i18n="form.city"><?= rc045I18nText('form.city', 'Woonplaats', '') ?></span> <span class="req">*</span></label>
          <input type="text" id="stad" name="stad" autocomplete="address-level2" aria-required="true" aria-describedby="stad-error">
          <div class="field-error" id="stad-error" data-i18n="err.required"><?= rc045I18nText('err.required', 'Dit veld is verplicht', 'stad-error') ?></div>
        </div>
        <div class="form-group full">
          <label for="land"><span data-i18n="form.country"><?= rc045I18nText('form.country', 'Land', '') ?></span> <span class="req">*</span></label>
          <select id="land" name="land" autocomplete="country-name" aria-required="true">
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
          <input type="email" id="email" name="email" autocomplete="email" aria-describedby="email-warning contact-warning">
          <div class="melding warning" id="email-warning" role="alert"><span data-i18n="warn.email"><?= rc045I18nText('warn.email', '⚠️ Vul een geldig e-mailadres in (bijv. naam@voorbeeld.nl)', '') ?></span></div>
        </div>
        <div class="form-group full">
          <label for="mobiel"><span data-i18n="form.mobile"><?= rc045I18nText('form.mobile', 'Mobiel nummer', '') ?></span></label>
          <div class="phone-row">
            <select id="landcode" name="landcode" aria-label="Landcode / Country code / Ländervorwahl" autocomplete="tel-country-code">
              <option value="+31">🇳🇱 +31</option>
              <option value="+32">🇧🇪 +32</option>
              <option value="+49">🇩🇪 +49</option>
            </select>
            <input type="tel" id="mobiel" name="_mobiel_input" autocomplete="tel-national" aria-describedby="mobiel-warning contact-warning">
            <input type="hidden" id="mobiel-combined" name="mobiel">
          </div>
          <div class="melding warning" id="mobiel-warning" role="alert"><span data-i18n="warn.mobile"><?= rc045I18nText('warn.mobile', '⚠️ Vul een geldig mobiel nummer in (minimaal 9 cijfers)', '') ?></span></div>
        </div>
        <div class="form-group full">
          <div class="melding warning" id="contact-warning" role="alert"><span data-i18n="warn.contact"><?= rc045I18nText('warn.contact', '⚠️ We hebben een e-mailadres of mobiel nummer van je nodig om contact op te nemen', '') ?></span></div>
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
        <input type="checkbox" id="akkoord-reglement" name="akkoord_reglement" value="ja" aria-required="true" aria-describedby="akkoord-warning">
        <label for="akkoord-reglement">
          <span data-i18n="form.agree1a"><?= rc045I18nText('form.agree1a', 'Ik ga akkoord met het', '') ?></span> <a href="<?= rc045I18nHref('baanreglement.html') ?>" data-i18n="form.agree1link"><?= rc045I18nText('form.agree1link', 'baanreglement', '') ?></a> <span data-i18n="form.agree1b"><?= rc045I18nText('form.agree1b', 'van RC045 en verklaar dit gelezen en begrepen te hebben.', '') ?></span> <span class="agreement-required-mark">*</span>
        </label>
      </div>
      <div class="akkoord-group akkoord-group-betaling">
        <input type="checkbox" id="akkoord-betaling" name="akkoord_betaling" value="ja" aria-required="true" aria-describedby="akkoord-warning">
        <label for="akkoord-betaling">
          <span data-i18n="form.agree2"><?= rc045I18nText('form.agree2', 'Ik ga akkoord met de contributieverplichting en zal het verschuldigde bedrag z.s.m. overmaken naar', '') ?></span> <span class="iban-copy-wrap"><strong id="am-iban-number-inline">NL51 RABO 0367 6153 63</strong><button class="iban-copy-btn" type="button" data-i18n="iban.copy"><?= rc045I18nText('iban.copy', '📋 Kopieer', '') ?></button></span> <span data-i18n="form.agree2b"><?= rc045I18nText('form.agree2b', 't.n.v. RC045, onder vermelding van mijn voor- en achternaam + "contributie RC045 {betaaljaren}".', '') ?></span> <span class="agreement-required-mark">*</span>
        </label>
      </div>

      <!-- Meldingen -->
      <div class="melding warning" id="akkoord-warning" role="alert"><span data-i18n="warn.agree"><?= rc045I18nText('warn.agree', '⚠️ Je dient akkoord te gaan met beide verklaringen om je te kunnen aanmelden.', '') ?></span></div>
      <div class="melding error" id="form-error" role="alert" tabindex="-1"><span data-i18n="warn.error"><?= rc045I18nText('warn.error', '❌ Er ging iets mis. Probeer het opnieuw of mail naar bestuur@rc045.nl', '') ?></span></div>
      <div class="melding success" id="form-success" role="status">
        <span id="am-success-title" data-i18n="success.title"><?= rc045I18nText('success.title', '✅ Aanmelding ontvangen! We nemen zo snel mogelijk contact met je op.', 'am-success-title') ?></span><br><br>
        <span class="aanmelding-success-sub"><span id="am-success-sub" data-i18n="success.sub"><?= rc045I18nText('success.sub', 'Vergeet niet de contributie over te maken via de betalingsinstructies hierboven.', 'am-success-sub') ?></span></span><br>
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
  <script type="application/json" id="rc045-i18n-data"><?= rc045I18nJson() ?></script>
<script type="application/json" id="rc045-registration-tariffs"><?php echo json_encode($tarieven, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
<script type="application/json" id="rc045-registration-faq"><?= json_encode(rekentabelFaqCorrecties(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="aanmelden-page.js?v=<?= rc045CssVersion('aanmelden-page.js') ?>"></script>

</body>
</html>
