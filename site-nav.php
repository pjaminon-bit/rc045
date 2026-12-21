<?php
/**
 * RC045: gedeeld navigatiemenu voor alle publieke pagina's.
 *
 * Aanroep:
 *   $rc045NavPage = 'index'; // of aanmelden, fotoboek, baanreglement, media, ontstaan, bedankt
 *   require __DIR__ . '/site-nav.php';
 *
 * Menuteksten komen uit data/homepage.json via site-i18n.js.
 * Zonder paginacontext geeft een rechtstreeks verzoek geen uitvoer.
 */
if (!isset($rc045NavPage)) {
    return;
}
$rc045NavHome = $rc045NavPage === 'index';
require_once __DIR__ . '/site-image.php';
?>
<nav class="nav" id="main-nav">
  <div class="nav-inner">
    <a href="<?= $rc045NavHome ? '#' : rc045I18nHref('./') ?>" class="nav-logo">
      <img width="400" height="423" src="<?= rc045CriticalImage($rc045NavPage === 'index' ? 'logo-home' : 'logo-small') ?>" alt="RC045 logo">
      <div>
        <span class="nav-logo-text">RC045</span>
      </div>
    </a>
    <ul class="nav-links" id="nav-links">
      <li<?= $rc045NavHome ? ' data-section="over-ons"' : '' ?>><a href="<?= $rc045NavHome ? '#over-ons' : rc045I18nHref('./#over-ons') ?>" id="nav-about" data-i18n="nav.about"><?= rc045I18nText('nav.about', 'Over ons', 'nav-about') ?></a></li>
      <li<?= $rc045NavHome ? ' data-section="lidmaatschap"' : '' ?>><a href="<?= $rc045NavHome ? '#lidmaatschap' : rc045I18nHref('./#lidmaatschap') ?>" id="nav-membership" data-i18n="nav.membership"><?= rc045I18nText('nav.membership', 'Lidmaatschap', 'nav-membership') ?></a></li>
      <li<?= $rc045NavHome ? ' data-section="baan"' : '' ?>><a href="<?= $rc045NavHome ? '#baan' : rc045I18nHref('./#baan') ?>" id="nav-track" data-i18n="nav.track"><?= rc045I18nText('nav.track', 'De baan', 'nav-track') ?></a></li>
      <li<?= $rc045NavHome ? ' data-section="locatie"' : '' ?>><a href="<?= $rc045NavHome ? '#locatie' : rc045I18nHref('./#locatie') ?>" id="nav-location" data-i18n="nav.location"><?= rc045I18nText('nav.location', 'Locatie', 'nav-location') ?></a></li>
      <li<?= $rc045NavPage === 'fotoboek' ? ' class="nav-active"' : '' ?>><a href="<?= rc045I18nHref('fotoboek.html') ?>" id="nav-photobook" data-i18n="nav.photobook"<?= $rc045NavPage === 'fotoboek' ? ' aria-current="page"' : '' ?>><?= rc045I18nText('nav.photobook', 'Fotoboek', 'nav-photobook') ?></a></li>
      <li class="nav-cta"<?= $rc045NavHome ? ' data-section="contact"' : '' ?>><a href="<?= $rc045NavHome ? '#contact' : rc045I18nHref('./#contact') ?>" id="nav-contact" data-i18n="nav.contact"><?= rc045I18nText('nav.contact', 'Contact', 'nav-contact') ?></a></li>
      <li class="nav-lid<?= $rc045NavPage === 'aanmelden' ? ' nav-active' : '' ?>"><a href="<?= rc045I18nHref('aanmelden.html') ?>" id="nav-join" data-i18n="nav.join"<?= $rc045NavPage === 'aanmelden' ? ' aria-current="page"' : '' ?>><?= rc045I18nText('nav.join', 'Lid worden', 'nav-join') ?></a></li>
    </ul>
    <div class="lang-switch" id="lang-switch">
      <button class="lang-trigger" type="button" aria-haspopup="true" aria-expanded="false" aria-label="Taal / Language / Sprache">
        <span class="lang-trigger-flag" aria-hidden="true"><?= rc045I18nFlag(rc045Taal()) ?></span>
        <span class="lang-trigger-code"><?= strtoupper(rc045Taal()) ?></span>
        <span class="lang-chevron" aria-hidden="true"></span>
      </button>
      <div class="lang-menu">
        <a class="lang-flag<?= rc045Taal() === 'nl' ? ' active' : '' ?>" href="<?= rc045I18nLanguageHref('nl') ?>" data-code="NL" title="Nederlands" aria-label="Nederlands"<?= rc045Taal() === 'nl' ? ' aria-current="page"' : '' ?>><span class="lang-menu-flag" aria-hidden="true"><svg viewBox="0 0 30 20" width="20" height="14"><rect width="30" height="6.67" fill="#AE1C28"/><rect y="6.67" width="30" height="6.66" fill="#fff"/><rect y="13.33" width="30" height="6.67" fill="#21468B"/></svg></span>Nederlands</a>
        <a class="lang-flag<?= rc045Taal() === 'en' ? ' active' : '' ?>" href="<?= rc045I18nLanguageHref('en') ?>" data-code="EN" title="English" aria-label="English"<?= rc045Taal() === 'en' ? ' aria-current="page"' : '' ?>><span class="lang-menu-flag" aria-hidden="true"><svg viewBox="0 0 30 20" width="20" height="14"><rect width="30" height="20" fill="#00247d"/><path d="M0,0 30,20 M30,0 0,20" stroke="#fff" stroke-width="4"/><path d="M0,0 30,20 M30,0 0,20" stroke="#cf142b" stroke-width="2"/><path d="M15,0 15,20 M0,10 30,10" stroke="#fff" stroke-width="7"/><path d="M15,0 15,20 M0,10 30,10" stroke="#cf142b" stroke-width="4"/></svg></span>English</a>
        <a class="lang-flag<?= rc045Taal() === 'de' ? ' active' : '' ?>" href="<?= rc045I18nLanguageHref('de') ?>" data-code="DE" title="Deutsch" aria-label="Deutsch"<?= rc045Taal() === 'de' ? ' aria-current="page"' : '' ?>><span class="lang-menu-flag" aria-hidden="true"><svg viewBox="0 0 30 20" width="20" height="14"><rect width="30" height="6.67" fill="#000"/><rect y="6.67" width="30" height="6.66" fill="#DD0000"/><rect y="13.33" width="30" height="6.67" fill="#FFCE00"/></svg></span>Deutsch</a>
      </div>
    </div>
    <button class="nav-hamburger" id="hamburger" aria-label="Menu openen" aria-expanded="false" aria-controls="nav-links">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
