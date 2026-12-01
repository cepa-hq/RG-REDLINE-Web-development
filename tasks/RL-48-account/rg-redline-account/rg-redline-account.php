<?php
/**
 * Plugin Name: RG REDLINE Account
 * Description: The approved cyan REDLINE customer account, backed by native WooCommerce and the existing Wishlist.
 * Version: 1.0.1
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: CEPA Group
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/account-service.php';
require_once __DIR__ . '/account-view.php';

final class RG_Redline_Account {
    const VERSION = '1.0.1';
    const OPTION = 'rg_redline_account_released';
    private static $screen = false;

    public static function boot() {
        add_action('init', [__CLASS__, 'endpoint']);
        add_filter('woocommerce_get_query_vars', function ($vars) { $vars['security'] = 'security'; return $vars; });
        add_action('template_redirect', [__CLASS__, 'preflight_forms'], 8);
        add_action('template_redirect', [__CLASS__, 'render'], 30);
        add_action('wp_enqueue_scripts', [__CLASS__, 'assets'], 100);
        add_filter('woocommerce_save_account_details_errors', [__CLASS__, 'validate_phone'], 10, 2);
        add_action('woocommerce_save_account_details', [__CLASS__, 'save_phone']);
        add_filter('wp_robots', function ($robots) { if (self::eligible()) { $robots['noindex'] = true; $robots['nofollow'] = true; } return $robots; });
        add_filter('pre_get_document_title', function ($title) { if (!self::$screen) { return $title; } $labels = ['overview'=>'My account','orders'=>'Orders','wishlist'=>'Wishlist','downloads'=>'Downloads','addresses'=>'Addresses','payments'=>'Payment methods','details'=>'Account details','security'=>'Security']; return (self::$screen['endpoint'] === 'view-order' ? 'Order details' : $labels[self::$screen['screen']]) . ' · REDLINE'; }, 100);
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
    }
    public static function endpoint() { add_rewrite_endpoint('security', EP_ROOT | EP_PAGES); }
    public static function activate() {
        if (!class_exists('WooCommerce')) { wp_die('Activate WooCommerce before activating REDLINE Account.'); }
        self::endpoint(); flush_rewrite_rules(false);
    }
    public static function deactivate() {
        global $wp_rewrite;
        $wp_rewrite->endpoints = array_values(array_filter($wp_rewrite->endpoints, function ($entry) { return ($entry[1] ?? '') !== 'security'; }));
        flush_rewrite_rules(false);
    }
    public static function enabled() {
        return class_exists('WooCommerce') && (get_option(self::OPTION, false) || current_user_can('manage_woocommerce'));
    }
    public static function eligible() {
        return !is_admin() && function_exists('is_account_page') && is_account_page() && is_user_logged_in() && self::enabled();
    }
    public static function route() {
        global $wp;
        $map = ['view-order'=>'orders', 'orders'=>'orders', 'downloads'=>'downloads', 'edit-address'=>'addresses', 'add-payment-method'=>'payments', 'payment-methods'=>'payments', 'delete-payment-method'=>'payments', 'set-default-payment-method'=>'payments', 'edit-account'=>'details', 'wishlist'=>'wishlist', 'security'=>'security'];
        foreach ($map as $endpoint => $screen) { if (isset($wp->query_vars[$endpoint])) { return ['screen'=>$screen, 'endpoint'=>$endpoint, 'value'=>$wp->query_vars[$endpoint]]; } }
        if (is_wc_endpoint_url('customer-logout') || is_wc_endpoint_url('lost-password')) { return false; }
        // Preserve extensions: unfamiliar account endpoints render through their native hook inside the same shell.
        $endpoint = WC()->query->get_current_endpoint();
        if ($endpoint && !isset($map[$endpoint])) { return ['screen'=>'details', 'endpoint'=>$endpoint, 'value'=>$wp->query_vars[$endpoint] ?? '']; }
        return ['screen'=>'overview', 'endpoint'=>'dashboard', 'value'=>''];
    }
    public static function url($screen, $value = '') {
        $endpoints = ['overview'=>'dashboard', 'orders'=>'orders', 'wishlist'=>'wishlist', 'downloads'=>'downloads', 'addresses'=>'edit-address', 'payments'=>'payment-methods', 'details'=>'edit-account', 'security'=>'security'];
        $endpoint = $endpoints[$screen] ?? $screen;
        return $endpoint === 'dashboard' ? wc_get_page_permalink('myaccount') : wc_get_endpoint_url($endpoint, $value, wc_get_page_permalink('myaccount'));
    }
    public static function logout_url() { return wc_logout_url(wc_get_page_permalink('myaccount')); }
    public static function preflight_forms() {
        if (!self::eligible() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { return; }
        $form = isset($_POST['rgac_form']) && is_string($_POST['rgac_form']) ? sanitize_key(wp_unslash($_POST['rgac_form'])) : '';
        if (!$form) { return; }
        $route = self::route();
        $allowed = ['profile'=>['save-account-details-nonce','save_account_details','details'], 'address'=>['woocommerce-edit-address-nonce','woocommerce-edit_address','addresses'], 'password'=>['rgac-password-nonce','rgac_change_password','security']];
        if (!isset($allowed[$form])) { return; }
        [$key, $action, $screen] = $allowed[$form];
        $nonce = isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
        if (!$route || $route['screen'] !== $screen || !wp_verify_nonce($nonce, $action)) {
            wc_add_notice('Refresh this page before submitting the form.', 'error');
            $_POST['action'] = 'rgac_invalid'; return;
        }
        foreach ($_POST as $key => $value) {
            if (is_array($value) && ($key === 'account_email' || $key === 'account_first_name' || $key === 'account_last_name' || $key === 'account_display_name' || strpos($key, 'password_') === 0 || strpos($key, 'billing_') === 0 || strpos($key, 'shipping_') === 0)) {
                wc_add_notice('Check the form fields and submit again.', 'error'); $_POST['action'] = 'rgac_invalid'; return;
            }
        }
        if ($form === 'password') {
            $result = RG_Redline_Account_Service::change_password(get_current_user_id(), $_POST);
            if (is_wp_error($result)) { wc_add_notice($result->get_error_message(), 'error'); }
            else { wc_add_notice('Password changed.', 'success'); wp_safe_redirect(self::url('security')); exit; }
        }
    }
    public static function is_profile_post() {
        return is_user_logged_in() && isset($_POST['rgac_form']) && $_POST['rgac_form'] === 'profile' && isset($_POST['save-account-details-nonce']) && is_string($_POST['save-account-details-nonce']) && wp_verify_nonce(wp_unslash($_POST['save-account-details-nonce']), 'save_account_details');
    }
    public static function validate_phone($errors, $user) {
        if (!self::is_profile_post() || (int) $user->ID !== get_current_user_id()) { return; }
        $phone = isset($_POST['account_phone']) && is_string($_POST['account_phone']) ? wc_clean(wp_unslash($_POST['account_phone'])) : '';
        if ($phone !== '' && (!wc_is_valid_phone($phone) || strlen($phone) > 30)) { $errors->add('rgac_phone', 'Enter a valid phone number.'); }
    }
    public static function save_phone($user_id) {
        if (!self::is_profile_post() || (int) $user_id !== get_current_user_id() || !isset($_POST['account_phone']) || !is_string($_POST['account_phone'])) { return; }
        $phone = wc_clean(wp_unslash($_POST['account_phone']));
        if ($phone !== '' && (!wc_is_valid_phone($phone) || strlen($phone) > 30)) { return; }
        $customer = new WC_Customer($user_id); $customer->set_billing_phone($phone); $customer->save();
    }
    public static function assets() {
        if (!self::$screen) { return; }
        $base = plugin_dir_url(__FILE__) . 'assets/';
        wp_enqueue_style('rg-redline-account-font', $base . 'font.css', [], self::VERSION);
        wp_enqueue_style('rg-redline-account', $base . 'account.css', ['rg-redline-account-font'], self::VERSION);
        wp_enqueue_script('rg-redline-account-artwork', $base . 'artwork.js', [], self::VERSION, ['in_footer'=>true, 'strategy'=>'defer']);
        $deps = ['rg-redline-account-artwork'];
        if (class_exists('RG_Redline_Wishlist') && RG_Redline_Wishlist::enabled()) { $deps[] = 'rg-redline-wishlist'; }
        wp_enqueue_script('rg-redline-account', $base . 'account.js', $deps, self::VERSION, ['in_footer'=>true, 'strategy'=>'defer']);
        wp_add_inline_script('rg-redline-account', 'window.RGAccountConfig=' . wp_json_encode([
            'screen'=>self::$screen['screen'], 'wishlistRoot'=>class_exists('RG_Redline_Wishlist') ? rest_url(RG_Redline_Wishlist::NS . '/') : '',
            'nonce'=>wp_create_nonce('wp_rest'), 'shop'=>wc_get_page_permalink('shop'), 'logout'=>self::logout_url(),
        ]) . ';', 'before');
        // Keep the existing shared heart/store/controller, only remove the superseded wishlist page stylesheet.
        wp_dequeue_style('rg-redline-wishlist-page');
        if (self::$screen['endpoint'] === 'edit-address') { wp_enqueue_script('wc-country-select'); wp_enqueue_script('wc-address-i18n'); }
        if (self::$screen['endpoint'] === 'add-payment-method') { wp_enqueue_script('wc-add-payment-method'); }
    }
    public static function render() {
        if (!self::eligible()) { return; }
        $route = self::route(); if (!$route) { return; }
        self::$screen = $route;
        wc_nocache_headers(); header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0'); header('Vary: Cookie', false); header('X-Robots-Tag: noindex, nofollow'); header('Referrer-Policy: same-origin');
        show_admin_bar(false);
        remove_action('wp_head', '_wp_render_title_tag', 1);
        $view = new RG_Redline_Account_View($route);
        if ($route['endpoint'] === 'view-order' && !RG_Redline_Account_Service::own_order($route['value'], get_current_user_id())) { status_header(404); }
        if ($route['endpoint'] === 'edit-address' && $route['value'] !== '' && !in_array($route['value'], ['billing','shipping'], true)) { status_header(404); }
        require __DIR__ . '/templates/document.php';
        exit;
    }
    public static function admin_menu() { add_submenu_page('woocommerce', 'REDLINE Account', 'REDLINE Account', 'manage_woocommerce', 'rg-redline-account', [__CLASS__, 'admin']); }
    public static function admin() {
        if (!current_user_can('manage_woocommerce')) { return; }
        if (isset($_POST['rgac_visibility'])) { check_admin_referer('rgac_visibility'); update_option(self::OPTION, isset($_POST['released']) && $_POST['released'] === '1', false); echo '<div class="notice notice-success"><p>Account visibility saved.</p></div>'; }
        echo '<div class="wrap"><h1>REDLINE Account</h1><p>The approved account design is visible to administrators and shop managers while customer visibility is off. Existing customer data stays under WooCommerce and the Wishlist plugin.</p><p>Check the new central-artwork animation in real iPhone Safari, including rapid down/up scrolling, before customer release.</p><p><a class="button button-primary" href="' . esc_url(self::url('overview')) . '">Open My account</a></p><form method="post">';
        wp_nonce_field('rgac_visibility'); echo '<label><input type="checkbox" name="released" value="1" ' . checked((bool) get_option(self::OPTION, false), true, false) . '> Show the new account design to all signed-in customers</label><p><button class="button" name="rgac_visibility" value="1">Save visibility</button></p></form><p>Wishlist availability is controlled separately by the existing REDLINE Wishlist setting. Rollback: turn this option off or deactivate only REDLINE Account. Customer, order, payment-token and wishlist data are retained.</p></div>';
    }
}
RG_Redline_Account::boot();
register_activation_hook(__FILE__, ['RG_Redline_Account','activate']);
register_deactivation_hook(__FILE__, ['RG_Redline_Account','deactivate']);
