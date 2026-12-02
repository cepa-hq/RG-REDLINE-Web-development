"""Deterministic additive plugin package, with per-file release hashes."""
from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED
import hashlib, json

root = Path(__file__).resolve().parents[2]
folder = root / 'rg-redline-aperture-header'
output = Path(__file__).parent / 'rg-redline-aperture-header-1.0.10.zip'
files = sorted(p for p in folder.rglob('*') if p.is_file())
with ZipFile(output, 'w', ZIP_DEFLATED, compresslevel=9) as archive:
    for path in files:
        info = ZipInfo(str(path.relative_to(root)), (2026, 12, 1, 0, 0, 0))
        info.compress_type = ZIP_DEFLATED
        info.external_attr = 0o644 << 16
        archive.writestr(info, path.read_bytes(), compresslevel=9)
manifest = {
    'version':'1.0.10', 'target':'https://rg-redline.com',
    'zip':output.name, 'bytes':output.stat().st_size,
    'sha256':hashlib.sha256(output.read_bytes()).hexdigest(),
    'files':{str(p.relative_to(root)):hashlib.sha256(p.read_bytes()).hexdigest() for p in files}
}
output.with_suffix('.manifest.json').write_text(json.dumps(manifest, indent=2)+'\n')
print(json.dumps({k:v for k,v in manifest.items() if k!='files'}))
