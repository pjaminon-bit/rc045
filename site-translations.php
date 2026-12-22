<?php
// De publieke woordenboeken zijn gedeeld door PHP en JavaScript.
// Lees alleen bekende, publieke CMS-bestanden; nooit schrijfoperaties.
function rc045I18nInit($pagina) {
    $GLOBALS['RC045_I18N_PAGE'] = $pagina;
}

function rc045I18nDictionaries() {
    static $woorden = null;
    if ($woorden === null) {
        $raw = file_get_contents(__DIR__ . '/site-translations.json');
        $woorden = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    }
    return $woorden;
}

function rc045I18nPage() {
    return $GLOBALS['RC045_I18N_PAGE'] ?? 'index';
}

function rc045I18nJson() {
    return json_encode(rc045I18nDictionaries()[rc045I18nPage()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
}

function rc045I18nEscape($tekst) {
    return htmlspecialchars((string) $tekst, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function rc045I18nCms($bestand, $veld, $taal = null) {
    static $cache = [];
    $toegestaan = ['homepage', 'aanmelden', 'ontstaan', 'media-pagina', 'fotoboek-pagina', 'baanreglement', 'bedankt'];
    if (!in_array($bestand, $toegestaan, true)) return '';
    if (!array_key_exists($bestand, $cache)) {
        $pad = __DIR__ . '/data/' . $bestand . '.json';
        $raw = is_readable($pad) ? @file_get_contents($pad) : false;
        $data = $raw === false ? null : json_decode($raw, true);
        $cache[$bestand] = is_array($data) ? $data : [];
    }
    $bron = $cache[$bestand][$veld] ?? null;
    if (!is_array($bron)) return '';
    $taal = $taal ?? rc045Taal();
    $tekst = $bron[$taal] ?? '';
    if (is_string($tekst) && trim($tekst) !== '') return $tekst;
    return is_string($bron['nl'] ?? null) ? $bron['nl'] : '';
}

function rc045I18nCmsText($id, $standaard) {
    $nav = [
        'nav-about'=>'nav_about', 'footer-link-about'=>'nav_about', 'nav-membership'=>'nav_membership',
        'nav-track'=>'nav_track', 'nav-location'=>'nav_location', 'nav-photobook'=>'nav_photobook',
        'nav-contact'=>'nav_contact', 'footer-link-contact'=>'nav_contact', 'nav-join'=>'nav_join',
        'footer-brand-text'=>'footer_brand', 'footer-nav-title'=>'footer_nav', 'footer-link-origin'=>'footer_origin',
        'footer-link-media'=>'footer_media', 'footer-link-photobook'=>'footer_photobook',
        'footer-link-calendar'=>'footer_calendar', 'footer-join-title'=>'footer_join',
        'footer-link-become'=>'footer_become', 'footer-link-guesttag'=>'guest_tag',
        'footer-link-rules'=>'footer_rules', 'footer-link-sponsor'=>'footer_sponsor',
        'footer-sponsors-title'=>'footer_sponsors_title', 'footer-credit-text'=>'footer_credit',
    ];
    if (isset($nav[$id])) {
        $tekst = rc045I18nCms('homepage', $nav[$id]);
        return $tekst !== '' ? $tekst : $standaard;
    }
    $pagina = rc045I18nPage();
    $veld = '';
    $bestand = $pagina;
    if ($pagina === 'index') {
        $bestand = 'homepage';
        $velden = [
            'hero_intro','hero_btn_member','hero_btn_more','update_label','info_hours','info_location','info_membership','info_weather',
            'about_label','about_title','about_p1','about_p2','about_medialink','about_storylink','about_photos_title',
            'feat1_title','feat1_text','feat2_title','feat2_text','feat3_title','feat3_text','feat4_title','feat4_text',
            'track_label','track_title','track_p1','track_p2','track_region', 'visit_title', 'visit_intro', 'visit_q1', 'visit_a1', 'visit_q2', 'visit_a2', 'visit_q3', 'visit_a3', 'visit_q4', 'visit_a4', 'visit_q5', 'visit_a5','track_f1','track_f2','track_f3','track_f4','track_f5','track_detail_1','track_detail_2','track_detail_3',
            'hours_title','hours_sat','hours_sun','hours_wed','hours_weather','hours_note_attention','hours_note_text',
            'rules_sub','rules_link','rule1_title','rule1_text','rule2_title','rule2_text','rule3_title','rule3_text',
            'rule4_title','rule4_text','rule5_title','rule5_text','rule6_title','rule6_text','rule7_title','rule7_text',
            'nieuws_sub','agenda_sub','pricing_title','pricing_sub','guest_title','guest_text','guest_adult','guest_youth',
            'guest_group','guest_btn','member_title','member_text','member_youth','member_senior','member_fee','member_btn',
            'loc_title','addr_title','addr_text','addr_route','instagram_soon','contact_label','contact_title','contact_text',
            'form_name','form_email','form_phone','form_subject','form_select','form_opt1','form_opt4','form_opt5','form_message','form_send',
        ];
        $veld = $id === 'form-btn' ? 'form_send' : (str_starts_with($id, 'hp-') ? str_replace('-', '_', substr($id, 3)) : '');
    } elseif ($pagina === 'aanmelden') {
        $velden = ['hero_title','hero_sub','contrib_placeholder','form_personal','form_address','form_contact','form_agreement','success_title','success_sub','faq_title'];
        $veld = str_starts_with($id, 'am-') ? str_replace('-', '_', substr($id, 3)) : '';
    } elseif ($pagina === 'ontstaan') {
        $velden = ['hero_sub','story_p1','story_p2','story_p3','story_p4','story_p5','story_p6','story_p7'];
        $veld = str_starts_with($id, 'ont-') ? str_replace('-', '_', substr($id, 4)) : '';
    } elseif ($pagina === 'media' || $pagina === 'fotoboek') {
        $bestand = $pagina . '-pagina';
        $velden = ['hero_sub'];
        $veld = $id === ($pagina === 'media' ? 'mt-hero-sub' : 'ft-hero-sub') ? 'hero_sub' : '';
    } elseif ($pagina === 'baanreglement') {
        $velden = ['hero_sub','intro_bold','intro_text'];
        for ($i = 1; $i <= 10; $i++) $velden[] = 'a' . $i . '_title';
        $veld = str_starts_with($id, 'br-') ? str_replace('-', '_', substr($id, 3)) : '';
    } elseif ($pagina === 'bedankt') {
        // De algemene titel/intro blijft algemeen zolang er geen persoonlijke
        // aanmeldbevestiging uit de browsersessie beschikbaar is.
        $velden = ['stap2','stap3','iban_title','iban_name','btn_home','btn_location'];
        $veld = str_starts_with($id, 'bd-') ? str_replace('-', '_', substr($id, 3)) : '';
    } else {
        return $standaard;
    }
    if (!in_array($veld, $velden, true)) return $standaard;
    $tekst = rc045I18nCms($bestand, $veld);
    if ($tekst === '') return $standaard;
    if ($pagina === 'index') {
        if ($veld === 'member_senior') $tekst = str_ireplace(['seniorlid','senior member','seniorenmitglied'], ['Lid','Member','Mitglied'], $tekst);
        if ($veld === 'member_btn' && preg_match('/^(?:Ik wil graag lid worden!|I would like to become a member!|Ich möchte gerne Mitglied werden!)\s*→?\s*$/iu', trim($tekst))) {
            return rc045I18nDictionaries()['index'][rc045Taal()]['member.btn'];
        }
        if ($veld === 'guest_btn' || $veld === 'member_btn') $tekst = trim(preg_replace('/\s*→\s*$/u', '', $tekst));
    }
    return $tekst;
}

function rc045I18nText($sleutel, $fallback = '', $id = '') {
    $pagina = rc045I18nPage();
    $taal = rc045Taal();
    $woorden = rc045I18nDictionaries()[$pagina];
    // De Nederlandse HTML blijft de bestaande fallback (soms wijkt deze
    // bewust af van oudere woordenboekteksten).
    $tekst = html_entity_decode($fallback, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if ($taal !== 'nl' && isset($woorden[$taal][$sleutel]) && $woorden[$taal][$sleutel] !== '') {
        $tekst = $woorden[$taal][$sleutel];
    }
    if ($id !== '') $tekst = rc045I18nCmsText($id, $tekst);
    // De bestaande aanmeld- en bedanklogica vult jaartokens in, ook voor
    // persoonlijke betaalgegevens uit de browsersessie. Niets veranderen
    // aan die berekening of aan de teksttokens.
    if ($pagina === 'aanmelden' && isset($GLOBALS['tarieven'])) {
        $t = $GLOBALS['tarieven'];
        $tekst = strtr($tekst, [
            '{betaaljaren}' => (string) $t['betaaljaren'], '{jaar}' => (string) $t['jaar'],
            '{jaarnext}' => (string) ($t['jaar'] + 1), '{leeftijd}' => (string) $t['grens'],
            '{leeftijdplus}' => (string) ($t['grens'] + 1),
        ]);
    }
    return rc045I18nEscape($tekst);
}

// Bouw eerst de ruwe URL. HTML- en XML-escaping horen bij de uitvoer.
function rc045I18nUrl($href, $taal) {
    $delen = explode('#', $href, 2);
    $pad = $delen[0] === 'index.html' ? './' : $delen[0];
    $url = $pad . ($taal === 'nl' ? '' : (strpos($pad, '?') === false ? '?' : '&') . 'lang=' . $taal);
    if (isset($delen[1])) $url .= '#' . $delen[1];
    return $url;
}

function rc045I18nHref($href, $taal = null) {
    return rc045I18nEscape(rc045I18nUrl($href, $taal ?? rc045Taal()));
}

function rc045I18nLanguageHref($taal) {
    $pagina = $GLOBALS['RC045_SEO_PAGE'] ?? rc045I18nPage();
    $pad = $GLOBALS['RC045_PAGINAS'][$pagina]['pad'] ?? null;
    return rc045I18nHref($pad === '/' ? './' : ($pad !== null ? ltrim($pad, '/') : $pagina . '.html'), $taal);
}

// Zelfde vlaggen als het bestaande taalmenu, ook zichtbaar zonder JS.
function rc045I18nFlag($taal) {
    $vlaggen = [
        'nl' => '<rect width="30" height="6.67" fill="#AE1C28"/><rect y="6.67" width="30" height="6.66" fill="#fff"/><rect y="13.33" width="30" height="6.67" fill="#21468B"/>',
        'en' => '<rect width="30" height="20" fill="#00247d"/><path d="M0,0 30,20 M30,0 0,20" stroke="#fff" stroke-width="4"/><path d="M0,0 30,20 M30,0 0,20" stroke="#cf142b" stroke-width="2"/><path d="M15,0 V20 M0,10 H30" stroke="#fff" stroke-width="7"/><path d="M15,0 V20 M0,10 H30" stroke="#cf142b" stroke-width="4"/>',
        'de' => '<rect width="30" height="6.67" fill="#000"/><rect y="6.67" width="30" height="6.66" fill="#DD0000"/><rect y="13.33" width="30" height="6.67" fill="#FFCE00"/>',
    ];
    return '<svg viewBox="0 0 30 20" width="20" height="14">' . ($vlaggen[$taal] ?? $vlaggen['nl']) . '</svg>';
}

function rc045I18nParagraphs($bestand, $veld) {
    $tekst = rc045I18nCms($bestand, $veld);
    if (trim($tekst) === '') return '';
    $html = '';
    foreach (preg_split('/\n\s*\n/u', $tekst) as $alinea) {
        if (trim($alinea) !== '') $html .= '<p>' . rc045I18nEscape(trim($alinea)) . '</p>';
    }
    return $html;
}

/** Zelfde tekst, volgorde en linkvorming als renderNotities() in homepage.js. */
function rc045I18nNotes($veld, $sleutel, $taal = null, $contactOpHomepage = false) {
    $taal = $taal ?? rc045Taal();
    $tekst = rc045I18nCms('homepage', $veld, $taal);
    if (trim($tekst) === '') $tekst = rc045I18nDictionaries()['index'][$taal][$sleutel];
    $regels = array_values(array_filter(array_map('trim', preg_split('/\r?\n/u', $tekst)), static fn($s) => $s !== ''));
    if (count($regels) > 1) $regels[] = array_shift($regels);
    $html = '';
    $contact = ['nl' => 'contactformulier', 'en' => 'contact form', 'de' => 'Kontaktformular'][$taal];
    $afkortingen = ['i.v.m.', 'bijv.', 'o.a.', 'ca.', 'evt.', 'nr.', 'incl.', 'excl.', 'max.', 'min.', 'dhr.', 'mevr.'];
    foreach ($regels as $regel) {
        // Splits enkel na een punt en vóór een hoofdletter, niet na afkortingen.
        $delen = preg_split('/(?<=\.)\s+(?=[A-Z\x{00C0}-\x{00D6}\x{00D8}-\x{00DE}])/u', $regel);
        $punten = [];
        foreach ($delen as $deel) {
            if ($punten) {
                $vorige = $punten[count($punten)-1];
                preg_match('/\S+$/u', $vorige, $m);
                $laatste = strtolower($m[0] ?? '');
                if (in_array($laatste, $afkortingen, true) || preg_match('/\.[a-z]{2,4}\.$/', $laatste)) {
                    $punten[count($punten)-1] .= ' ' . $deel;
                    continue;
                }
            }
            $punten[] = $deel;
        }
        foreach ($punten as $punt) {
            if (trim($punt) === '') continue;
            $veilig = rc045I18nEscape(trim($punt));
            $veilig = preg_replace('/([A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})/', '<a href="mailto:$1">$1</a>', $veilig);
            $contactHref = $contactOpHomepage ? rc045I18nHref('./#contact', $taal) : '#contact';
            $veilig = preg_replace('/(' . preg_quote($contact, '/') . ')/iu', '<a href="' . $contactHref . '">$1</a>', $veilig, 1);
            $html .= '<li>' . $veilig . '</li>';
        }
    }
    return $html;
}


/** Gedeelde homepage-inhoud in de gevraagde taal; één bron voor beide weergaven. */
function rc045HomepageSharedText($veld, $sleutel, $taal) {
    $tekst = rc045I18nCms('homepage', $veld, $taal);
    if (trim($tekst) !== '') return $tekst;
    return rc045I18nDictionaries()['index'][$taal][$sleutel];
}
