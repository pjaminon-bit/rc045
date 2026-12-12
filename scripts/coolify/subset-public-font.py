"""Build the Latin web subset from the repository-owned Inter (OFL)."""
from pathlib import Path
import hashlib
import sys
from fontTools import subset
from fontTools.ttLib import TTFont

root = Path(sys.argv[1])
source = root / "fonts/InterVariable.woff2"
output = root / "fonts/InterPublicLatin.woff2"
# European names, combining accents, punctuation, currency, common arrows.
ranges = [(0x0,0x17f),(0x2b0,0x36f),(0x2000,0x206f),
          (0x20a0,0x20cf),(0x2190,0x2199),(0x2212,0x2212),
          (0xfeff,0xfeff),(0xfffd,0xfffd)]
wanted = {cp for lo,hi in ranges for cp in range(lo,hi+1)}
# Include actual site UI symbols in addition to the basic European alphabet.
# Only version-controlled public sources, never CMS/production files.
for name in ["site-translations.json","site-i18n.js","homepage.js","index.php",
             "site-nav.php","site-footer.php","site-content.php","site-content-detail.php",
             "site-landing.php","aanmelden.php","bedankt.php","ontstaan.php",
             "baanreglement.php","media.php","fotoboek.php","payment-confirmation.js"]:
    wanted.update(map(ord,(root/name).read_text(encoding="utf-8")))
font = TTFont(source)
original = set(font.getBestCmap())
axes = [(axis.axisTag,axis.minValue,axis.defaultValue,axis.maxValue) for axis in font["fvar"].axes]
options = subset.Options()
options.layout_features = ["*"]
options.name_IDs = ["*"]
options.name_legacy = True
options.name_languages = ["*"]
subsetter = subset.Subsetter(options=options)
subsetter.populate(unicodes=wanted)
subsetter.subset(font)
font.flavor = "woff2"
font.save(output)
result = TTFont(output)
assert original & wanted <= set(result.getBestCmap()), "Missing subset glyphs"
assert axes == [(a.axisTag,a.minValue,a.defaultValue,a.maxValue) for a in result["fvar"].axes], "Variable axes changed"
assert 0 < output.stat().st_size < min(130000,source.stat().st_size), "Font size budget exceeded"
url = "fonts/InterPublicLatin.woff2?v=" + hashlib.sha256(output.read_bytes()).hexdigest()[:16]
# Actual cmap, not the requested range: full Inter remains available for other glyphs.
cmap = sorted(result.getBestCmap())
runs = []
for cp in cmap:
    if runs and cp == runs[-1][1]+1:
        runs[-1][1] = cp
    else:
        runs.append([cp,cp])
unicode_range = ",".join(f"U+{lo:X}" if lo==hi else f"U+{lo:X}-{hi:X}" for lo,hi in runs)
with (root/"styles.css").open("a",encoding="utf-8") as css:
    css.write("\n/* Build-generated Latin subset; full font remains the fallback. */\n")
    css.write("@font-face { font-family: 'Inter'; src: url('"+url+"') format('woff2'); font-style: normal; font-weight: 100 900; font-display: swap; unicode-range: "+unicode_range+"; }\n")
print(f"Inter Latin: {output.stat().st_size} / {source.stat().st_size} bytes")
