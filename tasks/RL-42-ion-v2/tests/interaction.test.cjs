const test=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const {JSDOM,VirtualConsole}=require('jsdom');
const root=path.join(__dirname,'..');
const original=fs.readFileSync(path.join(root,'build/RG-REDLINE-ION-Premium.html'),'utf8');
const source=original.replace(/<style>[\s\S]*?<\/style>/g,'');
function open({native=false,mobile=false,filename}={}){
 const errors=[],vc=new VirtualConsole();vc.on('jsdomError',e=>errors.push(e.message));
 const listeners=new Map(),vvListeners=new Map();let mediaChange;
 const code=filename?fs.readFileSync(path.join(root,'build',filename),'utf8').replace(/<style>[\s\S]*?<\/style>/g,''):source;
 const dom=new JSDOM(code,{url:'https://preview.invalid/',runScripts:'dangerously',virtualConsole:vc,beforeParse(w){
   w.matchMedia=()=>({matches:mobile,addEventListener(type,fn){mediaChange=fn;}});
   w.visualViewport={height:780,offsetTop:0,addEventListener(type,fn){vvListeners.set(type,fn);},removeEventListener(type,fn){if(vvListeners.get(type)===fn)vvListeners.delete(type);}};
   const add=w.addEventListener.bind(w),remove=w.removeEventListener.bind(w);
   w.addEventListener=(type,fn,...a)=>{if(type==='resize')listeners.set(type,fn);return add(type,fn,...a);};
   w.removeEventListener=(type,fn,...a)=>{if(listeners.get(type)===fn)listeners.delete(type);return remove(type,fn,...a);};
   if(native){w.HTMLDialogElement.prototype.showModal=function(){this.setAttribute('open','');};w.HTMLDialogElement.prototype.close=function(){this.removeAttribute('open');this.dispatchEvent(new w.Event('close'));};}
 }});
 return{dom,w:dom.window,d:dom.window.document,errors,listeners,vvListeners,mediaChange:()=>mediaChange?.()};
}
const click=(x,s)=>x.d.querySelector(s).click();
const done=(x)=>x.w.close();
const key=(x,key,shiftKey=false)=>x.d.dispatchEvent(new x.w.KeyboardEvent('keydown',{key,shiftKey,bubbles:true,cancelable:true}));
test('main preview starts in phone page mode with one accessible form and correct assets',()=>{const x=open();try{
 assert.equal(x.d.body.dataset.phone,'true');assert.equal(x.d.querySelector('#viewport').dataset.size,'phone');assert.equal(x.d.querySelectorAll('form').length,1);
 assert.equal(x.d.querySelector('.card-title').textContent,'Access REDLINE.');assert(x.d.querySelector('.brand img').src.startsWith('data:image/svg+xml;base64,'));
 const raw=Buffer.from(x.d.querySelector('.brand img').src.split(',')[1],'base64');assert.deepEqual(raw,fs.readFileSync(path.join(root,'assets/weighted-wordmark.svg')));
 assert.equal(x.d.querySelectorAll('input[name]').length,0);assert.equal(x.errors.length,0);
}finally{done(x);}});
test('width selection retains entered form details and updates phone state',()=>{const x=open();try{
 x.d.querySelector('[data-email]').value='demo@example.com';click(x,'[data-size-button=fit]');assert.equal(x.d.body.dataset.phone,'false');assert.equal(x.d.querySelector('[data-email]').value,'demo@example.com');click(x,'[data-size-button=phone]');assert.equal(x.d.body.dataset.phone,'true');
 assert.equal(x.d.querySelectorAll('[data-size-button][aria-pressed=true]').length,1);
}finally{done(x);}});
test('real narrow screens retain mobile layout in fit-screen mode',()=>{const x=open({mobile:true});try{click(x,'[data-size-button=fit]');assert.equal(x.d.body.dataset.phone,'true');x.mediaChange();assert.equal(x.d.body.dataset.phone,'true');}finally{done(x);}});
for(const native of [false,true]){
 test(`${native?'native':'fallback'} popup opens with keyboard closed and returns focus on Escape`,()=>{const x=open({native});try{
 const trigger=x.d.querySelector('[data-mode=popup]');trigger.focus();trigger.click();const d=x.d.querySelector('dialog');assert(d.open);assert.equal(d.querySelectorAll('form').length,1);assert.equal(x.d.activeElement,d.querySelector('[data-close]'));assert.equal(x.d.body.style.overflow,'hidden');
 d.querySelector('[data-password]').value='demo-to-discard';key(x,'Escape');assert(!d.open);assert.equal(d.innerHTML,'');assert.equal(x.d.body.style.overflow,'');assert.equal(x.d.activeElement,trigger);assert.equal(x.errors.length,0);
 }finally{done(x);}});
 test(`${native?'native':'fallback'} popup traps focus and closes by close control`,()=>{const x=open({native});try{click(x,'[data-mode=popup]');const d=x.d.querySelector('dialog'),controls=[...d.querySelectorAll('a[href],button,input')];controls.at(-1).focus();key(x,'Tab');assert.equal(x.d.activeElement,controls[0]);controls[0].focus();key(x,'Tab',true);assert.equal(x.d.activeElement,controls.at(-1));click(x,'[data-close]');assert(!d.open);assert.equal(d.querySelectorAll('input').length,0);}finally{done(x);}});
 test(`${native?'native':'fallback'} popup cancel cleans listeners and prior page styles`,()=>{const x=open({native});try{x.d.body.style.overflow='auto';x.d.body.style.paddingRight='7px';click(x,'[data-mode=popup]');assert.equal(x.vvListeners.size,2);assert.equal(x.listeners.size,1);const e=new x.w.Event('cancel',{cancelable:true});x.d.querySelector('dialog').dispatchEvent(e);assert(e.defaultPrevented);assert.equal(x.vvListeners.size,0);assert.equal(x.listeners.size,0);assert.equal(x.d.body.style.overflow,'auto');assert.equal(x.d.body.style.paddingRight,'7px');assert.equal(x.d.querySelector('#viewport').inert,false);}finally{done(x);}});
}
test('fallback shade closes popup and clears background inert state',()=>{const x=open();try{click(x,'[data-mode=popup]');assert.equal(x.d.querySelector('#viewport').inert,true);assert(!x.d.querySelector('#fallback-shade').hidden);click(x,'#fallback-shade');assert(!x.d.querySelector('dialog').open);assert.equal(x.d.querySelector('#viewport').inert,false);assert(x.d.querySelector('#fallback-shade').hidden);}finally{done(x);}});
test('phone keyboard viewport shrinks popup without resizing its inner form width',()=>{const x=open();try{click(x,'[data-mode=popup]');const d=x.d.querySelector('dialog');assert.equal(d.style.maxHeight,'756px');x.w.visualViewport.height=320;x.w.visualViewport.offsetTop=24;x.vvListeners.get('resize')();assert.equal(d.style.maxHeight,'296px');assert.equal(d.style.top,'184px');assert.equal(d.style.width,'');click(x,'[data-close]');assert.equal(x.vvListeners.size,0);}finally{done(x);}});
test('repeated popup openings keep a single form and no stale viewport listeners',()=>{const x=open();try{for(let i=0;i<12;i++){click(x,'[data-mode=popup]');assert.equal(x.d.querySelectorAll('form').length,1);assert.equal(x.vvListeners.size,2);click(x,'[data-close]');assert.equal(x.vvListeners.size,0);assert.equal(x.listeners.size,0);click(x,'[data-mode=page]');assert.equal(x.d.querySelectorAll('form').length,1);assert.equal(x.d.querySelector('dialog').innerHTML,'');}assert.equal(x.errors.length,0);}finally{done(x);}});
test('old queued native close event does not clear a newly opened modal',()=>{const x=open({native:true});try{click(x,'[data-mode=popup]');click(x,'[data-close]');click(x,'[data-open]');const d=x.d.querySelector('dialog');d.dispatchEvent(new x.w.Event('close'));assert(d.open);assert.equal(d.querySelectorAll('form').length,1);assert.equal(x.vvListeners.size,2);}finally{done(x);}});
for(const where of ['page','popup']){
 test(`${where}: Google, recovery and registration remain local preview actions`,()=>{const x=open();try{if(where==='popup')click(x,'[data-mode=popup]');const card=x.d.querySelector('.access-card');for(const [name,text]of[['google',/Google sign-in placement preview/],['recovery',/No reset email/],['register',/Registration comes with implementation/]]){card.querySelector(`[data-info=${name}]`).click();assert.match(card.querySelector('[data-status]').textContent,text);assert(!card.querySelector('[data-status]').hidden);}assert.equal(x.w.location.href,'https://preview.invalid/');assert.equal(x.w.localStorage.length,0);assert.equal(x.w.sessionStorage.length,0);}finally{done(x);}});
 test(`${where}: password controls and demo submission clear inputs without persistence`,()=>{const x=open();try{if(where==='popup')click(x,'[data-mode=popup]');const f=x.d.querySelector('form'),pw=f.querySelector('[data-password]'),toggle=f.querySelector('[data-reveal]');pw.value='demo-password';toggle.click();assert.equal(pw.type,'text');assert.equal(toggle.getAttribute('aria-label'),'Hide password');f.querySelector('[data-email]').value='demo@example.com';const e=new x.w.Event('submit',{bubbles:true,cancelable:true});f.dispatchEvent(e);assert(e.defaultPrevented);assert.equal(pw.type,'password');assert.equal(pw.value,'');assert.equal(f.querySelector('[data-email]').value,'');assert.equal(toggle.getAttribute('aria-pressed'),'false');assert.match(f.querySelector('[data-status]').textContent,/No credentials were sent or saved/);assert.equal(x.w.localStorage.length,0);assert.equal(x.w.sessionStorage.length,0);assert.equal([...new x.w.FormData(f).entries()].length,0);}finally{done(x);}});
}
test('all form labels target unique fields and required inputs enforce email/password presence',()=>{const x=open();try{for(const mode of ['page','popup']){click(x,`[data-mode=${mode}]`);const ids=[...x.d.querySelectorAll('[id]')].map(e=>e.id);assert.equal(new Set(ids).size,ids.length);for(const label of x.d.querySelectorAll('label[for]'))assert(x.d.getElementById(label.htmlFor));const f=x.d.querySelector('form');assert(!f.checkValidity());f.querySelector('[data-email]').value='invalid';f.querySelector('[data-password]').value='demo';assert(!f.checkValidity());f.querySelector('[data-email]').value='demo@example.com';assert(f.checkValidity());}}finally{done(x);}});
test('Google mark bytes are unchanged and no third party scripts or resource requests exist',()=>{const x=open();try{const expected=fs.readFileSync(path.join(root,'assets/google-g.png.base64'),'utf8').trim();assert.equal(x.d.querySelector('.google-mark img').src,'data:image/png;base64,'+expected);assert.equal(x.d.querySelectorAll('script[src],link[href],iframe').length,0);assert.equal(x.d.querySelectorAll('img[src^="http"]').length,0);assert.match(x.d.querySelector('[http-equiv="Content-Security-Policy"]').content,/connect-src 'none'; form-action 'none'/);}finally{done(x);}});
for(const filename of ['ION-Full-Page.html','ION-Mobile-Popup.html'])test(`${filename}: standalone entry selects expected layout`,()=>{const x=open({filename});try{assert.equal(x.d.body.dataset.phone,filename.includes('Popup')?'true':'false');assert.equal(x.d.querySelector('dialog').open,filename.includes('Popup'));assert.equal(x.errors.length,0);}finally{done(x);}});
