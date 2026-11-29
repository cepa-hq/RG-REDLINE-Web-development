from pathlib import Path
import re,hashlib,json,difflib

BASE=Path(__file__).parent
HASHES={14:'042e8bb2e633d84d13b91012b1fb4f0b683001215deff58332b4d2ad28bd48a4',19:'4e0bce0c9d594aad6d5e57216c38b8b4c60b6dfded37a40df36a572cdfff04dc',21:'516d95aa8899c83d6f58f6a8b390adfef956de269b3a6e29a7e4ed29971efe24'}
def once(s,old,new):
    assert s.count(old)==1,(old[:100],s.count(old))
    return s.replace(old,new,1)
def line(s,prefix,new=''):
    lines=s.splitlines(keepends=True);found=[i for i,l in enumerate(lines) if l.startswith(prefix)]
    assert len(found)==1,(prefix,found)
    lines[found[0]]=new+'\n' if new else ''
    return ''.join(lines)
def clean_css(css,tokens):
    def rule(m):
        selectors=[s for s in m[1].split(',') if not any(t in s for t in tokens)]
        return ','.join(selectors)+'{'+m[2]+'}' if selectors else ''
    return re.sub(r'([^{}]+)\{([^{}]*)\}',rule,css)

manifest={}
for id in (14,19,21):
    before=(BASE/'before'/f'page{id}.html').read_text()
    # apply_patch normalises its final newline. Recover the exact exported WP bytes.
    if hashlib.sha256(before.encode()).hexdigest()!=HASHES[id]:
        assert hashlib.sha256(before[:-1].encode()).hexdigest()==HASHES[id]
        before=before[:-1];(BASE/'before'/f'page{id}.html').write_text(before)
    s=before
    css=re.findall(r'<style\b[^>]*>([\s\S]*?)</style>',s)[0]
    js=re.findall(r'<script\b[^>]*>([\s\S]*?)</script>',s)[-1]
    oldcss,oldjs=css,js
    if id==14:
        s,n=re.subn(r'<button class="(?:motion-toggle|dock-motion)"[^>]*>[\s\S]*?</button>','',s);assert n==2
        css=clean_css(css,['.motion-toggle','.dock-motion','.motion-off'])
        js=line(js,'function updateMotion()',"function syncAnimation(){if(reduce.matches){cancelAnimationFrame(frame);frame=0;lastTick=0;draw(clock)}else start()}")
        js=line(js,"root.querySelectorAll('.motion-toggle,.dock-motion')")
        js=line(js,"reduce.addEventListener('change'","reduce.addEventListener('change',syncAnimation);")
        js=once(js,'resize();updateMotion();','resize();syncAnimation();')
        js=once(js,'let motion=!reduce.matches;','')
        js=js.replace('!motion','reduce.matches')
    elif id==19:
        s,n=re.subn(r'<button class="motion-control"[^>]*>[\s\S]*?</button>','',s);assert n==1
        css=clean_css(css,['.motion-control','.motion-paused'])
        js=line(js,"const button=document.getElementById('motion-control')")
        js=once(js,'let motion=!reduce.matches,visible=','let visible=')
        js=line(js,'function sync()',"function syncAnimation(){if(reduce.matches||!visible){cancelAnimationFrame(frame);frame=0;lastTick=0;drawCircuits();if(flagVisible)renderFlag(clock)}else start()}")
        js=once(js,"button.addEventListener('click',()=>{motion=!motion;sync()});reduce.addEventListener('change',e=>{motion=!e.matches;sync()});","reduce.addEventListener('change',syncAnimation);")
        js=js.replace('sync()','syncAnimation()').replace('!motion','reduce.matches')
    else:
        s,n=re.subn(r'<button type="button" class="rt-control rt-motion"[^>]*>[\s\S]*?</button>','',s);assert n==1
        css=clean_css(css,['.rt-motion','.motion-paused'])
        js=line(js,"const motion=root.querySelector")
        js=once(js,'let paused=reduce.matches,frame=','let frame=')
        for prefix in ('function setMotion()',"motion.addEventListener(","reduce.addEventListener('change'","document.addEventListener('visibilitychange'"):
            js=line(js,prefix)
        js=once(js,'if(paused)return;','if(reduce.matches)return;')
        follower="""// Keep the active section visible by moving only the inner list; never the document or focus.
const desktopList=root.querySelector('.rt-aside .rt-nav-list');
function revealCurrent(list,instant=false){
 if(!list)return;if(!list.getClientRects().length)return;
 const pane=list.closest('[data-nav-pane]'),search=pane.querySelector('.rt-search');
 if(search.value.trim())return;if(list.contains(document.activeElement))return;
 const current=list.querySelector('[aria-current=true]');if(!current)return;
 const bounds=list.getBoundingClientRect(),item=current.getBoundingClientRect(),edge=13;
 const top=bounds.top+list.clientTop+edge,bottom=bounds.top+list.clientTop+list.clientHeight-edge;
 if(item.top>=top){if(item.bottom<=bottom)return;}
 const target=list.scrollTop+item.top-bounds.top-list.clientTop-(list.clientHeight-item.height)/2;
 list.scrollTo({top:Math.max(0,Math.min(list.scrollHeight-list.clientHeight,target)),behavior:instant||reduce.matches?'instant':'smooth'});
}
"""
        js=once(js,'function topOffset()',follower+'function topOffset()')
        js=once(js,'total=Math.max(1,document.documentElement.scrollHeight-window.innerHeight);update()}','total=Math.max(1,document.documentElement.scrollHeight-window.innerHeight);update();revealCurrent(desktopList,true)}')
        js=once(js,"String(active+1).padStart(2,'0')+' / '+cards.length)}","String(active+1).padStart(2,'0')+' / '+cards.length);revealCurrent(desktopList)}")
        js=once(js,"const current=dialog.querySelector('[aria-current=true]');if(current)current.scrollIntoView({block:'nearest'});","revealCurrent(dialog.querySelector('.rt-nav-list'),true);")
        js=once(js,"pane.querySelector('[data-search-result]').textContent=q?count+' matching sections':''}","pane.querySelector('[data-search-result]').textContent=q?count+' matching sections':'';if(!q)revealCurrent(pane.querySelector('.rt-nav-list'),true)}")
    assert not re.search(r'motion-paused|motion-off|motion-toggle|dock-motion|motion-control|rt-motion|setMotion|updateMotion|\bpaused\b|\bmotion\s*=',css+js)
    assert '&&' not in js
    s=once(s,oldcss,css);s=once(s,oldjs,js)
    assert s.count('<!-- wp:html -->')==1 and s.count('<!-- /wp:html -->')==1
    (BASE/f'page{id}-native-block.html').write_text(s)
    (BASE/f'page{id}.js').write_text(js)
    (BASE/f'page{id}.css').write_text(css)
    diff=''.join(difflib.unified_diff(before.splitlines(True),s.splitlines(True),fromfile=f'before/page{id}.html',tofile=f'page{id}-native-block.html'))
    (BASE/f'page{id}.patch').write_text(diff)
    manifest[str(id)]={'before_sha256':HASHES[id],'after_sha256':hashlib.sha256(s.encode()).hexdigest(),'before_bytes':len(before.encode()),'after_bytes':len(s.encode())}

