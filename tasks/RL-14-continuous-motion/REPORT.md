# RL-14 release — continuous motion and Terms navigator

Completed 29 November 2026 (India time), agent codex-redline-motion. Owner authorised removing pause/resume buttons and toggle machinery across REDLINE, recording this rule, and making the Terms sidebar follow the reading section.

## Deployed result
- Home14 https://rg-redline.com/: removed both footer and surface-dock motion switches. Radar runs by default; White/Green, finish and intensity selections retained.
- About19 https://rg-redline.com/about/: removed header motion button and its state/class/listener logic. Circuit, chip and flag scheduling remain functional.
- Terms21 https://rg-redline.com/terms-and-conditions/: removed motion switch/state; header light continues by default. Active-section changes reveal the current item by scrolling only the inner desktop list. It centres an offscreen active link with smooth movement, respects filtered results and keyboard focus, and handles resize. No document scroll/focus changes are triggered by sidebar following; no extra continuous JavaScript loop. Mobile dialog uses the same contained reveal helper.
- All9 page records inspected; the other6 had no pause controls and retain exact baseline hashes.
- AGENTS.md, brand brief and architecture on this task branch record the owner decision. Historical task sources remain unchanged. Existing OS reduced-motion accommodations and hidden-tab/offscreen efficiency remain independent, with no website motion toggle.

## Exact release checkpoints
| Page | Before SHA256 | After SHA256 | Bytes before → after |
| --- | --- | --- | --- |
|14|042e8bb2e633d84d13b91012b1fb4f0b683001215deff58332b4d2ad28bd48a4|b04896d5652a70bfe217dba12c6e3b59ef4255d9adbe0af44a9555a28acc10d1|125301 → 124001|
|19|4e0bce0c9d594aad6d5e57216c38b8b4c60b6dfded37a40df36a572cdfff04dc|31305c8a93642c6e4dd45c776b163d1577433cdd65e3bc21aecb82fdc79fc483|192102 → 190816|
|21|516d95aa8899c83d6f58f6a8b390adfef956de269b3a6e29a7e4ed29971efe24|5da14994f76ce65651a08a7e65c1ec7617983ba608761e5be169fad1f9e8a0d4|165548 → 165384|

Exact before/after native blocks are stored beside this report. Pre-release checkpoint fd877a472aacc0192bb66b4fb767d1e3a9635131. Live connector URL + fresh baseline hash verified immediately before each serial content-only save; no atomic hash precondition is provided by the tool. All3 readbacks match proposed hashes. Metadata/status/template unchanged.

## Verification performed
- Node syntax passed all3 scripts; anonymous rendered scripts match each proposed script exactly, avoiding previous WordPress entity-encoding issue.
- All non-control visible text identical to before on all3 pages. Every HTML comment identical, preserving all26 pending policy fields/inline TODOs and global incomplete-launch reminder.
- Anonymous HTTP200 and noindex,nofollow on all3 pages. Indexing safeguard unchanged.
- Desktop1363px: no Terms overflow, no pause controls; repeated PageDown reading advanced through the policy. Active section27 remained visible with nav scroll1338 and BODY focus. Control+End reached section32,100%, active link visible with nav scroll1347. Control+Home returned section1 and nav scroll0. No manual sidebar scrolling used.
- Desktop filter GPS → section11: smooth offset anchor, correct active item, focus term-heading-11, card top109px. Clearing filter and progress return-to-top functional.
- Public Terms page in375px frame: no overflow, Sections modal opens, search works, section32 anchor closes dialog, focuses term-heading-32 and reaches100%. 768px frame no horizontal overflow. This is browser frame QA, not physical-device testing.
- Live homepage: surface controls have only finish/colour/intensity choices; Green selection updates the radar and visible illumination, White restored. No motion buttons or motion-off state. Canvas dimensions1091×749 in tested desktop environment.
- Live About: no motion-control; rga-signal-run and rga-chip-float CSS animations report running, no overflow, architecture tab interaction works.
- No new libraries, network requests or animation loops added. Total stored content reduced2750bytes across3pages. No fresh speed benchmark or OS reduced-motion emulation claimed; GPU flag branch not independently tested in this task.

## Coordination / exclusions
Previous page claims explicitly released in tasks7/10/12. Task14 owns only these3page contents and motion-rule documentation. No shared templates, plugin files, SEO settings, analytics, menus, store/checkout configuration, customer/order/review data or other task branches changed. Main095c3b135178745e7f762ed114cd5d80c829b4e6; source branch agent/codex-redline-motion/rl-14-continuous-motion. Website release is complete independently of the archive PR; no Git merge performed.

## Scoped recovery
Re-read live target URL, ownership and current page hash. If rollback is necessary and authorised, restore only the affected before/page<ID>.html using content-only update, preserving newer unrelated work. Never restore the database or earlier whole-site snapshot. Brand rule remains owner-confirmed even if an implementation is rolled back. Editing and release claim released at completion.

