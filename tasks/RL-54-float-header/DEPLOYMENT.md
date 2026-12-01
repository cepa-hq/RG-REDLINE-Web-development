# RL54 — Float live release completed

- Agent: codex-redline-float.
- Owner session: 2 December 2026, Asia/Kolkata. Direct production implementation for everyone explicitly requested, including sticky return, smooth motion, mobile verification and red About.
- Status: production released; source review draft, no Git merge.
- Branch: agent/codex-redline-float/rl-54-float-header, based on exact deployed RL52 source bf5142022d287806f511ea6ed90b02b746cd23b9 (PR53 dependency).
- Runtime: 0df49a97140c3b811d037172a71f41abfc0308cd, RG REDLINE Header1.0.6, same existing rg-redline-aperture-header folder/class/hooks.

## Result and scope

Approved Float replaces Aperture: black inset capsule, centered approved animated REDLINE logo, menu/Equipment left, simple search/account/cart tools right. Desktop capsule88px high, phone78px, phone44px targets and responsive logo. Approved animated logo/woff assets are byte-for-byte unchanged. Fine theme-coloured edge reflection and logo colour resolve through internal meta/filter, with Home14/About19 red, policies3/9/21/28 green, account/access/default cyan. No customer picker or manager rollout gate.

A reserved130px desktop/110px phone slot prevents document jumps. Native CSS sticky pins the parent just above viewport; one capsule/one original logo translates in after180ms with0.44s eased movement and0.28s opacity. Down/up16px hysteresis, one cancellable timer, one passive window scroll listener and coalesced rAF. Top-follow geometry restores natural24px desktop/16px phone position. No clones, SVG clock/timing restarts, backdrop blur, full-page compositing or resize-driven graphics buffers. Reduced-motion support retained; no pause UI. Focus/menu interaction locks the visible capsule and suppresses positional transition while a control is in use.

Live short-height verification caught a focused search field being blurred when auto-scroll first crossed the threshold:1.0.6 immediately reveals when first crossing is locked, avoiding inert on a live field. Added regression; physical keyboard/Safari are not claimed. Native Woo mini-cart preparation/styles/empty guest fallback remain from1.0.4; cart/storage/permissions and actual commerce handlers are not replaced. Account sidebar sticky offset108px accommodates the new capsule. Prior old-page-header suppression stays scoped. No page body, other plugin, customer/order/payment/auth/analytics/indexing/store-visibility configuration changes.

## Exact package / recovery

Final ZIP rg-redline-aperture-header-1.0.6.zip,582176bytes; SHA256085989dacd3bfa8d6dee4e38172b3e14cd38b09b98fe64c43a472d0ac04f2968. Manifest contains PHP plus seven served asset hashes. Native WordPress uploader confirmed1.0.4→1.0.5→1.0.6; Site Health then log checked after each update. Fresh served old CSS/JS matched its own manifest before replacement. Only the declared header plugin was updated; all other REDLINE/Woo plugin versions stayed fixed. One serialized writer; native installer has no atomic lease.

Rollback reinstall exact retained1.0.4 ZIP from tasks/RL-52-aperture-header to restore Aperture. Alternatively deactivate only rg-redline-aperture-header to restore the older per-page presentation. No customer/database restore or other plugin deactivation. RL52 ownership continuation acknowledged; release window ended with no outstanding live writer.

## Actual validation

| Check | Result |
| --- | --- |
| PHP/render/theme |44 assertions and PHP syntax pass; red Home/About and whitelisted override/fallback retained |
| Sticky behavior |11 Node cases pass: delay, single timer, first/down/up/jitter, focus, near-top, cancellation and keyboard auto-scroll regression |
| Source stability |Exact assembled source guard and12 guard regressions pass; JS syntax passes |
| Public routes/assets |13 anonymous routes200, exactly one correct-theme logo/header/cart destination;7 served asset hashes match final package |
| Responsive |Actual Home at320/360/375/390/430/680/768/1024px, no horizontal overflow and logo center=client/2; phone44px controls/menu46px links |
| Short viewport |320px wide/480px high menu contained and scrollable. Search focus remains rgah-mobile-query after auto-scroll; no inert, transition0s during interaction; button and Enter reach actual search results |
| Native integrations |320px cart dialog fits viewport, truthful empty state/Return to shop/Close work. Account320, Wishlist320/768 and Access320 load correct cyan header; old brand/header hidden; sidebar108px on tablet |
| Sticky live |About desktop and Returns phone: delayed visible capsule at10px/8px top; one loaded logo; anchors, repeated fast down/up, back-to-top and browser back/forward retain working layout |
| Content/data |Six original published custom-page hashes+modified timestamps unchanged. Account8/Cart6/Checkout7 exact hashes match RL52 baseline. No customer/order mutations |
| Cleanup |Diagnostic draft65 never published; exact diagnostic source hash matched before recoverable Trash. No public feature gated by QA |
| Health/log |Final0critical; health counts vary21good/4recommendations vs20/5 when Woo queue event is late. Existing inactive themes/plugins, noindex/no-page-cache recommendations unchanged. PHP log remains1601bytes/3pre-install Woo/cron shutdown DB entries, modified2026-12-01T17:40:17Z |

Evidence: BROWSER-CHECKS.json, LIVE-PUBLIC-CHECKS.json, PAGE-BASELINE.json, PAGE-AFTER.json, package manifest and real desktop/phone screenshots. Candidate srcdoc anchor resolution was a diagnostic limitation; real production anchor/back-to-top checked separately. Store/public auth boundaries are unchanged; signed-in native empty cart and anonymous fallback checked, not populated purchases.

## Limits / handoff

Physical iPhone12 Safari and a real software keyboard were unavailable. Narrow/short Chromium frames plus actual focus and scroll behavior were tested and must not be labelled physical-device/Safari evidence. Owner directly authorized public implementation without a manager gate. Populated cart/payment/order and password/signup/reset-mail transactions were outside header scope. No claim of universal future crash prevention. Source PR stays draft/unmerged; live requested work is complete.
