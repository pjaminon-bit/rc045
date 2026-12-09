"""HTTP-regressies met een volledig tijdelijke PHP-installatie.
Geen productieconfiguratie, externe mail, DeepL-aanroep of echte leden.
"""
import http.client
import json
import pathlib
import shutil
import socket
import subprocess
import tempfile
import time
import urllib.parse
from http.cookies import SimpleCookie

ROOT = pathlib.Path(__file__).resolve().parents[1]
FILES = ("auth.php", "data-slot.php", "leden-opslag.php", "paneel-hulp.php",
         "aanmelden-ontvangst.php", "vertaal.php", "standby.php")


def check(ok, message):
    if not ok:
        raise AssertionError(message)


with tempfile.TemporaryDirectory(prefix="rc045-http-") as directory:
    root = pathlib.Path(directory)
    for name in FILES:
        shutil.copyfile(ROOT / name, root / name)
    (root / "sessions").mkdir()
    (root / "beheer-config.php").write_text(
        "<?php $BEHEER_WACHTWOORD = 'Uitsluitend-test-master-123';\n", encoding="utf-8"
    )
    hashed = subprocess.check_output(
        ["php", "-r", 'echo password_hash("Uitsluitend-test-123", PASSWORD_DEFAULT);'],
        text=True,
    )
    users = [
        {"gebruikersnaam": "testlid", "hash": hashed, "tabs": ["homepage"]},
        {"gebruikersnaam": "legacy", "hash": hashed},
    ]
    user_file = root / "beheer-users.json"
    user_file.write_text(json.dumps(users), encoding="utf-8")
    (root / "auth-test.php").write_text(
        """<?php
require __DIR__ . '/auth.php';
header('Content-Type: application/json');
$rechten = authRechten(['homepage'=>'Homepage','gebruikers'=>'Gebruikers']);
echo json_encode(['ingelogd'=>$ingelogd,'master'=>$isMaster,'csrf'=>$csrfToken,
'tabs'=>$rechten['toegestaneTabs'],'csrf_ok'=>csrfOk(),'fout'=>$inlogFout]);
""", encoding="utf-8"
    )
    with socket.socket() as sock:
        sock.bind(("127.0.0.1", 0))
        port = sock.getsockname()[1]
    with (root / "php.log").open("w+") as log:
        proc = subprocess.Popen(
            ["php", "-d", "session.save_path=" + str(root / "sessions"),
             "-S", f"127.0.0.1:{port}", "-t", str(root)],
            stdout=log, stderr=subprocess.STDOUT,
        )
        try:
            def request(path, data=None, cookie="", headers=None):
                h = dict(headers or {})
                if cookie:
                    h["Cookie"] = cookie
                body = None
                if data is not None:
                    body = urllib.parse.urlencode(data, doseq=True)
                    h["Content-Type"] = "application/x-www-form-urlencoded"
                conn = http.client.HTTPConnection("127.0.0.1", port, timeout=10)
                try:
                    conn.request("GET" if data is None else "POST", "/" + path, body, h)
                    r = conn.getresponse()
                    raw = r.read()
                    for key, value in r.getheaders():
                        if key.lower() == "set-cookie":
                            jar = SimpleCookie()
                            jar.load(value)
                            if "PHPSESSID" in jar:
                                cookie = "PHPSESSID=" + jar["PHPSESSID"].value
                    return r.status, json.loads(raw) if raw else {}, cookie
                finally:
                    conn.close()

            for attempt in range(50):
                try:
                    status, anonymous, cookie = request("auth-test.php")
                    break
                except OSError:
                    time.sleep(0.1)
            else:
                raise RuntimeError("PHP-testserver niet gestart")
            check(status == 200 and not anonymous["ingelogd"] and anonymous["tabs"] == [], "Anoniem heeft rechten")
            status, invalid, _ = request("auth-test.php", {"formulier": "inloggen", "csrf[]": "x"}, cookie)
            check(status == 200 and not invalid["csrf_ok"] and not invalid["ingelogd"], "Array-CSRF moet veilig worden geweigerd")

            def login(name, password):
                _, start, c = request("auth-test.php")
                status, _, c = request("auth-test.php", {
                    "formulier": "inloggen", "csrf": start["csrf"], "gebruikersnaam": name,
                    "wachtwoord": password,
                }, c)
                check(status in (302, 303), "Login mislukt: " + name)
                _, result, c = request("auth-test.php", cookie=c)
                check(result["ingelogd"], "Sessie ontbreekt na login")
                return result, c

            normal, normal_cookie = login("testlid", "Uitsluitend-test-123")
            check(normal["tabs"] == ["homepage"] and not normal["master"], "Onjuiste expliciete rechten")
            legacy, _ = login("legacy", "Uitsluitend-test-123")
            check(legacy["tabs"] == [], "Legacy-account kreeg impliciete rechten")
            master, _ = login("", "Uitsluitend-test-master-123")
            check(master["master"] and "gebruikers" in master["tabs"], "Masterrecht ontbreekt")
            status, _, _ = request("vertaal.php", {}, normal_cookie, {"X-RC045-Tab": "homepage"})
            check(status == 403, "DeepL zonder CSRF niet geweigerd")
            status, _, _ = request("vertaal.php", {}, normal_cookie, {
                "X-RC045-Tab": "agenda", "X-CSRF-Token": normal["csrf"],
            })
            check(status == 403, "DeepL zonder tabrecht niet geweigerd")
            user_file.write_text(json.dumps(users[1:]), encoding="utf-8")
            _, deleted, _ = request("auth-test.php", cookie=normal_cookie)
            check(not deleted["ingelogd"] and not deleted["tabs"], "Verwijderd account behoudt sessie")

            form = {
                "voornaam": "Fictief", "achternaam": "Test", "geboortedatum": "2000-01-01",
                "straat": "Teststraat", "huisnummer": "1", "postcode": "1234 AB",
                "stad": "Testplaats", "land": "Nederland", "email": "test@example.invalid",
                "mobiel": "", "akkoord_reglement": "ja", "akkoord_betaling": "ja",
                "contributiebedrag": "0.01",
            }
            endpoint = "aanmelden-ontvangst.php"
            check(request(endpoint)[0] == 405, "GET-aanmelding toegestaan")
            check(request(endpoint, dict(form, akkoord_betaling=""))[0] == 400, "Akkoord niet verplicht")
            check(request(endpoint, dict(form, geboortedatum="2026-02-31"))[0] == 400, "Ongeldige datum aanvaard")
            status, result, _ = request(endpoint, form)
            check(status == 200 and result["contributie"]["inschrijfgeld"] == 10, "Geldig lid niet opgeslagen of clienttarief vertrouwd")
            check(request(endpoint, form)[0] == 200, "Herhaling niet idempotent")
            check(request(endpoint, dict(form, voornaam="Ander"))[0] == 200, "Gezinslid met gedeelde mail afgewezen")
            check(request(endpoint, dict(form, voornaam="Limiet"))[0] == 429, "IP-limiet niet gehandhaafd")
            member_file = root / "leden-data.php"
            raw = member_file.read_text(encoding="utf-8")
            records = json.loads(raw[raw.index("{"):])["leden"]
            check(len(records) == 2, "Dubbele aanmelding opgeslagen")
            check(records[0]["aanmelding_akkoord"]["betaling"] is True, "Akkoord niet opgeslagen")
            (root / "aanmelden-pogingen.php").unlink()
            phone = dict(form, email="", mobiel="+31 612345678", voornaam="Telefoon")
            check(request(endpoint, phone)[0] == 200 and request(endpoint, phone)[0] == 200, "Telefoonaanmelding of herhaling mislukt")
            raw = member_file.read_text(encoding="utf-8")
            check(len(json.loads(raw[raw.index("{"):])["leden"]) == 3, "Telefoonherhaling opgeslagen")
            corrupt = "<?php exit; ?>\n{ongeldig"
            member_file.write_text(corrupt, encoding="utf-8")
            check(request(endpoint, dict(form, voornaam="Corrupt"))[0] == 503, "Beschadigd bestand niet geweigerd")
            check(member_file.read_text(encoding="utf-8") == corrupt, "Beschadigd bestand overschreven")
            print("HTTP-regressietests geslaagd.")
        except Exception:
            log.seek(0)
            print(log.read())
            raise
        finally:
            proc.terminate()
            proc.wait(timeout=10)
