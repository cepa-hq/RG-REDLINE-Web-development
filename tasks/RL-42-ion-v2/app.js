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
    fingerprint:'<path d="M5 11a7 7 0 0 1 14 0m-11 5v-5a4 4 0 0 1 8 0v5m-5-2v-3a1 1 0 0 1 2 0v5c0 3-1 5-2 6M5 14v2c0 2-.5 4-1 5m12-2c.4-1.2.7-2.5.7-4M8 19l-1 3"/>',
    key:'<circle cx="8" cy="9" r="4"/><path d="m11 12 9 9m-4-4 3-3m-6 0 3-3"/>',
    settings:'<path d="m9 3 .7-2h4.6l.7 2 2 .9 2-.5 2.3 4-1.5 1.5v2.3l1.5 1.5-2.3 4-2-.5-2 .9-.7 2H9.7l-.7-2-2-.9-2 .5-2.3-4 1.5-1.5V9.4L2.7 7.9 5 4l2 .5Z" transform="translate(0 1)"/><circle cx="12" cy="12" r="3"/>',
    check:'<path d="M12 2 4 5v7c0 5 8 10 8 10s8-5 8-10V5Zm-4 9 3 3 5-6"/>',
    person:'<circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>'
  };
  const svg = (name, cls='') => `<svg class="${cls}" viewBox="0 0 24 24" aria-hidden="true">${icons[name]}</svg>`;
  const brand = () => `<a class="brand" href="https://rg-redline.com/" target="_blank" rel="noopener" aria-label="Roun Groun REDLINE website"><img src="${LOGO}" alt="Weighted roun groun logo" width="175" height="33"><span>REDLINE</span></a>`;
  let artId = 0;
  function engine() {
    const id = 'ion-shield-' + (++artId);
    const node = (cls, icon) => `<span class="shield-node ${cls}"><i></i>${svg(icon)}</span>`;
    return `<div class="engine shield-engine" aria-hidden="true"><div class="engine-rig shield-rig"><div class="circuit-plane"></div><svg class="shield-traces" viewBox="0 0 600 344"><g class="wires"><path d="M62 90H172L208 126H245M538 90H428L392 126H355M67 236H175L210 201H245M535 236H425L390 201H355M176 47H218L254 83V104M425 47H382L346 83V104M187 295H226L262 259V239M413 295H374L338 259V239"/></g><g class="faint-wires"><path d="M0 57h85l23 23m492-23h-85l-23 23M0 159h133l33-33h44m390 33H467l-33-33h-44M0 203h108l25-25h92m375 25H492l-25-25h-92M0 280h107l24-24m469 24H493l-24-24M0 117h107l32 32h62m399-32H493l-32 32h-62M120 0v17h98l36 36m226-53v17h-98l-36 36M120 344v-17h98l36-36m226 53v-17h-98l-36-36M0 312h60l20-20h51m469 20h-60l-20-20h-51"/></g><g class="contact-pads"><circle cx="172" cy="90" r="2.5"/><circle cx="428" cy="90" r="2.5"/><circle cx="175" cy="236" r="2.5"/><circle cx="425" cy="236" r="2.5"/><circle cx="133" cy="159" r="2"/><circle cx="467" cy="159" r="2"/><circle cx="107" cy="117" r="2"/><circle cx="493" cy="117" r="2"/><circle cx="108" cy="203" r="2"/><circle cx="492" cy="203" r="2"/></g></svg><i class="shield-current nw"></i><i class="shield-current ne"></i><i class="shield-current sw"></i><i class="shield-current se"></i><div class="shield-aura"></div><div class="shield-mount"><div class="shield-body"><svg class="shield-metal" viewBox="0 0 200 250"><defs><linearGradient id="${id}-rim" x1="25" y1="25" x2="175" y2="225" gradientUnits="userSpaceOnUse"><stop stop-color="#142c3d"/><stop offset=".22" stop-color="#85cfdb"/><stop offset=".4" stop-color="#294d62"/><stop offset=".7" stop-color="#0c1d2c"/><stop offset="1" stop-color="#73bfce"/></linearGradient><linearGradient id="${id}-face" x1="35" y1="45" x2="155" y2="219" gradientUnits="userSpaceOnUse"><stop stop-color="#1b4960"/><stop offset=".48" stop-color="#102f43"/><stop offset="1" stop-color="#0b1a28"/></linearGradient><linearGradient id="${id}-bevel" x1="30" y1="45" x2="174" y2="214" gradientUnits="userSpaceOnUse"><stop stop-color="#8fe2e9"/><stop offset=".36" stop-color="#4b8da5"/><stop offset=".68" stop-color="#1c4359"/><stop offset="1" stop-color="#63b7cb"/></linearGradient></defs><path d="M100 8C126 29 148 42 184 47L180 121C175 170 145 208 100 240C55 208 25 170 20 121L16 47C52 42 78 29 100 8Z" fill="url(#${id}-rim)" stroke="#5599b0" stroke-width="1.2"/><path d="M100 21C125 41 146 51 173 56L169 119C165 160 140 196 100 226C60 196 35 160 31 119L27 56C54 51 77 40 100 21Z" fill="url(#${id}-face)" stroke="url(#${id}-bevel)" stroke-width="2"/><path d="M100 34C122 51 141 59 161 64L158 116C154 153 134 184 100 211C66 184 46 153 42 116L39 64C62 59 79 50 100 34Z" fill="none" stroke="#63bbcf" stroke-opacity=".3" stroke-width=".75"/><path d="m22 53 10 7m146-7-10 7M100 13v13m0 193v13M31 135l12-3m126 3-12-3M47 172l10-6m96 6-10-6M72 205l8-10m48 10-8-10" stroke="#8cd9e5" stroke-opacity=".6" stroke-width="1"/><g fill="#75c4d6" opacity=".22"><circle cx="65" cy="75" r="1.5"/><circle cx="83" cy="66" r="1.5"/><circle cx="101" cy="57" r="1.5"/><circle cx="119" cy="66" r="1.5"/><circle cx="137" cy="75" r="1.5"/><circle cx="56" cy="93" r="1.5"/><circle cx="144" cy="93" r="1.5"/><circle cx="55" cy="112" r="1.5"/><circle cx="145" cy="112" r="1.5"/><circle cx="59" cy="132" r="1.5"/><circle cx="141" cy="132" r="1.5"/><circle cx="66" cy="151" r="1.5"/><circle cx="134" cy="151" r="1.5"/><circle cx="78" cy="173" r="1.5"/><circle cx="100" cy="185" r="1.5"/><circle cx="122" cy="173" r="1.5"/></g><path d="M39 65c23-5 40-14 61-31v177C66 184 46 153 42 116Z" fill="#a1e4ec" fill-opacity=".025"/></svg><svg class="shield-lustre" viewBox="0 0 200 250"><path d="M100 21C125 41 146 51 173 56L169 119C165 160 140 196 100 226C60 196 35 160 31 119L27 56C54 51 77 40 100 21Z" fill="#53c3d5" fill-opacity=".07" stroke="#a4edf1" stroke-width="1.2"/></svg><div class="shield-lock"><svg viewBox="0 0 64 80"><path d="M17 31V20a15 15 0 0 1 30 0v11" stroke="#8bdce6" stroke-width="3.5"/><rect x="8" y="31" width="48" height="40" rx="7" fill="#73cedb" stroke="#a1e7ec" stroke-width="1"/><circle cx="32" cy="46" r="4" fill="#102f43" stroke="none"/><path d="M32 49v8" stroke="#102f43" stroke-width="3.5"/></svg></div><span class="shield-slit"></span></div></div>${node('n-orders','box')}${node('n-account','person')}${node('n-wishlist','heart')}${node('n-fingerprint','fingerprint')}${node('n-key','key')}${node('n-settings','settings')}${node('n-mail','mail')}${node('n-check','check')}<span class="circuit-dots dots-l"></span><span class="circuit-dots dots-r"></span></div></div>`;
  }
  function form(where) {
    const p = 'ion-' + where, title = where === 'page' ? 'h1' : 'h2';
    return `<section class="access-card" aria-labelledby="${p}-title"><i class="edge-light" aria-hidden="true"></i><i class="edge-light bottom" aria-hidden="true"></i><div class="card-content"><div class="card-heading"><div><div class="card-kicker"><span>AUTHENTICATION</span><span class="kicker-signal" aria-hidden="true"><i></i><i></i><i></i></span></div><${title} class="card-title" id="${p}-title">Access REDLINE.</${title}></div>${where === 'popup' ? `<div class="card-mini-engine">${engine()}</div>` : ''}</div><form class="credential-form" data-preview-form autocomplete="off" action="about:blank" method="post"><label class="field" for="${p}-email"><span class="field-label">Email address</span><span class="input-shell">${svg('mail','field-icon')}<input type="email" id="${p}-email" data-email placeholder="name@example.com" required autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="email"></span></label><label class="field" for="${p}-password"><span class="field-label">Password</span><span class="input-shell">${svg('lock','field-icon')}<input type="password" id="${p}-password" data-password placeholder="Enter password" required autocomplete="off"><button type="button" class="reveal" data-reveal aria-label="Show password" aria-pressed="false">${svg('eye')}</button></span></label><div class="options"><label class="remember"><input type="checkbox">Remember me</label><button type="button" class="text-action" data-info="recovery">Forgot password?</button></div><button type="submit" class="primary">Sign in ${svg('arrow')}</button><p class="status" data-status role="status" aria-live="polite" hidden></p></form><div class="or-divider">OR</div><div class="identity-slot"><button type="button" class="google-button" data-info="google"><span class="google-mark"><img src="${GOOGLE}" alt="" width="20" height="20"></span><span>Log in with Google</span><span class="provider-arrow" aria-hidden="true">${svg('arrow')}</span></button></div><div class="card-register"><button type="button" class="text-action" data-info="register">Create account <span aria-hidden="true">↗</span></button></div><div class="card-footer"><span>${svg('lock')}RG ACCESS</span><b>ION / 03</b></div></div></section>`;
  }
  const header = () => `<header class="app-head">${brand()}<span class="head-note"><i aria-hidden="true"></i>RG / ACCESS</span></header>`;
  const footer = () => `<footer class="app-foot"><span class="foot-accent">RG REDLINE · CEPA GROUP</span><span>ION / 03</span></footer>`;
  const page = () => `<div class="login-grid"><div class="hero" aria-hidden="true"><div class="hero-engine">${engine()}</div></div>${form('page')}</div>`;
  const launch = () => `<div class="launch-layout"><section class="launch-copy"><h1>Access REDLINE.</h1><button type="button" class="launch-button" data-open>Open login popup <span aria-hidden="true">↗</span></button></section><div class="launch-module">${engine()}</div></div>`;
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
    dialog.innerHTML = `<header class="popup-head">${brand()}<button type="button" class="close-popup" data-close aria-label="Close access popup" autofocus>${svg('close')}</button></header><div class="popup-layout"><aside class="popup-aside" aria-hidden="true"><div class="eyebrow">AUTHENTICATION</div>${engine()}<span class="aside-bottom"><i></i>RG / ACCESS</span></aside>${form('popup')}</div>`;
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
