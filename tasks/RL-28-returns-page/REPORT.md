# RL-28 — Published Returns and Refunds page

Agent codex-redline-returns-page.29 November2026, India time. Status: production page released; source review pending. Branch agent/codex-redline-returns-page/rl-28-returns-page, based on main095c3b135178745e7f762ed114cd5d80c829b4e6. Owner explicitly requested the drafted policy as a premium animated REDLINE page and asked to carry the Shipping fixes forward.

## Released scope

WordPress page9 is published at https://rg-redline.com/returns-and-refunds/ using the existing page-no-title template and one native core/html block. Content171019bytes/SHA2563decbf5ecda36316a0ac8b98f019e9f9028ce9ffc35b1f87b331a25eca84fbc5. Native block export is the authoritative self-contained source; readable CSS/JS/SVG files accompany it. No shared template, header/footer, menu, plugin, setting, commerce data or other page changed. Page-local header/footer are contained inside#rg-returns.

Original page9 was an unbuilt WooCommerce default draft atrefund_returns,5357bytes/SHA256310e36ac14b32cb482dc4fdd092e5445223dbb8188d7f76fe176d75c8127acb5. Its exact before content/metadata are included for scoped recovery. Source-file ownership was declared in Issue28; prior RL26 document claim was released. Current issues, open PRs, branches and repository instructions were read. Owner's later continuous-motion and expressive-visual instructions override older main defaults.

## Design and content

An original lightweight native SVG scene depicts a customer and warehouse on machined platforms, a bevelled package moving along one continuous18-second path, a dwell at each station, and notepads with arrival ticks, rings and strip lights. The package returns from warehouse to customer; the caption preserves refund choice and does not imply real shipment tracking. Continuous decorative motion is default, with independent OS reduced-motion and offscreen/hidden efficiency; no pause control.

Fourteen readable cards retain all58 customer text elements from the Word draft exactly. Nine unfinished business fields remain in12 visible occurrences and12 editorial TODO comments. Draft cover/internal owner notes/research were excluded. Black metallic surfaces, brushed silver, embedded Exo2 and the weighted Roun Groun wordmark match the approved policy pages. Cards pop and illuminate on hover; headings are ordinary non-focusable text. No extra shortcut tabs or top progress bar. Desktop searchable navigator automatically follows the section being read; mobile Find sections keeps search/header fixed and scrolls results independently. Bottom-right progress/back-to-top remains.

## Actual validation

| Check | Result / limit |
| --- | --- |
| Policy / pending fields |58 exact elements,14 sections,12 fields/TODOs retained; owner notes excluded. |
| Native block and scripts |One core/html block, unique IDs, valid internal anchors, Node syntax passed; public application JS equals source. |
| Desktop animation |Live WordPress scene visually reviewed; native motion element retained; package at warehouse with tick drawing observed. |
| Navigation |Real preview hash#returns-14 and100% progress. Public manual reading showed section7/60%, section11/90%, End selected14/100% and sidebar scrolled128px to reveal it. Back-to-top works. |
| Phone375 |Client/scroll widths360/360; body16/400, heading19/600. Search14/1/0results all top10,inputtop87,height610. Battery finds plural Batteries; selection closes dialog, section10top90.8 below header73; progress72%. |
| Keyboard-sized375x390 |Search14/1/0results keeps top10,inputtop87,height370. Constrained-frame test, not a physical phone keyboard. |
| Narrow320 / tablet768 |Client/scroll widths305/305 and753/753; header/buttons fit; body16px. |
| Heading interaction |No tabindex, white focus box, active shadow or mobile selection; real controls retain focus indicators. |
| Anonymous public response |HTTP200, correct canonical, robotsnoindex/nofollow, exact58 customer elements, native SVG motion, final JS, no temporary QA harness. |
| Isolation |Home14,About19,Terms21,Privacy3,Shipping28 hashes unchanged after release. |
| Asset budget |171019-byte native source,75025-byte gzip estimate; zero external font/script/animation dependencies, no video/canvas. No synthetic speed score or physical-device certification claimed. |

Browser checks used desktop Chromium and same-origin srcdoc frames. The special srcdoc URL's hash behavior is excluded; real WordPress hash navigation was tested. Reduced-motion CSS and scheduling were inspected, not OS-emulated. Local scratch HTTP was unavailable to the cloud browser, so a temporary draft-only harness was used on page9 and completely removed before publication. No secrets or preview tokens are included here.

## Recovery and remaining work

Restore only page9 from before-page9.html/json after rechecking current ownership/hash; statusdraft, original title/slug/template. Do not restore a database or overwrite another agent's later work. Source PR is not merged. All changes are limited to the published page and its task files; ownership/release claim is released on handoff.

The policy remains incomplete for an official commerce/search launch until legal seller/address, effective date, Contact page, support/grievance details and bank-credit estimate are filled, and voluntary return/refund operations confirmed. Site noindex was retained rather than changing launch settings. No return form or payment/refund integration was added by this visual policy task.
