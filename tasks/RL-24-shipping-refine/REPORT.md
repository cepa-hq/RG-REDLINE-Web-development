# RL24 Shipping Policy refinement release

Completed29 November2026 India time on https://rg-redline.com/shipping-policy/, page28. Owner explicitly requested these eight local presentation and interaction changes. Only page28 content saved; no status/template/site-setting or shared-resource change. No other agent's files/branches edited.

## Requested changes delivered

1. Removed NORTH,NORTH EAST,WEST,SOUTH SVG labels and visible Illustrative routes caption. Geographic map, island inset, green lighting and all4map-aircraft animations retained.
2. Journey text exactly Packed in our warehouses / Loaded to flight cargo / Delivered to your address. Replaced journey SVGs with original metallic parcel, premium inclined cargo aircraft and static delivery truck. Cargo aircraft remains in place with subpixel vibration and backward wind dashes; no availability warning in the journey strip. Truck and descendants have no animation. Main policy's product/battery/route conditions unchanged.
3. Removed heading tabindex and programmatic heading-focus calls. Card headings have no outline/box-shadow/tap highlight and phone headings cannot be text-selected while scrolling. Actual controls retain visible focus. Existing card lighting/motion retained.
4. Mobile Find sections replaces Sections. Dialog is top-anchored with stable viewport-dependent height; header/search remain fixed while only results scroll. visualViewport resize/scroll handles keyboard space;16px search input prevents iOS input zoom. Search recognises battery and Batteries.
5. Removed all3shortcut tiles completely.
6. Consistent Exo2 type hierarchy: body16px/400, headings20px/600desktop and19px/600phone, nav14px/400, actions14px/500, journey16px/500. BrushedSilver retained.
7. Top green progress markup/style/JS updates removed. Bottom-right progress/return-to-top retained.
8. Smooth native anchors account for the sticky header's actual bottom including admin toolbar. Mobile navigation blurs/closes the search and waits for viewport settling before document scroll; no heading-focus jump. No pause/resume control or toggle; OS reduced-motion accommodation preserved.

## Exact source and release

Issue24; branch agent/codex-redline-shipping-refine/rl-24-shipping-refine. Main baseline095c3b135178745e7f762ed114cd5d80c829b4e6. Existing root instructions/current Issues/PRs/branches checked; prior RL22 page claim explicitly released. Before block202815bytes/SHA256b39027f2f80c13ffa510308e78940e0d1d7fc6c14fcc6abfcf3327035b342e63. Exact before/proposed after,manifest/checkpoint/browser evidence committed before deployment atf94477bf234ba07205a95a52d4fd5c5ef9533154.

Released block211001bytes/SHA2566c801c074dbe685b224d3ebc6190d149b3238482e99d03b9d6ad955d640bfbd6,one core/html block,statuspublish,templatepage-no-title. Fresh site URL and expected page hash read immediately before serial content-only save. Readback byte-exact. API has no atomic hash precondition. No Git merge performed; deployment does not depend on archival PR merge.

## Actual validation

- All28customer-policy elements and13TODOs/12distinct unfinished fields match the prior shipping page exactly in source and anonymous public HTML. No policy wording change in this task. Four map-aircraft elements retained. Requested labels/caption/top-bar/shortcuts absent; heading tabindex absent. JavaScript source and rendered script pass Node syntax check; public application JS byte-exact.
- Anonymous HTTP200, canonicalhttps://rg-redline.com/shipping-policy/, robotsnoindex,nofollow. Search launch safeguards retained, no indexing request.
- Desktop preview and live journey inspected. Computed cargo airframe animationrs-airframe-vibration, windrs-wind-back/running, trucknone. Live headings all20px/600 and policy paragraphs all16px/400.0focusable headings. Bottom progress updates and back-to-top works. Map and card animations retained; no external library or continuous JavaScript animation loop added.
-375px phone and768px tablet preview checked: client/scroll widths360/360 and753/753. At320px, root305px/scroll305px, Find sections buttonright290px fits; Privacy header link hidden on narrowest phones to make room. Screenshot inspected.
- Full-height375px dialog: top10px,height610px,inputtop87px/inputheight48px for10,1and0results. Constrained375x390 available-height case: top10px,height370px,inputtop87px for10,1and0results. Input/header do not move when results change. Actual live public page in375px frame repeats exactly the610/10/87metrics for all3result counts. Battery search produces1result. Search selection closes the dialog and updates section9hash and bottom progress87% without focusing the heading.
- Phone heading click yields outline:none,box-shadow:none,user-select:none,tabindex:null,19px/600. A Playwright click can centre-scroll its target as part of automation; it is not recorded as an application navigation jump. No heading handler is installed.
- Physical mobile keyboards/devices and OS reduced-motion emulation were not run. Constrained-height frame plus visualViewport implementation support the keyboard case without claiming hardware certification. Minor source-command quoting error was corrected before any action; no live write occurred from that error.
- Home14 unchangedb04896d5652a70bfe217dba12c6e3b59ef4255d9adbe0af44a9555a28acc10d1; About19 unchanged31305c8a93642c6e4dd45c776b163d1577433cdd65e3bc21aecb82fdc79fc483; Terms21 unchanged5da14994f76ce65651a08a7e65c1ec7617983ba608761e5be169fad1f9e8a0d4; Privacy3 unchanged71416400fa17ff79170b739805736ed09de41178f334f04964391b68c46543a2.

## Source and recovery

Self-contained before-page28.html and shipping-native-block.html provide exact recovery/release artifacts. build.py derives the new block from the hash-guarded before export plus refinement.css,journey.html,page.js; expected-policy.json/verify.py check content retention. Internal QA harnesses are disposable, not deployed. No Library duplicate of Git-backed files created. Stop the temporary preview after final checks.

Recovery: fresh-check live ownership/site/currenthash,then restore only before-page28.html as page28content. Preserve its published status/template and newer unrelated work. Never restore the database. Release/file claim relinquished after final checkpoint; Issue stays open for review. Pending business fields and search launch remain later owner work.
