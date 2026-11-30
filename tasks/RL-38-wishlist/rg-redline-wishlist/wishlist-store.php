<?php
if (!defined('ABSPATH')) { exit; }
/** One row per account; versioned compare-and-swap prevents lost updates across tabs. */
final class RG_Redline_Wishlist_Store {
    const LIMIT = 200;
    public static function table() { global $wpdb; return $wpdb->prefix . 'rg_redline_wishlists'; }
    public static function read($user_id) {
        global $wpdb;
        $row = $wpdb->get_row($wpdb->prepare('SELECT product_ids, revision FROM ' . self::table() . ' WHERE user_id = %d', $user_id), ARRAY_A);
        if (!empty($wpdb->last_error)) { return new WP_Error('rgwl_storage', 'Your wishlist could not be loaded. Please try again.', ['status' => 503]); }
        $ids = $row ? json_decode($row['product_ids'], true) : [];
        $ids = is_array($ids) ? array_values(array_unique(array_filter($ids, function ($id) { return is_int($id) && $id > 0; }))) : [];
        return ['ids' => $ids, 'revision' => $row ? (int) $row['revision'] : 0];
    }
    public static function mutate($user_id, $add, $remove) {
        global $wpdb;
        if ($user_id < 1) { return new WP_Error('rgwl_login', 'Please sign in.', ['status' => 401]); }
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $old = self::read($user_id);
            if (is_wp_error($old)) { return $old; }
            $next = array_values(array_diff($old['ids'], $remove));
            foreach ($add as $id) { if (!in_array($id, $next, true)) { $next[] = $id; } }
            if (count($next) > self::LIMIT) { return new WP_Error('rgwl_limit', 'Your wishlist can hold 200 items. Remove one to make room.', ['status' => 409]); }
            if ($next === $old['ids']) { return $old; }
            $encoded = wp_json_encode($next);
            if ($old['revision'] === 0) {
                $done = $wpdb->query($wpdb->prepare('INSERT IGNORE INTO ' . self::table() . ' (user_id, product_ids, revision) VALUES (%d, %s, 1)', $user_id, $encoded));
            } else {
                $done = $wpdb->query($wpdb->prepare('UPDATE ' . self::table() . ' SET product_ids = %s, revision = revision + 1 WHERE user_id = %d AND revision = %d', $encoded, $user_id, $old['revision']));
            }
            if ($done === false) { return new WP_Error('rgwl_storage', 'Your wishlist could not be saved. Please try again.', ['status' => 503]); }
            if ($done === 1) { return ['ids' => $next, 'revision' => $old['revision'] + 1]; }
            // Another request won: read its newer row and apply this item's intention again.
        }
        return new WP_Error('rgwl_busy', 'Your wishlist is updating in another tab. Please try once more.', ['status' => 409]);
    }
}
