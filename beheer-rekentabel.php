<?php
// Uitsluitend weergave van bestaande contributietarieven binnen het CMS.
if (!defined('RC045_BEHEER_MODULES') || !in_array('rekentabel',$toegestaneTabs ?? [],true)) { http_response_code(404); exit; }

function rc045RekentabelToon(array $rt, array $maanden, int $huidigeMaand): void {
    $basis = (int) $rt['jaar'];
    $inschrijving = (float) $rt['inschrijfkosten'];
    $grens = (int) $rt['jeugd_leeftijd_tot'];
    $vastgesteld = static function(bool $jeugd, int $jaar) use ($rt,$basis): bool {
        $sleutel = $jeugd ? 'jeugd_jaarbedrag' : 'senior_jaarbedrag';
        return $jaar === $basis
            || ($jaar === $basis+1 && rekentabelGeldigBedrag($rt[$sleutel.'_volgend'] ?? null))
            || rekentabelGeldigBedrag($rt['jaarbedragen'][$jaar][$sleutel] ?? null);
    };
    foreach ([$basis,$basis+1] as $jaar):
        $volgend = $jaar+1;
        $jeugd = rekentabelJaarbedrag($rt,true,$jaar);
        $lid = rekentabelJaarbedrag($rt,false,$jaar);
        $jeugdVolgend = rekentabelJaarbedrag($rt,true,$volgend);
        $lidVolgend = rekentabelJaarbedrag($rt,false,$volgend);
        $jeugdVast = $vastgesteld(true,$jaar);
        $lidVast = $vastgesteld(false,$jaar);
        $jeugdVolgendVast = $vastgesteld(true,$volgend);
        $lidVolgendVast = $vastgesteld(false,$volgend);
        $jeugdMaanden = rekentabelProRata($jeugd);
        $lidMaanden = rekentabelProRata($lid);
        ?>
        <section class="kaart cms-rekentabel" data-reken-jaar="<?= $jaar ?>" aria-labelledby="reken-kop-<?= $jaar ?>">
          <h2 id="reken-kop-<?= $jaar ?>">Referentietabel <?= $jaar ?></h2>
          <p class="sub">Jaarcontributie: jeugd <?= euro($jeugd) ?><?= $jeugdVast?'':' (voorlopig)' ?> · volwassenen <?= euro($lid) ?><?= $lidVast?'':' (voorlopig)' ?>. Eenmalig inschrijfgeld: <?= euro($inschrijving) ?>.</p>

          <h3 class="cms-reken-kop">Aanmelden in december <?= $jaar ?><?= $jaar===$basis && $huidigeMaand===12?' (deze maand)':'' ?></h3>
          <p class="hint">Geen contributie meer voor <?= $jaar ?>. Bij inschrijving betaal je direct de contributie voor <?= $volgend ?> en eenmalig inschrijfgeld. De leeftijd op 1 januari <?= $volgend ?> bepaalt het tarief.</p>
          <table class="reken cms-reken-bedragen cms-reken-december" aria-label="Uitsplitsing december <?= $jaar ?>">
            <thead><tr><th scope="col">Onderdeel</th><th scope="col">Jeugd t/m <?= $grens ?></th><th scope="col">Volwassenen <?= $grens+1 ?>+</th></tr></thead>
            <tbody>
              <tr><th scope="row">Inschrijfgeld</th><td><?= euro($inschrijving) ?></td><td><?= euro($inschrijving) ?></td></tr>
              <tr><th scope="row">Contributie <?= $jaar ?></th><td><?= euro(0) ?></td><td><?= euro(0) ?></td></tr>
              <tr><th scope="row">Contributie <?= $volgend ?></th><td><?= euro($jeugdVolgend) ?><?= $jeugdVolgendVast?'':'<small class="cms-reken-voorlopig">Voorlopig</small>' ?></td><td><?= euro($lidVolgend) ?><?= $lidVolgendVast?'':'<small class="cms-reken-voorlopig">Voorlopig</small>' ?></td></tr>
            </tbody>
            <tfoot><tr class="cms-reken-totaal"><th scope="row">Totaal te betalen</th><td data-reken-totaal="jeugd"><?= euro($inschrijving+$jeugdVolgend) ?><?= $jeugdVolgendVast?'':'<small class="cms-reken-voorlopig">Voorlopig</small>' ?></td><td data-reken-totaal="volwassenen"><?= euro($inschrijving+$lidVolgend) ?><?= $lidVolgendVast?'':'<small class="cms-reken-voorlopig">Voorlopig</small>' ?></td></tr></tfoot>
          </table>
          <?php if (!$jeugdVolgendVast || !$lidVolgendVast): ?><p class="reken-noot">Voorlopig: de betreffende contributie voor <?= $volgend ?> is nog niet ingesteld. Het getoonde bedrag is gebaseerd op het laatst bekende tarief; het definitieve bedrag kan afwijken.</p><?php endif; ?>

          <h3 class="cms-reken-kop">Aanmelden januari t/m november <?= $jaar ?></h3>
          <p class="hint">Totaal inclusief <?= euro($inschrijving) ?> inschrijfgeld en afgeronde contributie voor de resterende maanden. De leeftijd op 1 januari <?= $jaar ?> bepaalt het tarief.</p>
          <table class="reken cms-reken-bedragen" aria-label="Maandbedragen januari tot en met november <?= $jaar ?>">
            <thead><tr><th scope="col">Maand</th><th scope="col">Jeugd t/m <?= $grens ?><?= $jeugdVast?'':'<small class="cms-reken-voorlopig">Voorlopig</small>' ?></th><th scope="col">Volwassenen <?= $grens+1 ?>+<?= $lidVast?'':'<small class="cms-reken-voorlopig">Voorlopig</small>' ?></th></tr></thead>
            <tbody>
            <?php foreach ($maanden as $m=>$naam): if ($m===12) continue; $nu = $jaar===$basis && $m===$huidigeMaand; ?>
              <tr<?= $nu?' class="nu"':'' ?>><th scope="row"><?= htmlspecialchars($naam,ENT_QUOTES,'UTF-8') ?><?= $nu?' <small>(deze maand)</small>':'' ?></th><td><?= euro($jeugdMaanden[$m]+$inschrijving) ?></td><td><?= euro($lidMaanden[$m]+$inschrijving) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </section>
        <?php
    endforeach;
}
