// DOM-operation regression checks, not FPS, Safari or real-layout benchmarks.
const {test}=require('node:test');const assert=require('node:assert/strict');
const fs=require('node:fs'),path=require('node:path');
const {JSDOM}=require(process.env.REDLINE_JSDOM||'/workspace/scratch/e4ce0d40093d/redline-wishlist/tests/interface/node_modules/jsdom');
const task=__dirname,repo=path.resolve(task,'../..');
const read=p=>fs.readFileSync(p,'utf8');
function fixture(html,js){
 const dom=new JSDOM(html,{runScripts:'outside-only',pretendToBeVisual:true,url:'https://rg-redline.com/privacy-policy/'}),w=dom.window,d=w.document;
 let y=0,id=0,reads=0;const frames=new Map(),timers=new Map();
 Object.defineProperty(w,'scrollY',{get:()=>y});Object.defineProperty(w,'innerHeight',{value:780,writable:true});
 Object.defineProperty(d.documentElement,'scrollHeight',{get:()=>12000});
 w.matchMedia=()=>({matches:false,addEventListener(){},removeEventListener(){}});
 w.ResizeObserver=class{observe(){}};w.IntersectionObserver=class{observe(){}};
 w.requestAnimationFrame=fn=>{frames.set(++id,fn);return id};w.cancelAnimationFrame=id=>frames.delete(id);
 w.setTimeout=fn=>{timers.set(++id,fn);return id};w.clearTimeout=id=>timers.delete(id);
 w.scrollTo=options=>{y=options.top};
 const allCards=[...d.querySelectorAll('.rt-card,.rp-card,.rs-card,.rr-card')];
 w.Element.prototype.getBoundingClientRect=function(){reads++;let top=0,height=88;
  if(this.id==='rgah-header'){top=-y;height=130}
  if(allCards.includes(this)){top=1000+allCards.indexOf(this)*700-y;height=600}
  return{top,bottom:top+height,left:0,right:320,width:320,height,x:0,y:top};};
 const computed=w.getComputedStyle.bind(w);w.getComputedStyle=e=>{reads++;return computed(e)};
 const h=d.querySelector('#rgah-header');if(h)Object.defineProperty(h,'offsetHeight',{get(){reads++;return 130}});
 const mo=new w.MutationObserver(()=>{});mo.observe(d,{subtree:true,attributes:true,childList:true,characterData:true});
 function flush(){for(let i=0;i<5&&frames.size;i++){const f=[...frames.values()];frames.clear();f.forEach(fn=>fn(0));}}
 w.eval(js);flush();
 return{w,d,flush,scroll(v){y=v;w.dispatchEvent(new w.Event('scroll'));flush()},timers(){const f=[...timers.values()];timers.clear();f.forEach(fn=>fn());flush()},reset(){reads=0;mo.takeRecords()},metrics(){return{layout_queries:reads,dom_mutations:mo.takeRecords().length}},close(){dom.window.close()}};
}
const evidence={method:'120 scroll events over12px, after initial layout/entry; jsdom API counts only',header:{},policies:[]};
for(const variant of ['before','after'])test(`${variant}: header steady-scroll operation counts`,()=>{
 const assembled=read(path.join(repo,'tasks/RL-56-sticky-fix/assembled.html'));
 const code=read(variant==='before'?path.join(task,'before/header.js'):path.join(repo,'rg-redline-aperture-header/assets/header.js'));
 const f=fixture(assembled,code);f.scroll(2000);f.timers();f.reset();for(let n=0;n<120;n++)f.scroll(2000+n/10);
 const counts=f.metrics();evidence.header[variant]=counts;
 if(variant==='after'){assert.equal(counts.layout_queries,0);assert.equal(counts.dom_mutations,0);}
 f.scroll(0);assert.equal(f.d.querySelector('#rgah-header').dataset.rgahState,'natural');
 f.scroll(2000);f.timers();assert.equal(f.d.querySelector('#rgah-header').dataset.rgahState,'visible');f.close();
});
for(const id of [21,3,28,9])for(const variant of ['before','after'])test(`${variant}: policy${id} cached scroll and progress`,()=>{
 const source=read(path.join(task,variant,`page-${id}.html`));
 const script=[...source.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/g)][0][1];
 const f=fixture(source,script);f.scroll(2000);f.reset();for(let n=0;n<120;n++)f.scroll(2000+n/10);
 const counts=f.metrics();evidence.policies.push({id,variant,...counts});if(variant==='after')assert.equal(counts.layout_queries,0);
 assert.equal(f.d.querySelector('[data-percent]').textContent,'18%');
 f.scroll(11220);assert.equal(f.d.querySelector('[data-percent]').textContent,'100%');
 assert.equal(f.d.querySelectorAll('.rt-card.is-current,.rp-card.is-current,.rs-card.is-current,.rr-card.is-current').length,1);
 f.close();
});
test('record DOM-operation evidence',()=>fs.writeFileSync(path.join(task,'RUNTIME-COUNTS.json'),JSON.stringify(evidence,null,2)+'\n'));
