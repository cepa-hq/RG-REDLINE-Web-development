from pathlib import Path
import re,json,hashlib
from lxml import html
R=Path(__file__).resolve().parent;(R/'after').mkdir(exist_ok=True)
config={14:('rl-redline-home','b04896d5652a70bfe217dba12c6e3b59ef4255d9adbe0af44a9555a28acc10d1'),19:('rg-about','31305c8a93642c6e4dd45c776b163d1577433cdd65e3bc21aecb82fdc79fc483'),21:('rg-terms','5da14994f76ce65651a08a7e65c1ec7617983ba608761e5be169fad1f9e8a0d4'),3:('rg-privacy','71416400fa17ff79170b739805736ed09de41178f334f04964391b68c46543a2'),28:('rg-shipping','6c801c074dbe685b224d3ebc6190d149b3238482e99d03b9d6ad955d640bfbd6'),9:('rg-returns','598706ea7c3c462245642a9a1612e275bd7bbce73e47121ae7c0d718b16fa85c')}
manifest=[]
def visible_text(s):
 d=html.fromstring(s)
 for e in d.xpath('//script|//style'):e.getparent().remove(e)
 return re.sub(r'\s+',' ',d.text_content()).strip()
for id,(root,beforehash) in config.items():
 p=R/'before'/f'page-{id}.html';s=p.read_text()
 if hashlib.sha256(s.encode()).hexdigest()!=beforehash:
  assert hashlib.sha256(s[:-1].encode()).hexdigest()==beforehash,id
  s=s[:-1];p.write_text(s)
 original=s
 css=f'''\n/* RL-32: bound compositing cost while preserving the visual motion design. */
#{root},#{root} *,#{root} *::before,#{root} *::after{{backdrop-filter:none!important;-webkit-backdrop-filter:none!important}}
#{root} dialog::backdrop{{backdrop-filter:none!important;-webkit-backdrop-filter:none!important}}
#{root} [data-rg-offscreen],#{root} [data-rg-offscreen] *,#{root} [data-rg-offscreen]::before,#{root} [data-rg-offscreen]::after,#{root} [data-rg-offscreen] *::before,#{root} [data-rg-offscreen] *::after{{animation-play-state:paused!important;will-change:auto!important}}
#{root}[data-rg-hidden] *,#{root}[data-rg-hidden] *::before,#{root}[data-rg-hidden] *::after{{animation-play-state:paused!important}}
'''
 masks={21:'.rt-card:before',3:'.rp-card:after',28:'.rs-card:after',9:'.rr-card:before',19:'.lumen:before'}
 if id in masks:
  css+=f'#{root} {masks[id]}{{content:none!important}}\n'
 if id==14:
  css+='#rl-redline-home:after{background-image:repeating-linear-gradient(110deg,#d4e6ed0a 0,#d4e6ed0a 1px,transparent 1px,transparent 5px);opacity:.16}\n'
 if id==28:
  css+='#rg-shipping .rs-map-charge,#rg-shipping .rs-map-outline,#rg-shipping .rs-island-copy{filter:none}\n'
 s=s.replace('</style>',css+'</style>',1)
 # Read sticky-header geometry before progress text/style writes in scroll callbacks.
 if id in [21,3,28,9]:
  s=s.replace('const y=window.scrollY;const fraction=', 'const offset=topOffset();const y=window.scrollY;const fraction=')
  s=s.replace('const y=window.scrollY,fraction=', 'const offset=topOffset();const y=window.scrollY,fraction=')
  s=s.replace('const marker=y+topOffset()+window.innerHeight*.14','const marker=y+offset+window.innerHeight*.14')
 if id==14:
  old='const scale=Math.min(devicePixelRatio||1,1.1)*(w<700?.65:.8);'
  assert old in s
  s=s.replace(old,'const scale=Math.min(Math.min(devicePixelRatio||1,1.1)*(w<700?.65:.8),Math.sqrt(1100000/(w*h)));')
  s=s.replace('function resize(){\n w=innerWidth;', 'function resize(){\n if(w===innerWidth){if(Math.abs(h-innerHeight)<120)return;}\n w=innerWidth;')
 if id==19:
  old='let d=Math.min(devicePixelRatio||1,1.35)*(w<700?.75:.9);'
  assert old in s
  s=s.replace(old,'let d=Math.min(Math.min(devicePixelRatio||1,1.35)*(w<700?.75:.9),Math.sqrt(1100000/(w*h)));')
  s=s.replace('function circuits(){w=innerWidth;', 'function circuits(){if(w===innerWidth){if(Math.abs(h-innerHeight)<120)return;}w=innerWidth;')
  s=s.replace("d=Math.min(devicePixelRatio||1,1.5),fw=", "d=Math.min(devicePixelRatio||1,1.5,Math.sqrt(600000/(r.width*r.height))),fw=")
  marker="if(!gpuFlag())fallbackFlag();"
  assert marker in s
  s=s.replace(marker,marker+"\nflagCanvas.addEventListener('webglcontextlost',e=>{e.preventDefault();renderFlag=()=>{};flagCanvas.dataset.contextLost='true'});\nflagCanvas.addEventListener('webglcontextrestored',()=>{if(gpuFlag()){delete flagCanvas.dataset.contextLost;renderFlag(clock)}});")
 # No scroll-time DOM creation or forced reloads. Observe finite sections once.
 extra='''\n(()=>{'use strict';const root=document.getElementById(ROOT);if(!root)return;
function visibility(){root.toggleAttribute('data-rg-hidden',document.hidden)}
document.addEventListener('visibilitychange',visibility);visibility();
if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>{for(const e of entries)e.target.toggleAttribute('data-rg-offscreen',!e.isIntersecting)},{rootMargin:'180px'});
root.querySelectorAll('.rt-card,.rt-sheen,.rp-card,.rp-hero,.rs-card,.rs-hero,.rr-card,.lumen,.flag-stage,.chip-rig,.system-card,.field-console,.hero-art').forEach(e=>observer.observe(e));}
})();\n'''.replace('ROOT',json.dumps(root))
 s=s.replace('<!-- /wp:html -->','<script>'+extra+'</script>\n<!-- /wp:html -->')
 assert visible_text(s)==visible_text(original),id
 assert re.findall(r'<!-- TODO.*?-->',s,re.S)==re.findall(r'<!-- TODO.*?-->',original,re.S),id
 assert s.count('<!-- wp:html -->')==original.count('<!-- wp:html -->')==1
 (R/'after'/f'page-{id}.html').write_text(s)
 js='\n'.join(re.findall(r'<script[^>]*>(.*?)</script>',s,re.S));(R/'after'/f'page-{id}.js').write_text(js)
 manifest.append({'id':id,'root':root,'before':beforehash,'after':hashlib.sha256(s.encode()).hexdigest(),'bytes':len(s.encode()),'all_visible_text_unchanged':True,'TODOs_unchanged':True})
(R/'manifest.json').write_text(json.dumps(manifest,indent=2));print(json.dumps(manifest,indent=2))
