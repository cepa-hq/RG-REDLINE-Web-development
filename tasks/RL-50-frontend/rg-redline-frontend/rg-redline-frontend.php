<?php
/**
 * Plugin Name: RG REDLINE Frontend
 * Description: REDLINE storefront presentation and frontend identity, with native commerce and account behavior.
 * Version: 1.0.1
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: CEPA Group
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }

final class RG_Redline_Frontend {
    const VERSION = '1.0.1';

    public static function boot() {
        // Presentation applies to everyone. Authentication and data permissions are never changed here.
        add_filter('show_admin_bar', [__CLASS__, 'toolbar'], PHP_INT_MAX);
        add_action('template_redirect', [__CLASS__, 'prepare'], -110);
        add_filter('the_generator', [__CLASS__, 'generator'], PHP_INT_MAX);
        add_filter('render_block_core/template-part', [__CLASS__, 'part'], 100, 2);
        add_filter('render_block_core/post-content', [__CLASS__, 'search_result'], 100, 3);
        add_filter('body_class', [__CLASS__, 'body']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'assets'], 120);
        add_filter('gettext', [__CLASS__, 'copy'], 20, 3);
    }

    public static function toolbar($show) { return is_admin() ? $show : false; }
    public static function generator($value) { return is_admin() ? $value : ''; }
    public static function prepare() {
        if (is_admin()) { return; }
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', '_admin_bar_bump_cb');
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wlwmanifest_link');
    }

    public static function standard() {
        if (is_admin() || is_feed() || is_embed()) { return false; }
        if (function_exists('is_account_page') && is_account_page()) { return false; }
        global $wp;
        if (isset($wp->query_vars['rgra_access'])) { return false; }
        return !self::custom_page();
    }
    public static function custom_page() {
        // These published documents already have their approved, self-contained REDLINE shell.
        return !is_admin() && is_page(apply_filters('rg_redline_frontend_custom_page_ids', [14, 19, 21, 3, 28, 9]));
    }

    public static function body($classes) {
        if (!is_admin() && self::standard()) { $classes[] = 'rgf-standard'; }
        return $classes;
    }
    public static function assets() {
        if (!self::standard()) { return; }
        wp_enqueue_style('rg-redline-frontend-font', plugins_url('assets/font.css', __FILE__), [], self::VERSION);
        wp_enqueue_style('rg-redline-frontend', plugins_url('assets/frontend.css', __FILE__), ['rg-redline-frontend-font'], self::VERSION);
        wp_enqueue_script('rg-redline-frontend', plugins_url('assets/frontend.js', __FILE__), [], self::VERSION, ['in_footer'=>true, 'strategy'=>'defer']);
    }
    public static function url($name) {
        $commerce = ['shop'=>'shop', 'cart'=>'cart', 'account'=>'myaccount'];
        if (isset($commerce[$name]) && function_exists('wc_get_page_permalink')) { return wc_get_page_permalink($commerce[$name]); }
        $paths = ['home'=>'/', 'about'=>'/about/', 'wishlist'=>'/my-account/wishlist/', 'shipping'=>'/shipping-policy/', 'returns'=>'/returns-and-refunds/', 'privacy'=>'/privacy-policy/', 'terms'=>'/terms-and-conditions/'];
        return home_url($paths[$name] ?? '/');
    }
    public static function icon($name) {
        $shapes = [
            'arrow'=>'<path d="M4 12h15m-6-6 6 6-6 6"/>',
            'menu'=>'<path d="M4 7h16M4 12h16M4 17h16"/>',
            'heart'=>'<path d="m12 20-8.1-8.1a5 5 0 0 1 7.1-7.1l1 1 1-1a5 5 0 0 1 7.1 7.1Z"/>',
            'person'=>'<circle cx="12" cy="8" r="3.4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>',
            'lock'=>'<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>',
            'cart'=>'<path d="M3 4h2l2 11h12l2-8H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
        ];
        return '<svg class="rgf-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($shapes[$name] ?? $shapes['arrow']) . '</svg>';
    }
    public static function brand() {
        return '<a class="rgf-brand" href="' . esc_url(self::url('home')) . '" aria-label="RG REDLINE home"><img src="' . esc_url(plugins_url('assets/weighted-wordmark.svg', __FILE__)) . '" alt="Roun Groun" width="170" height="28"><span>R E D L I N E<i aria-hidden="true"></i></span></a>';
    }
    public static function navigation($label) {
        $html = '<nav class="rgf-links" aria-label="' . esc_attr($label) . '">';
        foreach (['shop'=>'Equipment', 'about'=>'About REDLINE', 'wishlist'=>'Wishlist'] as $key=>$name) {
            $html .= '<a href="' . esc_url(self::url($key)) . '">' . esc_html($name) . '</a>';
        }
        return $html . '</nav>';
    }
    public static function header($checkout = false) {
        $html = '<header class="rgf-header wp-block-template-part"><div class="rgf-header-inner">' . self::brand();
        if ($checkout) {
            return $html . '<span class="rgf-checkout-label">' . self::icon('lock') . ' Checkout</span><a class="rgf-account-link" href="' . esc_url(self::url('cart')) . '">Return to cart ' . self::icon('arrow') . '</a></div><span class="rgf-header-line" aria-hidden="true"></span></header>';
        }
        $html .= '<div class="rgf-desktop-nav">' . self::navigation('Main navigation') . '</div><div class="rgf-tools">';
        $html .= '<a class="rgf-tool rgf-wishlist-link" href="' . esc_url(self::url('wishlist')) . '" aria-label="Wishlist">' . self::icon('heart') . '</a>';
        $html .= '<a class="rgf-tool" href="' . esc_url(self::url('account')) . '" aria-label="My account">' . self::icon('person') . '</a>';
        // Keep the native mini-cart and its Store API updates, drawer, totals and checkout links.
        $cart = function_exists('do_blocks') && class_exists('WooCommerce') ? do_blocks('<!-- wp:woocommerce/mini-cart /-->') : '';
        $html .= $cart ? '<div class="rgf-native-cart">' . $cart . '</div>' : '<a class="rgf-tool" href="' . esc_url(self::url('cart')) . '" aria-label="Cart">' . self::icon('cart') . '</a>';
        $html .= '<details class="rgf-menu"><summary aria-label="Open navigation menu">' . self::icon('menu') . '</summary><div class="rgf-menu-panel"><span class="rgf-eyebrow">REDLINE / NAVIGATION</span>' . self::navigation('Mobile navigation') . '<a class="rgf-menu-account" href="' . esc_url(self::url('account')) . '">My account ' . self::icon('arrow') . '</a><a class="rgf-menu-account" href="' . esc_url(self::url('cart')) . '">Cart ' . self::icon('cart') . '</a></div></details>';
        return $html . '</div></div><span class="rgf-header-line" aria-hidden="true"></span></header>';
    }
    public static function footer() {
        $html = '<footer class="rgf-footer wp-block-template-part"><div class="rgf-footer-inner"><div class="rgf-footer-brand">' . self::brand() . '<span class="rgf-eyebrow">CEPA GROUP</span></div>';
        $groups = ['Explore'=>['shop'=>'Equipment', 'about'=>'About REDLINE', 'account'=>'My account', 'wishlist'=>'Wishlist'], 'Policies'=>['shipping'=>'Shipping', 'returns'=>'Returns & refunds', 'privacy'=>'Privacy', 'terms'=>'Terms & conditions']];
        foreach ($groups as $title=>$links) {
            $html .= '<nav class="rgf-footer-nav" aria-label="' . esc_attr($title) . '"><h2>' . esc_html($title) . '</h2>';
            foreach ($links as $key=>$label) { $html .= '<a href="' . esc_url(self::url($key)) . '">' . esc_html($label) . '</a>'; }
            $html .= '</nav>';
        }
        return $html . '</div><div class="rgf-footer-base"><span>RG REDLINE <i>/</i> CEPA GROUP</span><a href="' . esc_url(self::url('home')) . '">REDLINE HOME ' . self::icon('arrow') . '</a></div></footer>';
    }
    public static function part($content, $block) {
        if (is_admin()) { return $content; }
        $attrs = $block['attrs'] ?? [];
        $theme = $attrs['theme'] ?? '';
        if ($theme && !in_array($theme, ['twentytwentyfive', 'woocommerce/woocommerce', 'woocommerce'], true)) { return $content; }
        $slug = $attrs['slug'] ?? '';
        if (!self::standard()) {
            // Remove only the stock parts previously hidden by those custom documents' CSS.
            return self::custom_page() && in_array($slug, ['header', 'header-large-title', 'vertical-header', 'checkout-header', 'footer', 'footer-columns', 'footer-newsletter'], true) ? '' : $content;
        }
        if (in_array($slug, ['header', 'header-large-title', 'vertical-header', 'checkout-header'], true)) { return self::header($slug === 'checkout-header'); }
        if (in_array($slug, ['footer', 'footer-columns', 'footer-newsletter'], true)) { return self::footer(); }
        return $content;
    }
    public static function copy($translation, $original, $domain) {
        if (is_admin() || $domain !== 'woocommerce') { return $translation; }
        // Brand the existing store-hold screen without changing store visibility or making launch claims.
        if ($original === 'Great things are on the horizon') { return 'Equipment catalogue.'; }
        if ($original === 'Something big is brewing! Our store is in the works and will be launching soon!') { return 'The equipment catalogue is being prepared. Your REDLINE account remains available.'; }
        return $translation;
    }
    public static function search_result($html, $block, $instance) {
        if (is_admin() || !is_search()) { return $html; }
        // The stock search template embeds complete native HTML pages, including their scripts/styles.
        // Keep native result titles/query/pagination, and link to the actual document instead.
        $id = isset($instance->context['postId']) ? (int) $instance->context['postId'] : 0;
        $url = $id ? get_permalink($id) : '';
        return $url ? '<p class="rgf-search-link"><a href="' . esc_url($url) . '">View page ' . self::icon('arrow') . '</a></p>' : '';
    }
}
RG_Redline_Frontend::boot();
