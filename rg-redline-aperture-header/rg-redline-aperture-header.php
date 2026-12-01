<?php
/**
 * Plugin Name: RG REDLINE Header
 * Description: Float header with internal page colours and smooth delayed sticky return.
 * Version: 1.0.6
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: CEPA Group
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }

final class RG_Redline_Aperture_Header {
    const VERSION = '1.0.6';
    private static $rendered = false;
    private static $cart = null;

    public static function boot() {
        add_action('wp_enqueue_scripts', [__CLASS__, 'assets'], 130);
        add_action('wp_body_open', [__CLASS__, 'render'], 15);
        add_filter('body_class', [__CLASS__, 'body']);
    }
    public static function eligible() {
        return !is_admin() && !is_feed() && !is_embed() &&
            !(function_exists('wp_doing_ajax') && wp_doing_ajax()) &&
            !(defined('REST_REQUEST') && REST_REQUEST);
    }
    public static function themes() {
        return ['cyan'=>'#65edf6', 'green'=>'#b7f5d3', 'amber'=>'#ffbf00', 'red'=>'#f04444'];
    }
    public static function theme() {
        // Internal flag only: never read from URL parameters, cookies or a visitor colour picker.
        $page_id = get_queried_object_id();
        $theme = is_page([3, 9, 21, 28, 'privacy-policy', 'returns-and-refunds', 'terms-and-conditions', 'shipping-policy']) ? 'green' : (is_page([14, 19, 'about']) ? 'red' : 'cyan');
        $override = is_singular() ? get_post_meta($page_id, '_rg_redline_header_theme', true) : '';
        if (is_string($override) && isset(self::themes()[$override])) { $theme = $override; }
        $candidate = apply_filters('rg_redline_header_theme', $theme, $page_id);
        return is_string($candidate) && isset(self::themes()[$candidate]) ? $candidate : $theme;
    }
    public static function body($classes) {
        if (self::eligible()) { $classes[] = 'rgah-enabled'; }
        return $classes;
    }
    public static function assets() {
        if (!self::eligible()) { return; }
        // Render before wp_head prints styles/import maps. Rendering a module block
        // for the first time in wp_body_open leaves its module imports unresolved.
        self::cart_html();
        // Custom documents are outside the theme's parsed block tree. Explicitly
        // enqueue registered native styles instead of hard-coding Woo asset paths.
        if (class_exists('WP_Block_Type_Registry')) {
            foreach (WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block) {
                if (strpos($name, 'woocommerce/') !== 0 || strpos($name, 'mini-cart') === false) { continue; }
                foreach (array_merge($block->style_handles ?? [], $block->view_style_handles ?? []) as $handle) {
                    wp_enqueue_style($handle);
                }
            }
        }
        wp_enqueue_style('rg-redline-aperture', plugins_url('assets/header.css', __FILE__), [], self::VERSION);
        wp_enqueue_script('rg-redline-aperture', plugins_url('assets/header.js', __FILE__), [], self::VERSION, ['in_footer'=>true, 'strategy'=>'defer']);
    }
    public static function cart_html() {
        if (self::$cart !== null) { return self::$cart; }
        $checkout_route = (function_exists('is_cart') && is_cart()) || (function_exists('is_checkout') && is_checkout());
        if (!$checkout_route && function_exists('do_blocks') && function_exists('WC') && class_exists('WP_Block_Type_Registry') && WP_Block_Type_Registry::get_instance()->is_registered('woocommerce/mini-cart')) {
            self::$cart = do_blocks('<!-- wp:woocommerce/mini-cart {"hasHiddenPrice":true,"iconColorValue":"#d9e0e5","cartAndCheckoutRenderStyle":"link"} /-->');
        }
        // Woo may intentionally return no block for guests while the store is held.
        // Keep the header complete with a link to its existing native cart route.
        if (!is_string(self::$cart) || trim(self::$cart) === '') {
            self::$cart = '<a class="rgah-control" href="' . esc_url(self::url('cart')) . '" aria-label="Open cart">' . self::icon('bag') . '</a>';
        }
        return self::$cart;
    }
    public static function url($name) {
        $commerce = ['shop'=>'shop', 'cart'=>'cart', 'account'=>'myaccount'];
        if (isset($commerce[$name]) && function_exists('wc_get_page_permalink')) {
            $url = wc_get_page_permalink($commerce[$name]);
            if ($url && $url !== '-1') { return $url; }
        }
        $paths = ['home'=>'/', 'shop'=>'/shop/', 'cart'=>'/cart/', 'account'=>'/my-account/', 'about'=>'/about/', 'wishlist'=>'/my-account/wishlist/', 'shipping'=>'/shipping-policy/', 'returns'=>'/returns-and-refunds/', 'privacy'=>'/privacy-policy/', 'terms'=>'/terms-and-conditions/'];
        return home_url($paths[$name] ?? '/');
    }
    public static function icon($name) {
        $paths = [
            'menu'=>'<path d="M4 7h16M4 12h12M4 17h16"/>',
            'person'=>'<circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>',
            'heart'=>'<path d="m12 20-8-8a5 5 0 0 1 7-7l1 1 1-1a5 5 0 0 1 7 7Z"/>',
            'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
            'cart'=>'<path d="M3 4h2l2 11h12l2-8H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
            'bag'=>'<path d="M5 7h14l1 14H4L5 7Z"/><path d="M8 7V5a4 4 0 0 1 8 0v2"/>',
            'chevron'=>'<path d="m8 10 4 4 4-4"/>',
        ];
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($paths[$name] ?? '') . '</svg>';
    }
    private static function links($keys) {
        $labels = ['shop'=>'Equipment', 'about'=>'About REDLINE', 'wishlist'=>'Wishlist', 'account'=>'My account', 'shipping'=>'Shipping policy', 'returns'=>'Returns & refunds', 'privacy'=>'Privacy policy', 'terms'=>'Terms & conditions'];
        foreach ($keys as $key) {
            echo '<a href="' . esc_url(self::url($key)) . '">' . esc_html($labels[$key]) . '</a>';
        }
    }
    public static function render() {
        if (!self::eligible() || self::$rendered) { return; }
        self::$rendered = true;
        $theme = self::theme();
        $logo = plugins_url('assets/redline-' . $theme . '.svg', __FILE__);
        ?>
        <header id="rgah-header" class="rgah-header" data-rgah-theme="<?php echo esc_attr($theme); ?>" style="--rgah-accent:<?php echo esc_attr(self::themes()[$theme]); ?>">
          <div class="rgah-float-shell"><span class="rgah-trace" aria-hidden="true"></span>
          <div class="rgah-row">
            <div class="rgah-left">
              <details class="rgah-menu rgah-popover"><summary class="rgah-control" role="button" aria-label="Open navigation menu"><?php echo self::icon('menu'); ?></summary><nav class="rgah-panel rgah-menu-panel" aria-label="Main navigation"><?php self::links(['shop','about','wishlist','account','shipping','returns','privacy','terms']); ?><form class="rgah-search-form rgah-mobile-search" role="search" action="<?php echo esc_url(home_url('/')); ?>" method="get"><label for="rgah-mobile-query">Search REDLINE</label><div><input id="rgah-mobile-query" name="s" type="search" placeholder="Search equipment" required><button type="submit" aria-label="Search"><?php echo self::icon('search'); ?></button></div></form></nav></details>
              <nav class="rgah-desktop-nav" aria-label="Equipment"><?php self::links(['shop']); ?></nav>
            </div>
            <a class="rgah-logo" href="<?php echo esc_url(self::url('home')); ?>" aria-label="REDLINE home"><img src="<?php echo esc_url($logo); ?>?ver=<?php echo esc_attr(self::VERSION); ?>" alt="REDLINE" width="1240" height="307" loading="eager" fetchpriority="high" decoding="async"></a>
            <div class="rgah-tools">
              <details class="rgah-search rgah-popover"><summary class="rgah-control" role="button" aria-label="Open search"><?php echo self::icon('search'); ?></summary><form class="rgah-panel rgah-search-form" role="search" action="<?php echo esc_url(home_url('/')); ?>" method="get"><label for="rgah-query">Search REDLINE</label><div><input id="rgah-query" name="s" type="search" placeholder="Search equipment" required><button type="submit" aria-label="Search"><?php echo self::icon('search'); ?></button></div></form></details>
              <a class="rgah-control rgah-wishlist" href="<?php echo esc_url(self::url('wishlist')); ?>" aria-label="Wishlist"><?php echo self::icon('heart'); ?></a>
              <a class="rgah-control rgah-account" href="<?php echo esc_url(self::url('account')); ?>" aria-label="My account"><?php echo self::icon('person'); ?></a>
              <div class="rgah-cart"><?php echo self::cart_html(); ?></div>
            </div>
          </div><span class="rgah-bottom-light" aria-hidden="true"></span></div>
        </header>
        <?php
    }
}
RG_Redline_Aperture_Header::boot();
