# RL-34 — iPhone Safari Returns re-entry mitigation

Owner reports iPhone12 Safari repeatedly says a problem occurred at /returns-and-refunds/#returns-1, mainly scrolling upward; downward behavior improved after RL32. iOS version unknown. Agent codex-redline-safari; branch agent/codex-redline-safari/rl-34-safari-returns. Page9 content only; no other page, setting, theme/plugin, commerce data or indexing change. Prior RL32 claims released; task instructions and open work checked. Main baseline095c3b135178745e7f762ed114cd5d80c829b4e6.

## Diagnosis limits and implementation

No physical iPhone/Safari session is available. Native SVG animateMotion, animated use/filter shadow trees and pauseAnimations/unpauseAnimations on viewport re-entry are a plausible device-specific failure path, not a proven crash report. WebKit has documented related SVG animation issues, including bugs.webkit.org/show_bug.cgi?id=207417 and webkit.org/blog/18652/release-notes-for-safari-technology-preview-257/; those records do not establish this exact root cause.

Replaced the animated inline SVG scene with five cropped static SVG image assets: background, house, warehouse, notepad and parcel. Expanded use geometry and removed filter/SMIL nodes from every image. Bounded HTML wrappers now animate transforms/opacity on one14-second CSS cycle; cubic route sampled into CSS keyframes, dwell and arrival pops/ticks retained. One warehouse-only notepad still appears then ticks. HTML labels retain the actual Exo2 font. No native SVG timing API executes on scroll re-entry.

Corrected inherited preferr-reduced-motion typo in the page JS query. Progress text/ring/ARIA updates occur only when integer percentage changes. On narrow layouts, replaced fixed ambient backdrop with a bounded absolute background, removed moving ambient lines and touch hover lift, and removed document-height overflow clip in favor of clipping only the bounded ambient/header/scene surfaces. Navigation, search, visible main animation, policy wording, placeholder comments and bottom-right reader remain.

Beforebee6dc9fcb914d7bf8c5d5f7ca1d4229077426328ac8727dc966748c45b093b2. Final622b0fce9fb68a6fce03a384a529ac3f2bba9810f6aa03e87f11ff3beb63e996,189666bytes, one native HTML block. Exact before and final source included. Fresh site URL and page hash checked immediately before each serial content-only save; API has no atomic guard.

## Checks and remaining uncertainty

All58 policy text elements identical. Node syntax passes. Five static SVG assets XML-decode and contain no animateMotion/use/filter nodes. Live desktop Chrome loads all five images; home/warehouse labels useRRExo; no inline SMIL and no horizontal overflow; noindex retained. Read policy plus alternating End/Home upward re-entry checks completed without an observed crash. Original14s animation, house/warehouse artwork and arrival checklist reviewed; final label font correction checked. Anonymous HTTP200/58policy-elements/noindex verified before the final narrow-only clipping refinement; final stored hash verified and live noindex observed afterwards. No device-specific Safari crash assertion, FPS/memory benchmark or physical mobile certification claimed. Owner must retest iPhone12; collect iOS version/crash evidence if still reproducible.

## Recovery / handoff

Restore only page9 from before-page9.html after current-hash/ownership check; no database restore. This task does not roll back prior unrelated page changes. Source PR draft and unmerged. Release/file claims released on handoff. Original user-device failure remains pending confirmation until their retest.
