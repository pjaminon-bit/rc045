#!/usr/bin/env python3
"""Read the actual Lighthouse JSON reports, report lab metrics and regressions."""
import json
import math
from pathlib import Path
import sys
from urllib.parse import urlparse

root = Path(sys.argv[1])
device = sys.argv[2]
pages = {"home": "/", "crawler": "/crawlerbaan.html", "aanmelden": "/aanmelden.html", "fotoboek": "/fotoboek.html"}

def load(stage, page, path):
    report = json.loads((root / f"{stage}-{page}.json").read_text())
    if report.get("runtimeError"):
        raise ValueError(f"{stage}/{page}: {report['runtimeError']}")
    url = urlparse(report.get("finalDisplayedUrl") or report.get("finalUrl", ""))
    if url.hostname != "127.0.0.1" or url.path != path:
        raise ValueError(f"{stage}/{page}: Unexpected final URL {url.geturl()}")
    if page == "fotoboek" and "album=seo-fixture" not in url.query:
        raise ValueError("Albumdetail niet gemeten")
    audits = report["audits"]
    def metric(name):
        number = audits[name]["numericValue"]
        if not isinstance(number, (int,float)) or not math.isfinite(number) or number < 0:
            raise ValueError(f"{stage}/{page}: invalid metric {name}")
        return number
    score = report["categories"]["performance"]["score"]
    if not isinstance(score,(int,float)) or not math.isfinite(score) or not 0 <= score <= 1:
        raise ValueError(f"{stage}/{page}: invalid performance score")
    network = audits["network-requests"]["details"]["items"]
    local = [r for r in network if urlparse(r.get("url","")).hostname == "127.0.0.1"]
    if not local:
        raise ValueError(f"{stage}/{page}: geen lokale netwerkrecords")
    nodes = audits.get("lcp-breakdown-insight",{}).get("details",{}).get("items",[])
    lcp_node = next((x.get("selector","") for x in nodes if x.get("type")=="node"),"onbekend")
    largest = sorted(local,key=lambda item:item.get("transferSize",0) or 0,reverse=True)[:3]
    paths = {urlparse(x.get("url","")).path for x in local}
    return {"paths":paths,"lcp_node":lcp_node,"largest":largest,"score":score*100,"lcp":metric("largest-contentful-paint"),
            "cls":metric("cumulative-layout-shift"),"tbt":metric("total-blocking-time"),
            "fcp":metric("first-contentful-paint"),
            "bytes":sum(r.get("transferSize",0) or 0 for r in local), "requests":len(local)}

print(f"## Lighthouse – {device}")
print("Zelfde runner, Chrome en fictieve gegevens; externe fonts/analytics/weer/kaart/icoonbronnen geblokkeerd. Eén labrun per versie/pagina. Geen echte bezoekersdata of INP-meting; TBT is een labindicator voor main-thread blocking.")
print()
print("| Pagina | Score | LCP (s) | CLS | TBT (ms) | FCP (s) | Lokaal (KiB) | Requests |")
print("|---|---:|---:|---:|---:|---:|---:|---:|")
warnings = []
asset_checks = []
details = []
for page,path in pages.items():
    a,b = load("before",page,path),load("after",page,path)
    def pair(key, fmt, scale=1):
        return f"{a[key]/scale:{fmt}} → {b[key]/scale:{fmt}}"
    print(f"| {page} | {pair('score','.0f')} | {pair('lcp','.2f',1000)} | {pair('cls','.3f')} | {pair('tbt','.0f')} | {pair('fcp','.2f',1000)} | {pair('bytes','.0f',1024)} | {pair('requests','.0f')} |")
    details.append((page,b["lcp_node"],b["largest"]))
    # These are deterministic resource-selection checks, not a timing gate.
    if "/fonts/InterPublicLatin.woff2" not in b["paths"]:
        asset_checks.append(f"{page}: Latin subset niet geladen")
    if "/fonts/InterVariable.woff2" in b["paths"]:
        warnings.append(f"{page}: volledig Inter-font is ook geladen; controleer fallbacktekens")
    expected_logo = "/images/optimized/logo-320.webp" if page=="home" else "/images/optimized/logo-144.webp"
    if expected_logo not in b["paths"] or "/rc045-logo.png" in b["paths"]:
        asset_checks.append(f"{page}: geoptimaliseerd logo niet exclusief gebruikt")
    if page=="fotoboek":
        hero="/images/optimized/fotoboek-hero-"+("mobile" if device=="mobile" else "desktop")+".webp"
        if hero not in b["paths"] or "/images/crawlercollage.jpg" in b["paths"]:
            asset_checks.append("fotoboek: verkeerde achtergrondbron geladen")
    for key, threshold in (("lcp",2500),("cls",0.1),("tbt",200)):
        if b[key] > threshold:
            warnings.append(f"{page}: {key.upper()} boven labrichtlijn ({b[key]:.2f})")
    for key, allowance in (("lcp",500),("tbt",200),("cls",0.05),("bytes",100*1024)):
        if b[key] > a[key]*1.25 + allowance:
            warnings.append(f"{page}: {key.upper()} toegenomen ten opzichte van baseline")
print()
print("### LCP-elementen en grootste lokale bestanden (na)")
for page,node,largest in details:
    print(f"- **{page}**: `{node}`")
    for request in largest:
        asset = urlparse(request["url"]).path
        print(f"  - `{asset}`: {(request.get('transferSize',0) or 0)/1024:.1f} KiB")
print()
print("### Aandachtspunten")
for warning in warnings:
    print("- " + warning)
    print("::warning::" + warning, file=sys.stderr)
if not warnings:
    print("Geen waarschuwingen op basis van deze labruns.")
print()
print("De timingrichtlijnen zijn signalen, geen harde scoregate bij een enkele meting. Ontbrekende/ongeldige rapporten, runtimefouten en verkeerde doel-URL's laten de workflow falen. Assetgroottes, HTTP-headers en dubbele CMS-verzoeken hebben afzonderlijke harde regressiechecks.")

if asset_checks:
    for issue in asset_checks:
        print("::error::"+issue,file=sys.stderr)
    raise SystemExit(1)
