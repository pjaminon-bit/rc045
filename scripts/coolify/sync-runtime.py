#!/usr/bin/env python3
"""RC045 one-way runtime replication. Run locally on the Coolify host as root."""
import argparse
import contextlib
import fcntl
import ftplib
import getpass
import hashlib
import io
import json
import os
from pathlib import Path, PurePosixPath
import secrets
import shutil
import ssl
import stat
import subprocess
import tarfile
import tempfile

HOST = "ams101.yourwebhoster.com"
CONTAINER = "61cr8c9j3aujexr5hb3kmatm"
CONFIG = Path("/etc/rc045-sync/config.json")
STATE = Path("/var/lib/rc045-sync")
DIRS = ("data", "images/fotoboek", "images/sponsors")
FILES = ("beheer-config.php", "beheer-users.json", "vertaal-config.php",
         "leden-data.php", "vergaderingen-data.php", "taken-data.php",
         "operationele-taken-data.php", "evenementen-data.php")
MARKER = "data-backups/.rc045-standby"
MARKER_TEXT = b"rc045-standby-v1\n"

def safe_name(name):
    return bool(name) and not name.startswith(".") and not any(
        c in name for c in ("/", "\\", "\r", "\n", "\x00"))

def allowed(path):
    p = PurePosixPath(path)
    if p.is_absolute() or not all(safe_name(x) for x in p.parts):
        return False
    if path in FILES:
        return True
    if path.startswith("data/"):
        return p.suffix.lower() == ".json"
    if any(path.startswith(d + "/") for d in DIRS[1:]):
        return p.suffix.lower() in (".jpg", ".jpeg", ".png", ".webp", ".gif",
                                    ".avif", ".svg", ".heic", ".heif", ".ico")
    return False

def hash_stream(f):
    return hashlib.file_digest(f, "sha256").hexdigest()

def hash_file(path):
    with os.fdopen(os.open(path, os.O_RDONLY | os.O_NOFOLLOW), "rb") as f:
        if not stat.S_ISREG(os.fstat(f.fileno()).st_mode):
            raise RuntimeError("Unexpected file type")
        return hash_stream(f)

def root_dir():
    info = json.loads(subprocess.check_output(["docker", "inspect", CONTAINER]))[0]
    mounts = [m for m in info["Mounts"] if m["Destination"] == "/var/www/html"
              and m["Type"] == "volume" and "rc045-runtime" in m["Name"]]
    if len(mounts) != 1 or not info["State"]["Running"]:
        raise RuntimeError("RC045 volume/container not available")
    root = Path(mounts[0]["Source"])
    if (root / ".rc045-runtime").read_text().strip() != "rc045-runtime-v1":
        raise RuntimeError("Invalid runtime marker")
    if (root / MARKER).exists():
        raise RuntimeError("Coolify is standby, sync refused")
    return root

def snapshot(root, dest):
    result = {}
    def copy(path):
        rel = path.relative_to(root).as_posix()
        if not allowed(rel) or path.is_symlink() or not path.is_file():
            raise RuntimeError("Unexpected local runtime path; review required")
        target = dest / rel
        target.parent.mkdir(parents=True, exist_ok=True)
        with os.fdopen(os.open(path, os.O_RDONLY | os.O_NOFOLLOW), "rb") as src:
            if not stat.S_ISREG(os.fstat(src.fileno()).st_mode):
                raise RuntimeError("Unexpected source file type")
            with target.open("xb") as dst:
                shutil.copyfileobj(src, dst)
        result[rel] = hash_file(target)
    lock = root / "data-backups/.data.lock"
    # Match the PHP worker's ownership when creating a missing lock file.
    owner = lock.parent.stat()
    try:
        fd = os.open(lock, os.O_CREAT | os.O_EXCL | os.O_RDWR | os.O_NOFOLLOW, 0o600)
        os.fchown(fd, owner.st_uid, owner.st_gid)
    except FileExistsError:
        fd = os.open(lock, os.O_RDWR | os.O_NOFOLLOW)
    with os.fdopen(fd, "a+b") as f:
        if not stat.S_ISREG(os.fstat(f.fileno()).st_mode):
            raise RuntimeError("Unexpected data lock type")
        fcntl.flock(f, fcntl.LOCK_EX)
        for directory in DIRS:
            p = root / directory
            if not p.is_dir() or p.is_symlink():
                raise RuntimeError("Required runtime directory absent")
            for current, dirs, files in os.walk(p, followlinks=False):
                dirs[:] = [x for x in dirs if not x.startswith(".")]
                for name in dirs:
                    if (Path(current) / name).is_symlink():
                        raise RuntimeError("Unexpected local symlink")
                for name in files:
                    if not name.startswith("."):
                        copy(Path(current) / name)
        for name in FILES:
            p = root / name
            if p.exists() or p.is_symlink():
                copy(p)
    if not any(k.startswith("data/") for k in result):
        raise RuntimeError("Empty CMS snapshot")
    return result

