<?php
// Functies voor CSV-export en contributievoorstellen; geen uitvoer.
/* CSV-export veilig voor spreadsheetprogramma's. Waarden die na eventuele
voorloop-witruimte met =, +, - of @ beginnen, kunnen door Excel/LibreOffice
als formule worden uitgevoerd. Een apostrof dwingt zo'n cel tot tekst. */
function ledenCsvVeiligeCel($waarde) {
  $waarde = (string) $waarde;
  return ($waarde !== '' && preg_match('/^[\x00-\x20]*[=+\-@]/u', $waarde))
    ? "'" . $waarde
    : $waarde;
}

function ledenCsvSchrijfRij($handle, array $rij) {
  return fputcsv($handle, array_map('ledenCsvVeiligeCel', $rij), ';');
}

// Voorstel voor het contributiebedrag, zodat het bestuur niet hoeft te
// rekenen. Alleen een hint; het bedrag blijft handmatig aan te passen
// voor bijvoorbeeld pro rata bij instappen halverwege het jaar.
function ledenBedragVoorstel($lid, $jaar, $rekentabelData) {
  $jeugd = ledenIsJeugd($lid, (int) $rekentabelData['jeugd_leeftijd_tot'], $jaar);
  if ($jeugd === null) return null;
  // Voor het jaar na het contributiejaar gelden de aparte bedragen uit de
  // rekentabel, als die al zijn ingevuld. Zonder dit zou het voorstel voor
  // een nieuw jaar het oude bedrag blijven noemen, terwijl aanmelden.html
  // het nieuwe al aan nieuwe leden laat zien.
  return rekentabelJaarbedrag($rekentabelData, $jeugd, $jaar);
}

