const {test}=require('node:test');
const assert=require('node:assert/strict');
const {JSDOM}=require('jsdom');
const fs=require('node:fs');
const code=fs.readFileSync(__dirname+'/../rg-redline-frontend/assets/frontend.js','utf8');
function setup(){const d=new JSDOM('<details class="rgf-menu"><summary>Menu</summary><div class="rgf-menu-panel"><a href="#real">Equipment</a></div></details><button id="outside">Other</button>',{runScripts:'outside-only',url:'https://store.example'});d.window.eval(code);return d;}
test('Escape closes open navigation and restores focus to its summary',()=>{const d=setup(),w=d.window,m=w.document.querySelector('details');m.open=true;m.querySelector('a').focus();w.document.dispatchEvent(new w.KeyboardEvent('keydown',{key:'Escape',bubbles:true}));assert.equal(m.open,false);assert.equal(w.document.activeElement,m.querySelector('summary'));d.window.close();});
test('outside and navigation clicks dismiss the menu without cancelling navigation',()=>{const d=setup(),w=d.window,m=w.document.querySelector('details');m.open=true;w.document.getElementById('outside').click();assert.equal(m.open,false);m.open=true;const event=new w.MouseEvent('click',{bubbles:true,cancelable:true});m.querySelector('a').dispatchEvent(event);assert.equal(m.open,false);assert.equal(event.defaultPrevented,false);d.window.close();});
