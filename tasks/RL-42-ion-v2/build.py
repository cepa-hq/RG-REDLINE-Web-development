from pathlib import Path
import base64, json, gzip, hashlib, zipfile
root=Path(__file__).resolve().parent
out=root/'build';out.mkdir(exist_ok=True)
logo='data:image/svg+xml;base64,'+base64.b64encode((root/'assets/weighted-wordmark.svg').read_bytes()).decode()
google='data:image/png;base64,'+(root/'assets/google-g.png.base64').read_text().strip()
js=(root/'app.js').read_text().replace('__LOGO_URI__',json.dumps(logo)).replace('__GOOGLE_URI__',json.dumps(google))
template=(root/'template.html').read_text()
for key,path in [('FONT','assets/font.css'),('GOOGLE_FONT','assets/google-font.css'),('CSS','style.css')]:
    template=template.replace('__'+key+'__',(root/path).read_text())
template=template.replace('__JS__',js)
files=[('RG-REDLINE-ION-Premium.html','page','phone'),('ION-Full-Page.html','page','fit'),('ION-Mobile-Popup.html','popup','phone')]
manifest={}
for name,mode,size in files:
    s=template.replace('__MODE__',mode).replace('__SIZE__',size)
    p=out/name;p.write_text(s)
    b=p.read_bytes();manifest[name]={'bytes':len(b),'gzip_bytes':len(gzip.compress(b,mtime=0)),'sha256':hashlib.sha256(b).hexdigest()}
(out/'runtime.js').write_text(js)
(root/'MANIFEST.json').write_text(json.dumps(manifest,indent=2)+'\n')
with zipfile.ZipFile(out/'RG-REDLINE-ION-Premium.zip','w',zipfile.ZIP_DEFLATED) as z:
    for name,_,_ in files:z.write(out/name,name)
    for name in ['README.md','MANIFEST.json']:
        if (root/name).exists():z.write(root/name,name)
print(json.dumps(manifest,indent=2))
