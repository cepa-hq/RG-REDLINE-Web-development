<?php
define('ABSPATH', __DIR__);
$GLOBALS['admin']=false; $GLOBALS['feed']=false; $GLOBALS['embed']=false; $GLOBALS['account']=false; $GLOBALS['search']=false; $GLOBALS['page']=5; $GLOBALS['wp']=(object)['query_vars'=>[]];
$GLOBALS['hooks']=[]; $GLOBALS['assets']=[]; $GLOBALS['removed']=[]; $GLOBALS['cart_blocks']=0;
function add_filter($h,$f,$p=10,$a=1){$GLOBALS['hooks'][]=[$h,$f,$p,$a];}
function add_action($h,$f,$p=10,$a=1){add_filter($h,$f,$p,$a);}
function remove_action($h,$f,$p=10){$GLOBALS['removed'][]=[$h,$f,$p];}
function is_admin(){return $GLOBALS['admin'];} function is_feed(){return $GLOBALS['feed'];} function is_embed(){return $GLOBALS['embed'];}
function is_account_page(){return $GLOBALS['account'];} function is_page($ids){return in_array($GLOBALS['page'],$ids,true);}
function is_search(){return $GLOBALS['search'];} function get_permalink($id){return 'https://store.example/page-'.$id.'/';}
function apply_filters($h,$v){return $v;}
function home_url($path='/'){return 'https://store.example'.$path;}
function wc_get_page_permalink($name){return 'https://store.example/'.(['myaccount'=>'my-account'][$name]??$name).'/';}
function plugins_url($path,$file){return 'https://store.example/assets/'.$path;}
function esc_html($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');} function esc_attr($v){return esc_html($v);} function esc_url($v){return esc_html($v);}
function wp_enqueue_style($h,$u,$d=[],$v=false){$GLOBALS['assets'][]=$h;}
function wp_enqueue_script($h,$u,$d=[],$v=false,$args=[]){$GLOBALS['assets'][]=$h;}
class WooCommerce{}
function do_blocks($value){$GLOBALS['cart_blocks']++;return '<button class="native-mini-cart" aria-label="Open cart">Cart</button>';}
require __DIR__.'/../rg-redline-frontend/rg-redline-frontend.php';
$n=0;function check($ok,$label){global $n;$n++;if(!$ok){fwrite(STDERR,'FAILED '.$label."\n");exit(1);}}
check(RG_Redline_Frontend::toolbar(true)===false,'frontend toolbar hidden');
check(RG_Redline_Frontend::generator('WordPress WooCommerce')==='','frontend generator omitted');
$GLOBALS['admin']=true;check(RG_Redline_Frontend::toolbar(true)===true,'admin toolbar preserved');check(RG_Redline_Frontend::generator('native')==='native','admin metadata preserved');check(!RG_Redline_Frontend::standard(),'no admin shell');check(RG_Redline_Frontend::part('native',['attrs'=>['slug'=>'header']])==='native','no admin block changes');$GLOBALS['admin']=false;
check(RG_Redline_Frontend::standard(),'standard shop shell enabled without role gate');
$h=RG_Redline_Frontend::part('default',['attrs'=>['slug'=>'header','theme'=>'twentytwentyfive']]);
check(strpos($h,'rgf-header')!==false,'native header replaced');check(strpos($h,'weighted-wordmark.svg')!==false,'weighted brand');check(strpos($h,'native-mini-cart')!==false&&$GLOBALS['cart_blocks']===1,'native mini cart retained');check(strpos($h,'/my-account/')!==false&&strpos($h,'/my-account/wishlist/')!==false,'real account routes');check(strpos($h,'<details')!==false&&strpos($h,'<summary')!==false,'menu works without JS');
$f=RG_Redline_Frontend::part('default',['attrs'=>['slug'=>'footer']]);check(strpos($f,'WordPress')===false&&strpos($f,'Twenty Twenty')===false,'no platform credits');check(strpos($f,'href="#"')===false,'no placeholder navigation');check(strpos($f,'/returns-and-refunds/')!==false&&strpos($f,'/privacy-policy/')!==false,'real policy navigation');
check(RG_Redline_Frontend::part('extension',['attrs'=>['slug'=>'header','theme'=>'another-theme']])==='extension','extension theme not replaced');check(RG_Redline_Frontend::part('extension',['attrs'=>['slug'=>'mini-cart']])==='extension','unrelated part unchanged');
$checkout=RG_Redline_Frontend::part('native',['attrs'=>['slug'=>'checkout-header','theme'=>'woocommerce/woocommerce']]);check(strpos($checkout,'Return to cart')!==false&&strpos($checkout,'<details')===false,'focused checkout header');
foreach([14,19,21,3,28,9] as $id){$GLOBALS['page']=$id;check(!RG_Redline_Frontend::standard(),'custom page '.$id.' excluded');check(RG_Redline_Frontend::part('hidden stock header',['attrs'=>['slug'=>'header']])==='','unused stock header '.$id.' omitted');check(RG_Redline_Frontend::part('custom block',['attrs'=>['slug'=>'custom-policy']])==='custom block','actual custom content '.$id.' retained');}
$GLOBALS['page']=5;$GLOBALS['account']=true;check(!RG_Redline_Frontend::standard(),'account shell retained');$GLOBALS['account']=false;
$GLOBALS['wp']->query_vars=['rgra_access'=>''];check(!RG_Redline_Frontend::standard(),'Access shell retained including empty login route');$GLOBALS['wp']->query_vars=[];
$GLOBALS['feed']=true;check(!RG_Redline_Frontend::standard(),'no feed presentation');$GLOBALS['feed']=false;$GLOBALS['embed']=true;check(!RG_Redline_Frontend::standard(),'no embed presentation');$GLOBALS['embed']=false;
check(RG_Redline_Frontend::body(['existing'])===['existing','rgf-standard'],'body classes preserve prior values');RG_Redline_Frontend::assets();check(count($GLOBALS['assets'])===3,'scoped shell assets');$GLOBALS['assets']=[];$GLOBALS['page']=14;RG_Redline_Frontend::assets();check(!$GLOBALS['assets'],'no shell asset duplication on custom page');
check(RG_Redline_Frontend::copy('original','Great things are on the horizon','woocommerce')==='Equipment catalogue.','straight store hold copy');check(RG_Redline_Frontend::copy('original','Great things are on the horizon','another-domain')==='original','other translations retained');
RG_Redline_Frontend::prepare();check(count($GLOBALS['removed'])===4,'only frontend head presentation callbacks removed');
check(RG_Redline_Frontend::search_result('<script>original</script>',[],(object)['context'=>['postId'=>19]])==='<script>original</script>','normal page content unchanged');
$GLOBALS['search']=true;$result=RG_Redline_Frontend::search_result('<style>body{display:none}</style><script>pageAnimation()</script><main id="whole-page">Full page</main>',[],(object)['context'=>['postId'=>19]]);
check(strpos($result,'page-19/')!==false,'search result links actual context post');check(strpos($result,'<script')===false&&strpos($result,'<style')===false&&strpos($result,'whole-page')===false,'search does not embed full animated page');
check(RG_Redline_Frontend::search_result('content',[],(object)['context'=>[]])==='','missing search context does not invent link');
echo $n." frontend backend assertions passed (isolated doubles).\n";
