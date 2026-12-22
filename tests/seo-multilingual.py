#!/usr/bin/env python3
"""Verify the HTML received by crawlers, without executing JavaScript."""
from html.parser import HTMLParser
import json
from pathlib import Path
import shutil
import subprocess
import tempfile
import unittest
from urllib.parse import urljoin

ROOT = Path(__file__).resolve().parents[1]
PAGES = ("index", "aanmelden", "ontstaan", "baanreglement", "media", "fotoboek", "bedankt", "crawlerbaan", "basherbaan", "jump-track", "gastrijden")
LANGS = ("nl", "en", "de")
BASE = "https://rc045.nl/"
CHECKS = {
    "index": ("hp-hero-intro", "hero.intro"),
    "aanmelden": ("am-hero-title", "hero.title"),
    "ontstaan": ("ont-hero-sub", "hero.sub"),
    "baanreglement": ("br-hero-sub", "hero.sub"),
    "media": ("mt-hero-sub", "hero.sub"),
    "fotoboek": ("ft-hero-sub", "hero.sub"),
    "crawlerbaan": ("landing-title", "landing.title"),
    "basherbaan": ("landing-title", "landing.title"),
    "jump-track": ("landing-title", "landing.title"),
    "gastrijden": ("landing-title", "landing.title"),
    "bedankt": ("bd-title", "general.title"),
}


class Html(HTMLParser):
    def __init__(self, source):
        super().__init__(convert_charrefs=True)
        self.tags = {}
        self.text = {}
        self.lang = None
        self.links = []
        self.head_links = []
        self.metadata = []
        self.structured = {}
        self.title = ""
        self.stack = []
        self.feed(source)

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        ident = attrs.get("id")
        if ident:
            self.tags[ident] = attrs
        if tag == "html":
            self.lang = attrs.get("lang")
        if tag == "a":
            self.links.append(attrs)
        if tag == "link":
            self.head_links.append(attrs)
        if tag == "meta":
            self.metadata.append(attrs)
        if tag == "script" and ident and attrs.get("type") == "application/ld+json":
            self.structured[ident] = ""
        if tag not in ("area", "base", "br", "col", "embed", "hr", "img",
                       "input", "link", "meta", "param", "source", "track", "wbr"):
            self.stack.append((tag, ident))

    def handle_startendtag(self, tag, attrs):
        self.handle_starttag(tag, attrs)
        if self.stack and self.stack[-1][0] == tag:
            self.stack.pop()

    def handle_endtag(self, tag):
        for i in range(len(self.stack) - 1, -1, -1):
            if self.stack[i][0] == tag:
                del self.stack[i:]
                return

    def handle_data(self, data):
        if self.stack and self.stack[-1][0] == "script":
            ident = self.stack[-1][1]
            if ident in self.structured:
                self.structured[ident] += data
            return
        if any(tag in ("script", "style") for tag, _ in self.stack):
            return
        if self.stack and self.stack[-1][0] == "title":
            self.title += data
        for _, ident in self.stack:
            if ident:
                self.text[ident] = self.text.get(ident, "") + data

    def value(self, ident):
        return " ".join(self.text.get(ident, "").split())


