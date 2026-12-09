import hashlib
import importlib.util
import io
from pathlib import Path
import tempfile
import tarfile
import unittest
from unittest.mock import Mock, patch

spec = importlib.util.spec_from_file_location(
    "sync_runtime", Path(__file__).parent.parent / "scripts/coolify/sync-runtime.py")
sync = importlib.util.module_from_spec(spec)
spec.loader.exec_module(sync)

class RuntimeSyncTests(unittest.TestCase):
    def test_allowed_paths(self):
        for p in ("data/actueel.json", "leden-data.php", "images/fotoboek/album/pic.webp"):
            self.assertTrue(sync.allowed(p))
        for p in ("../data/x.json", "/data/x.json", "data/.hidden.json",
                  "images/sponsors/shell.php", "index.php", "data-backups/x.json",
                  "beheer-log.json", "aanmelden-pogingen.php"):
            self.assertFalse(sync.allowed(p))

    def test_archive_baseline(self):
        with tempfile.TemporaryDirectory() as d:
            archive = Path(d) / "old.tar.gz"
            with tarfile.open(archive, "w:gz") as t:
                for name, value in (("./data/actueel.json", b"[]"), ("./leden-data.php", b"private"),
                                    ("./beheer-log.json", b"log")):
                    info = tarfile.TarInfo(name)
                    info.size = len(value)
                    t.addfile(info, io.BytesIO(value))
            self.assertEqual(sync.archive_manifest(archive), {
                "data/actueel.json": hashlib.sha256(b"[]").hexdigest(),
                "leden-data.php": hashlib.sha256(b"private").hexdigest()})

    def test_local_change(self):
        p = "data/actueel.json"
        with patch.object(sync, "remote_hash", return_value="old") as check:
            changed, deleted, hashes = sync.compare_remote(
                Mock(), {p:"old"}, {p:["1","1"]}, {p:"new"}, {p:["1","1"]})
            self.assertEqual(changed, {p})
            self.assertEqual(deleted, set())
            self.assertEqual(hashes, {p:"old"})
            check.assert_called_once()

    def test_remote_drift_blocks_even_unchanged_source(self):
        p = "data/actueel.json"
        with patch.object(sync, "remote_hash", return_value="remote-new"):
            with self.assertRaises(RuntimeError):
                sync.compare_remote(Mock(), {p:"old"}, {p:["1","1"]},
                                    {p:"old"}, {p:["2","2"]})

    def test_unknown_remote_file_blocks(self):
        with self.assertRaises(RuntimeError):
            sync.compare_remote(Mock(), {}, {}, {}, {"data/nieuw.json":["1","1"]})

    def test_remote_missing_blocks_unmodified_source(self):
        p = "leden-data.php"
        with self.assertRaises(RuntimeError):
            sync.compare_remote(Mock(), {p:"old"}, {}, {p:"old"}, {})

    def test_recover_partial_publish(self):
        p = "data/actueel.json"
        with patch.object(sync, "remote_hash", return_value="new"):
            changed, _, hashes = sync.compare_remote(
                Mock(), {p:"old"}, {}, {p:"new"}, {p:["1","1"]})
            self.assertEqual(changed, {p})
            self.assertEqual(hashes[p], "new")

    def test_deletion(self):
        p = "images/fotoboek/a.jpg"
        with patch.object(sync, "remote_hash", return_value="old"):
            _, deleted, _ = sync.compare_remote(
                Mock(), {p:"old"}, {}, {}, {p:["1","1"]})
            self.assertEqual(deleted, {p})

    def test_audit_hashes_unchanged_metadata(self):
        p = "data/actueel.json"
        with patch.object(sync, "remote_hash", return_value="different"):
            with self.assertRaises(RuntimeError):
                sync.compare_remote(Mock(), {p:"old"}, {p:["1","1"]}, {p:"old"},
                                    {p:["1","1"]}, audit=True)

if __name__ == "__main__":
    unittest.main()
