(()=>{'use strict';
const root=document.getElementById('rg-returns');if(!root)return;
const reduce=matchMedia('(preferr-reduced-motion: reduce)'),fine=matchMedia('(hover:hover) and (pointer:fine)');
const cards=Array.from(root.querySelectorAll('.rr-card')),links=Array.from(root.querySelectorAll('[data-section-link]'));
const dialog=root.querySelector('.rr-dialog'),toggle=root.querySelector('.rr-mobile-toggle'),close=root.querySelector('[data-close]');
const reader=root.querySelector('.rr-reader'),percent=root.querySelector('[data-percent]'),ring=root.querySelector('.rr-ring-fill');
const header=root.querySelector('.rr-bar'),desktopList=root.querySelector('.rr-aside .rr-nav-list'),viewport=window.visualViewport;
let frame=0,measureFrame=0,fitFrame=0,positions=[],total=1,active=-1,cancelPending=null;
function revealCurrent(list,instant=false){
 if(!list)return;if(!list.getClientRects().length)return;
 const pane=list.closest('[data-nav-pane]'),search=pane.querySelector('.rr-search');
 if(search.value.trim())return;if(list.contains(document.activeElement))return;
 const current=list.querySelector('[aria-current=true]');if(!current)return;
 const bounds=list.getBoundingClientRect(),item=current.getBoundingClientRect(),edge=13;
 const top=bounds.top+list.clientTop+edge,bottom=bounds.top+list.clientTop+list.clientHeight-edge;
 if(item.top>=top){if(item.bottom<=bottom)return;}
 const target=list.scrollTop+item.top-bounds.top-list.clientTop-(list.clientHeight-item.height)/2;
 list.scrollTo({top:Math.max(0,Math.min(list.scrollHeight-list.clientHeight,target)),behavior:instant||reduce.matches?'instant':'smooth'});
}
function topOffset(){return Math.max(0,header.getBoundingClientRect().bottom)+18}
function measure(){measureFrame=0;const y=window.scrollY;positions=cards.map(c=>c.getBoundingClientRect().top+y);total=Math.max(1,document.documentElement.scrollHeight-window.innerHeight);update();revealCurrent(desktopList,true)}
function queueMeasure(){if(!measureFrame)measureFrame=requestAnimationFrame(measure)}
function update(){
 frame=0;const y=window.scrollY,fraction=Math.max(0,Math.min(1,y/total)),pct=Math.round(fraction*100);
 percent.textContent=pct+'%';ring.style.strokeDashoffset=String(38*(1-fraction));reader.setAttribute('aria-label','Back to top. Page reading progress '+pct+' percent');
 let next=0;const marker=y+topOffset()+window.innerHeight*.14;
 for(let i=0;i<positions.length;i++){if(positions[i]<=marker)next=i;else break}
 if(fraction>.995)next=cards.length-1;if(next===active)return;
 if(cards[active])cards[active].classList.remove('is-current');active=next;cards[active].classList.add('is-current');
 links.forEach(a=>{if(a.hash==='#'+cards[active].id)a.setAttribute('aria-current','true');else a.removeAttribute('aria-current')});
 root.querySelectorAll('[data-counter]').forEach(c=>c.textContent=String(active+1).padStart(2,'0')+' / '+cards.length);revealCurrent(desktopList);
}
window.addEventListener('scroll',()=>{if(!frame)frame=requestAnimationFrame(update)},{passive:true});
window.addEventListener('resize',queueMeasure,{passive:true});
if('ResizeObserver' in window)new ResizeObserver(queueMeasure).observe(root);
if(document.fonts)document.fonts.ready.then(queueMeasure);
function fitDialog(){
 fitFrame=0;if(!dialog.open)return;
 const room=viewport?viewport.height:innerHeight,top=viewport?viewport.offsetTop:0;
 dialog.style.setProperty('--rr-dialog-room',Math.floor(room)+'px');
 dialog.style.setProperty('--rr-dialog-top',Math.max(0,Math.floor(top))+10+'px');
}
function queueFit(){if(!fitFrame)fitFrame=requestAnimationFrame(fitDialog)}
if(viewport){viewport.addEventListener('resize',queueFit,{passive:true});viewport.addEventListener('scroll',queueFit,{passive:true})}
window.addEventListener('resize',queueFit,{passive:true});
function openNav(){
 if(typeof dialog.showModal!=='function')return;
 dialog.showModal();fitDialog();toggle.setAttribute('aria-expanded','true');
 revealCurrent(dialog.querySelector('.rr-nav-list'),true);dialog.querySelector('input').focus({preventScroll:true});
}
if(typeof dialog.showModal==='function'){root.classList.add('enhanced');toggle.addEventListener('click',openNav)}
function closeNav(){const focused=document.activeElement;if(dialog.contains(focused))focused.blur();dialog.close()}
close.addEventListener('click',closeNav);
dialog.addEventListener('close',()=>toggle.setAttribute('aria-expanded','false'));
dialog.addEventListener('click',e=>{if(e.target!==dialog)return;const r=dialog.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)closeNav()});
function goTo(id){
 const target=document.getElementById(id);if(!target)return;
 const y=target.getBoundingClientRect().top+window.scrollY-topOffset();
 window.scrollTo({top:Math.max(0,Math.min(document.documentElement.scrollHeight-innerHeight,y)),behavior:reduce.matches?'instant':'smooth'});
 if(location.hash!=='#'+id)history.pushState(null,'','#'+id);
}
// Close the keyboard before scrolling the document. A quiet viewport avoids a second jump.
function navigate(id){
 if(cancelPending)cancelPending();
 if(!dialog.open){goTo(id);return}
 const hadInput=dialog.querySelector('input')===document.activeElement;closeNav();
 let quiet=0,deadline=0,done=false;
 const finish=()=>{if(done)return;done=true;clearTimeout(quiet);clearTimeout(deadline);if(viewport)viewport.removeEventListener('resize',settle);cancelPending=null;requestAnimationFrame(()=>goTo(id))};
 const settle=()=>{clearTimeout(quiet);quiet=setTimeout(finish,110)};
 if(hadInput){if(viewport)viewport.addEventListener('resize',settle);settle();deadline=setTimeout(finish,450)}else quiet=setTimeout(finish,0);
 cancelPending=()=>{done=true;clearTimeout(quiet);clearTimeout(deadline);if(viewport)viewport.removeEventListener('resize',settle);cancelPending=null};
}
links.forEach(a=>a.addEventListener('click',e=>{if(e.button!==0)return;if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;e.preventDefault();navigate(a.hash.slice(1))}));
reader.addEventListener('click',()=>{if(cancelPending)cancelPending();window.scrollTo({top:0,behavior:reduce.matches?'instant':'smooth'});if(location.hash)history.pushState(null,'',location.pathname+location.search)});
function searchText(s){return s.normalize('NFKD').toLocaleLowerCase().replace(/[’']/g,'').replace(/ies\b/g,'y')}
root.querySelectorAll('.rr-search').forEach(input=>input.addEventListener('input',()=>{
 const q=input.value.trim(),words=searchText(q).split(/\s+/).filter(Boolean),pane=input.closest('[data-nav-pane]');let count=0;
 pane.querySelectorAll('li:not([data-empty])').forEach(li=>{const text=searchText(li.textContent),match=words.every(w=>text.includes(w));li.hidden=!match;if(match)count++});
 pane.querySelector('[data-empty]').hidden=count!==0;pane.querySelector('[data-search-result]').textContent=q?count+' matching sections':'';
 if(!q)revealCurrent(pane.querySelector('.rr-nav-list'),true);
}));
let pointerFrame=0,lastCard=null,px=0,py=0;
root.addEventListener('pointermove',e=>{if(!fine.matches)return;if(reduce.matches)return;const c=e.target.closest('.rr-card');if(!c)return;if(lastCard!==c){if(lastCard){lastCard.style.removeProperty('--x');lastCard.style.removeProperty('--y')}lastCard=c}const r=c.getBoundingClientRect();px=e.clientX-r.left;py=e.clientY-r.top;if(pointerFrame)return;pointerFrame=requestAnimationFrame(()=>{if(lastCard){lastCard.style.setProperty('--x',px+'px');lastCard.style.setProperty('--y',py+'px')}pointerFrame=0})},{passive:true});
root.addEventListener('pointerleave',()=>{if(pointerFrame)cancelAnimationFrame(pointerFrame);pointerFrame=0;if(lastCard){lastCard.style.removeProperty('--x');lastCard.style.removeProperty('--y')}lastCard=null});
root.querySelectorAll('[data-top]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();reader.click()}));
window.addEventListener('popstate',()=>{if(location.hash.startsWith('#returns-'))navigate(location.hash.slice(1))});
window.addEventListener('pageshow',queueMeasure);window.addEventListener('hashchange',()=>{const id=location.hash.slice(1);if(id.startsWith('returns-'))navigate(id)});
// Keep native SVG motion and its CSS checklist on the same visibility schedule.
const scene=root.querySelector('.rr-scene'),svg=scene.querySelector('.rr-journey-svg');let sceneVisible=true;
function scheduleMotion(){
 const quiet=document.hidden||!sceneVisible||reduce.matches;
 scene.toggleAttribute('data-suspended',quiet);
 if(typeof svg.pauseAnimations==='function'){
  if(quiet){svg.pauseAnimations();if(reduce.matches)svg.setCurrentTime(0)}else svg.unpauseAnimations();
 }
}
if('IntersectionObserver' in window)new IntersectionObserver(entries=>{sceneVisible=entries[0].isIntersecting;scheduleMotion()},{rootMargin:'100px'}).observe(scene);
document.addEventListener('visibilitychange',scheduleMotion);reduce.addEventListener('change',scheduleMotion);scheduleMotion();
measure();
})();
