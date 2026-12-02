# RL60 public release completion

Agent codex-redline-exit.2December2026, Asia/Kolkata. Refs #60. Final production1.0.10 from runtime05db72363fbe3b10c326fd89e7a8c19515cbfa26. Owner explicitly requests first-departure jerk correction on all screens; standing public availability applies. Only header CSS/JS/PHP patch version changed. Existing graphics, upper strip, page themes,260ms/.9s return, policy optimizations, native cart/auth/account and all9original page bodies/metadata remain intact.

The first departure is now normal document flow. No fixed capsule or JS translation simulates that scroll. Once the original header is fully offscreen, the existing capsule becomes viewport-fixed while hidden and performs the accepted delayed return. Cached geometry and deduplicated writes remain; only the last8px/14px before the top uses the accepted alignment before natural-flow handoff. No global body/overflow reset and no duplicate logo/DOM instance.

The initial1.0.9 native-CSS-sticky attempt passed private Returns/About checks but failed the actual Home overflow wrapper (html/body hidden auto), leaving its header above view. It was immediately rolled back through the native updater to retained1.0.8. Health/log stayed clean. Final1.0.10 retains the compatible fixed return and was explicitly tested against Home's overflow. Do not deploy the archived1.0.9 candidate.

| Validation | Actual result |
| --- | --- |
| Automated |44PHP render/theme/cart assertions,7state cases,5departure DOM cases,12guard regressions, syntax and assembled guard pass |
| First-exit regression |100initial one-pixel events: style mutations100→0; no layout reads. DOM API evidence only, not real-device FPS |
| Widths |Private Home-like overflow candidate320/375/390/430/768/1024px native departure0px coordinate error; fixed return8px/10px |
| Actual phone layouts |Home,About,Terms,Privacy,Shipping,Returns,Account first-scroll12px→top4px at375px,0error; actual Home/policies/Account hold8px after400px scroll |
| Actual desktop |Home/About wheel19px→top5px at1348px,0error; fixed return10px; repeated top reset24px. Access preview also native/0error; its short desktop page has only56px scroll room |
| Responsive/controls |Live Returns320/375/390/430/768/1024px centered logo0px/no overflow.480px-short menu bottom461px, input keeps focus/no inert. Native cart open/settled Close and desktop search/Escape pass |
| Anchors/history |Actual Returns#returns-6 lands112.15625px, clear of98px header bottom; real back/forward preserves target/hash |
| Public preservation |13anonymous routes200 with correct single header/theme/logo/cart;7exact served asset hashes match; all9original page hashes and modified times unchanged |
| Health |Post-final-update async20good/5existing recommendations/0critical; PHP log unchanged3old entries1601bytes, timestamp2026-12-01T17:40:17Z. No site runtime errors observed; extension metadata errors excluded |

Exact1.0.10 ZIP582471bytes SHA256e16f6406ab549d284f5535d25f518ad8e5cb2ed442250c685640c7bcd7ccdfca, Git blobadfc0f39d5d507fe124b243493bef9a4de20b1cb verified against local bytes. Installed active plugin modified2026-12-02T06:11:51Z. All other plugin versions/modified times unchanged. Native cache purge completed; no CDN/object/minified purge. Diagnostic80 never published; exact content checked before recoverable Trash and test tab closed. Final live Home left available for first-scroll review.

Physical iPhone12 Safari unavailable. Responsive Chromium does not prove device/Safari performance; owner retest remains necessary. Actual phone software keyboard and populated purchase/payment/password flows were not exercised. No universal no-jank guarantee or device FPS claim.

Rollback only the retained exact1.0.8 header ZIP from RL58, never restore the database. No page/settings/customer/order changes. Source PR remains draft/unmerged; no other PR merged. Serialized release window ended, header/shared release ownership released, Issue open for source review. Requested website repair is public and complete.
