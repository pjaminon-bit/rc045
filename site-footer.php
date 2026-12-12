<?php
/** Gedeelde publieke footer; dezelfde paginacontext als site-nav.php. */
if (!isset($rc045NavPage) || !in_array($rc045NavPage, ['index','aanmelden','bedankt','baanreglement','fotoboek','media','ontstaan','crawlerbaan','basherbaan','jump-track','gastrijden','bericht','activiteit'], true)) {
    return;
}
$rc045FooterPrefix = $rc045NavPage === 'index' ? '' : './';
require_once __DIR__ . '/site-image.php';
?>
<footer class="footer">
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <img width="400" height="423" src="<?= rc045CriticalImage($rc045NavPage === 'index' ? 'logo-home' : 'logo-small') ?>" alt="RC045" loading="lazy" decoding="async">
        <p id="footer-brand-text" data-i18n="footer.brand"><?= rc045I18nText('footer.brand', 'Een gezellige vereniging voor liefhebbers van elektrisch aangedreven RC-auto\'s in de regio Zuid-Limburg. Voor beginners én ervaren rijders.', 'footer-brand-text') ?></p>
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
        <h4 id="footer-nav-title" data-i18n="footer.nav"><?= rc045I18nText('footer.nav', 'Navigatie', 'footer-nav-title') ?></h4>
        <ul>
          <li><a href="<?= $rc045FooterPrefix === '' ? '#over-ons' : rc045I18nHref('./#over-ons') ?>" id="footer-link-about" data-i18n="nav.about"><?= rc045I18nText('nav.about', 'Over ons', 'footer-link-about') ?></a></li>
          <li><a href="<?= rc045I18nHref('ontstaan.html') ?>" id="footer-link-origin" data-i18n="footer.origin"><?= rc045I18nText('footer.origin', 'Het ontstaan', 'footer-link-origin') ?></a></li>
          <li><a href="<?= rc045I18nHref('media.html') ?>" id="footer-link-media" data-i18n="footer.media"><?= rc045I18nText('footer.media', 'Media', 'footer-link-media') ?></a></li>
          <li><a href="<?= rc045I18nHref('fotoboek.html') ?>" id="footer-link-photobook" data-i18n="footer.photobook"><?= rc045I18nText('footer.photobook', 'Fotoboek', 'footer-link-photobook') ?></a></li>
          <li><a href="<?= $rc045FooterPrefix === '' ? '#activiteiten' : rc045I18nHref('./#activiteiten') ?>" id="footer-link-calendar" data-i18n="footer.calendar"><?= rc045I18nText('footer.calendar', 'Activiteitenkalender', 'footer-link-calendar') ?></a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4 id="footer-join-title" data-i18n="footer.join"><?= rc045I18nText('footer.join', 'Meedoen', 'footer-join-title') ?></h4>
        <ul>
          <li><a href="<?= rc045I18nHref('aanmelden.html') ?>" id="footer-link-become" data-i18n="footer.become"><?= rc045I18nText('footer.become', 'Lid worden', 'footer-link-become') ?></a></li>
          <li><a href="<?= $rc045FooterPrefix === '' ? '#lidmaatschap' : rc045I18nHref('./#lidmaatschap') ?>" id="footer-link-guesttag" data-i18n="guest.tag"><?= rc045I18nText('guest.tag', 'Gastrijden', 'footer-link-guesttag') ?></a></li>
          <li><a href="<?= rc045I18nHref('baanreglement.html') ?>" id="footer-link-rules" data-i18n="footer.rules"><?= rc045I18nText('footer.rules', 'Baanreglement', 'footer-link-rules') ?></a></li>
          <li><a href="<?= $rc045FooterPrefix === '' ? '#contact' : rc045I18nHref('./#contact') ?>" id="footer-link-sponsor" data-i18n="footer.sponsor"><?= rc045I18nText('footer.sponsor', 'Sponsoring', 'footer-link-sponsor') ?></a></li>
          <li><a href="<?= $rc045FooterPrefix === '' ? '#contact' : rc045I18nHref('./#contact') ?>" id="footer-link-contact" data-i18n="nav.contact"><?= rc045I18nText('nav.contact', 'Contact', 'footer-link-contact') ?></a></li>
        </ul>
      </div>
    </div>
    <div class="footer-sponsors">
      <div class="footer-sponsors-title" id="footer-sponsors-title" data-i18n="footer.sponsors.title"><?= rc045I18nText('footer.sponsors.title', 'Met dank aan onze sponsoren', 'footer-sponsors-title') ?></div>
      <div class="footer-sponsors-grid" id="sponsors-grid">
        <!-- Sponsors worden hier ingevuld vanuit data/sponsors.json, bij te werken via beheer.php -->
      </div>
      <p class="footer-sponsors-cta" id="footer-sponsors-cta"></p>
    </div>
    <div class="footer-bottom">
      <span>© 2021 – <span id="footer-year"></span> RC045 · Bashers of the South</span>
      <span><span id="footer-credit-text" data-i18n="footer.credit"><?= rc045I18nText('footer.credit', 'Website door', 'footer-credit-text') ?></span> <a class="footer-credit-link" href="mailto:pjaminon@me.com?subject=Website%20RC045">Pascal Jaminon</a></span>
    </div>
  </div>
</footer>
