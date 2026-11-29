(()=>{'use strict';
const root=document.getElementById('rg-shipping');if(!root)return;
// No telemetry, external dependencies or continuous JavaScript loop. Decorative movement is CSS only.
const reduce=matchMedia('(prefers-reduced-motion: reduce)'),fine=matchMedia('(hover:hover) and (pointer:fine)');
const cards=Array.from(root.querySelectorAll('.rs-card')),links=Array.from(root.querySelectorAll('[data-section-link]'));
const dialog=root.querySelector('.rs-dialog'),toggle=root.querySelector('.rs-mobile-toggle'),close=root.querySelector('[data-close]');
const reader=root.querySelector('.rs-reader'),bar=root.querySelector('.rs-topline'),fill=root.querySelector('.rs-fill'),percent=root.querySelector('[data-percent]'),ring=root.querySelector('.rs-ring-fill');
let frame=0,measureFrame=0,positions=[],total=1,active=-1;
// Keep the active section visible by moving only the inner list; never the document or focus.
const desktopList=root.querySelector('.rs-aside .rs-nav-list');
function revealCurrent(list,instant=false){
 if(!list)return;if(!list.getClientRects().length)return;
 const pane=list.closest('[data-nav-pane]'),search=pane.querySelector('.rs-search');
 if(search.value.trim())return;if(list.contains(document.activeElement))return;
 const current=list.querySelector('[aria-current=true]');if(!current)return;
 const bounds=list.getBoundingClientRect(),item=current.getBoundingClientRect(),edge=13;
 const top=bounds.top+list.clientTop+edge,bottom=bounds.top+list.clientTop+list.clientHeight-edge;
 if(item.top>=top){if(item.bottom<=bottom)return;}
 const target=list.scrollTop+item.top-bounds.top-list.clientTop-(list.clientHeight-item.height)/2;
 list.scrollTo({top:Math.max(0,Math.min(list.scrollHeight-list.clientHeight,target)),behavior:instant||reduce.matches?'instant':'smooth'});
}
function topOffset(){return root.querySelector('.rs-bar').getBoundingClientRect().height+22}
function measure(){measureFrame=0;const y=window.scrollY;positions=cards.map(c=>c.getBoundingClientRect().top+y);total=Math.max(1,document.documentElement.scrollHeight-window.innerHeight);update();revealCurrent(desktopList,true)}
function queueMeasure(){if(!measureFrame)measureFrame=requestAnimationFrame(measure)}
function update(){frame=0;const y=window.scrollY;const fraction=Math.max(0,Math.min(1,y/total));const pct=Math.round(fraction*100);fill.style.transform='scaleX('+fraction+')';percent.textContent=pct+'%';ring.style.strokeDashoffset=String(38*(1-fraction));bar.setAttribute('aria-valuenow',String(pct));reader.setAttribute('aria-label','Back to top. Page reading progress '+pct+' percent');let next=0;const marker=y+topOffset()+window.innerHeight*.14;for(let i=0;i<positions.length;i++){if(positions[i]<=marker)next=i;else break}if(fraction>.995)next=cards.length-1;if(next===active)return;if(cards[active])cards[active].classList.remove('is-current');active=next;cards[active].classList.add('is-current');links.forEach(a=>{if(a.hash==='#'+cards[active].id)a.setAttribute('aria-current','true');else a.removeAttribute('aria-current')});root.querySelectorAll('[data-counter]').forEach(c=>c.textContent=String(active+1).padStart(2,'0')+' / '+cards.length);revealCurrent(desktopList)}
window.addEventListener('scroll',()=>{if(!frame)frame=requestAnimationFrame(update)},{passive:true});
window.addEventListener('resize',queueMeasure,{passive:true});
if('ResizeObserver' in window){new ResizeObserver(queueMeasure).observe(root)}
if(document.fonts)document.fonts.ready.then(queueMeasure);
function openNav(){if(typeof dialog.showModal!=='function')return;dialog.showModal();toggle.setAttribute('aria-expanded','true');revealCurrent(dialog.querySelector('.rs-nav-list'),true);dialog.querySelector('input').focus({preventScroll:true})}
if(typeof dialog.showModal==='function'){root.classList.add('enhanced');toggle.addEventListener('click',openNav)}
close.addEventListener('click',()=>dialog.close());dialog.addEventListener('close',()=>toggle.setAttribute('aria-expanded','false'));
dialog.addEventListener('click',e=>{if(e.target!==dialog)return;const r=dialog.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)dialog.close()});
function goTo(id){const target=document.getElementById(id);if(!target)return;const y=target.getBoundingClientRect().top+window.scrollY-topOffset();window.scrollTo({top:y,behavior:reduce.matches?'instant':'smooth'});const heading=target.querySelector('h2');if(heading)heading.focus({preventScroll:true});if(location.hash!=='#'+id)history.pushState(null,'','#'+id)}
links.forEach(a=>a.addEventListener('click',e=>{if(e.button!==0)return;if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;e.preventDefault();if(dialog.open)dialog.close();requestAnimationFrame(()=>goTo(a.hash.slice(1)))}));
reader.addEventListener('click',()=>{window.scrollTo({top:0,behavior:reduce.matches?'instant':'smooth'});root.querySelector('h1').focus({preventScroll:true});if(location.hash)history.pushState(null,'',location.pathname+location.search)});
root.querySelectorAll('.rs-search').forEach(input=>input.addEventListener('input',()=>{const q=input.value.trim().toLocaleLowerCase();const pane=input.closest('[data-nav-pane]');let count=0;pane.querySelectorAll('li:not([data-empty])').forEach(li=>{const match=li.textContent.toLocaleLowerCase().includes(q);li.hidden=!match;if(match)count++});pane.querySelector('[data-empty]').hidden=count!==0;pane.querySelector('[data-search-result]').textContent=q?count+' matching sections':'';if(!q)revealCurrent(pane.querySelector('.rs-nav-list'),true)}));
// One delegated pointer listener, active on a fine pointer only; no paint loop.
let pointerFrame=0,lastCard=null,px=0,py=0;
root.addEventListener('pointermove',e=>{if(!fine.matches)return;if(reduce.matches)return;const c=e.target.closest('.rs-card');if(!c)return;if(lastCard!==c){if(lastCard){lastCard.style.removeProperty('--x');lastCard.style.removeProperty('--y')}lastCard=c}const r=c.getBoundingClientRect();px=e.clientX-r.left;py=e.clientY-r.top;if(pointerFrame)return;pointerFrame=requestAnimationFrame(()=>{if(lastCard){lastCard.style.setProperty('--x',px+'px');lastCard.style.setProperty('--y',py+'px')}pointerFrame=0})},{passive:true});
root.addEventListener('pointerleave',()=>{if(pointerFrame)cancelAnimationFrame(pointerFrame);pointerFrame=0;if(lastCard){lastCard.style.removeProperty('--x');lastCard.style.removeProperty('--y')}lastCard=null});
root.querySelectorAll('[data-top]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();reader.click()}));
window.addEventListener('pageshow',queueMeasure);window.addEventListener('hashchange',()=>{const id=location.hash.slice(1);if(id.startsWith('shipping-'))goTo(id)});
measure();
})();
