"""Read-only anonymous response checks for the owner-authorised REDLINE deployment."""
from pathlib import Path
from urllib.request import urlopen
from urllib.error import HTTPError
from concurrent.futures import ThreadPoolExecutor
import re,json,hashlib,sys
root=Path(__file__).resolve().parents[1]
phase=sys.argv[1] if len(sys.argv)>1 else 'after'
routes=['/','/shop/','/cart/','/checkout/','/?s=equipment','/redline-page-not-found/','/access/']
def fetch(path):
    try:r=urlopen('https://rg-redline.com'+path,timeout=30)
    except HTTPError as error:r=error
    b=r.read();s=b.decode('utf-8','replace')
    name=re.sub('[^a-z0-9]+','-',path.lower()).strip('-') or 'home'
    target=root/'reference'/f'{name}-{phase}.html';target.parent.mkdir(exist_ok=True);target.write_bytes(b)
    return {'route':path,'status':r.status,'bytes':len(b),'sha256':hashlib.sha256(b).hexdigest(),
            'generators':re.findall('<meta[^>]+name=[\"\x27]generator[\"\x27][^>]*>',s),
            'stock_credit':bool(re.search(r'Designed with\s*<a[^>]*wordpress',s,re.I)),
            'toolbar':bool(re.search(r'id=[\"\x27]wpadminbar[\"\x27]',s)),
            'branded_header':'class="rgf-header ' in s,'branded_footer':'class="rgf-footer ' in s,
            'old_hold_heading':'Great things are on the horizon' in s,
            'new_hold_heading':'Equipment catalogue.' in s}
with ThreadPoolExecutor(max_workers=4) as pool:out=list(pool.map(fetch,routes))
report=root/('reference/ANONYMOUS-BEFORE.json' if phase=='before' else 'PUBLIC-CHECKS.json')
report.write_text(json.dumps(out,indent=2)+'\n')
print(json.dumps(out,indent=2))
if phase=='after':
    for item in out:
        assert item['status']==(404 if 'page-not-found' in item['route'] else 200),item
        assert not item['generators'] and not item['stock_credit'] and not item['toolbar'],item
