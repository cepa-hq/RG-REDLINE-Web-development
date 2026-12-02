// DOM-operation regression: no browser frame-rate claim and no CSS layout emulation.
const {test}=require('node:test'),assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path');
const {JSDOM}=require(process.env.REDLINE_JSDOM||'/workspace/scratch/e4ce0d40093d/redline-wishlist/tests/interface/node_modules/jsdom');
const task=__dirname,repo=path.resolve(task,'../..');
function fixture(js){
 const dom=new JSDOM(fs.readFileSync(path.join(task,'assembled.html'),'utf8'),{runScripts:'outside-only',pretendToBeVisual:true,url:'https://rg-redline.com/'}),w=dom.window,d=w.document,h=d.querySelector('#rgah-header');
 let y=0,id=0,reads=0;const frames=new Map(),jobs=new Map();
 Object.defineProperty(w,'scrollY',{get:()=>y});
 Object.defineProperty(h,'offsetHeight',{get(){reads++;return 130}});
 h.getBoundingClientRect=()=>{reads++;return{top:h.classList.contains('rgah-docked')?-14:-y}};
 w.requestAnimationFrame=fn=>{frames.set(++id,fn);return id};
 w.setTimeout=(fn,ms)=>{jobs.set(++id,{fn,ms});return id};w.clearTimeout=id=>jobs.delete(id);
 w.ResizeObserver=class{observe(){}};
 w.eval(js);
 const mo=new w.MutationObserver(()=>{});mo.observe(h,{subtree:true,attributes:true,childList:true,characterData:true});
 const flush=()=>{const f=[...frames.values()];frames.clear();f.forEach(fn=>fn())};
 return{h,w,scroll(v){y=v;w.dispatchEvent(new w.Event('scroll'));flush()},tick(){for(const {fn,ms} of jobs.values()){assert.equal(ms,260);fn()}jobs.clear();flush()},resize(){w.dispatchEvent(new w.Event('resize'));flush()},clear(){reads=0;mo.takeRecords()},stats(){return{layout_reads:reads,mutations:mo.takeRecords().length}},close(){dom.window.close()}};
}
const current=fs.readFileSync(path.join(repo,'rg-redline-aperture-header/assets/header.js'),'utf8');
const report={method:'100 initial one-pixel scroll events below the docking threshold; jsdom API counts only'};
for(const variant of ['before','after'])test(`${variant}: initial departure without JavaScript movement`,()=>{
 const source=variant==='after'?current:fs.readFileSync(path.join(task,'before-header.js'),'utf8');const f=fixture(source);f.clear();
 for(let y=1;y<=100;y++)f.scroll(y);const s=f.stats();report[variant]=s;
 assert.equal(f.h.dataset.rgahState,'natural');
 if(variant==='after'){assert.equal(s.mutations,0);assert.equal(s.layout_reads,0);assert.equal(f.h.querySelector('.rgah-float-shell').style.length,0);}
 else assert.ok(s.mutations>=100,'Regression fixture must reproduce old per-scroll style writes');f.close();
});
test('delayed return, repeated top cycles and pinned resize retain the natural origin',()=>{
 const f=fixture(current);
 for(let n=0;n<5;n++){
  f.scroll(200);assert.equal(f.h.dataset.rgahState,'waiting');f.tick();assert.equal(f.h.dataset.rgahState,'visible');
  f.scroll(2200);f.resize();f.clear();for(const y of [2500,1800,600,100])f.scroll(y);
  assert.equal(f.h.dataset.rgahState,'visible');assert.deepEqual(f.stats(),{layout_reads:0,mutations:0});
  f.scroll(0);assert.equal(f.h.dataset.rgahState,'natural');
 }
 f.close();
});
test('keyboard/menu access remains usable across first activation',()=>{
 const f=fixture(current),p=f.h.querySelector('.rgah-popover');p.open=true;f.scroll(200);
 assert.equal(f.h.dataset.rgahState,'visible');assert.equal(f.h.querySelector('.rgah-float-shell').inert,false);f.close();
});
test('record departure regression evidence',()=>fs.writeFileSync(path.join(task,'DEPARTURE-COUNTS.json'),JSON.stringify(report,null,2)+'\n'));
