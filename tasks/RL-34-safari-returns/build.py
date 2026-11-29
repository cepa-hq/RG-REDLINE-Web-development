from pathlib import Path
from lxml import etree,html
from copy import deepcopy
import re,json,base64,hashlib
R=Path(__file__).resolve().parent
s=(R/'before-page9.html').read_text();before=s
assert hashlib.sha256(s.encode()).hexdigest()=='bee6dc9fcb914d7bf8c5d5f7ca1d4229077426328ac8727dc966748c45b093b2'
original=re.search(r'<svg(?=[^>]*class="rr-journey-svg")[^>]*>.*?</svg>',s,re.S).group(0)
d=etree.fromstring(original.encode());ns={'s':'http://www.w3.org/2000/svg'}
ids={e.get('id'):e for e in d.xpath('.//*[@id]')}
for node in list(d.xpath('.//s:use',namespaces=ns)):
 ref=node.get('href') or node.get('{http://www.w3.org/1999/xlink}href');clone=deepcopy(ids[ref[1:]]);clone.attrib.pop('id',None);node.getparent().replace(node,clone)
for node in list(d.xpath('.//s:animateMotion|.//s:filter',namespaces=ns)):
 node.getparent().remove(node)
# SVG assets contain only static geometry. Filter URLs and animation nodes never enter the image.
for e in d.iter():
 if isinstance(e.tag,str):e.attrib.pop('filter',None)
def svg_asset(name,viewbox,nodes):
 out=etree.Element('{'+ns['s']+'}svg',nsmap={None:ns['s']},viewBox=viewbox)
 defs=etree.SubElement(out,'{'+ns['s']+'}defs')
 for x in d.xpath('./s:defs/*',namespaces=ns):
  if etree.QName(x).localname in ['linearGradient','radialGradient','pattern']:defs.append(deepcopy(x))
 for x in nodes:out.append(deepcopy(x))
 raw=etree.tostring(out);(R/(name+'.svg')).write_bytes(raw)
 return 'data:image/svg+xml;base64,'+base64.b64encode(raw).decode()
home=d.xpath('.//s:g[@class="rr-customer-station"]',namespaces=ns)[0]
warehouse=d.xpath('.//s:g[@class="rr-warehouse-station"]',namespaces=ns)[0]
note=d.xpath('.//s:g[@class="rr-notepad rr-notepad-warehouse"]',namespaces=ns)[0]
for e in list(note.xpath('.//*[contains(@class,"rr-note-tick")]')):e.getparent().remove(e)
parcel=d.xpath('.//s:g[@id="rr-parcel-shape"]',namespaces=ns)[0]
images={}
images['home']=svg_asset('home','60 110 210 240',[home])
images['warehouse']=svg_asset('warehouse','525 115 235 240',[warehouse])
images['notepad']=svg_asset('notepad','-82 -65 164 124',[note])
images['parcel']=svg_asset('parcel','-48 -42 96 96',[parcel])
for node in [home,warehouse]:node.getparent().remove(node)
for node in list(d.xpath('.//s:g[@class="rr-moving-parcel"]|.//s:g[@class="rr-notepad rr-notepad-warehouse"]',namespaces=ns)):
 parent=node.getparent()
 if node.get('class')=='rr-notepad rr-notepad-warehouse':parent.getparent().remove(parent)
 else:parent.remove(node)
