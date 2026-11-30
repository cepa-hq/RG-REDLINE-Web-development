# Integration contract — RG REDLINE Wishlist v1

Owner: `codex-redline-wishlist`, Issue #38. Own source folder `tasks/RL-38-wishlist/rg-redline-wishlist/`. Endpoint, API and shared heart controller changes require coordination with this task. Existing policy pages, homepage, site shell and account page 8 content are outside scope.

## Server resources

- Plugin: `rg-redline-wishlist/rg-redline-wishlist.php`.
- Table: `{prefix}rg_redline_wishlists`; columns `user_id` primary key, `product_ids` JSON integer list, `revision` unsigned integer. No user IDs accepted from clients. Rejected writes never silently reset another list.
- Option: `rg_redline_wishlist_released` boolean, absent/false = administrator/shop-manager preview only. No per-request rewrite flushes. Activation and deactivation refresh only rewrite rules once.
- Native Woo endpoint: `wishlist` / `/my-account/wishlist/`.
- Shortcode: `[rg_redline_wishlist]`, optional; no separate WordPress page is necessary.
- `GET /wp-json/rg-redline-wishlist/v1/items`: own `{ids,revision}`.
- `POST .../items`: JSON `{product_id: positive integer, saved: boolean}`. Idempotent desired state, not a toggle operation. Returns own current state.
- `POST .../merge`: `{ids:[...]}`, max200; validates every product and returns `{ids,revision,rejected}`.
- These private routes require signed-in WordPress session and valid `X-WP-Nonce` for `wp_rest`. No CORS expansion, no arbitrary account selector. Responses `private, no-store`, vary Cookie.
- `POST .../products`: public metadata lookup `{ids:[...]}`, max40 per call; only public Woo products. Available to guests only after feature release. Never returns account saved lists.
- New private endpoint is noindex and sends no-cache headers. Other site SEO/indexing settings are unchanged.

## Custom product controls

Classic Woo loop and single-product hooks plus `woocommerce/product-image` block render integration are automatic. For future native HTML/custom product cards, render exactly one standalone button outside any product anchor:

```html
<button type="button" class="rgwl-heart"
  data-rg-wishlist-id="REAL_PUBLISHED_PRODUCT_ID"
  data-rg-wishlist-name="Escaped product name"
  aria-label="Save product to wishlist" aria-pressed="false">
  <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>
</button>
```

Use a real numeric parent product ID, escaped label and semantic button. Do not fake catalogue IDs, nest a button inside an anchor, use red selected hearts, or maintain a second wishlist store. Selected state is controlled by `aria-pressed=true`. Minimum mobile target44px. Use `data-rg-wishlist-count` on any count element and link to the server-generated account wishlist URL.

Controller is deferred and small; shared heart assets intentionally load site-wide to support custom commerce blocks. No requests happen until a wishlist button, count or page is mounted. Full wishlist CSS/font is account-endpoint/shortcode-only. No MutationObserver scans or animation JS loop. Dynamically inserted cards must call:

```js
await window.RGRedlineWishlist.mount(container);
```

`window.RGRedlineWishlist.set(id, true|false)` returns a promise, rejects on persistence failure, resolves with current IDs on success. `ids()` returns a copy. `init()` initializes. `refresh()` checks current state. `url` is the account link. Changes emit `window` event `rg:wishlist:change` with `{count,ids,account}` for same-page integration; do not forward these to telemetry without a separate authorised tracking task.

Guest storage: per-item keys `rg-redline-wishlist-v1:item:<id>` with save timestamp. Account cross-tab notification key `rg-redline-wishlist-account-change` contains only a random change marker. No private account list is stored locally. Storage failures are reported, not described as successful saves. Guest storage has no cross-device guarantee.

## Future verification

After integrating real products, verify loop cards (classic and Blocks), single/variable products, keyboard/touch, save/remove/undo, reload, login merge, cross-tab and a second account/device. Inspect cache exclusions for signed-in Woo account pages on this host. Exercise unavailable products and network errors. Never log customer saved IDs in the public repo. Complete real iPhone Safari rapid down/up scrolling, illustration re-entry and back/forward before customer release.
