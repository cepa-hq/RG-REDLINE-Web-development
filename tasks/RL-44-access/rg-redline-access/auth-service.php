<?php
/** Native authentication operations; no rendering or credential persistence. */
defined('ABSPATH') || exit;
final class RGRA_Auth_Service {
    public static function value($data, $key, $limit = 320) {
        return isset($data[$key]) && is_string($data[$key]) ? substr(wp_unslash($data[$key]), 0, $limit) : '';
    }
    public static function safe_redirect($candidate, $fallback = '') {
        $fallback = $fallback ?: home_url('/my-account/');
        if (!is_string($candidate) || !$candidate || preg_match('/[\x00-\x20\\\\]/', $candidate)) return $fallback;
        $home = wp_parse_url(home_url('/'));
        if (strpos($candidate, '/') === 0) {
            if (strpos($candidate, '//') === 0) return $fallback;
            $candidate = $home['scheme'].'://'.$home['host'].(isset($home['port']) ? ':'.$home['port'] : '').$candidate;
        }
        $url = wp_parse_url($candidate);
        if (!$url || !isset($url['host'], $url['scheme']) || strtolower($url['host']) !== strtolower($home['host']) || $url['scheme'] !== $home['scheme'] || isset($url['user']) || isset($url['pass']) || ($url['port'] ?? null) !== ($home['port'] ?? null)) return $fallback;
        $path = rawurldecode($url['path'] ?? '/');
        if (preg_match('~(?:^|/)(?:wp-login\.php|access)(?:/|$)~i', $path)) return $fallback;
        return esc_url_raw($candidate);
    }
    public static function limited($operation, $identity = '') {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : 'unknown';
        $limits = array('login'=>array(20,900),'register'=>array(5,3600),'recover'=>array(8,3600),'reset'=>array(12,900));
        list($max,$ttl) = $limits[$operation] ?? array(15,900);
        $keys = array('rgra_rl_'.substr(hash_hmac('sha256',$operation.'|'.$ip,wp_salt('nonce')),0,40));
        if ($identity !== '') $keys[] = 'rgra_rl_'.substr(hash_hmac('sha256',$operation.'|identity|'.strtolower($identity),wp_salt('nonce')),0,40);
        foreach ($keys as $key) { if ((int)get_transient($key) >= $max) return true; }
        foreach ($keys as $key) { set_transient($key,(int)get_transient($key)+1,$ttl); }
        return false;
    }
    public static function run($operation, $post, $reset_user = null) {
        $error = static function($message, $status=400) { return array('ok'=>false,'message'=>$message,'status'=>$status); };
        if (!wp_verify_nonce(self::value($post,'rgra_nonce'), 'rgra_'.$operation)) return $error('This form has expired. Refresh and try again.',403);
        if (self::value($post,'company_website') !== '') return $error('The request could not be completed.');
        $identity = trim(self::value($post,'identity'));
        if (self::limited($operation,$identity)) return $error('Too many attempts. Try again later.',429);
        $password = self::value($post,'password',4097);
        if (strlen($password)>4096) return $error('The password is too long.');
        if ($operation==='login') {
            if (!$identity || !$password) return $error('Enter your email or username and password.');
            $user=wp_signon(array('user_login'=>$identity,'user_password'=>$password,'remember'=>!empty($post['remember'])),is_ssl());
            if (is_wp_error($user)) return $error('Sign-in failed. Check your details and try again.');
            wp_set_current_user($user->ID);
            $requested=self::value($post,'redirect_to',2048);
            $destination=apply_filters('login_redirect',self::safe_redirect($requested),$requested,$user);
            return array('ok'=>true,'redirect'=>self::safe_redirect($destination),'interim'=>!empty($post['interim-login']));
        }
        if ($operation==='register') {
            $email=sanitize_email($identity);
            if (!is_email($email) || $identity!==$email) return $error('Enter a valid email address.');
            if (strlen($password)<12 || trim($password)==='') return $error('Use a password with at least 12 characters.');
            if (!hash_equals($password,self::value($post,'password_confirm',4097))) return $error('The passwords do not match.');
            if (empty($post['privacy_ack'])) return $error('Confirm that you have read the privacy policy.');
            if (!function_exists('wc_create_new_customer')) return $error('Account creation is temporarily unavailable.',503);
            $id=wc_create_new_customer($email,'',$password,array('role'=>'customer'));
            if (is_wp_error($id)) return $error('Account creation could not be completed. Try signing in or recovering access.');
            if (apply_filters('woocommerce_registration_auth_new_customer',true,$id)) {wc_set_customer_auth_cookie($id);$created=get_user_by('id',$id);if($created)do_action('wp_login',$created->user_login,$created);}
            do_action('rgra_account_created',$id);
            return array('ok'=>true,'redirect'=>self::safe_redirect(self::value($post,'redirect_to',2048)));
        }
        if ($operation==='recover') {
            if (!$identity) return $error('Enter your email or username.');
            retrieve_password($identity);
            return array('ok'=>true,'message'=>'If an account matches these details, a password reset link will be emailed.');
        }
        if ($operation==='reset') {
            if (!$reset_user || is_wp_error($reset_user)) return $error('This reset link is invalid or expired. Request a new link.');
            if (strlen($password)<12 || trim($password)==='') return $error('Use a password with at least 12 characters.');
            if (!hash_equals($password,self::value($post,'password_confirm',4097))) return $error('The passwords do not match.');
            $errors=new WP_Error();do_action('validate_password_reset',$errors,$reset_user);
            if ($errors->has_errors()) return $error('The password could not be updated. Try a different password.');
            reset_password($reset_user,$password);
            return array('ok'=>true,'message'=>'Password updated. Sign in with your new password.','reset_complete'=>true);
        }
        return $error('Unsupported request.',400);
    }
}
