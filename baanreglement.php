<?php require_once __DIR__ . '/seo-head.php'; require_once __DIR__ . '/site-css-version.php'; ?><!DOCTYPE html>
<html lang="<?php echo rc045Taal(); ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php rc045SeoHead('baanreglement'); ?>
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
  <link rel="stylesheet" href="page-styles.php?page=baanreglement&amp;v=<?= rc045CssVersion('page-styles/baanreglement.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count"
        async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText("skip.main", "Naar hoofdinhoud") ?></a>

<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'auto'})" aria-label="Terug naar boven">↑</button>

<?php $rc045NavPage = 'baanreglement'; require __DIR__ . '/site-nav.php'; ?>

<div class="page-hero">
  <div class="page-hero-bg" id="hero-bg"></div>
  <div class="page-hero-gradient"></div>
  <div class="page-hero-content">
    <h1 data-i18n="hero.title"><?= rc045I18nText('hero.title', 'Baanreglement', '') ?></h1>
    <p id="br-hero-sub" data-i18n="hero.sub"><?= rc045I18nText('hero.sub', 'Dit reglement is in het leven geroepen om onze hobby veilig uit te oefenen. Met het betreden van het RC045-terrein ga je akkoord met de inhoud van dit reglement.', 'br-hero-sub') ?></p>
  </div>
</div>

