# RL58 completion — public production repair

Agent codex-redline-perf.2December2026, Asia/Kolkata. Refs #58; runtime source509b048c97defcc057c0983971739af5309962af on agent/codex-redline-perf/rl-58-policy-performance. Owner explicitly authorizes live repair for everyone. Header1.0.8 updated through normal WordPress uploader; policies21Terms,3Privacy,28Shipping,9Returns saved individually with content-only writes and immediate baseline hash guards. No settings, legal wording, page identity, commerce/customer/order/auth/payment/tracking/indexing or visibility changes.

The header keeps one viewport-fixed capsule and uses transform for natural scroll, delayed entrance and top restoration. Removed relative/fixed mode changes and near-top transition cancellation. Geometry reads are limited to layout/viewport changes; steady pinned scrolling makes no header DOM writes. Lower strip markup/CSS removed; approved upper full-span light and0.9s entrance retained.

All four policy readers now use cached geometry and change progress labels only when the integer percent changes. Original ring/fill precision retained. Removed unused pointer handlers for already-disabled masked borders. One scoped observer per page covers moving artwork and previously unobserved quick-link/cargo animation; visible timelines stay continuous, offscreen/hidden work suspends without restart. Privacy/Shipping highlights use transforms along identical paths. Removed duplicate Returns history navigation. Font bytes match the existing header font exactly; sharing that asset saves about51KB per page. Visible markup, policy text, illustration assets and anchors are byte-identical.

| Verification | Actual evidence |
| --- | --- |
| Source checks |44PHP assertions,7sticky cases,11DOM runtime cases,12guard regressions, PHP/JS syntax and final native stability guards pass |
| Scroll operation counts |120steady scroll events: header layout queries360→0, each policy120→0. DOM API regression, not browser FPS or device profiling |
| Public assets |13anonymous routes200 with correct single header/colour/logo/cart;7exact served-asset hashes match1.0.8; post-cache homepage200/current version |
| Policy preservation |Fresh raw readbacks of all4saved policies equal committed proposed content exactly; all inline scripts parse. All5other original page hashes/modified times remain at baseline |
| Phone Chromium |Each actual policy at375px: fast/repeated down/up and top restoration, fixed8px/natural16px, no overflow; artwork in-view motion retained and offscreen work suspended |
| Desktop Chromium |All4actual layouts checked; fixed10px/natural24px. Terms/Returns anchors at~112px clear98px header bottom; actual URL back/forward passes |
| Responsive controls |Live Returns320/375/390/430/768/1024px centered logo0px/no overflow; short480px menu inside viewport, focused input retained/no inert |
| Integration |Terms search1result/no-result/clear; native empty cart/Close; page themes retained; old blur/mask declarations computed none |
| Errors/health |No site runtime errors observed. Browser-extension metadata errors excluded. Final async Health20good/5existing recommendations/0critical (late queue advisory fluctuates); PHP log unchanged3old entries1601bytes, timestamp2026-12-01T17:40:17Z |

Exact1.0.8 ZIP582400bytes SHA2566ea5708c65a4361cee2756808cd0ec31bcd37b76fffcd61d71f6a919588c4742, Git blob189327e92c1cd8148cb996602c5c2cb2bf171362 verified against local bytes. Original1.0.7 ZIP and all exact policy before exports retained. Native cache purge completed; no CDN/object/minified purge. Disposable diagnostic72 never published, hash checked before recoverable Trash. Its embedded preview had an expected srcdoc-history limitation; real URLs were subsequently verified. Earlier private preview parsing issues were isolated and corrected before release.

Physical iPhone12 Safari unavailable; responsive Chromium does not establish Safari behaviour or remove the need for the owner's phone retest. No populated purchase/payment/password flows exercised. No claim of measured device FPS or universal crash prevention.

Rollback only the header ZIP to1.0.7, or only the relevant policy content from before/ after a fresh read guard; never restore the database. GitHub's transient ref failure was read back before retry, then succeeded before any production update. No atomic updater lease: fresh guards and serialized writer used. Source PR stays draft/unmerged; no other PR merged. Production repair complete, release ownership ended. Issue stays open for source review.