rule='''## Continuous motion — owner-confirmed 29 November 2026

RG REDLINE decorative motion runs continuously by default. Do not add pause/resume buttons, motion on/off switches, or user-toggle state/logic to any REDLINE page or future preview. The owner explicitly removed the pause-motion concept from the entire website. This supersedes earlier sample controls and any older instruction requiring an on-site pause/stop control. Preserve operating-system reduced-motion accommodations and hidden-tab/offscreen efficiency independently; neither adds an on-site motion switch. Seriousness applies to information and claims; visual interaction may remain expressive, animated and engaging.

'''
for path in ('AGENTS.md','docs/brand/BRAND_BRIEF.md','docs/website/ARCHITECTURE.md'):
    s=(BASE/'before'/path).read_text()
    if path=='AGENTS.md':s=once(s,'## Read and verify',rule+'## Read and verify')
    elif path.endswith('BRAND_BRIEF.md'):s=once(s,'## Proposed design language',rule+'## Proposed design language')
    else:s=once(s,'- Use reduced-motion support and pause/stop controls for persistent motion; suspend background animation in hidden tabs.','- Decorative motion runs continuously by default, with no on-site pause/resume control or toggle logic (owner decision, 29 November 2026). Keep operating-system reduced-motion support and hidden-tab/offscreen efficiency independent of this rule; see AGENTS.md and the brand brief.')
    target=BASE/'docs-updated'/path;target.parent.mkdir(parents=True,exist_ok=True);target.write_text(s)
(BASE/'manifest.json').write_text(json.dumps(manifest,indent=2)+'\n')
print(json.dumps(manifest,indent=2))
