<?php
// Publieke content: lees uitsluitend de drie bekende CMS-bestanden.
// Geen schrijfoperaties bij publieke verzoeken.
function rc045ContentRead($type) {
    if (!in_array($type, ['nieuws', 'agenda', 'fotoboek', 'media'], true)) return [];
    $path = __DIR__ . '/data/' . $type . '.json';
    $raw = is_readable($path) ? @file_get_contents($path) : false;
    $data = $raw === false ? null : json_decode($raw, true);
    if (!is_array($data)) return [];
    if ($type === 'fotoboek') {
        return array_values(array_filter(is_array($data['albums'] ?? null) ? $data['albums'] : [], static fn($a) =>
            is_array($a) && empty($a['verborgen']) && rc045ContentSegment($a['slug'] ?? null)));
    }
    if ($type === 'media') return array_values(array_filter($data, static fn($item) => is_array($item) && trim(rc045ContentText($item['title'] ?? null)) !== ''));
    return rc045ContentWithIds($data);
}
function rc045ContentText($value, $lang = 'nl') {
    if (is_string($value)) return $value;
    if (!is_array($value)) return '';
    $text = $value[$lang] ?? '';
    return is_string($text) && trim($text) !== '' ? $text : (is_string($value['nl'] ?? null) ? $value['nl'] : '');
}
function rc045ContentValidId($id) {
    return is_string($id) && preg_match('/^[a-f0-9]{24}$/D', $id);
}
function rc045ContentWithIds($items) {
    $out = []; $used = [];
    // Eerst bestaande IDs reserveren, zodat oudere items deze niet kunnen overnemen.
    foreach ($items as $item) {
        if (is_array($item) && rc045ContentValidId($item['id'] ?? null)) $used[$item['id']] = true;
    }
    $assigned = [];
    foreach ($items as $item) {
        if (!is_array($item) || trim(rc045ContentText($item['title'] ?? null)) === '') continue;
        $id = $item['id'] ?? null;
        if (!rc045ContentValidId($id) || isset($assigned[$id])) {
            $base = (string) ($item['date'] ?? '') . "\n" . rc045ContentText($item['title']);
            $n = 0;
            do { $id = substr(hash('sha256', $base . "\n" . $n++), 0, 24); }
            while (isset($used[$id]) || isset($assigned[$id]));
        }
        $item['id'] = $id;
        $assigned[$id] = true;
        $out[] = $item;
    }
    return $out;
}
function rc045ContentSaveId($id, &$used) {
    if (!rc045ContentValidId($id) || isset($used[$id])) {
        do { $id = bin2hex(random_bytes(12)); } while (isset($used[$id]));
    }
    $used[$id] = true;
    return $id;
}
function rc045ContentSegment($value) {
    return is_string($value) && $value !== '' && $value !== '.' && $value !== '..'
        && !str_contains($value, '/') && !str_contains($value, chr(92)) && !preg_match('/[\x00-\x1f\x7f]/', $value);
}
function rc045ContentDate($date) {
    if (!is_string($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $m)) return '';
    return checkdate((int)$m[2], (int)$m[3], (int)$m[1]) ? $date : '';
}
function rc045ContentDateParts($date, $lang) {
    $date = rc045ContentDate($date);
    if ($date === '') return ['', '', ''];
    [$year, $month, $day] = explode('-', $date);
    $months = [
        'nl' => ['jan','feb','mrt','apr','mei','jun','jul','aug','sep','okt','nov','dec'],
        'en' => ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        'de' => ['Jan.','Feb.','März','Apr.','Mai','Juni','Juli','Aug.','Sep.','Okt.','Nov.','Dez.'],
    ];
    return [(string)(int)$day, $months[$lang][(int)$month-1], $year];
}
function rc045ContentDateLabel($date, $lang) {
    [$day,$month,$year] = rc045ContentDateParts($date,$lang);
    return $day === '' ? '' : $day . ($lang === 'de' ? '. ' : ' ') . $month . ' ' . $year;
}
function rc045ContentPath($type, $item) {
    if ($type === 'fotoboek') return 'fotoboek.html?album=' . rawurlencode($item['slug']);
    return ($type === 'nieuws' ? 'bericht.html' : 'activiteit.html') . '?id=' . rawurlencode($item['id']);
}
function rc045ContentFind($type, $id) {
    if (!is_string($id) || $id === '') return null;
    foreach (rc045ContentRead($type) as $item) {
        if (($type === 'fotoboek' ? $item['slug'] : $item['id']) === $id) return $item;
    }
    return null;
}
function rc045ContentExternal($value) {
    if (!is_string($value) || !filter_var($value, FILTER_VALIDATE_URL)) return '';
    return in_array(strtolower(parse_url($value, PHP_URL_SCHEME) ?? ''), ['http','https'], true) ? $value : '';
}
function rc045ContentJson($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
}
function rc045ContentCards($type, $items, $lang) {
    $e = 'rc045I18nEscape';
    $dict = rc045I18nDictionaries()['index'][$lang];
    ob_start();
    foreach ($items as $item) {
        $title = rc045ContentText($item['title'] ?? '', $lang);
        $desc = rc045ContentText($item['desc'] ?? '', $lang);
        $href = rc045I18nHref(rc045ContentPath($type, $item), $lang);
        $date = rc045ContentDate($item['date'] ?? '');
        if ($type === 'nieuws') {
            $external = rc045ContentExternal($item['link'] ?? '');
            ?><div class="nieuws-card">
              <?php if ($date !== ''): ?><time class="nieuws-card-date" datetime="<?= $e($date) ?>"><?= $e(rc045ContentDateLabel($date,$lang)) ?></time><?php endif; ?>
              <h3><a class="content-card-title" href="<?= $href ?>"><?= $e($title) ?></a></h3>
              <?php if ($desc !== ''): ?><p><?= $e($desc) ?></p><?php endif; ?>
              <?php if ($external !== ''): ?><a class="nieuws-card-link" href="<?= $e($external) ?>" target="_blank" rel="noopener"><?= $e(rc045ContentText($item['linktekst'] ?? '',$lang) ?: $dict['nieuws.meer']) ?></a><?php endif; ?>
            </div><?php
        } else {
            $tag = in_array($item['tag'] ?? '', ['opendag','leden','wedstrijd'],true) ? $item['tag'] : 'leden';
            [$day,$month] = rc045ContentDateParts($date,$lang);
            $class = $tag === 'opendag' ? 'open-dag' : $tag;
            ?><div class="agenda-card<?= !empty($item['past']) ? ' afgelopen' : '' ?>">
              <div class="agenda-card-date"><span class="agenda-card-day"><?= $e($day) ?></span><span class="agenda-card-month"><?= $e($month) ?></span></div>
              <span class="agenda-card-tag <?= $class ?>"><?= $e($dict['agenda.tag.'.$tag]) ?></span>
              <h3><a class="content-card-title" href="<?= $href ?>"><?= $e($title) ?></a></h3>
              <p><?= $e($desc) ?></p>
              <div class="agenda-card-time"><?= $e(!empty($item['time']) ? '🕙 '.$item['time'] : '') ?></div>
              <?php if (!empty($item['past'])): ?><span class="agenda-card-past-badge"><?= $e($dict['agenda.past']) ?></span><?php endif; ?>
            </div><?php
        }
    }
    return ob_get_clean();
}
function rc045AlbumItems($album) {
    return array_values(array_filter(is_array($album['photos'] ?? null) ? $album['photos'] : [], static fn($p) =>
        is_array($p) && rc045ContentSegment($p['file'] ?? null)));
}
function rc045AlbumCover($album) {
    if (rc045ContentSegment($album['cover'] ?? null)) return $album['cover'];
    foreach (rc045AlbumItems($album) as $p) {
        if (($p['type'] ?? '') === 'video' && rc045ContentSegment($p['poster'] ?? null)) return $p['poster'];
    }
    return '';
}
function rc045AlbumAsset($album, $file, $thumb = false) {
    if (!rc045ContentSegment($album['slug'] ?? null) || !rc045ContentSegment($file)) return '';
    return 'images/fotoboek/' . rawurlencode($album['slug']) . '/' . ($thumb ? 'thumbs/' : '') . rawurlencode($file);
}
function rc045AlbumTitle($album,$lang) {
    return rc045ContentText($album['title'] ?? '',$lang) ?: $album['slug'];
}
function rc045AlbumGrid($albums, $lang) {
    $e = 'rc045I18nEscape'; $dict = rc045I18nDictionaries()['fotoboek'][$lang];
    ob_start();
    if (!$albums): ?><p class="album-empty"><?= $e($dict['fotoboek.empty']) ?></p><?php endif;
    foreach ($albums as $album):
        $cover = rc045AlbumCover($album);
        $date = rc045ContentDateLabel($album['date'] ?? '',$lang);
        ?><a class="album-card" href="<?= rc045I18nHref(rc045ContentPath('fotoboek',$album),$lang) ?>">
          <?php if ($cover !== ''): ?><img src="<?= $e(rc045AlbumAsset($album,$cover,true)) ?>" alt="" loading="lazy" decoding="async">
          <?php else: ?><div class="album-card-placeholder" aria-hidden="true">🎬</div><?php endif; ?>
          <div class="album-caption"><div class="album-card-title"><?= $e(rc045AlbumTitle($album,$lang)) ?></div><div class="album-card-count"><?= count(rc045AlbumItems($album)) ?> <?= $e($dict['footer.photos'].($date !== '' ? ' · '.$date : '')) ?></div></div>
        </a><?php
    endforeach;
    return ob_get_clean();
}
function rc045AlbumPhotos($album,$lang) {
    $e = 'rc045I18nEscape'; $title = rc045AlbumTitle($album,$lang);
    ob_start();
    foreach (rc045AlbumItems($album) as $photo):
        $caption = rc045ContentText($photo['caption'] ?? '',$lang) ?: $title;
        $url = rc045AlbumAsset($album,$photo['file']);
        $width = max(0,(int)($photo['width'] ?? 0)); $height = max(0,(int)($photo['height'] ?? 0));
        $dims = $width && $height ? ' width="'.$width.'" height="'.$height.'"' : '';
        if (($photo['type'] ?? '') === 'video'):
            $poster = rc045AlbumAsset($album,$photo['poster'] ?? '',true);
            ?><div class="photo-video"><video controls preload="metadata" playsinline<?= $dims ?><?= $poster !== '' ? ' poster="'.$e($poster).'"' : '' ?>><source src="<?= $e($url) ?>" type="video/mp4"></video><div class="photo-video-caption"><?= $e($caption) ?></div></div><?php
        else:
            ?><a href="<?= $e($url) ?>" data-pswp-width="<?= $width ?>" data-pswp-height="<?= $height ?>" data-pswp-caption="<?= $e($caption) ?>" target="_blank" rel="noopener"><img src="<?= $e(rc045AlbumAsset($album,$photo['file'],true)) ?>" alt="<?= $e($caption) ?>" loading="lazy" decoding="async"<?= $dims ?>></a><?php
        endif;
    endforeach;
    return ob_get_clean();
}
function rc045ContentMeta($type,$item) {
    $meta = ['pad'=>'/'.rc045ContentPath($type,$item)];
    if ($type === 'fotoboek' && rc045AlbumCover($item) !== '') $meta['afbeelding'] = '/'.rc045AlbumAsset($item,rc045AlbumCover($item),true);
    foreach (['nl','en','de'] as $lang) {
        $title = $type === 'fotoboek' ? rc045AlbumTitle($item,$lang) : rc045ContentText($item['title'],$lang);
        $desc = rc045ContentText($item[$type === 'fotoboek' ? 'beschrijving' : 'desc'] ?? '',$lang);
        $meta[$lang] = ['titel'=>$title.' | RC045','omschrijving'=>$desc !== '' ? $desc : $title.' | RC045'];
    }
    return $meta;
}

