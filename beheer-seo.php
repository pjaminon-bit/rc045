<?php
if (!defined('RC045_BEHEER_MODULES') || !in_array('seo',$toegestaneTabs ?? [],true)) { http_response_code(404); exit; }
$seoCatalog = rc045SeoCatalog();
$seoRaw = rc045SeoReadOverrides($homepageBestand) ?? [];
$seoWarnings = rc045SeoWarnings($seoCatalog,$seoRaw);
$seoIndexable = count(array_filter($seoCatalog,static fn($r)=>$r['indexeerbaar']));
$seoWarningCount = count(array_filter($seoWarnings));
$seoE = 'rc045I18nEscape';
?>
<div class="tab-paneel" id="tab-seo">
  <div class="kaart">
    <h1>SEO</h1>
    <p class="sub">Zoekresultaten en deelinformatie voor alle publieke pagina’s. De website-inhoud blijft in de bestaande CMS-onderdelen.</p>
    <?php if (isset($melding['seo'])): ?><div class="melding <?= $seoE($meldingType['seo']) ?>" role="status"><?= $seoE($melding['seo']) ?></div><?php endif; ?>
    <div class="seo-metrics">
      <div><strong><?= $seoIndexable ?></strong><span>Indexeerbare pagina’s</span></div>
      <div><strong><?= $seoIndexable*3 ?></strong><span>Taal-URL’s in sitemap</span></div>
      <div><strong><?= $seoWarningCount ?></strong><span>Pagina’s met aandachtspunten</span></div>
      <div><strong><?= count($seoCatalog)-$seoIndexable ?></strong><span>Noindex</span></div>
    </div>
    <p class="hint">Dit is een controle van de ingestelde metadata en sitemap, geen rapport van Google Search Console. Google bepaalt zelf welke URL’s worden geïndexeerd en hoe een zoekresultaat eruitziet.</p>
    <p class="hint"><a href="sitemap.xml" target="_blank" rel="noopener">Open actuele XML-sitemap</a></p>
    <div class="veld seo-search"><label for="seo-search">Pagina zoeken</label><input id="seo-search" type="search" placeholder="Zoek op pagina, titel of URL"></div>
  </div>
  <?php $lastGroup = null; foreach ($seoCatalog as $id=>$row):
    $definition = $row['definition']; $keys = rc045SeoKeys($row['page'],$definition);
    $meta = rc045SeoEffective($row['page'],$definition,$seoRaw);
    $issues = $seoWarnings[$id];
    if ($lastGroup !== $row['group']): $lastGroup = $row['group']; ?>
      <div class="sectie-kop seo-group"><?= $seoE($lastGroup) ?></div>
    <?php endif; ?>
    <details class="kaart seo-page" data-seo-search="<?= $seoE($row['label'].' '.$definition['pad'].' '.$row['group']) ?>">
      <summary><span><?= $seoE($row['label']) ?></span><span class="kaart-uitklap-telling"><?= $row['indexeerbaar'] ? 'In sitemap' : 'Noindex – niet in sitemap' ?><?= $issues ? ' · '.count($issues).' aandachtspunt(en)' : '' ?></span></summary>
      <div class="kaart-uitklap-inhoud">
        <p class="hint"><a href="<?= $seoE(ltrim($definition['pad'],'/') ?: './') ?>" target="_blank" rel="noopener"><?= $seoE($definition['pad']) ?></a></p>
        <?php if ($issues): ?><ul class="seo-issues"><?php foreach ($issues as $issue): ?><li><?= $seoE($issue) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <form method="post" action="beheer.php#seo" class="seo-form">
          <input type="hidden" name="formulier" value="seo">
          <input type="hidden" name="csrf" value="<?= $seoE($csrfToken) ?>">
          <input type="hidden" name="seo_page" value="<?= $seoE($id) ?>">
          <p class="hint">Laat een veld leeg voor de automatische waarde. Lege EN/DE-velden gebruiken een ingevulde Nederlandse override; anders de standaardtekst per taal. Wis alle drie de velden om terug te keren naar de automatische metadata.</p>
          <?php foreach (['nl'=>'Nederlands','en'=>'English','de'=>'Deutsch'] as $lang=>$language):
            $url = 'https://rc045.nl'.$definition['pad'].($lang==='nl'?'':(strpos($definition['pad'],'?')===false?'?':'&').'lang='.$lang);
          ?>
          <details class="seo-language"<?= $lang==='nl'?' open':'' ?>>
            <summary><?= $language ?> <span class="hint"><?= strtoupper($lang) ?></span></summary>
            <div class="veld">
              <label for="seo-<?= $seoE($id.'-'.$lang) ?>-title">SEO-titel</label>
              <input type="text" id="seo-<?= $seoE($id.'-'.$lang) ?>-title" name="seo[titel][<?= $lang ?>]" maxlength="100" data-seo-field="titel" data-seo-lang="<?= $lang ?>" data-seo-default="<?= $seoE($definition[$lang]['titel']) ?>" value="<?= $seoE(rc045SeoRawText($seoRaw,$keys['titel'],$lang)) ?>" placeholder="<?= $seoE($definition[$lang]['titel']) ?>">
              <p class="hint" data-seo-count="titel" data-seo-lang="<?= $lang ?>"><?= rc045SeoLength($meta[$lang]['titel']) ?> / 60 tekens (richtlijn)</p>
            </div>
            <div class="veld">
              <label for="seo-<?= $seoE($id.'-'.$lang) ?>-desc">Metaomschrijving</label>
              <textarea id="seo-<?= $seoE($id.'-'.$lang) ?>-desc" name="seo[omschrijving][<?= $lang ?>]" maxlength="600" data-seo-field="omschrijving" data-seo-lang="<?= $lang ?>" data-seo-default="<?= $seoE($definition[$lang]['omschrijving']) ?>" placeholder="<?= $seoE($definition[$lang]['omschrijving']) ?>"><?= $seoE(rc045SeoRawText($seoRaw,$keys['omschrijving'],$lang)) ?></textarea>
              <p class="hint" data-seo-count="omschrijving" data-seo-lang="<?= $lang ?>"><?= rc045SeoLength($meta[$lang]['omschrijving']) ?> / 160 tekens (richtlijn)</p>
            </div>
            <div class="seo-preview" aria-label="Indicatieve zoekresultaatweergave">
              <p class="hint">Indicatieve zoekresultaatweergave</p>
              <div class="seo-preview-url"><?= $seoE($url) ?></div>
              <div class="seo-preview-title" data-seo-preview="titel" data-seo-lang="<?= $lang ?>"><?= $seoE($meta[$lang]['titel']) ?></div>
              <div class="seo-preview-desc" data-seo-preview="omschrijving" data-seo-lang="<?= $lang ?>"><?= $seoE($meta[$lang]['omschrijving']) ?></div>
            </div>
          </details>
          <?php endforeach; ?>
          <div class="veld">
            <label for="seo-<?= $seoE($id) ?>-image">Afbeelding bij delen (alle talen)</label>
            <select id="seo-<?= $seoE($id) ?>-image" name="seo[afbeelding]" data-seo-image data-seo-default="<?= $seoE(rc045SeoDefaultImage($definition)) ?>">
              <option value="">Automatisch (standaardafbeelding)</option>
              <?php foreach (rc045SeoImageChoices($definition) as $path=>$label): ?><option value="<?= $seoE($path) ?>"<?= ($seoRaw[$keys['afbeelding']] ?? '')===$path?' selected':'' ?>><?= $seoE($label) ?></option><?php endforeach; ?>
            </select>
            <img class="seo-image-preview" data-seo-image-preview src="<?= $seoE(ltrim($meta['afbeelding'],'/')) ?>" alt="Voorvertoning deelafbeelding" loading="lazy">
            <p class="hint">Kies een bestaande RC045-afbeelding. Er worden geen nieuwe bestanden geüpload. De standaard van een fotoalbum is de albumcover.</p>
          </div>
          <button type="submit">SEO voor deze pagina opslaan</button>
        </form>
      </div>
    </details>
  <?php endforeach; ?>
</div>
