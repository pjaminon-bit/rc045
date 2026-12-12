<?php
// Metadata is public. Read only the existing homepage CMS file, without writes.
function rc045SeoReadOverrides($path = null) {
    $path = $path ?? __DIR__ . '/data/homepage.json';
    if (!file_exists($path)) return [];
    $raw = @file_get_contents($path);
    $data = $raw === false ? null : json_decode($raw,true);
    return is_array($data) ? $data : null;
}
function rc045SeoKeys($page,$definition) {
    $path = $definition['pad'];
    $landing = in_array($page,['crawlerbaan','basherbaan','jump-track','gastrijden'],true) && strpos($path,'?') === false;
    $prefix = $landing ? 'landing_'.str_replace('-','_',$page) :
        'seo_'.(strpos($path,'?') !== false ? 'item_'.hash('sha256',$path) : str_replace('-','_',$page));
    return ['titel'=>$prefix.'_meta_title','omschrijving'=>$prefix.'_meta_description','afbeelding'=>$prefix.'_image'];
}
function rc045SeoStorageKey($key) {
    return is_string($key) && (preg_match('/^seo_(?:[a-z_]+|item_[a-f0-9]{64})_(?:meta_title|meta_description|image)$/D',$key)
        || preg_match('/^landing_(?:crawlerbaan|basherbaan|jump_track|gastrijden)_(?:meta_title|meta_description|image)$/D',$key));
}
function rc045SeoDefaultImage($definition) {
    return $definition['afbeelding'] ?? '/rc045-logo.png';
}
function rc045SeoImageChoices($definition) {
    // No remote URL input, uploads, private files or arbitrary filesystem access.
    $choices = [
        '/rc045-logo.png'=>'RC045-logo',
        '/images/crawlergroen.jpg'=>'Crawlerbaan',
        '/images/basherbocht2.jpg'=>'Basherbaan',
        '/images/basherjump.jpg'=>'Jump-track',
        '/images/crawlergroep.jpg'=>'Crawlergroep',
    ];
    $default = rc045SeoDefaultImage($definition);
    $choices[$default] = $choices[$default] ?? 'Standaardafbeelding van deze pagina';
    // Only list existing static images; the page default remains selectable.
    return array_filter($choices, static fn($label,$path) => $path === $default || is_file(__DIR__.rawurldecode($path)), ARRAY_FILTER_USE_BOTH);
}
function rc045SeoRawText($raw,$key,$lang) {
    $value = $raw[$key] ?? [];
    return is_array($value) && is_string($value[$lang] ?? null) ? trim($value[$lang]) : '';
}
function rc045SeoEffective($page,$definition,$raw = null) {
    $raw = $raw ?? rc045SeoReadOverrides() ?? [];
    $keys = rc045SeoKeys($page,$definition);
    $effective = [];
    foreach (['nl','en','de'] as $lang) {
        $effective[$lang] = $definition[$lang];
        foreach (['titel','omschrijving'] as $field) {
            $value = rc045SeoRawText($raw,$keys[$field],$lang);
            // Maintain the established Dutch fallback for existing landing CMS values.
            if ($value === '') $value = rc045SeoRawText($raw,$keys[$field],'nl');
            if ($value !== '') $effective[$lang][$field] = $value;
        }
    }
    $image = $raw[$keys['afbeelding']] ?? '';
    $effective['afbeelding'] = is_string($image) && isset(rc045SeoImageChoices($definition)[$image])
        ? $image : rc045SeoDefaultImage($definition);
    return $effective;
}
function rc045SeoLength($text) {
    return function_exists('mb_strlen') ? mb_strlen($text,'UTF-8') : (preg_match_all('/./us',$text,$m) ?: 0);
}
function rc045SeoCatalog() {
    global $RC045_PAGINAS;
    $labels = ['index'=>'Homepage','aanmelden'=>'Aanmelden','ontstaan'=>'Ontstaan','baanreglement'=>'Baanreglement',
        'media'=>'Media','fotoboek'=>'Fotoboek','crawlerbaan'=>'Crawlerbaan','basherbaan'=>'Basherbaan',
        'jump-track'=>'Jump-track','gastrijden'=>'Gastrijden','bedankt'=>'Bedankt-pagina'];
    $out = [];
    foreach ($RC045_PAGINAS as $page=>$definition) {
        if (!isset($labels[$page])) continue;
        $out[$page] = ['page'=>$page,'label'=>$labels[$page],'definition'=>$definition,'indexeerbaar'=>$page!=='bedankt','group'=>'Vaste pagina’s'];
    }
    foreach (['nieuws'=>'Nieuws','agenda'=>'Agenda','fotoboek'=>'Fotoalbums'] as $type=>$group) {
        foreach (rc045ContentRead($type) as $item) {
            $definition = rc045ContentMeta($type,$item);
            $page = $type==='nieuws'?'bericht':($type==='agenda'?'activiteit':'fotoboek');
            $id = 'item_'.hash('sha256',$definition['pad']);
            $out[$id] = ['page'=>$page,'label'=>$type==='fotoboek'?rc045AlbumTitle($item,'nl'):rc045ContentText($item['title']),
                'definition'=>$definition,'indexeerbaar'=>true,'group'=>$group];
        }
    }
    return $out;
}
function rc045SeoWarnings($catalog,$raw) {
    $out = []; $seen = [];
    foreach ($catalog as $id=>$row) {
        $out[$id] = [];
        if (!$row['indexeerbaar']) continue;
        $meta = rc045SeoEffective($row['page'],$row['definition'],$raw);
        foreach (['nl','en','de'] as $lang) {
            foreach (['titel'=>60,'omschrijving'=>160] as $field=>$limit) {
                $value = trim($meta[$lang][$field]);
                $label = strtoupper($lang).' '.($field==='titel'?'titel':'omschrijving');
                if ($value==='') $out[$id][] = $label.' ontbreekt';
                elseif (rc045SeoLength($value)>$limit) $out[$id][] = $label.' langer dan '.$limit.' tekens';
                if ($value!=='') {
                    $normal = preg_replace('/\s+/u',' ',trim($value));
                    $normal = function_exists('mb_strtolower') ? mb_strtolower($normal,'UTF-8') : strtolower($normal);
                    $seen[$lang][$field][$normal][] = $id;
                }
            }
        }
    }
    foreach ($seen as $lang=>$fields) foreach ($fields as $field=>$values) foreach ($values as $ids) {
        if (count($ids)>1) foreach ($ids as $id) $out[$id][] = strtoupper($lang).' '.($field==='titel'?'titel':'omschrijving').' komt ook op een andere pagina voor';
    }
    return $out;
}
// Save helper accepts only an existing catalog entry and known fields. The
// caller owns authorization, CSRF, the existing data lock and backup/write.
function rc045SeoApply($raw,$row,$input) {
    if (!is_array($raw) || !is_array($input)) throw new InvalidArgumentException('Ongeldige SEO-invoer.');
    $definition = $row['definition']; $keys = rc045SeoKeys($row['page'],$definition);
    $next = $raw;
    foreach (['titel'=>100,'omschrijving'=>600] as $field=>$limit) {
        if (!is_array($input[$field] ?? null)) throw new InvalidArgumentException('Onvolledige SEO-invoer.');
        $values = [];
        foreach (['nl','en','de'] as $lang) {
            if (!is_string($input[$field][$lang] ?? null)) throw new InvalidArgumentException('Onvolledige taalvelden.');
            $value = trim($input[$field][$lang]);
            if (rc045SeoLength($value)>$limit) throw new InvalidArgumentException('Een SEO-veld is te lang.');
            $values[$lang] = $value;
        }
        if (implode('',$values)==='') unset($next[$keys[$field]]);
        else $next[$keys[$field]] = $values;
    }
    $image = $input['afbeelding'] ?? null;
    if (!is_string($image) || ($image!=='' && !isset(rc045SeoImageChoices($definition)[$image]))) throw new InvalidArgumentException('Kies een beschikbare afbeelding.');
    if ($image==='') unset($next[$keys['afbeelding']]);
    else $next[$keys['afbeelding']] = $image;
    return $next;
}
