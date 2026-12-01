(() => {
  'use strict';
  const root=document.getElementById('ion-account'), cfg=window.RGAccountConfig;
  if(!root||!cfg)return;
  const dialog=root.querySelector('#account-dialog'), menu=root.querySelector('#menu-dialog'), content=root.querySelector('#dialog-content'), toast=root.querySelector('#account-toast');
  const art=window.RGAccountArtwork, icon=name=>art?.icon(name)||'';
  let trigger, toastTimer, undoId=0, movedPanel=null;
  const passwordPanel=root.querySelector('[data-rgac-password-panel]');
  const dialogReady=!!dialog?.showModal;
  if(dialogReady&&passwordPanel)passwordPanel.hidden=true;
  const text=(tag,cls,value)=>{const el=document.createElement(tag);if(cls)el.className=cls;if(value!==undefined)el.textContent=value;return el;};
  function notify(message,id=0){clearTimeout(toastTimer);toast.replaceChildren(text('span','',message));undoId=id;if(id){const b=text('button','','Undo');b.type='button';b.dataset.rgacAction='wishlist-undo';toast.append(b);}toast.classList.add('visible');toastTimer=setTimeout(()=>{toast.classList.remove('visible');undoId=0;},id?20000:6500);}
  function safeURL(value,own=false){try{const u=new URL(value,location.href);return ['https:','http:'].includes(u.protocol)&&(!own||u.origin===location.origin)?u.href:'';}catch(_){return '';}}
  function resetMovedPanel(){if(movedPanel){movedPanel.hidden=true;movedPanel.querySelectorAll('input[type=password]').forEach(i=>i.value='');movedPanel._home.append(movedPanel);movedPanel=null;}}
  function closeDialog(){if(dialog.open)dialog.close();}
  function clearAddressSelects(){const $=window.jQuery;if(!$?.fn?.selectWoo)return;$(document.body).off('country_to_state_changed.rgacAddress');$(content).find('select').each(function(){if($(this).data('select2'))$(this).selectWoo('destroy');});}
  function enhanceAddress(box){const $=window.jQuery;if(!$?.fn?.selectWoo)return;$(box).find('select.country_select,select.state_select').each(function(){const field=$(this),current=field.data('select2'),options={...(current?.options?.options||{}),width:'100%',dropdownParent:$(dialog)};if(current)field.selectWoo('destroy');field.selectWoo(options);});}
  function openDialog(title,description){if(!dialogReady)return false;if(menu.open)menu.close();clearAddressSelects();resetMovedPanel();trigger=document.activeElement;content.replaceChildren();const h=text('h2','',title);h.id='dialog-title';content.append(h);if(description)content.append(text('p','dialog-description',description));dialog.showModal();return true;}
  dialog.addEventListener('close',()=>{clearAddressSelects();resetMovedPanel();content.querySelectorAll('input[type=password]').forEach(i=>i.value='');if(trigger?.isConnected)trigger.focus({preventScroll:true});});
  [dialog,menu].forEach(d=>d.addEventListener('click',e=>{if(e.target!==d)return;const b=d.getBoundingClientRect();if(e.clientX<b.left||e.clientX>b.right||e.clientY<b.top||e.clientY>b.bottom)d.close();}));
  function confirmLink(title,message,href,label){if(!openDialog(title,message)){location.assign(href);return;}const row=text('div','dialog-actions');const cancel=text('button','ia-button quiet','Cancel');cancel.type='button';cancel.dataset.rgacAction='close-dialog';const link=text('a','ia-button primary',label);link.href=href;link.insertAdjacentHTML('beforeend',icon('arrow'));row.append(cancel,link);content.append(row);}
  root.addEventListener('click',async e=>{
    const action=e.target.closest('[data-rgac-action]')?.dataset.rgacAction;
    if(action==='menu'&&menu?.showModal){menu.showModal();return;}
    if(action==='close-menu'){menu.close();return;}
    if(action==='close-dialog'){closeDialog();return;}
    if(action==='print'){window.print();return;}
    const signout=e.target.closest('[data-rgac-signout]');if(signout&&dialogReady){e.preventDefault();confirmLink('Sign out.','End access to this account on the current browser.',safeURL(signout.href,true),'Sign out');return;}
    const payment=e.target.closest('[data-rgac-delete-method]');if(payment&&dialogReady){e.preventDefault();confirmLink('Remove payment method.','Remove this saved payment reference from your account.',safeURL(payment.href,true),'Remove method');return;}
    if(e.target.closest('[data-rgac-password]')&&dialogReady&&passwordPanel){e.preventDefault();if(openDialog('Change password.','Replace the credential used to access your account.')){passwordPanel._home=passwordPanel.parentElement;movedPanel=passwordPanel;passwordPanel.hidden=false;content.append(passwordPanel);passwordPanel.querySelector('input')?.focus();}return;}
    const address=e.target.closest('[data-rgac-address]');if(address&&dialogReady){
      const href=safeURL(address.href,true);if(!href)return;e.preventDefault();address.setAttribute('aria-busy','true');
      const abort=new AbortController(),timer=setTimeout(()=>abort.abort(),12000);
      try{const response=await fetch(href,{credentials:'same-origin',cache:'no-store',signal:abort.signal,headers:{'Accept':'text/html'}});if(!response.ok)throw Error();const doc=new DOMParser().parseFromString(await response.text(),'text/html');const panel=doc.querySelector('[data-rgac-native-address]');if(!panel)throw Error();
        const heading=doc.querySelector('h1')?.textContent||'Edit address.';
        if(openDialog(heading,'Manage the delivery details attached to this account.')){const box=text('div','rgac-native address-dialog');box.innerHTML=panel.innerHTML;const form=box.querySelector('form');if(!form)throw Error();form.action=href;content.append(box);if(window.jQuery){const $=window.jQuery;$(document.body).on('country_to_state_changed.rgacAddress',()=>enhanceAddress(box));$(box).find('select.country_to_state').trigger('change');enhanceAddress(box);}}
      }catch(_){location.assign(href);}finally{clearTimeout(timer);address.removeAttribute('aria-busy');}return;
    }
    const remove=e.target.closest('[data-rgac-remove]');if(remove){e.preventDefault();await changeWishlist(Number(remove.dataset.rgacRemove),false,remove);return;}
    if(action==='wishlist-undo'&&undoId){const id=undoId;undoId=0;await changeWishlist(id,true,e.target.closest('button'));return;}
    if(action==='wishlist-retry'){await refreshWishlist(true);return;}
  });
  const grid=root.querySelector('#wish-grid'),search=root.querySelector('#wish-search'),sort=root.querySelector('#wish-sort');
  let ids=[],products=[],version=0,lastKey='',fetchingKey='',loaded=null;
  const initial=root.querySelector('#rgac-wishlist-data');if(initial){try{const d=JSON.parse(initial.textContent);ids=d.ids;products=d.products;lastKey=ids.join(',');}catch(_){}}
  function counts(values){root.querySelectorAll('[data-rgac-wishlist-count]').forEach(el=>el.textContent=String(values.length).padStart(2,'0'));const count=root.querySelector('#wish-count');if(count)count.textContent=values.length+' saved items';}
  function wishlistError(message){const el=root.querySelector('#wishlist-error');if(el){el.hidden=!message;el.querySelector('p').textContent=message||'';}if(message)notify(message);}
  function makeCard(item,id){
    const card=text('article','product-card');card.dataset.productId=id;
    if(!item){card.classList.add('unavailable');const info=text('div','product-info');info.append(text('h3','','Product no longer listed'),text('p','minor','This saved product is currently unavailable.'));const b=text('button','ia-button','Remove from wishlist');b.type='button';b.dataset.rgacRemove=id;info.append(b);card.append(info);return card;}
    const stage=text('div','product-stage'),heart=text('button','heart-button');heart.type='button';heart.dataset.rgacRemove=id;heart.setAttribute('aria-label','Remove '+item.name+' from wishlist');heart.setAttribute('aria-pressed','true');heart.innerHTML=icon('heart');const imageLink=text('a');imageLink.href=safeURL(item.url);imageLink.setAttribute('aria-label','View '+item.name);const image=text('img');image.src=safeURL(item.image);image.alt=item.name;image.width=300;image.height=300;image.loading='lazy';image.decoding='async';imageLink.append(image);stage.append(heart,imageLink);
    const info=text('div','product-info');info.append(text('div','product-category',item.stock));const heading=text('h3'),title=text('a','',item.name);title.href=safeURL(item.url);heading.append(title);const action=text('a','ia-button',item.action==='Choose options'?'Choose options':'View item');action.href=safeURL(item.url);action.insertAdjacentHTML('beforeend',icon('arrow'));info.append(heading,text('p','price',item.price),action);card.append(stage,info);return card;
  }
  function renderWishlist(){if(!grid)return;const query=(search?.value||'').trim().toLocaleLowerCase(),how=sort?.value||'saved';const lookup=new Map(products.map(p=>[p.id,p]));let rows=ids.map(id=>({id,item:lookup.get(id)})).filter(x=>!query||x.item?.name.toLocaleLowerCase().includes(query));
    if(how==='low'||how==='high')rows.sort((a,b)=>{const av=a.item?.price_value,bv=b.item?.price_value;if(av==null)return bv==null?0:1;if(bv==null)return -1;return (av-bv)*(how==='high'?-1:1);});else rows.reverse();
    const active=document.activeElement,wasControl=!!active?.closest('[data-rgac-remove]');const nodes=rows.map(x=>makeCard(x.item,x.id));
    if(!rows.length){const empty=text('div','empty-state wishlist-empty');const glyph=text('span');glyph.innerHTML=icon(query?'search':'heart');empty.append(glyph,text('h3','',query?'No matching items':'Your wishlist is empty'),text('p','',query?'Try another item name.':'Saved items will appear here.'));const a=text('a','ia-button primary',query?'Clear search':'Browse equipment');if(query){a.href='#';a.addEventListener('click',e=>{e.preventDefault();search.value='';renderWishlist();search.focus();});}else a.href=safeURL(cfg.shop,true);a.insertAdjacentHTML('beforeend',icon('arrow'));empty.append(a);nodes.push(empty);}
    grid.replaceChildren(...nodes);grid.setAttribute('aria-busy','false');counts(ids);if(wasControl&&!active.isConnected)(grid.querySelector('button')||search)?.focus({preventScroll:true});
  }
  async function requestProducts(values){const ac=new AbortController(),timer=setTimeout(()=>ac.abort(),12000);try{const out=[];for(let i=0;i<values.length;i+=40){const r=await fetch(cfg.wishlistRoot+'products',{method:'POST',credentials:'same-origin',cache:'no-store',signal:ac.signal,headers:{'Content-Type':'application/json','X-WP-Nonce':cfg.nonce},body:JSON.stringify({ids:values.slice(i,i+40)})});const data=await r.json();if(!r.ok)throw Error(data.message||'Your saved items could not be loaded.');out.push(...data.products);}return out;}finally{clearTimeout(timer);}}
  async function refreshWishlist(force=false){const api=window.RGRedlineWishlist;if(!api){if(grid)wishlistError('The wishlist is not available. Refresh the page to try again.');return;}
    try{await api.init();const next=api.ids();counts(next);if(!grid)return;const key=next.join(',');if(!force&&key===lastKey){ids=next;renderWishlist();return;}if(key===fetchingKey&&loaded)return loaded;fetchingKey=key;const myVersion=++version;grid.setAttribute('aria-busy','true');loaded=requestProducts(next).then(items=>{if(myVersion!==version)return;products=items;ids=next;lastKey=key;wishlistError('');renderWishlist();}).finally(()=>{if(myVersion===version){loaded=null;fetchingKey='';}});await loaded;
    }catch(e){grid?.setAttribute('aria-busy','false');wishlistError(e.name==='AbortError'?'The connection took too long. Try again.':e.message||'Your wishlist could not be loaded.');}}
  async function changeWishlist(id,saved,button){if(!Number.isInteger(id)||id<1||button?.disabled)return;button&&(button.disabled=true);button?.setAttribute('aria-busy','true');
    try{const api=window.RGRedlineWishlist;if(!api)throw Error('The wishlist is unavailable. Refresh this page.');await api.init();await api.set(id,saved);await refreshWishlist();notify(saved?'Saved to your wishlist.':'Removed from your wishlist.',saved?0:id);
    }catch(e){wishlistError(e.message||'Your wishlist could not be updated.');}finally{if(button?.isConnected){button.disabled=false;button.removeAttribute('aria-busy');}}}
  search?.addEventListener('input',renderWishlist);sort?.addEventListener('change',renderWishlist);
  window.addEventListener('rg:wishlist:change',()=>{refreshWishlist().catch(()=>{});});
  if(window.RGRedlineWishlist)refreshWishlist();
  // Reveal direct password anchors without requiring the modal path; all forms work without JavaScript.
  if(location.hash==='#change-password'&&passwordPanel){passwordPanel.hidden=false;passwordPanel.scrollIntoView({block:'start'});}
})();
