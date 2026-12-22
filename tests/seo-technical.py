#!/usr/bin/env python3
"""Check server-rendered SEO and real Apache routing with isolated fixtures."""
import http.client
import os
from pathlib import Path
import shutil
import socket
import subprocess
import tempfile
import time
import unittest
import xml.etree.ElementTree as ET
from html.parser import HTMLParser

ROOT = Path(__file__).resolve().parents[1]
BASE = "https://rc045.nl"
PAGES = {"index": "/", **{p: f"/{p}.html" for p in
         ("aanmelden", "ontstaan", "baanreglement", "media", "fotoboek", "crawlerbaan", "basherbaan", "jump-track", "gastrijden")}}
LANGS = ("nl", "en", "de")
INTERNAL_HELPERS = ("site-contact.php", "site-footer.php", "site-nav.php", "site-css-version.php", "standby.php", "beheer-standaarden.php", "beheer-hulp.php", "leden-hulp.php", "beheer-statistieken.php", "beheer-search-console.php")


def url(page, lang):
    return BASE + PAGES[page] + ("" if lang == "nl" else "?lang=" + lang)


class Head(HTMLParser):
    def __init__(self, source):
        super().__init__()
        self.title = ""
        self.in_title = False
        self.meta = {}
        self.links = []
        self.feed(source)

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        if tag == "title":
            self.in_title = True
        elif tag == "meta":
            key = attrs.get("name", attrs.get("property"))
            if key:
                if key in self.meta and key != "og:locale:alternate":
                    raise AssertionError("Duplicate meta: " + key)
                self.meta[key] = attrs.get("content")
        elif tag == "link":
            self.links.append(attrs)

    def handle_endtag(self, tag):
        if tag == "title":
            self.in_title = False

    def handle_data(self, data):
        if self.in_title:
            self.title += data


def seo_head(page, lang):
    php = (
        '$_GET = ["lang" => $argv[2]]; require "seo-head.php"; '
        'rc045SeoHead($argv[1], $argv[1] !== "bedankt");'
    )
    return Head(subprocess.check_output(
        ["php", "-r", php, "--", page, lang], cwd=ROOT, text=True
    ))


class MetadataTest(unittest.TestCase):
    def test_metadata_and_sitemap(self):
        ns = {"s": "http://www.sitemaps.org/schemas/sitemap/0.9",
              "h": "http://www.w3.org/1999/xhtml"}
        entries = ET.parse(ROOT / "sitemap.xml").getroot().findall("s:url", ns)
        locs = [e.findtext("s:loc", namespaces=ns) for e in entries]
        self.assertEqual(len(locs), len(PAGES) * len(LANGS))
        self.assertEqual(set(locs), {url(p, l) for p in PAGES for l in LANGS})
        titles = set()
        descriptions = set()
        for page in PAGES:
            expected = {l: url(page, l) for l in LANGS}
            expected["x-default"] = url(page, "nl")
            for lang in LANGS:
                with self.subTest(page=page, lang=lang):
                    head = seo_head(page, lang)
                    canonical = [a["href"] for a in head.links
                                 if a.get("rel") == "canonical"]
                    self.assertEqual(canonical, [url(page, lang)])
                    alts = [a for a in head.links if a.get("rel") == "alternate"]
                    self.assertEqual(len(alts), 4)
                    self.assertEqual({a["hreflang"]: a["href"] for a in alts}, expected)
                    entry = entries[locs.index(url(page, lang))]
                    xml_alts = entry.findall("h:link", ns)
                    self.assertEqual(len(xml_alts), 4)
                    self.assertEqual({a.attrib["hreflang"]: a.attrib["href"]
                                      for a in xml_alts}, expected)
                    self.assertTrue(head.title)
                    self.assertNotIn(head.title, titles)
                    titles.add(head.title)
                    desc = head.meta["description"]
                    self.assertTrue(desc)
                    self.assertNotIn(desc, descriptions)
                    descriptions.add(desc)
                    self.assertEqual(head.meta["og:url"], url(page, lang))
                    self.assertEqual(head.meta["og:title"], head.title)
                    self.assertEqual(head.meta["og:description"], desc)
                    self.assertEqual(head.meta["twitter:title"], head.title)
                    self.assertEqual(head.meta["twitter:description"], desc)
                    self.assertEqual(head.meta["og:locale"],
                                     {"nl": "nl_NL", "en": "en_GB", "de": "de_DE"}[lang])
                    self.assertEqual(head.meta["og:site_name"], "RC045 – Bashers of the South")
        self.assertIn("RC-baan", seo_head("index", "nl").title)
        self.assertIn("Kerkrade", seo_head("index", "nl").title)
        self.assertEqual(seo_head("index", "unknown").title,
                         seo_head("index", "nl").title)

    def test_nonindexable_and_robots(self):
        for lang in LANGS:
            head = seo_head("bedankt", lang)
            self.assertFalse(any(a.get("rel") in ("canonical", "alternate")
                                 for a in head.links))
        self.assertIn('content="noindex, follow"', (ROOT / "bedankt.php").read_text())
        self.assertIn("noindex, nofollow", (ROOT / "auth.php").read_text())
        robots = (ROOT / "robots.txt").read_text()
        self.assertIn("Sitemap: " + BASE + "/sitemap.xml", robots)
        self.assertNotIn("Disallow: /", robots)


