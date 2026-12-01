# Browser stability contract

Required for every new or revised REDLINE page. Established after the [29 November 2026 mobile scroll incident](../incidents/2026-11-29-mobile-scroll-crash.md). Serious content and expressive, continuously moving design remain the brief; reliability is a release requirement.

## Animation and rendering rules

- Prefer cropped static SVG/image artwork animated through small HTML wrappers with CSS transform and opacity. Keep layers bounded to the illustration, not the whole document. The accepted Returns implementation is the reference, not earlier animation exports.
- Do not introduce native SVG animateMotion or scroll-triggered SVG pauseAnimations/unpauseAnimations/setCurrentTime calls into new page implementations. Avoid animated SVG use/filter shadow-tree combinations. An alternative requires a separately scoped, owner-reviewed compatibility change and real iPhone Safari evidence, not an agent silently overriding this rule.
- Do not use document-wide SVG turbulence/filter textures, backdrop blur on fixed/sticky surfaces, or masked gradient border layers on every card in a long page. Use CSS brushed textures, simple borders, opacity highlights and bounded strip lights. Review any necessary filter/compositing effect on a real phone.
- Bound background canvas backing stores to about 1.1 million pixels per canvas, and the cloth-flag drawing surface to about 0.6 million pixels, allowing minor rounding. These are starting budgets from the fix, not universal performance guarantees. A larger budget requires measured evidence and explicit scope review. Avoid reallocating buffers on every small mobile-toolbar height change; handle meaningful size/orientation changes. Handle WebGL context loss without automatic page reloads.
- Keep decorative movement continuous while visible. No on-site pause/resume, motion-disable button or persisted motion-off state. OS prefers-reduced-motion, hidden-tab and offscreen resource management are independent accommodations. Use finite observers; do not create a new observer, timer, canvas or animation loop on each scroll/re-entry.
- Use the exact prefers-reduced-motion query. Read scroll geometry before writes, batch updates, avoid redundant progress text/ARIA writes, and keep section positions cached. Do not fix a rendering crash by adding a page reload loop.
- On mobile, avoid document-height clipping/isolation/filter combinations containing fixed descendants. Clip bounded illustration/header surfaces instead, and check horizontal overflow. Keep text, contact routes and policy sections available without decorative animation.

## Required pre-publish checks

1. Run `python3 tools/check_page_stability.py PATH_TO_FINAL_NATIVE_HTML` on the exact proposed after artifact. Do not scan an archived before checkpoint as though it were a release candidate. Resolve blocker errors; review warnings against computed live styles. A passing static check alone is insufficient.
2. Run appropriate JS syntax checks and compare policy text, placeholders, IDs, anchors and native-block structure. Decode image assets and check rendering; verify that no old script was reintroduced during copying from another page.
3. Test normal and fast scrolling down AND back up repeatedly; include Read policy, deep anchors such as #returns-1, browser back/forward, back-to-top and repeated illustration exit/re-entry. Test sticky reader/nav, mobile search with all/one/no results, keyboard-sized height, touch headings and overflow.
4. For a new animated design or changes to graphics, scrolling or compositing, obtain real iPhone Safari evidence (iPhone 12 is the incident baseline) and desktop Chrome evidence. Record model, OS/browser version when known and what was actually tested. Under the owner’s standing instruction of 1 December 2026, requested implementations release to everyone in their intended audience, not manager-only testing. If physical Safari is unavailable, disclose that limitation, retain the safer rendering contract and scoped rollback, and request an owner retest without making it a new permission or manager-preview gate. Explicit preview-only requests remain previews. Do not label Chromium frames as Safari tests.
5. Check normal visible animation, OS reduced motion, hidden/offscreen transitions, loaded assets, console/page errors, WebGL fallback where applicable and pixel dimensions. Verify canonical/noindex and unaffected pages/settings. Save exact before/after hashes and a scoped rollback.

## Static guard and limits

`tools/check_page_stability.py` blocks known animation/timing/query regressions and flags risky rendering declarations. Run its tests with `python3 -m unittest discover -s tests -p 'test_page_stability.py'`. It is a source check, not a browser emulator, memory profiler, WordPress write lock or universal crash detector. Old inactive CSS declarations can produce warnings even when overridden; confirm computed styles. Do not suppress a blocker merely to pass a release check.

This policy is agent/release governance. The repository does not automatically intercept connector writes to WordPress, and this task does not create branch protection or a mandatory CI/deployment integration. Future agents must run the checks and record evidence; do not claim enforcement that has not been installed.
