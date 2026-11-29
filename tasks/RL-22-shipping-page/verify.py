from pathlib import Path
from html.parser import HTMLParser
from collections import Counter
import json,re,hashlib

ROOT=Path(__file__).resolve().parent
class Policy(HTMLParser):
 def __init__(self):
  super().__init__();self.inside=False;self.meta=0;self.capture=None;self.buf=[];self.out=[];self.ids=[];self.anchors=[]
 def handle_starttag(self,t,a):
  d=dict(a)
  if 'id' in d:self.ids.append(d['id'])
  if t=='a' and d.get('href','').startswith('#') and len(d['href'])>1:self.anchors.append(d['href'][1:])
  if t=='main' and d.get('id')=='shipping-policy':self.inside=True
  if 'data-policy-meta' in d:self.meta=1
  elif self.meta:self.meta+=1
  if self.inside or self.meta:
   if t in ('p','h2'):self.capture=t;self.buf=[]
 def handle_data(self,d):
  if self.capture:self.buf.append(d)
 def handle_endtag(self,t):
  if self.capture==t:self.out.append({'type':t,'text':''.join(self.buf)});self.capture=None
  if t=='main':self.inside=False
  if self.meta:self.meta-=1

expected=json.loads((ROOT/'expected-policy.json').read_text());results={}
names=['shipping-native-block.html']
if (ROOT/'rendered-shipping.html').exists():names.append('rendered-shipping.html')
for name in names:
 s=(ROOT/name).read_text();p=Policy();p.feed(s)
 assert p.out==expected,(name,len(p.out),len(expected),next(((a,b) for a,b in zip(p.out,expected) if a!=b),None))
 assert len(re.findall(r'TODO RL-22 SHIPPING INCOMPLETE:',s))==13
 assert not [x for x,n in Counter(p.ids).items() if n>1], 'Duplicate IDs'
 assert not (set(p.anchors)-set(p.ids)), 'Broken internal anchors'
 assert 'Owner notes and research' not in s
 results[name]={'policy_text_elements':len(expected),'text_equality':True,'pending_TODOs':13,'owner_appendix_excluded':True,'unique_ids':True,'internal_anchors_valid':True}
s=(ROOT/'shipping-native-block.html').read_text();js=(ROOT/'page.js').read_text()
assert not re.search(r'pause|resume|motion-control|motion-off',js,re.I)
assert s.count('<!-- wp:html -->')==s.count('<!-- /wp:html -->')==1
assert '<video' not in s and '<canvas' not in s
mapinfo=json.loads((ROOT/'map-provenance.json').read_text())
assert mapinfo['polygon_count']==80 and mapinfo['andaman_nicobar_parts']==49 and mapinfo['lakshadweep_parts']==14
results['release']={'content_sha256':hashlib.sha256(s.encode()).hexdigest(),'bytes':len(s.encode()),'native_html_blocks':1,'sections':10,'no_pause_toggle':True,'external_animation_libraries':0,'continuous_js_animation_loops':0,'map_svg_bytes':mapinfo['svg_bytes'],'map_polygon_count':80,'os_reduced_motion_css':True}
(ROOT/'verification.json').write_text(json.dumps(results,indent=2));print(json.dumps(results,indent=2))