def archive_manifest(archive):
    result = {}
    with tarfile.open(archive, "r:gz") as tar:
        for m in tar:
            name = PurePosixPath(m.name).as_posix()
            if m.isfile() and allowed(name):
                if name in result:
                    raise RuntimeError("Duplicate archive path")
                with tar.extractfile(m) as f:
                    result[name] = hash_stream(f)
    if not any(p.startswith("data/") for p in result):
        raise RuntimeError("Invalid baseline archive")
    return result

def listing(ftp, path):
    return {name: facts for name, facts in ftp.mlsd(path, facts=["type", "size", "modify"])
            if name not in (".", "..") and facts.get("type") not in ("cdir", "pdir")}

def fingerprint(facts):
    return [facts.get("size"), facts.get("modify")]

def remote_paths(ftp):
    result = {}
    def walk(path):
        for name, facts in listing(ftp, path).items():
            if name.startswith("."):
                continue
            if not safe_name(name):
                raise RuntimeError("Unsafe remote path")
            sub = path + "/" + name
            if facts.get("type") == "dir":
                walk(sub)
            elif facts.get("type") == "file" and allowed(sub):
                result[sub] = fingerprint(facts)
            else:
                raise RuntimeError("Unexpected remote entry type; review required")
    top = listing(ftp, ".")
    for name in FILES:
        if name in top:
            if top[name].get("type") != "file":
                raise RuntimeError("Unexpected remote file type")
            result[name] = fingerprint(top[name])
    if top.get("data", {}).get("type") != "dir" or top.get("images", {}).get("type") != "dir":
        raise RuntimeError("Unexpected remote RC045 root")
    images = listing(ftp, "images")
    for d in DIRS:
        parent, name = (images, d.split("/")[-1]) if "/" in d else (top, d)
        if name in parent:
            if parent[name].get("type") != "dir":
                raise RuntimeError("Unexpected remote directory type")
            walk(d)
    return result

def remote_hash(ftp, path):
    h = hashlib.sha256()
    ftp.retrbinary("RETR " + path, h.update)
    return h.hexdigest()

def marker(ftp):
    buf = bytearray()
    def collect(chunk):
        if len(buf) + len(chunk) > 128:
            raise RuntimeError("Invalid standby marker")
        buf.extend(chunk)
    ftp.retrbinary("RETR " + MARKER, collect)
    if buf != MARKER_TEXT:
        raise RuntimeError("Centio is not marked standby")

def mkdir_parents(ftp, path):
    parts = PurePosixPath(path).parts[:-1]
    for i, part in enumerate(parts):
        parent = "/".join(parts[:i]) or "."
        entries = listing(ftp, parent)
        if part not in entries:
            ftp.mkd("/".join(parts[:i+1]))
        elif entries[part].get("type") != "dir":
            raise RuntimeError("Remote parent is not a directory")

