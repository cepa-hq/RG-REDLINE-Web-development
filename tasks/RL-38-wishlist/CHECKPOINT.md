# RL-38 checkpoint

Date: 30 November 2026. Agent: codex-redline-wishlist.

- Issue: https://github.com/cepa-hq/RG-REDLINE-Web-development/issues/38
- Branch: agent/codex-redline-wishlist/rl-38-wishlist
- Base: 1750cfe768ad9a88f6863e47e20a922381a600c4
- Target verified: https://rg-redline.com, WordPress7.1.5, WooCommerce active.
- No other open wishlist/account claims found at initial inspection. Recheck immediately before deployment.
- Account page8 stays `[woocommerce_my_account]` native shortcode. Baseline content SHA256 `91793c7142ce612ecaf0f78a8f87474898a2cd22ca75bd44a7cf04a684f12200`,67bytes.
- No wishlist plugin/routes initially. No published products in the inspected catalog.
- New plugin, table, REST namespace, option, guest storage prefix and native account endpoint claimed in Issue38 and CONTRACT.md.
- Source and ZIP prepared, shared-store syntax checks passed,14 isolated JS tests passed,31 PHP backend assertions passed. PHP8.4.28 official Debian package extracted locally for tests; not installed into the system or website.
- Stability static candidate: no known blocker. Weighted logo XML parsed successfully. PHP view render fixture built.
- Browser admin upload opened; current browser session shows the WordPress login form. Connector can edit pages/use REST but has no custom plugin ZIP installation ability. No executable upload or disabled-tool bypass attempted.
- **Not yet installed, activated, browser-tested or released.** Existing website content and settings have not been changed by this task.
- Next: browser sign-in, standard admin upload/activation (default managers-only preview), Chrome interaction/layout tests, owner iPhone12 Safari check, then enable customer visibility within authorised scope. Native WordPress/Woo integration and actual-device tests must not be described as covered by local doubles.
- Rollback: disable option or deactivate only new plugin; retain account wishlist table. No full-site restore.


## Resumed checkpoint — 30 November 2026

Owner completed browser login; signed-in wp-admin upload screen positively verified. File chooser attachment stalled and was aborted; no install action completed. Browser control is no longer exposed in the current tool session. Fresh plugin inventory still excludes RG Wishlist; Account8 hash remains unchanged. The connector has no custom ZIP installer and disabled-tool lookup found no matching installation tool. Do not repeatedly attempt the same permission/upload path or bypass disabled tool/mime restrictions.

Created only NEW draft page44, slug wishlist-design-preview, native HTML block, existing page-no-title template. Content SHA256 `879ca1d510c5b67e0f309121860cd7365597beca8f8dd7bac018ab2b8e3b2ac0`,126732bytes. Fixture runs in its own iframe and guest storage uses `rg-redline-wishlist-demo-v1:item:`; no actual wishlist records or merchandise created. Source readback exact. Private temporary preview URL excluded from Git. HTTP200, iframe/script preserved, X-Robots-Tag noindex,nofollow verified. No claim of visual/browser execution from an HTTP source check.

Seven offline DOM tests also pass: initial rendered count/hearts, search all/one/none with same input element, price sort, remove/undo/count, empty state, fixture storage isolation and safe metadata text escaping.14 store tests and31 backend assertions rerun passed; source guard has no known blocker. JS DOM tests use jsdom, not Chromium/WebKit.

Prepared ZIP SHA256 remains `42a0e3de066892037d64160bb6f6e71c603337d35010bdb1c578d819d5154b74`,65418bytes. Source PR39 remains draft/unmerged. Installation/live WordPress integration and real iPhone12 Safari validation remain pending. Next concrete step: standard WordPress upload of this prepared ZIP and activation into managers-only preview (visibility remains off), then integration/device checks. No other pages or settings changed. Active mutation window ended; scope claim remains for completing integration.


## Installed preview checkpoint — version1.0.3

Normal WordPress upload/activation completed. Active plugin `rg-redline-wishlist/rg-redline-wishlist.php`1.0.3 verified by connector and live editor source. Native account endpoint https://rg-redline.com/my-account/wishlist/ resolves and authenticated API initialisation reaches the correct empty state. `rg_redline_wishlist_released` remains false (unchecked in admin UI); anonymous HTML has no wishlist UI/assets and private API returns401. Account8 content SHA remains the original91793c7142ce612ecaf0f78a8f87474898a2cd22ca75bd44a7cf04a684f12200. Other plugin activation/version states unchanged.

Live validation found and corrected missing SVG namespace/currentColor external-image rendering, default theme gutters, Woo clearfix pseudo-elements becoming grid cells, phone grid min-content overflow, and active account-nav positioning. Scoped plugin-file editor changes were necessary to avoid repeating the stalled ZIP attachment; every source was compared to its installed baseline before writing, and is reconciled with this task branch. No shared theme/header/footer file, other page, commerce setting or customer record was edited. Endpoint-only CSS suppresses the default theme shell while preserving native account navigation. Sources/ZIP now1.0.3.

Automatic review initially rejected the final version-only cache bump as customer-facing before Safari validation. Stopped that write and proved manager-only visibility with the actual unchecked setting plus anonymous HTTP/API evidence. The same normal editor version-only update then passed. No gate change or alternative write path bypassed the rejection. Device evidence is still required for customer release.

Desktop account page: correct weighted silver logo naturalWidth300, Exo2, continuous bounded cyan animation, no horizontal overflow, authenticated empty state, rapid down/up scrolling without reload.375px Chromium iframe: document clientWidth360/scrollWidth360,16px search field, single-column content and active Wishlist menu auto-centred. This is not Safari evidence. Demo iframe UI search one/no/all, price sort and remove passed; click tool timed out after successful removal and the result was verified before any repeat. Undo covered by offline DOM tests. Catalog has zero published products; do not claim real merchandise hooks or cross-device customer persistence were exercised live.

Draft page44 now includes the live375px account frame plus isolated fixture. Draft content SHA `405a12f7feb43d39cbef574dbe3d66c15d51c6d2e116a4623eb06cafbafa6f12`,127098bytes. Review token excluded from Git. Current-source21 JS tests (14 store+7 DOM),31 PHP backend assertions, syntax and source guard pass. Live asset readbacks are in build/live-asset-checks.json. Preserve source-matching versioned ZIP for recovery; original1.0.0 before checkpoint remains in Git history.

Owner was asked asynchronously for real iPhone12 Safari rapid scrolling evidence; answer pending at this checkpoint. Customer visibility must stay false until it arrives or owner expressly authorises a diagnostic release. Active mutation window ended. Issue38/PR39 remain open for device validation/customer release; do not describe this preview as publicly released. Rollback: disable visibility/deactivate only this plugin, preserving saved table; never restore a whole database.
