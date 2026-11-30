<?php
/**
 * Plugin Name: RG REDLINE Wishlist
 * Description: Private account wishlists, guest saves and cyan wishlist controls for REDLINE.
 * Version: 1.0.3
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: CEPA Group
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/wishlist-store.php';
final class RG_Redline_Wishlist {
    const VERSION = '1.0.3';
    const NS = 'rg-redline-wishlist/v1';
    public static function boot() {
        add_action('init', [__CLASS__, 'endpoint']);
        add_action('rest_api_init', [__CLASS__, 'routes']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'assets']);
        add_action('template_redirect', function () { if (self::is_endpoint()) { nocache_headers(); } });
        add_filter('wp_robots', function ($robots) { if (self::is_endpoint()) { $robots['noindex'] = true; } return $robots; });
        add_filter('woocommerce_get_query_vars', function ($vars) { $vars['wishlist'] = 'wishlist'; return $vars; });
        add_filter('woocommerce_account_menu_items', [__CLASS__, 'menu']);
        add_action('woocommerce_account_wishlist_endpoint', [__CLASS__, 'render']);
        add_action('woocommerce_before_customer_login_form', [__CLASS__, 'guest_account']);
        add_action('woocommerce_after_shop_loop_item', [__CLASS__, 'loop_heart'], 7);
        add_action('woocommerce_single_product_summary', [__CLASS__, 'single_heart'], 35);
        add_filter('render_block_woocommerce/product-image', [__CLASS__, 'block_heart'], 10, 3);
        add_shortcode('rg_redline_wishlist', [__CLASS__, 'shortcode']);
        add_filter('body_class', [__CLASS__, 'body_class']);
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
        add_filter('wp_privacy_personal_data_exporters', [__CLASS__, 'exporter']);
        add_filter('wp_privacy_personal_data_erasers', [__CLASS__, 'eraser']);
        add_action('deleted_user', [__CLASS__, 'delete_user']);
    }
    public static function enabled() {
        return class_exists('WooCommerce') && (get_option('rg_redline_wishlist_released', false) || current_user_can('manage_woocommerce'));
    }
    public static function endpoint() { add_rewrite_endpoint('wishlist', EP_ROOT | EP_PAGES); }
    public static function activate() {
        global $wpdb;
        if (!class_exists('WooCommerce')) { wp_die('Activate WooCommerce before installing the REDLINE Wishlist.'); }
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $table = RG_Redline_Wishlist_Store::table();
        dbDelta("CREATE TABLE $table (user_id bigint(20) unsigned NOT NULL, product_ids longtext NOT NULL, revision bigint(20) unsigned NOT NULL DEFAULT 1, PRIMARY KEY  (user_id)) " . $wpdb->get_charset_collate() . ';');
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) !== $table) { wp_die('Wishlist storage could not be created. Please check database permissions before activation.'); }
        self::endpoint();
        flush_rewrite_rules(false);
    }
    public static function deactivate() {
        global $wp_rewrite;
        $wp_rewrite->endpoints = array_values(array_filter($wp_rewrite->endpoints, function ($endpoint) { return ($endpoint[1] ?? '') !== 'wishlist'; }));
        flush_rewrite_rules(false);
    }
    public static function account_url() { return wc_get_account_endpoint_url('wishlist'); }
    public static function is_endpoint() { return function_exists('is_account_page') && is_account_page() && is_wc_endpoint_url('wishlist'); }
    public static function menu($items) {
        if (!self::enabled()) { return $items; }
        $result = [];
        foreach ($items as $key => $label) {
            if ($key === 'customer-logout') { $result['wishlist'] = __('Wishlist', 'rg-redline-wishlist'); }
            $result[$key] = $label;
        }
        if (!isset($result['wishlist'])) { $result['wishlist'] = __('Wishlist', 'rg-redline-wishlist'); }
        return $result;
    }
    public static function body_class($classes) {
        if (self::enabled() && self::is_endpoint()) { $classes[] = 'rgwl-account-endpoint'; }
        return $classes;
    }
    public static function assets() {
        if (!self::enabled()) { return; }
        $base = plugin_dir_url(__FILE__) . 'assets/';
        // The shared controller is intentionally global: future custom product cards can use the same API.
        // It performs no network request until a heart, count, or wishlist view is present.
        wp_enqueue_style('rg-redline-wishlist-heart', $base . 'heart.css', [], self::VERSION);
        wp_enqueue_script('rg-redline-wishlist-store', $base . 'store.js', [], self::VERSION, ['in_footer' => true, 'strategy' => 'defer']);
        wp_enqueue_script('rg-redline-wishlist', $base . 'wishlist.js', ['rg-redline-wishlist-store'], self::VERSION, ['in_footer' => true, 'strategy' => 'defer']);
        wp_add_inline_script('rg-redline-wishlist-store', 'window.RGWishlistConfig=' . wp_json_encode([
            'root' => rest_url(self::NS . '/'),
            'nonce' => is_user_logged_in() ? wp_create_nonce('wp_rest') : '',
            'account' => is_user_logged_in(),
            'url' => self::account_url(),
            'shop' => wc_get_page_permalink('shop'),
            'limit' => RG_Redline_Wishlist_Store::LIMIT,
        ]) . ';', 'before');
        if (self::is_endpoint() || (is_singular() && has_shortcode(get_post_field('post_content', get_queried_object_id()), 'rg_redline_wishlist'))) {
            wp_enqueue_style('rg-redline-wishlist-page', $base . 'page.css', ['rg-redline-wishlist-heart'], self::VERSION);
        }
    }
    public static function product($id) {
        $p = wc_get_product($id);
        if ($p && $p->is_type('variation')) { $p = wc_get_product($p->get_parent_id()); }
        return ($p && $p->get_status() === 'publish' && $p->is_visible() && !post_password_required($p->get_id())) ? $p : false;
    }
    public static function card($p) {
        $price = html_entity_decode(wp_strip_all_tags($p->get_price_html()), ENT_QUOTES, get_bloginfo('charset'));
        return [
            'id' => $p->get_id(), 'name' => $p->get_name(), 'url' => $p->get_permalink(),
            'image' => wp_get_attachment_image_url($p->get_image_id(), 'woocommerce_thumbnail') ?: wc_placeholder_img_src('woocommerce_thumbnail'),
            'price' => $price ?: 'View product for price', 'price_value' => $p->get_price() === '' ? null : (float) wc_get_price_to_display($p),
            'stock' => $p->is_in_stock() ? ($p->is_on_backorder(1) ? 'Available on backorder' : 'In stock') : 'Currently out of stock',
            'in_stock' => $p->is_in_stock(), 'action' => $p->is_type('variable') ? 'Choose options' : 'View equipment',
        ];
    }
    public static function private_permission($request) {
        if (!self::enabled() || !is_user_logged_in()) { return new WP_Error('rgwl_login', 'Sign in again to access your account wishlist.', ['status' => 401]); }
        if (!wp_verify_nonce($request->get_header('X-WP-Nonce'), 'wp_rest')) { return new WP_Error('rgwl_nonce', 'Refresh this page to reconnect your wishlist.', ['status' => 403]); }
        return true;
    }
    public static function public_permission() { return self::enabled(); }
    public static function response($data) {
        $r = new WP_REST_Response($data);
        $r->header('Cache-Control', 'private, no-store, max-age=0');
        $r->header('Vary', 'Cookie');
        return $r;
    }
    public static function routes() {
        register_rest_route(self::NS, '/items', [
            ['methods' => 'GET', 'permission_callback' => [__CLASS__, 'private_permission'], 'callback' => function () { $data = RG_Redline_Wishlist_Store::read(get_current_user_id()); return is_wp_error($data) ? $data : self::response($data); }],
            ['methods' => 'POST', 'permission_callback' => [__CLASS__, 'private_permission'], 'callback' => [__CLASS__, 'change']],
        ]);
        register_rest_route(self::NS, '/merge', ['methods' => 'POST', 'permission_callback' => [__CLASS__, 'private_permission'], 'callback' => [__CLASS__, 'merge']]);
        register_rest_route(self::NS, '/products', ['methods' => 'POST', 'permission_callback' => [__CLASS__, 'public_permission'], 'callback' => [__CLASS__, 'products']]);
    }
    public static function ids($raw, $max) {
        if (!is_array($raw) || count($raw) > $max) { return new WP_Error('rgwl_ids', 'Please send a shorter list of product IDs.', ['status' => 400]); }
        $ids = [];
        foreach ($raw as $id) {
            if (!is_int($id) || $id < 1) { return new WP_Error('rgwl_id', 'A product ID must be a positive integer.', ['status' => 400]); }
            $ids[] = $id;
        }
        return array_values(array_unique($ids));
    }
    public static function change($request) {
        $body = $request->get_json_params();
        if (!is_array($body) || !isset($body['product_id']) || !array_key_exists('saved', $body) || !is_bool($body['saved'])) {
            return new WP_Error('rgwl_input', 'Choose a product and whether to save it.', ['status' => 400]);
        }
        $ids = self::ids([$body['product_id']], 1);
        if (is_wp_error($ids)) { return $ids; }
        $id = $ids[0];
        if ($body['saved']) {
            $p = self::product($id);
            if (!$p) { return new WP_Error('rgwl_product', 'This product is not available to save.', ['status' => 404]); }
            $id = $p->get_id();
        }
        $result = RG_Redline_Wishlist_Store::mutate(get_current_user_id(), $body['saved'] ? [$id] : [], $body['saved'] ? [] : [$id]);
        return is_wp_error($result) ? $result : self::response($result);
    }
    public static function merge($request) {
        $body = $request->get_json_params();
        $ids = self::ids(is_array($body) ? ($body['ids'] ?? null) : null, RG_Redline_Wishlist_Store::LIMIT);
        if (is_wp_error($ids)) { return $ids; }
        $valid = []; $rejected = [];
        foreach ($ids as $id) { $p = self::product($id); if ($p) { $valid[] = $p->get_id(); } else { $rejected[] = $id; } }
        $result = RG_Redline_Wishlist_Store::mutate(get_current_user_id(), $valid, []);
        if (is_wp_error($result)) { return $result; }
        $result['rejected'] = $rejected;
        return self::response($result);
    }
    public static function products($request) {
        $body = $request->get_json_params();
        $ids = self::ids(is_array($body) ? ($body['ids'] ?? null) : null, 40);
        if (is_wp_error($ids)) { return $ids; }
        $items = [];
        foreach ($ids as $id) { $p = self::product($id); if ($p) { $items[] = self::card($p); } }
        return self::response(['products' => $items]);
    }
    public static function heart($id, $label = false) {
        $p = self::product($id);
        if (!self::enabled() || !$p) { return ''; }
        return '<button type="button" class="rgwl-heart' . ($label ? ' rgwl-heart--label' : '') . '" data-rg-wishlist-id="' . esc_attr($p->get_id()) . '" data-rg-wishlist-name="' . esc_attr($p->get_name()) . '" aria-label="' . esc_attr('Save ' . $p->get_name() . ' to wishlist') . '" aria-pressed="false">' . self::heart_svg() . ($label ? '<span>Save to wishlist</span>' : '') . '</button>';
    }
    public static function heart_svg() { return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>'; }
    public static function loop_heart() { global $product; if ($product) { echo self::heart($product->get_id()); } }
    public static function single_heart() { global $product; if ($product) { echo self::heart($product->get_id(), true); } }
    public static function block_heart($html, $block, $instance) {
        if (!self::enabled()) { return $html; }
        $id = isset($instance->context['postId']) ? $instance->context['postId'] : ($instance->context['productId'] ?? 0);
        $heart = self::heart((int) $id);
        return $heart ? '<div class="rgwl-product-image">' . $html . $heart . '</div>' : $html;
    }
    public static function guest_account() { if (self::is_endpoint() && self::enabled()) { self::render(); } }
    public static function shortcode() { ob_start(); self::render(); return ob_get_clean(); }
    public static function render() {
        if (!self::enabled()) { echo '<p>Your wishlist will be available here soon.</p>'; return; }
        $logo = plugin_dir_url(__FILE__) . 'assets/weighted-wordmark.svg?ver=' . self::VERSION;
        $shop = wc_get_page_permalink('shop');
        require __DIR__ . '/view.php';
    }
    public static function admin_menu() { add_submenu_page('woocommerce', 'REDLINE Wishlist', 'REDLINE Wishlist', 'manage_woocommerce', 'rg-redline-wishlist', [__CLASS__, 'admin']); }
    public static function admin() {
        if (!current_user_can('manage_woocommerce')) { return; }
        if (isset($_POST['rgwl_release'])) {
            check_admin_referer('rgwl_release');
            update_option('rg_redline_wishlist_released', isset($_POST['released']) && $_POST['released'] === '1', false);
            echo '<div class="notice notice-success"><p>Wishlist visibility saved.</p></div>';
        }
        echo '<div class="wrap"><h1>REDLINE Wishlist</h1><p>Preview mode: only shop managers and administrators can see or use this feature. Account and guest data are stored separately.</p><p>Release only after the new animated page has been checked in real iPhone Safari, including rapid scrolling down and up.</p><p><a class="button button-primary" href="' . esc_url(self::account_url()) . '">Open wishlist preview</a></p><form method="post">';
        wp_nonce_field('rgwl_release');
        echo '<label><input type="checkbox" name="released" value="1" ' . checked((bool) get_option('rg_redline_wishlist_released'), true, false) . '> Make wishlist available to all customers</label><p><button class="button" name="rgwl_release" value="1">Save visibility</button></p></form><p>Rollback: disable visibility here, or deactivate this plugin. Saved lists are preserved. No account page content is replaced.</p></div>';
    }
    public static function exporter($items) { $items['rg-redline-wishlist'] = ['exporter_friendly_name' => 'REDLINE wishlist', 'callback' => [__CLASS__, 'export_data']]; return $items; }
    public static function eraser($items) { $items['rg-redline-wishlist'] = ['eraser_friendly_name' => 'REDLINE wishlist', 'callback' => [__CLASS__, 'erase_data']]; return $items; }
    public static function export_data($email, $page = 1) {
        $user = get_user_by('email', $email); $data = [];
        if ($user) { $list = RG_Redline_Wishlist_Store::read($user->ID); if (is_wp_error($list)) { return $list; } if ($list['ids']) { $data[] = ['group_id' => 'rg-redline-wishlist', 'group_label' => 'REDLINE wishlist', 'item_id' => 'rgwl-' . $user->ID, 'data' => [['name' => 'Saved product IDs', 'value' => implode(', ', $list['ids'])]]]; } }
        return ['data' => $data, 'done' => true];
    }
    public static function erase_data($email, $page = 1) {
        $user = get_user_by('email', $email); $removed = $user ? self::delete_user($user->ID) : false;
        if ($user && $removed === false) { return ['items_removed' => false, 'items_retained' => true, 'messages' => ['The wishlist could not be erased. Please retry the erasure request.'], 'done' => true]; }
        return ['items_removed' => (bool) $removed, 'items_retained' => false, 'messages' => [], 'done' => true];
    }
    public static function delete_user($id) { global $wpdb; return $wpdb->delete(RG_Redline_Wishlist_Store::table(), ['user_id' => (int) $id], ['%d']); }
}
RG_Redline_Wishlist::boot();
register_activation_hook(__FILE__, ['RG_Redline_Wishlist', 'activate']);
register_deactivation_hook(__FILE__, ['RG_Redline_Wishlist', 'deactivate']);
