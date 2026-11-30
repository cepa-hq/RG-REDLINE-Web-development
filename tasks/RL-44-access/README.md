# RG REDLINE Access — RL44

Owner-approved ION04 design (vertical-only desktop correction), implemented as a native WordPress/WooCommerce access plugin.30November2026, Asia/Kolkata. Agent codex-redline-access; base main1750cfe768ad9a88f6863e47e20a922381a600c4; branch agent/codex-redline-access/rl-44-access. Approved visual source: RL42 commit18af92a9a7ed3ee16b4b176eac218c9c08646876. Google is explicitly UNCONNECTED per owner; its disabled button says so. No OAuth library, provider request or credentials are installed.

## Integration

Clean /access/ login, /access/register/, /access/recover/, /access/reset/, /access/logout/ and branded admin-email confirmation. A plugin route serves the real forms directly: no client-side hiding/replacement of the old form, no theme/core-file edit, no need to change Account8 shortcode. Logged-out Woo account endpoints redirect to the clean access page and return to their original internal endpoint after authentication. Standard login/register/recovery URLs and core reset emails point to clean routes. Legacy wp-login normal forms redirect before rendering; unexpected legacy POST passwords are discarded and a branded retry page appears rather than replaying unverified input.

WordPress native wp_signon, secure auth cookies, current-user/login hooks, Woo customer creation and native recovery/key-validation/reset are used. Nonces, cookie availability check, generic failure/recovery responses, password confirmation,12-character new password minimum, privacy acknowledgement, honeypot and hashed-IP/identity rate counters protect forms. Rate limits use transients and are best-effort burst controls, not an atomic distributed abuse firewall. No credentials go to logs, app storage, third parties or this public repository. Native mail hooks remain; delivery depends on host mail setup and needs live confirmation. Existing members, orders and customer records are not migrated.

Registration is a customer-only action through the new plugin route; it does not change the existing Woo checkout/registration settings. Native authentication filters are retained, and new-customer sign-in fires wp_login for wishlist compatibility. Existing-email registration uses a generic error. Reset keys move into a secure HttpOnly SameSite=Lax cookie and leave the address bar before the form renders. Recovery responses do not disclose whether an account exists. Admin reauthentication, logout confirmation, email-confirmation intervals, privacy confirmations, password-protected content and core recovery-mode entry are considered separately to preserve core security behaviour. The plugin is not a new MFA/email-verification system.

Core admin URLs remain intact. A clean customer URL and branded UI remove obvious login-page branding; they do not make WordPress undetectable from all technical signatures. Application-password/API functionality is not disabled or broadened.

## Interface and loading

Approved weighted logo, Exo2, cyan/silver shield, refined icons, strip lights and button effects preserved. CSS is scoped to #rg-access-root. Only the dedicated access route gets the full asset bundle initially. Other guest pages receive a small delegated loader plus a hidden root; full popup CSS/font/artwork/runtime load only after an appropriate login/account link is clicked. No customer account shell/header/footer source is overwritten.

The popup uses actual server-rendered form fragments and native POST processing, focus/Escape/backdrop handling, sticky header and bounded keyboard-height updates. It can navigate registration/recovery internally. Full-page forms work without JavaScript; a failed popup loader opens the clean full page. [rg_redline_access_button] or data-rgra-open links expose an integration hook. Existing guest links to /access/, /my-account/ and wp-login normal login are intercepted into the popup. Logged-in account/dashboard and wishlist data remain under their own plugins.

Continuous bounded CSS transform/opacity motion, static SVG, no animation library/video/WebGL/canvas/SVG timing/filter/full-page blur. No on-site pause control; OS reduced motion retained. No prototype studio controls or fake submit messages ship. Native field names and nonces replace the non-authenticating prototype.

## Build and checks

`python3 build.py` decodes the unchanged Google PNG source, packages only runtime files into build/rg-redline-access-1.0.2.zip, and writes MANIFEST.json plus candidate-scan.html. ZIP timestamps are deterministic. Source PNG is tracked as google-g.png.base64; the actual PNG is generated into the install package. CSS embeds the approved font. Weighted SVG and official transparent G are unchanged; G source https://developers.google.com/static/identity/images/g-logo.png . Artwork was authored in RL42 from the owner's supplied visual reference.

Backend checks: PHP tests/backend.php (isolated WordPress/Woo doubles),56 assertions pass for native login/nonces/generic errors/role/redirect/registration/recovery/reset/rate limits/exact routes/email URL/form markup. Interface checks: npm install in tests then node --test tests/interface.test.cjs,6 offline jsdom cases pass for native forms, popup lifecycle/focus, server panel navigation, real POST payload/error rendering/password clearing and repeated teardown. Tests use non-real fixtures only. They are not a real WordPress database, email delivery or browser/Safari test.

Final PHP/JS syntax and repository stability guard run before release. Guard scan concatenates the exact runtime CSS, JS artwork/runtime and fixture-rendered form; it is a source guard, not proof of visual layout or physical-device stability. Actual browser, live native authentication/route/cookie and physical iPhone Safari evidence must be recorded separately in DEPLOYMENT.md.

Manager-only `?preview=1` on the full access route exposes a popup preview control without signing the manager out. Panel preview propagation is capability checked on the server. Customers do not receive this control. Version 1.0.2 also sizes the desktop popup artwork host explicitly: centering a flex child had otherwise collapsed its width and clipped the shield.

## Deployment and recovery

Install the exact ZIP through normal wp-admin Plugins > Add New > Upload. Connector has no custom ZIP installer, so authenticated dashboard UI is used. Activation adds only the plugin and its rewrite rules; it does not edit pages, Woo settings, other plugins or core files. Fresh site/plugin/Account8 checks and a serialized release window precede writes. Browser/native UI lacks an atomic file revision guard; do not overwrite unexpected state.

Before account hash91793c7142ce612ecaf0f78a8f87474898a2cd22ca75bd44a7cf04a684f12200. Wishlist1.0.3/release flag/API/table/source remain untouched; boundary acknowledged in Issue38/44. No SEO/Google indexing change. Preflight health:0critical, no pending plugin/theme updates; existing inactive plugins/themes/noindex/cache/brief cron delay are baseline observations, not fixes for this task. PHP error log is unavailable.

Scoped rollback: deactivate only RG REDLINE Access, removing only its routing/UI hooks and rewriting its route state. All accounts created through the feature and wishlist/order/customer data stay intact. Never restore a whole database. This naturally restores native login in an emergency; do not describe a deactivated plugin as enforcing the owner's replacement requirement. No Git merge assumed. Live deployment/evidence status is recorded in DEPLOYMENT.md and Issue44.

Anonymous live smoke runner: `python3 tests/live-public.py` (Pillow required). It submits only a deliberately invalid nonce and does not authenticate, create accounts or send reset mail. `--reuse-routes` reuses the same-session route evidence in build/live-routes.json when repeating asset checks. LIVE-PUBLIC-CHECKS.json records actual public results; it never stores credential/cookie/nonce values. The public PNG may be re-encoded; decoded pixels must still exactly match.
