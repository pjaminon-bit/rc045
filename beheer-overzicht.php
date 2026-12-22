<?php
// Alleen binnen de bestaande geautoriseerde beheerpagina; geen eigen route.
if (!defined('RC045_BEHEER_MODULES')) { http_response_code(404); exit; }

function rc045BeheerMenu(array $tabs, array $labels): void {
    $labels = array_replace($labels, [
        'contact'=>'Openingstijden & contact', 'mededeling'=>'Mededelingen',
        'faq'=>'Veelgestelde vragen', 'rekentabel'=>'Contributietarieven',
        'log'=>'Logboek',
    ]);
    $groepen = [
        'dagelijks'=>['Dagelijks beheer',['contact','mededeling','nieuws','agenda']],
        'website'=>['Website',['homepage','ontstaan','baanreglement','aanmelden','bedankt','faq']],
        'media'=>['Media en sponsors',['fotoboek','media','sponsors']],
        'instellingen'=>['Website-instellingen',['seo','statistieken','rekentabel']],
        'systeem'=>['Systeembeheer',['gebruikers','changelog','log','backups']],
    ];
    $e = static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
    ?>
    <nav class="menu" id="beheer-menu" data-cms-menu aria-label="Websitebeheer">
      <button type="button" class="menu-item" data-tab="overzicht">Overzicht</button>
      <?php foreach ($groepen as $key=>[$label,$keys]):
          $zichtbaar = array_values(array_intersect($keys,$tabs));
          if (!$zichtbaar) continue; ?>
        <div class="menu-groep">
          <button type="button" class="menu-groep-label" data-groep="<?= $e($key) ?>" aria-expanded="false" aria-controls="menu-groep-items-<?= $e($key) ?>">
            <span><?= $e($label) ?></span><span class="menu-groep-pijl" aria-hidden="true">&#9656;</span>
          </button>
          <div class="menu-groep-items" id="menu-groep-items-<?= $e($key) ?>" data-groep="<?= $e($key) ?>" hidden>
            <?php foreach ($zichtbaar as $tab): ?>
              <button type="button" class="menu-item" data-tab="<?= $e($tab) ?>"><?= $e($labels[$tab]) ?></button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </nav>
    <?php
}

function rc045BeheerOverzicht(array $tabs, array $contact, $mededeling, array $nieuws, array $agenda, array $log): void {
    $mag = static fn($tab)=>in_array($tab,$tabs,true);
    $e = static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
    $titel = static function($item): string {
        $t = $item['title'] ?? '';
        return trim(is_array($t) ? (string)($t['nl'] ?? '') : (string)$t);
    };
    $vandaag = (new DateTimeImmutable('today',new DateTimeZone('Europe/Amsterdam')))->format('Y-m-d');
    $komend = [];
    if ($mag('agenda')) {
        foreach ($agenda as $item) {
            $datum = $item['date'] ?? '';
            if ($titel($item) !== '' && empty($item['past']) && is_string($datum) && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$datum) && $datum >= $vandaag) $komend[] = $item;
        }
        usort($komend,static fn($a,$b)=>strcmp($a['date'],$b['date']));
    }
    $nieuwsAantal = $mag('nieuws') ? count(array_filter($nieuws,static fn($item)=>$titel($item)!=='')) : 0;
    $urenBijgewerkt = $contact['openingstijden_bijgewerkt'] ?? null;
    $urenDatum = is_string($urenBijgewerkt) ? strtotime($urenBijgewerkt) : false;
    $urenTekst = $urenDatum !== false ? 'Bijgewerkt: '.date('d-m-Y H:i',$urenDatum).'.' : 'Vaste en eenmalige tijdsblokken beheren.';
    $taken = [
        'contact'=>['Openingstijden',$urenTekst],
        'mededeling'=>['Mededelingen',is_string($mededeling) && trim($mededeling)!==''?'Er is een mededeling ingesteld.':'Geen mededeling ingesteld.'],
        'nieuws'=>['Nieuws',$nieuwsAantal.' ingestelde berichten.'],
        'agenda'=>['Agenda',count($komend).' komende activiteiten met datum.'],
        'seo'=>['SEO','Metadata en aandachtspunten bekijken.'],
        'statistieken'=>['Statistieken','Websitebezoek bekijken via GoatCounter.'],
    ];
    ?>
    <section class="tab-paneel" id="tab-overzicht" aria-labelledby="cms-overzicht-kop">
      <div class="kaart cms-overzicht">
        <h1 id="cms-overzicht-kop">Websitebeheer</h1>
        <p class="sub">Ga rechtstreeks naar je beheertaken. Je ziet alleen onderdelen waarvoor je toegang hebt.</p>
        <?php if (array_intersect(array_keys($taken),$tabs)): ?>
          <h2 class="cms-overzicht-kop">Dagelijks beheer</h2>
          <div class="cms-taken">
            <?php foreach ($taken as $tab=>[$label,$tekst]): if (!$mag($tab)) continue; ?>
              <button type="button" class="cms-taak" data-cms-tab="<?= $e($tab) ?>">
                <span class="cms-taak-titel"><?= $e($label) ?></span>
                <span class="cms-taak-tekst"><?= $e($tekst) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="hint">Kies een onderdeel in het menu om te beginnen.</p>
        <?php endif; ?>
        <?php if ($mag('nieuws') || $mag('agenda') || $mag('contact')): ?>
          <h2 class="cms-overzicht-kop">Snel naar</h2>
          <div class="cms-snel">
            <?php foreach (['nieuws'=>'Nieuwsbericht toevoegen','agenda'=>'Activiteit toevoegen','contact'=>'Openingstijden aanpassen'] as $tab=>$label): if (!$mag($tab)) continue; ?>
              <button type="button" class="cms-snel-item" data-cms-tab="<?= $e($tab) ?>"<?= $tab==='nieuws'||$tab==='agenda'?' data-cms-add="'. $e($tab).'"':'' ?>><?= $e($label) ?><span aria-hidden="true">›</span></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php if ($mag('agenda')): ?>
        <div class="kaart">
          <h2 class="cms-overzicht-kop">Komende activiteiten</h2>
          <?php if (!$komend): ?><p class="hint">Geen komende activiteiten met datum.</p><?php else: ?>
            <ul class="cms-overzicht-lijst">
              <?php foreach (array_slice($komend,0,3) as $item): ?>
                <li><span><?= $e($titel($item)) ?></span><time datetime="<?= $e($item['date']) ?>"><?= $e(date('d-m-Y',strtotime($item['date']))) ?></time></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <?php if ($mag('log')): ?>
        <div class="kaart">
          <h2 class="cms-overzicht-kop">Recente wijzigingen</h2>
          <?php if (!$log): ?><p class="hint">Nog geen activiteit gelogd.</p><?php else: ?>
            <ul class="cms-overzicht-lijst">
              <?php foreach (array_slice($log,0,5) as $regel): ?>
                <li><span><?= $e($regel['actie'] ?? '') ?><?= !empty($regel['details']) ? ': '.$e($regel['details']) : '' ?><small><?= $e($regel['gebruiker'] ?? '') ?></small></span><time><?= $e(date('d-m-Y H:i',strtotime($regel['tijd'] ?? '') ?: 0)) ?></time></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <button type="button" class="cms-snel-item" data-cms-tab="log">Logboek openen<span aria-hidden="true">›</span></button>
        </div>
      <?php endif; ?>
    </section>
    <?php
}