function rc045MediaCards($items,$lang) {
    $e = 'rc045I18nEscape';
    $months = [
        'nl'=>['januari','februari','maart','april','mei','juni','juli','augustus','september','oktober','november','december'],
        'en'=>['January','February','March','April','May','June','July','August','September','October','November','December'],
        'de'=>['Januar','Februar','März','April','Mai','Juni','Juli','August','September','Oktober','November','Dezember']
    ];
    ob_start();
    foreach ($items as $item):
        $date = rc045ContentDate($item['date'] ?? '');
        $label = '';
        if ($date !== '') {
            [$y,$m,$d] = explode('-',$date);
            $label = (int)$d.($lang === 'de' ? '. ' : ' ').$months[$lang][(int)$m-1].' '.$y;
        }
        $link = rc045ContentExternal($item['link'] ?? '');
        ?><div class="media-card"><div class="media-logo"><?= $e($item['icoon'] ?? '📺') ?></div><div class="media-body">
          <div class="media-date"><?= $e($label) ?></div><div class="media-source"><?= $e($item['bron'] ?? '') ?></div>
          <h2 class="media-title"><?= $e(rc045ContentText($item['title'],$lang)) ?></h2>
          <div class="media-desc"><?= $e(rc045ContentText($item['desc'] ?? '',$lang)) ?></div>
          <?php if ($link !== ''): ?><a class="media-link" href="<?= $e($link) ?>" target="_blank" rel="noopener noreferrer"><?= $e(rc045ContentText($item['linktekst'] ?? '',$lang) ?: rc045I18nDictionaries()['index'][$lang]['content.more']) ?></a><?php endif; ?>
        </div></div><?php
    endforeach;
    return ob_get_clean();
}
