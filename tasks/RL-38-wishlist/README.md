# REDLINE universal wishlist — RL-38

A WooCommerce plugin, not a local-storage-only page. New native account endpoint `/my-account/wishlist/`, cyan product hearts, guest browser persistence, private account persistence and sign-in merge.

## Release state

**Prepared and locally tested; draft interface preview saved as WordPress page44; plugin not installed or released yet.** Default is shop-manager/admin preview. The ordinary customer experience does not change until WooCommerce → REDLINE Wishlist → Make wishlist available to all customers is enabled. Obtain desktop Chrome and real iPhone Safari evidence before that release. The repository rule follows the recently resolved mobile scroll crash. There are no published products in the inspected catalog, so no real merchandise or orders were invented for testing.

Install `build/rg-redline-wishlist-1.0.0.zip` through WordPress Plugins → Add New → Upload. Requires WooCommerce active, WordPress 6.3+, PHP 7.4+. Activation creates only the plugin table and endpoint rewrite. No core/theme files or account page content are replaced. Use a single release owner; verify the current plugin inventory and account-page hash before installation.

## Behaviour

- Guests: one browser-storage record per product, avoiding different product saves overwriting each other across tabs. Device/browser-specific; clearing browser storage removes guest saves. Maximum 200 items.
- Accounts: private SQL row keyed by the authenticated WordPress account; revision-based compare-and-swap preserves concurrent item mutations. Same account across devices reads the same list.
- Login: idempotently merge guest items into the account, clear only acknowledged unchanged guest records after success. Failed merge keeps the guest records. Account IDs are never copied into guest storage on logout.
- Product data: current public WooCommerce metadata; unpublished, password-protected and catalog-hidden product details are excluded. Variations save their parent, and variable products link to choosing options. Out-of-stock products can be saved. Removed merchandise retains an anonymous removable saved entry.
- Product selection remains on the existing product page; no changes to cart, checkout, payment, shipping, prices, tracking or email.
- Page: weighted wordmark, Exo 2, brushed silver, brushed dark metal and cyan/blue. Continuous bounded CSS illustration and hover border strips; no SVG motion, canvas, external animation dependencies or pause-motion controls. Reduced motion honours the operating system.
- Account menu gets a Wishlist item. Guest endpoint shows the wishlist above the standard WooCommerce sign-in form once released.

## Build and validation

```sh
php -l rg-redline-wishlist/rg-redline-wishlist.php
php -l rg-redline-wishlist/wishlist-store.php
php -l rg-redline-wishlist/view.php
php tests/backend.php
npm ci --prefix tests/interface
node --test tests/interface.test.cjs
node --check rg-redline-wishlist/assets/store.js
node --check rg-redline-wishlist/assets/wishlist.js
node --test tests/store.test.cjs
php tests/render.php > build/view.html
python3 build_preview.py
python3 ../../tools/check_page_stability.py build/wishlist-candidate.html
```

The backend suite uses isolated WP/Woo/database doubles and explicit concurrent-write interleavings. It is not a real database or full WordPress integration test. The interface preview is a standalone fixture with clearly marked demonstration items; it is not included in the install ZIP and must never be published as actual merchandise. Its mock requests do not write account data.

## Rollback and privacy

First disable customer visibility, or deactivate only `RG REDLINE Wishlist`. Saved rows remain for recovery; do not drop its table as routine rollback. The native account page remains unchanged. Reactivation restores the endpoint. WordPress privacy export/erasure callbacks include account wishlists, and WordPress account deletion removes the associated row. Guest data is browser-local, never telemetry. No third-party service, shareable public list, email or analytics is added.

See [CONTRACT.md](CONTRACT.md) for future agent integration and [CHECKPOINT.md](CHECKPOINT.md) for current status and exact resource scope.

The seven offline DOM tests verify initial count/pressed state, search all/one/none and input identity, sorting, remove/undo, empty state, fixture-storage isolation and safe metadata text rendering. They are not browser layout, Chrome or Safari evidence. Draft preview44 returned HTTP200 with X-Robots-Tag noindex,nofollow; exact saved iframe/source hash was verified. Browser control became unavailable during the ZIP attachment step, before installation.
