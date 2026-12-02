"""Reproducible, content-preserving policy runtime patch from exact live exports."""
from pathlib import Path
import re, hashlib, json, base64

task = Path(__file__).parent
font = task.parents[1] / 'rg-redline-aperture-header/assets/exo2.woff'
font_url = 'https://rg-redline.com/wp-content/plugins/rg-redline-aperture-header/assets/exo2.woff'
report = []
for page_id, prefix, name in [(21,'rt','terms'), (3,'rp','privacy'), (28,'rs','shipping'), (9,'rr','returns')]:
    before = (task / f'before/page-{page_id}.html').read_text()
    script = re.findall(r'<script[^>]*>(.*?)</script>', before, re.S)[0]
    script = script.replace(",fine=matchMedia('(hover:hover) and (pointer:fine)')", '')
    script = re.sub(r'let frame=0,measureFrame=0,.*?;',
        'let frame=0,measureFrame=0,positions=[],total=1,active=-1,fitFrame=0,cancelPending=null,lastPercent=-1,lastFraction=-1,offset=110,viewHeight=innerHeight;\nconst counters=Array.from(root.querySelectorAll("[data-counter]"));', script, count=1)
    a = script.index('function topOffset()')
    b = script.index("if(document.fonts)", a)
    script = script[:a] + '''// Layout reads are confined to measurement; ordinary scrolling uses cached positions.
function topOffset(){return offset}
function measure(){
 measureFrame=0;const y=window.scrollY;
 const universal=document.querySelector('#rgah-header'),capsule=universal?.querySelector('.rgah-float-shell');
 viewHeight=innerHeight;
 offset=capsule?capsule.getBoundingClientRect().height+(parseFloat(getComputedStyle(universal).getPropertyValue('--rgah-pinned'))||10)+14:110;
 positions=cards.map(c=>c.getBoundingClientRect().top+y);
 total=Math.max(1,document.documentElement.scrollHeight-viewHeight);
 queueUpdate();
}
function queueMeasure(){if(!measureFrame)measureFrame=requestAnimationFrame(measure)}
function update(){
 frame=0;const y=window.scrollY,fraction=Math.max(0,Math.min(1,y/total)),pct=Math.round(fraction*100);
 if(pct!==lastPercent){
  lastPercent=pct;percent.textContent=pct+'%';
  reader.setAttribute('aria-label','Back to top. Page reading progress '+pct+' percent');
  if(typeof bar!=='undefined')bar.setAttribute('aria-valuenow',String(pct));
 }
 if(fraction!==lastFraction){
  lastFraction=fraction;ring.style.strokeDashoffset=String(38*(1-fraction));
  if(typeof fill!=='undefined')fill.style.transform='scaleX('+fraction+')';
 }
 let next=0;const marker=y+offset+viewHeight*.14;
 for(let i=0;i<positions.length;i++){if(positions[i]<=marker)next=i;else break}
 if(fraction>.995)next=cards.length-1;if(next===active||!cards[next])return;
 if(cards[active])cards[active].classList.remove('is-current');
 active=next;cards[active].classList.add('is-current');
 links.forEach(a=>{if(a.hash==='#'+cards[active].id)a.setAttribute('aria-current','true');else a.removeAttribute('aria-current')});
 counters.forEach(c=>c.textContent=String(active+1).padStart(2,'0')+' / '+cards.length);
 // Read the list on the next frame, after the section styles have been applied.
 requestAnimationFrame(()=>revealCurrent(desktopList));
}
function queueUpdate(){if(!frame)frame=requestAnimationFrame(update)}
window.addEventListener('scroll',queueUpdate,{passive:true});
window.addEventListener('resize',queueMeasure,{passive:true});
if('ResizeObserver' in window)new ResizeObserver(queueMeasure).observe(root);
''' + script[b:]
    if page_id==9:
        script=script.replace("lastPercent=pct;percent.textContent=pct+'%';","lastPercent=pct;percent.textContent=pct+'%';ring.style.strokeDashoffset=String(38*(1-pct/100));")
        script=script.replace("lastFraction=fraction;ring.style.strokeDashoffset=String(38*(1-fraction));","lastFraction=fraction;")
    # The old masked pointer border was already disabled by RL32 on all four pages.
    a=script.index('let pointerFrame=0')
    a=script.rfind('// One delegated',0,a) if '// One delegated' in script[:a] else a
    b=script.index("window.addEventListener('pageshow'",a) if page_id==21 else script.index("root.querySelectorAll('[data-top]')",a)
    script=script[:a]+script[b:]
    if page_id==9:
        script=script.replace("window.addEventListener('popstate',()=>{if(location.hash.startsWith('#returns-'))navigate(location.hash.slice(1))});\n",'')
        a=script.index('// One CSS timeline;')
        b=script.index('measure();',a)
        script=script[:a]+script[b:]
    after=re.sub(r'(<script[^>]*>).*?(</script>)',lambda m:m[1]+script+m[2],before,count=1,flags=re.S)
    # One observer per page, including all moving hero and transport/quick-link units.
    targets={21:'.rt-sheen',3:'.rp-hero,.rp-quick',28:'.rs-hero,.rs-journey',9:'.rr-scene'}[page_id]
    visibility="""(()=>{'use strict';const root=document.getElementById('rg-NAME');if(!root)return;
function visibility(){root.toggleAttribute('data-rg-hidden',document.hidden)}
document.addEventListener('visibilitychange',visibility);visibility();
if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>{for(const e of entries)e.target.toggleAttribute('data-rg-offscreen',!e.isIntersecting)},{rootMargin:'180px'});
root.querySelectorAll('TARGETS').forEach(e=>observer.observe(e));}
})();""".replace('NAME',name).replace('TARGETS',targets)
    scripts=list(re.finditer(r'<script[^>]*>(.*?)</script>',after,re.S))
    m=scripts[1];after=after[:m.start(1)]+visibility+after[m.end(1):]
    # Identical font bytes, shared with the existing header instead of 51KB inline on each page.
    def external_font(m):
        assert base64.b64decode(m[1])==font.read_bytes(), 'Font identity changed'
        return font_url
    after=re.sub(r'data:font/woff;base64,([^\)\s"\']+)',external_font,after)
    # Preserve the same moving highlights/endpoints with transform instead of layout animation.
    if page_id==3:
        css='''\n/* RL58: identical 130px highlight, translated without per-frame layout. */
#rg-privacy .rp-jump:before{left:0;width:100%;background:linear-gradient(90deg,transparent,#bafbd5,transparent) 0 0/130px 1px no-repeat}
@keyframes rp-jump-edge{0%,100%{transform:translateX(-130px);opacity:0}15%,65%{opacity:.65}80%{transform:translateX(100%);opacity:0}}
#rg-privacy .rp-ambient svg{contain:paint}
'''
    elif page_id==28:
        css='''\n/* RL58: same 3%-53% highlight path, composited as a bounded transform. */
#rg-shipping .rs-map-panel:before{left:3%}
@keyframes rs-map-edge{0%,100%{transform:translateX(0);opacity:.15}50%{transform:translateX(108.695652%);opacity:.8}}
'''
    else: css=''
    if css:after=after.replace('</style>',css+'</style>',1)
    strip=lambda s:re.sub(r'<(?:script|style)[^>]*>.*?</(?:script|style)>','',s,flags=re.S)
    assert strip(before)==strip(after), 'Visible markup or text changed'
    path=task/f'after/page-{page_id}.html';path.write_text(after)
    for i,js in enumerate(re.findall(r'<script[^>]*>(.*?)</script>',after,re.S)):
        (task/f'after/page-{page_id}.script-{i}.js').write_text(js)
    report.append({'id':page_id,'name':name,'before_bytes':len(before.encode()),'after_bytes':len(after.encode()),'before_sha256':hashlib.sha256(before.encode()).hexdigest(),'after_sha256':hashlib.sha256(after.encode()).hexdigest(),'visible_markup_identical':True})
(task/'PAGE-CHANGES.json').write_text(json.dumps(report,indent=2)+'\n')
print(json.dumps(report,indent=2))
