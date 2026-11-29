from pathlib import Path
from html.parser import HTMLParser
import json,re,hashlib
ROOT=Path(__file__).resolve().parent
class Policy(HTMLParser):
 def __init__(self):super().__init__();self.inside=False;self.meta=0;self.capture=None;self.buf=[];self.out=[]
 def handle_starttag(self,t,a):
  d=dict(a)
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
expected=json.loads((ROOT/'expected-policy.json').read_text());report={}
for name in ['shipping-native-block.html']+(['rendered-shipping.html'] if (ROOT/'rendered-shipping.html').exists() else []):
 s=(ROOT/name).read_text();p=Policy();p.feed(s);assert p.out==expected,(name,p.out)
 assert s.count('TODO RL-22 SHIPPING INCOMPLETE:')==13
 assert '<div class="rs-topline"' not in s
 assert '<nav class="rs-quick"' not in s
 assert not re.search(r'<h[12][^>]*tabindex=',s)
 assert not re.search(r'<text[^>]*>(NORTH|NORTH EAST|WEST|SOUTH)</text>',s)
 assert 'Illustrative routes.' not in s
 for wording in ('Packed in our warehouses','Loaded to flight cargo','Delivered to your address','Find sections'):assert wording in s
 assert s.count('class="rs-aircraft"')==4
 assert 'rs-cargo-airframe' in s and 'rs-cargo-wind' in s and 'rs-truck' in s
 report[name]={'exact_policy_elements':len(expected),'unchanged_policy':True,'pending_TODOs':13,'map_aircraft_preserved':4,'requested_labels_and_top_bar_and_shortcuts_removed':True,'noninteractive_headings':True}
js=(ROOT/'page.js').read_text();assert not re.search(r'\.focus\(\{preventScroll:true\}\).*heading|rs-topline|rs-fill|pause|resume',js)
s=(ROOT/'shipping-native-block.html').read_text();assert s.count('<!-- wp:html -->')==s.count('<!-- /wp:html -->')==1
report['release']={'hash':hashlib.sha256(s.encode()).hexdigest(),'bytes':len(s.encode()),'native_blocks':1,'settings_changes':[]}
(ROOT/'verification.json').write_text(json.dumps(report,indent=2));print(json.dumps(report,indent=2))
