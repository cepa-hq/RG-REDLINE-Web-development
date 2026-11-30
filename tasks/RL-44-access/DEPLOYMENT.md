# RL44 deployment checkpoint

30 November 2026, Asia/Kolkata. RG REDLINE Access **1.0.2 is active** on https://rg-redline.com. Source branch: `agent/codex-redline-access/rl-44-access`; Issue 44; draft PR 45. No merge is assumed. Owner approved ION04 and explicitly requested live implementation. Google sign-in remains unconnected by explicit instruction.

## Changes applied

Installed the 1.0.0 package through the normal signed-in WordPress plugin upload, install and activation UI. Subsequently edited only this plugin's main PHP and access.js to 1.0.1: capability-gated manager popup preview and its panel flag. Applied 1.0.2 through the plugin editor: explicit width for the desktop popup artwork host, plus cache version. The flex column had collapsed that host to zero width and clipped the shield. The corrected shield was visually verified. No core or theme files were changed.

Final main PHP Git blob: `f8a21663ff17833a961bf657e6302a3fee14955c`; CSS: `38c661537857468f3d65b38c25dcf39a1951c3ba`; access.js: `88675775d723d25078308bbaec65d0f7ef015bfd`. Main PHP and CSS were re-read through the actual plugin editor and matched these exact source hashes; the access.js edit was similarly verified at 1.0.1 and is unchanged at 1.0.2. Reproducible final package: `rg-redline-access-1.0.2.zip`, 106004 bytes, SHA-256 `e75a15b47e6f841af035317646240fdf5530436698b7a9d45d981d9151c66b20`. MANIFEST.json covers the complete nine-file runtime.

## Browser checks actually performed

Live desktop Chromium at 1363 x 936: full-page artwork left, form right, vertically aligned; no horizontal overflow. Password reveal toggles correctly. Full-page registration and recovery render the new design. Real popup loads one server form, renders its shield, navigates login/registration/recovery, closes on Escape and restores trigger focus. Closing removes stale forms and restores body scrolling.

Phone-width Chromium used a 375 x 812 same-origin iframe in **draft page 48**, not a physical iPhone. Full-page content width equalled the document viewport (360 px after desktop scrollbar), input text was 16 px, and the shield was visible. Open popup measured x=10, y=12, width=355, height=788 within the 375 x 812 frame; close control was 44 px, and the compact shield was visible. Registration navigation and repeated close/reopen worked without residual forms or body scroll locks. Page-end/start keyboard navigation did not reload the frame. These checks do not prove Safari or touch-keyboard behaviour.

Draft 48, `Access layout check`, remains unpublished for reproducible review. It contains only a same-origin 375 x 812 iframe and label. Its content SHA-256 is `ef04e064d4aefdcfce863d087d2796214b15a9d3020221eb19eeb83667313177`. It is not linked from customer navigation. Manager preview controls require manage_options and preview=1; anonymous responses do not contain them.

## Automated checks and limits

56 isolated backend assertions and six offline jsdom interface tests pass. PHP/JS syntax and repository stability source guard pass. These use synthetic fixtures, not a real WordPress database or mail service. Anonymous live checks passed: 12 GET cases covering clean login/registration/recovery, legacy login/register/lost-password, guest account/wishlist/admin, invalid reset, JSON popup panel and homepage. All 11 access cases returned branded forms, no native login form, no manager preview control, no-store and noindex; the homepage retained noindex. An invalid-nonce popup POST returned a branded 403 error. The probe cookie is Secure, HttpOnly, SameSite=Lax. Public CSS, three JS files and weighted SVG exactly match the build. The served Google PNG is encoded differently (27082 bytes instead of 33661), but its dimensions and every decoded RGBA pixel exactly match the source (pixel SHA-256 91d007cf2f831f33a98adea2e3dd05d39e15a5ddee668701b8e657f5de304e51); no visual change was found. Actual results are recorded in LIVE-PUBLIC-CHECKS.json. No customer credentials, mail, nonce values, reset keys, cookie values, or private customer records are stored in evidence.

**Not verified:** successful real-password sign-in and subsequent cookie/session behaviour, actual new-customer creation, password-reset email delivery and completing a valid reset, physical iPhone 12 Safari with rapid touch scrolling and the on-screen keyboard. No live fixture account or reset email was created. Native WordPress/Woo calls and their hooks are covered by isolated tests; this is not a claim of full live end-to-end authentication validation.

## Unchanged baseline and recovery

Fresh connector inventory confirms Access 1.0.2 active; Wishlist 1.0.3, Woo 11.3.1, Otter 3.2.13 and Easy MCP AI 2.5.2 retain their statuses; all four Hostinger plugins remain inactive. My account page 8 is unchanged: native [woocommerce_my_account] shortcode, SHA-256 `91793c7142ce612ecaf0f78a8f87474898a2cd22ca75bd44a7cf04a684f12200`. No wishlist release flag, API, table, records or source changed. No home/policy page, store launch or Google indexing setting was changed; public homepage still carries noindex. RL38/44 ownership split was acknowledged before installation.

Scoped recovery: deactivate only RG REDLINE Access. Accounts, orders, wishlist records and page content remain. This restores native login in an emergency, so a disabled plugin cannot enforce branded replacement. Clean URLs remove obvious login-page branding but cannot make WordPress technically undetectable. Do not restore a whole database or overwrite another agent's changes.
