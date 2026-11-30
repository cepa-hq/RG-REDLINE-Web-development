# RG REDLINE — ION / 02 premium access concept

Owner-selected ION/Cyan enhancement, 30 November 2026 (Asia/Kolkata). RL-42, agent `codex-redline-ion-v2`. Base `1750cfe768ad9a88f6863e47e20a922381a600c4`; branch `agent/codex-redline-ion-v2/rl-42-ion-v2`. This is a standalone design preview. No WordPress page, authentication flow, wishlist plugin, Google Cloud configuration or website setting was changed.

Open `build/RG-REDLINE-ION-Premium.html` in a normal browser. It starts at phone width. Use **Full page / Popup** and **Fit screen / Phone** to compare the same responsive interface. `ION-Full-Page.html` starts at full width. `ION-Mobile-Popup.html` opens the compact dialog immediately. Closing that dialog reveals its launch composition. Every export retains both modes and both width controls. On a real narrow screen, Fit screen remains responsive rather than forcing a desktop layout. The ZIP includes all three exports and these notes.

## Design changes

ION keeps its cyan identity, weighted Roun Groun logo, Exo 2 and brushed silver headings. The access engine now has static multilayer circuit traces, rotating armatures, travelling current packets, a timed core illumination and a narrow light pass. The credential surface adds coordinated edge currents, satin cyan action sheen and restrained hover/focus reactions. Motion remains continuous by default, with no on-site pause control. OS reduced motion is respected.

The mobile full page places a compact access core beside a short introduction, followed by three account destinations and the form. The phone popup uses its own miniature core beside the heading, with a sticky solid header and accessible 44px close button. Its desktop counterpart adds a separate illustrated panel. No fixed decorative layers extend over the page.

Copy uses Personal Access, Identity Gateway, RG Access and Access REDLINE while keeping the action itself clear: Sign in. There are no invented encryption standards, authentication capabilities, connectivity readings, product statistics or security certifications. This interface does not represent an implemented authentication architecture.

Typography follows a small shared scale: silver headings at 500 weight, 26px phone/full-page title, compact 24px phone dialog title, 13px field labels, 16px input text, 14px action text and 10px technical labels. Small peripheral labels are decorative/contextual rather than necessary instructions. On very narrow screens the dialog heading steps down to 22px. Inputs and main actions are 52px high; reveal/close actions and account links have at least 44px target height.

## Google placement

Google sign-in has a dedicated first position above the email alternative, leaving room for a real future provider integration. The official full-colour G is unaltered on a white inset. The surrounding hardware-like brackets use REDLINE cyan; the provider button itself uses Google's dark neutral colours, approved wording and Google Sans Medium. Other interface typography remains Exo 2. The Google Sans subset contains only the text needed for this button.

Primary source reviewed 30 November 2026:
- https://developers.google.com/identity/branding-guidelines
- https://developers.google.com/static/identity/images/g-logo.png
- https://developers.google.com/static/identity/images/signin-assets.zip
- https://fonts.googleapis.com/css2?family=Google+Sans:wght@500&display=swap&text=Continue%20with%20Google

Exact asset locations are in `assets/provenance.json`. The weighted logo and embedded Exo 2 are unchanged RL40 assets; weighted geometry provenance continues through RL38/RL7. This is not a new production logo master. The Google logo asset is Google's mark, not a REDLINE-designed replacement.

Google, recovery and registration controls show local design messages. They do not contact a provider, create an account or send a reset email. Forms are explicitly previews; use demonstration details only. Input values are cleared on preview submit. Fields have no serialized names, there is no application storage/logging or login request, and the standalone document's CSP blocks network connections and form submissions. Real Google OAuth, account linking, consent, recovery and WooCommerce integration need a separately scoped implementation.

## Performance and stability

Each standalone export is approximately 175.1KiB raw / 100.3KiB gzip, including the weighted vector, Exo 2, Google mark and small Google font subset. Exact bytes/hashes are in `MANIFEST.json`. No external requests are needed to display it. These are file measurements, not a device performance score.

Decorative motion uses bounded HTML CSS transform/opacity layers around static SVG. There is no animation library, video, canvas, WebGL, native SVG motion/timing control, filter/mask border animation, full-page blur or JavaScript render loop. Modal content is mounted only while open and removed on close. A bounded visual-viewport handler updates popup height/position only when those values change, and its listeners are removed on dismissal. Form width remains independent of keyboard viewport height; opening does not focus a text field. Native dialog semantics have a keyboard/focus-managed fallback. A stale native close event cannot clear a newly opened dialog.

`python3 build.py` reproduces all three HTML exports, the manifest, runtime JS and ZIP. For reproducible offline DOM checks, run `npm ci --prefix tests`, then `npm test --prefix tests`. Test dependencies are development-only; they are absent from the exported page.

Validation: 21 offline jsdom checks pass for responsive state, native/fallback dialog behaviour, focus/escape/cancel/shade dismissal, repeated open/close cleanup, viewport keyboard handling, stale close-event isolation, local provider actions, password visibility, empty serialization, required-field/email semantics, unique IDs, unchanged asset bytes and export entry points. JS syntax passes. The repository stability guard reports no known blocker for all three final exports. jsdom parses the HTML without CSS; these checks do not establish layout, frame rate, touch behaviour, real keyboard placement or physical-device stability.

The cloud browser previously rejected local `file:` navigation. That restriction was respected: no alternate browser surface, localhost proxy or local-file workaround was used. Visual desktop/mobile review and physical iPhone 12 Safari testing remain pending before any later live release. This deliverable remains a concept file, not a published login system.

## Coordination and recovery

Only `tasks/RL-42-ion-v2/` is claimed. RL40 comparisons, RL38 wishlist and all live pages remain untouched. All CSS/document resets belong to this isolated standalone preview; do not paste the entire document into WordPress. A later implementation must scope styles to its claimed component and integrate genuine authentication separately.

Rollback is to discard this new concept folder or close its draft PR. No website/database restore is involved. Source checkpoint and generated HTML are saved on the isolated task branch. Issue 42 remains open for design review. No merge or deployment is implied.
