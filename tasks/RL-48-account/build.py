from pathlib import Path
import hashlib,json,zipfile
root=Path(__file__).resolve().parent
plugin=root/'rg-redline-account';build=root/'build';build.mkdir(exist_ok=True)
manifest={str(p.relative_to(plugin)):{'bytes':p.stat().st_size,'sha256':hashlib.sha256(p.read_bytes()).hexdigest()} for p in sorted(plugin.rglob('*')) if p.is_file()}
zip_path=build/'rg-redline-account-1.0.0.zip'
with zipfile.ZipFile(zip_path,'w',zipfile.ZIP_DEFLATED,compresslevel=9) as z:
    for p in sorted(plugin.rglob('*')):
        if p.is_file():
            entry=zipfile.ZipInfo('rg-redline-account/'+str(p.relative_to(plugin)),(2026,12,1,0,0,0));entry.compress_type=zipfile.ZIP_DEFLATED;entry.external_attr=0o100644<<16;z.writestr(entry,p.read_bytes())
(root/'MANIFEST.json').write_text(json.dumps({'version':'1.0.0','files':manifest,'zip':{'bytes':zip_path.stat().st_size,'sha256':hashlib.sha256(zip_path.read_bytes()).hexdigest()}},indent=2)+'\n')
candidate='\n'.join(p.read_text() for p in sorted(plugin.rglob('*')) if p.is_file() and p.suffix in ['.php','.css','.js','.svg'])
(build/'stability-candidate.html').write_text(candidate)
print(json.dumps({'zip':str(zip_path),'bytes':zip_path.stat().st_size,'sha256':hashlib.sha256(zip_path.read_bytes()).hexdigest(),'runtime_files':len(manifest)}))
