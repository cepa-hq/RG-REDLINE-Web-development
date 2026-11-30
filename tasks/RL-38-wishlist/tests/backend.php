<?php
// Isolated WP/Woo doubles: exercises plugin logic and SQL compare-and-swap, not a live database.
define('ABSPATH', __DIR__ . '/'); define('ARRAY_A', 'ARRAY_A');
class WP_Error { public $code,$message,$data; function __construct($c,$m,$d=[]){$this->code=$c;$this->message=$m;$this->data=$d;} }
class WP_REST_Response { public $data,$headers=[]; function __construct($d){$this->data=$d;} function header($k,$v){$this->headers[$k]=$v;} }
class WooCommerce {}
function add_action(...$a){} function add_filter(...$a){} function add_shortcode(...$a){} function register_activation_hook(...$a){} function register_deactivation_hook(...$a){}
function wp_json_encode($x){return json_encode($x);} function is_wp_error($x){return $x instanceof WP_Error;}
$uid=7; $logged=true;
function get_current_user_id(){global $uid;return $uid;} function is_user_logged_in(){global $logged;return $logged;}
function current_user_can($cap){return true;} function get_option($key,$default=false){return $key==='rg_redline_wishlist_released'?true:$default;}
function wp_verify_nonce($nonce,$action){return $nonce==='valid'&&$action==='wp_rest';}
function post_password_required($id){return $id===14;}
function wp_strip_all_tags($s){return strip_tags($s);} function get_bloginfo($k){return 'UTF-8';}
function wp_get_attachment_image_url($id,$size){return 'https://rg-redline.com/example.png';} function wc_placeholder_img_src($s){return 'https://rg-redline.com/placeholder.png';}
function wc_get_price_to_display($p){return 1999;}
class Product {
  public $id; function __construct($id){$this->id=$id;}
  function get_id(){return $this->id;} function is_type($t){return $t===($this->id===15?'variation':($this->id===16?'variable':'simple'));}
  function get_parent_id(){return 16;} function get_status(){return $this->id===12?'draft':'publish';}
  function is_visible(){return $this->id!==13;} function get_name(){return 'Product <name>';}
  function get_permalink(){return 'https://rg-redline.com/product/test/';} function get_image_id(){return 1;}
  function get_price_html(){return '<span>₹1,999</span>';} function get_price(){return '1999';}
  function is_in_stock(){return true;} function is_on_backorder($n){return false;}
}
function wc_get_product($id){return in_array($id,[11,12,13,14,15,16],true)?new Product($id):false;}
class Request { private $body,$nonce; function __construct($b=[],$n='valid'){$this->body=$b;$this->nonce=$n;} function get_json_params(){return $this->body;} function get_header($h){return $this->nonce;} }
class FakeDB {
  public $prefix='wp_', $rows=[], $race=null, $fail=false;
  function prepare($sql,...$args){return [$sql,$args];}
  function get_row($query,$mode){[$sql,$args]=$query;return $this->rows[$args[0]]??null;}
  function query($query){
    [$sql,$args]=$query;
    if($this->fail)return false;
    if($this->race){$race=$this->race;$this->race=null;$race($this);}
    if(strpos($sql,'INSERT IGNORE')===0){[$uid,$json]=$args;if(isset($this->rows[$uid]))return 0;$this->rows[$uid]=['product_ids'=>$json,'revision'=>1];return 1;}
    if(strpos($sql,'UPDATE')===0){[$json,$uid,$revision]=$args;if(!isset($this->rows[$uid])||$this->rows[$uid]['revision']!==$revision)return 0;$this->rows[$uid]=['product_ids'=>$json,'revision'=>$revision+1];return 1;}
    throw new Exception('Unexpected SQL');
  }
  function delete($table,$where,$formats){$id=$where['user_id'];if(!isset($this->rows[$id]))return 0;unset($this->rows[$id]);return 1;}
}
$wpdb=new FakeDB();
require __DIR__.'/../rg-redline-wishlist/rg-redline-wishlist.php';
$tests=0;
function check($condition,$name){global $tests;if(!$condition)throw new Exception('FAIL: '.$name);$tests++;echo "PASS $name\n";}
function reset_db(){global $wpdb;$wpdb=new FakeDB();}
check(RG_Redline_Wishlist_Store::read(7)===['ids'=>[],'revision'=>0],'empty account');
check(RG_Redline_Wishlist_Store::mutate(7,[11],[])['ids']===[11],'first account save');
check(RG_Redline_Wishlist_Store::mutate(7,[11],[])['revision']===1,'duplicate save idempotent');
check(RG_Redline_Wishlist_Store::mutate(7,[],[11])['ids']===[],'remove item');
check(RG_Redline_Wishlist_Store::read(8)['ids']===[],'account isolation');
reset_db();$wpdb->race=function($db){$db->rows[7]=['product_ids'=>'[22]','revision'=>1];};
check(RG_Redline_Wishlist_Store::mutate(7,[11],[])['ids']===[22,11],'simultaneous first saves retained');
$wpdb->race=function($db){$db->rows[7]=['product_ids'=>'[22,11,33]','revision'=>3];};
check(RG_Redline_Wishlist_Store::mutate(7,[],[11])['ids']===[22,33],'concurrent update replay preserves other item');
$wpdb->fail=true;check(is_wp_error(RG_Redline_Wishlist_Store::mutate(7,[44],[])),'database failure reported');$wpdb->fail=false;
check(is_wp_error(RG_Redline_Wishlist_Store::mutate(0,[11],[])),'anonymous backend write rejected');
reset_db();$wpdb->rows[7]=['product_ids'=>json_encode(range(1,200)),'revision'=>1];
check(is_wp_error(RG_Redline_Wishlist_Store::mutate(7,[201],[])),'account limit enforced without eviction');
check(RG_Redline_Wishlist::private_permission(new Request())===true,'valid session and nonce');
check(is_wp_error(RG_Redline_Wishlist::private_permission(new Request([],'invalid'))),'CSRF nonce rejected');
$logged=false;check(is_wp_error(RG_Redline_Wishlist::private_permission(new Request())),'anonymous account read rejected');$logged=true;
foreach([0,-1,'11',1.2] as $bad)check(is_wp_error(RG_Redline_Wishlist::ids([$bad],40)),'invalid ID '.json_encode($bad));
check(is_wp_error(RG_Redline_Wishlist::change(new Request(['product_id'=>11,'saved'=>'true']))),'nonboolean mutation rejected');
foreach([12,13,14,999] as $id)check(is_wp_error(RG_Redline_Wishlist::change(new Request(['product_id'=>$id,'saved'=>true]))),'private/unavailable product '.$id.' rejected');
reset_db();$response=RG_Redline_Wishlist::change(new Request(['product_id'=>15,'saved'=>true,'user_id'=>8]));
check($response->data['ids']===[16],'variation canonicalizes to parent');
check(RG_Redline_Wishlist_Store::read(8)['ids']===[],'client user_id ignored');
check($response->headers['Cache-Control']==='private, no-store, max-age=0','private response not cached');
$response=RG_Redline_Wishlist::merge(new Request(['ids'=>[11,12,13,999]]));
check($response->data['ids']===[16,11]&&$response->data['rejected']===[12,13,999],'merge validates public products');
$response=RG_Redline_Wishlist::products(new Request(['ids'=>[11,12,13,14,999]]));
check(count($response->data['products'])===1&&$response->data['products'][0]['id']===11,'public metadata excludes drafts hidden and password products');
check(RG_Redline_Wishlist::card(new Product(16))['action']==='Choose options','variable product links to options');
check(is_wp_error(RG_Redline_Wishlist::products(new Request(['ids'=>range(1,41)]))),'public metadata capped at 40');
$response=RG_Redline_Wishlist::change(new Request(['product_id'=>999,'saved'=>false]));
check($response instanceof WP_REST_Response,'deleted products removable');
check(RG_Redline_Wishlist::delete_user(7)===1&&RG_Redline_Wishlist_Store::read(7)['ids']===[],'account deletion removes saved data');
echo "$tests backend assertions passed.\n";