for label in d.xpath('.//s:g[@class="rr-name-tag"]/s:text',namespaces=ns):label.getparent().remove(label)
images['stage']=svg_asset('stage','0 0 800 500',[x for x in d if isinstance(x.tag,str) and etree.QName(x).localname!='defs'])
new='<div class="rr-safe-stage" aria-hidden="true"><img class="rr-safe-background" alt="" width="800" height="500" src="'+images['stage']+'"><div class="rr-safe-home"><img alt="" width="210" height="240" src="'+images['home']+'"></div><div class="rr-safe-warehouse"><img alt="" width="235" height="240" src="'+images['warehouse']+'"></div><div class="rr-safe-note"><img alt="" width="164" height="124" src="'+images['notepad']+'"><i class="rr-safe-tick rr-safe-tick-one"></i><i class="rr-safe-tick rr-safe-tick-two"></i></div><div class="rr-safe-carrier"><img alt="" width="96" height="96" src="'+images['parcel']+'"></div></div>'
new=new.replace('</div></div>','</div><span class="rr-safe-name rr-safe-name-home">Your Home</span><span class="rr-safe-name rr-safe-name-warehouse">Warehouse</span></div>')
s=s.replace(original,new)
css='''
/* RL-34: static SVG image assets; only bounded HTML transforms/opacity animate. */
#rg-returns .rr-safe-stage{position:relative;width:100%;aspect-ratio:8/5;overflow:hidden;isolation:isolate}
#rg-returns .rr-safe-stage img{display:block;width:100%;height:100%;object-fit:contain}
#rg-returns .rr-safe-name{position:absolute;top:67.4%;width:20.5%;height:6%;display:flex;align-items:center;justify-content:center;font:500 clamp(10px,2vw,18px)/1 RRExo,Arial,sans-serif;color:#c7ddcf}
#rg-returns .rr-safe-name-home{left:9.75%}#rg-returns .rr-safe-name-warehouse{left:69.75%}
#rg-returns .rr-safe-background{position:absolute;inset:0}
#rg-returns .rr-safe-home{position:absolute;left:7.5%;top:22%;width:26.25%;height:48%;transform-origin:48% 80%;animation:rr-home-arrival 14s ease-in-out infinite}
#rg-returns .rr-safe-warehouse{position:absolute;left:65.625%;top:23%;width:29.375%;height:48%;transform-origin:49% 80%;animation:rr-warehouse-arrival 14s ease-in-out infinite}
#rg-returns .rr-safe-note{position:absolute;left:69.75%;top:73.2%;width:20.5%;height:24.8%;opacity:0;animation:rr-note-arrival 14s ease-in-out infinite}
#rg-returns .rr-safe-tick{position:absolute;left:18%;width:10%;height:6%;border-left:2px solid #b4f9ca;border-bottom:2px solid #b4f9ca;transform:rotate(-45deg);opacity:0}
#rg-returns .rr-safe-tick-one{top:39%;animation:rr-safe-tick-one 14s ease-in-out infinite}
#rg-returns .rr-safe-tick-two{top:60%;animation:rr-safe-tick-two 14s ease-in-out infinite}
#rg-returns .rr-safe-carrier{position:absolute;inset:0;pointer-events:none;animation:rr-safe-travel 14s linear infinite}
#rg-returns .rr-safe-carrier>img{position:absolute;left:0;top:0;width:12%;height:19.2%;transform:translate(-50%,-50%)}
@keyframes rr-safe-tick-one{0%,47%{opacity:0}51%,67%{opacity:1}73%,100%{opacity:0}}
@keyframes rr-safe-tick-two{0%,51%{opacity:0}55%,67%{opacity:1}73%,100%{opacity:0}}
#rg-returns .rr-scene[data-suspended] .rr-safe-stage *{animation-play-state:paused!important}
@media(max-width:800px){#rg-returns{overflow:visible}#rg-returns .rr-ambient,#rg-returns .rr-bar{overflow:hidden}#rg-returns .rr-ambient{position:absolute;inset:0 0 auto;height:900px}#rg-returns .rr-ambient:after{display:none}#rg-returns .rr-ambient i{display:none}#rg-returns .rr-card:hover{transform:none}}
@media(prefers-reduced-motion:reduce){#rg-returns .rr-safe-stage *{animation:none!important}#rg-returns .rr-safe-carrier{transform:translate(20%,57%)}#rg-returns .rr-safe-note{opacity:0}}
'''
# Sample both cubic Beziers with eased time, avoiding SVG motion/path APIs entirely.
def bez(t,p):return sum(v*(1-t)**(3-i)*t**i*[1,3,3,1][i] for i,v in enumerate(p))
frames=['0%,10%{transform:translate(20%,57%)}']
for start,xs,ys in [(10,[160,270,530,640],[285,145,145,285]),(56,[640,530,270,160],[285,425,425,285])]:
 if start==56:frames.append('44%,56%{transform:translate(80%,57%)}')
 for i in range(1,25):
  raw=i/24;t=raw*raw*(3-2*raw)
  frames.append(f'{start+34*raw:.4f}%{{transform:translate({bez(t,xs)/8:.4f}%,{bez(t,ys)/5:.4f}%)}}')
