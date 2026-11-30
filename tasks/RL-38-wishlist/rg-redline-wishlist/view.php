<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="rgwl" data-rg-wishlist-view aria-labelledby="rgwl-title">
  <header class="rgwl-topline">
    <a class="rgwl-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Roun Groun REDLINE home"><img src="<?php echo esc_url($logo); ?>" alt="roun groun" width="230" height="50"><span>REDLINE</span></a>
    <a class="rgwl-back" href="<?php echo esc_url($shop); ?>">Explore equipment <span aria-hidden="true">↗</span></a>
  </header>
  <?php if (!get_option('rg_redline_wishlist_released')) : ?><p class="rgwl-preview">Design preview · visible to store managers only</p><?php endif; ?>
  <div class="rgwl-hero">
    <div class="rgwl-hero-copy"><p class="rgwl-eyebrow"><span></span> YOUR PERSONAL EQUIPMENT INDEX</p><h1 id="rgwl-title">Worth keeping<br><span>in sight.</span></h1><p>Your next expedition starts with a shortlist. Keep the equipment that matters, ready when you are.</p><div class="rgwl-facts"><span><b data-rg-wishlist-count>0</b> saved</span><span class="rgwl-persistence"><?php echo is_user_logged_in() ? 'Connected to your account' : 'Saved on this browser'; ?></span></div></div>
    <div class="rgwl-beacon" aria-hidden="true"><div class="rgwl-orbit rgwl-orbit-a"></div><div class="rgwl-orbit rgwl-orbit-b"></div><div class="rgwl-beacon-frame"></div><div class="rgwl-heart-object"><?php echo self::heart_svg(); ?></div><span class="rgwl-coordinate rgwl-coordinate-a">RG / PERSONAL</span><span class="rgwl-coordinate rgwl-coordinate-b">SAVED. NOT FORGOTTEN.</span><i class="rgwl-signal rgwl-signal-a"></i><i class="rgwl-signal rgwl-signal-b"></i></div>
  </div>
  <?php if (!is_user_logged_in()) : ?><aside class="rgwl-guest-note">Your saves stay in this browser. Sign in below to keep them in your account across devices.</aside><?php endif; ?>
  <div class="rgwl-toolbar"><div><h2>Your wishlist</h2><p data-rg-wishlist-summary>Loading your saved equipment…</p></div><div class="rgwl-tools"><label class="rgwl-search"><span class="screen-reader-text">Find saved equipment</span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg><input type="search" data-rg-wishlist-search placeholder="Find saved equipment" autocomplete="off"></label><label><span class="screen-reader-text">Sort wishlist</span><select data-rg-wishlist-sort><option value="newest">Recently saved</option><option value="name">Name: A–Z</option><option value="price-low">Price: low to high</option><option value="price-high">Price: high to low</option></select></label></div></div>
  <div class="rgwl-message" data-rg-wishlist-error hidden role="alert"><p></p><button type="button" data-rg-wishlist-retry>Try again</button></div>
  <div class="rgwl-grid" data-rg-wishlist-grid aria-busy="true"></div>
  <div class="rgwl-empty" data-rg-wishlist-empty hidden><div class="rgwl-empty-mark" aria-hidden="true"><?php echo self::heart_svg(); ?></div><p class="rgwl-eyebrow">ROOM FOR WHAT COMES NEXT</p><h2>Your next move belongs here.</h2><p>Tap the heart on any product to keep it in sight. It turns cyan when it’s saved.</p><a class="rgwl-primary" href="<?php echo esc_url($shop); ?>">Explore equipment <span aria-hidden="true">↗</span></a></div>
  <div class="rgwl-no-results" data-rg-wishlist-no-results hidden><h3>No matching equipment</h3><p>Try another name, or clear your search to see everything you’ve saved.</p><button type="button" data-rg-wishlist-clear-search>Clear search</button></div>
  <footer class="rgwl-foot"><span><i></i> YOUR LIST. YOUR NEXT MOVE.</span><a href="<?php echo esc_url($shop); ?>">Keep exploring <span aria-hidden="true">→</span></a></footer>
  <noscript><p>Enable JavaScript to view and update saved equipment. Your account navigation and the shop remain available.</p></noscript>
</section>
