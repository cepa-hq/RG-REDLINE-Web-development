# RL44 access integration contract

Owned: rg-redline-access/ plugin, /access/ route family, native login URL filters, guest Woo account redirect and old form template replacement. Public API window.RGRedlineAccess.open(trigger,{redirect,mode}) after lazy loader; modes login/register/recover. Openers use same-origin login/account links, data-rgra-open or [rg_redline_access_button]. No dependency on internal RL38 functions.

RL38 retains wishlist plugin1.0.3, table, API, account endpoint and release flag. Its existing native wp_login integration must still execute after authentication. Account8 content and logged-in dashboard stay unchanged. No direct customer/wishlist database rewrite. Shared header/footer source is not claimed; delegate handlers adapt existing links.

Google is not connected; disabled transparent-logo button is explicit. Authentication operations remain same-origin native WordPress/Woo actions. Full-page no-JS forms are the fallback. Root CSS namespace #rg-access-root; global font face is the existing approved RLAccess font, otherwise no sitewide reset. New guest loader is small and only loads full visual assets after use.

No hard guarantee of platform undetectability, browser-crash impossibility, email arrival, exhaustive third-party login compatibility or continuous operation if the plugin is deactivated. Record actual evidence; preserve native admin/security functions. A further auth/MFA/SSO plugin requires a compatibility review rather than assuming this adapter covers it.
