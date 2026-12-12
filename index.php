<?php
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-css-version.php'; require_once __DIR__ . '/site-image.php';
require_once __DIR__ . '/site-contact.php';
require_once __DIR__ . '/site-content.php';
$nieuwsItems = rc045ContentRead('nieuws');
$agendaItems = rc045ContentRead('agenda');
$homeContent = [];
foreach (['nl','en','de'] as $l) $homeContent[$l] = ['nieuws'=>rc045ContentCards('nieuws',$nieuwsItems,$l),'agenda'=>rc045ContentCards('agenda',$agendaItems,$l)];
$contact = rc045ContactLees();
$actueelPad = __DIR__ . '/data/actueel.json';
$actueel = is_readable($actueelPad) ? json_decode((string) @file_get_contents($actueelPad), true) : null;
$actueelTekst = is_string($actueel['text'] ?? null) ? trim($actueel['text']) : '';
$uren = $contact['openingstijden'];
$urenBijgewerkt = $contact['openingstijden_bijgewerkt'] ?? '';
require_once __DIR__ . '/paneel-hulp.php';
$tarief = rekentabelLees();
$tariefJaar = (int) $tarief['jaar'];
// Vanaf december tonen we het vastgestelde tarief voor het volgende jaar.
$kaartTariefJaar = rekentabelPresentatieJaar($tarief);
?><!DOCTYPE html>
<html lang="<?php echo rc045Taal(); ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php rc045SeoHead('index'); ?>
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
  <link rel="preload" href="fonts/InterVariable.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=index&amp;v=<?= rc045CssVersion('page-styles/index.css') ?>">
  <script type="application/ld+json" id="structured-data">
  {
    "@context": "https://schema.org",
    "@type": "SportsClub",
    "name": "RC045 – Bashers of the South",
    "alternateName": "RC045",
    "description": "Een gezellige vereniging in Zuid-Limburg voor liefhebbers van elektrisch aangedreven, radiografisch bestuurbare auto's. Voor beginners en ervaren hobbyisten, jong en oud.",
    "url": "https://rc045.nl",
    "logo": "https://rc045.nl/rc045-logo.png",
    "image": "https://rc045.nl/rc045-logo.png",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Wijngaardsberg 26",
      "postalCode": "6464 EZ",
      "addressLocality": "Eygelshoven",
      "addressRegion": "Limburg",
      "addressCountry": "NL"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": 50.889462,
      "longitude": 6.071899
    },
    "openingHoursSpecification": <?php echo json_encode(rc045OpeningstijdenSchema($contact), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
    "sameAs": [
      "https://www.facebook.com/rc045/"
    ],
    "email": "bestuur@rc045.nl"
  }
  </script>
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>

<!-- ===== LIGHTBOX ===== -->
<dialog class="lightbox" id="lightbox" aria-label="Foto bekijken">
  <button type="button" class="lightbox-close" id="lightbox-close" aria-label="Sluiten" autofocus>×</button>
  <img alt="" id="lightbox-img">
</dialog>

<!-- ===== TERUG NAAR BOVEN ===== -->
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'auto'})" aria-label="Terug naar boven">↑</button>

<!-- ===== NAVIGATION ===== -->
<?php $rc045NavPage = 'index'; require __DIR__ . '/site-nav.php'; ?>

<main id="main-content" tabindex="-1">
<!-- ===== MEDEDELING (inhoud komt uit data/actueel.json, bijwerken via beheer.php) ===== -->
<div class="announce-bar" id="announce-bar"<?= $actueelTekst === '' ? ' style="display:none;"' : '' ?>>
  <span class="announce-bar-icon" aria-hidden="true">📣</span>
  <span id="announce-text"><?= rc045I18nEscape($actueelTekst) ?></span>
</div>



<!-- ===== HERO ===== -->
<section class="hero">
  <div class="hero-bg" id="hero-bg"></div>
  <div class="hero-gradient"></div>
  <img width="400" height="423" src="rc045-logo.png" alt="" aria-hidden="true" class="hero-watermark">
  <div class="hero-content">
    <img width="400" height="423" src="rc045-logo.png" alt="RC045" class="hero-logo" fetchpriority="high" decoding="async">
    <h1>RC045<br><span>BASHERS OF THE SOUTH</span></h1>
    <p id="hp-hero-intro" data-i18n="hero.intro"><?= rc045I18nText('hero.intro', 'Wij zijn een gezellige vereniging uit het zuiden van Limburg voor liefhebbers van elektrisch aangedreven, radiografisch bestuurbare auto\'s. Voor beginners én ervaren hobbyisten. Jong én oud.', 'hp-hero-intro') ?></p>
    <div class="hero-buttons">
      <a href="<?= rc045I18nHref('aanmelden.html') ?>" class="btn btn-primary" id="hp-hero-btn-member" data-i18n="hero.btn.member"><?= rc045I18nText('hero.btn.member', 'Lid worden!', 'hp-hero-btn-member') ?></a>
      <a href="#over-ons" class="btn btn-outline" id="hp-hero-btn-more" data-i18n="hero.btn.more"><?= rc045I18nText('hero.btn.more', 'Meer over ons', 'hp-hero-btn-more') ?></a>
    </div>
  </div>
</section>

<!-- ===== INFO BAR ===== -->
<div class="info-bar">
  <div class="info-bar-inner">
    <a href="#hp-hours-title" class="info-item info-item-hours" aria-labelledby="hp-info-hours">
      <span class="info-icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
      </span>
      <div class="info-content">
        <div class="info-hours-heading">
          <div class="info-label" id="hp-info-hours" data-i18n="info.hours"><?= rc045I18nText('info.hours', 'Openingstijden', 'hp-info-hours') ?></div>
          <div id="status-indicator" data-baanstatus class="status-animo" role="status" aria-live="polite"></div>
        </div>
        <div class="info-days">
          <div class="info-value" id="info-sat-value"><span class="hours-day-cell"><span class="hours-day-group"><span class="hours-day"><?= rc045I18nText("hours.sat", "Zaterdag") ?></span><?= rc045TijdblokkenDatumHtml($uren['zaterdag'], 'zaterdag') ?></span></span> <span class="info-time"><?php echo rc045TijdblokkenHtml($uren['zaterdag'], 'zaterdag'); ?></span></div>
          <div class="info-value" id="info-sun-value"><span class="hours-day-cell"><span class="hours-day-group"><span class="hours-day"><?= rc045I18nText("hours.sun", "Zondag") ?></span><?= rc045TijdblokkenDatumHtml($uren['zondag'], 'zondag') ?></span></span> <span class="info-time"><?php echo rc045TijdblokkenHtml($uren['zondag'], 'zondag'); ?></span></div>
        </div>
        <div class="info-hours-note" id="info-hours-note" data-hours-updated<?= $urenBijgewerkt === '' ? ' hidden' : '' ?>>
          <span data-i18n="hours.updated"><?= rc045I18nText('hours.updated', 'laatst bijgewerkt', '') ?></span> <span data-hours-updated-value><?= htmlspecialchars($urenBijgewerkt) ?></span>
        </div>
        <div class="info-closed-note is-animo info-weekend-unknown" id="info-weekend-unknown" role="status"></div>
      </div>
      <svg class="info-action-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
    </a>
    <a href="#locatie" class="info-item info-item-location info-location-link" aria-labelledby="hp-info-location info-adres-straat info-adres-plaats">
      <span class="info-icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
      </span>
      <div class="info-content">
        <div class="info-label" id="hp-info-location" data-i18n="info.location"><?= rc045I18nText('info.location', 'Locatie', 'hp-info-location') ?></div>
        <div class="info-value info-address" id="info-adres-straat">Wijngaardsberg 26</div>
        <div class="info-address-place" id="info-adres-plaats">Kerkrade (Eygelshoven)</div>
      </div>
      <svg class="info-action-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 19-9-9 19-2-8-8-2z"/></svg>
    </a>
  </div>