<main class="main" id="main-content">

  <div class="intro-card">
    <strong id="br-intro-bold" data-i18n="intro.bold"><?= rc045I18nText('intro.bold', 'Belangrijk:', 'br-intro-bold') ?></strong> <span id="br-intro-text" data-i18n="intro.text"><?= rc045I18nText('intro.text', 'Er zal niet worden gediscussieerd over de inhoud van dit reglement. Het niet correct opvolgen van deze regels kan leiden tot een reprimande van het bestuur in welke aard dan ook (e.e.a. conform de notarieel vastgelegde statuten).', 'br-intro-text') ?></span>
  </div>

  <div class="artikel-actions" hidden>
    <button type="button" class="artikel-action" id="br-open-all" data-i18n="articles.expand"><?= rc045I18nText("articles.expand", "Alles uitklappen") ?></button>
    <button type="button" class="artikel-action" id="br-close-all" data-i18n="articles.collapse"><?= rc045I18nText("articles.collapse", "Alles inklappen") ?></button>
  </div>

  <details class="artikel" id="artikel-1" open>
    <summary class="artikel-header">
      <span class="artikel-num">01</span>
      <span class="artikel-title" id="br-a1-title" data-i18n="a1.title"><?= rc045I18nText('a1.title', 'Openingstijden van de baan', 'br-a1-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a1-body">
      <div id="br-a1-text"><?= rc045I18nParagraphs("baanreglement", "a1_body") ?></div>
    </div>
  </details>

  <details class="artikel" id="artikel-2">
    <summary class="artikel-header">
      <span class="artikel-num">02</span>
      <span class="artikel-title" id="br-a2-title" data-i18n="a2.title"><?= rc045I18nText('a2.title', 'Veiligheid', 'br-a2-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a2-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a2_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <div class="sub-artikel sub-artikel-no-divider">
        <div class="sub-artikel-title" data-i18n="a2.1.title"><?= rc045I18nText('a2.1.title', '2.1 Rijderspodium', '') ?></div>
        <p data-i18n="a2.1.p1"><?= rc045I18nText('a2.1.p1', 'Het is verboden voor niet-rijders zich op de baan te bevinden. Alleen rijders bevinden zich op de baan (rijderspodium). Aangewezen personen met een hesje mogen op de baan zijn in de rol van baanmeester. Kijkers dienen achter de draad te staan.', '') ?></p>
        <p data-i18n="a2.1.p2"><?= rc045I18nText('a2.1.p2', 'De definitie van rijder is een lid of gastrijder die op dat moment een RC-auto bestuurt.', '') ?></p>
      </div>
      <div class="sub-artikel">
        <div class="sub-artikel-title" data-i18n="a2.2.title"><?= rc045I18nText('a2.2.title', '2.2 Jumptrack', '') ?></div>
        <p data-i18n="a2.2.p1"><?= rc045I18nText('a2.2.p1', 'Bij de jumptrack mogen alleen aangewezen personen rondom de schans staan. Rijders staan altijd aan de voorzijde. Indien er een auto beschadigd of stuk gaat zal deze door een baanmeester worden opgehaald. Wanneer een baanmeester een signaal geeft of gaat bewegen stopt iedereen met rijden.', '') ?></p>
      </div>
      <div class="sub-artikel">
        <div class="sub-artikel-title" data-i18n="a2.3.title"><?= rc045I18nText('a2.3.title', '2.3 Crawlerbaan', '') ?></div>
        <p data-i18n="a2.3.p1"><?= rc045I18nText('a2.3.p1', 'Bij en op de crawlerbaan mogen rijders langs het parcours lopen. Kijkers blijven op een gepaste afstand. Wanneer de rijder aangeeft dat iemand opzij moet of van een hindernis af moet dient men hier gehoor aan te geven.', '') ?></p>
        <p data-i18n="a2.3.p2"><?= rc045I18nText('a2.3.p2', 'De crawlerbaan is hoofdzakelijk alleen toegankelijk voor leden en gastrijders. Zonder toestemming van het bestuur is het betreden van de crawlerbaan verboden. Op de crawlerbaan is het alleen toegestaan om met crawler auto\'s deel te nemen. Kraton, X-Max en dergelijke zijn hier niet toegestaan.', '') ?></p>
      </div>
      <div class="sub-artikel">
        <div class="sub-artikel-title" data-i18n="a2.4.title"><?= rc045I18nText('a2.4.title', '2.4 Accu\'s en apparatuur', '') ?></div>
        <p data-i18n="a2.4.p1"><?= rc045I18nText('a2.4.p1', 'Auto\'s moeten technisch goed functioneren en alles moet goed vastzitten. Accu\'s worden buiten geladen en niet in de kantine of op het rijderspodium. Laad-apparatuur is veilig en voorzien van een goed functionerende stekker en stekkermaterialen.', '') ?></p>
      </div>
      <div class="sub-artikel">
        <div class="sub-artikel-title" data-i18n="a2.5.title"><?= rc045I18nText('a2.5.title', '2.5 Rijden op asfalt', '') ?></div>
        <p data-i18n="a2.5.p1"><?= rc045I18nText('a2.5.p1', 'Het is niet toegestaan buiten de baan op het asfalt te rijden. Voor het hekwerk gedoseerd rijden met veiligheid op de eerste plaats (alleen rechtstreeks van de baan naar werktafel of v.v.).', '') ?></p>
      </div>
      <div class="sub-artikel">
        <div class="sub-artikel-title" data-i18n="a2.6.title"><?= rc045I18nText('a2.6.title', '2.6 Aansprakelijkheid', '') ?></div>
        <p data-i18n="a2.6.p1"><?= rc045I18nText('a2.6.p1', 'Het betreden van het RC045-terrein is op eigen risico. Wij zijn niet aansprakelijk voor diefstal of andere schades aan bv. auto\'s of materiaal. Dit geldt ook bij schades die onderling veroorzaakt worden op en rondom de banen.', '') ?></p>
      </div>
      <div class="sub-artikel">
        <div class="sub-artikel-title" data-i18n="a2.7.title"><?= rc045I18nText('a2.7.title', '2.7 Verantwoordelijkheid gasten', '') ?></div>
        <p data-i18n="a2.7.p1"><?= rc045I18nText('a2.7.p1', 'Ieder lid is verantwoordelijk voor het gedrag en de acties van zijn/haar gasten en/of bezoekers.', '') ?></p>
      </div>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-3">
    <summary class="artikel-header">
      <span class="artikel-num">03</span>
      <span class="artikel-title" id="br-a3-title" data-i18n="a3.title"><?= rc045I18nText('a3.title', 'Gastrijders', 'br-a3-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a3-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a3_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <p data-i18n="a3.p1"><?= rc045I18nText('a3.p1', 'Een gastrijder moet zich altijd aanmelden bij een bestuurslid of sleuteldrager. De baanregels moeten worden besproken met de gastrijder. Ieder verenigingslid moet zorgdragen dat een gastrijder op de hoogte is van de geldende regels. Gastrijders krijgen het reglement.', '') ?></p>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-4">
    <summary class="artikel-header">
      <span class="artikel-num">04</span>
      <span class="artikel-title" id="br-a4-title" data-i18n="a4.title"><?= rc045I18nText('a4.title', 'Baanmeester', 'br-a4-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a4-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a4_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <p data-i18n="a4.p1"><?= rc045I18nText('a4.p1', 'De aangewezen baanmeester is herkenbaar door een oranje hesje en heeft op het moment dat hij op de baan staat de leiding. Dat wil zeggen dat alles wat hij zegt moet worden uitgevoerd. Het stil leggen van een race dient per direct opgevolgd te worden.', '') ?></p>
      <p data-i18n="a4.p2"><?= rc045I18nText('a4.p2', 'De baanmeester kan uit meerdere personen bestaan. Het is een roulerende taak en ieder lid zal zijn rol hierin nemen.', '') ?></p>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-5">
    <summary class="artikel-header">
      <span class="artikel-num">05</span>
      <span class="artikel-title" id="br-a5-title" data-i18n="a5.title"><?= rc045I18nText('a5.title', 'Rijden en gebruik van brandstof', 'br-a5-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a5-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a5_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <p data-i18n="a5.p1"><?= rc045I18nText('a5.p1', 'Nitro en benzine zijn niet toegestaan. Alleen elektrisch aangedreven voertuigen zijn welkom op ons terrein.', '') ?></p>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-6">
    <summary class="artikel-header">
      <span class="artikel-num">06</span>
      <span class="artikel-title" id="br-a6-title" data-i18n="a6.title"><?= rc045I18nText('a6.title', 'Verdovende middelen', 'br-a6-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a6-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a6_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <p data-i18n="a6.p1"><?= rc045I18nText('a6.p1', 'Het is verboden op en rond de baan verdovende middelen te gebruiken.', '') ?></p>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-7">
    <summary class="artikel-header">
      <span class="artikel-num">07</span>
      <span class="artikel-title" id="br-a7-title" data-i18n="a7.title"><?= rc045I18nText('a7.title', 'Roken en drank', 'br-a7-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a7-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a7_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <p data-i18n="a7.p1"><?= rc045I18nText('a7.p1', 'Het is niet toegestaan te roken of te drinken op de baan. Alcoholhoudende dranken zijn tijdens openingstijden verboden op het gehele terrein.', '') ?></p>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-8">
    <summary class="artikel-header">
      <span class="artikel-num">08</span>
      <span class="artikel-title" id="br-a8-title" data-i18n="a8.title"><?= rc045I18nText('a8.title', 'Opruimen', 'br-a8-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a8-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a8_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <div class="sub-artikel sub-artikel-no-divider">
        <div class="sub-artikel-title" data-i18n="a8.1.title"><?= rc045I18nText('a8.1.title', '8.1 Terrein netjes houden', '') ?></div>
        <p data-i18n="a8.1.p1"><?= rc045I18nText('a8.1.p1', 'Ieder lid en gastrijder verplicht zich tot het opruimen en netjes houden van ons terrein. Zwerfafval moet worden voorkomen, waar nodig ruimen we dit met z\'n allen op. Afval doen we scheiden in de daarvoor aangewezen prullenbakken en zakken. De kantine wordt door iedereen opgeruimd en schoongemaakt.', '') ?></p>
      </div>
      <div class="sub-artikel">
        <div class="sub-artikel-title" data-i18n="a8.2.title"><?= rc045I18nText('a8.2.title', '8.2 Chemisch afval', '') ?></div>
        <p data-i18n="a8.2.p1"><?= rc045I18nText('a8.2.p1', 'Elke rijder is verplicht milieubelastende materialen mee naar huis te nemen en zelf in te leveren als chemisch afval (bv. een defecte accu).', '') ?></p>
      </div>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-9">
    <summary class="artikel-header">
      <span class="artikel-num">09</span>
      <span class="artikel-title" id="br-a9-title" data-i18n="a9.title"><?= rc045I18nText('a9.title', 'AVG', 'br-a9-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a9-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a9_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <p data-i18n="a9.p1"><?= rc045I18nText('a9.p1', 'Bij het betreden van het RC045-terrein stem je in met het delen van foto\'s en video\'s op social media.', '') ?></p>
      <?php endif; ?>
    </div>
  </details>

  <details class="artikel" id="artikel-10">
    <summary class="artikel-header">
      <span class="artikel-num">10</span>
      <span class="artikel-title" id="br-a10-title" data-i18n="a10.title"><?= rc045I18nText('a10.title', 'Het bestuur', 'br-a10-title') ?></span>
      <svg class="artikel-chevron" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="artikel-body" id="br-a10-body">
      <?php $artikelTekst = rc045I18nParagraphs('baanreglement', 'a10_body'); if ($artikelTekst !== ''): echo $artikelTekst; else: ?>
      <p data-i18n="a10.p1"><?= rc045I18nText('a10.p1', 'Indien er een geschil ontstaat over bovengenoemde regels moet dit met het bestuur worden besproken. Een uitspraak van het bestuur is bindend en niet discutabel. Eventuele wijzigingen worden gecommuniceerd via de nieuwsbrief of in een ALV.', '') ?></p>
      <?php endif; ?>
    </div>
  </details>

</main>

<?php require __DIR__ . '/site-footer.php'; ?>

<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
  <script>
const i18n = <?= rc045I18nJson() ?>;
  let currentLang = getInitialLang();

  const artikelen = [...document.querySelectorAll('details.artikel')];
  document.querySelector('.artikel-actions').hidden = false;
  document.getElementById('br-open-all').addEventListener('click',()=>artikelen.forEach(el=>el.open=true));
  document.getElementById('br-close-all').addEventListener('click',()=>artikelen.forEach(el=>el.open=false));
  function openArtikelHash() {
    const id = location.hash.slice(1);
    const doel = id && document.getElementById(id);
    const artikel = doel && doel.closest('details.artikel');
    if (artikel) { artikel.open=true; requestAnimationFrame(()=>doel.scrollIntoView({block:'start'})); }
  }
  openArtikelHash();
  window.addEventListener('hashchange',openArtikelHash);
  let printStand;
  window.addEventListener('beforeprint',()=>{printStand=artikelen.map(el=>el.open);artikelen.forEach(el=>el.open=true);});
  window.addEventListener('afterprint',()=>{if(printStand)artikelen.forEach((el,i)=>el.open=printStand[i]);printStand=null;});

function setLang(lang) {
  currentLang = lang;
  const t = i18n[lang];
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (t[key]) el.textContent = t[key];
  });
  rc045UpdateLanguageMenu(lang);
  document.documentElement.lang = lang;
  try { localStorage.setItem('rc045_lang', lang); } catch (_) { /* opslag geblokkeerd */ }
  const currentUrl = new URL(window.location.href);
  if (lang === 'nl') currentUrl.searchParams.delete('lang');
  else currentUrl.searchParams.set('lang', lang);
  history.replaceState(null, '', currentUrl.pathname + currentUrl.search + currentUrl.hash);
  updateInternalLinks(lang);
  renderSponsorCta();
    renderNavFooterTeksten();
  renderBaanreglementTekst();
}

// ===== TEKST BAANREGLEMENT (data/baanreglement.json, bijwerken via beheer.php) =====
// De ondertitel, introtekst en de tien artikelen stonden hiervoor vast in dit
// bestand. Die Nederlandse tekst blijft hier ook als vangnet staan (zichtbaar
// zolang het JSON-bestand leeg is of niet laadt), maar data/baanreglement.json
// overschrijft die zodra het bestaat. Leeg gelaten EN/DE valt terug op de
// Nederlandse tekst. Elk artikel is in beheer één tekstvak: een lege regel
// erin wordt hier weer als aparte alinea getoond (de losse bullets/
// subartikelen van hiervoor zijn dus samengevoegd tot gewone alinea's).
var baanreglementData = null;
var baanreglementArtikelen = [2, 3, 4, 5, 6, 7, 8, 9, 10];
function renderBaanreglementTekst() {
  if (!baanreglementData) return;
  function tekstVoor(veld) {
    var bron = baanreglementData[veld];
    if (!bron) return '';
    var t = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
    return t;
  }
  function zetTekst(id, veld) {
    var tekst = tekstVoor(veld);
    if (!tekst) return;
    var el = document.getElementById(id);
    if (el) el.textContent = tekst;
  }
  zetTekst('br-hero-sub', 'hero_sub');
  zetTekst('br-intro-bold', 'intro_bold');
  zetTekst('br-intro-text', 'intro_text');
  zetTekst('br-a1-title', 'a1_title');

  // Artikel 1 wordt net als de overige artikelen volledig vanuit Beheer geladen.
  var artikel1Body = document.getElementById('br-a1-text');
  var artikel1Tekst = tekstVoor('a1_body');
  if (artikel1Body && artikel1Tekst) {
    artikel1Body.innerHTML = '';
    artikel1Tekst.split(/\n\s*\n/).map(function (a) { return a.trim(); }).filter(Boolean).forEach(function (alinea) {
      var paragraaf = document.createElement('p');
      paragraaf.textContent = alinea;
      artikel1Body.appendChild(paragraaf);
    });
  }

  baanreglementArtikelen.forEach(function (n) {
    zetTekst('br-a' + n + '-title', 'a' + n + '_title');
    var tekst = tekstVoor('a' + n + '_body');
    if (!tekst) return;
    var body = document.getElementById('br-a' + n + '-body');
    if (!body) return;
    var alineas = tekst.split(/\n\s*\n/).map(function (a) { return a.trim(); }).filter(Boolean);
    if (!alineas.length) return;
    body.innerHTML = '';
    alineas.forEach(function (alinea) {
      var p = document.createElement('p');
      p.textContent = alinea;
      body.appendChild(p);
    });
  });
}
fetch('data/baanreglement.json', { cache: 'no-store' })
  .then(function (r) { return r.ok ? r.json() : null; })
  .then(function (d) {
    if (!d) return;
    baanreglementData = d;
    renderBaanreglementTekst();
  })
  .catch(function () {});

document.getElementById('footer-year').textContent = new Date().getFullYear();

// Pas opgeslagen/URL-taal direct toe en update links bij eerste load
if (currentLang !== 'nl') setLang(currentLang);
else updateInternalLinks('nl');

</script>

</body>
</html>
