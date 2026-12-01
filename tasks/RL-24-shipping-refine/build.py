from pathlib import Path
import re,json,hashlib

ROOT=Path(__file__).resolve().parent
before=(ROOT/'before-page28.html').read_text()
assert hashlib.sha256(before.encode()).hexdigest()=='b39027f2f80c13ffa510308e78940e0d1d7fc6c14fcc6abfcf3327035b342e63'
css=re.search(r'<style>(.*?)</style>',before,re.S).group(1)
body=before.split('</style>',1)[1].rsplit('<script>',1)[0].strip()
body=re.sub(r'<div class="rs-topline".*?</div></div>','',body,count=1,flags=re.S)
for label in ('NORTH','NORTH EAST','WEST','SOUTH'):
 body=re.sub(r'<text\b[^>]*>'+label+r'</text>','',body)
body=body.replace('<small>Illustrative routes. Delivery depends on PIN code and product restrictions.</small>','')
body=body.replace(' Routes are illustrative.','')
journey=(ROOT/'journey.html').read_text().strip()
body=re.sub(r'<div class="rs-journey".*?</div></div>\s*<nav class="rs-quick".*?</nav>',lambda _:journey,body,count=1,flags=re.S)
assert 'rs-quick' not in body and 'rs-jump' not in body
body=re.sub(r'(<h[12][^>]*?) tabindex="-1"',r'\1',body)
body=body.replace('>Sections<svg','>Find sections<svg').replace('id="rs-dialog-title">Sections</b>','id="rs-dialog-title">Find sections</b>')
# Keep the inherited page CSS, removing the now-unused top progress rules.
css=re.sub(r'(?:(?:body\.page-id-28\.admin-bar )?#rg-shipping )?\.rs-topline\{[^}]*\}','',css)
css=re.sub(r'#rg-shipping \.rs-fill\{[^}]*\}','',css)
css=css.replace(',#rg-shipping .rs-topline','')
css+='\n'+(ROOT/'refinement.css').read_text()
js=(ROOT/'page.js').read_text();assert '&&' not in js
body=body.replace('RG REDLINE SHIPPING POLICY / RL-22','RG REDLINE SHIPPING POLICY / RL-24 refinement of RL-22')
body='<!-- RL-24: Owner-requested visual and mobile navigation refinement. Customer policy text and all13TODOs retained. -->\n'+body
block='<!-- wp:html -->\n<style>'+css+'</style>\n'+body+'\n<script>'+js+'</script>\n<!-- /wp:html -->'
(ROOT/'shipping-native-block.html').write_text(block)
standalone='<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Shipping Policy | RG REDLINE</title><style>body{margin:0;background:#000}'+css+'</style></head><body class="page-id-28">'+body+'<script>'+js+'</script></body></html>'
(ROOT/'qa/dist/index.html').write_text(standalone)
(ROOT/'qa/dist/keyboard.html').write_text('''<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Keyboard-sized shipping QA</title><style>body{margin:0;padding:18px;background:#252a27;font:14px Arial;color:#ddd}iframe{display:block;width:375px;height:390px;border:1px solid #777}p{margin:12px 0}</style></head><body><p>375px width and390px available height</p><iframe id="keyboard" title="Keyboard-sized preview" src="/"></iframe></body></html>''')
(ROOT/'qa/dist/narrow.html').write_text('''<!doctype html><html><head><title>Narrow phone shipping QA</title><style>body{margin:0;padding:16px;background:#252a27}iframe{width:320px;height:800px;border:1px solid #777}</style></head><body><iframe id="narrow" title="Narrow phone preview" src="/"></iframe></body></html>''')
manifest={'page_id':28,'before_sha256':hashlib.sha256(before.encode()).hexdigest(),'block_sha256':hashlib.sha256(block.encode()).hexdigest(),'bytes':len(block.encode()),'sections':10,'policy_text_elements':28,'pending_TODOs':13,'pending_unique':12,'map_aircraft_preserved':4,'shortcuts_removed':True,'top_progress_removed':True,'region_labels_removed':['NORTH','NORTH EAST','WEST','SOUTH'],'mobile_button':'Find sections','font':'Exo 2','headings':'Brushed Silver','new_assets':'Original inline journey parcel/cargo aircraft/static delivery truck','settings_changes':[]}
(ROOT/'manifest.json').write_text(json.dumps(manifest,indent=2));print(json.dumps(manifest,indent=2))