frames.append('90%,100%{transform:translate(20%,57%)}')
css+='@keyframes rr-safe-travel{'+''.join(frames)+'}\n'
s=s.replace('</style>',css+'</style>',1)
# Correct an inherited search/replace typo in the JS reduced-motion query.
s=s.replace('preferr-reduced-motion','prefers-reduced-motion')
start=s.index('// Keep native SVG motion and its CSS checklist on the same visibility schedule.')
end=s.index('measure();\n})();',start)
s=s[:start]+'''// One CSS timeline; no SVG pauseAnimations/unpauseAnimations/setCurrentTime on re-entry.
const scene=root.querySelector('.rr-scene');let sceneVisible=true;
function scheduleMotion(){scene.toggleAttribute('data-suspended',document.hidden||!sceneVisible||reduce.matches)}
if('IntersectionObserver' in window)new IntersectionObserver(entries=>{sceneVisible=entries[0].isIntersecting;scheduleMotion()},{rootMargin:'100px'}).observe(scene);
document.addEventListener('visibilitychange',scheduleMotion);reduce.addEventListener('change',scheduleMotion);scheduleMotion();
'''+s[end:]
# Avoid progress text/attribute writes on every scroll frame when percent hasn't changed.
s=s.replace('active=-1,cancelPending=null;', 'active=-1,cancelPending=null,lastPercent=-1;')
s=s.replace(" percent.textContent=pct+'%';ring.style.strokeDashoffset=String(38*(1-fraction));reader.setAttribute('aria-label','Back to top. Page reading progress '+pct+' percent');", " if(pct!==lastPercent){lastPercent=pct;percent.textContent=pct+'%';ring.style.strokeDashoffset=String(38*(1-pct/100));reader.setAttribute('aria-label','Back to top. Page reading progress '+pct+' percent')}")
(R/'returns-native-block.html').write_text(s);(R/'stability.css').write_text(css)
(R/'page.js').write_text('\n'.join(re.findall(r'<script[^>]*>(.*?)</script>',s,re.S)))
def texts(v):
 h=html.fromstring(v)
 return [''.join(x.itertext()) for x in h.xpath('//*[@data-policy-text]')]
assert texts(before)==texts(s)
assert 'svg.pauseAnimations' not in s and 'svg.unpauseAnimations' not in s
assert not html.fromstring(s).xpath('//*[local-name()="animatemotion"]')
for im in images.values():
 raw=base64.b64decode(im.split(',')[1]);x=etree.fromstring(raw)
 assert not x.xpath('.//*[local-name()="animateMotion" or local-name()="use" or local-name()="filter"]')
report={'before':hashlib.sha256(before.encode()).hexdigest(),'after':hashlib.sha256(s.encode()).hexdigest(),'bytes':len(s.encode()),'policy_elements_exact':len(texts(s)),'static_svg_image_assets':len(images),'no_SMIL_or_SVG_timing_APIs':True,'no_asset_filters_or_use_shadow_trees':True,'CSS_cycle_seconds':14,'correct_reduced_motion_query':True,'device_reported':'iPhone12; iOS unknown'}
(R/'verification.json').write_text(json.dumps(report,indent=2));print(json.dumps(report,indent=2))
