/* REDLINE Wishlist v1. No analytics, third-party requests, timers or DOM dependencies. */
(function (root, factory) {
  if (typeof module === 'object' && module.exports) module.exports = factory;
  else root.RGWishlistStore = factory;
})(typeof window === 'undefined' ? this : window, function createStore(options) {
  'use strict';
  const prefix = 'rg-redline-wishlist-v1:item:';
  const storage = options.storage;
  const request = options.request;
  const account = !!options.account;
  const limit = options.limit || 200;
  const listeners = new Set();
  let ids = [], revision = 0, queue = Promise.resolve(), initialized = false;
  const valid = x => Number.isSafeInteger(x) && x > 0;
  const notify = () => listeners.forEach(fn => fn({ ids: ids.slice(), account, revision }));
  function guestSnapshot() {
    const items = [];
    if (!storage) throw new Error('Browser storage is unavailable. Enable storage to keep a guest wishlist.');
    for (let i = 0; i < storage.length; i++) {
      const key = storage.key(i);
      if (key && key.startsWith(prefix)) {
        const id = Number(key.slice(prefix.length));
        const value = storage.getItem(key);
        if (valid(id) && value !== null) items.push({ id, key, value });
      }
    }
    return items.sort((a, b) => Number(a.value) - Number(b.value) || a.id - b.id).slice(0, limit);
  }
  function accept(data) {
    if (!data || !Array.isArray(data.ids) || data.ids.some(x => !valid(x)) || !Number.isSafeInteger(data.revision)) {
      throw new Error('Your wishlist returned an unexpected response. Refresh and try again.');
    }
    // Ignore an older request that finished after a newer mutation.
    if (data.revision >= revision) { ids = [...new Set(data.ids)].slice(0, limit); revision = data.revision; notify(); }
  }
  async function init() {
    if (initialized) return ids.slice();
    if (account) {
      accept(await request('items', 'GET'));
      // Account saves must still work when browser storage is blocked.
      let guests = [];
      try { guests = guestSnapshot(); } catch (_) { /* No guest data available. */ }
      if (guests.length) {
        const merged = await request('merge', 'POST', { ids: guests.map(x => x.id) });
        accept(merged);
        const acknowledged = new Set([...merged.ids, ...(merged.rejected || [])]);
        guests.forEach(x => {
          // Keep saves made concurrently in another guest tab.
          if (acknowledged.has(x.id) && storage.getItem(x.key) === x.value) storage.removeItem(x.key);
        });
      }
    } else {
      ids = guestSnapshot().map(x => x.id); notify();
    }
    initialized = true;
    return ids.slice();
  }
  function serial(work) {
    const result = queue.then(work);
    queue = result.catch(() => {});
    return result;
  }
  return {
    init: () => serial(init),
    ids: () => ids.slice(),
    account,
    subscribe(fn) { listeners.add(fn); return () => listeners.delete(fn); },
    refresh: () => serial(async () => {
      if (!initialized) return init();
      if (account) accept(await request('items', 'GET'));
      else { ids = guestSnapshot().map(x => x.id); notify(); }
      return ids.slice();
    }),
    set(id, saved) {
      return serial(async () => {
        if (!valid(id) || typeof saved !== 'boolean') throw new Error('Choose a valid product.');
        await init();
        if (account) {
          accept(await request('items', 'POST', { product_id: id, saved }));
          // Notify other account tabs without storing private saved IDs locally.
          try { storage.setItem('rg-redline-wishlist-account-change', String(Date.now()) + ':' + Math.random()); } catch (_) { /* Optional sync. */ }
        } else {
          const current = guestSnapshot();
          if (saved && !current.some(x => x.id === id) && current.length >= limit) throw new Error('Your wishlist can hold 200 items. Remove one to make room.');
          if (saved && !current.some(x => x.id === id)) storage.setItem(prefix + id, String(Date.now()));
          if (!saved) storage.removeItem(prefix + id);
          ids = guestSnapshot().map(x => x.id); notify();
        }
        return ids.slice();
      });
    },
    async products(list) {
      const unique = [...new Set(list)].filter(valid).slice(0, limit);
      const products = [];
      for (let i = 0; i < unique.length; i += 40) {
        const data = await request('products', 'POST', { ids: unique.slice(i, i + 40) });
        if (!data || !Array.isArray(data.products)) throw new Error('Product details could not be loaded. Please try again.');
        products.push(...data.products);
      }
      return products;
    },
  };
});
