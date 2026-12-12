<?php
if (!defined('RC045_BEHEER_MODULES') || !in_array('seo',$toegestaneTabs ?? [],true)) { http_response_code(404); exit; }
$seoCatalog = rc045SeoCatalog();
$seoRaw = rc045SeoReadOverrides($homepageBestand) ?? [];
$seoWarnings = rc045SeoWarnings($seoCatalog,$seoRaw);
$seoIndexable = count(array_filter($seoCatalog,static fn($r)=>$r['indexeerbaar']));
$seoWarningCount = count(array_filter($seoWarnings));
$seoE = 'rc045I18nEscape';
// Gebruik vaste machinewaarden voor filters, los van de getoonde categorienaam.
$seoCategories = [];
foreach (array_values(array_unique(array_column($seoCatalog,'group'))) as $i=>$groep) $seoCategories[$groep] = 'category-'.$i;
// Reopen only an authorized, existing catalog entry after a genuine POST.
$seoSelected = isset($melding['seo']) && is_string($_POST['seo_page'] ?? null) && isset($seoCatalog[$_POST['seo_page']]) ? $_POST['seo_page'] : '';
$seoDraft = [];
if ($seoSelected !== '' && ($meldingType['seo'] ?? '') === 'fout' && is_array($_POST['seo'] ?? null)) {
    $seoDraft = $_POST['seo'];
}
?>
<div class="tab-paneel" id="tab-seo">
  <div class="kaart">
    <h1>SEO</h1>
    <p class="sub">Zoekresultaten en deelinformatie voor alle publieke pagina’s. De website-inhoud blijft in de bestaande CMS-onderdelen.</p>
    <?php if (isset($melding['seo']) && $seoSelected===''): ?><div class="melding <?= $seoE($meldingType['seo']) ?>" role="<?= ($meldingType['seo'] ?? '')==='fout'?'alert':'status' ?>"><?= $seoE($melding['seo']) ?></div><?php endif; ?>
    <div class="seo-metrics">
      <div><strong><?= $seoIndexable ?></strong><span>Indexeerbare pagina’s</span></div>
      <div><strong><?= $seoIndexable*3 ?></strong><span>Taal-URL’s in sitemap</span></div>
      <div><strong><?= $seoWarningCount ?></strong><span>Pagina’s met aandachtspunten</span></div>
      <div><strong><?= count($seoCatalog)-$seoIndexable ?></strong><span>Noindex</span></div>
    </div>
    <p class="hint">Dit is een controle van de ingestelde metadata en sitemap, geen rapport van Google Search Console. Google bepaalt zelf welke URL’s worden geïndexeerd en hoe een zoekresultaat eruitziet.</p>
    <p class="hint"><a href="sitemap.xml" target="_blank" rel="noopener">Open actuele XML-sitemap</a></p>
    <div class="seo-filters">
      <div class="veld seo-search"><label for="seo-search">Pagina zoeken</label><input id="seo-search" type="search" placeholder="Zoek op pagina, titel of URL"></div>
      <div class="veld"><label for="seo-category">Categorie</label><select id="seo-category"><option value="">Alle categorieën</option><?php foreach ($seoCategories as $groep=>$category): ?><option value="<?= $seoE($category) ?>"><?= $seoE($groep) ?></option><?php endforeach; ?></select></div>
      <div class="veld"><label for="seo-status">Status</label><select id="seo-status"><option value="">Alle statussen</option><option value="issues">Met aandachtspunten</option><option value="ok">Zonder aandachtspunten</option><option value="noindex">Noindex</option></select></div>
    </div>
    <p class="hint" id="seo-result-count" role="status"><?= count($seoCatalog) ?> pagina’s</p>
  </div>
  <div class="kaart seo-list">
  <p id="seo-empty" class="hint" hidden>Geen pagina’s gevonden. Pas de filters aan.</p>
  <?php $lastGroup = null; foreach ($seoCatalog as $id=>$row):
    $definition = $row['definition']; $keys = rc045SeoKeys($row['page'],$definition);
    $issues = $seoWarnings[$id];
    $formRaw = $seoRaw;
    if ($id === $seoSelected && $seoDraft) {
        foreach (['titel'=>100,'omschrijving'=>600] as $field=>$limit) {
            foreach (['nl','en','de'] as $lang) {
                $value = $seoDraft[$field][$lang] ?? null;
                if (is_string($value) && rc045SeoLength($value)<=$limit) {
                    if (!is_array($formRaw[$keys[$field]] ?? null)) $formRaw[$keys[$field]] = [];
                    $formRaw[$keys[$field]][$lang] = $value;
                }
            }
        }
        $image = $seoDraft['afbeelding'] ?? null;
        if (is_string($image) && ($image==='' || isset(rc045SeoImageChoices($definition)[$image]))) $formRaw[$keys['afbeelding']] = $image;
    }
    $formMeta = rc045SeoEffective($row['page'],$definition,$formRaw);
    if ($lastGroup !== $row['group']): $lastGroup = $row['group']; ?>
      <div class="sectie-kop seo-group"><?= $seoE($lastGroup) ?></div>
    <?php endif; ?>
    <details class="seo-page" id="seo-page-<?= $seoE($id) ?>" data-seo-search="<?= $seoE($row['label'].' '.$definition['pad'].' '.$row['group']) ?>" data-seo-category="<?= $seoE($seoCategories[$row['group']]) ?>" data-seo-status="<?= !$row['indexeerbaar']?'noindex':($issues?'issues':'ok') ?>"<?= $id===$seoSelected?' open data-seo-return':'' ?>>
      <summary><span class="seo-row-name"><strong><?= $seoE($row['label']) ?></strong><small><?= $seoE($definition['pad']) ?></small></span><span class="seo-row-status"><?= !$row['indexeerbaar']?'Noindex – niet in sitemap':($issues?count($issues).' aandachtspunt(en)':'In sitemap · geen aandachtspunten') ?></span></summary>
      <div class="kaart-uitklap-inhoud">
        <p class="hint"><a href="<?= $seoE(ltrim($definition['pad'],'/') ?: './') ?>" target="_blank" rel="noopener"><?= $seoE($definition['pad']) ?></a></p>
        <?php if ($id===$seoSelected && isset($melding['seo'])): ?><div class="melding <?= $seoE($meldingType['seo']) ?>" role="<?= $meldingType['seo']==='fout'?'alert':'status' ?>"><?= $seoE($melding['seo']) ?></div><?php endif; ?>
        <?php if ($issues): ?><ul class="seo-issues"><?php foreach ($issues as $issue): ?><li><?= $seoE($issue) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <form method="post" action="beheer.php#seo" class="seo-form"<?= $id===$seoSelected && $seoDraft?' data-cms-unsaved':'' ?>>
          <input type="hidden" name="formulier" value="seo">
          <input type="hidden" name="csrf" value="<?= $seoE($csrfToken) ?>">
          <input type="hidden" name="seo_page" value="<?= $seoE($id) ?>">
          <p class="hint">Laat een veld leeg voor de automatische waarde. Lege EN/DE-velden gebruiken een ingevulde Nederlandse override; anders de standaardtekst per taal. Wis alle drie de velden om terug te keren naar de automatische metadata.</p>
          <div class="seo-lang-buttons" role="group" aria-label="Taal bewerken">
            <?php foreach (['nl'=>'Nederlands','en'=>'English','de'=>'Deutsch'] as $lang=>$language): ?><button type="button" data-seo-language="<?= $lang ?>" aria-pressed="<?= $lang==='nl'?'true':'false' ?>"><?= $language ?></button><?php endforeach; ?>
          </div>
          <?php foreach (['nl'=>'Nederlands','en'=>'English','de'=>'Deutsch'] as $lang=>$language):
            $url = 'https://rc045.nl'.$definition['pad'].($lang==='nl'?'':(strpos($definition['pad'],'?')===false?'?':'&').'lang='.$lang);
          ?>
          <div class="seo-language" data-seo-language-panel="<?= $lang ?>"<?= $lang==='nl'?'':' hidden' ?>>
            <div class="veld">
              <label for="seo-<?= $seoE($id.'-'.$lang) ?>-title">SEO-titel</label>
              <input type="text" id="seo-<?= $seoE($id.'-'.$lang) ?>-title" name="seo[titel][<?= $lang ?>]" maxlength="100" data-seo-field="titel" data-seo-lang="<?= $lang ?>" data-seo-default="<?= $seoE($definition[$lang]['titel']) ?>" value="<?= $seoE(rc045SeoRawText($formRaw,$keys['titel'],$lang)) ?>" placeholder="<?= $seoE($definition[$lang]['titel']) ?>">
              <p class="hint seo-origin" data-seo-origin="titel" data-seo-lang="<?= $lang ?>"></p>
              <p class="hint" data-seo-count="titel" data-seo-lang="<?= $lang ?>"><?= rc045SeoLength($formMeta[$lang]['titel']) ?> / 60 tekens (richtlijn)</p>
            </div>
            <div class="veld">
              <label for="seo-<?= $seoE($id.'-'.$lang) ?>-desc">Metaomschrijving</label>
              <textarea id="seo-<?= $seoE($id.'-'.$lang) ?>-desc" name="seo[omschrijving][<?= $lang ?>]" maxlength="600" data-seo-field="omschrijving" data-seo-lang="<?= $lang ?>" data-seo-default="<?= $seoE($definition[$lang]['omschrijving']) ?>" placeholder="<?= $seoE($definition[$lang]['omschrijving']) ?>"><?= $seoE(rc045SeoRawText($formRaw,$keys['omschrijving'],$lang)) ?></textarea>
              <p class="hint seo-origin" data-seo-origin="omschrijving" data-seo-lang="<?= $lang ?>"></p>
              <p class="hint" data-seo-count="omschrijving" data-seo-lang="<?= $lang ?>"><?= rc045SeoLength($formMeta[$lang]['omschrijving']) ?> / 160 tekens (richtlijn)</p>
            </div>
            <div class="seo-preview" aria-label="Indicatieve zoekresultaatweergave">
              <p class="hint">Indicatieve zoekresultaatweergave</p>
              <div class="seo-preview-url"><?= $seoE($url) ?></div>
              <div class="seo-preview-title" data-seo-preview="titel" data-seo-lang="<?= $lang ?>"><?= $seoE($formMeta[$lang]['titel']) ?></div>
              <div class="seo-preview-desc" data-seo-preview="omschrijving" data-seo-lang="<?= $lang ?>"><?= $seoE($formMeta[$lang]['omschrijving']) ?></div>
            </div>
          </div>
          <?php endforeach; ?>
          <div class="veld">
            <label for="seo-<?= $seoE($id) ?>-image">Afbeelding bij delen (alle talen)</label>
            <select id="seo-<?= $seoE($id) ?>-image" name="seo[afbeelding]" data-seo-image data-seo-default="<?= $seoE(rc045SeoDefaultImage($definition)) ?>">
              <option value="">Automatisch (standaardafbeelding)</option>
              <?php foreach (rc045SeoImageChoices($definition) as $path=>$label): ?><option value="<?= $seoE($path) ?>"<?= ($formRaw[$keys['afbeelding']] ?? '')===$path?' selected':'' ?>><?= $seoE($label) ?></option><?php endforeach; ?>
            </select>
            <img class="seo-image-preview" data-seo-image-preview src="<?= $seoE(ltrim($formMeta['afbeelding'],'/')) ?>" alt="Voorvertoning deelafbeelding" loading="lazy">
            <p class="hint">Kies een bestaande RC045-afbeelding. Er worden geen nieuwe bestanden geüpload. De standaard van een fotoalbum is de albumcover.</p>
          </div>
          <button type="submit">SEO voor deze pagina opslaan</button>
        </form>
      </div>
    </details>
  <?php endforeach; ?>
  </div>
</div>
