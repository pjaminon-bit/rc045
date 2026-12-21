# RC045 HEIC-worker

De oorspronkelijke bundel `heic2any.min.js` blijft ongewijzigd in deze map (Git-blob `0fa6cf873a2fc161669353cc1e774266906234bc`). `rc045-decoder-worker.js` is de daaruit geëxtraheerde libheif-worker, niet een nieuwe decoder van onbekende herkomst.

RC045-aanpassingen:
- De twee gegenereerde `QA`-wrappers, de `Fe`-dynCall-wrapper en de `xe`-bindingswrapper gebruiken gewone closures in plaats van dynamisch gegenereerde JavaScript-functies.
- Het pixelbufferobject in de worker gebruikt een getypeerde RGBA-array. De hoofdthread maakt de browser-ImageData en JPEG.
- De bestaande codec, containerparser en kleurconversie zijn behouden. De oorspronkelijke bundel is beschikbaar voor vergelijking en de regressietest vergelijkt alle pixels.
- De worker wordt als lokaal bestand geladen door `fotoboek-heic.js`, zonder algemene CSP-uitzondering.

Herkomst en licenties: de heic2any-wrapper is gepubliceerd onder MIT (https://github.com/alexcorvi/heic2any); de daarin opgenomen libheif-code heeft een LGPL-licentie (https://github.com/strukturag/libheif). Zie ook https://github.com/strukturag/libde265 en de upstream build. De oorspronkelijke RC045-vendorbundel bevat geen vastgelegde exacte upstream codecversie of volledige bron-/licentie-inventaris. Controleer de precieze bijbehorende broncode en licentienotices in de geplande afhankelijkhedenreview; dit document pretendeert geen volledige licentie-audit. De decoderwijzigingen vervangen uitsluitend de runtime-bindingswrappers en het workerbufferobject, niet de onderliggende codecbroncode.