def atomic_json(path, data):
    fd, temp = tempfile.mkstemp(prefix=".state-", dir=path.parent)
    try:
        with os.fdopen(fd, "w") as f:
            json.dump(data, f, sort_keys=True)
            f.flush()
            os.fsync(f.fileno())
        os.replace(temp, path)
    finally:
        if os.path.exists(temp):
            os.unlink(temp)

def credentials():
    st = CONFIG.stat()
    if st.st_uid != 0 or stat.S_IMODE(st.st_mode) != 0o600 or CONFIG.is_symlink():
        raise RuntimeError("Config must be root-owned 0600 regular file")
    cfg = json.loads(CONFIG.read_text())
    return cfg["username"], cfg["password"]

def upload(ftp, stage, path, digest):
    tmp = "data-backups/.rc045-sync-" + secrets.token_hex(16)
    try:
        with (stage / path).open("rb") as f:
            ftp.storbinary("STOR " + tmp, f)
        if remote_hash(ftp, tmp) != digest:
            raise RuntimeError("Upload verification failed")
        mkdir_parents(ftp, path)
        # Never delete the destination to work around an unsupported rename.
        ftp.rename(tmp, path)
        if remote_hash(ftp, path) != digest:
            raise RuntimeError("Published file verification failed")
    finally:
        with contextlib.suppress(ftplib.error_perm):
            ftp.delete(tmp)

def backup(ftp, path, expected, dest):
    p = dest / path
    p.parent.mkdir(parents=True, exist_ok=True)
    with p.open("xb") as f:
        ftp.retrbinary("RETR " + path, f.write)
    if hash_file(p) != expected:
        raise RuntimeError("Remote file changed during backup")

def compare_remote(ftp, previous, oldmeta, current, remote, audit=False):
    """Validate remote state before the first publishing operation."""
    if set(remote) - (set(previous) | set(current)):
        raise RuntimeError("Unexpected remote files; reconcile first")
    changed = {p for p, h in current.items() if previous.get(p) != h}
    deleted = set(previous) - set(current)
    actual_hashes = {}
    for p in sorted(set(previous) | set(current)):
        if p not in remote:
            actual = None
        elif (audit or p in changed or p in deleted or p not in previous
              or remote[p] != oldmeta.get(p) or None in remote[p]):
            actual = remote_hash(ftp, p)
        else:
            actual = previous[p]
        if actual != previous.get(p) and actual != current.get(p):
            raise RuntimeError("Remote change detected; replication refused")
        actual_hashes[p] = actual
    return changed, deleted, actual_hashes


