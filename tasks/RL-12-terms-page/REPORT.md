# RL-12 Terms page release

Agent codex-redline-terms. Released 29 November 2026 India time, with the owner's explicit implementation authorisation. Issue #12. Task branch `agent/codex-redline-terms/rl-12-terms-page`, based on main `095c3b135178745e7f762ed114cd5d80c829b4e6`. No Git merge performed or required for the WordPress release.

## Live result

- https://rg-redline.com/terms-and-conditions/
- New WordPress page21, status publish, existing page-no-title template.
- One native core/html block, 165548 UTF-8 bytes.
- Exact live block SHA256 `516d95aa8899c83d6f58f6a8b390adfef956de269b3a6e29a7e4ed29971efe24`.
- Embedded Exo 2, 400 body / 600 headings and emphasis. Body 16px; heading silver #C4C8CD, consistent tracking and compact sizes. Weighted wordmark reused from About, expanded into a self-contained inline SVG path.
- 32 individual policy cards with illuminated strips and pointer-responsive borders. Searchable desktop navigator, native mobile modal navigator, smooth offset-aware anchors, green top progress and bottom-right progress/return-to-top control.
- Black background; no circuit canvas, animated circuitry, large media or external animation libraries. One CSS strip-light animation with pause and reduced-motion controls. JS works on scroll/resize/pointer events without a continuous rendering loop. Font and wordmark are embedded, so no third-party asset request is required for these page features.

## Content and incomplete launch work

The source is the owner's RG-REDLINE-Terms-and-Conditions-India.docx, prepared 28 November 2026. Source SHA256 `68ea6f1128611c84b440634bd34388bb0ed8a52601e3d960a25c63502b9ddf7f`. Only Part One customer policy is rendered; document cover commentary and Part Two owner research are excluded. No new marketing copy or policy rewrites.

All 142 policy headings/paragraphs, including the effective-date line, compare exactly to the DOCX, both before upload and in the anonymous rendered response. All 26 bracketed pending fields remain verbatim and are visually identified without additional visible policy wording. Global HTML editorial comment identifies the policy as incomplete. Each pending paragraph has a TODO comment. The site must retain search discouragement until legal identity, contacts, supporting policies, model/service approvals and legal review/effective date are completed under a separate authorised launch task.

## Validation actually performed

| Check | Result |
| --- | --- |
| Stored block | Exact hash and byte count matched after publication |
| Anonymous route | HTTP200; correct canonical; noindex,nofollow |
| Source text | All 142 policy paragraphs/headings match the DOCX exactly |
| Editor comments | Global incomplete-policy reminder and 26 inline TODO comments retained |
| Rendered JS | Exact source equality and syntax check passed; no WordPress && entity corruption |
| Desktop | Live page screenshot and DOM at 1363 viewport; no horizontal overflow |
| Anonymous responsive frames | Actual public page tested at 375, 390, 768 and 1280 CSS px; zero horizontal overflow |
| Typography | Exo 2; 16px body; weights400/600; silver headings; navigator14px |
| Navigation | Desktop GPS filter, mobile SOS filter, no-results state, selection and focus verified |
| Smooth offsets | Section13 landed below phone sticky bar; section11 below desktop bar |
| Keyboard | Search and native modal Escape dismissal; focus returned to opener; Control+End exercised |
| Progress | 100% at the bottom, active section32, return-to-top produced0% |
| Motion | Pause state verified in both layouts; CSS prefers-reduced-motion rules inspected |
| Isolation | Homepage14 and About19 hashes unchanged |

Mobile checks used actual public-page iframes with the specified viewport widths, not physical phones. OS reduced-motion emulation and device performance benchmarks were not run. Console errors observed belonged to the browser extension, not this page script. An early missing SVG symbol was corrected by embedding the original weighted path; final logo verified visually and as a populated SVG path.

## Scope and recovery

Only new page21 was created/updated. No shared templates, global CSS, header/footer/menu records, WooCommerce terms option, SEO options, plugins, themes, payment/customer/order/review data, homepage or About content were changed. Theme-shell spacing/header/footer overrides are restricted to body.page-id-21. Indexing settings were not changed; the existing noindex,nofollow safeguard remains.

Homepage14 retained SHA256 `042e8bb2e633d84d13b91012b1fb4f0b683001215deff58332b4d2ad28bd48a4`. About19 retained SHA256 `4e0bce0c9d594aad6d5e57216c38b8b4c60b6dfded37a40df36a572cdfff04dc`.

Before checkpoint: page21 was a newly created empty draft using page-no-title; empty content SHA256 e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855. Full target readbacks are retained in the task's local deployment folder; sensitive/general site backups are not committed. To reverse this task, freshly verify page ownership/revision, set only page21 to draft and, if necessary, clear only its content via the page tool's explicit clear field. Do not restore a database or other page. To restore the released design, use the exact canonical terms-native-block.html in this task folder after the same guards.

Page tools do not expose an atomic expected-hash precondition. Saves were serialised with fresh site URL and target hash checks immediately before writing. This is cooperative coordination, not a claim of a database lock.

Implementation complete; legal completion and Google launch remain pending by owner instruction. Release ownership is relinquished after the final ledger update. Leave the Issue/PR open for the owner's review; do not merge other work.
