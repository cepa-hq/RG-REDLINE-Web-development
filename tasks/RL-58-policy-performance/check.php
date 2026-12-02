<?php
// Isolated route/render contract. Does not fake live WooCommerce integration.
define('ABSPATH', __DIR__);
$state = ['admin'=>false,'feed'=>false,'embed'=>false,'singular'=>true,'id'=>14,'override'=>'','filter'=>null];
$hooks = [];
$block_calls = 0;
$block_markup = '<button data-native-cart-stub>Cart</button>';
$enqueued_styles = [];
function add_action($name,$cb,$priority=10){ global $hooks; $hooks[$name]=$cb; }
function add_filter($name,$cb,$priority=10){ global $hooks; $hooks[$name]=$cb; }
function is_admin(){global $state;return $state['admin'];}
function is_feed(){global $state;return $state['feed'];}
function is_embed(){global $state;return $state['embed'];}
function is_singular(){global $state;return $state['singular'];}
function get_queried_object_id(){global $state;return $state['id'];}
function is_page($ids){global $state;return in_array($state['id'],$ids,true);}
function get_post_meta($id,$key,$single){global $state;return $state['override'];}
function apply_filters($key,$value,$id){global $state;return $state['filter'] ?? $value;}
function plugins_url($path,$file){return '../../rg-redline-aperture-header/'.$path;}
function home_url($path){return 'https://rg-redline.com'.$path;}
function esc_attr($v){return htmlspecialchars($v,ENT_QUOTES);}
function esc_html($v){return htmlspecialchars($v,ENT_QUOTES);}
function esc_url($v){return htmlspecialchars($v,ENT_QUOTES);}
function WC(){return true;}
class WP_Block_Type_Registry {public static function get_instance(){return new self;}public function is_registered($name){return $name==='woocommerce/mini-cart';} public function get_all_registered(){return ['woocommerce/mini-cart'=>(object)['style_handles'=>['native-cart-style'],'view_style_handles'=>['native-cart-view']], 'woocommerce/cart'=>(object)['style_handles'=>['unrelated-checkout-style']]];}}
function do_blocks($markup){global $block_calls,$block_markup;$block_calls++;return $block_markup;}
function wp_enqueue_style(...$args){global $enqueued_styles;$enqueued_styles[]=$args[0];}
function wp_enqueue_script(...$args){}
require __DIR__.'/../../rg-redline-aperture-header/rg-redline-aperture-header.php';
$checks=0;
function check($pass,$name){global $checks;if(!$pass){throw new Exception($name);} $checks++;}
check(isset($hooks['wp_body_open'],$hooks['wp_enqueue_scripts']), 'native document hooks');
check(RG_Redline_Aperture_Header::eligible(),'public eligible');
foreach(['admin','feed','embed'] as $key){$state[$key]=true;check(!RG_Redline_Aperture_Header::eligible(),'exclude '.$key);$state[$key]=false;}
foreach([3,9,21,28] as $id){$state['id']=$id;check(RG_Redline_Aperture_Header::theme()==='green','policy green');}
foreach([8,6,7,0] as $id){$state['id']=$id;check(RG_Redline_Aperture_Header::theme()==='cyan','default cyan');}
foreach(['cyan','green','amber','red'] as $colour){$state['override']=$colour;check(RG_Redline_Aperture_Header::theme()===$colour,'meta flag '.$colour);}
foreach(['<script>','../invalid','BLUE',[],42] as $bad){$state['override']=$bad;check(RG_Redline_Aperture_Header::theme()==='cyan','invalid meta rejected');}
$state['override']='amber';$state['filter']='red';check(RG_Redline_Aperture_Header::theme()==='red','filter');
$state['filter']='evil';check(RG_Redline_Aperture_Header::theme()==='amber','invalid filter keeps safe flag');
$state['filter']=null;$state['override']='';$state['id']=8;
foreach([14,19] as $red_id){$state['id']=$red_id;check(RG_Redline_Aperture_Header::theme()==='red','Home/About red');}$state['id']=8;
$_GET['theme']='red';check(RG_Redline_Aperture_Header::theme()==='cyan','URL cannot change flag');
RG_Redline_Aperture_Header::assets();check($block_calls===1,'native block rendered before head assets print');
RG_Redline_Aperture_Header::assets();check($block_calls===1,'early renderer caches block');
check(in_array('native-cart-style',$enqueued_styles,true),'registered cart stylesheet enqueued');
check(in_array('native-cart-view',$enqueued_styles,true),'registered cart view stylesheet enqueued');
check(!in_array('unrelated-checkout-style',$enqueued_styles,true),'unrelated checkout styles excluded');
ob_start();RG_Redline_Aperture_Header::render();$html=ob_get_clean();
check(substr_count($html,'id="rgah-header"')===1,'single header');
check(substr_count($html,'class="rgah-float-shell"')===1,'one Float shell');
check(strpos($html,'rgah-hull')===false,'Aperture hull removed');
check(strpos($html,'redline-cyan.svg')!==false,'correct approved logo');
check(strpos($html,'Roun Groun')===false,'REDLINE alone');
check(strpos($html,'theme-choice')===false,'no customer colour picker');
check(strpos($html,'data-native-cart-stub')!==false,'native cart reused in body');
check($block_calls===1,'body does not render another block');
ob_start();RG_Redline_Aperture_Header::render();check(ob_get_clean()==='', 'hook reentry does not duplicate header');
check(in_array('rgah-enabled',RG_Redline_Aperture_Header::body([]),true),'replacement marker');
file_put_contents(__DIR__.'/assembled.html','<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>'.file_get_contents(__DIR__.'/../../rg-redline-aperture-header/assets/header.css').'</style></head><body style="margin:0;background:#111416">'.$html.'<main style="padding:40px;color:#ddd;font-family:sans-serif;min-height:4000px"><h1>Float candidate</h1><a href="#deep">Deep section</a><section id="deep" style="margin-top:2000px"><h2>Deep section</h2><a href="#rgah-header">Back to top</a></section></main><script>'.file_get_contents(__DIR__.'/../../rg-redline-aperture-header/assets/header.js').'</script></body></html>');
$block_markup='';$cache=new ReflectionProperty(RG_Redline_Aperture_Header::class,'cart');$cache->setAccessible(true);$cache->setValue(null,null);
check(strpos(RG_Redline_Aperture_Header::cart_html(),'aria-label="Open cart"')!==false,'empty native block has accessible cart link');
check(strpos(RG_Redline_Aperture_Header::cart_html(),'https://rg-redline.com/cart/')!==false,'guest fallback keeps native cart destination');
echo "$checks route/render assertions passed\n";