def run(args):
    root = root_dir()
    if args.mode == "sync" and not (STATE / "enabled").is_file():
        raise RuntimeError("Replication not explicitly enabled")
    username, password = credentials()
    with tempfile.TemporaryDirectory(prefix="snapshot-", dir=STATE) as folder:
        stage = Path(folder)
        with ftplib.FTP_TLS(context=ssl.create_default_context(), timeout=45) as ftp:
            ftp.connect(HOST, 21)
            ftp.login(username, password)
            ftp.prot_p()
            if args.mode == "freeze-centio":
                if not args.confirm_live_coolify:
                    raise RuntimeError("Confirm public production is served by Coolify first")
                # Verify the exact deployed write guard before creating marker.
                for path in ("standby.php", "auth.php", "aanmelden-ontvangst.php", "data-slot.php"):
                    if remote_hash(ftp, path) != hash_file(root / path):
                        raise RuntimeError("Centio write guard is not deployed")
                if "data-backups" not in listing(ftp, "."):
                    ftp.mkd("data-backups")
                ftp.storbinary("STOR " + MARKER, io.BytesIO(MARKER_TEXT))
                marker(ftp)
                print("Centio standby marker set. Verify direct-origin write blocking.")
                return
            marker(ftp)
            remote = remote_paths(ftp)
            statefile = STATE / "manifest.json"
            if args.mode == "baseline":
                if not args.archive:
                    raise RuntimeError("Specify the original migration archive")
                if statefile.exists() or (STATE / "enabled").exists():
                    raise RuntimeError("Existing baseline; do not reset automatically")
                expected = archive_manifest(args.archive)
                if set(remote) != set(expected):
                    raise RuntimeError("Centio path set differs from original export")
                for p, h in sorted(expected.items()):
                    if remote_hash(ftp, p) != h:
                        raise RuntimeError("Centio content differs from original export; reconcile first")
                atomic_json(statefile, {"hashes": expected, "metadata": remote})
                print("Read-only baseline verified:", len(expected), "files")
                return

            previous_state = json.loads(statefile.read_text())
            previous = previous_state["hashes"]
            oldmeta = previous_state["metadata"]
            if not all(allowed(p) for p in previous):
                raise RuntimeError("Invalid manifest")
            current = snapshot(root, stage)
            changed, deleted, actual_hashes = compare_remote(
                ftp, previous, oldmeta, current, remote, audit=args.mode == "audit")
            if args.mode == "audit":
                print("Read-only verification complete; pending updates:", len(changed),
                      "pending removals:", len(deleted))
                return

            # Recovery preimages stay in a private host directory; no data is sent to GitHub.
            recovery = STATE / "recovery" / secrets.token_hex(16)
            for p in sorted(changed | deleted):
                if actual_hashes[p] is not None and actual_hashes[p] != current.get(p):
                    backup(ftp, p, actual_hashes[p], recovery)
            marker(ftp)
            # Upload images before JSON references, remove obsolete files last.
            for p in sorted(changed, key=lambda x: (not x.startswith("images/"), x)):
                marker(ftp)
                if actual_hashes[p] != current[p]:
                    upload(ftp, stage, p, current[p])
                previous[p] = current[p]
                parent, name = p.rsplit("/", 1) if "/" in p else (".", p)
                oldmeta[p] = fingerprint(listing(ftp, parent)[name])
                atomic_json(statefile, {"hashes": previous, "metadata": oldmeta})
            for p in sorted(deleted):
                marker(ftp)
                if p in remote:
                    # Move instead of irreversible deletion.
                    ftp.rename(p, "data-backups/.rc045-sync-removed-" + secrets.token_hex(16))
                previous.pop(p, None)
                oldmeta.pop(p, None)
                atomic_json(statefile, {"hashes": previous, "metadata": oldmeta})
            # Also refresh verified metadata for unchanged files.
            atomic_json(statefile, {"hashes": current, "metadata": remote_paths(ftp)})
            print("Replication complete; updated:", len(changed), "removed:", len(deleted))

def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("mode", choices=("configure", "freeze-centio", "baseline", "audit", "sync"))
    parser.add_argument("--archive")
    parser.add_argument("--confirm-live-coolify", action="store_true")
    args = parser.parse_args()
    os.umask(0o077)
    if os.geteuid() != 0:
        raise SystemExit("Run as root")
    STATE.mkdir(mode=0o700, parents=True, exist_ok=True)
    with (STATE / "run.lock").open("a+b") as lock:
        fcntl.flock(lock, fcntl.LOCK_EX | fcntl.LOCK_NB)
        if args.mode == "configure":
            CONFIG.parent.mkdir(mode=0o700, parents=True, exist_ok=True)
            if CONFIG.exists():
                raise RuntimeError("Credentials already configured")
            atomic_json(CONFIG, {"username": input("FTPS username: "),
                                 "password": getpass.getpass("FTPS password: ")})
            print("Credentials stored locally, root only.")
        else:
            run(args)

if __name__ == "__main__":
    try:
        main()
    except Exception as exc:
        # Never log FTP server replies, private filenames, contents or secrets.
        if isinstance(exc, RuntimeError):
            print("RC045 sync failed:", str(exc))
        else:
            print("RC045 sync failed:", type(exc).__name__)
        raise SystemExit(1)
