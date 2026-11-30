(function () {
  'use strict';
  const config = window.RGWishlistConfig;
  if (!config || !window.RGWishlistStore) return;
  const hearts = '[data-rg-wishlist-id]';
  const views = '[data-rg-wishlist-view]';
  let storage;
  try { storage = window.localStorage; } catch (_) { storage = null; }
  async function request(path, method, body) {
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 12000);
    try {
      const response = await fetch(config.root + path, {
        method, credentials: 'same-origin', cache: 'no-store', signal: controller.signal,
        headers: { 'Content-Type': 'application/json', ...(config.nonce ? { 'X-WP-Nonce': config.nonce } : {}) },
        ...(body ? { body: JSON.stringify(body) } : {}),
      });
      const data = await response.json();
      if (!response.ok) throw new Error(data.message || 'Your wishlist could not be updated. Please try again.');
      return data;
    } catch (error) {
      if (error.name === 'AbortError') throw new Error('The connection took too long. Please try again; your saved list is safe.');
      throw error;
    } finally { clearTimeout(timeout); }
  }
  const store = window.RGWishlistStore({ request, storage, account: config.account, limit: config.limit });
  const pending = new Set();
  let ready = false, starting, renderVersion = 0, currentProducts = [], lastKey = '';
  let toast, toastTimer, undo;
  const $ = (selector, root = document) => root.querySelector(selector);
  function icon() { return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>'; }
  function announce(message, undoId) {
    if (!toast) {
      toast = document.createElement('div'); toast.className = 'rgwl-toast'; toast.setAttribute('role', 'status'); toast.setAttribute('aria-live', 'polite');
      const text = document.createElement('span'); toast.append(text);
      undo = document.createElement('button'); undo.type = 'button'; undo.textContent = 'Undo'; toast.append(undo); document.body.append(toast);
      undo.addEventListener('click', () => { const id = Number(undo.dataset.id); if (id) update(id, true).catch(() => {}); });
    }
    toast.firstElementChild.textContent = message;
    undo.hidden = !undoId; undo.dataset.id = undoId || '';
    toast.hidden = false;
    clearTimeout(toastTimer); toastTimer = setTimeout(() => { toast.hidden = true; }, undoId ? 12000 : 6500);
  }
  function syncHearts() {
    const saved = new Set(store.ids());
    document.querySelectorAll(hearts).forEach(button => {
      const id = Number(button.dataset.rgWishlistId), active = saved.has(id);
      button.setAttribute('aria-pressed', String(active));
      button.disabled = pending.has(id) || !ready;
      button.setAttribute('aria-busy', String(pending.has(id)));
      const name = button.dataset.rgWishlistName || 'product';
      button.setAttribute('aria-label', (active ? 'Remove ' : 'Save ') + name + (active ? ' from wishlist' : ' to wishlist'));
      const label = button.querySelector('span'); if (label) label.textContent = active ? 'Saved to wishlist' : 'Save to wishlist';
    });
    document.querySelectorAll('[data-rg-wishlist-count]').forEach(x => { x.textContent = String(saved.size); });
  }
  function errorState(error) {
    document.querySelectorAll(views).forEach(root => {
      const box = $('[data-rg-wishlist-error]', root); box.hidden = false; $('p', box).textContent = error.message;
      $('[data-rg-wishlist-grid]', root).setAttribute('aria-busy', 'false');
      $('[data-rg-wishlist-summary]', root).textContent = 'Your wishlist needs attention.';
    });
    announce(error.message);
  }
  async function start() {
    if (starting) return starting;
    starting = store.init().then(() => { ready = true; syncHearts(); return loadProducts(); }).catch(error => { errorState(error); throw error; }).finally(() => { starting = null; });
    return starting;
  }
  async function update(id, saved) {
    if (pending.has(id)) return;
    pending.add(id); syncHearts();
    try {
      if (!ready) await start();
      await store.set(id, saved);
      announce(saved ? 'Saved to your wishlist.' : 'Removed from your wishlist.', saved ? null : id);
      await loadProducts();
      return store.ids();
    } catch (error) { errorState(error); throw error; }
    finally { pending.delete(id); syncHearts(); }
  }
  const el = (tag, cls, text) => { const x = document.createElement(tag); if (cls) x.className = cls; if (text) x.textContent = text; return x; };
  function safeURL(value) { try { const u = new URL(value, location.origin); return ['https:', 'http:'].includes(u.protocol) ? u.href : ''; } catch (_) { return ''; } }
  function card(item) {
    const article = el('article', 'rgwl-card'); article.dataset.productId = item.id;
    const media = el('div', 'rgwl-card-media');
    const link = el('a'); link.href = safeURL(item.url); link.setAttribute('aria-label', 'View ' + item.name);
    const image = el('img'); image.src = safeURL(item.image); image.alt = item.name; image.width = 440; image.height = 440; image.loading = 'lazy'; image.decoding = 'async'; link.append(image); media.append(link);
    const heart = el('button', 'rgwl-heart'); heart.type = 'button'; heart.dataset.rgWishlistId = item.id; heart.dataset.rgWishlistName = item.name; heart.innerHTML = icon(); media.append(heart);
    const detail = el('div', 'rgwl-card-detail');
    const stock = el('p', 'rgwl-stock' + (item.in_stock ? '' : ' rgwl-stock--unavailable'), item.stock);
    const heading = el('h3'); const title = el('a', '', item.name); title.href = safeURL(item.url); heading.append(title);
    const price = el('p', 'rgwl-price', item.price);
    const action = el('a', 'rgwl-product-action', item.action + ' ↗'); action.href = safeURL(item.url);
    detail.append(stock, heading, price, action); article.append(media, detail); article.rgwlSignature = JSON.stringify(item); return article;
  }
  function render(root) {
    const query = $('[data-rg-wishlist-search]', root).value.trim().toLocaleLowerCase();
    const sort = $('[data-rg-wishlist-sort]', root).value;
    const index = new Map(store.ids().map((id, i) => [id, i]));
    const products = currentProducts.filter(x => x.name.toLocaleLowerCase().includes(query));
    products.sort((a, b) => sort === 'name' ? a.name.localeCompare(b.name) : sort.startsWith('price-') ? ((a.price_value === null ? Infinity : a.price_value) - (b.price_value === null ? Infinity : b.price_value)) * (sort === 'price-high' ? -1 : 1) : index.get(b.id) - index.get(a.id));
    const grid = $('[data-rg-wishlist-grid]', root);
    const focused = document.activeElement;
    const focusId = focused && focused.closest('.rgwl-card')?.dataset.productId;
    const nodes = new Map([...grid.children].map(x => [x.dataset.productId, x]));
    const keep = new Set(products.map(x => String(x.id)));
    for (const [id, node] of nodes) if (!keep.has(id)) node.remove();
    products.forEach(item => {
      let node = nodes.get(String(item.id));
      if (!node || node.rgwlSignature !== JSON.stringify(item)) { if (node) node.remove(); node = card(item); }
      grid.append(node);
    });
    grid.setAttribute('aria-busy', 'false');
    $('[data-rg-wishlist-empty]', root).hidden = store.ids().length !== 0;
    $('[data-rg-wishlist-no-results]', root).hidden = !store.ids().length || !!products.length;
    const unavailable = store.ids().length - currentProducts.length;
    $('[data-rg-wishlist-summary]', root).textContent = store.ids().length ? `${products.length} of ${store.ids().length} saved items` + (unavailable ? ` · ${unavailable} no longer listed` : '') : 'Your shortlist starts with a cyan heart.';
    // Unpublished items never leak details; allow removing their saved IDs explicitly.
    if (unavailable && !query) {
      const known = new Set(currentProducts.map(x => x.id));
      store.ids().filter(id => !known.has(id)).forEach(id => {
        const article = el('article', 'rgwl-unavailable'); article.dataset.productId = id;
        article.append(el('h3', '', 'Product no longer listed'), el('p', '', 'This saved product is currently unavailable.'));
        const button = el('button', '', 'Remove from wishlist'); button.type = 'button'; button.dataset.rgWishlistId = id; button.setAttribute('aria-pressed', 'true'); article.append(button); grid.append(article);
      });
      $('[data-rg-wishlist-no-results]', root).hidden = true;
    }
    if (focusId && !document.contains(focused)) {
      const next = grid.querySelector('button'); (next || $('[data-rg-wishlist-search]', root)).focus({ preventScroll: true });
    }
    syncHearts();
  }
  async function loadProducts(force) {
    if (!document.querySelector(views)) return;
    const key = store.ids().join(',');
    if (!force && key === lastKey && renderVersion) { document.querySelectorAll(views).forEach(render); return; }
    const version = ++renderVersion;
    try {
      const products = await store.products(store.ids());
      if (version !== renderVersion) return;
      currentProducts = products; lastKey = key;
      document.querySelectorAll(views).forEach(root => { $('[data-rg-wishlist-error]', root).hidden = true; render(root); });
    } catch (error) { if (version === renderVersion) errorState(error); }
  }
  store.subscribe(data => { syncHearts(); window.dispatchEvent(new CustomEvent('rg:wishlist:change', { detail: { count: data.ids.length, ids: data.ids.slice(), account: data.account } })); });
  document.addEventListener('click', event => {
    const button = event.target.closest(hearts);
    if (button) { event.preventDefault(); event.stopPropagation(); update(Number(button.dataset.rgWishlistId), button.getAttribute('aria-pressed') !== 'true').catch(() => {}); return; }
    if (event.target.closest('[data-rg-wishlist-retry]')) { start().then(() => loadProducts(true)).catch(() => {}); }
    const clear = event.target.closest('[data-rg-wishlist-clear-search]'); if (clear) { const root = clear.closest(views); $('[data-rg-wishlist-search]', root).value = ''; render(root); $('[data-rg-wishlist-search]', root).focus(); }
  });
  document.addEventListener('input', event => { if (event.target.matches('[data-rg-wishlist-search]')) render(event.target.closest(views)); });
  document.addEventListener('change', event => { if (event.target.matches('[data-rg-wishlist-sort]')) render(event.target.closest(views)); });
  let refreshPending = false;
  function refresh() {
    if (!ready || refreshPending || document.hidden) return;
    refreshPending = true; store.refresh().then(() => loadProducts(true)).catch(errorState).finally(() => { refreshPending = false; });
  }
  window.addEventListener('storage', event => { if (event.key && event.key.startsWith('rg-redline-wishlist-')) refresh(); });
  window.addEventListener('pageshow', event => { if (event.persisted) refresh(); });
  document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
  window.RGRedlineWishlist = Object.freeze({
    init: start, refresh, ids: () => store.ids(), set: update,
    mount(root = document) { if (root.querySelector(hearts) || root.matches?.(hearts) || root.querySelector(views)) return start(); return Promise.resolve(); },
    url: config.url,
  });
  const accountNav = document.querySelector('body.rgwl-account-endpoint .woocommerce-MyAccount-navigation ul');
  if (accountNav && accountNav.scrollWidth > accountNav.clientWidth) {
    const active = accountNav.querySelector('.is-active');
    if (active) {
      const navRect = accountNav.getBoundingClientRect(), activeRect = active.getBoundingClientRect();
      accountNav.scrollLeft += activeRect.left - navRect.left - (accountNav.clientWidth - activeRect.width) / 2;
    }
  }
  if (document.querySelector(hearts + ',' + views + ',[data-rg-wishlist-count]')) start().catch(() => {});
})();
