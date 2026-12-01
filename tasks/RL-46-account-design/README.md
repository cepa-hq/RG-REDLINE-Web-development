# REDLINE ION account design preview — RL46

1 December 2026, Asia/Kolkata. Agent codex-redline-account-design. Owner requests preview first: an extravagant ION/cyan design for the whole My Account area, straight wording, one security-style page description and no motivational copy. This is a new standalone private design preview, not an implementation on rg-redline.com.

## Screens

Overview; Orders and order detail; Wishlist; Downloads; Shipping/Billing addresses and edit dialog; Payment methods; Account details; Security/password layout; Sign-out confirmation. Eight navigation destinations plus detail/modal states. Phone preview includes 320, 375, 430 and 768px frame controls. It is a Chromium responsive frame, not physical-device emulation.

## Design

Approved weighted Roun Groun wordmark and Exo 2 from the authored RL44 Access assets are copied unchanged (font family alias only). ION cyan/blue, brushed silver, black metal, oversized display headings, dimensional hand-authored vector objects, counter-rotating orbital traces, moving contact points, floating objects, luminous card/CTA strips. Each page has a distinct central object. Decorative movement is continuous; OS reduced motion remains supported. No on-site motion toggle, native SVG animation/timing, SVG filters, canvas/WebGL/video, network icon/font library, full-page blur/mask or perpetual JS render loop.

## Preview behaviour

All account data, orders, payment references, products and prices are illustrative. Sample Member and member@example.com are fixtures. Nothing connects to WordPress, WooCommerce, a mail service, payment provider, carrier, analytics or the existing wishlist store. Navigation uses local fragments. Search/filter/sort, wishlist remove/undo/counts, address/profile editing, sample-card removal, detail dialogs and reset operate only in memory. Reload restores fixtures. No credentials or card numbers are collected: password fields are disabled; payment add is an explanatory sample panel. Downloads/invoices/tracking are labelled simulations. No real login/signup/order/payment/customer/source/release flag is changed.

## Source and review

Coordination issue https://github.com/cepa-hq/RG-REDLINE-Web-development/issues/46; branch agent/codex-redline-account-design/rl-46-account-design, based on main 1750cfe768ad9a88f6863e47e20a922381a600c4. New files only under tasks/RL-46-account-design/ when archived there. Existing RL38 wishlist and RL44 Access are read-only references. Live account page8, installed plugins and shared shell are outside scope. Source PR is a draft; no merge implied. Browser/device evidence in REPORT.md.

For the buildless preview serve dist/. dist/index.html is the full-width application, dist/phone.html contains the responsive frame. No dependencies/build step. Full runtime font and wordmark are local for predictable loading.

Recovery: discard only this private preview/source branch. It has no database or store effects. Physical Safari and actual account integration remain for a separately authorised implementation after design review.
