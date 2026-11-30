<?php
define('ABSPATH', __DIR__);
function esc_url($s){return htmlspecialchars($s,ENT_QUOTES);}
function home_url($s){return 'https://rg-redline.com/';}
function get_option($s){return true;}
function is_user_logged_in(){return false;}
class Render {static function heart_svg(){return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>';}
static function run(){$logo='assets/weighted-wordmark.svg';$shop='https://rg-redline.com/shop/';require __DIR__.'/../rg-redline-wishlist/view.php';}}
Render::run();
