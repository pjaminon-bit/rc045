# RC045 HEIC-worker

## Vastgestelde herkomst

De bestaande `heic2any.min.js` komt overeen met
[heic2any 0.0.4](https://github.com/alexcorvi/heic2any/tree/3428539e643e112323a5b8a2c77c6402cb1372f6).
Een vergelijking van de volledige bestanden op 22 december 2026 geeft
exact dezelfde tekst, met uitsluitend één extra afsluitende LF in RC045.

| Bestand | Git-blob SHA |
| --- | --- |
| RC045 `heic2any.min.js` | `0fa6cf873a2fc161669353cc1e774266906234bc` |
| Upstream `dist/heic2any.min.js` | `e0bbd12b130c9c2bb18615af4966046c2dc4a7d2` |
| RC045 `rc045-decoder-worker.js` | `d2df849a49b902969fb69d77447d7d5d7aab60af` |

Upstream [build/build.ts](https://github.com/alexcorvi/heic2any/blob/3428539e643e112323a5b8a2c77c6402cb1372f6/build/build.ts)
leest ook de meegeleverde `src/libheif.js` en `src/gifshot.js` in.
De exacte codecversies zijn hiermee **niet** vastgesteld.

## RC045-aanpassingen

`rc045-decoder-worker.js` is de uit de oorspronkelijke bundel
geëxtraheerde libheif-worker, niet een nieuwe decoder van onbekende herkomst.

- De twee gegenereerde `QA`-wrappers, de `Fe`-dynCall-wrapper en de `xe`-bindingswrapper gebruiken gewone closures in plaats van dynamisch gegenereerde JavaScript-functies.
- Het pixelbufferobject in de worker gebruikt een getypeerde RGBA-array. De hoofdthread maakt de browser-ImageData en JPEG.
- De bestaande codec, containerparser en kleurconversie zijn behouden. De oorspronkelijke bundel is beschikbaar voor vergelijking en de regressietest vergelijkt alle pixels.
- De worker wordt als lokaal bestand geladen door `fotoboek-heic.js`, zonder algemene CSP-uitzondering.

## Licentienotices

De heic2any-wrapper heeft een MIT-licentie. Het oorspronkelijke
[LICENSE.md](https://github.com/alexcorvi/heic2any/blob/3428539e643e112323a5b8a2c77c6402cb1372f6/LICENSE.md)
is opgenomen als [LICENSE-heic2any.txt](LICENSE-heic2any.txt).
De copyright- en MIT-notice uit de kop van
[gifshot.js](https://github.com/alexcorvi/heic2any/blob/3428539e643e112323a5b8a2c77c6402cb1372f6/src/gifshot.js)
is opgenomen als [LICENSE-gifshot.txt](LICENSE-gifshot.txt).
Beide notices behouden de oorspronkelijke tekst (CRLF omgezet in LF).
Dit zijn aanvullende notices bij de bestaande bundels, geen nieuwe licentie
voor de onderliggende codec.

De upstream-projecten [libheif](https://github.com/strukturag/libheif)
en [libde265](https://github.com/strukturag/libde265) publiceren hun
bibliotheken onder LGPL. De upstream-build van heic2any gebruikt reeds
gecompileerde libheif-JavaScript; in de bekeken versie is geen verifieerbare
mapping naar de exacte codecbroncommits aangetroffen. Zie ook de gemelde
licentievragen in [upstream issue #59](https://github.com/alexcorvi/heic2any/issues/59).
Dat issue is een aandachtspunt, geen zelfstandig juridisch oordeel.

## Openstaande verificatie

- Identificeer de exacte codecversies, overige ingesloten componenten,
  broncode en bijbehorende notices voor de gedistribueerde worker.
- Beoordeel de toepasselijke LGPL-verplichtingen voor de gewijzigde,
  aan browsers geleverde decoder en hoe de corresponderende bron en
  bouwinstructies beschikbaar moeten zijn. Laat zo nodig een
  licentiespecialist meekijken.
- Controleer de versiegebonden beveiligingsadviezen zodra de codecversies
  vastgesteld zijn. De aanwezige pixel- en browserregressietests zijn geen
  licentie- of kwetsbaarheidsaudit.
- Als herkomst of vereiste bronbestanden niet vastgesteld kunnen worden,
  beoordeel een afzonderlijke vervanging door een traceerbare decoder met
  volledige notices en compatibiliteitstests. Geen stille dependency-upgrade.

Deze vastlegging sluit de licentie-audit niet af. Geen wijziging aan
de decoder, uploads, oorspronkelijke bundel of CSP in deze documentatie-PR.
