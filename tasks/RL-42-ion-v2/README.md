# RG REDLINE — ION / 04 shield access concept

Owner-requested revision of RL42, 30 November 2026 (Asia/Kolkata). Agent `codex-redline-ion-v2`, branch `agent/codex-redline-ion-v2/rl-42-ion-v2`, draft PR43. Previous motion checkpoint: `c8d6a8e3fd03d2dbcc3cebc26cc31adf1f14f4da`. No live website, WordPress page, account plugin, Google Cloud configuration or authentication behaviour changed.

Open `build/RG-REDLINE-ION-Premium.html`. Use **Full page / Popup** and **Fit screen / Phone**. `ION-Full-Page.html` starts at fit width; `ION-Mobile-Popup.html` opens the phone dialog. All three exports contain both layouts. Assets are embedded; no server/build step is needed to view them. The ZIP contains all three exports and these notes.

## Current owner revision

The selected shield composition is retained and its vector detail expanded: machined side bevels, engraved inner traces, hex fasteners, a multi-layer metal lock and independently redrawn32px account/order/wishlist/security glyphs. Each icon has a floating pod, outer rotating arc and small current indicator. Eight light packets follow the circuitry. Shield relief, crown light, illumination and bounded ambient light add continuous motion without an animation library.

Every actual button is decorated once with an aria-hidden travelling light. Shared hover and keyboard-focus surfaces cover all actions, including preview controls, password reveal, recovery and Close. Primary/Google/registration arrows respond, the eye scales, Close rotates, and links illuminate. Touch press has a scale response. The official Google mark itself remains unchanged and is not distorted/recoloured.

**Create new account** replaces the registration link. It is a full-width framed button with a separate illuminated account-plus icon, inner bevels and an arrow. It retains only the local registration preview action.

All four card/popup edges have independently travelling strip lights; the sticky popup header has its own visible moving edge. Owner clarification: artwork is centred VERTICALLY within the left side of the desktop split layout, with the form on the right. The min-width1400px horizontal-centre override is removed. All other ION04 artwork, animations, buttons, popup and mobile rules are unchanged;900px and below still stack responsively. The popup launch screen uses an explicitly centred artwork/title/button composition. Phone width preview remains selectable.

## Owner corrections implemented

1. The old chip/rings are removed. A newly coded cyan shield follows the supplied “Example animation.jpg” composition: central lock, layered metallic bevels, fine circuit paths, eight surrounding account/order/wishlist/security-style icon nodes. Eight small current packets travel along bounded HTML transforms; shield and nodes illuminate continuously. The illustration is adapted to full-width phone and compact mobile-popup presentations. The attachment was inspected as a visual reference, not copied into the rendered page.
2. Credentials and Sign in appear first, followed by a simple **OR**, then **Log in with Google**. The official transparent Google G is unchanged; the white tile is removed. The button uses the same cyan/dark hardware-like surface and Exo 2 as the form, without a flat unrelated black bar. This is the owner's custom concept treatment, not a claim of provider-approved production styling. The prior Google Sans subset is no longer loaded.
3. No motivational or encouraging copy, account-feature lists, “next move”, “within reach” or preparation slogans remain in any page, popup, footer or launch view. Visible wording is limited to authentication labels, form controls, branding and the preview controls. **Access REDLINE.** is the title. This direct-copy rule applies to future revisions of this login concept.

The weighted Roun Groun wordmark, Exo 2 and silver heading/cyan palette remain. Phone title26px (24px on very narrow screens), field labels13px, input text16px, action text14px, heading weight500. Main fields/buttons54px; close/reveal and account actions have44px target height.

## Behaviour and limits

This is a clearly labelled design preview. Google/recovery/registration display local messages; no OAuth, account creation, reset email, provider SDK, endpoint request, credential logging or app storage is implemented. Use demo details only. Preview submit clears entered values; inputs have no serialized names. CSP blocks network connections and form submission. Google placement and shield illustration do not establish actual security capabilities, certification, encryption or account protection.

The native dialog has a focus-managed fallback, Escape/backdrop/close handling, focus return, a sticky solid header and keyboard viewport height management. Opening focuses Close so the keyboard stays closed initially. Its viewport listeners/content are removed on dismissal. A stale native close event cannot clear a reopened dialog. The form does not change width with keyboard viewport height.

Continuous bounded CSS transform/opacity motion, static SVG artwork. No video, animation library, canvas/WebGL, SVG motion/timing APIs, SVG filters, page-wide blur/masks, JavaScript animation loop or on-site pause control. OS reduced motion is supported. Approximately180.0KiB raw /100.4KiB gzip per export, including all assets. Exact bytes and SHA-256 values are in `MANIFEST.json`. Payload measurements are not device speed/frame-rate evidence.

25 offline jsdom checks pass: existing form/modal/responsive lifecycle cases plus credential→OR→Google order, removal of promotional copy in every mode, shield/icon presence, unique SVG IDs and the new registration button action. JS syntax passes. The repository stability guard finds no known blocker in all three final HTML exports. jsdom tests strip CSS and do not verify layout, animation appearance, touch/keyboard position or physical iPhone stability.

Visual browser/device review and physical iPhone12 Safari testing remain unrun. The previous cloud-browser local-file policy restriction was respected without an alternate browser surface or workaround. Keep this a concept/draft; real device checks and separately scoped authentication integration precede any future live release.

## Reproduction, assets and recovery

Run `python3 build.py` to reproduce exports, manifest, runtime JS and ZIP. Run `npm ci --prefix tests`, then `npm test --prefix tests` for offline checks; test dependencies are not shipped to the exported page.

Weighted geometry and Exo2 are unchanged RL40 assets (weighted provenance through RL38/RL7), not a new production logo master. Google G source: https://developers.google.com/static/identity/images/g-logo.png ; transparent RGBA PNG, unchanged200×204 source displayed at20px without recolouring/filter/white tile. Provider guidance reference: https://developers.google.com/identity/branding-guidelines . Exact provenance is recorded in assets/provenance.json. New shield/traces/icons are code-authored vector artwork based on the owner's supplied reference composition.

Only `tasks/RL-42-ion-v2/` is updated on its isolated branch. RL40, RL38 wishlist, shared files and live pages are untouched. These resets/styles belong to a standalone document; later WordPress integration must scope styles rather than pasting the entire document. Recover the earlier shield concept from commit25a7007 if needed, touching only this folder after a fresh ownership check. No website/database restore, merge or deployment is implied. Issue42 remains open for design review.
