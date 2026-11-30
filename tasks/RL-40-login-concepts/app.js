(() => {
  'use strict';
  const LOGO = __LOGO_URI__;
  const icons = {
    arrow:'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>',
    diagonal:'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18 18 6M7 6h11v11"/></svg>',
    email:'<svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>',
    lock:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/></svg>',
    key:'<svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/></svg>',
    eye:'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>',
    close:'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M6 18 18 6"/></svg>'
  };
  const themes = {
    ion:{name:'ION',number:'01',title:'Welcome back.',subtitle:'Your equipment, saved lists and orders. One account.',side:'Your next move.<br><span class="accent">Already in reach.</span>',copy:'Keep your equipment, your orders and what comes next in one place.',footer:'PRECISION IN EVERY MOVE',panel:'ion-panel'},
    phase:{name:'PHASE',number:'02',title:'Your account.<br><span class="accent">In focus.</span>',subtitle:'Sign in. Pick up where you left off.',side:'A clearer way<br>to keep moving.',copy:'Access your REDLINE account.',footer:'COMPLEX INSIDE. DECISIVE OUTSIDE.',panel:'phase-panel'},
    vector:{name:'VECTOR',number:'03',title:'Access REDLINE.',subtitle:'Everything you need. Ready when you are.',side:'Preparation.<br><span class="accent">Under control.</span>',copy:'One account for the equipment you choose, the orders you place and the details that matter.',footer:'RETURN IS THE OBJECTIVE',panel:'vector-panel'}
  };
  let current = document.body.dataset.initial || 'ion';
  if (!themes[current]) current = 'ion';
  let mode = 'page', returnFocus = null, modalOpen = false, nativeDialog = false, lastModalSize = '';
  const stage = document.querySelector('#design-panel');
  const dialog = document.querySelector('#login-modal');
  const scrim = document.querySelector('#fallback-scrim');
  const tabButtons = [...document.querySelectorAll('[data-theme-button]')];
  const modeButtons = [...document.querySelectorAll('[data-mode]')];
  const brand = () => `<a class="brand" href="https://rg-redline.com/" target="_blank" rel="noopener" aria-label="Roun Groun REDLINE website"><img src="${LOGO}" alt="Weighted roun groun wordmark" width="177" height="33"><b>REDLINE</b></a>`;
  const circuit = () => `<svg class="circuit-svg" viewBox="0 0 500 265" preserveAspectRatio="none" aria-hidden="true"><path d="M0 77h94l42 42h51M0 185h100l36-36h51M500 78h-92l-42 42h-50m184 65H400l-36-36h-50M145 0v42l55 55m154-97v42l-55 55M146 265v-40l54-55m154 95v-40l-55-55"/><path class="hot" d="M0 133h188m312 0H314"/><g fill="#527b8e" stroke="none"><circle cx="94" cy="77" r="2.5"/><circle cx="100" cy="185" r="2.5"/><circle cx="408" cy="78" r="2.5"/><circle cx="400" cy="185" r="2.5"/></g></svg>`;
  const ionArt = () => `<div class="ion-art" aria-hidden="true">${circuit()}<div class="ion-orbit outer"></div><div class="ion-orbit"></div><div class="ion-chip"><div class="chip-lock">${icons.lock}</div></div><i class="packet"></i><i class="packet p2"></i><span class="ion-art-label">RG / ACCESS ARCHITECTURE</span></div>`;
  const vectorArt = () => `<div class="vector-art" aria-hidden="true"><span class="art-label">REDLINE / ACCOUNT INTERFACE</span><span class="axis">+ X / Y</span><div class="vector-plate bottom"></div><div class="vector-plate middle"></div><div class="vector-plate top"><div class="plate-traces"></div><div class="plate-core"></div></div><div class="dimension-line"></div><span class="dim-label">BUILT AROUND YOU</span></div>`;
  const features = () => '<div class="feature-row"><span><i></i>Saved equipment</span><span><i></i>Orders</span><span><i></i>Account details</span></div>';
  function form(where) {
    const t = themes[current], prefix = current + '-' + where;
    return `<section class="access-panel ${t.panel}" aria-labelledby="${prefix}-title"><i class="corner tl" aria-hidden="true"></i><i class="corner br" aria-hidden="true"></i><div class="panel-kicker"><span>RG REDLINE / ACCOUNT</span><span>ACCESS ${t.number}</span></div><h2 class="panel-title" id="${prefix}-title">${t.title}</h2><p class="panel-subtitle">${t.subtitle}</p><form class="preview-form" data-preview-form autocomplete="off" action="about:blank" method="post"><label class="field" for="${prefix}-email"><span class="field-label">Email address</span><span class="input-wrap">${icons.email}<input type="email" id="${prefix}-email" data-email placeholder="you@example.com" required autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="email"></span></label><label class="field" for="${prefix}-password"><span class="field-label">Password</span><span class="input-wrap">${icons.key}<input type="password" id="${prefix}-password" data-password placeholder="Enter your password" required minlength="4" autocomplete="off"><button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false">${icons.eye}</button></span></label><div class="form-options"><label class="remember"><input type="checkbox">Remember me</label><button type="button" class="text-button" data-info="recovery">Forgot password?</button></div><button type="submit" class="sign-in">Sign in ${icons.arrow}</button><p class="form-status" role="status" aria-live="polite" data-form-status hidden></p></form><div class="join"><span>New to REDLINE?</span><button type="button" class="text-button" data-info="register">Create account ${icons.diagonal}</button></div><p class="panel-bottom">YOUR REDLINE ACCOUNT</p></section>`;
  }
  function header() {
    return `<header class="site-head">${brand()}<div class="head-right"><span class="access-code">${themes[current].name} / ACCOUNT ACCESS</span><button class="head-link" type="button" data-open-popup>Try the popup ${icons.diagonal}</button></div></header>`;
  }
  function footer() {
    return `<footer class="page-footer"><span><i></i>RG REDLINE · ACCOUNT</span><span>${themes[current].footer}</span></footer>`;
  }
  function page() {
    const t = themes[current];
    if (current === 'phase') return `<div class="page-content"><div class="phase-page"><div class="phase-stage-art" aria-hidden="true"><div class="phase-grid"></div><div class="phase-rail"></div><div class="phase-rail r2"></div><div class="phase-aperture"></div><div class="phase-aperture ap2"></div></div><span class="phase-tag" aria-hidden="true">A DIFFERENT POINT OF ACCESS</span><span class="phase-caption" aria-hidden="true">RG REDLINE / PERSONAL ACCOUNT</span><span class="phase-caption right" aria-hidden="true">WHAT COMES NEXT STARTS HERE</span>${form('page')}<span class="phase-footmark" aria-hidden="true">PHASE / 02</span></div></div>`;
    return `<div class="page-content ${current}-page"><section class="${current}-copy"><p class="eyebrow">REDLINE ACCOUNT / ${t.number}</p><h1>${t.side}</h1><p class="intro-copy">${t.copy}</p>${current === 'ion' ? ionArt()+features() : vectorArt()+features()}</section>${form('page')}</div>`;
  }
  function home() {
    return `<section class="home-preview"><div><p class="eyebrow">RG REDLINE / YOUR NEXT MOVE</p><h1>Built for what<br><span class="accent">comes next.</span></h1><p class="intro-copy">Your equipment, your saved lists and your orders. Keep them within reach.</p><button type="button" class="open-popup" data-open-popup>Open login popup <span aria-hidden="true">↗</span></button></div><div class="home-tiles"><article class="home-tile"><span class="tile-number">01 / KEEP IN SIGHT</span><h2>Saved equipment</h2><p>A place for your next move.</p></article><article class="home-tile"><span class="tile-number">02 / STAY INFORMED</span><h2>Your orders</h2><p>The details, in one place.</p></article><article class="home-tile"><span class="tile-number">03 / MAKE IT YOURS</span><h2>Your account</h2><p>Keep your information up to date.</p></article></div></section>`;
  }
  function render() {
    stage.dataset.theme = current;
    stage.setAttribute('aria-labelledby', 'tab-' + current);
    stage.innerHTML = header() + (mode === 'page' ? page() : home()) + footer();
    tabButtons.forEach(button => {
      const active = button.dataset.themeButton === current;
      button.setAttribute('aria-selected', String(active)); button.tabIndex = active ? 0 : -1;
    });
    modeButtons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.mode === mode)));
  }
  function sizeModal() {
    if (!modalOpen) return;
    const vv = window.visualViewport;
    const height = Math.round(vv ? vv.height : window.innerHeight);
    const top = Math.round((vv ? vv.offsetTop : 0) + height / 2);
    const key = height + ':' + top;
    if (key === lastModalSize) return;
    lastModalSize = key;
    dialog.style.maxHeight = Math.max(180, height - 24) + 'px';
    dialog.style.top = top + 'px';
  }
  function openModal(trigger) {
    if (modalOpen) return;
    returnFocus = trigger && document.contains(trigger) ? trigger : document.querySelector('[data-mode="popup"]');
    dialog.dataset.theme = current;
    const t = themes[current];
    dialog.innerHTML = `<div class="modal-head">${brand()}<button type="button" class="modal-close" data-close-modal aria-label="Close login popup">${icons.close}</button></div><div class="modal-body">${current === 'phase' ? '' : `<aside class="modal-side"><p class="eyebrow">ACCESS / ${t.number}</p><h2>${current === 'ion' ? 'Keep your next<br><span class="accent">move close.</span>' : 'Preparation.<br><span class="accent">In one place.</span>'}</h2><p>${current === 'ion' ? 'Your equipment and your account, connected.' : 'Access your orders, saved equipment and account details.'}</p>${current === 'ion' ? ionArt() : vectorArt()}</aside>`}${form('modal')}</div>`;
    dialog.setAttribute('aria-labelledby',current+'-modal-title');
    modalOpen = true; lastModalSize = ''; document.body.classList.add('modal-open');
    nativeDialog = typeof dialog.showModal === 'function';
    if (nativeDialog) dialog.showModal();
    else {
      dialog.setAttribute('open',''); dialog.classList.add('modal-fallback'); scrim.hidden = false;
      document.querySelector('.studio').inert = true; stage.inert = true;
    }
    sizeModal();
    window.visualViewport?.addEventListener('resize',sizeModal);
    window.visualViewport?.addEventListener('scroll',sizeModal);
    window.addEventListener('resize',sizeModal);
    dialog.querySelector('[data-email]').focus({preventScroll:true});
  }
  function cleanModal() {
    if (!modalOpen) return;
    modalOpen = false; document.body.classList.remove('modal-open'); scrim.hidden = true;
    dialog.classList.remove('modal-fallback');
    document.querySelector('.studio').inert = false; stage.inert = false;
    window.visualViewport?.removeEventListener('resize',sizeModal);
    window.visualViewport?.removeEventListener('scroll',sizeModal);
    window.removeEventListener('resize',sizeModal);
    dialog.querySelectorAll('form').forEach(form=>form.reset());
    dialog.innerHTML = '';
    const target = returnFocus; returnFocus = null;
    if (target && document.contains(target)) target.focus({preventScroll:true});
  }
  function closeModal() {
    if (!modalOpen) return;
    if (nativeDialog) dialog.close(); else dialog.removeAttribute('open');
    cleanModal();
  }
  function status(form, text) {
    const output = form.querySelector('[data-form-status]'); output.textContent = text; output.hidden = false;
  }
  document.addEventListener('click',event=>{
    const themeButton = event.target.closest('[data-theme-button]');
    if (themeButton) { closeModal(); current=themeButton.dataset.themeButton; render(); if(mode==='popup')openModal(themeButton); return; }
    const modeButton = event.target.closest('[data-mode]');
    if (modeButton) { closeModal(); mode=modeButton.dataset.mode; render(); if(mode==='popup')openModal(modeButton); return; }
    const opener = event.target.closest('[data-open-popup]'); if(opener){openModal(opener);return;}
    if (event.target.closest('[data-close-modal]')) {closeModal();return;}
    const toggle = event.target.closest('[data-password-toggle]');
    if(toggle){const input=toggle.closest('.input-wrap').querySelector('[data-password]');const show=input.type==='password';input.type=show?'text':'password';toggle.setAttribute('aria-pressed',String(show));toggle.setAttribute('aria-label',show?'Hide password':'Show password');return;}
    const info = event.target.closest('[data-info]');
    if(info){const form=info.closest('.access-panel').querySelector('form');status(form,info.dataset.info==='recovery'?'Design preview: password recovery is not connected.':'Design preview: account registration is not connected.');}
  });
  document.addEventListener('submit',event=>{
    if(!event.target.matches('[data-preview-form]'))return;
    event.preventDefault();const form=event.target;
    status(form,'Design preview only. No credentials were sent or saved.');
    form.reset(); form.querySelector('[data-password]').type='password';
    const toggle=form.querySelector('[data-password-toggle]');toggle.setAttribute('aria-label','Show password');toggle.setAttribute('aria-pressed','false');
  });
  document.querySelector('[role="tablist"]').addEventListener('keydown',event=>{
    if(!['ArrowRight','ArrowLeft','Home','End'].includes(event.key))return;
    event.preventDefault();let index=tabButtons.indexOf(event.target);
    if(index<0)return;
    index=event.key==='Home'?0:event.key==='End'?tabButtons.length-1:(index+(event.key==='ArrowRight'?1:-1)+tabButtons.length)%tabButtons.length;
    tabButtons[index].click();if(!modalOpen)tabButtons[index].focus();
  });
  document.addEventListener('keydown',event=>{
    if(!modalOpen)return;
    if(event.key==='Escape'){event.preventDefault();closeModal();return;}
    if(event.key!=='Tab')return;
    const controls=[...dialog.querySelectorAll('a[href],button:not([disabled]),input:not([disabled])')].filter(el=>!el.hidden);
    const first=controls[0],last=controls[controls.length-1];
    if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}
    else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
  });
  dialog.addEventListener('cancel',event=>{event.preventDefault();closeModal();});
  dialog.addEventListener('close',cleanModal);
  dialog.addEventListener('click',event=>{if(event.target!==dialog)return;const r=dialog.getBoundingClientRect();if(event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom)closeModal();});
  scrim.addEventListener('click',closeModal);
  render();
})();
