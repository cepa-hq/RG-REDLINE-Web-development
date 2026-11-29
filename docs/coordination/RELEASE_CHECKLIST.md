# Scoped release checklist

Use for each website deployment; skip inapplicable items with a reason.

- [ ] Target domain/environment verified, authorization recorded and existing authorization reused.
- [ ] Related active tasks inspected; single release owner and release window recorded.
- [ ] Current source/live state matches baseline; unexpected changes resolved cooperatively.
- [ ] Exact reviewed artifact/commit/hash and shared dependencies recorded.
- [ ] Before checkpoint and scoped rollback available; no sensitive backups uploaded here.
- [ ] Only claimed pages/files/settings will change; other agents’ work preserved.
- [ ] No whole-database replacement without a separately reviewed, authorized migration plan.
- [ ] Applicable syntax/build, functional and commerce checks passed; unrun tests disclosed.
- [ ] Desktop/phone/tablet, keyboard and reduced-motion behavior checked.
- [ ] [Browser stability contract](../website/BROWSER_STABILITY.md) read; static guard run on exact final native HTML candidate; blockers resolved and rendering warnings reviewed against computed styles.
- [ ] Rapid scrolling down AND up, deep anchor entry, illustration exit/re-entry, back/forward and back-to-top tested; no crash/reload loop.
- [ ] Real iPhone Safari evidence recorded for new/changed animated graphics or scrolling/compositing behavior; device/OS/browser stated when known. If unavailable, retain draft/preview unless an owner-authorized diagnostic release explicitly records the gap and retest.
- [ ] Continuous visible motion, correct OS reduced-motion query, finite offscreen scheduling and bounded graphics buffers checked; no on-site pause controls or native SVG timing restarts.
- [ ] Errors, asset sizes/loading and animation overhead reviewed.
- [ ] WooCommerce variation/cart/checkout/order/payment behavior checked when affected.
- [ ] Correct domain/canonicals, robots/noindex, sitemap, icon and metadata checked.
- [ ] Environment-specific integrations, consent, cache and email/payment behavior checked when affected.
- [ ] Live smoke checks and exact release status recorded after deployment.
- [ ] Release claim ended and task checkpoint updated; review/close criteria assessed.

