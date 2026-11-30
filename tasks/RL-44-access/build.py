from pathlib import Path
import hashlib,json,zipfile,base64
r=Path(__file__).parent;plugin=r/'rg-redline-access';out=r/'build';out.mkdir(exist_ok=True)
(plugin/'assets/google-g.png').write_bytes(base64.b64decode((plugin/'assets/google-g.png.base64').read_text()))
files=sorted(p for p in plugin.rglob('*')if p.is_file() and p.name not in ('font.css','google-g.png.base64'))
manifest={str(p.relative_to(plugin)):{'bytes':p.stat().st_size,'sha256':hashlib.sha256(p.read_bytes()).hexdigest(),'git_blob_sha':hashlib.sha1(b'blob '+str(p.stat().st_size).encode()+b'\0'+p.read_bytes()).hexdigest()}for p in files}
zip_path=out/'rg-redline-access-1.0.0.zip'
with zipfile.ZipFile(zip_path,'w',zipfile.ZIP_DEFLATED)as z:
 for p in files:
  info=zipfile.ZipInfo('rg-redline-access/'+str(p.relative_to(plugin)),(2026,11,30,0,0,0));info.compress_type=zipfile.ZIP_DEFLATED;info.external_attr=0o644<<16;z.writestr(info,p.read_bytes())
(r/'MANIFEST.json').write_text(json.dumps({'files':manifest,'zip':{'filename':zip_path.name,'bytes':zip_path.stat().st_size,'sha256':hashlib.sha256(zip_path.read_bytes()).hexdigest()}},indent=2)+'\n')
scan='<style>'+(plugin/'assets/access.css').read_text()+'</style><script>'+(plugin/'assets/artwork.js').read_text()+'\n'+(plugin/'assets/access.js').read_text()+'</script>'
if(out/'login-form.html').exists():scan+=(out/'login-form.html').read_text()
(out/'candidate-scan.html').write_text(scan)
print(json.dumps({'files':len(files),'zip_bytes':zip_path.stat().st_size,'zip_sha256':hashlib.sha256(zip_path.read_bytes()).hexdigest()}))
