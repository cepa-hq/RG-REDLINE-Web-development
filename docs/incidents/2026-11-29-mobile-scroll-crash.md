# Mobile scroll crash — resolved by owner retest

Date: 29 November 2026, India time. Site: rg-redline.com. Status: owner-confirmed no recurrence after repeated retests; exact engine-level cause unproven.

## Symptoms and evidence

The owner first reported Chrome crashes or automatic reloads during fast scrolling on REDLINE pages. RL-32 reduced rendering pressure across Home14, About19, Terms21, Privacy3, Shipping28 and Returns9. The owner then reported that Safari on iPhone 12 repeatedly showed “A problem repeatedly occurred” at https://rg-redline.com/returns-and-refunds/#returns-1, especially scrolling upward; downward scrolling seemed improved. iOS version and crash dump were not supplied.

RL-34 replaced the Returns animation rendering path. The owner subsequently stated: “yes, i tried multiple times and issue did not repeat. other pages are also working fine.” This is the resolution evidence. Desktop tests alone had not reproduced the original crash.

## Changes associated with recovery

RL-32 removed backdrop blur/masked border layers, bounded graphics buffers, avoided small-height buffer reallocations, managed offscreen work and added flag context recovery. It was a partial mitigation, not a confirmed complete fix.

RL-34 removed native SVG animateMotion, nested animated use/filter dependencies and SVG pause/unpause/time restarts on re-entry. Five cropped static SVG images now move through bounded HTML CSS transform/opacity animations. The 14-second package journey, house/warehouse pops and warehouse-only notepad/ticks remain. It corrected a reduced-motion query typo, reduced redundant progress writes and simplified narrow-screen clipping/background rendering.

Resolved Returns page9 content SHA256: `622b0fce9fb68a6fce03a384a529ac3f2bba9810f6aa03e87f11ff3beb63e996`.

## Records and source state

- [RL-32 investigation](https://github.com/cepa-hq/RG-REDLINE-Web-development/issues/32), [source PR33](https://github.com/cepa-hq/RG-REDLINE-Web-development/pull/33).
- [RL-34 Safari follow-up](https://github.com/cepa-hq/RG-REDLINE-Web-development/issues/34), [source PR35](https://github.com/cepa-hq/RG-REDLINE-Web-development/pull/35).
- The live WordPress changes were released before their source PRs were merged. Incident closure does not imply those earlier draft PRs were merged.
- Source checkpoints and scoped recovery are in the respective task branches; do not restore an old whole-page export over later unrelated changes.

## Interpretation and prevention

The response to the change supports treating the removed rendering path as unsafe for this project. It does not prove which WebKit bug, memory limit or layer-allocation condition caused the crash. Do not describe it as an established Safari vulnerability or guarantee that every future browser crash is prevented.

Future pages must follow [BROWSER_STABILITY.md](../website/BROWSER_STABILITY.md), run the static guard and complete bidirectional/anchor/re-entry tests with real iPhone Safari evidence. Earlier visual concepts are not safe implementation templates merely because they looked correct in desktop Chromium.
