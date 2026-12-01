from pathlib import Path
import hashlib,json,zipfile
root=Path(__file__).resolve().parent
plugin=root/'rg-redline-frontend';build=root/'build';build.mkdir(exist_ok=True)
files={str(p.relative_to(plugin)):{'bytes':p.stat().st_size,'sha256':hashlib.sha256(p.read_bytes()).hexdigest()} for p in sorted(plugin.rglob('*')) if p.is_file()}
target=build/'rg-redline-frontend-1.0.0.zip'
with zipfile.ZipFile(target,'w',zipfile.ZIP_DEFLATED,compresslevel=9) as z:
    for p in sorted(plugin.rglob('*')):
        if p.is_file():
            entry=zipfile.ZipInfo('rg-redline-frontend/'+str(p.relative_to(plugin)),(2026,12,1,0,0,0));entry.compress_type=zipfile.ZIP_DEFLATED;entry.external_attr=0o100644<<16;z.writestr(entry,p.read_bytes())
manifest={'version':'1.0.0','files':files,'zip':{'bytes':target.stat().st_size,'sha256':hashlib.sha256(target.read_bytes()).hexdigest()}}
(root/'MANIFEST.json').write_text(json.dumps(manifest,indent=2)+'\n')
(build/'stability-candidate.html').write_text('\n'.join(p.read_text() for p in sorted(plugin.rglob('*')) if p.is_file() and p.suffix in ['.php','.css','.js','.svg']))
print(json.dumps({'zip':str(target),**manifest['zip'],'runtime_files':len(files)}))
