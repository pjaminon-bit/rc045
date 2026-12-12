"""Build the budgeted Latin web subset from repository-owned Inter (OFL)."""
from pathlib import Path
import hashlib
import sys
import unicodedata
from fontTools import subset
from fontTools.ttLib import TTFont

root = Path(sys.argv[1])
source = root / "fonts/InterVariable.woff2"
output = root / "fonts/InterPublicLatin.woff2"
limit = min(130000, source.stat().st_size - 1)

# Required text: all printable ASCII plus the actual public NL/EN/DE UI.
# Do not read runtime CMS content, uploads or secrets.
required = set(range(0x20, 0x7f))
for name in ["site-translations.json", "site-i18n.js", "homepage.js", "index.php",
             "site-nav.php", "site-footer.php", "site-content.php", "site-content-detail.php",
             "site-landing.php", "aanmelden.php", "bedankt.php", "ontstaan.php",
             "baanreglement.php", "media.php", "fotoboek.php", "payment-confirmation.js",
             "styles.css"]:
    text = (root / name).read_text(encoding="utf-8")
    required.update(map(ord, text))
    required.update(map(ord, unicodedata.normalize("NFD", text)))
# Common Dutch/German/French names and punctuation, including decomposed accents.
common = "ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÑÒÓÔÕÖØŒÙÚÛÜÝŸßẞàáâãäåæçèéêëìíîïñòóôõöøœùúûüýÿ’‘“”–—…€ "
required.update(map(ord, common))
required.update(map(ord, unicodedata.normalize("NFD", common)))

with TTFont(source) as original_font:
    original = set(original_font.getBestCmap())
    axes = [(a.axisTag, a.minValue, a.defaultValue, a.maxValue) for a in original_font["fvar"].axes]
required &= original

# Try broad coverage first, then progressively exclude optional characters.
# Each attempt uses a fresh source, never a previously reduced font.
extended = required | (original & set(range(0x20, 0x180)))
latin1 = required | (original & set(range(0x20, 0x100)))
candidates = [
    ("Latin Extended-A", extended, True),
    ("Latin-1", latin1, True),
    ("NL/EN/DE UI and common names", required, True),
    ("NL/EN/DE UI and common names, without legacy grid hints", required, False),
]
chosen = None
for label, wanted, hinting in candidates:
    with TTFont(source, recalcTimestamp=False) as font:
        options = subset.Options()
        # Keep standard shaping, ligatures, kerning and tabular digits used by RC045.
        # Avoid wildcard stylistic alternates that pull in many unused glyphs.
        options.layout_features = sorted(set(options.layout_features) | {"tnum", "pnum", "lnum", "onum"})
        options.hinting = hinting
        options.name_IDs = [0, 1, 2, 3, 4, 5, 6, 13, 14, 16, 17, 25]
        subsetter = subset.Subsetter(options=options)
        subsetter.populate(unicodes=wanted)
        subsetter.subset(font)
        font.flavor = "woff2"
        font.save(output)
    with TTFont(output) as result:
        cmap = set(result.getBestCmap())
        assert wanted <= cmap, "Missing requested glyphs"
        assert axes == [(a.axisTag, a.minValue, a.defaultValue, a.maxValue) for a in result["fvar"].axes], "Variable axes changed"
    size = output.stat().st_size
    print(f"Inter attempt {label}: {size} bytes, {len(cmap)} codepoints (budget {limit})", flush=True)
    if 0 < size <= limit:
        chosen = (label, cmap)
        break
if chosen is None:
    output.unlink(missing_ok=True)
    raise RuntimeError("Inter subset exceeds byte budget, even with required glyphs only")
label, cmap = chosen

def css_ranges(codepoints):
    runs = []
    for cp in sorted(codepoints):
        if runs and cp == runs[-1][1] + 1:
            runs[-1][1] = cp
        else:
            runs.append([cp, cp])
    return ",".join(f"U+{lo:X}" if lo == hi else f"U+{lo:X}-{hi:X}" for lo, hi in runs)

url = "fonts/InterPublicLatin.woff2?v=" + hashlib.sha256(output.read_bytes()).hexdigest()[:16]
# Partition the actual font cmap. Unsupported emoji must not trigger a fetch
# of the full Inter font, which cannot display them either.
fallback = original - cmap
assert required <= cmap and original <= cmap | fallback
base_rule = "@font-face { font-family: 'Inter'; src: url('fonts/InterVariable.woff2') format('woff2'); font-style: normal; font-weight: 100 900; font-display: swap; }"
css_path = root / "styles.css"
css = css_path.read_text(encoding="utf-8")
assert css.count(base_rule) == 1, "Unexpected shared Inter declaration"
fallback_rule = base_rule[:-2] + " unicode-range: " + css_ranges(fallback) + "; }" if fallback else ""
primary_rule = "@font-face { font-family: 'Inter'; src: url('" + url + "') format('woff2'); font-style: normal; font-weight: 100 900; font-display: swap; unicode-range: " + css_ranges(cmap) + "; }"
css_path.write_text(css.replace(base_rule, fallback_rule + "\n" + primary_rule), encoding="utf-8")
print(f"Inter Latin: {output.stat().st_size} / {source.stat().st_size} bytes ({label})", flush=True)
