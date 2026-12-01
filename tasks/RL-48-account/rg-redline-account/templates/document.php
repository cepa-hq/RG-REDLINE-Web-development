<?php if (!defined('ABSPATH')) { exit; } $screen = $view->route['screen']; $logo = plugin_dir_url(dirname(__DIR__) . '/rg-redline-account.php') . 'assets/weighted-wordmark.svg?ver=' . RG_Redline_Account::VERSION; ?>
<!doctype html>
<html class="rgac-document" <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#080d11"><title><?php echo esc_html(wp_get_document_title()); ?></title><?php wp_head(); ?></head>
<body <?php body_class('rgac-shell'); ?>><?php wp_body_open(); ?>
<div id="ion-account" data-route="<?php echo esc_attr($screen); ?>">
  <div class="account-shell">
    <aside class="sidebar" aria-label="Account sidebar">
      <a class="brand" href="<?php echo esc_url(RG_Redline_Account::url('overview')); ?>" aria-label="REDLINE account overview"><img src="<?php echo esc_url($logo); ?>" alt="Roun Groun" width="170" height="27"><span>R E D L I N E <i></i></span></a>
      <div class="side-caption">MY ACCOUNT</div>
      <nav class="account-nav" aria-label="My account"><?php $view->nav(); ?></nav>
      <div class="sidebar-bottom"><a class="signout-link" href="<?php echo esc_url(RG_Redline_Account::logout_url()); ?>" data-rgac-signout><?php echo $view::icon('logout'); ?> Sign out <span class="slant">↗</span></a><div class="member"><span class="avatar"><?php echo esc_html($view->initials()); ?></span><span><b class="member-name"><?php echo esc_html($view->name()); ?></b><small>My account</small></span><?php echo $view::icon('chevron'); ?></div></div>
    </aside>
    <div class="workspace">
      <header class="topbar"><a class="mobile-brand" href="<?php echo esc_url(RG_Redline_Account::url('overview')); ?>" aria-label="REDLINE account overview"><img src="<?php echo esc_url($logo); ?>" alt="Roun Groun" width="118" height="19"><span>R E D L I N E</span></a><div class="breadcrumbs"><span>ACCOUNT</span><i>/</i><b><?php echo esc_html(strtoupper($view->screens[$screen][0])); ?></b></div><div class="top-actions"><span class="private-label"><?php echo $view::icon('lock'); ?> Private account</span><button class="round-button mobile-menu" type="button" data-rgac-action="menu" aria-label="Open account menu"><?php echo $view::icon('menu'); ?></button><a class="mini-avatar" href="<?php echo esc_url(RG_Redline_Account::url('details')); ?>" aria-label="Account details"><?php echo esc_html($view->initials()); ?></a></div></header>
      <main id="account-view"><noscript><nav class="nojs-account-nav" aria-label="Account pages"><?php $view->nav(); ?></nav></noscript><div class="account-notices"><?php wc_print_notices(); ?></div><div class="page"><?php $view->content(); ?></div></main>
      <footer class="account-footer"><span>ROUN GROUN <b>/</b> REDLINE</span><a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">SHOP <?php echo $view::icon('arrow'); ?></a></footer>
    </div>
  </div>
  <nav class="mobile-dock" aria-label="Quick account navigation"><?php foreach (['overview'=>'overview','orders'=>'box','wishlist'=>'heart'] as $key=>$icon): ?><a href="<?php echo esc_url(RG_Redline_Account::url($key)); ?>"<?php if($screen===$key){echo ' class="active" aria-current="page"';} ?>><?php echo $view::icon($icon); ?><span><?php echo esc_html($view->screens[$key][0]); ?></span></a><?php endforeach; ?><button type="button" data-rgac-action="menu"><?php echo $view::icon('menu'); ?><span>More</span></button></nav>
  <dialog id="account-dialog" aria-labelledby="dialog-title"><div class="dialog-top"><span class="eyebrow">REDLINE / ACCOUNT</span><button type="button" class="round-button" data-rgac-action="close-dialog" aria-label="Close dialog"><?php echo $view::icon('close'); ?></button></div><div id="dialog-content"></div></dialog>
  <dialog id="menu-dialog" aria-label="Account menu"><div class="menu-top"><span>MY ACCOUNT</span><button type="button" class="round-button" data-rgac-action="close-menu" aria-label="Close menu"><?php echo $view::icon('close'); ?></button></div><nav class="account-nav" aria-label="All account pages"><?php $view->nav(); ?></nav><a class="signout-link" href="<?php echo esc_url(RG_Redline_Account::logout_url()); ?>" data-rgac-signout><?php echo $view::icon('logout'); ?> Sign out</a></dialog>
  <div id="account-toast" role="status" aria-live="polite"></div>
</div>
<?php wp_footer(); ?></body></html>
