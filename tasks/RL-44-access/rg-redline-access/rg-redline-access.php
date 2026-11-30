<?php
/**
 * Plugin Name: RG REDLINE Access
 * Description: ION customer access, registration and recovery with clean routes and native authentication.
 * Version: 1.0.2
 * Author: CEPA Group
 * Requires at least: 6.3
 * Requires PHP: 7.4
 */
defined('ABSPATH') || exit;
require_once __DIR__.'/auth-service.php';
final class RGRA_Access {
    const VERSION='1.0.2';
    private static $stage='login';
    private static $message='';
    private static $error=false;
    public static function init() {
        add_action('init',array(__CLASS__,'rewrites'));
        add_filter('query_vars',static function($v){$v[]='rgra_access';return $v;});
        add_action('template_redirect',array(__CLASS__,'dispatch'),-100);
        add_action('login_init',array(__CLASS__,'legacy'),-100);
        add_filter('login_url',array(__CLASS__,'login_url'),20,3);
        add_filter('register_url',static function(){return self::url('register');});
        add_filter('lostpassword_url',static function($u,$r){return add_query_arg('redirect_to',RGRA_Auth_Service::safe_redirect($r),self::url('recover'));},20,2);
        add_filter('logout_url',array(__CLASS__,'logout_url'),20,2);
        add_filter('woocommerce_get_endpoint_url',array(__CLASS__,'endpoint'),20,4);
        add_filter('woocommerce_locate_template',array(__CLASS__,'woo_template'),20,3);
        add_filter('retrieve_password_message',array(__CLASS__,'reset_email'),20,4);
        add_action('wp_enqueue_scripts',array(__CLASS__,'guest_loader'));
        add_action('wp_footer',array(__CLASS__,'popup_root'),80);
        add_shortcode('rg_redline_access_button',static function(){return '<a data-rgra-open href="'.esc_url(self::url()).'">Sign in</a>';});
    }
    public static function rewrites(){add_rewrite_rule('^access(?:/(register|recover|reset|logout|confirm-email))?/?$','index.php?rgra_access=$matches[1]','top');}
    public static function activate(){self::rewrites();flush_rewrite_rules(false);}
    public static function deactivate(){global $wp_rewrite;foreach(array_keys($wp_rewrite->extra_rules_top) as $rule){if(strpos($rule,'^access(?:/')===0)unset($wp_rewrite->extra_rules_top[$rule]);}flush_rewrite_rules(false);}
    public static function url($stage='login'){return home_url('/access/'.($stage==='login'?'':sanitize_key($stage).'/'));}
    public static function asset($name){return plugins_url('assets/'.$name,__FILE__);}
    public static function account(){return function_exists('wc_get_page_permalink')?wc_get_page_permalink('myaccount'):home_url('/my-account/');}
    public static function login_url($url,$redirect='',$force=false){$q=array();if($redirect)$q['redirect_to']=RGRA_Auth_Service::safe_redirect($redirect);if($force)$q['reauth']='1';return add_query_arg($q,self::url());}
    public static function logout_url($url,$redirect=''){return wp_nonce_url(add_query_arg('redirect_to',RGRA_Auth_Service::safe_redirect($redirect,self::url()),self::url('logout')),'log-out');}
    public static function endpoint($url,$endpoint,$value,$permalink){if($endpoint==='lost-password')return self::url('recover');if($endpoint==='customer-logout')return self::logout_url('',self::url());return $url;}
    public static function woo_template($template,$name,$path){if(in_array($name,array('global/form-login.php','myaccount/form-login.php'),true))return __DIR__.'/woo-login.php';return $template;}
    public static function reset_email($message,$key,$login,$user){
        $clean=add_query_arg(array('key'=>$key,'login'=>rawurlencode($login)),self::url('reset'));
        return preg_replace('~https?://[^\s<>]+wp-login\.php\?[^\s<>]+~',$clean,$message);
    }
    public static function headers(){
        if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
        nocache_headers();header('Cache-Control: no-store, private, max-age=0');header('X-Robots-Tag: noindex, nofollow');header('Referrer-Policy: no-referrer');header('X-Content-Type-Options: nosniff');header('X-Frame-Options: SAMEORIGIN');header("Content-Security-Policy: frame-ancestors 'self'; base-uri 'none'; form-action 'self'; object-src 'none'");
    }
    private static function request($key,$limit=2048){return RGRA_Auth_Service::value($_REQUEST,$key,$limit);}
    private static function redirect($url,$code=302){wp_safe_redirect($url,$code,'RG REDLINE Access');exit;}
    private static function is_access(){
        $path=trim((string)wp_parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH),'/');
        $base=trim((string)wp_parse_url(home_url('/'),PHP_URL_PATH),'/');if($base&&strpos($path,$base.'/')===0)$path=substr($path,strlen($base)+1);
        return preg_match('~^access(?:/(register|recover|reset|logout|confirm-email))?$~',$path,$m)?($m[1]??'login'):false;
    }
    public static function dispatch(){
        $stage=self::is_access();
        if($stage===false){
            if(!is_user_logged_in() && function_exists('is_account_page') && is_account_page()){
                if(function_exists('is_wc_endpoint_url')&&is_wc_endpoint_url('lost-password')) self::redirect(add_query_arg(array_intersect_key($_GET,array_flip(array('key','login','id','show-reset-form'))),self::url('recover')));
                $dest=home_url(wp_unslash($_SERVER['REQUEST_URI']??'/my-account/'));
                self::redirect(self::login_url('',RGRA_Auth_Service::safe_redirect($dest)));
            }
            return;
        }
        self::serve($stage);
    }
    public static function legacy(){
        $action=sanitize_key(self::request('action')?:'login');
        if(in_array($action,array('postpass','enter_recovery_mode'),true))return; // Core cookie/recovery handlers do not render a login form.
        if($action==='confirmaction'){
            self::headers();$id=absint(self::request('request_id'));$result=wp_validate_user_request_key($id,self::request('confirm_key'));
            if(is_wp_error($result)){self::$error=true;self::$message='This confirmation link is invalid or expired.';}else{do_action('user_request_action_confirmed',$id);self::$message='Request confirmed.';}
            self::$stage='complete';self::document();exit;
        }
        $map=array('register'=>'register','lostpassword'=>'recover','retrievepassword'=>'recover','rp'=>'reset','resetpass'=>'reset','logout'=>'logout','confirm_admin_email'=>'confirm-email');
        $stage=$map[$action]??'login';
        $q=array_intersect_key($_GET,array_flip(array('redirect_to','reauth','interim-login','key','login','id','checkemail','loggedout','customize-login')));
        if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
            // Never forward a legacy password POST into an unverified form or echo its values.
            if($stage==='logout')self::serve('logout');
            self::$error=true;self::$message='Refresh this form and try again.';self::$stage=$stage;self::headers();self::document();exit;
        }
        if($stage==='logout'&&isset($_GET['_wpnonce']))$q['_wpnonce']=sanitize_text_field(wp_unslash($_GET['_wpnonce']));
        self::redirect(add_query_arg($q,self::url($stage)));
    }
    private static function reset_cookie($value='',$expires=0){setcookie('rgra_reset',$value,array('expires'=>$expires,'path'=>(string)wp_parse_url(self::url('reset'),PHP_URL_PATH),'secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));}
    public static function reset_user(){
        $cookie=isset($_COOKIE['rgra_reset'])&&is_string($_COOKIE['rgra_reset'])?wp_unslash($_COOKIE['rgra_reset']):'';
        $bits=explode(':',$cookie,2);return count($bits)===2?check_password_reset_key($bits[1],$bits[0]):false;
    }
    private static function serve($stage){
        self::headers();status_header(200);self::$stage=$stage;
        if(!isset($_COOKIE['rgra_probe']))setcookie('rgra_probe','1',array('expires'=>time()+1800,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));
        if(self::request('key')&&in_array($stage,array('reset','recover'),true)){
            $login=rawurldecode(self::request('login'));
            if(!$login&&self::request('id')){$u=get_user_by('id',absint(self::request('id')));$login=$u?$u->user_login:'';}
            $key=self::request('key');$user=check_password_reset_key($key,$login);
            if($user&&!is_wp_error($user)){self::reset_cookie($login.':'.$key,time()+20*MINUTE_IN_SECONDS);self::redirect(self::url('reset'));}
            self::$stage='recover';self::$message='This reset link is invalid or expired. Request a new link.';self::$error=true;
        }
        if($stage==='logout')self::logout();
        if($stage==='confirm-email')self::confirm_email();
        if(self::$stage==='reset'){
            $user=self::reset_user();if(!$user||is_wp_error($user)){self::$stage='recover';self::$message='This reset link is invalid or expired. Request a new link.';self::$error=true;self::reset_cookie('',time()-3600);}
        }
        $preview=current_user_can('manage_options') && self::request('preview')==='1';
        if(is_user_logged_in()&&self::$stage==='login'&&!$preview&&!self::request('reauth')&&!self::request('interim-login')){
            if(self::request('panel')==='1')self::json(array('authenticated'=>true,'redirect'=>RGRA_Auth_Service::safe_redirect(self::request('redirect_to'))));
            self::redirect(RGRA_Auth_Service::safe_redirect(self::request('redirect_to')));
        }
        if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'&&isset($_POST['rgra_action'])){
            $operation=sanitize_key(self::request('rgra_action'));
            if(!in_array($operation,array('login','register','recover','reset'),true))$result=array('ok'=>false,'message'=>'Unsupported request.','status'=>400);
            elseif(in_array($operation,array('login','register'),true)&&empty($_COOKIE['rgra_probe']))$result=array('ok'=>false,'message'=>'Enable cookies, refresh this form and try again.','status'=>400);
            else $result=RGRA_Auth_Service::run($operation,$_POST,$operation==='reset'?self::reset_user():null);
            if($operation==='login'&&!empty($result['ok'])&&current_user_can('manage_options')&&empty($result['interim'])){
                $interval=(int)apply_filters('admin_email_check_interval',6*MONTH_IN_SECONDS);
                if($interval>0&&time()>(int)get_option('admin_email_lifespan'))$result['redirect']=add_query_arg('redirect_to',$result['redirect'],self::url('confirm-email'));
            }
            if(!empty($result['ok'])&&!empty($result['redirect'])){
                if(!empty($result['interim'])){self::$stage='complete';self::$message='Authenticated.';}
                elseif(self::request('rgra_ajax')==='1')self::json(array('success'=>true,'redirect'=>$result['redirect']));
                else self::redirect($result['redirect'],303);
            }else{
                self::$message=$result['message']??'The request could not be completed.';self::$error=empty($result['ok']);
                if(!empty($result['reset_complete'])){self::reset_cookie('',time()-3600);self::$stage='login';}
                elseif(!empty($result['ok']))self::$stage='complete';
            }
            if(self::request('rgra_ajax')==='1')self::json(array('success'=>!self::$error,'html'=>self::form('popup',self::$stage)),self::$error?($result['status']??400):200);
        }
        if(self::request('panel')==='1')self::json(array('html'=>self::form('popup',self::$stage)));
        self::document();exit;
    }
    private static function json($data,$status=200){self::headers();wp_send_json($data,$status);}
    private static function logout(){
        if(!is_user_logged_in()){self::$stage='login';self::$message='Signed out.';return;}
        if(wp_verify_nonce(self::request('_wpnonce'),'log-out')){
            $user=wp_get_current_user();wp_logout();$wanted=self::request('redirect_to');$target=apply_filters('logout_redirect',RGRA_Auth_Service::safe_redirect($wanted,self::url()),$wanted,$user);self::redirect(RGRA_Auth_Service::safe_redirect($target,self::url()),303);
        }
        self::$stage='logout';
    }
    private static function confirm_email(){
        if(!is_user_logged_in())self::redirect(self::login_url('',self::url('confirm-email')));
        if(!current_user_can('manage_options'))self::redirect(self::account());
        if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'&&wp_verify_nonce(self::request('rgra_confirm_nonce'),'rgra_confirm_email')){
            $remind=self::request('remind')==='1';$interval=(int)apply_filters($remind?'admin_email_remind_interval':'admin_email_check_interval',$remind?3*DAY_IN_SECONDS:6*MONTH_IN_SECONDS);
            if($interval>0)update_option('admin_email_lifespan',time()+$interval);
            self::redirect(RGRA_Auth_Service::safe_redirect(self::request('redirect_to'),admin_url()),303);
        }
    }
    public static function strips(){return '<span class="frame-strips" aria-hidden="true"><i class="strip top"><b></b></i><i class="strip right"><b></b></i><i class="strip bottom"><b></b></i><i class="strip left"><b></b></i></span>';}
    public static function icon($name,$class=''){
        $icons=array('arrow'=>'<path d="M5 12h14m-5-5 5 5-5 5"/>','lock'=>'<rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>','mail'=>'<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/>','eye'=>'<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>','close'=>'<path d="m6 6 12 12M6 18 18 6"/>','person'=>'<circle cx="9" cy="8" r="3.3"/><path d="M3 21v-2a6 6 0 0 1 12 0v2m4-11v8m-4-4h8"/>');
        return '<svg class="'.esc_attr($class).'" viewBox="0 0 24 24" aria-hidden="true">'.($icons[$name]??'').'</svg>';
    }
    public static function brand(){return '<a class="brand" href="'.esc_url(home_url('/')).'" aria-label="Roun Groun REDLINE home"><img src="'.esc_url(self::asset('weighted-wordmark.svg')).'" alt="Weighted roun groun logo" width="175" height="33"><span>REDLINE</span></a>';}
    private static function field($name,$label,$type,$prefix,$icon,$autocomplete,$min=0){
        $id='rgra-'.$prefix.'-'.$name;$is_pw=$type==='password';$value=$name==='identity'&&!self::$error?self::request('identity',254):'';
        return '<label class="field" for="'.esc_attr($id).'"><span class="field-label">'.esc_html($label).'</span><span class="input-shell">'.self::icon($icon,'field-icon').'<input id="'.esc_attr($id).'" name="'.esc_attr($name).'" type="'.esc_attr($type).'" value="'.esc_attr($value).'" autocomplete="'.esc_attr($autocomplete).'" '.($is_pw?'data-password ':'autocapitalize="none" spellcheck="false" ').'required maxlength="'.($is_pw?'4096':'254').'" '.($min?'minlength="'.absint($min).'" ':'').'placeholder="'.esc_attr($label).'">'.($is_pw?'<button type="button" class="reveal" data-reveal aria-label="Show password" aria-pressed="false">'.self::icon('eye').'</button>':'').'</span></label>';
    }
    public static function form($where='page',$stage='login'){
        $titles=array('login'=>'Access REDLINE.','register'=>'Create new account.','recover'=>'Recover access.','reset'=>'Reset password.','complete'=>'Access REDLINE.','logout'=>'Sign out.','confirm-email'=>'Confirm admin email.');
        $title=$titles[$stage]??$titles['login'];$tag=$where==='page'?'h1':'h2';$redirect=RGRA_Auth_Service::safe_redirect(self::request('redirect_to'));
        ob_start(); ?>
        <section class="access-card" aria-labelledby="rgra-<?php echo esc_attr($where); ?>-title"><?php echo self::strips(); ?><div class="card-content"><div class="card-heading"><div><div class="card-kicker"><span>AUTHENTICATION</span><span class="kicker-signal" aria-hidden="true"><i></i><i></i><i></i></span></div><<?php echo $tag; ?> class="card-title" id="rgra-<?php echo esc_attr($where); ?>-title"><?php echo esc_html($title); ?></<?php echo $tag; ?>></div><?php if($where==='popup'): ?><div class="card-mini-engine"><div data-rgra-art></div></div><?php endif; ?></div>
        <?php if(self::$message): ?><p class="auth-message <?php echo self::$error?'error':''; ?>" role="<?php echo self::$error?'alert':'status'; ?>"><?php echo esc_html(self::$message); ?></p><?php endif; ?>
        <?php if(in_array($stage,array('login','register','recover','reset'),true)): ?>
        <form class="credential-form" method="post" action="<?php echo esc_url(self::url($stage)); ?>" data-rgra-form data-stage="<?php echo esc_attr($stage); ?>">
        <?php wp_nonce_field('rgra_'.$stage,'rgra_nonce',false); ?><input type="hidden" name="rgra_action" value="<?php echo esc_attr($stage); ?>"><input type="hidden" name="redirect_to" value="<?php echo esc_attr($redirect); ?>"><?php if(self::request('interim-login')): ?><input type="hidden" name="interim-login" value="1"><?php endif; ?>
        <label class="rgra-trap" aria-hidden="true">Leave empty<input name="company_website" tabindex="-1" autocomplete="off"></label>
        <?php if($stage!=='reset')echo self::field('identity',$stage==='register'?'Email address':'Email or username',$stage==='register'?'email':'text',$where,'mail',$stage==='register'?'email':'username'); ?>
        <?php if(in_array($stage,array('login','register','reset'),true))echo self::field('password',$stage==='login'?'Password':'New password','password',$where,'lock',$stage==='login'?'current-password':'new-password',$stage==='login'?0:12); ?>
        <?php if(in_array($stage,array('register','reset'),true)):echo self::field('password_confirm','Confirm password','password',$where,'lock','new-password',12); ?><p class="legal-note">Use at least 12 characters.</p><?php endif; ?>
        <?php if($stage==='login'): ?><div class="options"><label class="remember"><input type="checkbox" name="remember" value="1">Remember me</label><a class="text-action" data-rgra-nav="recover" href="<?php echo esc_url(self::url('recover')); ?>">Forgot password?</a></div><?php endif; ?>
        <?php if($stage==='register'): ?><label class="remember legal-note"><input type="checkbox" name="privacy_ack" value="1" required><span>I have read the <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" target="_blank" rel="noopener">Privacy Policy</a>.</span></label><?php endif; ?>
        <button type="submit" class="primary"><?php echo esc_html(array('login'=>'Sign in','register'=>'Create new account','recover'=>'Send reset link','reset'=>'Update password')[$stage]); ?> <?php echo self::icon('arrow'); ?></button><p class="status" data-status role="status" aria-live="polite" hidden></p></form>
        <?php if($stage==='login'): ?><div class="or-divider">OR</div><div class="identity-slot"><button type="button" class="google-button" disabled aria-describedby="rgra-<?php echo esc_attr($where); ?>-google-note"><span class="google-mark"><img src="<?php echo esc_url(self::asset('google-g.png')); ?>" alt="" width="20" height="20"></span><span>Log in with Google</span><span class="provider-arrow" aria-hidden="true"><?php echo self::icon('arrow'); ?></span></button><p class="unavailable-note" id="rgra-<?php echo esc_attr($where); ?>-google-note">Google sign-in is not connected yet.</p></div><div class="card-register"><a class="register-button" data-rgra-nav="register" href="<?php echo esc_url(add_query_arg('redirect_to',$redirect,self::url('register'))); ?>"><span class="register-icon" aria-hidden="true"><?php echo self::icon('person'); ?></span><span>Create new account</span><span class="register-arrow" aria-hidden="true"><?php echo self::icon('arrow'); ?></span></a></div>
        <?php else: ?><a class="back-link" data-rgra-nav="login" href="<?php echo esc_url(self::login_url('',$redirect)); ?>">Back to sign in</a><?php endif; ?>
        <?php elseif($stage==='logout'): ?><form class="credential-form" method="post" action="<?php echo esc_url(self::url('logout')); ?>"><?php wp_nonce_field('log-out'); ?><button class="primary" type="submit">Sign out</button></form>
        <?php elseif($stage==='confirm-email'&&current_user_can('manage_options')): ?><p class="auth-message"><?php echo esc_html(get_option('admin_email')); ?></p><form class="credential-form" method="post" action="<?php echo esc_url(self::url('confirm-email')); ?>"><?php wp_nonce_field('rgra_confirm_email','rgra_confirm_nonce'); ?><input type="hidden" name="redirect_to" value="<?php echo esc_attr(RGRA_Auth_Service::safe_redirect(self::request('redirect_to'),admin_url())); ?>"><button class="primary" type="submit">Confirm email</button><button class="register-button" type="submit" name="remind" value="1">Remind me later</button></form><a class="back-link" href="<?php echo esc_url(admin_url('options-general.php')); ?>">Update email</a>
        <?php else: ?><div class="success-actions"><a class="primary" data-rgra-nav="login" href="<?php echo esc_url(self::url()); ?>">Sign in</a></div><?php endif; ?>
        <div class="card-footer"><span><?php echo self::icon('lock'); ?>RG ACCESS</span><b>ION / 04</b></div></div></section>
        <?php return ob_get_clean();
    }
    public static function assets(){wp_enqueue_style('rgra-access',self::asset('access.css'),array(),self::VERSION);wp_enqueue_script('rgra-art',self::asset('artwork.js'),array(),self::VERSION,true);wp_enqueue_script('rgra-access',self::asset('access.js'),array('rgra-art'),self::VERSION,true);}
    public static function guest_loader(){if(!is_user_logged_in()&&self::is_access()===false)wp_enqueue_script('rgra-loader',self::asset('loader.js'),array(),self::VERSION,true);}
    public static function popup_root(){if(is_user_logged_in()||self::is_access()!==false)return;?><div id="rg-access-root" class="rgra-root" data-phone="<?php echo wp_is_mobile()?'true':'false'; ?>" data-rgra-access="<?php echo esc_url(self::url()); ?>" data-rgra-logo="<?php echo esc_url(self::asset('weighted-wordmark.svg')); ?>" data-rgra-css="<?php echo esc_url(self::asset('access.css').'?ver='.self::VERSION); ?>" data-rgra-art="<?php echo esc_url(self::asset('artwork.js').'?ver='.self::VERSION); ?>" data-rgra-js="<?php echo esc_url(self::asset('access.js').'?ver='.self::VERSION); ?>"><div class="fallback-shade" hidden></div><dialog class="popup" aria-modal="true"></dialog></div><?php }
    private static function document(){
        self::headers();self::assets();show_admin_bar(false);$stage=self::$stage;
        ?><!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#070c12"><title><?php echo esc_html('Access REDLINE'); ?></title><?php wp_head(); ?></head><body class="rgra-auth-page <?php echo $stage==='complete'&&self::request('interim-login')?'interim-login-success':''; ?>"><?php wp_body_open(); ?><div id="rg-access-root" class="rgra-root" data-phone="<?php echo wp_is_mobile()?'true':'false'; ?>" data-rgra-access="<?php echo esc_url(self::url()); ?>" data-rgra-preview="<?php echo current_user_can('manage_options')&&self::request('preview')==='1'?'1':'0'; ?>"><div class="viewport"><main class="app"><header class="app-head"><?php echo self::brand(); ?><span class="head-note"><i aria-hidden="true"></i>RG / ACCESS<?php if(current_user_can('manage_options')&&self::request('preview')==='1'): ?><button class="text-action" type="button" data-rgra-open>Preview popup</button><?php endif; ?></span></header><div class="login-grid"><div class="hero" aria-hidden="true"><div class="hero-engine"><div data-rgra-art></div></div></div><?php echo self::form('page',$stage); ?></div><footer class="app-foot"><span class="foot-accent">RG REDLINE · CEPA GROUP</span><span>ION / 04</span></footer></main></div><div class="fallback-shade" hidden></div><dialog class="popup" aria-modal="true"></dialog></div><?php wp_footer(); ?></body></html><?php
    }
}
RGRA_Access::init();
register_activation_hook(__FILE__,array('RGRA_Access','activate'));
register_deactivation_hook(__FILE__,array('RGRA_Access','deactivate'));
