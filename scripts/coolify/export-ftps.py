"""Read the existing FTPS production runtime into a private staging directory."""
import ftplib
import os
from pathlib import Path
import ssl
import sys

HOST = "ams101.yourwebhoster.com"
DIRECTORIES = ("data", "data-backups", "images/fotoboek", "images/sponsors")
FILES = (
    "beheer-config.php", "beheer-users.json", "beheer-log.json",
    "beheer-login-pogingen.json", "vertaal-config.php", "leden-data.php",
    "vergaderingen-data.php", "taken-data.php", "operationele-taken-data.php",
    "evenementen-data.php", "aanmelden-pogingen.php",
)

def valid_name(name):
    return name not in ("", ".", "..") and not any(
        c in name for c in ("/", "\\", "\r", "\n", "\x00")
    )

def listing(ftp, path):
    return {name: facts.get("type", "").lower()
            for name, facts in ftp.mlsd(path, facts=["type"])
            if name not in (".", "..") and facts.get("type") not in ("cdir", "pdir")}

def retrieve(ftp, remote, destination):
    destination.parent.mkdir(mode=0o700, parents=True, exist_ok=True)
    with destination.open("xb") as handle:
        ftp.retrbinary("RETR " + remote, handle.write)

def mirror(ftp, remote, destination):
    destination.mkdir(mode=0o700, parents=True, exist_ok=False)
    count = 0
    for name, kind in listing(ftp, remote).items():
        if not valid_name(name):
            raise ValueError("Unsafe path in source directory")
        if kind == "dir":
            count += mirror(ftp, remote + "/" + name, destination / name)
        elif kind == "file":
            retrieve(ftp, remote + "/" + name, destination / name)
            count += 1
        else:
            raise ValueError("Unexpected FTP entry type")
    return count

def export(destination):
    os.umask(0o077)
    if not destination.is_dir() or any(destination.iterdir()):
        raise ValueError("Staging directory must be empty")
    with ftplib.FTP_TLS(context=ssl.create_default_context(), timeout=60) as ftp:
        ftp.connect(HOST, 21)
        ftp.login(os.environ["FTP_USERNAME"], os.environ["FTP_PASSWORD"])
        ftp.prot_p()
        root = listing(ftp, ".")
        if root.get("data") != "dir":
            raise ValueError("Required data directory missing")
        if "images" in root and root["images"] != "dir":
            raise ValueError("Unexpected images entry")
        images = listing(ftp, "images") if root.get("images") == "dir" else {}
        count = 0
        for path in DIRECTORIES:
            entries, name = (images, path.split("/")[-1]) if "/" in path else (root, path)
            if name not in entries:
                print("Optional directory absent:", path)
                continue
            if entries[name] != "dir":
                raise ValueError("Expected directory")
            count += mirror(ftp, path, destination / path)
        for name in FILES:
            if name not in root:
                print("Optional runtime file absent:", name)
                continue
            if root[name] != "file":
                raise ValueError("Expected regular file")
            retrieve(ftp, name, destination / name)
            count += 1
        print("Export complete; file count:", count)

if __name__ == "__main__":
    try:
        export(Path(sys.argv[1]))
    except Exception as exc:
        # Never log server responses, file contents, member filenames, or secrets.
        print("FTPS export failed:", type(exc).__name__, file=sys.stderr)
        sys.exit(1)
