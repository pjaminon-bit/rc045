<?php
if (!isset($rc045ContentType) || !in_array($rc045ContentType,['nieuws','agenda'],true)) {
    http_response_code(404); exit;
}
require_once __DIR__ . '/seo-head.php';
require_once __DIR__ . '/site-css-version.php';
require_once __DIR__ . '/site-content.php';
require_once __DIR__ . '/site-contact.php';
$isNews = $rc045ContentType === 'nieuws';
$rc045NavPage = $isNews ? 'bericht' : 'activiteit';
$item = rc045ContentFind($rc045ContentType,$_GET['id'] ?? null);
if (!$item) { http_response_code(404); header('X-Robots-Tag: noindex'); }
$taal = rc045Taal();
$views = [];
foreach (['nl','en','de'] as $lang) {
    $dict = rc045I18nDictionaries()['index'][$lang];
    $views[$lang] = [
        'title' => $item ? rc045ContentText($item['title'],$lang) : $dict['content.missing'],
        'desc' => rc045ContentText($item['desc'] ?? '',$lang),
        'date' => rc045ContentDateLabel($item['date'] ?? '',$lang),
        'tag' => !$isNews && $item ? ($dict['agenda.tag.'.($item['tag'] ?? 'leden')] ?? $dict['agenda.tag.leden']) : '',
        'past' => !$isNews && !empty($item['past']) ? $dict['agenda.past'] : '',
        'external' => rc045ContentText($item['linktekst'] ?? '',$lang) ?: $dict['content.more'],
    ];
}
$view = $views[$taal];
$RC045_PAGINAS[$rc045NavPage] = $item ? rc045ContentMeta($rc045ContentType,$item) : ['pad'=>'/'.$rc045NavPage.'.html'];
if (!$item) foreach ($views as $lang=>$v) $RC045_PAGINAS[$rc045NavPage][$lang] = ['titel'=>$v['title'].' | RC045','omschrijving'=>$v['title']];
$e = 'rc045I18nEscape';
$external = $isNews ? rc045ContentExternal($item['link'] ?? '') : '';
$back = $isNews ? './#nieuws' : './#activiteiten';
$date = rc045ContentDate($item['date'] ?? '');
$structured = null;
// No invented event times or public attendance claims: only explicitly public open days,
// with a valid date, get Event markup. Past or members-only activities do not.
if ($item && $isNews && $date !== '') {
    $structured = ['@context'=>'https://schema.org','@type'=>'Article','headline'=>$view['title'],
        'description'=>$view['desc'],'datePublished'=>$date,'mainEntityOfPage'=>rc045Url($rc045NavPage,$taal),
        'author'=>['@type'=>'Organization','name'=>'RC045','url'=>'https://rc045.nl/'],
        'publisher'=>['@type'=>'Organization','name'=>'RC045','logo'=>['@type'=>'ImageObject','url'=>'https://rc045.nl/rc045-logo.png']]];
} elseif ($item && !$isNews && ($item['tag'] ?? '') === 'opendag' && empty($item['past']) && $date !== '' && $date >= (new DateTimeImmutable('today',new DateTimeZone('Europe/Amsterdam')))->format('Y-m-d')) {
    $contact = rc045ContactLees();
    $address = trim(($contact['adres_straat'] ?? '').', '.($contact['adres_postcode_plaats'] ?? ''),', ');
    if ($address !== '') {
        $structured = ['@context'=>'https://schema.org','@type'=>'Event','name'=>$view['title'],
            'description'=>$view['desc'],'startDate'=>$date,'url'=>rc045Url($rc045NavPage,$taal),
            'eventAttendanceMode'=>'https://schema.org/OfflineEventAttendanceMode',
            'location'=>['@type'=>'Place','name'=>'RC045','address'=>$address],
            'organizer'=>['@type'=>'Organization','name'=>'RC045','url'=>'https://rc045.nl/']];
        // Parse only unambiguous single-day 24-hour time ranges; leave unknown times unspecified.
        if (preg_match('/^([01]\d|2[0-3]):([0-5]\d)\s*[-–]\s*([01]\d|2[0-3]):([0-5]\d)$/u',trim((string)($item['time'] ?? '')),$m) && ($m[3].$m[4]) > ($m[1].$m[2])) {
            $tz = new DateTimeZone('Europe/Amsterdam');
            $structured['startDate'] = (new DateTimeImmutable($date.' '.$m[1].':'.$m[2],$tz))->format(DATE_ATOM);
            $structured['endDate'] = (new DateTimeImmutable($date.' '.$m[3].':'.$m[4],$tz))->format(DATE_ATOM);
        }
    }
}
?><!DOCTYPE html>
<html lang="<?= $taal ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php rc045SeoHead($rc045NavPage, (bool)$item, 'index'); ?>
  <?php if ($structured): ?><script id="content-structured" type="application/ld+json"><?= rc045ContentJson($structured) ?></script><?php endif; ?>
  <link rel="icon" href="favicon.ico">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">
  <link rel="manifest" href="site.webmanifest">
  <meta name="theme-color" content="#1E2C13">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="preload" href="<?= rc045PublicFontPreload() ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="site-styles.php?v=<?= rc045CssVersion('styles.css') ?>">
  <link rel="stylesheet" href="page-styles.php?page=landing&amp;v=<?= rc045CssVersion('page-styles/landing.css') ?>">
  <script data-goatcounter="https://rc045.goatcounter.com/count" async src="//gc.zgo.at/count.js"></script>
