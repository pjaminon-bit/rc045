<?php
// ============================================================
// RC045 SEO-head: titel en meta-tags per taal, server-side
// ============================================================
// De site is drietalig via ?lang=en en ?lang=de, maar het wisselen van taal
// gebeurt in de browser met JavaScript. Voor bezoekers werkt dat prima, maar
// niet voor de partijen die de pagina alleen als kale HTML opvragen:
//
//   - Facebook, WhatsApp en LinkedIn draaien geen JavaScript. Zij lazen dus
//     altijd de Nederlandse og:title, og:description en og:locale, en een
//     og:url die naar de Nederlandse homepage wees. Alle drie de taalversies
//     vielen bij die platforms samen tot een Nederlandse preview.
//   - Google voert JavaScript wel uit, maar in een tweede ronde zonder
//     garantie, en raadt af om rel=canonical via JavaScript te zetten. De
//     <title> werd bovendien helemaal nooit aangepast, ook niet in de browser.
//
// Metadata en publieke teksten komen server-side in de juiste taal.
// De gedeelde woordenboeken worden ook door JavaScript gebruikt voor
// taalwissels zonder herladen. Dynamische gegevens behouden hun eigen flow.
//
// Gebruik, als allereerste regel van een pagina (vóór <!DOCTYPE>):
//   require_once __DIR__ . '/seo-head.php';
// en in de head:
//   rc045SeoHead('aanmelden');
//
// Let op: de bestanden heten .php, maar de URL's blijven .html dankzij een
// interne rewrite in .htaccess. De paden hieronder houden dus bewust .html
// aan; dat is wat er in Google staat en wat mensen delen.
// ============================================================

require_once __DIR__ . '/site-translations.php';

$RC045_SITE = 'https://rc045.nl';

// De taal die de tags bepalen. Alleen deze drie, alles anders wordt
// Nederlands: een onbekende ?lang= mag geen halve pagina opleveren.
$RC045_TALEN = ['nl' => 'nl_NL', 'en' => 'en_GB', 'de' => 'de_DE'];

function rc045Taal() {
  global $RC045_TALEN;
  // is_string() erbij: bij ?lang[]=x is $_GET['lang'] een array, en een cast
  // daarvan geeft een PHP-waarschuwing midden in de head.
  $taal = (isset($_GET['lang']) && is_string($_GET['lang'])) ? $_GET['lang'] : 'nl';
  return isset($RC045_TALEN[$taal]) ? $taal : 'nl';
}