</div>

<!-- ===== NIEUWS ===== -->
<section class="section nieuws" id="nieuws"<?= $nieuwsItems ? '' : ' style="display:none;"' ?>>
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" id="hp-nieuws-title" data-i18n="nieuws.title"><?= rc045I18nText('nieuws.title', 'Nieuws', 'hp-nieuws-title') ?></h2>
      <p class="section-sub" id="hp-nieuws-sub" data-i18n="nieuws.sub"><?= rc045I18nText('nieuws.sub', 'Het laatste nieuws van RC045.', 'hp-nieuws-sub') ?></p>
    </div>
    <div class="nieuws-grid" id="nieuws-grid">
      <?= $homeContent[rc045Taal()]['nieuws'] ?>
    </div>
  </div>
</section>

<!-- ===== OVER ONS ===== -->
<section class="section about" id="over-ons">
  <div class="container">
    <div class="about-grid">
      <div class="about-images">
        <button type="button" class="about-img-main lightbox-trigger" aria-haspopup="dialog"><img width="2048" height="1152" src="images/crawlergroep.jpg"<?= rc045ResponsiveImageAttrs('images/crawlergroep.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 leden hun crawlers op een rij"  loading="lazy" decoding="async"></button>
        <button type="button" class="about-img-secondary lightbox-trigger" aria-haspopup="dialog"><img width="1024" height="768" src="images/basherbaaneersteaanleglucht.jpg"<?= rc045ResponsiveImageAttrs('images/basherbaaneersteaanleglucht.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="Luchtfoto van de RC045 baan"  loading="lazy" decoding="async"></button>
      </div>
      <div>
        <div class="section-label" id="hp-about-label" data-i18n="about.label"><?= rc045I18nText('about.label', 'Wie zijn wij', 'hp-about-label') ?></div>
        <h2 class="section-title" id="hp-about-title" data-i18n="about.title"><?= rc045I18nText('about.title', 'Dé RC-vereniging van Zuid-Limburg', 'hp-about-title') ?></h2>
        <p id="hp-about-p1" data-i18n="about.p1"><?= rc045I18nText('about.p1', 'RC045 is een actieve vereniging voor liefhebbers van radiografisch bestuurbare auto\'s. We rijden met elektrische RC-auto\'s in alle schalen. Of je nu net begint of al jaren rijdt: bij ons ben je welkom.', 'hp-about-p1') ?></p>
        <p id="hp-about-p2" data-i18n="about.p2"><?= rc045I18nText('about.p2', 'We beschikken over een eigen baan in Eygelshoven, op het terrein van Kok Lexmond. Naast de basher baan hebben we ook een enorm crawler-parcours en een jump-track.', 'hp-about-p2') ?></p>
        <div class="about-features">
          <div class="feature-card">
            <div class="feature-card-icon">⚡</div>
            <h4 id="hp-feat1-title" data-i18n="feat1.title"><?= rc045I18nText('feat1.title', 'Alleen elektrisch', 'hp-feat1-title') ?></h4>
            <p id="hp-feat1-text" data-i18n="feat1.text"><?= rc045I18nText('feat1.text', 'Nitro en benzine zijn niet toegestaan. Alle elektrische auto\'s zijn welkom!', 'hp-feat1-text') ?></p>
          </div>
          <div class="feature-card">
            <div class="feature-card-icon">🏔️</div>
            <h4 id="hp-feat2-title" data-i18n="feat2.title"><?= rc045I18nText('feat2.title', 'Crawler-baan', 'hp-feat2-title') ?></h4>
            <p id="hp-feat2-text" data-i18n="feat2.text"><?= rc045I18nText('feat2.text', 'Speciaal terrein voor crawlers en uitdagende obstakels, we breiden ons parcours regelmatig uit.', 'hp-feat2-text') ?></p>
          </div>
          <div class="feature-card">
            <div class="feature-card-icon">🚀</div>
            <h4 id="hp-feat3-title" data-i18n="feat3.title"><?= rc045I18nText('feat3.title', 'Jump-track', 'hp-feat3-title') ?></h4>
            <p id="hp-feat3-text" data-i18n="feat3.text"><?= rc045I18nText('feat3.text', 'Volle gas over de schans! Voor wie van actie houdt.', 'hp-feat3-text') ?></p>
          </div>
          <div class="feature-card">
            <div class="feature-card-icon">👨‍👩‍👧</div>
            <h4 id="hp-feat4-title" data-i18n="feat4.title"><?= rc045I18nText('feat4.title', 'Voor iedereen', 'hp-feat4-title') ?></h4>
            <p id="hp-feat4-text" data-i18n="feat4.text"><?= rc045I18nText('feat4.text', 'Vanaf 4 jaar is iedereen welkom!', 'hp-feat4-text') ?></p>
          </div>
        </div>
        <a href="<?= rc045I18nHref('ontstaan.html') ?>" class="about-story-link" id="hp-about-storylink" data-i18n="about.storylink"><?= rc045I18nText('about.storylink', 'Lees het ontstaansverhaal →', 'hp-about-storylink') ?></a>
        <a href="<?= rc045I18nHref('media.html') ?>" class="about-story-link" id="hp-about-medialink" data-i18n="about.medialink"><?= rc045I18nText('about.medialink', 'RC045 in de media →', 'hp-about-medialink') ?></a>
      </div>
    </div>
    <div class="about-photos-title" id="hp-about-photos-title" data-i18n="about.photos.title"><?= rc045I18nText('about.photos.title', 'Crawlerparcours', 'hp-about-photos-title') ?></div>
    <div class="about-photos-grid">
      <button type="button" class="about-photo-wrap lightbox-trigger" aria-haspopup="dialog">
        <img width="1160" height="2048" src="images/crawlercollage.jpg"<?= rc045ResponsiveImageAttrs('images/crawlercollage.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 crawler collage" class="about-photo" loading="lazy" decoding="async">
      </button>
      <button type="button" class="about-photo-wrap lightbox-trigger" aria-haspopup="dialog">
        <img width="1206" height="1171" src="images/crawlercollage2.jpg"<?= rc045ResponsiveImageAttrs('images/crawlercollage2.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 crawler collage" class="about-photo" loading="lazy" decoding="async">
      </button>
      <button type="button" class="about-photo-wrap lightbox-trigger" aria-haspopup="dialog">
        <img width="1206" height="1191" src="images/crawlercollage3.jpg"<?= rc045ResponsiveImageAttrs('images/crawlercollage3.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 crawler collage" class="about-photo" loading="lazy" decoding="async">
      </button>
      <button type="button" class="about-photo-wrap lightbox-trigger" aria-haspopup="dialog">
        <img width="1206" height="1204" src="images/crawlercollage4.jpg"<?= rc045ResponsiveImageAttrs('images/crawlercollage4.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 crawler collage" class="about-photo" loading="lazy" decoding="async">
      </button>
    </div>
  </div>
</section>

<!-- ===== LIDMAATSCHAP & GASTRIJDEN ===== -->
<section class="section pricing" id="lidmaatschap">
  <div class="container">
    <div class="section-header center">
      <h2 class="section-title" id="hp-pricing-title" data-i18n="pricing.title"><?= rc045I18nText('pricing.title', 'Lid worden of een keer komen kijken?', 'hp-pricing-title') ?></h2>
      <p class="section-sub" id="hp-pricing-sub" data-i18n="pricing.sub"><?= rc045I18nText('pricing.sub', 'Je kunt altijd eerst als gast komen rijden om te ervaren of het iets voor jou is. Daarna kun je eventueel lid worden en volop genieten van onze banen.', 'hp-pricing-sub') ?></p>
    </div>
    <div class="pricing-panel" aria-labelledby="hp-pricing-title">
      <table class="pricing-comparison" aria-labelledby="hp-pricing-title">
        <thead><tr>
          <th scope="col" class="pricing-guest">
            <h3 id="hp-guest-title" data-i18n="guest.title"><?= rc045I18nText('guest.title', 'Kom eens gastrijden!', 'hp-guest-title') ?></h3>
          </th>
          <th scope="col" class="pricing-member">
            <h3 id="hp-member-title" data-i18n="member.title"><?= rc045I18nText('member.title', 'Word lid van RC045', 'hp-member-title') ?></h3>
          </th>
        </tr></thead>
        <tbody>
          <tr class="pricing-rate-row">
            <td><span class="pricing-age" id="hp-guest-adult" data-i18n="guest.adult"><?= rc045I18nText('guest.adult', 'Volwassene (16+)', 'hp-guest-adult') ?></span><strong class="pricing-amount">€10</strong></td>
            <td class="pricing-member"><span class="pricing-age" id="hp-member-senior" data-i18n="member.senior"><?= rc045I18nText('member.senior', 'Lid (16+)', 'hp-member-senior') ?></span><strong class="pricing-amount" id="prijs-senior"><?php echo euro(rekentabelJaarbedrag($tarief, false, $kaartTariefJaar)); ?></strong><span class="pricing-price-unit" data-i18n="pricing.year"><?= rc045I18nText('pricing.year', 'per jaar', '') ?></span></td>
          </tr>
          <tr class="pricing-rate-row">
            <td><span class="pricing-age" id="hp-guest-youth" data-i18n="guest.youth"><?= rc045I18nText('guest.youth', 'Jeugd (t/m 15 jaar)', 'hp-guest-youth') ?></span><strong class="pricing-amount">€5</strong></td>
            <td class="pricing-member"><span class="pricing-age" id="hp-member-youth" data-i18n="member.youth"><?= rc045I18nText('member.youth', 'Jeugdlid (t/m 15 jaar)', 'hp-member-youth') ?></span><strong class="pricing-amount" id="prijs-jeugd"><?php echo euro(rekentabelJaarbedrag($tarief, true, $kaartTariefJaar)); ?></strong><span class="pricing-price-unit" data-i18n="pricing.year"><?= rc045I18nText('pricing.year', 'per jaar', '') ?></span></td>
          </tr>
          <tr class="pricing-extra-row">
            <td><span class="pricing-extra-icon" aria-hidden="true">%</span><span id="hp-guest-group" data-i18n="guest.group"><?= rc045I18nText('guest.group', 'Groepen krijgen korting!', 'hp-guest-group') ?></span></td>
            <td class="pricing-member"><span id="hp-member-fee" data-i18n="member.fee"><?= rc045I18nText('member.fee', 'Eenmalige inschrijfkosten', 'hp-member-fee') ?></span><strong class="pricing-extra-amount" id="prijs-inschrijf"><?php echo euro($tarief['inschrijfkosten']); ?></strong></td>
          </tr>
        </tbody>
      </table>
      <div class="pricing-details">
        <div class="pricing-details-item">
          <h4 data-i18n="pricing.visit"><?= rc045I18nText('pricing.visit', 'Een dag kennismaken', '') ?></h4>
          <p id="hp-guest-text" data-i18n="guest.text"><?= rc045I18nText('guest.text', 'Rij een hele dag mee op onze baan zonder lidmaatschap. Check onze openingstijden en kom gewoon langs, meld je wel even bij een (bestuurs)lid als je er bent!', 'hp-guest-text') ?></p>
          <ul class="price-notes" id="hp-guest-notes"><?= rc045I18nNotes('guest_note', 'guest.notes') ?></ul>
          <a class="landing-inline-link" href="<?= rc045I18nHref('gastrijden.html') ?>" data-i18n="landing.link.gastrijden"><?= rc045I18nText('landing.link.gastrijden', 'Gastrijden') ?></a>
          <a href="#contact" class="btn pricing-guest-action" id="hp-guest-btn" data-i18n="guest.btn"><?= rc045I18nText('guest.btn', 'Stuur ons een berichtje', 'hp-guest-btn') ?></a>
        </div>
        <div class="pricing-details-item pricing-member">
          <h4 data-i18n="pricing.join"><?= rc045I18nText('pricing.join', 'Het hele jaar rijden', '') ?></h4>
          <p id="hp-member-text" data-i18n="member.text"><?= rc045I18nText('member.text', 'Onbeperkt rijden op alle banen, toegang tot de groepsapp, kennis delen met medehobbyisten en altijd iemand om je mee te helpen.', 'hp-member-text') ?></p>
          <ul class="price-notes" id="hp-member-notes"><?= rc045I18nNotes('member_note', 'member.notes') ?></ul>
          <a href="<?= rc045I18nHref('aanmelden.html') ?>" class="btn btn-primary" id="hp-member-btn" data-i18n="member.btn"><?= rc045I18nText('member.btn', 'Lid worden!', 'hp-member-btn') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== DE BAAN ===== -->
<section class="section track" id="baan">
  <div class="container">
    <div class="track-layout">
      <div>
        <div class="section-label" id="hp-track-label" data-i18n="track.label"><?= rc045I18nText('track.label', 'Onze locatie', 'hp-track-label') ?></div>
        <h2 class="section-title" id="hp-track-title" data-i18n="track.title"><?= rc045I18nText('track.title', 'De baan in Eygelshoven', 'hp-track-title') ?></h2>
        <p id="hp-track-p1" data-i18n="track.p1"><?= rc045I18nText('track.p1', 'Ons terrein bevindt zich op het perceel van Kok Lexmond in Eygelshoven (Kerkrade). We beschikken over meerdere banen: een race-circuit, een crawler-parcours, en een jump-track voor de echte thrill-seekers.', 'hp-track-p1') ?></p>
        <p id="hp-track-p2" data-i18n="track.p2"><?= rc045I18nText('track.p2', 'Volg bij aankomst de pijlen met het RC045-logo en je ziet ons vanzelf. Er is voldoende gratis parkeergelegenheid.', 'hp-track-p2') ?></p>
        <p id="hp-track-region" data-i18n="track.region"><?= rc045I18nText('track.region', rc045I18nDictionaries()['index']['nl']['track.region'], 'hp-track-region') ?></p>
        <ul class="track-feature-list">
          <li class="track-detail-row"><span aria-hidden="true">✓</span><div><a href="<?= rc045I18nHref('basherbaan.html') ?>" class="landing-inline-link"><span id="hp-track-f1" data-i18n="track.f1"><?= rc045I18nText('track.f1', 'Race-circuit voor buggy\'s, truggies en meer', 'hp-track-f1') ?></span></a><p class="track-detail-copy" id="hp-track-detail-1" data-i18n="track.detail.1"><?= rc045I18nText('track.detail.1', rc045I18nDictionaries()['index']['nl']['track.detail.1'], 'hp-track-detail-1') ?></p></div></li>
          <li class="track-detail-row"><span aria-hidden="true">✓</span><div><a href="<?= rc045I18nHref('crawlerbaan.html') ?>" class="landing-inline-link"><span id="hp-track-f2" data-i18n="track.f2"><?= rc045I18nText('track.f2', 'Off-road crawler-parcours', 'hp-track-f2') ?></span></a><p class="track-detail-copy" id="hp-track-detail-2" data-i18n="track.detail.2"><?= rc045I18nText('track.detail.2', rc045I18nDictionaries()['index']['nl']['track.detail.2'], 'hp-track-detail-2') ?></p></div></li>
          <li class="track-detail-row"><span aria-hidden="true">✓</span><div><a href="<?= rc045I18nHref('jump-track.html') ?>" class="landing-inline-link"><span id="hp-track-f3" data-i18n="track.f3"><?= rc045I18nText('track.f3', 'Jump-track met schans', 'hp-track-f3') ?></span></a><p class="track-detail-copy" id="hp-track-detail-3" data-i18n="track.detail.3"><?= rc045I18nText('track.detail.3', rc045I18nDictionaries()['index']['nl']['track.detail.3'], 'hp-track-detail-3') ?></p></div></li>
          <li ><span >✓</span><span id="hp-track-f4" data-i18n="track.f4"><?= rc045I18nText('track.f4', 'Kantine & werkruimte aanwezig', 'hp-track-f4') ?></span></li>
          <li ><span >✓</span><span id="hp-track-f5" data-i18n="track.f5"><?= rc045I18nText('track.f5', 'Voldoende parkeerruimte', 'hp-track-f5') ?></span></li>
        </ul>
      </div>
      <div>
        <div class="track-grid">
          <button type="button" class="track-photo-wrap tall lightbox-trigger" aria-haspopup="dialog">
            <img width="1920" height="1080" src="images/crawlergroen.jpg"<?= rc045ResponsiveImageAttrs('images/crawlergroen.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 crawler in actie op het parcours" class="track-photo" loading="lazy" decoding="async">
          </button>
          <button type="button" class="track-photo-wrap lightbox-trigger" aria-haspopup="dialog">
            <img width="1536" height="2048" src="images/crawlerblauw.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerblauw.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 Ford crawler op het podium" class="track-photo" loading="lazy" decoding="async">
          </button>
          <button type="button" class="track-photo-wrap lightbox-trigger" aria-haspopup="dialog">
            <img width="1500" height="844" src="images/crawlerobstakel.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerobstakel.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 Bronco crawler op het obstakelparcours" class="track-photo" loading="lazy" decoding="async">
          </button>
        </div>
        <div class="track-grid">
          <button type="button" class="track-photo-wrap tall lightbox-trigger" aria-haspopup="dialog">
            <img width="2048" height="2048" src="images/basherjump.jpg"<?= rc045ResponsiveImageAttrs('images/basherjump.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 auto over de jump" class="track-photo" loading="lazy" decoding="async">
          </button>
          <button type="button" class="track-photo-wrap lightbox-trigger" aria-haspopup="dialog">
            <img width="2048" height="2048" src="images/basherbocht2.jpg"<?= rc045ResponsiveImageAttrs('images/basherbocht2.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 auto in de bocht" class="track-photo" loading="lazy" decoding="async">
          </button>
          <button type="button" class="track-photo-wrap lightbox-trigger" aria-haspopup="dialog">
            <img width="2048" height="1151" src="images/basherjumpen.jpg"<?= rc045ResponsiveImageAttrs('images/basherjumpen.jpg', '(max-width: 700px) 100vw, 33vw') ?> alt="RC045 auto's springen over de jump" class="track-photo" loading="lazy" decoding="async">
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOTOSTROOK CAROUSEL ===== -->
<section class="photo-strip">
  <div class="carousel" id="photo-carousel">
    <div class="carousel-slide active">
      <div class="carousel-slide-bg" data-bg="images/crawlerbrug.jpg"></div>
      <img width="2048" height="1365" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlerbrug.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerbrug.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 Defender crawler op de touwbrug" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlervlag.jpg"></div>
      <img width="2048" height="1365" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlervlag.jpg"<?= rc045ResponsiveImageAttrs('images/crawlervlag.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawler met vlag" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlerduo.jpg"></div>
      <img width="2048" height="1536" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlerduo.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerduo.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawlers samen" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlervijver.jpg"></div>
      <img width="1200" height="1600" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlervijver.jpg"<?= rc045ResponsiveImageAttrs('images/crawlervijver.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawler bij de vijver" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/basherbocht.jpg"></div>
      <img width="2048" height="2048" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/basherbocht.jpg"<?= rc045ResponsiveImageAttrs('images/basherbocht.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 baan, de bocht" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlerblauw2.jpg"></div>
      <img width="1825" height="1258" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlerblauw2.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerblauw2.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawler in actie" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlercamel.jpg"></div>
      <img width="1206" height="1599" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlercamel.jpg"<?= rc045ResponsiveImageAttrs('images/crawlercamel.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawler op het parcours" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlerfile.jpg"></div>
      <img width="2048" height="1536" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlerfile.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerfile.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawlers op een rij" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlergrijs.jpg"></div>
      <img width="1141" height="1557" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlergrijs.jpg"<?= rc045ResponsiveImageAttrs('images/crawlergrijs.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 grijze crawler" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlergroep2.jpg"></div>
      <img width="2048" height="1170" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlergroep2.jpg"<?= rc045ResponsiveImageAttrs('images/crawlergroep2.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 leden bij elkaar met hun crawlers" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlerheuvel.jpg"></div>
      <img width="2048" height="1152" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlerheuvel.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerheuvel.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawler op de heuvel" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlerjeep.jpg"></div>
      <img width="1206" height="898" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlerjeep.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerjeep.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawler jeep" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlerrood.jpg"></div>
      <img width="2048" height="2048" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlerrood.jpg"<?= rc045ResponsiveImageAttrs('images/crawlerrood.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 rode crawler" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlersamen.jpg"></div>
      <img width="1206" height="1593" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlersamen.jpg"<?= rc045ResponsiveImageAttrs('images/crawlersamen.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 leden samen met hun crawlers" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/crawlersneeuw.jpg"></div>
      <img width="923" height="2048" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/crawlersneeuw.jpg"<?= rc045ResponsiveImageAttrs('images/crawlersneeuw.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 crawler in de sneeuw" class="carousel-img" decoding="async">
    </div>
    <div class="carousel-slide">
      <div class="carousel-slide-bg" data-bg="images/rc045kerst.jpg"></div>
      <img width="2048" height="1536" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="images/rc045kerst.jpg"<?= rc045ResponsiveImageAttrs('images/rc045kerst.jpg', '(max-width: 760px) 100vw, 50vw') ?> alt="RC045 kerstsfeer" class="carousel-img" decoding="async">
    </div>
    <button type="button" class="carousel-arrow carousel-prev" aria-label="Vorige foto">‹</button>
    <button type="button" class="carousel-arrow carousel-next" aria-label="Volgende foto">›</button>
    <button type="button" class="carousel-toggle" data-paused="false" aria-label="Diavoorstelling pauzeren">Ⅱ</button>
    <div class="carousel-dots">
      <button type="button" class="carousel-dot active" aria-current="true" data-index="0" aria-label="Foto 1"></button>
      <button type="button" class="carousel-dot" data-index="1" aria-label="Foto 2"></button>
      <button type="button" class="carousel-dot" data-index="2" aria-label="Foto 3"></button>
      <button type="button" class="carousel-dot" data-index="3" aria-label="Foto 4"></button>
      <button type="button" class="carousel-dot" data-index="4" aria-label="Foto 5"></button>
      <button type="button" class="carousel-dot" data-index="5" aria-label="Foto 6"></button>
      <button type="button" class="carousel-dot" data-index="6" aria-label="Foto 7"></button>
      <button type="button" class="carousel-dot" data-index="7" aria-label="Foto 8"></button>
      <button type="button" class="carousel-dot" data-index="8" aria-label="Foto 9"></button>
      <button type="button" class="carousel-dot" data-index="9" aria-label="Foto 10"></button>
      <button type="button" class="carousel-dot" data-index="10" aria-label="Foto 11"></button>
      <button type="button" class="carousel-dot" data-index="11" aria-label="Foto 12"></button>
      <button type="button" class="carousel-dot" data-index="12" aria-label="Foto 13"></button>
      <button type="button" class="carousel-dot" data-index="13" aria-label="Foto 14"></button>
      <button type="button" class="carousel-dot" data-index="14" aria-label="Foto 15"></button>
      <button type="button" class="carousel-dot" data-index="15" aria-label="Foto 16"></button>
      <button type="button" class="carousel-dot" data-index="16" aria-label="Foto 17"></button>
    </div>
  </div>
</section>

<!-- ===== ACTIVITEITEN ===== -->
<section class="section agenda" id="activiteiten">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" id="hp-agenda-title" data-i18n="agenda.title"><?= rc045I18nText('agenda.title', 'Agenda', 'hp-agenda-title') ?></h2>
      <p class="section-sub" id="hp-agenda-sub" data-i18n="agenda.sub"><?= rc045I18nText('agenda.sub', 'Kijk hier wat er op de planning staat bij RC045. Check onze Facebook-pagina voor de meest actuele informatie.', 'hp-agenda-sub') ?></p>
    </div>
    <div class="agenda-grid" id="agenda-grid">
      <?= $homeContent[rc045Taal()]['agenda'] ?>
    </div>
  </div>
</section>

<!-- ===== BAANREGLEMENT ===== -->
<section class="section rules">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" id="hp-rules-title" data-i18n="rules.title"><?= rc045I18nText('rules.title', 'Reglement', 'hp-rules-title') ?></h2>
      <p class="section-sub" id="hp-rules-sub" data-i18n="rules.sub"><?= rc045I18nText('rules.sub', 'We hebben duidelijke regels zodat iedereen veilig en met plezier kan rijden. Hieronder lees je de belangrijkste punten.', 'hp-rules-sub') ?></p>
    </div>
    <div class="rules-grid">
      <div class="rule-card"><div class="rule-card-num">01</div><h4 id="hp-rule1-title" data-i18n="rule1.title"><?= rc045I18nText('rule1.title', 'Alleen elektrisch', 'hp-rule1-title') ?></h4><p id="hp-rule1-text" data-i18n="rule1.text"><?= rc045I18nText('rule1.text', 'Nitro en benzine zijn niet toegestaan op ons terrein. Alleen elektrisch aangedreven voertuigen zijn welkom.', 'hp-rule1-text') ?></p></div>
      <div class="rule-card"><div class="rule-card-num">02</div><h4 id="hp-rule2-title" data-i18n="rule2.title"><?= rc045I18nText('rule2.title', 'Veiligheid baan', 'hp-rule2-title') ?></h4><p id="hp-rule2-text" data-i18n="rule2.text"><?= rc045I18nText('rule2.text', 'Alleen rijders mogen zich op het rijderspodium begeven. Kijken doe je achter het hek. De baanmeester (oranje hesje) bepaalt of er gereden mag worden.', 'hp-rule2-text') ?></p></div>
      <div class="rule-card"><div class="rule-card-num">03</div><h4 id="hp-rule3-title" data-i18n="rule3.title"><?= rc045I18nText('rule3.title', 'Gastrijders', 'hp-rule3-title') ?></h4><p id="hp-rule3-text" data-i18n="rule3.text"><?= rc045I18nText('rule3.text', 'Aanmelden bij een bestuurslid verplicht. Onder 16 jaar altijd begeleid door ouder/verzorger.', 'hp-rule3-text') ?></p></div>
      <div class="rule-card"><div class="rule-card-num">04</div><h4 id="hp-rule4-title" data-i18n="rule4.title"><?= rc045I18nText('rule4.title', 'Laden van accu\'s', 'hp-rule4-title') ?></h4><p id="hp-rule4-text" data-i18n="rule4.text"><?= rc045I18nText('rule4.text', 'Accu\'s laden we alleen buiten, bij de daarvoor bestemde laadplek te herkennen aan het laadpaal-bord. Defecte accu\'s mag je niet weggooien in onze emmers, neem ze mee naar huis en voer ze zelf af.', 'hp-rule4-text') ?></p></div>
      <div class="rule-card"><div class="rule-card-num">05</div><h4 id="hp-rule5-title" data-i18n="rule5.title"><?= rc045I18nText('rule5.title', 'Opgeruimd staat netjes', 'hp-rule5-title') ?></h4><p id="hp-rule5-text" data-i18n="rule5.text"><?= rc045I18nText('rule5.text', 'Ieder lid ruimt mee op. Afval scheiden we in de daarvoor aangewezen bakken. De kantine laten we schoon achter.', 'hp-rule5-text') ?></p></div>
      <div class="rule-card"><div class="rule-card-num">06</div><h4 id="hp-rule6-title" data-i18n="rule6.title"><?= rc045I18nText('rule6.title', 'Geen alcohol of drugs', 'hp-rule6-title') ?></h4><p id="hp-rule6-text" data-i18n="rule6.text"><?= rc045I18nText('rule6.text', 'Alcoholhoudende dranken en verdovende middelen zijn te allen tijde verboden op het gehele terrein.', 'hp-rule6-text') ?></p></div>
      <div class="rule-card"><div class="rule-card-num">07</div><h4 id="hp-rule7-title" data-i18n="rule7.title"><?= rc045I18nText('rule7.title', 'We rijden nooit op het asfalt', 'hp-rule7-title') ?></h4><p id="hp-rule7-text" data-i18n="rule7.text"><?= rc045I18nText('rule7.text', 'Het is verboden om te rijden op het asfalt. Van de kantine naar het rijderspodium rijd je stapvoets.', 'hp-rule7-text') ?></p></div>
    </div>
    <a href="<?= rc045I18nHref('baanreglement.html') ?>" class="rules-link" id="hp-rules-link" data-i18n="rules.link"><?= rc045I18nText('rules.link', 'Volledig (statutair) baanreglement lezen →', 'hp-rules-link') ?></a>
  </div>
</section>

<!-- ===== LOCATIE ===== -->
<section class="section location" id="locatie">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" id="hp-loc-title" data-i18n="loc.title"><?= rc045I18nText('loc.title', 'Hoe vind je ons?', 'hp-loc-title') ?></h2>
    </div>
    <div class="location-grid">
      <div class="location-visit">
        <div class="location-map">
          <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=6.0694%2C50.8879%2C6.0744%2C50.8909&layer=mapnik&marker=50.889462%2C6.071899" allowfullscreen loading="lazy" title="RC045 locatie"></iframe>
        </div>
        <div class="address-card">
          <div class="address-card-icon">📍</div>
          <div>
            <h4 id="hp-addr-title" data-i18n="addr.title"><?= rc045I18nText('addr.title', 'Adres', 'hp-addr-title') ?></h4>
            <p><span id="addr-straat">Wijngaardsberg 26</span><br><span id="addr-postcode-plaats">6464 EZ Eygelshoven</span><br><br><span id="hp-addr-text" data-i18n="addr.text"><?= rc045I18nText('addr.text', 'Onze baan ligt op het terrein van Kok Lexmond, bij aankomst volg je de pijlen RC045.', 'hp-addr-text') ?></span></p>
            <a href="https://www.openstreetmap.org/search?lat=50.889462&lon=6.071899&zoom=19#map=19/50.889461/6.071900" target="_blank" id="hp-addr-route" data-i18n="addr.route"><?= rc045I18nText('addr.route', 'Routebeschrijving openen →', 'hp-addr-route') ?></a>
          </div>
        </div>
      </div>
      <div class="location-details">
        <div class="opening-hours">
          <div class="info-hours-heading">
            <h3 id="hp-hours-title" data-i18n="hours.title"><?= rc045I18nText('hours.title', '🕐 Openingstijden', 'hp-hours-title') ?></h3>
            <div data-baanstatus class="status-animo"></div>
          </div>
          <p class="hours-intro-note" data-hours-updated<?= $urenBijgewerkt === '' ? ' hidden' : '' ?>><span data-i18n="hours.updated"><?= rc045I18nText('hours.updated', 'laatst bijgewerkt', '') ?></span> <span data-hours-updated-value><?= htmlspecialchars($urenBijgewerkt) ?></span></p>
          <div class="hours-weekend-note" id="hours-weekend-unknown" role="status"></div>
          <div class="actueel-hours" id="actueel-hours"<?= $actueelTekst !== '' ? ' style="display:block;"' : '' ?>>
            <strong id="hp-update-label" data-i18n="update.label"><?= rc045I18nText('update.label', '📣 Actueel:', 'hp-update-label') ?></strong> <span class="actueel-hours-text" id="actueel-hours-text"><?= rc045I18nEscape($actueelTekst) ?></span>
          </div>
          <div class="hours-table">
            <?php foreach (['wed' => 'woensdag', 'sat' => 'zaterdag', 'sun' => 'zondag'] as $key => $dag): ?>
              <div class="hours-row" id="hours-<?= $key ?>-row">
                <div class="hours-day-cell">
                  <span class="hours-day-group"><span class="hours-day" id="hp-hours-<?= $key ?>" data-i18n="hours.<?= $key ?>"><?= rc045I18nText("hours." . $key, ucfirst($dag), "hp-hours-" . $key) ?></span><?= rc045TijdblokkenDatumHtml($uren[$dag], $dag) ?></span>
                  <button type="button" class="hours-info" aria-expanded="false" aria-controls="hours-<?= $key ?>-closed" hidden><span aria-hidden="true">i</span></button>
                </div>
                <span class="hours-time" id="hours-<?= $key ?>-time"><?= rc045TijdblokkenHtml($uren[$dag], $dag) ?></span>
                <span class="hours-closed-note" id="hours-<?= $key ?>-closed" hidden></span>
              </div>
            <?php endforeach; ?>
          </div>
          <ul class="hours-note">
            <li><strong id="hp-hours-note-attention" data-i18n="hours.note.attention"><?= rc045I18nText('hours.note.attention', 'Let op:', 'hp-hours-note-attention') ?></strong> <span id="hp-hours-note-text" data-i18n="hours.note.text"><?= rc045I18nText('hours.note.text', 'We zijn de eerste zaterdag of zondag van de maand gesloten wegens onderhoud.', 'hp-hours-note-text') ?></span></li>
            <li id="hp-hours-weather" data-i18n="hours.weather"><?= rc045I18nText('hours.weather', 'Bij slecht weer kunnen we besluiten eerder te sluiten of helemaal niet open te gaan.', 'hp-hours-weather') ?></li>
          </ul>
        </div>
        <div class="weather-card">
          <div class="weather-icon-big" id="weather-icon">🌤️</div>
          <div>
            <div class="weather-label" id="hp-info-weather" data-i18n="info.weather"><?= rc045I18nText('info.weather', 'Weer in Eygelshoven', 'hp-info-weather') ?></div>
            <div class="weather-temp-big" id="weather-temp">—</div>
            <div class="weather-desc-text" id="weather-desc">Laden...</div>
            <div class="weather-details">
              <div class="weather-detail">💨 <span id="weather-wind">—</span></div>
              <div class="weather-detail">💧 <span id="weather-humid">—</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== VRAGEN VOOR BEZOEKERS ===== -->
<section class="section visit-faq" id="veelgestelde-vragen" aria-labelledby="hp-visit-title">
  <div class="container">
    <div class="visit-faq-inner">
      <div class="section-header">
        <h2 class="section-title" id="hp-visit-title" data-i18n="visit.title"><?= rc045I18nText('visit.title', rc045I18nDictionaries()['index']['nl']['visit.title'], 'hp-visit-title') ?></h2>
        <p class="section-sub" id="hp-visit-intro" data-i18n="visit.intro"><?= rc045I18nText('visit.intro', rc045I18nDictionaries()['index']['nl']['visit.intro'], 'hp-visit-intro') ?></p>
      </div>
      <div class="visit-faq-panel">
        <details class="visit-faq-item">
          <summary id="hp-visit-q1" data-i18n="visit.q1"><?= rc045I18nText('visit.q1', rc045I18nDictionaries()['index']['nl']['visit.q1'], 'hp-visit-q1') ?></summary>
          <div class="visit-faq-answer">
            <p id="hp-visit-a1" data-i18n="visit.a1"><?= rc045I18nText('visit.a1', rc045I18nDictionaries()['index']['nl']['visit.a1'], 'hp-visit-a1') ?></p>
            <a href="#hp-hours-title" data-i18n="info.hours"><?= rc045I18nText('info.hours', 'Openingstijden') ?></a>
          </div>
        </details>
        <details class="visit-faq-item">
          <summary id="hp-visit-q2" data-i18n="visit.q2"><?= rc045I18nText('visit.q2', rc045I18nDictionaries()['index']['nl']['visit.q2'], 'hp-visit-q2') ?></summary>
          <div class="visit-faq-answer">
            <p id="hp-visit-a2" data-i18n="visit.a2"><?= rc045I18nText('visit.a2', rc045I18nDictionaries()['index']['nl']['visit.a2'], 'hp-visit-a2') ?></p>
            <a href="#lidmaatschap" data-i18n="nav.membership"><?= rc045I18nText('nav.membership', 'Lidmaatschap') ?></a>
          </div>
        </details>
        <details class="visit-faq-item">
          <summary id="hp-visit-q3" data-i18n="visit.q3"><?= rc045I18nText('visit.q3', rc045I18nDictionaries()['index']['nl']['visit.q3'], 'hp-visit-q3') ?></summary>
          <div class="visit-faq-answer">
            <p id="hp-visit-a3" data-i18n="visit.a3"><?= rc045I18nText('visit.a3', rc045I18nDictionaries()['index']['nl']['visit.a3'], 'hp-visit-a3') ?></p>
            <a href="<?= rc045I18nHref('baanreglement.html') ?>" data-i18n="footer.rules"><?= rc045I18nText('footer.rules', 'Baanreglement') ?></a>
          </div>
        </details>
        <details class="visit-faq-item">
          <summary id="hp-visit-q4" data-i18n="visit.q4"><?= rc045I18nText('visit.q4', rc045I18nDictionaries()['index']['nl']['visit.q4'], 'hp-visit-q4') ?></summary>
          <div class="visit-faq-answer">
            <p id="hp-visit-a4" data-i18n="visit.a4"><?= rc045I18nText('visit.a4', rc045I18nDictionaries()['index']['nl']['visit.a4'], 'hp-visit-a4') ?></p>
            <a href="<?= rc045I18nHref('baanreglement.html') ?>" data-i18n="footer.rules"><?= rc045I18nText('footer.rules', 'Baanreglement') ?></a>
          </div>
        </details>
        <details class="visit-faq-item">
          <summary id="hp-visit-q5" data-i18n="visit.q5"><?= rc045I18nText('visit.q5', rc045I18nDictionaries()['index']['nl']['visit.q5'], 'hp-visit-q5') ?></summary>
          <div class="visit-faq-answer">
            <p id="hp-visit-a5" data-i18n="visit.a5"><?= rc045I18nText('visit.a5', rc045I18nDictionaries()['index']['nl']['visit.a5'], 'hp-visit-a5') ?></p>
            <a href="#hp-hours-title" data-i18n="info.hours"><?= rc045I18nText('info.hours', 'Openingstijden') ?></a>
          </div>
        </details>
      </div>
    </div>
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section class="section contact" id="contact">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info">
        <div class="section-label" id="hp-contact-label" data-i18n="contact.label"><?= rc045I18nText('contact.label', 'Contact', 'hp-contact-label') ?></div>
        <h2 class="section-title" id="hp-contact-title" data-i18n="contact.title"><?= rc045I18nText('contact.title', 'Heb je een vraag?', 'hp-contact-title') ?></h2>
        <p id="hp-contact-text" data-i18n="contact.text"><?= rc045I18nText('contact.text', 'Wil je meer weten over een lidmaatschap, gastrijden, eens komen kijken, of heb je gewoon een vraag? Stuur ons een bericht en we reageren zo snel mogelijk.', 'hp-contact-text') ?></p>
        <div class="contact-channels">
          <a href="mailto:bestuur@rc045.nl" class="channel" id="contact-email-link">
            <div class="channel-icon">✉️</div>
            <div>
              <div class="channel-label" data-i18n="contact.email.label"><?= rc045I18nText('contact.email.label', 'E-mail', '') ?></div>
              <div class="channel-value" id="contact-email-value">bestuur@rc045.nl</div>
            </div>
          </a>
          <a href="https://www.facebook.com/rc045/" target="_blank" class="channel" id="contact-facebook-link">
            <div class="channel-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/b/b9/2023_Facebook_icon.svg" alt="" width="28" height="28" aria-hidden="true" loading="lazy" decoding="async"></div>
            <div>
              <div class="channel-label">Facebook</div>
              <div class="channel-value" id="contact-facebook-value">facebook.com/rc045</div>
            </div>
          </a>
          <div class="channel channel-unavailable" aria-disabled="true">
            <div class="channel-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="" width="28" height="28" aria-hidden="true" loading="lazy" decoding="async"></div>
            <div>
              <div class="channel-label">Instagram</div>
              <div class="channel-value" id="hp-instagram-soon" data-i18n="instagram.soon"><?= rc045I18nText('instagram.soon', 'Binnenkort beschikbaar', 'hp-instagram-soon') ?></div>
            </div>
          </div>
        </div>
      </div>
      <form class="contact-form" action="https://formspree.io/f/xbdevlzw" method="POST" id="contact-form">
        <div class="hp-field" aria-hidden="true">
          <label for="website">Website</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>
        <div class="form-group">
          <label for="naam" id="hp-form-name" data-i18n="form.name"><?= rc045I18nText('form.name', 'Naam *', 'hp-form-name') ?></label>
          <input type="text" id="naam" name="naam" required>
        </div>
        <div class="form-group">
          <label for="email" id="hp-form-email" data-i18n="form.email"><?= rc045I18nText('form.email', 'E-mailadres', 'hp-form-email') ?></label>
          <input type="email" id="email" name="email">
        </div>
        <div id="email-warning" data-i18n="warn.email" class="melding warning" role="alert" style="display:none;"><?= rc045I18nText('warn.email', '
          ⚠️ Vul een geldig e-mailadres in (bijv. naam@voorbeeld.nl)
        ', 'email-warning') ?></div>
        <div class="form-group">
          <label for="telefoon" id="hp-form-phone" data-i18n="form.phone"><?= rc045I18nText('form.phone', 'Telefoonnummer', 'hp-form-phone') ?></label>
          <div class="contact-phone-row">
            <select id="landcode" aria-labelledby="hp-form-phone">
              <option value="+31">🇳🇱 +31</option>
              <option value="+32">🇧🇪 +32</option>
              <option value="+49">🇩🇪 +49</option>
            </select>
            <input type="tel" id="telefoon"><input type="hidden" id="telefoon-combined" name="telefoon">
          </div>
        </div>
        <div id="phone-warning" data-i18n="warn.phone" class="melding warning" role="alert" style="display:none;"><?= rc045I18nText('warn.phone', '
          ⚠️ Vul een geldig telefoonnummer in (minimaal 9 cijfers)
        ', 'phone-warning') ?></div>
        <div id="contact-warning" data-i18n="warn.contact" class="melding warning" role="alert" style="display:none;"><?= rc045I18nText('warn.contact', '
          ⚠️ We hebben een e-mailadres of telefoonnummer van je nodig om contact op te nemen.
        ', 'contact-warning') ?></div>
        <div class="form-group">
          <label for="onderwerp" id="hp-form-subject" data-i18n="form.subject"><?= rc045I18nText('form.subject', 'Onderwerp', 'hp-form-subject') ?></label>
          <select id="onderwerp" name="onderwerp">
            <option value="" id="hp-form-select" data-i18n="form.select"><?= rc045I18nText('form.select', 'Selecteer een onderwerp...', 'hp-form-select') ?></option>
            <option id="hp-form-opt1" data-i18n="form.opt1"><?= rc045I18nText('form.opt1', 'Vraag over lidmaatschap', 'hp-form-opt1') ?></option>
            <option id="hp-form-opt4" data-i18n="form.opt4"><?= rc045I18nText('form.opt4', 'Sponsoring', 'hp-form-opt4') ?></option>
            <option id="hp-form-opt5" data-i18n="form.opt5"><?= rc045I18nText('form.opt5', 'Overige vragen', 'hp-form-opt5') ?></option>
          </select>
        </div>
        <div class="form-group">
          <label for="bericht" id="hp-form-message" data-i18n="form.message"><?= rc045I18nText('form.message', 'Bericht *', 'hp-form-message') ?></label>
          <textarea id="bericht" name="bericht" data-i18n-placeholder="form.message.ph" placeholder="<?= rc045I18nText('form.message.ph', 'Schrijf hier je vraag of bericht...') ?>" required></textarea>
        </div>
        <div id="form-success" data-i18n="form.success" class="melding success" role="status" style="display:none;"><?= rc045I18nText('form.success', '
          ✅ Bericht verzonden! We nemen zo snel mogelijk contact op.
        ', 'form-success') ?></div>
        <div id="form-error" data-i18n="form.error" class="melding error" role="alert" style="display:none;"><?= rc045I18nText('form.error', '
          ❌ Er ging iets mis. Probeer het opnieuw of mail naar bestuur@rc045.nl
        ', 'form-error') ?></div>
        <div class="form-submit">
          <button type="submit" class="btn btn-primary" id="form-btn" data-i18n="form.send"><?= rc045I18nText('form.send', 'Verstuur bericht →', 'form-btn') ?></button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
</main>
<?php require __DIR__ . '/site-footer.php'; ?>

<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
<script>window.rc045HomepageI18n = <?= rc045I18nJson() ?>; window.rc045HomeContent = <?= rc045ContentJson($homeContent) ?>;</script>
<script src="homepage.js?v=<?= rc045CssVersion('homepage.js') ?>"></script>


</body>
</html>
