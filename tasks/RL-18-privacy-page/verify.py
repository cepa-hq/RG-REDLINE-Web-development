from pathlib import Path
from html.parser import HTMLParser
import json,re,hashlib
ROOT=Path(__file__).parent
class Policy(HTMLParser):
 def __init__(self):
  super().__init__();self.inside=False;self.meta=0;self.capture=None;self.buf=[];self.out=[]
 def handle_starttag(self,t,a):
  d=dict(a)
  if t=='main' and d.get('id')=='privacy-policy':self.inside=True
  if any(k=='data-policy-meta' for k,v in a):self.meta=1
  elif self.meta:self.meta+=1
  if self.inside or self.meta:
   if t in ('p','h2','th','td'):self.capture=t;self.buf=[]
 def handle_data(self,d):
  if self.capture:self.buf.append(d)
 def handle_endtag(self,t):
  if self.capture==t:self.out.append({'type':t,'text':''.join(self.buf)});self.capture=None
  if t=='main':self.inside=False
  if self.meta:self.meta-=1
expected=json.loads((ROOT/'expected-policy.json').read_text());results={}
for name in ('privacy-native-block.html','rendered-privacy.html'):
 s=(ROOT/name).read_text();p=Policy();p.feed(s)
 assert p.out==expected,(name,len(p.out),len(expected),next(((a,b) for a,b in zip(p.out,expected) if a!=b),None))
 assert len(re.findall(r'TODO RL-18 PRIVACY INCOMPLETE:',s))==55
 assert 'Part Two Owner completion' not in s
 results[name]={'exact_policy_elements':len(expected),'text_equality':True,'pending_TODOs':55,'owner_appendix_excluded':True}
s=(ROOT/'privacy-native-block.html').read_text();js=(ROOT/'page.js').read_text()
assert not re.search(r'pause|resume|motion-control|motion-off',js,re.I)
assert s.count('<!-- wp:html -->')==1 and s.count('<!-- /wp:html -->')==1
results['release']={'content_sha256':hashlib.sha256(s.encode()).hexdigest(),'bytes':len(s.encode()),'native_html_blocks':1,'sections':26,'no_pause_toggle':True}
(ROOT/'verification.json').write_text(json.dumps(results,indent=2));print(json.dumps(results,indent=2))
