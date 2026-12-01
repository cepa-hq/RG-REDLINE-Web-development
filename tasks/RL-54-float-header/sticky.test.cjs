const {test} = require('node:test');
const assert = require('node:assert/strict');
const {createSticky} = require('../../rg-redline-aperture-header/assets/header.js');
function fixture(){let state, next=0;const jobs=new Map();const engine=createSticky({paint:s=>state=s,setTimer:(fn,ms)=>{assert.equal(ms,180);jobs.set(++next,fn);return next;},clearTimer:id=>jobs.delete(id)});return {engine,get state(){return state;},get jobs(){return jobs.size;},tick(){const callbacks=[...jobs.values()];jobs.clear();callbacks.forEach(f=>f());}};}
test('natural header scrolls away before sticky threshold',()=>{const f=fixture();f.engine.update(0,130);f.engine.update(100,130);assert.equal(f.state.active,false);assert.equal(f.jobs,0);});
test('first return waits180ms and only schedules one timer',()=>{const f=fixture();f.engine.update(150,130);for(let y=151;y<200;y++)f.engine.update(y,130);assert.equal(f.state.waiting,true);assert.equal(f.state.visible,false);assert.equal(f.jobs,1);f.tick();assert.equal(f.state.visible,true);});
test('continuing down hides, up returns after intentional delay',()=>{const f=fixture();f.engine.update(200,130);f.tick();f.engine.update(240,130);assert.equal(f.state.visible,false);f.engine.update(210,130);assert.equal(f.state.waiting,true);f.tick();assert.equal(f.state.visible,true);});
test('direction reversal cancels pending upward return',()=>{const f=fixture();f.engine.update(400,130);f.tick();f.engine.update(450,130);f.engine.update(420,130);assert.equal(f.jobs,1);f.engine.update(460,130);assert.equal(f.jobs,0);f.tick();assert.equal(f.state.visible,false);});
test('scroll jitter does not repeatedly hide or reveal',()=>{const f=fixture();f.engine.update(300,130);f.tick();for(let n=0;n<10;n++){f.engine.update(301,130);f.engine.update(300,130);}assert.equal(f.state.visible,true);assert.equal(f.jobs,0);});
test('focus or open panel keeps header available',()=>{const f=fixture();f.engine.update(200,130);f.tick();f.engine.update(400,130,true);assert.equal(f.state.visible,true);assert.equal(f.jobs,0);});
test('near top follows original slot without a second header',()=>{const f=fixture();f.engine.update(250,130);f.tick();f.engine.update(90,130);assert.equal(f.state.visible,true);f.engine.update(0,130);assert.equal(f.state.active,false);assert.equal(f.jobs,0);});
test('rapid return to top cancels first reveal',()=>{const f=fixture();f.engine.update(300,130);f.engine.update(0,130);assert.equal(f.jobs,0);f.tick();assert.equal(f.state.active,false);});
test('mobile uses its own height threshold',()=>{const f=fixture();f.engine.update(115,110);assert.equal(f.state.active,false);f.engine.update(120,110);assert.equal(f.state.waiting,true);});
test('destroy cancels outstanding work',()=>{const f=fixture();f.engine.update(300,130);f.engine.destroy();assert.equal(f.jobs,0);});

test('keyboard auto-scroll on first crossing never hides or delays a focused field',()=>{const f=fixture();f.engine.update(0,110);f.engine.update(132,110,true);assert.equal(f.state.active,true);assert.equal(f.state.visible,true);assert.equal(f.jobs,0);});