class ApacheTest(unittest.TestCase):
    """Use actual .htaccess and Coolify Apache config, never real application data."""

    @classmethod
    def setUpClass(cls):
        temp = tempfile.TemporaryDirectory(prefix="rc045-seo-")
        cls.addClassCleanup(temp.cleanup)
        work = Path(temp.name)
        work.chmod(0o755)
        docroot = work / "public"
        docroot.mkdir(mode=0o755)
        shutil.copyfile(ROOT / ".htaccess", docroot / ".htaccess")
        shutil.copyfile(ROOT / "robots.txt", docroot / "robots.txt")
        shutil.copyfile(ROOT / "sitemap.xml", docroot / "sitemap.xml")
        for page in (*PAGES, "bedankt", "beheer", "leden", "bericht", "activiteit"):
            (docroot / (page + ".php")).write_text("fixture:" + page)
        for name in INTERNAL_HELPERS:
            (docroot / name).write_text("private helper fixture")
        for directory in ("images", "images/fotoboek", "fonts", "data", "vendor", "vendor/heic2any"):
            (docroot / directory).mkdir(exist_ok=True)
        for file in ("site-i18n.js", "homepage.js", "payment-confirmation.js", "radio-sw.js", "radio.html", "fonts/fixture.woff2", "images/test.jpg", "images/fotoboek/test.jpg", "data/contact.json", "vendor/heic2any/rc045-decoder-worker.js"):
            (docroot / file).write_text("fixture " * 2048)
        with socket.socket() as sock:
            sock.bind(("127.0.0.1", 0))
            cls.port = sock.getsockname()[1]
        modules = ("mpm_event", "authz_core", "dir", "rewrite", "headers", "setenvif", "mime", "filter", "deflate")
        conf = work / "httpd.conf"
        config = [
            f'ServerRoot "{work}"',
            f'DefaultRuntimeDir "{work}"',
            f'Listen 127.0.0.1:{cls.port}',
            'ServerName localhost',
            f'PidFile "{work}/httpd.pid"',
            f'ErrorLog "{work}/error.log"',
            "LogLevel warn",
            "User www-data",
            "Group www-data",
            "TypesConfig /etc/mime.types",
            *[f"LoadModule {m}_module /usr/lib/apache2/modules/mod_{m}.so" for m in modules],
            f'DocumentRoot "{docroot}"',
            (ROOT / "scripts/coolify/apache.conf").read_text().replace("/var/www/html", str(docroot)),
        ]
        conf.write_text("\n".join(config) + "\n")
        apache = shutil.which("apache2") or "/usr/sbin/apache2"
        subprocess.run([apache, "-t", "-f", str(conf)], check=True)
        cls.process = subprocess.Popen([apache, "-f", str(conf), "-DFOREGROUND"])
        cls.addClassCleanup(cls.stop_server)
        for _ in range(100):
            if cls.process.poll() is not None:
                break
            try:
                cls.request("/")
                return
            except OSError:
                time.sleep(0.05)
        raise RuntimeError("Apache did not start: " + (work / "error.log").read_text())

    @classmethod
    def stop_server(cls):
        if cls.process.poll() is None:
            cls.process.terminate()
            try:
                cls.process.wait(timeout=5)
            except subprocess.TimeoutExpired:
                cls.process.kill()
                cls.process.wait()

    @classmethod
    def request(cls, path, host="rc045.nl", method="GET", secure=True, extra=None):
        headers = {"Host": host}
        if secure:
            headers["X-Forwarded-Proto"] = "https"
        if extra:
            headers.update(extra)
        connection = http.client.HTTPConnection("127.0.0.1", cls.port, timeout=5)
        try:
            connection.request(method, path, headers=headers)
            response = connection.getresponse()
            body = response.read()
            return response.status, dict((k.lower(), v) for k, v in response.getheaders()), body
        finally:
            connection.close()

    def redirect(self, path, target, **kwargs):
        status, headers, _ = self.request(path, **kwargs)
        self.assertEqual(status, 301)
        self.assertEqual(headers["location"], BASE + target)

    def test_internal_helpers_are_not_http_endpoints(self):
        for host in ("rc045.nl", "rc045.holox.nl"):
            for name in INTERNAL_HELPERS:
                for route in ("/" + name, "/" + name.replace(".php", ".html")):
                    for method in ("GET", "HEAD", "POST"):
                        with self.subTest(host=host, path=route, method=method):
                            status, _, body = self.request(route, host=host, method=method)
                            self.assertEqual(status, 403)
                            self.assertNotIn(b"private helper fixture", body)

    def test_csp_enforced_public_admin_and_worker_routes(self):
        def directives(policy):
            return dict((part.strip().split()[0], part.strip().split()[1:])
                        for part in policy.split(";") if part.strip())

        public_policy = {
            "default-src": ["'self'"], "base-uri": ["'self'"], "object-src": ["'none'"],
            "script-src": ["'self'", "https://gc.zgo.at"],
            "style-src": ["'self'", "https://fonts.googleapis.com"],
            "font-src": ["'self'", "https://fonts.gstatic.com"],
            "img-src": ["'self'", "data:", "blob:", "https://rc045.goatcounter.com"],
            "connect-src": ["'self'", "https://formspree.io", "https://api.open-meteo.com", "https://rc045.goatcounter.com"],
            "frame-src": ["https://www.openstreetmap.org"],
            "media-src": ["'self'", "blob:"], "worker-src": ["'self'", "blob:"],
            "form-action": ["'self'", "https://formspree.io"], "frame-ancestors": ["'self'"],
        }
        admin_policy = {
            "default-src": ["'self'"], "base-uri": ["'self'"], "object-src": ["'none'"],
            "script-src": ["'self'"], "style-src": ["'self'"], "font-src": ["'self'"],
            "img-src": ["'self'", "data:", "blob:"], "connect-src": ["'self'"],
            "frame-src": ["'none'"], "media-src": ["'self'", "blob:"],
            "worker-src": ["'self'", "blob:"], "form-action": ["'self'"], "frame-ancestors": ["'none'"],
        }
        public = (*PAGES.values(), "/aanmelden.html?lang=de", "/bedankt.html?lang=en",
                  "/bericht.html", "/activiteit.html")
        for host in ("rc045.nl", "rc045.holox.nl"):
            for path in public:
                with self.subTest(host=host, path=path):
                    status, headers, _ = self.request(path, host=host)
                    self.assertEqual(status, 200)
                    self.assertEqual(directives(headers["content-security-policy"]), public_policy)
                    self.assertNotIn("content-security-policy-report-only", headers)
            for path in ("/beheer", "/beheer.php", "/leden/", "/leden.php"):
                with self.subTest(host=host, path=path):
                    status, headers, _ = self.request(path, host=host)
                    self.assertEqual(status, 200)
                    self.assertEqual(directives(headers["content-security-policy"]), admin_policy)
                    self.assertNotIn("content-security-policy-report-only", headers)

        # auth.php keeps its separate enforced anti-framing CSP.
        self.assertIn("Content-Security-Policy: frame-ancestors 'none'",
                      (ROOT / "auth.php").read_text())

        for path in ("/data/contact.json", "/site-i18n.js", "/radio-sw.js",
                     "/radio.html", "/images/test.jpg", "/sitemap.xml"):
            status, headers, _ = self.request(path)
            self.assertEqual(status, 200, path)
            self.assertNotIn("content-security-policy-report-only", headers, path)
            self.assertNotIn("content-security-policy", headers, path)

        # A worker has its own execution policy, independent of the document.
        status, headers, _ = self.request("/vendor/heic2any/rc045-decoder-worker.js")
        self.assertEqual(status, 200)
        self.assertEqual(directives(headers["content-security-policy"]), {
            "script-src": ["'self'"], "object-src": ["'none'"], "base-uri": ["'none'"],
        })
        self.assertNotIn("content-security-policy-report-only", headers)

    def test_public_asset_cache_and_compression(self):
        import gzip
        status, headers, body = self.request("/site-i18n.js?v=test", extra={"Accept-Encoding":"gzip"})
        self.assertEqual(status,200)
        self.assertEqual(headers.get("content-encoding"),"gzip")
        self.assertIn(b"fixture",gzip.decompress(body))
        self.assertIn("max-age=3600",headers.get("cache-control",""))
        self.assertIn("accept-encoding",headers.get("vary","").lower())
        for path in ("/images/test.jpg","/fonts/fixture.woff2"):
            status, headers, _ = self.request(path)
            self.assertEqual(status,200)
            self.assertIn("max-age=604800",headers.get("cache-control",""))
        for path in ("/images/fotoboek/test.jpg","/data/contact.json","/"):
            _, headers, _ = self.request(path)
            self.assertNotIn("max-age=604800",headers.get("cache-control",""))
            self.assertNotIn("immutable",headers.get("cache-control",""))
        _, headers, _ = self.request("/radio-sw.js", extra={"Accept-Encoding":"gzip"})
        self.assertIn("no-cache",headers.get("cache-control",""))
        self.assertNotIn("content-encoding",headers)
        status, headers, _ = self.request("/images/missing.jpg")
        self.assertEqual(status,404)
        self.assertNotIn("max-age=604800",headers.get("cache-control",""))

    def test_aliases_and_query_strings(self):
        for host in ("rc045.nl", "www.rc045.nl"):
            for alias in ("/index.html", "/index.php"):
                self.redirect(alias + "?lang=de&utm_source=test",
                              "/?lang=de&utm_source=test", host=host)
            for page in (*PAGES, "bedankt"):
                if page != "index":
                    self.redirect(f"/{page}.php?lang=en", f"/{page}.html?lang=en",
                                  host=host)
        self.redirect("/?lang=en", "/?lang=en", host="www.rc045.nl")
        self.redirect("/media.html?lang=de", "/media.html?lang=de", host="www.rc045.nl")
        self.redirect("/index.html", "/", method="HEAD")
        self.redirect("/Over-ons", "/#over-ons")

    def test_canonical_pages_and_no_rewrite_loop(self):
        for path in PAGES.values():
            status, _, body = self.request(path + "?lang=de")
            self.assertEqual(status, 200, path)
            self.assertTrue(body.startswith(b"fixture:"), path)
        for path in ("/robots.txt", "/sitemap.xml"):
            self.assertEqual(self.request(path)[0], 200)

    def test_preview_and_https(self):
        status, headers, _ = self.request("/", host="rc045.holox.nl")
        self.assertEqual(status, 200)
        self.assertIn("noindex", headers["x-robots-tag"])
        self.assertEqual(self.request("/aanmelden.php", host="rc045.holox.nl")[0], 200)
        self.assertNotIn("x-robots-tag", self.request("/")[1])
        self.redirect("/?lang=en", "/?lang=en", secure=False)
        self.assertEqual(self.request("/", secure=False, extra={
            "CF-Visitor": '{"scheme":"https"}'} )[0], 200)

    def test_post_is_not_redirected(self):
        for path in ("/aanmelden.php", "/aanmelden.html", "/beheer", "/leden"):
            status, _, _ = self.request(path, method="POST")
            self.assertNotIn(status, (301, 302, 303, 307, 308), path)


if __name__ == "__main__":
    unittest.main(verbosity=2)
