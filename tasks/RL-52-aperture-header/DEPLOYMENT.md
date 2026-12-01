# RL52 — Production release completed

Agent codex-redline-aperture. Owner explicitly selected compact Aperture, REDLINE alone, charcoal base/lighter facets and internal page-colour flag, and requested direct implementation for everyone. Production https://rg-redline.com. Runtime commit0433449b7e9d6d4d39edfccacf0aa3c28d0fc1ab, branch `agent/codex-redline-aperture/rl-52-aperture-header`.

## Released result

RG REDLINE Aperture Header1.0.4 is active for all frontend visitors. Centered approved animated REDLINE image only, no parent endorsement or customer theme picker. Compact132px desktop/tablet,100px phone; charcoal fascia with lighter charcoal facets and continuous CSS edge current. Approved centered SVG logo artwork, wiring, timing and colour counterparts preserved. Only the current page's logo is requested; no new graphics library, resize loop, scroll timing restart or whole-page rendering layer.

Internal flag `_rg_redline_header_theme` accepts cyan/green/amber/red. `rg_redline_header_theme` filter receives resolved flag and queried object ID. Policy pages3/9/21/28 and corresponding slugs default green#B7F5D3; other pages cyan. Meta override and filter are validated against the whitelist. No URL/cookie/user choice, option/meta writes or role-based release gate. To flag a future page, set its internal metadata or use the filter in the page's integration code. Amber/red assets are installed and ready for that internal flag.

The new plugin renders once through native `wp_body_open`, verified in both Account and Access custom document templates. Scoped CSS hides only known previous page headers and old account brand marks; original markup and scripts remain intact. Header menu, support, search, wishlist and account links use native routes. Woo mini-cart markup is prepared/cached before head assets print; registered native style handles are explicitly enqueued on custom documents. Native drawer behavior/storage remains authoritative. Cart/checkout use a cart link; when Woo returns an empty mini-cart under the existing store hold, guests receive the same native cart destination as a visible fallback. Store hold itself remains unchanged.

## Exact artifact and recovery

Final ZIP `rg-redline-aperture-header-1.0.4.zip`,581382bytes, SHA256`b381a7d91b27aacf124939cdb1adc951d1af054fae2f7e31614a7bb9ea460218`. Manifest lists each of eight runtime file hashes (PHP plus seven served assets). `package.py` reproduces the deterministic ZIP from committed source. Normal WordPress uploader confirmed update1.0.3→1.0.4. Only this new task's plugin was installed/updated/activated. No existing plugin source, native theme/template database, page bodies, authentication/customer/order/payment/analytics/indexing/email settings were replaced. Existing Access1.0.2/Account1.0.1/Frontend1.0.2/Wishlist1.0.3/Woo11.3.1 remain unchanged. Shared contract acknowledged on RL50/RL48/RL44; release window serialized.

Rollback: deactivate only RG REDLINE Aperture Header. If dashboard unavailable, rename only `wp-content/plugins/rg-redline-aperture-header/` through hosting file manager. This restores previous headers without restoring or losing customer data. Never perform a database/full-site restore for this change.

## Evidence

- 42 isolated PHP route/render/asset-timing/style-scope/fallback assertions, PHP and JS syntax, assembled source guard and12 guard regression cases pass.
- 13 anonymous public routes return200, exactly one correct-theme header, correct approved logo/version, and a visible cart link or native cart control. Seven served font/CSS/JS/SVG files match exact package hashes. See LIVE-PUBLIC-CHECKS.json.
- Chromium desktop visual/header/nav/Support/Escape, native empty mini-cart and Close, account/sidebar presentation,320/375/768px frames, phone46px menu links, contained panel and actual search-to-results pass. No sideways overflow at measured clients305/360/753px. Logo centers match each client center. Phone menu panel x12..293 within305px client.
- Returns repeated rapid down/up, anchor navigation and back/forward re-entry retained one loaded header and logo.320px policy frame repeated down/up retained correct layout. These are Chromium observations, not Safari evidence.
- All six original published custom-page hashes and modified timestamps match the before checkpoint; Account8 original shortcode hash91793c7142ce612ecaf0f78a8f87474898a2cd22ca75bd44a7cf04a684f12200 preserved. Native Cart6/Checkout7 were not edited. See PAGE-BASELINE.json/PAGE-AFTER.json.
- Diagnostic draft60 was never published and is now recoverable Trash. Features stayed publicly available throughout QA.
- Site Health has zero critical findings. Earlier check21good/4recommendations; final20good/5recommendations includes a newly observed late `action_scheduler_run_queue` advisory. Other advisories: inactive plugins/themes, existing noindex and no page cache. Median response310ms. No cron/security/plugin-maintenance changes made under header scope. PHP log remained unchanged at1601bytes/three pre-install Woo/cron shutdown DB entries timestamp2026-12-01T17:40:17Z. Do not claim that log was always empty.

## Limits and handoff

Physical iPhone12 Safari, populated cart, purchases and authentication/password flows were not exercised. User explicitly authorizes public implementation without a manager gate; preserve that authorization. Installer lacks an atomic lease; fresh target/baseline checks and one serialized writer were used. Public release is complete, source PR remains draft/unmerged for review. No other PR was merged. Live release ownership window ended; retain this evidence and rollback for future shared-header work.
