<?php
if (!defined('ABSPATH')) { exit; }

final class RG_Redline_Account_Service {
    public static function own_order($id, $user_id) {
        if (!$user_id || (int) $user_id !== get_current_user_id() || !is_scalar($id) || !preg_match('/^[0-9]+$/D', (string) $id) || (int) $id < 1) { return false; }
        $order = wc_get_order((int) $id);
        return $order && (int) $order->get_customer_id() === (int) $user_id ? $order : false;
    }
    public static function wishlist_ids($user_id) {
        if (!$user_id || (int) $user_id !== get_current_user_id() || !class_exists('RG_Redline_Wishlist_Store') || !class_exists('RG_Redline_Wishlist') || !RG_Redline_Wishlist::enabled()) { return []; }
        $data = RG_Redline_Wishlist_Store::read($user_id);
        return is_wp_error($data) ? $data : $data['ids'];
    }
    public static function orders($user_id, $page = 1, $status = '', $search = '') {
        if (!$user_id || (int) $user_id !== get_current_user_id()) { return (object) ['orders'=>[], 'total'=>0, 'max_num_pages'=>0]; }
        $args = ['customer_id'=>(int) $user_id, 'paginate'=>true, 'limit'=>10, 'page'=>max(1, min(10000, (int) $page)), 'orderby'=>'date', 'order'=>'DESC'];
        if (isset(wc_get_order_statuses()['wc-' . $status])) { $args['status'] = $status; }
        if ($search !== '') {
            // An exact order ID lookup remains owner-bound, with no global search or email/key lookup.
            $found = self::own_order($search, $user_id);
            return (object) ['orders'=>$found && (!$status || $found->get_status() === $status) ? [$found] : [], 'total'=>$found ? 1 : 0, 'max_num_pages'=>1];
        }
        return wc_get_orders($args);
    }
    public static function order_image($order) {
        foreach ($order->get_items() as $item) { $product = $item->get_product(); if ($product) { return $product->get_image('woocommerce_thumbnail'); } }
        return wc_placeholder_img('woocommerce_thumbnail');
    }
    public static function initials($name) {
        $words = preg_split('/\s+/u', trim(wp_strip_all_tags($name)), -1, PREG_SPLIT_NO_EMPTY);
        $value = ''; foreach (array_slice($words ?: ['Account'], 0, 2) as $word) { $value .= function_exists('mb_substr') ? mb_substr($word, 0, 1) : substr($word, 0, 1); }
        return strtoupper($value);
    }
    public static function password_values($data) {
        $values = [];
        foreach (['password_current','password_1','password_2'] as $key) {
            if (!isset($data[$key]) || !is_string($data[$key])) { return new WP_Error('rgac_password_fields','Complete all password fields.'); }
            $values[$key] = wp_unslash($data[$key]);
        }
        if ($values['password_current'] === '' || strlen($values['password_current']) > 4096) { return new WP_Error('rgac_password_current','Enter your current password.'); }
        if (strlen($values['password_1']) < 12 || strlen($values['password_1']) > 128) { return new WP_Error('rgac_password_length','Use a new password with 12 to 128 characters.'); }
        if ($values['password_1'] !== $values['password_2']) { return new WP_Error('rgac_password_match','New passwords do not match.'); }
        return $values;
    }
    public static function change_password($user_id, $data) {
        // Nonce, permission and own-route checks also run at the entry point; repeat here so this method is safe in isolation.
        if (!$user_id || !is_user_logged_in() || (int) $user_id !== get_current_user_id()) { return new WP_Error('rgac_auth','Sign in again to change your password.'); }
        $nonce = isset($data['rgac-password-nonce']) && is_string($data['rgac-password-nonce']) ? wp_unslash($data['rgac-password-nonce']) : '';
        if (!wp_verify_nonce($nonce, 'rgac_change_password')) { return new WP_Error('rgac_nonce','Refresh this page before submitting the form.'); }
        $values = self::password_values($data); if (is_wp_error($values)) { return $values; }
        $user = get_userdata($user_id); if (!$user) { return new WP_Error('rgac_auth','Sign in again to change your password.'); }
        $limit_key = 'rgac_pw_' . (int) $user_id;
        $failures = (int) get_transient($limit_key);
        if ($failures >= 8) { return new WP_Error('rgac_rate','Wait a few minutes before trying again.'); }
        if (!wp_check_password($values['password_current'], $user->user_pass, $user_id)) { set_transient($limit_key, $failures + 1, 10 * MINUTE_IN_SECONDS); return new WP_Error('rgac_password_current','Your current password is incorrect.'); }
        if (hash_equals($values['password_current'], $values['password_1'])) { return new WP_Error('rgac_password_same','Choose a different new password.'); }
        $update = wp_update_user(['ID'=>(int) $user_id, 'user_pass'=>$values['password_1']]);
        if (is_wp_error($update)) { return new WP_Error('rgac_password_save','The password could not be changed. Please try again.'); }
        delete_transient($limit_key);
        // WordPress invalidates old password-derived sessions; re-establish only this browser's session.
        wp_set_current_user($user_id); wp_set_auth_cookie($user_id, false, is_ssl());
        do_action('rg_redline_account_password_changed', $user_id);
        return true;
    }
}
