(()=>{'use strict';
let artSerial=0;
  const icons = {
    overview:'<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    box:'<path d="m3 7 9-4 9 4v10l-9 4-9-4Zm0 0 9 4 9-4M12 11v10M7.5 5l9 4"/>',
    heart:'<path d="m12 20-8-7.6a4.9 4.9 0 0 1 8-5.7 4.9 4.9 0 0 1 8 5.7Z"/>',
    download:'<path d="M12 3v12m-4-4 4 4 4-4M4 15v5h16v-5"/>',
    pin:'<path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/>',
    card:'<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
    person:'<circle cx="12" cy="7" r="4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>',
    shield:'<path d="m12 2 8 4v6c0 5-8 10-8 10S4 17 4 12V6Z"/><path d="m8 12 3 3 5-6"/>',
    lock:'<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>',
    arrow:'<path d="M4 12h16m-6-6 6 6-6 6"/>',
    back:'<path d="M20 12H4m6-6-6 6 6 6"/>',
    chevron:'<path d="m9 5 7 7-7 7"/>',
    close:'<path d="m6 6 12 12M6 18 18 6"/>',
    menu:'<path d="M4 6h16M4 12h16M4 18h16"/>',
    search:'<circle cx="10" cy="10" r="6"/><path d="m15 15 5 5"/>',
    logout:'<path d="M10 3H4v18h6m4-5 5-4-5-4M8 12h12"/>',
    edit:'<path d="m15 4 5 5M4 20l1-6L17 2l5 5L10 19ZM4 20l6-1"/>',
    file:'<path d="M5 2h9l5 5v15H5Zm9 0v6h5M8 12h8M8 16h8M8 19h4"/>',
    check:'<path d="m5 12 5 5L20 6"/>',
    mail:'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
    key:'<circle cx="8" cy="8" r="5"/><path d="m12 12 9 9m-4-4 3-3m-6 0 3-3"/>',
    screen:'<rect x="3" y="3" width="18" height="14" rx="2"/><path d="M8 21h8m-4-4v4"/>',
    cart:'<path d="M2 3h3l3 13h12l2-9H6M9 21h.01M19 21h.01"/>',
    fingerprint:'<path d="M4 11a8 8 0 0 1 16 0M7 17v-6a5 5 0 0 1 10 0v5c0 3-1 5-2 6M10 18v-7a2 2 0 0 1 4 0v5m-3 5 1-3M4 15v3l-1 3M19 15v4"/>'
  };
  const svg = (name, cls='') => `<svg class="ia-icon ${cls}" viewBox="0 0 24 24" aria-hidden="true">${icons[name] || icons.box}</svg>`;

const contours={"overview": "M100 16 173 48l-5 76c-4 43-30 75-68 103-38-28-64-60-68-103l-5-76Z", "security": "M100 16 173 48l-5 76c-4 43-30 75-68 103-38-28-64-60-68-103l-5-76Z", "orders": "M33 77 98 44 167 78v93l-68 35-66-35Z", "wishlist": "M100 191 38 129C3 94 21 45 61 49c17 1 30 9 39 23 9-14 22-22 39-23 40-4 58 45 23 80Z", "downloads": "M39 39h84l31 32v119H39Z", "addresses": "M100 186 49 105c-32-63 18-91 51-91s83 28 51 91Z", "payments": "M30 56h141a10 10 0 0 1 10 10v93a10 10 0 0 1-10 10H20a10 10 0 0 1-10-10V66a10 10 0 0 1 10-10Z", "details": "M38 42h121a11 11 0 0 1 11 11v120a11 11 0 0 1-11 11H38a11 11 0 0 1-11-11V53a11 11 0 0 1 11-11Z"};
  function heroArt(kind){
    const id='art-'+(++artSerial);
    const m=`url(#${id}-metal)`,f=`url(#${id}-face)`,c=`url(#${id}-cyan)`;
    const defs=`<defs><linearGradient id="${id}-metal" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#b1dce5"/><stop offset=".18" stop-color="#4e8b9d"/><stop offset=".5" stop-color="#1a4056"/><stop offset=".78" stop-color="#497b90"/><stop offset="1" stop-color="#82bccb"/></linearGradient><linearGradient id="${id}-face" x1="0" y1="0" x2=".7" y2="1"><stop stop-color="#29566a"/><stop offset=".48" stop-color="#102e43"/><stop offset="1" stop-color="#091923"/></linearGradient><linearGradient id="${id}-cyan" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#bafffa"/><stop offset=".4" stop-color="#6edee7"/><stop offset="1" stop-color="#2b769b"/></linearGradient></defs>`;
    let glyph='';
    if(kind==='overview'||kind==='security')glyph=`<path d="M100 16 173 48l-5 76c-4 43-30 75-68 103-38-28-64-60-68-103l-5-76Z" fill="${m}" stroke="#7cbdce"/><path d="M100 29 162 57l-5 66c-3 36-25 66-57 91-32-25-54-55-57-91l-5-66Z" fill="${f}" stroke="#518da3"/><path d="m100 42 50 22-4 57c-3 30-19 57-46 79-27-22-43-49-46-79l-4-57Z" fill="none" stroke="#427e95" stroke-width=".7"/><path d="M100 18v13M34 57l12 6m120-6-12 6M47 136l12-4m94 4-12-4m-41 68v15" stroke="#a3d5df"/><path d="M66 89h10l10 10v15m48-25h-10l-10 10v15M66 143h10l8 8m50-8h-10l-8 8" fill="none" stroke="#377991" stroke-width=".7"/>${kind==='security'?`<path d="M78 110V94a22 22 0 0 1 44 0v16" stroke="#80c7d8" fill="none" stroke-width="7"/><rect x="67" y="108" width="66" height="53" rx="7" fill="${c}" stroke="#afe6ee"/><circle cx="100" cy="128" r="5" fill="#173d54"/><path d="M100 132v12" stroke="#173d54" stroke-width="4"/>`:`<circle cx="100" cy="101" r="19" fill="${c}" stroke="#a4e8ed"/><path d="M67 159c0-29 66-29 66 0v4H67Z" fill="${c}" stroke="#a4e8ed"/><path d="M75 163v-8m50 8v-8M91 144l9 8 9-8" fill="none" stroke="#29627a"/>`}`;
    if(kind==='orders')glyph=`<path d="m33 77 65-33 69 34v93l-68 35-66-35Z" fill="${f}" stroke="#78b1c3"/><path d="m33 77 65 33 69-32-69-34Z" fill="${m}" stroke="#90becd"/><path d="m98 110 1 96 68-35V78Z" fill="#15384d" stroke="#5f94ab"/><path d="m67 60 68 34v34l-22 10V105L47 71Z" fill="${c}" stroke="#89cbd8"/><path d="m47 147 30 15m-30-6 20 10M116 177l31-15m-31 21 31-15" stroke="#60b7c9"/><path d="m43 171 45 23m66-27v-74M33 77v94" stroke="#a8dae4" stroke-opacity=".5"/>`;
    if(kind==='wishlist')glyph=`<path d="M100 191 38 129C3 94 21 45 61 49c17 1 30 9 39 23 9-14 22-22 39-23 40-4 58 45 23 80Z" fill="${m}" stroke="#98e0e6"/><path d="M100 177 46 122C19 95 32 58 62 61c16 1 28 10 38 26 10-16 22-25 38-26 30-3 43 34 16 61Z" fill="${f}" stroke="#60b4ca"/><path d="M100 87v90l54-55c27-27 14-64-16-61-16 1-28 10-38 26Z" fill="#28536b" opacity=".5"/><path d="M45 89c0-12 11-20 23-16m-20 51 52 51m20-101c8-8 15-12 24-9" fill="none" stroke="${c}" stroke-width="2"/><path d="m55 112 26 26m38-33 17-17" stroke="#79cfdd" stroke-opacity=".35"/>`;
    if(kind==='downloads')glyph=`<path d="m45 49 88-9 30 28v128l-103 9-15-14Z" fill="#17384a" stroke="#4f8a9f"/><path d="M39 39h84l31 32v119H39Z" fill="${m}" stroke="#8dbccc"/><path d="M49 50h69l25 25v103H49Z" fill="${f}" stroke="#3a718a"/><path d="M121 40v35h32Z" fill="${c}" stroke="#91d8e0"/><path d="M95 89v45m-18-16 18 18 19-18m-44 29v10h49v-10" fill="none" stroke="${c}" stroke-width="5"/><path d="M60 67h32m-32 9h23M60 169h58" stroke="#66a0b8" stroke-width="1"/>`;
    if(kind==='addresses')glyph=`<ellipse cx="100" cy="191" rx="75" ry="24" fill="${f}" stroke="#3f7a8e"/><ellipse cx="100" cy="187" rx="58" ry="15" fill="#193c50" stroke="#4a91a7"/><ellipse cx="100" cy="187" rx="39" ry="8" fill="none" stroke="#6bd5e0"/><path d="M100 186 49 105c-32-63 18-91 51-91s83 28 51 91Z" fill="${m}" stroke="#9ed1db"/><path d="m100 166-42-67c-24-49 14-74 42-74s66 25 42 74Z" fill="${f}" stroke="#559bb2"/><circle cx="100" cy="74" r="25" fill="${c}" stroke="#a4e7ec"/><circle cx="100" cy="74" r="16" fill="#153b52" stroke="#6fbdcf"/><path d="M100 155v-29m-39-55c0-18 18-35 39-35" fill="none" stroke="#91d6e3" stroke-opacity=".5"/>`;
    if(kind==='payments')glyph=`<g transform="rotate(-13 100 120)"><rect x="17" y="67" width="171" height="113" rx="10" fill="#102638" stroke="#50849c"/><rect x="10" y="56" width="171" height="113" rx="10" fill="${m}" stroke="#98c7d3"/><rect x="18" y="64" width="155" height="97" rx="6" fill="${f}" stroke="#4e839d"/><rect x="31" y="85" width="32" height="24" rx="4" fill="${c}" stroke="#b5edf0"/><path d="M42 85v24m10-24v24m-21-12h32" stroke="#2c6f8b"/><path d="M31 131h24m9 0h24m9 0h24m9 0h24M31 148h41m63-55 12 4 8-4" stroke="#83bfce" stroke-width="2"/><path d="M137 81a17 17 0 0 1 0 27m6-33a25 25 0 0 1 0 39" fill="none" stroke="#61c4d6" stroke-width="1.3"/></g>`;
    if(kind==='details')glyph=`<path d="m35 46 132 10 6 141-136-5Z" fill="#102d3f" stroke="#4d8199"/><rect x="27" y="42" width="143" height="142" rx="11" fill="${m}" stroke="#a4d0d8"/><rect x="35" y="50" width="127" height="126" rx="6" fill="${f}" stroke="#42738e"/><circle cx="74" cy="91" r="19" fill="${c}"/><path d="M46 139c0-29 55-29 55 0v6H46Z" fill="${c}"/><path d="M116 80h31m-31 13h21m-31 28h41m-41 10h31m-31 10h21M46 161h93" stroke="#78b6c8" stroke-width="2"/><path d="M83 38v17m10-17v17m10-17v17m10-17v17" stroke="#0b1d29" stroke-width="4"/>`;
    const outline = contours[kind] || contours.overview;
    const waves=[0,1,2].map(i=>`<path class="art-shape-wave wave-${i}" d="${outline}"/>`).join('');
    const trail=`<path class="art-edge trail-soft" d="${outline}" pathLength="100"/><path class="art-edge trail-tail" d="${outline}" pathLength="100"/><path class="art-edge trail-head" d="${outline}" pathLength="100"/>`;
    const flash=`<defs><clipPath id="${id}-clip"><path d="${outline}"/></clipPath><linearGradient id="${id}-flash"><stop stop-color="#d8ffff" stop-opacity="0"/><stop offset=".6" stop-color="#d8ffff" stop-opacity=".02"/><stop offset=".93" stop-color="#eaffff" stop-opacity=".35"/><stop offset="1" stop-color="#eaffff" stop-opacity="0"/></linearGradient></defs><g clip-path="url(#${id}-clip)"><rect class="art-face-flash" x="-100" y="0" width="82" height="250" fill="url(#${id}-flash)"/></g>`;
    return `<div class="hero-art" data-art-kind="${kind}" aria-hidden="true"><div class="art-grid"></div><div class="core-art"><svg viewBox="0 0 200 240">${defs}<g class="art-shape-waves">${waves}</g>${glyph}${kind==='payments'?`<g transform="rotate(-13 100 120)">${flash}${trail}</g>`:flash+trail}</svg></div><i class="art-reticle"></i><i class="art-reticle r"></i></div>`;
  }

window.RGAccountArtwork={icon:svg,hero:heroArt,mount(root=document){root.querySelectorAll('[data-rgac-art]').forEach(el=>{el.innerHTML=heroArt(el.dataset.rgacArt);el.removeAttribute('data-rgac-art');});root.querySelectorAll('[data-rgac-icon]').forEach(el=>{el.innerHTML=svg(el.dataset.rgacIcon);el.removeAttribute('data-rgac-icon');});}};
window.RGAccountArtwork.mount();
})();