class MultilingualSEO(unittest.TestCase):
    def setUp(self):
        temp = tempfile.TemporaryDirectory(prefix="rc045-multilingual-")
        self.addCleanup(temp.cleanup)
        self.root = Path(temp.name)
        dependencies = ("seo-head.php", "site-seo.php", "site-translations.php", "site-translations.json",
                        "site-css-version.php", "site-image.php", "site-contact.php", "paneel-hulp.php",
                        "data-slot.php", "standby.php", "site-nav.php", "site-footer.php", "site-landing.php", "site-content.php", "site-content-detail.php", "beheer-seo.php", "beheer-statistieken.php", "beheer-search-console.php", "bericht.php", "activiteit.php", "sitemap.php", "sitemap.xml")
        for file in (*dependencies, *(p + ".php" for p in PAGES)):
            shutil.copyfile(ROOT / file, self.root / file)
        (self.root / "data").mkdir()
        (self.root / "images").mkdir()
        (self.root / "images" / "crawlergroen.jpg").touch()
        (self.root / "rc045-logo.png").touch()
        self.dictionaries = json.loads((self.root / "site-translations.json").read_text())

    def render(self, page, lang, query=None):
        command = (
            '$_GET = $argv[2] === "bare" ? [] : ["lang" => $argv[2]]; '
            'if (isset($argv[3])) parse_str($argv[3], $extra); $_GET += $extra ?? []; '
            '$_SERVER["REQUEST_METHOD"] = "GET"; '
            '$_SERVER["REQUEST_URI"] = "/" . $argv[1] . ".php"; '
            'require $argv[1] . ".php";'
        )
        result = subprocess.run(
            ["php", "-d", "display_errors=stderr", "-r", command, "--", page, lang, query or ""],
            cwd=self.root, capture_output=True, text=True, check=True
        )
        self.assertEqual(result.stderr, "", f"{page}/{lang}: PHP warnings")
        return Html(result.stdout), result.stdout

    def test_shared_url_generation(self):
        php = r'''require "seo-head.php";
        $paths = ["/", "/fotoboek.html?album=Test%20%26%20RC",
                  "index.html#baan", "bericht.html?id=fixture#inhoud"];
        $result = [];
        foreach ($paths as $path) foreach (["nl","en","de"] as $lang) {
            $result[$path][$lang] = [rc045I18nUrl($path,$lang),rc045I18nHref($path,$lang)];
        }
        $result["canonical"] = rc045CanonicalUrl($paths[1],"de");
        $result["page"] = rc045Url("index","en");
        echo json_encode($result,JSON_THROW_ON_ERROR);'''
        result = subprocess.run(["php","-r",php],cwd=self.root,capture_output=True,text=True,check=True)
        self.assertEqual(result.stderr,"")
        urls = json.loads(result.stdout)
        expected = {
            "/": ["/","/?lang=en","/?lang=de"],
            "/fotoboek.html?album=Test%20%26%20RC": [
                "/fotoboek.html?album=Test%20%26%20RC",
                "/fotoboek.html?album=Test%20%26%20RC&lang=en",
                "/fotoboek.html?album=Test%20%26%20RC&lang=de"],
            "index.html#baan": ["./#baan","./?lang=en#baan","./?lang=de#baan"],
            "bericht.html?id=fixture#inhoud": [
                "bericht.html?id=fixture#inhoud",
                "bericht.html?id=fixture&lang=en#inhoud",
                "bericht.html?id=fixture&lang=de#inhoud"],
        }
        for path, values in expected.items():
            for lang, value in zip(LANGS, values):
                self.assertEqual(urls[path][lang],[value,value.replace("&","&amp;")])
        self.assertEqual(urls["canonical"],BASE.rstrip("/")+expected["/fotoboek.html?album=Test%20%26%20RC"][2])
        self.assertEqual(urls["page"],BASE+"?lang=en")

    def test_dictionary_keys_and_raw_html(self):
        self.assertEqual(set(self.dictionaries), set(PAGES))
        for page in PAGES:
            d = self.dictionaries[page]
            self.assertEqual(set(d["nl"]), set(d["en"]))
            self.assertEqual(set(d["nl"]), set(d["de"]))
            for lang in LANGS:
                with self.subTest(page=page, lang=lang):
                    doc, source = self.render(page, lang)
                    self.assertEqual(doc.lang, lang)
                    ident, key = CHECKS[page]
                    if page in ("basherbaan", "crawlerbaan", "jump-track", "gastrijden"):
                        homepage_key = {"basherbaan": "track.f1", "crawlerbaan": "track.f2",
                                        "jump-track": "track.f3", "gastrijden": "guest.title"}[page]
                        expected = self.dictionaries["index"][lang][homepage_key]
                    else:
                        expected = d[lang][key]
                    self.assertEqual(doc.value(ident), " ".join(expected.split()))
                    self.assertEqual(doc.value("nav-about"), d[lang]["nav.about"])
                    self.assertEqual(doc.value("nav-join"), d[lang]["nav.join"])
                    self.assertEqual(doc.value("footer-brand-text"), d[lang]["footer.brand"])
                    current_path = "" if page == "index" else page + ".html"
                    current_url = BASE + current_path
                    switch = [a for a in doc.links if "lang-flag" in a.get("class", "").split()]
                    self.assertEqual(len(switch), 3)
                    self.assertEqual(
                        {a["data-code"].lower(): urljoin(current_url, a["href"]) for a in switch},
                        {l: current_url + ("" if l == "nl" else "?lang=" + l) for l in LANGS}
                    )
                    self.assertEqual([a["data-code"].lower() for a in switch
                                      if a.get("aria-current") == "page"], [lang])
                    suffix = "" if lang == "nl" else "?lang=" + lang
                    self.assertEqual(urljoin(current_url, doc.tags["nav-join"]["href"]),
                                     BASE + "aanmelden.html" + suffix)
                    self.assertEqual(urljoin(current_url, doc.tags["footer-link-origin"]["href"]),
                                     BASE + "ontstaan.html" + suffix)
                    self.assertEqual(urljoin(current_url, doc.tags["footer-link-guesttag"]["href"]),
                                     BASE + "gastrijden.html" + suffix)
                    expected_current = {"fotoboek": "nav-photobook", "aanmelden": "nav-join"}.get(page)
                    nav_ids = ("nav-about", "nav-membership", "nav-track", "nav-location", "nav-contact",
                               "nav-photobook", "nav-join")
                    self.assertEqual([ident for ident in nav_ids
                                      if doc.tags[ident].get("aria-current") == "page"],
                                     [expected_current] if expected_current else [])
                    footer_pages = {"ontstaan": "footer-link-origin", "media": "footer-link-media",
                                    "fotoboek": "footer-link-photobook", "aanmelden": "footer-link-become",
                                    "gastrijden": "footer-link-guesttag", "baanreglement": "footer-link-rules"}
                    self.assertEqual([ident for ident in footer_pages.values()
                                      if doc.tags[ident].get("aria-current") == "page"],
                                     [footer_pages[page]] if page in footer_pages else [])
                    self.assertIn("site-i18n.js?", source)
        for lang in ("bare", "unknown"):
            doc, _ = self.render("index", lang)
            self.assertEqual(doc.lang, "nl")
            self.assertEqual(doc.value("nav-about"), self.dictionaries["index"]["nl"]["nav.about"])

    def test_cms_override_and_safe_fallback(self):
        data = self.root / "data"
        (data / "homepage.json").write_text(json.dumps({
            "about_title": {"nl": "Fictieve titel <test>", "en": "Fixture heading", "de": ""},
            "nav_about": {"nl": "Fictief menu", "en": "Fixture menu", "de": "Testmenü"},
        }))
        (data / "ontstaan.json").write_text(json.dumps({
            "hero_sub": {"nl": "Fictief verhaal", "en": "Fixture story", "de": ""}
        }))
        (data / "baanreglement.json").write_text(json.dumps({
            "a1_body": {"nl": "Fictieve openingstijden", "de": "Testzeiten\n\nZweiter Absatz"},
            "a2_body": {"nl": "Fictieve regel", "en": "Fixture rule <script>alert(1)</script>"}
        }))
        doc, source = self.render("index", "de")
        self.assertEqual(doc.value("hp-about-title"), "Fictieve titel <test>")
        self.assertIn("Fictieve titel &lt;test&gt;", source)
        self.assertEqual(doc.value("nav-about"), "Testmenü")
        doc, _ = self.render("index", "en")
        self.assertEqual(doc.value("hp-about-title"), "Fixture heading")
        doc, _ = self.render("ontstaan", "de")
        self.assertEqual(doc.value("ont-hero-sub"), "Fictief verhaal")
        self.assertEqual(doc.value("nav-about"), "Testmenü")
        doc, source = self.render("baanreglement", "en")
        self.assertIn("Fixture rule <script>alert(1)</script>", doc.value("br-a2-body"))
        self.assertNotIn("<script>alert(1)</script>", source)
        doc, _ = self.render("baanreglement", "de")
        self.assertIn("Testzeiten", doc.value("br-a1-text"))
        self.assertIn("Zweiter Absatz", doc.value("br-a1-text"))
        self.assertEqual(doc.value("br-a2-body"), "Fictieve regel")

    def test_local_visit_content_and_cms(self):
        for lang in LANGS:
            doc, source = self.render("index", lang)
            keys = ["track.region", "visit.title", "visit.intro"] + [
                f"visit.{part}{n}" for n in range(1, 6) for part in ("q", "a")
            ]
            for key in keys:
                ident = "hp-" + key.replace(".", "-")
                self.assertEqual(doc.value(ident), self.dictionaries["index"][lang][key])
            self.assertIn("Eygelshoven", doc.value("hp-track-region"))
            self.assertIn("Kerkrade", doc.value("hp-track-region"))
            self.assertEqual(source.count('class="visit-faq-item"'), 5)
            self.assertGreaterEqual(source.count('href="#hp-hours-title"'), 2)
        (self.root / "data" / "homepage.json").write_text(json.dumps({
            "track_region": {"nl": "Fictieve regio", "en": "Fixture region", "de": ""},
            "visit_q1": {"nl": "Fictieve vraag", "en": "Fixture question", "de": ""},
            "visit_a1": {"nl": "Fictief antwoord", "en": "Fixture <script>test</script>", "de": ""}
        }))
        doc, source = self.render("index", "en")
        self.assertEqual(doc.value("hp-track-region"), "Fixture region")
        self.assertEqual(doc.value("hp-visit-q1"), "Fixture question")
        self.assertEqual(doc.value("hp-visit-a1"), "Fixture <script>test</script>")
        self.assertNotIn("<script>test</script>", source)
        doc, _ = self.render("index", "de")
        self.assertEqual(doc.value("hp-track-region"), "Fictieve regio")
        self.assertEqual(doc.value("hp-visit-q1"), "Fictieve vraag")
        self.assertEqual(doc.value("hp-visit-a1"), "Fictief antwoord")

    def test_regional_search_content_is_visible_and_localized(self):
        for lang in LANGS:
            for page in ("index", "crawlerbaan", "basherbaan", "jump-track", "gastrijden"):
                with self.subTest(page=page, lang=lang):
                    doc, source = self.render(page, lang)
                    key = "track.regional.search" if page == "index" else "landing.regional.search"
                    ident = "hp-track-regional-search" if page == "index" else "landing-regional-search"
                    copy = doc.value(ident)
                    self.assertEqual(copy, self.dictionaries[page][lang][key])
                    self.assertIn("Schinnen", copy)
                    self.assertIn("Eygelshoven", copy)
                    self.assertIn("RC045", copy)
                    self.assertNotIn("rc paleis", copy.lower())
                    # The existing meta descriptions may still serve as search snippets.
                    # They are not a guarantee of ranking for the other club's name.
                    if page in ("index", "gastrijden"):
                        self.assertIn("RC Paleis", doc.tags["meta-description"]["content"])
                    self.assertIn('data-i18n="' + key + '"', source)
                    self.assertIn("Schinnen", doc.tags["meta-description"]["content"])
        # Regional content remains available even when the existing CMS overrides are set.
        (self.root / "data" / "homepage.json").write_text(json.dumps({
            "track_region": {"nl": "Eigen regio-informatie"},
            "seo_index_meta_description": {"nl": "Eigen SEO-omschrijving"}
        }))
        doc, _ = self.render("index", "nl")
        self.assertIn("Schinnen", doc.value("hp-track-regional-search"))
        self.assertNotIn("rc paleis", doc.value("hp-track-regional-search").lower())
        self.assertEqual(doc.value("hp-track-region"), "Eigen regio-informatie")
        self.assertEqual(doc.tags["meta-description"]["content"], "Eigen SEO-omschrijving")

    def test_landing_pages_discoverability_and_cms(self):
        landings = ("crawlerbaan", "basherbaan", "jump-track", "gastrijden")
        for lang in LANGS:
            doc, _ = self.render("index", lang)
            suffix = "" if lang == "nl" else "?lang=" + lang
            targets = {urljoin(BASE, a.get("href", "")) for a in doc.links}
            for slug in landings:
                self.assertIn(BASE + slug + ".html" + suffix, targets)
                page, source = self.render(slug, lang)
                links = {urljoin(BASE + slug + ".html", a.get("href", "")) for a in page.links}
                for other in landings:
                    if other != slug:
                        self.assertIn(BASE + other + ".html" + suffix, links)
                self.assertEqual(source.count("<h1 "), 1)
                self.assertTrue(page.tags["landing-photo"]["alt"])
                self.assertIn(BASE + suffix + "#hp-hours-title", links)
                self.assertIn(BASE + suffix + "#lidmaatschap", links)
                self.assertIn(BASE + "baanreglement.html" + suffix, links)
                self.assertIn('data-i18n="landing.preparation"', source)
        (self.root / "data" / "homepage.json").write_text(json.dumps({
            "track_f2": {"nl": "Fictieve titel", "en": "Fixture heading", "de": ""},
            "track_detail_2": {"nl": "Fictieve beschrijving", "en": "Fixture shared intro", "de": ""},
            "landing_crawlerbaan_meta_title": {"nl": "Fictieve SEO-titel", "en": "Fixture SEO title", "de": ""},
            "landing_crawlerbaan_meta_description": {"nl": "Fictieve omschrijving", "en": "Fixture SEO description", "de": ""},
            "landing_crawlerbaan_body": {"nl": "Fictieve tekst", "en": "Fixture <script>test</script>", "de": ""},
        }))
        doc, source = self.render("crawlerbaan", "en")
        self.assertEqual(doc.value("landing-title"), "Fixture heading")
        self.assertIn("<title>Fixture SEO title</title>", source)
        self.assertIn('content="Fixture SEO description"', source)
        self.assertIn("Fixture &lt;script&gt;test&lt;/script&gt;", source)
        self.assertNotIn("<script>test</script>", source)
        doc, source = self.render("crawlerbaan", "de")
        self.assertEqual(doc.value("landing-title"), "Fictieve titel")
        self.assertIn("<title>Fictieve SEO-titel</title>", source)
        doc, _ = self.render("basherbaan", "de")
        self.assertEqual(doc.value("landing-title"), self.dictionaries["index"]["de"]["track.f1"])

    def test_shared_homepage_edits_propagate(self):
        # Eén bewerking van de homepage moet op de bijbehorende pagina
        # verschijnen, inclusief taalwissel en NL-fallback.
        (self.root / "data" / "homepage.json").write_text(json.dumps({
            "track_f1": {"nl": "Fictieve basherbaan", "en": "Fixture basher", "de": ""},
            "track_f2": {"nl": "Fictieve crawlerbaan", "en": "Fixture crawler", "de": ""},
            "track_f3": {"nl": "Fictieve jump-track", "en": "Fixture jump", "de": ""},
            "track_detail_1": {"nl": "Basher tekst", "en": "Basher intro", "de": ""},
            "track_detail_2": {"nl": "Crawler tekst", "en": "Crawler intro", "de": ""},
            "track_detail_3": {"nl": "Jump tekst", "en": "Jump intro", "de": ""},
            "guest_title": {"nl": "Gastrijden test", "en": "Guest title", "de": ""},
            "guest_text": {"nl": "Gastrijden tekst", "en": "Guest intro", "de": ""},
            "guest_note": {"nl": "Testnotitie.", "en": "Guest note.", "de": ""},
            "track_p1": {"nl": "Baaninfo test", "en": "Track information", "de": ""},
            "track_p2": {"nl": "Route test", "en": "Route information", "de": ""},
            "track_region": {"nl": "Regio test", "en": "Region information", "de": ""}
        }))
        for lang in LANGS:
            home, _ = self.render("index", lang)
            for slug, number in (("basherbaan", 1), ("crawlerbaan", 2), ("jump-track", 3)):
                landing, _ = self.render(slug, lang)
                self.assertEqual(landing.value("landing-title"), home.value(f"hp-track-f{number}"))
                self.assertEqual(landing.value("landing-intro"), home.value(f"hp-track-detail-{number}"))
                self.assertEqual(landing.value("landing-trackinfo"), home.value("hp-track-p1"))
                self.assertEqual(landing.value("landing-region"), home.value("hp-track-region"))
                self.assertEqual(landing.value("landing-route"), home.value("hp-track-p2"))
            guest, _ = self.render("gastrijden", lang)
            self.assertEqual(guest.value("landing-title"), home.value("hp-guest-title"))
            self.assertEqual(guest.value("landing-intro"), home.value("hp-guest-text"))
            self.assertEqual(guest.value("landing-guest-notes"), home.value("hp-guest-notes"))
            self.assertEqual(guest.value("landing-region"), home.value("hp-track-region"))
            self.assertEqual(guest.value("landing-route"), home.value("hp-track-p2"))
            self.assertEqual(guest.value("landing-intro"), "Guest intro" if lang == "en" else "Gastrijden tekst")

    def test_dynamic_content_and_sitemap(self):
        import xml.etree.ElementTree as ET
        from urllib.parse import parse_qs, urlparse
        news = {"date":"2026-01-02","title":{"nl":"Nieuws <test>","en":"News fixture","de":""},
                "desc":{"nl":"Berichttekst","en":"News body","de":""},"link":"javascript:alert(1)"}
        agenda = {"date":"2099-06-07","title":"Open dag fixture","desc":"Agenda tekst","tag":"opendag","time":"10:00 - 15:00","past":False}
        album = {"slug":"test-album","title":{"nl":"Testalbum","en":"Test album","de":""},
                 "beschrijving":{"nl":"Albumtekst","en":"Album body","de":""},"cover":"image.jpg",
                 "photos":[{"file":"image.jpg","width":800,"height":600,"caption":{"nl":"Foto test","en":"Photo test"}},
                           {"file":"clip.mp4","type":"video","poster":"poster.jpg"}]}
        hidden = dict(album,slug="hidden-test",verborgen=True)
        groups = {}
        locales = {"nl":"nl_NL","en":"en_GB","de":"de_DE"}

        def check_detail(page, doc, href, lang):
            # The content ID must survive language switching. Both HTML and XML
            # must advertise exactly the same reciprocal language destinations.
            path = href.split("&lang=",1)[0]
            default = BASE + path
            expected = {l: default + ("" if l == "nl" else "&lang="+l) for l in LANGS}
            expected["x-default"] = default
            self.assertEqual(groups.setdefault(page,expected),expected)
            self.assertEqual(doc.lang,lang)
            self.assertEqual([a["href"] for a in doc.head_links if a.get("rel")=="canonical"],[expected[lang]])
            alternatives = [a for a in doc.head_links if a.get("rel")=="alternate"]
            self.assertEqual(len(alternatives),4)
            self.assertEqual({a["hreflang"]:a["href"] for a in alternatives},expected)
            meta = {a.get("property",a.get("name")):a.get("content") for a in doc.metadata}
            self.assertTrue(doc.title)
            self.assertTrue(meta["description"])
            self.assertEqual(meta["og:url"],expected[lang])
            self.assertEqual(meta["og:title"],doc.title)
            self.assertEqual(meta["twitter:title"],doc.title)
            self.assertEqual(meta["og:description"],meta["description"])
            self.assertEqual(meta["twitter:description"],meta["description"])
            self.assertEqual(meta["og:locale"],locales[lang])
            self.assertCountEqual(
                [a["content"] for a in doc.metadata if a.get("property")=="og:locale:alternate"],
                [locales[l] for l in LANGS if l!=lang])
            self.assertEqual(meta["og:image"],meta["twitter:image"])
            self.assertTrue(meta["og:image"].startswith(BASE))
            return expected[lang]
        for file, value in (("nieuws",[news]),("agenda",[agenda]),("fotoboek",{"albums":[album,hidden]}),("media",[dict(news,bron="Fixture bron")])):
            (self.root / "data" / (file+".json")).write_text(json.dumps(value))
        for lang in LANGS:
            home, source = self.render("index",lang)
            self.assertIn("News fixture" if lang == "en" else "Nieuws &lt;test&gt;",source)
            self.assertNotIn('href="javascript:',source)
            n = next(a["href"] for a in home.links if a.get("href","").startswith("bericht.html?id="))
            a = next(a["href"] for a in home.links if a.get("href","").startswith("activiteit.html?id="))
            for page, href, expected in (("bericht",n,"Article"),("activiteit",a,"Event")):
                query = urlparse(href).query
                detail, raw = self.render(page,lang,query)
                canonical = check_detail(page,detail,href,lang)
                self.assertEqual(detail.tags["canonical-link"]["href"],canonical)
                self.assertTrue(detail.value("content-title"))
                structured = json.loads(detail.structured["content-structured"])
                self.assertEqual(structured["@type"],expected)
                title_key,url_key = ("headline","mainEntityOfPage") if expected=="Article" else ("name","url")
                self.assertEqual(structured[title_key],detail.value("content-title"))
                self.assertEqual(structured[url_key],canonical)
                self.assertEqual(structured["description"],detail.value("content-description"))
                flags = [x for x in detail.links if "lang-flag" in x.get("class","").split()]
                self.assertTrue(all(parse_qs(urlparse(x["href"]).query).get("id")==parse_qs(query).get("id") for x in flags))
            _, media_raw = self.render("media",lang)
            self.assertIn("Fixture bron",media_raw)
            self.assertNotIn('href="javascript:',media_raw)
            overview, raw = self.render("fotoboek",lang)
            self.assertNotIn("hidden-test",raw)
            self.assertNotIn('href="vendor/photoswipe/photoswipe.css"',raw)
            self.assertNotIn('src="fotoboek-lightbox.js?v=',raw)
            href = next(a["href"] for a in overview.links if a.get("href","").startswith("fotoboek.html?album="))
            detail, raw = self.render("fotoboek",lang,urlparse(href).query)
            self.assertEqual(detail.tags["canonical-link"]["href"],check_detail("fotoboek",detail,href,lang))
            self.assertIn('data-pswp-caption=',raw)
            self.assertIn('href="vendor/photoswipe/photoswipe.css"',raw)
            self.assertIn('src="fotoboek-lightbox.js?v=',raw)
            self.assertEqual(detail.value("album-hero-title"), "Test album" if lang == "en" else "Testalbum")
            self.assertIn('<video controls',raw)
            self.assertIn("Photo test" if lang == "en" else "Foto test",raw)
        hidden_doc, hidden_raw = self.render("fotoboek","nl","album=hidden-test")
        self.assertFalse(any(a.get("rel") in ("canonical","alternate") for a in hidden_doc.head_links))
        self.assertNotIn('id="canonical-link"',hidden_raw)
        self.assertNotIn('href="vendor/photoswipe/photoswipe.css"',hidden_raw)
        self.assertNotIn('src="fotoboek-lightbox.js?v=',hidden_raw)
        for page in ("bericht","activiteit"):
            unknown, unknown_raw = self.render(page,"nl","id=unknown")
            self.assertNotIn('id="canonical-link"',unknown_raw)
            self.assertFalse(any(a.get("rel") in ("canonical","alternate") for a in unknown.head_links))
            self.assertNotIn("content-structured",unknown.structured)
        result = subprocess.run(["php","sitemap.php"],cwd=self.root,capture_output=True,text=True,check=True)
        self.assertEqual(result.stderr,"")
        ns = {"s":"http://www.sitemaps.org/schemas/sitemap/0.9","h":"http://www.w3.org/1999/xhtml"}
        entries = ET.fromstring(result.stdout).findall("s:url",ns)
        locs = [entry.findtext("s:loc",namespaces=ns) for entry in entries]
        static_locs = [x.text for x in ET.parse(self.root / "sitemap.xml").findall("s:url/s:loc",ns)]
        dynamic = {urls[lang]:urls for urls in groups.values() for lang in LANGS}
        self.assertEqual(len(groups),3)
        self.assertEqual(len(dynamic),9)
        self.assertCountEqual(locs,static_locs+list(dynamic))
        for entry in entries:
            loc = entry.findtext("s:loc",namespaces=ns)
            if loc not in dynamic:
                continue
            alternatives = entry.findall("h:link",ns)
            self.assertEqual(len(alternatives),4)
            self.assertTrue(all(a.attrib["rel"]=="alternate" for a in alternatives))
            self.assertEqual({a.attrib["hreflang"]:a.attrib["href"] for a in alternatives},dynamic[loc])
        self.assertEqual(len(locs),39)
        self.assertFalse(any("hidden-test" in loc for loc in locs))
        self.assertEqual(sum("bericht.html?id=" in loc for loc in locs),3)
        self.assertEqual(sum("activiteit.html?id=" in loc for loc in locs),3)
        self.assertEqual(sum("fotoboek.html?album=" in loc for loc in locs),3)

    def test_public_ids_survive_edit_and_reorder(self):
        cmd = r'''require "site-content.php";
        $legacy = [["date"=>"2026-01-02","title"=>"Test"],["date"=>"2026-01-02","title"=>"Test"]];
        $ids = rc045ContentWithIds($legacy);
        if ($ids !== rc045ContentWithIds($legacy) || $ids[0]["id"] === $ids[1]["id"]) exit(1);
        $used = []; $saved = [];
        foreach ($ids as $i) { $i["id"] = rc045ContentSaveId($i["id"],$used); $saved[] = $i; }
        $saved[0]["title"] = "Gewijzigd"; $saved[0]["date"] = "2026-02-02";
        $saved = rc045ContentWithIds(array_reverse($saved));
        if ($saved[1]["id"] !== $ids[0]["id"] || $saved[0]["id"] !== $ids[1]["id"]) exit(2);
        $new = rc045ContentSaveId("",$used);
        if (!rc045ContentValidId($new) || in_array($new,array_column($saved,"id"),true)) exit(3);
        '''
        result = subprocess.run(["php","-r",cmd],cwd=self.root,capture_output=True,text=True)
        self.assertEqual(result.returncode,0,result.stderr)
        self.assertEqual(result.stderr,"")

    def test_central_seo_overrides_and_storage(self):
        raw = {
            "track_f2":{"nl":"Bestaande baantekst","en":"","de":""},
            "landing_crawlerbaan_meta_title":{"nl":"Bestaande SEO","en":"","de":""},
            "seo_index_meta_title":{"nl":"Fictieve homepage <test>","en":"Fixture homepage","de":""},
            "seo_index_meta_description":{"nl":"Fictieve omschrijving","en":"Fixture description","de":""},
            "seo_index_image":"/images/crawlergroen.jpg"
        }
        (self.root / "data" / "homepage.json").write_text(json.dumps(raw))
        for lang in LANGS:
            _, html = self.render("index",lang)
            self.assertIn("<title>Fixture homepage</title>" if lang=="en" else "<title>Fictieve homepage &lt;test&gt;</title>",html)
            self.assertIn('content="https://rc045.nl/images/crawlergroen.jpg"',html)
            _, html = self.render("crawlerbaan",lang)
            self.assertIn("<title>Bestaande SEO</title>",html)
        news = {"id":"111111111111111111111111","title":{"nl":"Nieuwsfixture"},"desc":{"nl":"Tekst"},"date":"2026-01-02"}
        (self.root / "data" / "nieuws.json").write_text(json.dumps([news]))
        php = r'''require "seo-head.php"; require "site-content.php";
        $raw=rc045SeoReadOverrides(); $catalog=rc045SeoCatalog();
        $row=$catalog["index"];
        $input=["titel"=>["nl"=>"Gedeelde test","en"=>"","de"=>""],
            "omschrijving"=>["nl"=>"","en"=>"","de"=>""],"afbeelding"=>"/rc045-logo.png"];
        $next=rc045SeoApply($raw,$row,$input);
        if ($next["track_f2"] !== $raw["track_f2"] || $next["landing_crawlerbaan_meta_title"] !== $raw["landing_crawlerbaan_meta_title"]) exit(1);
        $meta=rc045SeoEffective("index",$row["definition"],$next);
        if ($meta["en"]["titel"] !== "Gedeelde test" || $meta["en"]["omschrijving"] !== $row["definition"]["en"]["omschrijving"]) exit(2);
        $keep=array_filter($next,"rc045SeoStorageKey",ARRAY_FILTER_USE_KEY);
        if (isset($keep["track_f2"]) || !isset($keep["seo_index_image"],$keep["landing_crawlerbaan_meta_title"])) exit(3);
        $input["afbeelding"]="/data/leden.json";
        try { rc045SeoApply($raw,$row,$input); exit(4); } catch (InvalidArgumentException $e) {}
        $input["afbeelding"]=""; $input["titel"]["nl"]=str_repeat("x",101);
        try { rc045SeoApply($raw,$row,$input); exit(5); } catch (InvalidArgumentException $e) {}
        $input["titel"]["nl"]="Bestaande SEO";
        $next=rc045SeoApply($raw,$row,$input);
        $warnings=rc045SeoWarnings($catalog,$next);
        if (!in_array("NL titel komt ook op een andere pagina voor",$warnings["index"],true)) exit(6);
        $item=null; foreach($catalog as $id=>$row) if($row["page"]==="bericht") $item=$row;
        if (!$item) exit(7);
        $input["titel"]["nl"]="Nieuws SEO <test>";
        $next=rc045SeoApply($next,$item,$input);
        echo json_encode($next);
        '''
        result = subprocess.run(["php","-r",php],cwd=self.root,capture_output=True,text=True,check=True)
        self.assertEqual(result.stderr,"")
        (self.root / "data" / "homepage.json").write_text(result.stdout)
        _, html = self.render("bericht","de","id=111111111111111111111111")
        self.assertIn("<title>Nieuws SEO &lt;test&gt;</title>",html)
        _, html = self.render("bedankt","nl")
        self.assertIn("noindex, follow",html)
        self.assertNotIn('id="canonical-link"',html)

    def test_seo_admin_module_renders_only_with_permission(self):
        command = r'''require "seo-head.php"; require "site-content.php";
        define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["seo"];
        $homepageBestand=__DIR__."/data/homepage.json"; $csrfToken="fixture";
        require "beheer-seo.php";
        '''
        result = subprocess.run(["php","-r",command],cwd=self.root,capture_output=True,text=True,check=True)
        self.assertEqual(result.stderr,"")
        self.assertIn('id="tab-seo"',result.stdout)
        self.assertIn('Noindex – niet in sitemap',result.stdout)
        self.assertEqual(result.stdout.count('name="seo_page"'),11)
        blocked = subprocess.run(["php","-r",command.replace('$toegestaneTabs=["seo"]','$toegestaneTabs=[]')],cwd=self.root,capture_output=True,text=True,check=True)
        self.assertNotIn('id="tab-seo"',blocked.stdout)
        self.assertEqual(blocked.stderr,"")

    def test_statistics_module_access_and_configuration(self):
        for command in (
            'require "beheer-statistieken.php";',
            'require "beheer-search-console.php";',
            'define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["seo"]; require "beheer-search-console.php";',
            'define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["seo"]; require "beheer-statistieken.php";',
        ):
            blocked = subprocess.run(["php","-r",
                'register_shutdown_function(static fn()=>print(http_response_code())); '+command],
                cwd=self.root,capture_output=True,text=True,check=True)
            self.assertEqual(blocked.stdout,"404")
            self.assertEqual(blocked.stderr,"")

        authorized = 'define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["statistieken"]; require "beheer-statistieken.php"; '
        command = authorized+'putenv("RC045_GOATCOUNTER_TOKEN=fixture-secret-token"); $_GET=[]; rc045StatsDashboard();'
        result = subprocess.run(["php","-r",command],cwd=self.root,capture_output=True,text=True,check=True)
        self.assertEqual(result.stderr,"")
        self.assertIn('id="tab-statistieken"',result.stdout)
        self.assertIn('name="stats_days"',result.stdout)
        self.assertNotIn("fixture-secret-token",result.stdout)
        self.assertNotIn('id="stats-total"',result.stdout)

        invalid = authorized+'putenv("RC045_GOATCOUNTER_TOKEN=fixture-secret-token"); $_SERVER["REQUEST_METHOD"]="GET"; $_GET=["stats_days"=>["7"]]; rc045StatsDashboard();'
        result = subprocess.run(["php","-r",invalid],cwd=self.root,capture_output=True,text=True,check=True)
        self.assertEqual(result.stderr,"")
        self.assertIn("Kies een geldige periode.",result.stdout)
        self.assertNotIn('id="stats-total"',result.stdout)

    def test_responsive_image_fallback(self):
        _, raw = self.render("crawlerbaan","nl")
        self.assertIn('src="images/crawlergroen.jpg"',raw)
        self.assertNotIn('srcset="images/optimized/',raw)
        generated = self.root / "images" / "optimized"
        generated.mkdir()
        (generated / "crawlergroen-fixture-480.webp").touch()
        (generated / "manifest.json").write_text(json.dumps({
            "images/crawlergroen.jpg":{"width":1920,"variants":[
                {"path":"images/optimized/crawlergroen-fixture-480.webp","width":480},
                {"path":"images/optimized/missing.webp","width":960},
                {"path":"../private.webp","width":1600}
            ]}
        }))
        _, raw = self.render("crawlerbaan","nl")
        self.assertIn('src="images/crawlergroen.jpg"',raw)
        self.assertIn('srcset="images/optimized/crawlergroen-fixture-480.webp 480w, images/crawlergroen.jpg 1920w"',raw)
        self.assertNotIn("missing.webp",raw)
        self.assertNotIn("../private.webp",raw)

    def test_critical_assets_fallback_and_version(self):
        import hashlib
        _, raw = self.render("index","nl")
        self.assertIn('href="fonts/InterVariable.woff2" as="font"',raw)
        self.assertIn('src="rc045-logo.png"',raw)
        generated = self.root / "images" / "optimized"
        generated.mkdir()
        (self.root / "fonts").mkdir()
        content = b"fixture"
        version = hashlib.sha256(content).hexdigest()[:16]
        (self.root / "fonts" / "InterPublicLatin.woff2").write_bytes(content)
        for name in ("logo-144","logo-320","fotoboek-hero-mobile","fotoboek-hero-desktop"):
            (generated / (name+".webp")).write_bytes(content)
        _, raw = self.render("index","nl")
        self.assertIn('href="fonts/InterPublicLatin.woff2?v='+version+'" as="font"',raw)
        self.assertIn('src="images/optimized/logo-320.webp?v='+version+'"',raw)
        self.assertIn('class="hero-watermark" fetchpriority="high"',raw)
        _, raw = self.render("aanmelden","de")
        self.assertIn('src="images/optimized/logo-144.webp?v='+version+'"',raw)
        _, raw = self.render("fotoboek","nl")
        self.assertIn('href="images/optimized/fotoboek-hero-mobile.webp?v='+version+'"',raw)
        self.assertIn('href="images/optimized/fotoboek-hero-desktop.webp?v='+version+'"',raw)
        self.assertIn('media="(max-width: 700px)" fetchpriority="high"',raw)
        self.assertNotIn('href="images/crawlercollage.jpg" as="image"',raw)

    def test_announcement_server_rendered(self):
        (self.root / "data" / "actueel.json").write_text(json.dumps({"text":"Fictieve mededeling <test>"}))
        for lang in LANGS:
            doc, raw = self.render("index",lang)
            self.assertEqual(doc.value("announce-text"),"Fictieve mededeling <test>")
            self.assertEqual(doc.value("actueel-hours-text"),"Fictieve mededeling <test>")
            self.assertNotIn('is-hidden',doc.tags["announce-bar"].get("class","").split())
            self.assertIn('is-visible',doc.tags["actueel-hours"].get("class","").split())
            self.assertIn("Fictieve mededeling &lt;test&gt;",raw)
        (self.root / "data" / "actueel.json").write_text(json.dumps({"text":"   "}))
        doc, _ = self.render("index","nl")
        self.assertIn("is-hidden",doc.tags["announce-bar"].get("class","").split())
        self.assertNotIn("is-visible",doc.tags["actueel-hours"].get("class","").split())

    def test_pricing_notes_and_annual_tokens(self):
        for lang in LANGS:
            doc, source = self.render("index", lang)
            self.assertIn("bestuur@rc045.nl", doc.value("hp-guest-notes"))
            self.assertIn("mailto:bestuur@rc045.nl", source)
            self.assertTrue(doc.value("hp-member-notes"))
            _, registration = self.render("aanmelden", lang)
            # Inline JS still contains template tokens; only the initial visible
            # form (before the script) should have had them replaced.
            initial_html = registration.split('<script src="site-i18n.js', 1)[0]
            self.assertNotIn("{betaaljaren}", initial_html)


if __name__ == "__main__":
    unittest.main(verbosity=2)
