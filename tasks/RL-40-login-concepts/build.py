from pathlib import Path
import base64,json,gzip,hashlib,zipfile
root=Path(__file__).resolve().parent
out=root/'build';out.mkdir(exist_ok=True)
logo='data:image/svg+xml;base64,'+base64.b64encode((root/'assets/weighted-wordmark.svg').read_bytes()).decode()
js=(root/'app.js').read_text().replace('__LOGO_URI__',json.dumps(logo))
css=(root/'style.css').read_text();font=(root/'assets/font.css').read_text();template=(root/'template.html').read_text()
manifest={}
files=[('RG-REDLINE-Login-Concepts.html','ion'),('01-ION-Cyan-Login.html','ion'),('02-PHASE-Violet-Login.html','phase'),('03-VECTOR-Amber-Login.html','vector')]
for name,theme in files:
 s=template.replace('__FONT__',font).replace('__CSS__',css).replace('__JS__',js).replace('__INITIAL__',theme)
 p=out/name;p.write_text(s)
 b=p.read_bytes();manifest[name]={'bytes':len(b),'gzip_bytes':len(gzip.compress(b)),'sha256':hashlib.sha256(b).hexdigest()}
(out/'runtime.js').write_text(js)
(root/'MANIFEST.json').write_text(json.dumps(manifest,indent=2)+'\n')
with zipfile.ZipFile(out/'RG-REDLINE-Login-Concepts.zip','w',zipfile.ZIP_DEFLATED) as z:
 for name,_ in files[1:]:z.write(out/name,name)
print(json.dumps(manifest,indent=2))
