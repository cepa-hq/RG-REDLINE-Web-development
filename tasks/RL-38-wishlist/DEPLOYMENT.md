# RL-38 installation and preview validation

30 November 2026, rg-redline.com. Current installed version1.0.3. Status: **active, administrator/shop-manager preview; customer visibility OFF**. Source PR39 is draft and unmerged; a Git merge is not implied by WordPress installation.

The normal WordPress ZIP uploader installed the authored plugin and activation succeeded. Initial review found real integration defects: the standalone weighted SVG lacked its namespace, theme gutters squeezed the content, WooCommerce clearfix pseudo-elements occupied CSS grid cells, and phone grid children retained excessive minimum width. Fixed those only within this plugin, added a versioned logo URL and centred the active mobile account tab. The default theme shell is hidden only on the wishlist endpoint; its files and other account views are untouched. Native account navigation, product selection and WooCommerce authentication remain authoritative.

Exact source baseline guards preceded each normal WordPress plugin-editor save. The editor was used for scoped fixes after repeated upload-attachment stalls; all edited source is reconciled here. Main PHP1.0.3 was read back from the editor, and CSS, JS and SVG served files match local SHA256 values in build/live-asset-checks.json. Other plugin versions/activation states stayed unchanged. WordPress's uploader automatically updated some translation packs; no extra plugin software update was requested.

## What was checked

- Native `/my-account/wishlist/` resolves. Authenticated initialisation reads the account store and reaches the correct empty state. Catalog has zero published products; no invented merchandise or orders were added.
- Weighted silver logo loads (naturalWidth300); Exo2 and continuous cyan CSS heart/orbit motion render. Desktop has no sideways overflow; rapid downward/upward scrolling did not crash or reload.
- Real endpoint in a375px desktop Chromium frame: usable document width360px, scrollWidth360px, one content column,16px search input, active Wishlist account tab automatically visible. This is a responsive frame, **not** physical Safari or mobile-device evidence.
- Separate labelled demo iframe: search one/no/all results, price sorting and removal worked. The click tool timed out after successful removal; the resulting five-item state was checked before any repeat. Undo is covered by offline DOM tests and is not described as a real-catalog browser test.
- Local validation:14 persistence JS tests +7 DOM interface tests,31 PHP backend assertions, PHP/JS syntax and the repository stability guard. Backend database/auth tests use doubles; no claim of live cross-device/customer or real-product hook testing.
- Actual admin setting unchecked. Anonymous wishlist URL has no wishlist view/assets; private API returns401. Account page8 content remains67bytes, SHA256 `91793c7142ce612ecaf0f78a8f87474898a2cd22ca75bd44a7cf04a684f12200`.
- Draft-only lab page44 includes the live phone-width frame and isolated demo. SHA256 `405a12f7feb43d39cbef574dbe3d66c15d51c6d2e116a4623eb06cafbafa6f12`. Demo storage prefix is separate; the preview token is excluded from Git.

## Performance boundary

Shared deferred controllers total16,677bytes raw (~5,649bytes gzip); heart CSS2,104bytes raw (~917gzip). These are cached and make no wishlist request until a control/count/view is mounted. Full account CSS, embedded Exo2 font and weighted SVG load only for the endpoint or wishlist shortcode. No canvas, SVG native motion, third-party animation library, scroll animation loop, backdrop blur or masked page layers were added. Page CSS is68,544bytes raw (~43,406gzip); logo24,774bytes raw (~7,724gzip). This is payload evidence, not a Lighthouse or real-phone performance score.

## Review and release status

Automatic review initially refused a final version-only cache bump, interpreting it as customer-facing before Safari validation. That write stopped. Fresh unchecked-setting and anonymous HTTP/API proof established manager-only preview; the same normal editor update then passed. The visibility gate was never changed or bypassed.

Owner was asked for an iPhone12 Safari rapid down/up scroll test and response is pending. Keep customer visibility false until the browser stability contract is satisfied or an explicit owner-authorised diagnostic release is recorded. After actual products exist, exercise classic/Blocks/single-product hearts, variable options, save/remove/undo, guest-to-account merge, second account/device and unavailable-product cases with real WooCommerce integration.

Rollback: turn off visibility, or deactivate only RG REDLINE Wishlist. Preserve its account table and guest data. Do not restore a whole site/database or touch unrelated agents' pages. Active mutation window ended; Issue38/PR39 remain open for device validation and release.
