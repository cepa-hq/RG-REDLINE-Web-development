# RG REDLINE Frontend — RL50

Applies REDLINE identity to the remaining native storefront/fallback pages while keeping WordPress, WooCommerce and their native commerce blocks as infrastructure. It replaces only known stock header/footer template-part output, removes the public admin toolbar and generator/legacy-editor metadata, and styles the real native page/mini-cart/checkout controls in graphite/cyan/Exo 2. No version/path rewriting, REST blocking, role changes, alternate authentication or output-buffer substitutions.

The already custom Home14/About19/Terms21/Privacy3/Shipping28/Returns9 designs are retained; their previously CSS-hidden stock header/footer parts are omitted rather than emitted. Account and Access documents retain their own shells. No page/template database content is overwritten. The new renderer has no manager-only feature gate. Deactivate only this plugin to restore underlying template presentation without losing records.

Owner standing instruction of 1 December 2026: requested website implementation is for everyone in its intended audience, never manager-only testing. Normal account authentication/private-data permissions remain. Source rule updates are scoped to AGENTS.md, architecture and browser-stability guidance. Explicit preview-only requests remain previews. Actual device testing limits must still be recorded; they do not introduce an extra release/permission hold.

Existing Account1.0.1 and Wishlist1.0.3 customer-availability switches are both true, verified through native visibility forms/fresh GET. This task does not edit their source/store/controller or any saved lists. Private APIs still require the current account and nonce. The store's existing coming-soon and indexing/payment settings remain unchanged: branding the existing hold screen does not launch unfinished store infrastructure.

The native mini-cart block is preserved, including its Store API/drawer/totals/actions. Cart/Checkout block markup, payment providers, orders and customer records are untouched. This work removes recognisable stock presentation/credits; a developer inspecting assets/network/source may still identify WordPress. Do not promise technical undetectability.

Run build.py for a deterministic ZIP/manifest and assembled source candidate. Tests: PHP syntax and tests/backend.php (50 isolated assertions), node --test tests/interface.test.cjs (2 jsdom cases), and repository source-stability guard. JS tests use jsdom26.1.0 as a dev dependency only. Actual WordPress/native-block/device validation is separate; see CHECKPOINT.md.

Source/coordination: https://github.com/cepa-hq/RG-REDLINE-Web-development/issues/50, branch agent/codex-redline-frontend/rl-50-frontend. No PR merge implied by live deployment. Baseline main1750cfe768ad9a88f6863e47e20a922381a600c4.

Search baseline exposed complete animated native HTML documents inside search results (988158 response bytes, multiple page roots and inline scripts/styles). The scoped core/post-content result filter retains native titles/query/pagination but emits only a safe actual-page link while is_search. Original page content is untouched. New scope/escaping regressions included in50 assertions; live desktop and phone-width verification is complete; physical-device limits remain documented.
