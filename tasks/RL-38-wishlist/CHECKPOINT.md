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
