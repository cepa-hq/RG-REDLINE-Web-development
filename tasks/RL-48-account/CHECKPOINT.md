# RL48 deployment checkpoint

1 December 2026, Asia/Kolkata. Owner reports the design is fine and explicitly requests availability for everyone. RG REDLINE Account 1.0.1 is now enabled for all signed-in customers on https://rg-redline.com/my-account/: rg_redline_account_released is true, saved through the native form and verified on a fresh settings GET. The separate rg_redline_wishlist_released option remains false because automatic approval review rejected that distinct access change as requiring explicit authorization. No source/package change or merge performed. Device/browser details were not specified in the owner feedback.

## Source and ownership

Issue48, branch agent/codex-redline-account/rl-48-account. Base main1750cfe768ad9a88f6863e47e20a922381a600c4. Initial source45f89ad7346b21d7083b0ef5dafdea8dd02e864c; integration correction ecf965af3bb445fd7fcec28ea9426522820b30eb. Exact approved preview source ad858d3aba3644425c385624e00a9d998d52bbce. Sole-writer/new-plugin release windows and existing Wishlist/Access boundary acknowledgements are recorded in Issues48/38/44. No existing plugin source, release option or account-page content was edited.

## Installed package

Initial1.0.0 installed/activated through the signed-in normal WordPress uploader. Live integration review found a missing document title,32px admin-bar root offset and SelectWoo dropdown outside the dialog top layer. Corrected only the new plugin.1.0.1 replacement succeeded through the normal uploader; WordPress showed current1.0.0/uploaded1.0.1 and then Plugin updated successfully. ZIP82839bytes, SHA25611acc9540d985384b634d2e7026f2333d55a62816329d58ba97dcfa74cfb9928. MANIFEST.json contains exact hashes of all nine runtime files.

Post-install public asset fetches of account.css, account.js, artwork.js, font.css and weighted-wordmark.svg match local1.0.1 byte for byte. Live title occurs exactly once, root margin0px, script version1.0.1. Current plugin inventory verifies Access1.0.2/Wishlist1.0.3/Woo11.3.1 unchanged and Account1.0.1 active. Page8 remains original67byte native shortcode, SHA25691793c7142ce612ecaf0f78a8f87474898a2cd22ca75bd44a7cf04a684f12200.

## Verification

59 isolated PHP backend assertions and8 jsdom interface tests passed. Changed PHP/JS syntax passed; exact assembled runtime passed repository stability source guard. Tests cover own-user/order boundaries, malformed ID/nonce/route/scalar fields, native-form passthrough, password validation/rate/current-user scope, visibility, phone scope, wishlist persistence failure/remove/undo/search/sort/escaping/unavailable/empty, modal cleanup, native logout and revised-artwork structure. Doubles are not live WordPress proof.

Live authenticated Chromium reviewed all eight account sections: Overview, Orders, Wishlist, Downloads, Addresses, Payment methods, Account details, Security. Real current manager has no orders/saves/addresses/downloads/payment tokens; truthful empty states displayed. No sample ION label or fabricated catalogue/order/card data shipped. Weighted mark, Exo2, approved cyan/silver layout preserved. Central artwork has3edge trail layers/3silhouette waves and0orbital elements; animated CSS stroke positions were observed changing. No SMIL/filter/use/canvas/perpetual-JS animation loop.

Native address form progressively loaded into the approved dialog with its original action and native fields. Selecting India generated39 state options; Karnataka selected successfully via UI keyboard. Both searchable menus stay inside the dialog. No address was saved. Profile fields rendered; Security dialog moved the real POST form with current/new/new autocomplete, returned and cleared on close. No credentials entered, password changed, profile saved, gateway enabled or financial action performed.

New private draft51 hosted same-origin375x812,320x700 and768x900 frames of actual account endpoints. Phone overview/Wishlist, navigation menu, Addresses and Security dialogs visually checked. Document scroll widths equal client widths360/305/768px respectively (15px desktop scrollbar in narrow frames), no horizontal overflow. Mobile dock actions44px; address inputs16px/50px, dialog326x784px with internal scrolling; password fields16px/50.8px and dialog326x611.5px. Repeated three down/up scroll cycles recovered with document intact. Chromium frames are not physical Safari or keyboard/visualViewport testing. Draft51 moved to recoverable Trash after QA; original Access48/Wishlist44 drafts untouched. Ignored local fixture preview is separate from live data and has been stopped.

Post-install Site Health with asynchronous tests:21 good,4 existing recommendations,0 critical. Error log is unavailable (configured PHP log unreadable; debug.log absent); do not infer a clean log. No unrelated maintenance changes.

## Pending and rollback

The account presentation is customer-released under the owner’s explicit instruction. The separate Wishlist service remains manager-only: automatic approval review rejected its customer-visibility submission as a distinct access change; no bypass or retry occurred. Fresh native checkbox read confirms false. Explicit approval for that separate switch is requested. No new independent customer-role session or physical-device evidence is claimed. Real populated order/download/token/catalogue flows and successful account/address/password writes remain untested on production; do not manufacture customer records to imply proof. Native Woo and existing Wishlist remain authoritative.

Rollback: turn off only new Account visibility or deactivate RG REDLINE Account; all Woo customer/order/address/payment-token/download and existing Wishlist records remain. Do not restore the whole site/database or overwrite Access/Wishlist. Future work should read fresh source/live hashes and current Issue48/branch head before mutation.