// Per pagina het pad (zoals het in Google staat) en per taal een titel en een
// omschrijving. De omschrijving wordt gebruikt voor de meta description en
// voor het deelbericht op social media; die stonden eerder los van elkaar,
// waarbij het deelbericht op elke pagina dezelfde algemene clubtekst was.
$RC045_PAGINAS = [

  'index' => [
    'pad' => '/',
    'nl' => [
      'titel' => 'RC045 | RC-baan en RC-club in Kerkrade, Zuid-Limburg',
      'omschrijving' => 'Rijd met je elektrische RC-auto bij RC045 in Eygelshoven (Kerkrade). Ontdek onze crawlerbaan en jump-track in Zuid-Limburg. Ook gastrijders zijn welkom.',
    ],
    'en' => [
      'titel' => 'RC045 | RC car track and club in Kerkrade, South Limburg',
      'omschrijving' => 'Friendly RC car club in South Limburg for electric radio controlled cars. Our own track in Eygelshoven, for beginners and experienced drivers.',
    ],
    'de' => [
      'titel' => 'RC045 | RC-Car-Strecke und Verein in Kerkrade bei Aachen',
      'omschrijving' => 'Geselliger RC-Car-Verein in Süd-Limburg für ferngesteuerte Elektroautos. Eigene Bahn in Eygelshoven nahe Aachen, für Jung und Alt.',
    ],
  ],

  'aanmelden' => [
    'pad' => '/aanmelden.html',
    'nl' => [
      'titel' => 'Lid worden bij RC045 | RC-club in Zuid-Limburg',
      'omschrijving' => 'Lid worden van RC045 in Eygelshoven. Bekijk de contributie, de voorwaarden en meld je online aan bij onze RC-vereniging in Zuid-Limburg.',
    ],
    'en' => [
      'titel' => 'Join RC045 | RC car club in South Limburg',
      'omschrijving' => 'Become a member of RC045 in Eygelshoven. Check the membership fees and conditions and sign up online with our RC car club in South Limburg.',
    ],
    'de' => [
      'titel' => 'Mitglied werden bei RC045 | RC-Car-Verein',
      'omschrijving' => 'Mitglied werden bei RC045 in Eygelshoven. Beitrag und Bedingungen ansehen und sich online bei unserem RC-Car-Verein in Süd-Limburg anmelden.',
    ],
  ],

  'ontstaan' => [
    'pad' => '/ontstaan.html',
    'nl' => [
      'titel' => 'Het ontstaan – RC045 Bashers of the South',
      'omschrijving' => 'Hoe RC045 Bashers of the South is ontstaan: van een groepje hobbyisten tot een eigen baan in Eygelshoven, Zuid-Limburg.',
    ],
    'en' => [
      'titel' => 'Our story – RC045 Bashers of the South',
      'omschrijving' => 'How RC045 Bashers of the South came about: from a small group of hobbyists to a track of our own in Eygelshoven, South Limburg.',
    ],
    'de' => [
      'titel' => 'Die Entstehung – RC045 Bashers of the South',
      'omschrijving' => 'Wie RC045 Bashers of the South entstanden ist: von einer kleinen Gruppe Hobbyisten bis zur eigenen Bahn in Eygelshoven, Süd-Limburg.',
    ],
  ],

  'baanreglement' => [
    'pad' => '/baanreglement.html',
    'nl' => [
      'titel' => 'Baanreglement – RC045 Bashers of the South',
      'omschrijving' => 'Het baanreglement van RC045 in Eygelshoven: afspraken over veiligheid, rijgedrag, geluid en gebruik van de baan.',
    ],
    'en' => [
      'titel' => 'Track rules – RC045 Bashers of the South',
      'omschrijving' => 'The track rules of RC045 in Eygelshoven: agreements on safety, driving conduct, noise and use of the track.',
    ],
    'de' => [
      'titel' => 'Bahnordnung – RC045 Bashers of the South',
      'omschrijving' => 'Die Bahnordnung von RC045 in Eygelshoven: Vereinbarungen zu Sicherheit, Fahrverhalten, Lärm und Nutzung der Bahn.',
    ],
  ],

  'media' => [
    'pad' => '/media.html',
    'nl' => [
      'titel' => 'Media – RC045 Bashers of the South',
      'omschrijving' => 'RC045 in de media: interviews en artikelen van Omroep Landgraaf, ZO-NWS en L1 over onze RC-autoclub in Zuid-Limburg.',
    ],
    'en' => [
      'titel' => 'In the media – RC045 Bashers of the South',
      'omschrijving' => 'RC045 in the media: interviews and articles by Omroep Landgraaf, ZO-NWS and L1 about our RC car club in South Limburg.',
    ],
    'de' => [
      'titel' => 'In den Medien – RC045 Bashers of the South',
      'omschrijving' => 'RC045 in den Medien: Interviews und Artikel von Omroep Landgraaf, ZO-NWS und L1 über unseren RC-Car-Verein in Süd-Limburg.',
    ],
  ],

  'fotoboek' => [
    'pad' => '/fotoboek.html',
    'nl' => [
      'titel' => 'Fotoboek | RC-banen en evenementen van RC045',
      'omschrijving' => 'Bekijk foto\'s van RC045 evenementen en onze banen, gerangschikt per album.',
    ],
    'en' => [
      'titel' => 'Photo albums | RC045 tracks and events',
      'omschrijving' => 'Photos of RC045 events and our tracks, sorted by album.',
    ],
    'de' => [
      'titel' => 'Fotoalbum | RC045-Strecken und Veranstaltungen',
      'omschrijving' => 'Fotos von RC045-Veranstaltungen und unseren Bahnen, nach Album sortiert.',
    ],
  ],

  'crawlerbaan' => [
    'pad' => '/crawlerbaan.html',
    'afbeelding' => '/images/crawlergroen.jpg',
    'nl' => ['titel' => 'RC-crawlerbaan in Kerkrade | RC045', 'omschrijving' => 'Ontdek het offroad crawlerparcours van RC045 in Eygelshoven (Kerkrade). Rijd met je elektrische crawler over obstakels en bekijk hoe je als gast kunt komen rijden.'],
    'en' => ['titel' => 'RC crawler course in South Limburg | RC045', 'omschrijving' => 'Explore RC045’s off-road crawler course in Eygelshoven, Kerkrade. Drive your electric crawler over obstacles and find out how to visit as a guest.'],
    'de' => ['titel' => 'RC-Crawler-Parcours bei Aachen | RC045', 'omschrijving' => 'Entdecke den Offroad-Crawler-Parcours von RC045 in Eygelshoven bei Kerkrade. Fahre mit deinem Elektro-Crawler über Hindernisse und informiere dich zum Gastfahren.'],
  ],

  'basherbaan' => [
    'pad' => '/basherbaan.html',
    'afbeelding' => '/images/basherbocht2.jpg',
    'nl' => ['titel' => 'RC-basherbaan en offroad rijden | RC045', 'omschrijving' => 'Rijd met je elektrische buggy of truggy op de offroad basherbaan van RC045 in Eygelshoven, Zuid-Limburg. Bekijk de baanregels en plan je bezoek.'],
    'en' => ['titel' => 'RC bashing and off-road track | RC045', 'omschrijving' => 'Drive your electric buggy or truggy on RC045’s off-road bashing track in Eygelshoven, South Limburg. Check the rules and plan your visit.'],
    'de' => ['titel' => 'RC-Basher- und Offroad-Strecke | RC045', 'omschrijving' => 'Fahre mit deinem Elektro-Buggy oder Truggy auf der Offroad-Basher-Strecke von RC045 in Eygelshoven. Beachte die Regeln und plane deinen Besuch.'],
  ],

  'jump-track' => [
    'pad' => '/jump-track.html',
    'afbeelding' => '/images/basherjump.jpg',
    'nl' => ['titel' => 'RC-jump-track met schans in Kerkrade | RC045', 'omschrijving' => 'Ontdek de RC-jump-track met schans bij RC045 in Eygelshoven. Oefen sprongen met elektrische RC-auto’s en lees de veiligheidsregels voor je bezoek.'],
    'en' => ['titel' => 'RC jump track in Kerkrade | RC045', 'omschrijving' => 'Discover the RC jump track at RC045 in Eygelshoven. Practise jumps with electric RC cars and read the safety rules before visiting.'],
    'de' => ['titel' => 'RC-Jump-Track bei Aachen | RC045', 'omschrijving' => 'Entdecke den RC-Jump-Track mit Schanze bei RC045 in Eygelshoven. Übe Sprünge mit Elektro-RC-Autos und lies vorab die Sicherheitsregeln.'],
  ],

  'gastrijden' => [
    'pad' => '/gastrijden.html',
    'afbeelding' => '/images/crawlergroep.jpg',
    'nl' => ['titel' => 'RC gastrijden in Zuid-Limburg | RC045', 'omschrijving' => 'Kom een dag gastrijden bij RC045 in Eygelshoven zonder lidmaatschap. Bekijk de actuele tarieven, openbare openingstijden en voorwaarden voor je eerste bezoek.'],
    'en' => ['titel' => 'Guest RC driving in South Limburg | RC045', 'omschrijving' => 'Visit RC045 in Eygelshoven for a day of guest driving without membership. Check current rates, public opening hours and conditions for your first visit.'],
    'de' => ['titel' => 'RC-Gastfahren bei Kerkrade und Aachen | RC045', 'omschrijving' => 'Komm zum Gastfahren zu RC045 in Eygelshoven, auch ohne Mitgliedschaft. Informiere dich über aktuelle Preise, öffentliche Öffnungszeiten und Bedingungen.'],
  ],

  // Staat op noindex (zie de robots-tag in bedankt.php) en hoort dus niet in
  // Google. De titel en de omschrijving staan hier toch, zodat een Duitse of
  // Engelse bezoeker na het aanmelden geen Nederlandse tabtitel krijgt.
  'bedankt' => [
    'pad' => '/bedankt.html',
    'nl' => [
      'titel' => 'Bedankt! – RC045 Bashers of the South',
      'omschrijving' => 'Betalingsinformatie en vervolgstappen voor je lidmaatschap bij RC045 Bashers of the South.',
    ],
    'en' => [
      'titel' => 'Thank you! – RC045 Bashers of the South',
      'omschrijving' => 'Payment information and next steps for your RC045 Bashers of the South membership.',
    ],
    'de' => [
      'titel' => 'Vielen Dank! – RC045 Bashers of the South',
      'omschrijving' => 'Zahlungsinformationen und nächste Schritte für deine Mitgliedschaft bei RC045 Bashers of the South.',
    ],
  ],

];

