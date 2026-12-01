<?php
// Isolated WordPress/WooCommerce doubles. No database, cookies, email or real credentials.
define('ABSPATH', __DIR__ . '/'); define('EP_ROOT', 1); define('EP_PAGES', 2); define('MINUTE_IN_SECONDS',60);
$GLOBALS['uid']=42; $GLOBALS['logged']=true; $GLOBALS['manager']=true; $GLOBALS['account']=true; $GLOBALS['admin']=false;
$GLOBALS['options']=[]; $GLOBALS['updates']=[]; $GLOBALS['cookies']=[]; $GLOBALS['transients']=[]; $GLOBALS['notices']=[];
class WooCommerce {}
class WP_Error { private $messages=[]; public function __construct($code='', $message=''){if($message)$this->messages[]=$message;} public function get_error_message(){return $this->messages[0]??'';} public function add($c,$m){$this->messages[]=$m;} public function get_error_messages(){return $this->messages;} }
function is_wp_error($x){return $x instanceof WP_Error;}
function get_current_user_id(){return $GLOBALS['uid'];} function is_user_logged_in(){return $GLOBALS['logged'];} function current_user_can($x){return $GLOBALS['manager'];}
function get_option($k,$d=false){return $GLOBALS['options'][$k]??$d;} function is_admin(){return $GLOBALS['admin'];} function is_account_page(){return $GLOBALS['account'];}
function add_action(...$x){} function add_filter(...$x){} function register_activation_hook(...$x){} function register_deactivation_hook(...$x){}
function wp_unslash($x){return is_string($x)?stripslashes($x):$x;} function sanitize_key($x){return strtolower(preg_replace('/[^a-zA-Z0-9_-]/','',$x));}
function sanitize_text_field($x){return trim(strip_tags($x));} function wc_clean($x){return sanitize_text_field($x);} function wp_strip_all_tags($x){return strip_tags($x);}
function wp_verify_nonce($nonce,$action){return $nonce==='valid-'.$action;}
function wc_add_notice($m,$t='success'){$GLOBALS['notices'][]=[$m,$t];} function is_wc_endpoint_url($x){return isset($GLOBALS['wp']->query_vars[$x]);}
function wc_get_order_statuses(){return ['wc-processing'=>'Processing','wc-completed'=>'Completed','wc-on-hold'=>'On hold'];}
class FakeOrder { private $id,$owner,$status; function __construct($id,$owner,$status='processing'){$this->id=$id;$this->owner=$owner;$this->status=$status;} function get_customer_id(){return $this->owner;} function get_status(){return $this->status;} }
$GLOBALS['orders']=[100=>new FakeOrder(100,42),101=>new FakeOrder(101,7),102=>new FakeOrder(102,42,'completed')];
function wc_get_order($id){$GLOBALS['order_reads'][]=$id;return $GLOBALS['orders'][$id]??false;}
function wc_get_orders($args){$GLOBALS['query']=$args;return (object)['orders'=>[$GLOBALS['orders'][100]],'total'=>1,'max_num_pages'=>1];}
class RG_Redline_Wishlist {static function enabled(){return true;}}
class RG_Redline_Wishlist_Store {static function read($id){$GLOBALS['wish_reads'][]=$id;return $GLOBALS['wish_fail']??['ids'=>[12,14],'revision'=>3];}}
function get_userdata($id){return $id===42?(object)['ID'=>42,'user_pass'=>'hashed-password']:false;}
function wp_check_password($plain,$hash,$id){return $plain==='old-fixture-password';}
function get_transient($key){return $GLOBALS['transients'][$key]??false;} function set_transient($k,$v,$ttl){$GLOBALS['transients'][$k]=$v;} function delete_transient($k){unset($GLOBALS['transients'][$k]);}
function wp_update_user($data){$GLOBALS['updates'][]=$data;return $GLOBALS['save_error']??42;}
function wp_set_current_user($id){$GLOBALS['uid']=$id;} function wp_set_auth_cookie($id,$remember,$ssl){$GLOBALS['cookies'][]=[$id,$remember,$ssl];} function is_ssl(){return true;} function do_action(...$x){}
function wc_is_valid_phone($p){return (bool)preg_match('/^[+0-9 ()-]+$/',$p);}
class WC_Customer {function __construct($id){$GLOBALS['customer_id']=$id;}function set_billing_phone($p){$GLOBALS['saved_phone']=$p;}function save(){$GLOBALS['customer_saves']=($GLOBALS['customer_saves']??0)+1;}}
class FakeQuery {function get_current_endpoint(){return $GLOBALS['current_endpoint']??'';}}
function WC(){return (object)['query'=>new FakeQuery];}
require __DIR__.'/../rg-redline-account/rg-redline-account.php';
$n=0;function check($truth,$label){global $n;$n++;if(!$truth)throw new Exception('FAIL '.$label);}
check(RG_Redline_Account_Service::own_order(100,42) instanceof FakeOrder,'own order');
check(RG_Redline_Account_Service::own_order(101,42)===false,'other customer order');
check(RG_Redline_Account_Service::own_order(101,7)===false,'caller cannot select other customer');
foreach ([-1,0,'100 OR 1=1',[],null,'',1.5] as $x)check(RG_Redline_Account_Service::own_order($x,42)===false,'invalid ID');
check(RG_Redline_Account_Service::own_order(100,0)===false,'no guest order access');
RG_Redline_Account_Service::orders(42,20000,'processing');check($GLOBALS['query']['customer_id']===42,'bound order query');check($GLOBALS['query']['page']===10000,'page bound');check($GLOBALS['query']['limit']===10,'page limit');check($GLOBALS['query']['status']==='processing','valid status');
RG_Redline_Account_Service::orders(42,-5,'injected');check($GLOBALS['query']['page']===1,'minimum page');check(!isset($GLOBALS['query']['status']),'unknown status ignored');
check(RG_Redline_Account_Service::orders(42,1,'','101')->orders===[],'search never returns foreign order');
check(count(RG_Redline_Account_Service::orders(42,1,'completed','102')->orders)===1,'exact own order search');
check(RG_Redline_Account_Service::orders(42,1,'processing','102')->orders===[],'search respects status');
check(RG_Redline_Account_Service::orders(0)->orders===[],'guest query empty');check(RG_Redline_Account_Service::orders(7)->orders===[],'foreign customer query empty');
check(RG_Redline_Account_Service::wishlist_ids(42)===[12,14],'existing wishlist only');check(RG_Redline_Account_Service::wishlist_ids(7)===[],'foreign wishlist blocked');
$GLOBALS['wish_fail']=new WP_Error('db','failure');check(is_wp_error(RG_Redline_Account_Service::wishlist_ids(42)),'wishlist storage errors retained');unset($GLOBALS['wish_fail']);
$data=['rgac-password-nonce'=>'valid-rgac_change_password','password_current'=>'old-fixture-password','password_1'=>'new-fixture-password','password_2'=>'new-fixture-password'];
check(is_wp_error(RG_Redline_Account_Service::change_password(7,$data)),'foreign password blocked');
$GLOBALS['logged']=false;check(is_wp_error(RG_Redline_Account_Service::change_password(42,$data)),'signed out password blocked');$GLOBALS['logged']=true;
$bad=$data;$bad['rgac-password-nonce']='bad';check(is_wp_error(RG_Redline_Account_Service::change_password(42,$bad)),'password CSRF');
foreach (['password_current','password_1','password_2'] as $key){$bad=$data;$bad[$key]=[];check(is_wp_error(RG_Redline_Account_Service::change_password(42,$bad)),'array password rejected');}
$bad=$data;$bad['password_1']='short';$bad['password_2']='short';check(is_wp_error(RG_Redline_Account_Service::change_password(42,$bad)),'short password');
$bad=$data;$bad['password_2']='does-not-match';check(is_wp_error(RG_Redline_Account_Service::change_password(42,$bad)),'confirmation mismatch');
$bad=$data;$bad['password_current']='wrong';check(is_wp_error(RG_Redline_Account_Service::change_password(42,$bad)),'old password verified');check($GLOBALS['transients']['rgac_pw_42']===1,'failure counted');
$GLOBALS['transients']['rgac_pw_42']=8;check(is_wp_error(RG_Redline_Account_Service::change_password(42,$data)),'password retry cap');$GLOBALS['transients']=[];
$bad=$data;$bad['password_1']=$bad['password_2']='old-fixture-password';check(is_wp_error(RG_Redline_Account_Service::change_password(42,$bad)),'same password rejected');
check($GLOBALS['updates']===[],'rejected requests never mutate');check($GLOBALS['cookies']===[],'rejected requests never set cookies');
check(RG_Redline_Account_Service::change_password(42,$data)===true,'valid own password');check($GLOBALS['updates'][0]['ID']===42,'update only current user');check(array_keys($GLOBALS['updates'][0])===['ID','user_pass'],'password update scope');check($GLOBALS['cookies'][0]===[42,false,true],'secure current-session cookie');
$GLOBALS['save_error']=new WP_Error('internal','private-db-detail');$error=RG_Redline_Account_Service::change_password(42,$data);check(is_wp_error($error)&&strpos($error->get_error_message(),'private-db-detail')===false,'no internal error disclosure');unset($GLOBALS['save_error']);
$GLOBALS['manager']=false;check(RG_Redline_Account::enabled()===false,'customer gate off');$GLOBALS['options'][RG_Redline_Account::OPTION]=true;check(RG_Redline_Account::enabled(),'released customer gate');$GLOBALS['options']=[];$GLOBALS['manager']=true;check(RG_Redline_Account::enabled(),'manager preview');
$GLOBALS['logged']=false;check(!RG_Redline_Account::eligible(),'guest never renders');$GLOBALS['logged']=true;
$GLOBALS['wp']=(object)['query_vars'=>['view-order'=>'101']];check(RG_Redline_Account::route()['screen']==='orders','order route');$GLOBALS['wp']->query_vars=['security'=>''];check(RG_Redline_Account::route()['screen']==='security','security route');$GLOBALS['wp']->query_vars=['customer-logout'=>''];check(RG_Redline_Account::route()===false,'native logout preserved');
$_SERVER['REQUEST_METHOD']='POST';$GLOBALS['wp']->query_vars=['edit-account'=>''];
$_POST=['rgac_form'=>'profile','action'=>'save_account_details','save-account-details-nonce'=>'bad'];RG_Redline_Account::preflight_forms();check($_POST['action']==='rgac_invalid','bad native form nonce rejected visibly');
$_POST=['rgac_form'=>'profile','action'=>'save_account_details','save-account-details-nonce'=>'valid-save_account_details','account_email'=>[]];RG_Redline_Account::preflight_forms();check($_POST['action']==='rgac_invalid','malformed native scalar rejected');
$_POST=['rgac_form'=>'profile','action'=>'save_account_details','save-account-details-nonce'=>'valid-save_account_details','account_email'=>'qa@example.invalid'];RG_Redline_Account::preflight_forms();check($_POST['action']==='save_account_details','native form handler retained');
$GLOBALS['wp']->query_vars=['orders'=>''];RG_Redline_Account::preflight_forms();check($_POST['action']==='rgac_invalid','form route binding');
$_POST=['rgac_form'=>'profile','save-account-details-nonce'=>'valid-save_account_details','account_phone'=>'invalid phone'];$errors=new WP_Error;RG_Redline_Account::validate_phone($errors,(object)['ID'=>42]);check(count($errors->get_error_messages())===1,'phone validation');
$_POST['account_phone']='+91 90000 00000';RG_Redline_Account::save_phone(42);check($GLOBALS['saved_phone']==='+91 90000 00000','phone native customer save');$saved=$GLOBALS['customer_saves'];RG_Redline_Account::save_phone(7);check($GLOBALS['customer_saves']===$saved,'no foreign phone change');
check(RG_Redline_Account_Service::initials('Sample Member')==='SM','member initials');
echo $n." backend assertions passed (isolated doubles, not live WordPress).\n";
