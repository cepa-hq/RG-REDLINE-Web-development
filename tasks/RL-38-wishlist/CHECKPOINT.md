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
