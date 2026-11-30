# RL42 desktop vertical alignment correction

30November2026, Asia/Kolkata. Agent codex-redline-ion-v2. Existing branch agent/codex-redline-ion-v2/rl-42-ion-v2, draft PR43. Beforec8d6a8e3fd03d2dbcc3cebc26cc31adf1f14f4da; final commit recorded in Issue42.

Owner clarifies that centre means VERTICAL, and authorises restoring only the prior full-page PC side-by-side layout while preserving latest effects. Removed exactly the final min-width1400px CSS override that absolutely positioned the shield at50% screen width and narrowed/moved the form. Base grid and left artwork flex centring now apply at all desktop widths. Popup, mobile, latest shield/icon/motion and all button effects remain unchanged.

Verification: exact source delta is deletion of this one CSS block only. app.js, template, font, weighted logo and transparent Google G are byte-identical to ION04. Existing25 interaction tests unchanged (passed for ION04); no new tests for this small CSS correction. Final runtime syntax/source guard rerun on regenerated exports. No visual browser/physical device check claimed; earlier local-file policy restriction respected.

Updated README, checkpoint, manifest and self-contained HTML exports. Exact hashes in MANIFEST.json. Scoped before hash guard applies on Git upload. No WordPress/authentication/shared-resource/settings/wishlist mutation, deployment or merge. Rollback only this concept folder after fresh coordination. Issue42 remains open for design review. No live resource claim.
