# RL-32 — Chrome fast-scroll stability mitigation

Owner reported Chrome crashes or reloads during fast scrolling across REDLINE pages. Agent codex-redline-scroll; branch agent/codex-redline-scroll/rl-32-scroll-stability, main095c3b135178745e7f762ed114cd5d80c829b4e6. Current six page contents/open work checked; earlier owners released claims. Page content only on Home14/About19/Terms21/Privacy3/Shipping28/Returns9. No globals, settings, plugins, commerce data or customer records changed. No merge.

## Investigation and scope

The device crash was not reproduced in desktop Chrome before changes. No page reload timer was found in the six native page scripts. Likely rendering-pressure contributors identified in source: backdrop blurs on sticky/fixed surfaces, masked gradient pseudo-elements on many cards, continuously rendered full-screen canvases, viewport-size-driven backing-store allocations, offscreen decorative animation and no context-loss handling for the WebGL cloth flag. These are risks, not a demonstrated crash dump/root cause. No actual browser/GPU memory trace or user's device log is available.

Read-only server review completed before remediation:

### Fix now
No critical Site Health item, no plugin/theme update and no overdue scheduled event. PHP error log unavailable: configured path unreadable and debug.log unavailable. No server-side fatal-error absence is inferred from an unavailable log.

### Fix soon
Site Health recommends cache configuration (median server response199ms; no page cache detected). This does not establish the cause of a browser scroll crash. No cache/plugin change was made under this task.

### For information
Four inactive Hostinger plugins and two inactive themes remain. Search discouragement is intentional and retained. Three active plugins are current;27 cron instances, none overdue. Browser-only Site Health checks were skipped by WordPress in connector context. No unrelated cleanup was performed.

## Remediation

Removed page-local backdrop filters and masked card-border pseudo-elements; card hover transforms, border lighting and strip effects remain. Replaced homepage fixed SVG turbulence texture with a small CSS brushed-line texture; radar/circuitry retained. Removed layered drop-shadow filters from the detailed Shipping outline/charge paths while keeping green strokes, travelling strip and flights.

Bound full-screen background backing stores to approximately1.1million pixels and the WebGL flag surface to0.6million pixels. Ignore height-only viewport changes smaller than120px to avoid repeated backing-store reallocations from browser toolbar movement. Keep visible motion; finite IntersectionObservers suspend offscreen decorative effects only, hidden-page CSS is suspended, with no visitor motion toggle. Existing Returns SVG/CSS synchronisation remains its own system, so generic hero suspension is intentionally not applied to that scene. Added About flag context-loss/restoration handling. Read header geometry before writing progress text in policy scroll callbacks.

## Evidence and limits

All six before/after visible-text inventories and TODO comments are identical. One native block per page retained; every combined application JS passes Node syntax. Fresh target URL and exact hash checked before each serial content-only save; tools have no atomic precondition. Stored after hashes match manifest.json. Anonymous HTTP200, exact root text and noindex verified on all six public routes.

After release, desktop Chrome rapid End/Home repeated twice per page across all six routes: roots remained available, no crash/reload was observed during those checks, and no horizontal overflow. Policy header/reader computed backdrop filters are none; privacy masked pseudo-element content is none. Finite offscreen counts reflect actual viewport visibility. Privacy End reaches26/100% with current section tracking intact. Live Home and Returns visuals inspected. About background1227x842=1033134pixels; flag900x620=558000pixels; Home1091x749=817159pixels in tested viewport. These are buffer dimensions, not measured browser memory or FPS.

No physical mobile-device, OS GPU driver, long-duration session, real crash-report or WebGL context-loss injection test was run. No claim that every device crash is eliminated. User retest/device details remain necessary if the symptom persists. Visible effects continue; no on-site pause control introduced. Existing business placeholders/noindex remain.

## Sources

Official Chrome rendering diagnostics: https://developer.chrome.com/docs/devtools/rendering/performance
Official web.dev animation guidance: https://web.dev/articles/animations-guide
Both checked29 November2026. Guidance supports reducing paint/compositing work and cautious layer promotion; it does not diagnose this user's crash.

## Recovery and handoff

Exact six before blocks and after blocks plus manifest provide page-scoped rollback. Restore only an affected page's before content after checking its current hash/ownership; never restore the database or overwrite another agent's later changes. Final report and source PR are checkpoints; source review remains pending and Issue stays open. Release/file claims released on handoff. No dedicated server-health fixes are proposed as prerequisites for scrolling stability.