</head>
<body>
<a href="#main-content" class="skip-link" data-i18n="skip.main"><?= rc045I18nText('skip.main','Naar hoofdinhoud') ?></a>
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'auto'})" aria-label="Terug naar boven">↑</button>
<?php require __DIR__ . '/site-nav.php'; ?>
<main id="main-content">
  <div class="page-hero landing-hero"><div class="page-hero-content"><h1 id="content-title"><?= $e($view['title']) ?></h1></div></div>
  <article class="landing-main content-detail">
    <a class="landing-link" href="<?= rc045I18nHref($back) ?>" data-i18n="<?= $isNews ? 'content.news.back' : 'content.agenda.back' ?>"><?= $isNews ? rc045I18nText('content.news.back','Terug naar nieuws') : rc045I18nText('content.agenda.back','Terug naar agenda') ?></a>
    <?php if ($item): ?>
    <div class="content-meta">
      <?php if ($date !== ''): ?><time id="content-date" datetime="<?= $e($date) ?>"><?= $e($view['date']) ?></time><?php endif; ?>
      <?php if (!$isNews): ?><span id="content-tag"><?= $e($view['tag']) ?></span> <span><?= $e($item['time'] ?? '') ?></span> <span id="content-past"><?= $e($view['past']) ?></span><?php endif; ?>
    </div>
    <p id="content-description"><?= $e($view['desc']) ?></p>
    <?php if ($external !== ''): ?><a class="landing-link" id="content-external" href="<?= $e($external) ?>" target="_blank" rel="noopener"><?= $e($view['external']) ?></a><?php endif; ?>
    <div class="landing-actions"><a class="landing-link" href="<?= rc045I18nHref('./#locatie') ?>" data-i18n="nav.location"><?= rc045I18nText('nav.location','Locatie') ?></a><a class="landing-link" href="<?= rc045I18nHref('./#contact') ?>" data-i18n="nav.contact"><?= rc045I18nText('nav.contact','Contact') ?></a></div>
    <?php endif; ?>
  </article>
</main>
<?php require __DIR__ . '/site-footer.php'; ?>
<script src="site-i18n.js?v=<?= rc045CssVersion('site-i18n.js') ?>"></script>
<script>
const i18n = <?= rc045I18nJson() ?>;
const contentViews = <?= rc045ContentJson($views) ?>;
let currentLang = getInitialLang();
function setLang(lang) {
  if (!contentViews[lang]) return;
  currentLang = lang;
  const t = i18n[lang], view = contentViews[lang];
  document.querySelectorAll('[data-i18n]').forEach(el => { if (t[el.dataset.i18n]) el.textContent = t[el.dataset.i18n]; });
  for (const [id,key] of Object.entries({'content-title':'title','content-description':'desc','content-date':'date','content-tag':'tag','content-past':'past','content-external':'external'})) {
    const el = document.getElementById(id); if (el) el.textContent = view[key];
  }
  document.documentElement.lang = lang;
  rc045UpdateLanguageMenu(lang);
  const schema = document.getElementById('content-structured');
  if (schema) {
    const data = JSON.parse(schema.textContent);
    if (data['@type'] === 'Article') { data.headline = view.title; data.mainEntityOfPage = document.getElementById('canonical-link').href; }
    else { data.name = view.title; data.url = document.getElementById('canonical-link').href; }
    data.description = view.desc;
    schema.textContent = JSON.stringify(data);
  }
  const url = new URL(window.location.href);
  if (lang === 'nl') url.searchParams.delete('lang'); else url.searchParams.set('lang',lang);
  history.replaceState(null,'',url.pathname+url.search+url.hash);
  updateInternalLinks(lang);
  renderSponsorCta(); renderNavFooterTeksten();
}
document.getElementById('footer-year').textContent = new Date().getFullYear();
</script>
</body>
</html>