// De volledige URL van een pagina in een taal. Nederlands is de kale URL
// zonder parameter, zodat de bestaande, geindexeerde adressen niet wijzigen.
function rc045Url($pagina, $taal) {
  global $RC045_SITE, $RC045_PAGINAS;
  $pad = $RC045_PAGINAS[$pagina]['pad'];
  return $RC045_SITE . $pad . ($taal === 'nl' ? '' : (strpos($pad, '?') === false ? '?' : '&') . 'lang=' . $taal);
}

// Schrijft titel, meta description, de og- en twitter-tags, de canonical en de
// hreflang-verwijzingen uit voor de gevraagde pagina in de huidige taal.
// De id's op de description en de canonical blijven staan: setLang() in de
// pagina's grijpt daarnaar bij een taalwissel zonder herladen.
// $indexeerbaar op false laat de canonical en de hreflang-verwijzingen weg.
// Dat is voor pagina's met een noindex-tag: hreflang beschrijft een groep
// pagina's die als taalvarianten geindexeerd moeten worden, en die groep valt
// uit elkaar zodra de leden op noindex staan. Die tags suggereren dan iets wat
// er niet is. De og-tags blijven wel staan: die gebruiken de social scrapers,
// en die trekken zich niets van noindex aan.
function rc045SeoHead($pagina, $indexeerbaar = true, $i18nPagina = null) {
  global $RC045_PAGINAS, $RC045_TALEN, $RC045_SITE;

  if (!isset($RC045_PAGINAS[$pagina])) return; // onbekende pagina: liever niets dan een waarschuwing in de head
  $GLOBALS['RC045_SEO_PAGE'] = $pagina;
  rc045I18nInit($i18nPagina ?? $pagina);
  $taal = rc045Taal();
  $metadata = [];
  foreach (array_keys($RC045_TALEN) as $t) {
    $metadata[$t] = $RC045_PAGINAS[$pagina][$t];
    if (in_array($pagina, ['crawlerbaan','basherbaan','jump-track','gastrijden'], true)) {
      $prefix = 'landing_' . str_replace('-', '_', $pagina);
      foreach (['titel' => 'meta_title', 'omschrijving' => 'meta_description'] as $veld => $cmsVeld) {
        $waarde = rc045I18nCms('homepage', $prefix . '_' . $cmsVeld, $t);
        if (trim($waarde) !== '') $metadata[$t][$veld] = $waarde;
      }
    }
  }
  $p = $metadata[$taal];
  $titel = htmlspecialchars($p['titel'], ENT_QUOTES, 'UTF-8');
  $omschrijving = htmlspecialchars($p['omschrijving'], ENT_QUOTES, 'UTF-8');
  $url = htmlspecialchars(rc045Url($pagina, $taal), ENT_QUOTES, 'UTF-8');
  $afbeelding = rc045I18nEscape($RC045_SITE . ($RC045_PAGINAS[$pagina]['afbeelding'] ?? '/rc045-logo.png'));

  echo "  <title>$titel</title>\n";
  // De browser kan zonder reload van taal wisselen. Geef het gedeelde
  // taalscript daarom de drie server-side titels mee; dit verandert niets
  // aan SEO, maar houdt de tabtitel wel synchroon met de gekozen taal.
  foreach (array_keys($RC045_TALEN) as $t) {
    $liveTitel = htmlspecialchars($metadata[$t]['titel'], ENT_QUOTES, 'UTF-8');
    echo "  <meta name=\"rc045-title-$t\" content=\"$liveTitel\">\n";
    $liveDesc = htmlspecialchars($metadata[$t]['omschrijving'], ENT_QUOTES, 'UTF-8');
    $liveUrl = htmlspecialchars(rc045Url($pagina, $t), ENT_QUOTES, 'UTF-8');
    echo "  <meta name=\"rc045-description-$t\" content=\"$liveDesc\">\n";
    echo "  <meta name=\"rc045-url-$t\" content=\"$liveUrl\">\n";
  }
  echo "  <meta name=\"description\" id=\"meta-description\" content=\"$omschrijving\">\n";
  echo "  <meta property=\"og:title\" content=\"$titel\">\n";
  echo "  <meta property=\"og:description\" content=\"$omschrijving\">\n";
  echo "  <meta property=\"og:image\" content=\"$afbeelding\">\n";
  echo "  <meta property=\"og:url\" content=\"$url\">\n";
  echo "  <meta property=\"og:site_name\" content=\"RC045 – Bashers of the South\">\n";
  echo "  <meta property=\"og:type\" content=\"website\">\n";
  echo "  <meta property=\"og:locale\" content=\"{$RC045_TALEN[$taal]}\">\n";
  foreach ($RC045_TALEN as $t => $locale) {
    if ($t !== $taal) echo "  <meta property=\"og:locale:alternate\" content=\"$locale\">\n";
  }
  echo "  <meta name=\"twitter:card\" content=\"summary_large_image\">\n";
  echo "  <meta name=\"twitter:title\" content=\"$titel\">\n";
  echo "  <meta name=\"twitter:description\" content=\"$omschrijving\">\n";
  echo "  <meta name=\"twitter:image\" content=\"$afbeelding\">\n";
  if (!$indexeerbaar) return;

  echo "  <link rel=\"canonical\" href=\"$url\" id=\"canonical-link\">\n";
  foreach (array_keys($RC045_TALEN) as $t) {
    $h = htmlspecialchars(rc045Url($pagina, $t), ENT_QUOTES, 'UTF-8');
    echo "  <link rel=\"alternate\" hreflang=\"$t\" href=\"$h\">\n";
  }
  $standaard = htmlspecialchars(rc045Url($pagina, 'nl'), ENT_QUOTES, 'UTF-8');
  echo "  <link rel=\"alternate\" hreflang=\"x-default\" href=\"$standaard\">\n";
}
