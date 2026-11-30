(() => {
  'use strict';
  const LOGO = __LOGO_URI__;
  const GOOGLE = __GOOGLE_URI__;
  const $ = (selector, root = document) => root.querySelector(selector);
  const stage = $('#app-stage'), viewport = $('#viewport'), dialog = $('#access-popup');
  const shade = $('#fallback-shade'), studio = $('.studio'), note = $('.preview-note');
  const media = window.matchMedia ? window.matchMedia('(max-width: 760px)') : {matches:window.innerWidth <= 760};
  let mode = document.body.dataset.initialMode === 'popup' ? 'popup' : 'page';
  let size = document.body.dataset.initialSize === 'fit' ? 'fit' : 'phone';
  let modalOpen = false, nativeDialog = false, returnFocus = null, lastSize = '';
  let previousOverflow = '', previousPadding = '';
  const icons = {
    arrow:'<path d="M5 12h14m-5-5 5 5-5 5"/>',
    lock:'<rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>',
    mail:'<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/>',
    eye:'<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
    close:'<path d="m6 6 12 12M6 18 18 6"/>',
    heart:'<path d="M12 20 4.2 12.5A4.8 4.8 0 0 1 12 6.8a4.8 4.8 0 0 1 7.8 5.7Z"/>',
    box:'<path d="m3 7 9-4 9 4v10l-9 4-9-4Zm0 0 9 4 9-4M12 11v10M7.5 5l9 4"/>',
    person:'<circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>'
  };
  const svg = (name, cls='') => `<svg class="${cls}" viewBox="0 0 24 24" aria-hidden="true">${icons[name]}</svg>`;
  const brand = () => `<a class="brand" href="https://rg-redline.com/" target="_blank" rel="noopener" aria-label="Roun Groun REDLINE website"><img src="${LOGO}" alt="Weighted roun groun logo" width="175" height="33"><span>REDLINE</span></a>`;
  const services = () => `<div class="hero-services" aria-label="Your REDLINE account"><span class="service">${svg('heart')}Saved lists</span><span class="service">${svg('box')}Your orders</span><span class="service">${svg('person')}Your details</span></div>`;
  function engine() {
    return `<div class="engine" aria-hidden="true"><div class="engine-rig"><div class="engine-grid"></div><svg class="trace-map" viewBox="0 0 480 320"><path d="M0 74H94L144 124H188M480 74H386L336 124H292M0 246H94L144 196H188M480 246H386L336 196H292"/><path class="secondary" d="M0 38h114l58 58h26M480 38H366l-58 58h-26M0 282h114l58-58h26M480 282H366l-58-58h-26M144 0v36l39 39m153-75v36l-39 39M144 320v-36l39-39m153 75v-36l-39-39M0 160h111m369 0H369"/><path class="hot" d="M188 124h15m89 0h-15m-89 72h15m89 0h-15"/><g class="contact"><circle cx="94" cy="74" r="2.5"/><circle cx="386" cy="74" r="2.5"/><circle cx="94" cy="246" r="2.5"/><circle cx="386" cy="246" r="2.5"/><circle cx="111" cy="160" r="2"/><circle cx="369" cy="160" r="2"/></g></svg><div class="armature"></div><div class="index-ring"></div><div class="armature inner"></div><div class="core-halo"></div><div class="core-mount"><div class="core-icon">${svg('lock')}</div></div><i class="route nw"></i><i class="route ne"></i><i class="route sw"></i><i class="route se"></i><span class="engine-label">IDENTITY / ACCESS</span><span class="engine-label right">ION / 02</span><i class="engine-pin"></i><i class="engine-pin p2"></i><span class="engine-badge">PERSONAL ACCESS / REDLINE</span></div></div>`;
  }
  function form(where) {
    const p = 'ion-' + where;
    return `<section class="access-card" aria-labelledby="${p}-title"><i class="edge-light" aria-hidden="true"></i><i class="edge-light bottom" aria-hidden="true"></i><div class="card-content"><div class="card-heading"><div><div class="card-kicker"><span>PERSONAL ACCESS</span><span class="kicker-signal" aria-hidden="true"><i></i><i></i><i></i></span></div><h2 class="card-title" id="${p}-title">Access REDLINE.</h2><p class="card-subtitle">Your account. Your next move.</p></div>${where === 'popup' ? `<div class="card-mini-engine">${engine()}</div>` : ''}</div><div class="identity-slot"><div class="slot-label"><span>IDENTITY GATEWAY</span><span>01 / SOCIAL</span></div><i class="identity-corner a" aria-hidden="true"></i><i class="identity-corner b" aria-hidden="true"></i><button type="button" class="google-button" data-info="google"><span class="google-mark"><img src="${GOOGLE}" alt="" width="18" height="18"></span><span>Continue with Google</span></button></div><div class="or-divider">OR CONTINUE WITH EMAIL</div><form class="credential-form" data-preview-form autocomplete="off" action="about:blank" method="post"><label class="field" for="${p}-email"><span class="field-label">Email address</span><span class="input-shell">${svg('mail','field-icon')}<input type="email" id="${p}-email" data-email placeholder="you@example.com" required autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="email"></span></label><label class="field" for="${p}-password"><span class="field-label">Password</span><span class="input-shell">${svg('lock','field-icon')}<input type="password" id="${p}-password" data-password placeholder="Enter your password" required autocomplete="off"><button type="button" class="reveal" data-reveal aria-label="Show password" aria-pressed="false">${svg('eye')}</button></span></label><div class="options"><label class="remember"><input type="checkbox">Keep me signed in</label><button type="button" class="text-action" data-info="recovery">Forgot password?</button></div><button type="submit" class="primary">Sign in ${svg('arrow')}</button><p class="status" data-status role="status" aria-live="polite" hidden></p></form><div class="card-register"><span>New to REDLINE?</span><button type="button" class="text-action" data-info="register">Create account <span aria-hidden="true">↗</span></button></div><div class="card-footer"><span>${svg('lock')}RG ACCESS</span><b>ION / 02</b></div></div></section>`;
  }
  const header = () => `<header class="app-head">${brand()}<span class="head-note"><i aria-hidden="true"></i>RG / ACCESS</span></header>`;
  const footer = () => `<footer class="app-foot"><span class="foot-accent">RG REDLINE · CEPA GROUP</span><span>PREPARATION STARTS HERE</span></footer>`;
  const page = () => `<div class="login-grid"><section class="hero" aria-label="Your REDLINE account"><div class="hero-copy"><p class="eyebrow">BUILT AROUND YOU</p><h1><span class="desktop-copy">Your next move.<br><span>One access point.</span></span><span class="mobile-copy">Your next<br><span>move.</span></span></h1><p class="description"><span class="desktop-copy">Equipment. Orders. Saved lists.<br>Everything you choose to keep moving.</span><span class="mobile-copy">Your equipment.<br>Your orders. Your plans.</span></p></div><div class="hero-engine">${engine()}</div>${services()}</section>${form('page')}</div>`;
  const launch = () => `<div class="launch-layout"><section class="launch-copy"><div class="eyebrow">YOUR REDLINE ACCOUNT</div><h1>Stay prepared.<br><span>Keep it within reach.</span></h1><p>Access your orders, keep your saved equipment close and make your next move.</p><button type="button" class="launch-button" data-open>Open access popup <span aria-hidden="true">↗</span></button></section><div class="launch-module"><div class="module-tag">RG / PERSONAL ACCESS</div>${engine()}${services()}</div></div>`;
  function updatePhone() {
    document.body.dataset.phone = String(size === 'phone' || media.matches);
    viewport.dataset.size = size;
    if (modalOpen) sizeModal();
  }
  function render() {
    stage.innerHTML = header() + (mode === 'page' ? page() : launch()) + footer();
    document.querySelectorAll('[data-mode]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.mode === mode)));
    document.querySelectorAll('[data-size-button]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.sizeButton === size)));
    updatePhone();
  }
  function sizeModal() {
    if (!modalOpen) return;
    const vv = window.visualViewport;
    const height = Math.round(vv ? vv.height : window.innerHeight);
    const top = Math.round((vv ? vv.offsetTop : 0) + height / 2);
    const key = height + ':' + top;
    if (key === lastSize) return;
    lastSize = key;
    dialog.style.maxHeight = Math.max(120, height - 24) + 'px';
    dialog.style.top = top + 'px';
  }
  function openModal(trigger) {
    if (modalOpen) return;
    returnFocus = trigger && document.contains(trigger) ? trigger : $('[data-mode="popup"]');
    dialog.innerHTML = `<header class="popup-head">${brand()}<button type="button" class="close-popup" data-close aria-label="Close access popup" autofocus>${svg('close')}</button></header><div class="popup-layout"><aside class="popup-aside" aria-hidden="true"><div class="eyebrow">ACCESS / ION–02</div><h2>One identity.<br><span>Your REDLINE.</span></h2><p>The equipment you save.<br>The orders you place.<br>Everything in your account.</p>${engine()}<span class="aside-bottom"><i></i>BUILT AROUND YOU</span></aside>${form('popup')}</div>`;
    dialog.setAttribute('aria-labelledby','ion-popup-title');
    modalOpen = true; lastSize = '';
    // Reserve an existing desktop scrollbar so opening the popup cannot shift the page.
    previousOverflow = document.body.style.overflow;
    previousPadding = document.body.style.paddingRight;
    const scrollbar = document.documentElement.clientWidth > 0 ? Math.max(0,window.innerWidth - document.documentElement.clientWidth) : 0;
    if (scrollbar) document.body.style.paddingRight = (parseFloat(getComputedStyle(document.body).paddingRight) + scrollbar) + 'px';
    document.body.style.overflow = 'hidden';
    nativeDialog = typeof dialog.showModal === 'function';
    if (nativeDialog) dialog.showModal();
    else {dialog.setAttribute('open','');dialog.classList.add('fallback');shade.hidden=false;studio.inert=true;viewport.inert=true;note.inert=true;}
    sizeModal();
    window.visualViewport?.addEventListener('resize',sizeModal);
    window.visualViewport?.addEventListener('scroll',sizeModal);
    window.addEventListener('resize',sizeModal);
    // Keep the keyboard closed on entry so the complete mobile design is visible.
    $('[data-close]',dialog).focus({preventScroll:true});
  }
  function cleanModal() {
    if (!modalOpen) return;
    modalOpen = false;
    document.body.style.overflow = previousOverflow;
    document.body.style.paddingRight = previousPadding;
    shade.hidden = true; dialog.classList.remove('fallback');
    studio.inert = false; viewport.inert = false; note.inert = false;
    window.visualViewport?.removeEventListener('resize',sizeModal);
    window.visualViewport?.removeEventListener('scroll',sizeModal);
    window.removeEventListener('resize',sizeModal);
    dialog.querySelectorAll('form').forEach(f => f.reset());
    dialog.innerHTML = '';
    const target = returnFocus; returnFocus = null;
    if (target && document.contains(target)) target.focus({preventScroll:true});
  }
  function closeModal() {
    if (!modalOpen) return;
    if (nativeDialog) dialog.close(); else dialog.removeAttribute('open');
    cleanModal();
  }
  function status(card,text) {
    const output = $('[data-status]',card);
    output.textContent = text; output.hidden = false;
    if (modalOpen) output.scrollIntoView?.({block:'nearest',behavior:'smooth'});
  }
  document.addEventListener('click',event => {
    const button = event.target.closest('button'); if (!button) return;
    if (button.dataset.mode) {closeModal();mode=button.dataset.mode;render();if(mode==='popup')openModal(button);return;}
    if (button.dataset.sizeButton) {size=button.dataset.sizeButton;updatePhone();document.querySelectorAll('[data-size-button]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.sizeButton===size)));return;}
    if (button.hasAttribute('data-open')) {openModal(button);return;}
    if (button.hasAttribute('data-close')) {closeModal();return;}
    if (button.hasAttribute('data-reveal')) {
      const field = $('[data-password]',button.closest('.input-shell')), show = field.type === 'password';
      field.type = show ? 'text' : 'password';button.setAttribute('aria-pressed',String(show));button.setAttribute('aria-label',show?'Hide password':'Show password');return;
    }
    if (button.dataset.info) {
      const messages = {google:'Google sign-in placement preview. Account connection comes with implementation.',recovery:'Password recovery is a layout preview. No reset email will be sent.',register:'Account creation is a layout preview. Registration comes with implementation.'};
      status(button.closest('.access-card'),messages[button.dataset.info]);
    }
  });
  document.addEventListener('submit',event => {
    if (!event.target.matches('[data-preview-form]')) return;
    event.preventDefault();const f=event.target;f.reset();$('[data-password]',f).type='password';
    const reveal=$('[data-reveal]',f);reveal.setAttribute('aria-pressed','false');reveal.setAttribute('aria-label','Show password');
    status(f.closest('.access-card'),'Design preview only. No credentials were sent or saved.');
  });
  document.addEventListener('keydown',event => {
    if (!modalOpen) return;
    if (event.key === 'Escape') {event.preventDefault();closeModal();return;}
    if (event.key !== 'Tab') return;
    const controls=[...dialog.querySelectorAll('a[href],button:not([disabled]),input:not([disabled])')].filter(el=>!el.hidden);
    const first=controls[0],last=controls[controls.length-1];
    if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}
    else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
  });
  dialog.addEventListener('cancel',event=>{event.preventDefault();closeModal();});
  dialog.addEventListener('close',()=>{if(!dialog.open)cleanModal();});
  dialog.addEventListener('click',event=>{if(event.target!==dialog)return;const r=dialog.getBoundingClientRect();if(event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom)closeModal();});
  shade.addEventListener('click',closeModal);
  if (media.addEventListener) media.addEventListener('change',updatePhone);
  else media.addListener?.(updatePhone);
  render();
  if(mode==='popup')openModal($('[data-mode="popup"]'));
})();
