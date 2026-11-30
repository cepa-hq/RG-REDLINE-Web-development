# REDLINE — Three login pages and matching popups

Owner-requested design studies,30 November2026. RL-40, agent codex-redline-login-concepts. Base1750cfe768ad9a88f6863e47e20a922381a600c4. Own branch agent/codex-redline-login-concepts/rl-40-login-concepts. No WordPress, real authentication, wishlist plugin, customer data or website settings were changed.

Open `build/RG-REDLINE-Login-Concepts.html` in a normal browser. Choose a direction at the top, then **Full page** or **Login popup**. The three individual files start on their named concept and also retain the comparison controls. ZIP contains those three standalone files. All assets are embedded; no server/build step is needed to view the exports.

| Direction | Full page | Matching popup |
| --- | --- | --- |
|01 ION / Cyan|Split composition, traced circuits, rotating chip orbit, travelling current packets|Two-panel account dialog with miniature access core|
|02 PHASE / Violet|Central floating form inside intersecting light apertures and vertical current rails|Compact violet account dialog with a breathing header strip|
|03 VECTOR / Amber|Asymmetric control deck, floating brushed alloy layers, amber edge current|Industrial two-panel account dialog and compact alloy illustration|

All concepts use the weighted Roun Groun wordmark and embedded Exo2, dark surfaces and silver headings. Logo is the same weighted geometry used in RL38 (original traced asset provenance in RL7), with corrected external SVG namespace. This does not designate a new logo master or publish a brand-palette decision.

## Behaviour and performance

Only the selected page is mounted. Popup contents are created on open and removed on close. Native dialog semantics with fallback, Escape, focus return/trap, visible close button and backdrop dismissal. Fields use16px text and controls have touch-sized actions. Keyboard-height modal uses a single bounded viewport handler while open, removed when closed. No animation loop in JavaScript.

Continuous CSS transform/opacity motion: small chip orbits, packets, light rails and alloy plates. No video, WebGL, canvas, animation library, native SVG motion, full-page blur/filter or masked border layers. No user motion-off/pause UI; OS reduced motion is supported. Each export is about130.9KB raw /65.6KB gzip, including font and weighted SVG. No automatic external requests. These are payload measurements, not a real-device performance score.

The forms are labelled previews. They do not submit credentials, call a login/provider endpoint, use cookies/storage or log field values. Inputs have no serialised names; submit is intercepted and clears entered values. Recovery and registration show local preview messages. Do not enter real credentials in a design study. No fake encryption certification, connectivity telemetry or security guarantee is shown.

## Source and checks

`python3 build.py` produces all exports and ZIP. JS syntax and the existing repository page stability guard passed for every export.14 offline jsdom interaction cases passed: all three pages, selected state, popup/Escape/reset/focus return, password visibility, no credential persistence/serialization, roving design tabs, modal Tab cycle, repeated lifecycle cleanup, unique IDs and local recovery/registration. The source HTML is parsed without CSS for those DOM tests; they are not layout or Safari evidence.

For tests: `npm ci --prefix tests`, then `npm test --prefix tests`. Dependencies are development-only and are not loaded by the exported previews.

Cloud browser refused the local `file:` protocol. No alternate browser surface, local-file workaround, production preview page or security bypass was attempted. Visual desktop/mobile layout and real iPhone Safari checks remain unverified; obtain those before any later live release. Current deliverable is the requested standalone concept files.

Rollback: discard this new concept folder. No website restore. Sources and checkpoint are on this isolated task branch; live authentication integration requires a new explicit resource claim after the owner chooses a direction. RL38 wishlist is untouched.
