<?php
if (!defined('ABSPATH')) { exit; }

final class RG_Redline_Account_View {
    public $route;
    public $user;
    public $customer;
    public $wishlist;
    public $screens;
    public function __construct($route) {
        $this->route = $route; $this->user = wp_get_current_user(); $this->customer = new WC_Customer($this->user->ID);
        $this->wishlist = RG_Redline_Account_Service::wishlist_ids($this->user->ID);
        $this->screens = [
            'overview'=>['Overview','overview','My account','Your orders, identity and saved gear, within one private account.'],
            'orders'=>['Orders','box','Orders','Your purchase records, held within your account.'],
            'wishlist'=>['Wishlist','heart','Wishlist','Your saved selections, reserved in your private collection.'],
            'downloads'=>['Downloads','download','Downloads','Your digital files, indexed to your account.'],
            'addresses'=>['Addresses','pin','Addresses','Your delivery coordinates, managed within your account.'],
            'payments'=>['Payment methods','card','Payment methods','Your payment references, separate from your card details.'],
            'details'=>['Account details','person','Account details','Your identity and contact details, under your control.'],
            'security'=>['Security','shield','Security','Your credentials and access controls, in one place.'],
        ];
    }
    public static function icon($name) { return '<span data-rgac-icon="' . esc_attr($name) . '" aria-hidden="true"></span>'; }
    public function name() { return $this->user->display_name ?: $this->user->user_login; }
    public function initials() { return RG_Redline_Account_Service::initials($this->name()); }
    public function count() { return is_wp_error($this->wishlist) ? 0 : count($this->wishlist); }
    public function nav() {
        foreach ($this->screens as $key=>$data) {
            if ($key === 'wishlist' && (!class_exists('RG_Redline_Wishlist') || !RG_Redline_Wishlist::enabled())) { continue; }
            $active = $key === $this->route['screen'];
            echo '<a class="nav-item' . ($active ? ' active' : '') . '" href="' . esc_url(RG_Redline_Account::url($key)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . self::icon($data[1]) . '<span>' . esc_html($data[0]) . '</span>' . ($key === 'wishlist' ? '<span class="nav-count" data-rgac-wishlist-count>' . esc_html(str_pad((string) $this->count(), 2, '0', STR_PAD_LEFT)) . '</span>' : '') . '</a>';
        }
    }
    public function hero($title = '') {
        $s = $this->screens[$this->route['screen']];
        echo '<section class="page-hero"><div class="hero-copy"><h1>' . esc_html($title ?: $s[2]) . '<span class="period">.</span></h1><p>' . esc_html($s[3]) . '</p></div><div data-rgac-art="' . esc_attr($this->route['screen']) . '"></div></section>';
    }
    public static function link($label, $url, $primary = false, $icon = 'arrow', $extra = '') {
        return '<a class="ia-button' . ($primary ? ' primary' : '') . '" href="' . esc_url($url) . '" ' . $extra . '>' . esc_html($label) . self::icon($icon) . '</a>';
    }
    public static function badge($label, $neutral = false) { return '<span class="badge' . ($neutral ? ' neutral' : '') . '">' . esc_html($label) . '</span>'; }
    public static function empty_state($title, $text, $icon = 'box', $url = '') {
        echo '<div class="empty-state"><span>' . self::icon($icon) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($text) . '</p>' . ($url ? self::link('Browse equipment', $url, true) : '') . '</div>';
    }
    public static function section_title($title, $url = '') {
        echo '<div class="section-title"><h2>' . esc_html($title) . '</h2>' . ($url ? '<a class="text-link" href="' . esc_url($url) . '">View all' . self::icon('arrow') . '</a>' : '') . '</div>';
    }
    public function content() {
        $endpoint = $this->route['endpoint'];
        if ($endpoint === 'view-order') { $this->order_detail(); return; }
        if ($endpoint === 'edit-address' && $this->route['value'] !== '') { $this->address_form(); return; }
        if ($endpoint === 'add-payment-method') { $this->add_payment(); return; }
        $known = ['dashboard','orders','downloads','edit-address','payment-methods','delete-payment-method','set-default-payment-method','edit-account','wishlist','security'];
        if (!in_array($endpoint, $known, true)) {
            $this->hero('Account'); echo '<section class="panel form-panel rgac-native">'; do_action('woocommerce_account_' . $endpoint . '_endpoint', $this->route['value']); echo '</section>'; return;
        }
        $screen = $this->route['screen']; $this->hero(); $this->{$screen}();
    }
    public function timeline($order) {
        $status = $order->get_status();
        if (in_array($status, ['cancelled','failed','refunded'], true)) { echo '<p class="minor" style="margin-top:18px">' . esc_html(wc_get_order_status_name($status)) . '</p>'; return; }
        $paid = (bool) $order->get_date_paid(); $complete = $status === 'completed';
        echo '<div class="timeline"><div class="timeline-step done">Placed</div><div class="timeline-step ' . ($paid ? 'done' : 'current') . '">Payment</div><div class="timeline-step ' . ($paid && !$complete ? 'current' : ($complete ? 'done' : '')) . '">' . esc_html($complete ? 'Processed' : wc_get_order_status_name($status)) . '</div><div class="timeline-step ' . ($complete ? 'current' : '') . '">Complete</div></div>';
    }
    public function overview() {
        $addresses = 0; foreach (['billing','shipping'] as $type) { if ($this->customer->{'get_' . $type . '_address_1'}()) { ++$addresses; } }
        echo '<div class="metric-grid">';
        foreach ([['orders','Orders',wc_get_customer_order_count($this->user->ID),'box'],['wishlist','Wishlist',$this->count(),'heart'],['addresses','Addresses',$addresses,'pin']] as $m) {
            echo '<a class="metric" href="' . esc_url(RG_Redline_Account::url($m[0])) . '"><div><label>' . esc_html($m[1]) . '</label><strong' . ($m[0] === 'wishlist' ? ' data-rgac-wishlist-count' : '') . '>' . esc_html(str_pad((string) $m[2], 2, '0', STR_PAD_LEFT)) . '</strong></div><span class="metric-art">' . self::icon($m[3]) . '</span></a>';
        }
        echo '</div>';
        self::section_title('Latest order', RG_Redline_Account::url('orders'));
        $orders = wc_get_orders(['customer_id'=>$this->user->ID,'limit'=>1,'orderby'=>'date','order'=>'DESC']);
        if (!$orders) { self::empty_state('No orders yet', 'Your orders will appear here.', 'box', wc_get_page_permalink('shop')); }
        else {
            $o = $orders[0]; $names = []; foreach ($o->get_items() as $i) { $names[] = $i->get_name(); }
            echo '<section class="panel"><div class="panel-top"><span class="panel-label">ORDER / #' . esc_html($o->get_order_number()) . '</span>' . self::badge(wc_get_order_status_name($o->get_status()), $o->get_status() === 'completed') . '</div><div class="order-preview"><div class="product-mini">' . wp_kses_post(RG_Redline_Account_Service::order_image($o)) . '</div><div><h3>' . esc_html(implode(' + ', array_slice($names, 0, 2))) . (count($names) > 2 ? ' + ' . (count($names) - 2) : '') . '</h3><p class="minor">' . esc_html($o->get_item_count()) . ' items · ' . esc_html(wc_format_datetime($o->get_date_created())) . '</p>';
            $this->timeline($o); echo '</div><div class="order-value"><strong>' . wp_kses_post($o->get_formatted_order_total()) . '</strong>' . self::link('View order', $o->get_view_order_url(), true) . '</div></div></section>';
        }
        echo '<div class="dashboard-bottom">';
        foreach ([['details','person','Account details','Identity & contact information'],['security','shield','Security','Password & account access']] as $r) { echo '<a class="route-card" href="' . esc_url(RG_Redline_Account::url($r[0])) . '"><span>' . self::icon($r[1]) . '</span><div><strong>' . esc_html($r[2]) . '</strong><small>' . esc_html($r[3]) . '</small></div><span class="arrow">' . self::icon('arrow') . '</span></a>'; }
        echo '</div>';
        do_action('woocommerce_account_dashboard');
    }
    public function orders() {
        $filter = isset($_GET['status']) && is_string($_GET['status']) ? sanitize_key(wp_unslash($_GET['status'])) : '';
        $search = isset($_GET['order_id']) && is_string($_GET['order_id']) ? substr(sanitize_text_field(wp_unslash($_GET['order_id'])), 0, 40) : '';
        $page = is_scalar($this->route['value']) ? max(1, (int) $this->route['value']) : 1;
        echo '<div class="toolbar"><div class="segmented" aria-label="Order status">';
        foreach ([''=>'All orders','processing'=>'Processing','completed'=>'Completed'] as $key=>$label) {
            $url = $key ? add_query_arg('status', $key, RG_Redline_Account::url('orders')) : RG_Redline_Account::url('orders');
            echo '<a class="segment-link' . ($key === $filter ? ' active' : '') . '" href="' . esc_url($url) . '"' . ($key === $filter ? ' aria-current="true"' : '') . '>' . esc_html($label) . '</a>';
        }
        echo '</div><form class="search" method="get" action="' . esc_url(RG_Redline_Account::url('orders')) . '"><span>' . self::icon('search') . '</span><input type="search" name="order_id" placeholder="Search order ID" aria-label="Search order ID" value="' . esc_attr($search) . '">' . ($filter ? '<input type="hidden" name="status" value="' . esc_attr($filter) . '">' : '') . '<button class="sr-only" type="submit">Find order</button></form></div>';
        $result = RG_Redline_Account_Service::orders($this->user->ID, $page, $filter, $search);
        if (!$result->orders) { self::empty_state($search || $filter ? 'No matching orders' : 'No orders yet', $search || $filter ? 'Change the search or status filter.' : 'Your orders will appear here.', 'box', $search || $filter ? '' : wc_get_page_permalink('shop')); return; }
        echo '<div class="orders-list">';
        foreach ($result->orders as $o) {
            echo '<article class="panel order-row"><div class="product-mini">' . wp_kses_post(RG_Redline_Account_Service::order_image($o)) . '</div><div><h3>#' . esc_html($o->get_order_number()) . '</h3><p class="minor">' . esc_html(wc_format_datetime($o->get_date_created())) . ' · ' . esc_html($o->get_item_count()) . ' items</p></div><div class="row-meta">' . self::badge(wc_get_order_status_name($o->get_status()), $o->get_status() === 'completed') . '<div class="order-total">' . wp_kses_post($o->get_formatted_order_total()) . '</div></div><div class="row-actions">' . self::link('View order', $o->get_view_order_url()) . '</div></article>';
        }
        echo '</div><nav class="pagination" aria-label="Order pages">';
        foreach (['Previous'=>$page > 1 ? $page - 1 : 0, 'Next'=>$page < $result->max_num_pages ? $page + 1 : 0] as $label=>$number) {
            if ($number) { $url = RG_Redline_Account::url('orders', $number); if ($filter) { $url = add_query_arg('status',$filter,$url); } echo self::link($label,$url,false,$label==='Previous'?'back':'arrow'); }
        }
        echo '</nav>';
    }
    public function order_detail() {
        echo '<a class="detail-back" href="' . esc_url(RG_Redline_Account::url('orders')) . '">' . self::icon('back') . ' All orders</a>';
        $this->hero('Order details');
        $order = RG_Redline_Account_Service::own_order($this->route['value'], $this->user->ID);
        if (!$order) { self::empty_state('Order unavailable', 'This order is not available in your account.', 'lock'); return; }
        echo '<section class="panel" style="margin-bottom:20px"><div class="panel-top"><span class="panel-label">#' . esc_html($order->get_order_number()) . ' / ' . esc_html(wc_format_datetime($order->get_date_created())) . '</span>' . self::badge(wc_get_order_status_name($order->get_status()), $order->get_status() === 'completed') . '</div><div style="padding:0 24px 24px">'; $this->timeline($order); echo '</div></section><div class="detail-grid"><div><section class="panel"><div class="panel-top"><h3>Order items</h3><span class="minor">' . esc_html($order->get_item_count()) . ' items</span></div><div class="detail-items">';
        foreach ($order->get_items() as $item) {
            $product = $item->get_product();
            echo '<div class="line-item"><div class="product-mini">' . wp_kses_post($product ? $product->get_image('woocommerce_thumbnail') : wc_placeholder_img('woocommerce_thumbnail')) . '</div><div><h3>' . esc_html($item->get_name()) . '</h3><span class="minor">Quantity ' . esc_html($item->get_quantity()) . '</span>';
            wc_display_item_meta($item);
            echo '</div><strong>' . wp_kses_post($order->get_formatted_line_subtotal($item)) . '</strong></div>';
        }
        echo '</div></section>';
        foreach (['shipping'=>'Delivery address','billing'=>'Billing address'] as $type=>$label) {
            $address = $order->{'get_formatted_' . $type . '_address'}(); if (!$address) { continue; }
            echo '<section class="panel address-card" style="margin-top:20px;min-height:0"><div class="address-type"><span>' . self::icon('pin') . esc_html(strtoupper($label)) . '</span></div><address>' . wp_kses_post($address) . '</address></section>';
        }
        echo '</div><section class="panel summary"><h3>Order summary</h3>';
        foreach ($order->get_order_item_totals() as $key=>$total) { echo '<div class="summary-row' . ($key === 'order_total' ? ' total' : '') . '"><span>' . esc_html(rtrim(wp_strip_all_tags($total['label']), ':')) . '</span><span>' . wp_kses_post($total['value']) . '</span></div>'; }
        echo '<button type="button" class="ia-button" data-rgac-action="print">Print order' . self::icon('download') . '</button>';
        foreach (wc_get_account_orders_actions($order) as $key=>$action) { if ($key === 'view') { continue; } echo self::link($action['name'], $action['url'], $key === 'pay'); }
        echo '</section></div>';
        $notes = $order->get_customer_order_notes();
        if ($notes) { self::section_title('Order updates'); echo '<section class="panel order-notes">'; foreach ($notes as $note) { echo '<article><span class="minor">' . esc_html(wc_format_datetime(new WC_DateTime($note->comment_date))) . '</span><p>' . wp_kses_post(wpautop($note->comment_content)) . '</p></article>'; } echo '</section>'; }
        // Third-party delivery/payment extensions keep their own real order panels. Avoid duplicating Woo's core table.
        $core = has_action('woocommerce_view_order', 'woocommerce_order_details_table');
        if ($core !== false) { remove_action('woocommerce_view_order', 'woocommerce_order_details_table', $core); }
        do_action('woocommerce_view_order', $order->get_id());
        if ($core !== false) { add_action('woocommerce_view_order', 'woocommerce_order_details_table', $core); }
    }
    public function wishlist() {
        if (!class_exists('RG_Redline_Wishlist') || !RG_Redline_Wishlist::enabled()) { self::empty_state('Wishlist unavailable', 'The wishlist is not available for this account yet.', 'heart'); return; }
        if (is_wp_error($this->wishlist)) { self::empty_state('Wishlist unavailable', 'Your saved list could not be loaded. Refresh this page to try again.', 'heart'); return; }
        echo '<noscript><p class="rgac-notice">JavaScript is needed to update or filter saved items.</p><style>#ion-account [data-rgac-remove]{display:none}</style></noscript><div class="toolbar"><span class="item-count" id="wish-count">' . esc_html($this->count()) . ' saved items</span><div class="wishlist-controls"><label class="search"><span>' . self::icon('search') . '</span><input id="wish-search" type="search" placeholder="Find a saved item" aria-label="Find a saved item"></label><label class="field"><span class="sr-only">Sort wishlist</span><select id="wish-sort" aria-label="Sort wishlist"><option value="saved">Recently saved</option><option value="low">Price: low to high</option><option value="high">Price: high to low</option></select></label></div></div><div id="wishlist-error" class="rgac-notice error" role="alert" hidden><p></p><button type="button" class="ia-button" data-rgac-action="wishlist-retry">Try again</button></div><div class="catalog-grid" id="wish-grid" aria-live="polite">';
        $meta = [];
        foreach ($this->wishlist as $id) { $p = RG_Redline_Wishlist::product($id); if ($p) { $meta[] = RG_Redline_Wishlist::card($p); } }
        if (!$this->wishlist) { self::empty_state('Your wishlist is empty', 'Saved items will appear here.', 'heart', wc_get_page_permalink('shop')); }
        foreach ($this->wishlist as $id) { $p = RG_Redline_Wishlist::product($id); $this->wish_card($p, $id); }
        echo '</div><script type="application/json" id="rgac-wishlist-data">' . wp_json_encode(['ids'=>$this->wishlist, 'products'=>$meta], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>';
    }
    public function wish_card($p, $id) {
        if (!$p) { echo '<article class="product-card unavailable" data-product-id="' . esc_attr($id) . '"><div class="product-info"><h3>Product no longer listed</h3><p class="minor">This saved product is currently unavailable.</p><button class="ia-button" type="button" data-rgac-remove="' . esc_attr($id) . '">Remove from wishlist</button></div></article>'; return; }
        echo '<article class="product-card" data-product-id="' . esc_attr($id) . '"><div class="product-stage"><button class="heart-button" type="button" data-rgac-remove="' . esc_attr($id) . '" aria-label="' . esc_attr('Remove ' . $p->get_name() . ' from wishlist') . '" aria-pressed="true">' . self::icon('heart') . '</button><a href="' . esc_url($p->get_permalink()) . '" aria-label="' . esc_attr('View ' . $p->get_name()) . '">' . wp_kses_post($p->get_image('woocommerce_thumbnail', ['loading'=>'lazy'])) . '</a></div><div class="product-info"><div class="product-category">' . esc_html($p->is_in_stock() ? 'In stock' : 'Out of stock') . '</div><h3><a href="' . esc_url($p->get_permalink()) . '">' . esc_html($p->get_name()) . '</a></h3><p class="price">' . wp_kses_post($p->get_price_html()) . '</p>' . self::link($p->is_type('variable') ? 'Choose options' : 'View item', $p->get_permalink()) . '</div></article>';
    }
    public function downloads() {
        $all = wc_get_customer_available_downloads($this->user->ID);
        if (!$all) { self::empty_state('No downloads available', 'Files included with your orders will appear here.', 'download'); return; }
        $page = isset($_GET['file_page']) && is_scalar($_GET['file_page']) ? max(1, (int) $_GET['file_page']) : 1;
        $items = array_slice($all, ($page - 1) * 20, 20);
        echo '<div class="download-grid">';
        foreach ($items as $d) { echo '<article class="panel download-card"><span class="file-type">' . esc_html($d['downloads_remaining'] === '' ? 'UNLIMITED' : $d['downloads_remaining'] . ' REMAINING') . '</span><div class="file-visual">' . self::icon('file') . '</div><span class="eyebrow">DOCUMENTATION</span><h3>' . esc_html($d['download_name']) . '</h3><p class="minor">Order #' . esc_html($d['order_id']) . ($d['access_expires'] ? ' · Expires ' . esc_html(date_i18n(wc_date_format(), strtotime($d['access_expires']))) : '') . '</p>' . self::link('Download', $d['download_url'], true, 'download') . '</article>'; }
        echo '</div><nav class="pagination" aria-label="Download pages">';
        if ($page > 1) { echo self::link('Previous', add_query_arg('file_page', $page - 1, RG_Redline_Account::url('downloads')), false, 'back'); }
        if ($page * 20 < count($all)) { echo self::link('Next', add_query_arg('file_page', $page + 1, RG_Redline_Account::url('downloads'))); }
        echo '</nav>'; do_action('woocommerce_after_available_downloads', $all);
    }
    public function addresses() {
        echo '<div class="address-grid">';
        foreach (['shipping'=>'Shipping','billing'=>'Billing'] as $type=>$label) {
            $address = $this->customer->{'get_' . $type}();
            $formatted = WC()->countries->get_formatted_address($address);
            echo '<article class="panel address-card"><div class="address-type"><span>' . self::icon('pin') . esc_html(strtoupper($label)) . '</span>' . self::badge($formatted ? 'Saved' : 'Not set', !$formatted) . '</div>';
            if ($formatted) { echo '<address>' . wp_kses_post($formatted) . '</address>'; }
            else { echo '<h3>No ' . esc_html(strtolower($label)) . ' address</h3><address>Add the address used for your orders.</address>'; }
            echo '<a class="text-link" href="' . esc_url(RG_Redline_Account::url('addresses',$type)) . '" data-rgac-address>' . ($formatted ? 'Edit address' : 'Add address') . self::icon('edit') . '</a></article>';
        }
        echo '</div>';
    }
    public function address_form() {
        $type = $this->route['value'];
        if (!in_array($type, ['billing','shipping'], true)) { $this->hero(); self::empty_state('Address unavailable', 'Choose a billing or shipping address.', 'pin'); return; }
        echo '<a class="detail-back" href="' . esc_url(RG_Redline_Account::url('addresses')) . '">' . self::icon('back') . ' All addresses</a>'; $this->hero('Edit ' . $type . ' address');
        echo '<section class="panel form-panel rgac-native" data-rgac-native-address>';
        ob_start(); woocommerce_account_edit_address($type); $form = ob_get_clean();
        $form = preg_replace('/(<form\b[^>]*>)/i', '$1<input type="hidden" name="rgac_form" value="address">', $form, 1);
        echo $form; // Native Woo template output, including its nonces, locale fields and extension hooks.
        echo '</section>';
    }
    public function payments() {
        $methods = wc_get_customer_saved_methods_list($this->user->ID);
        do_action('woocommerce_before_account_payment_methods', (bool) $methods);
        echo '<div class="payment-grid">';
        foreach ($methods as $type=>$list) { foreach ($list as $m) {
            $brand = wc_get_credit_card_type_label($m['method']['brand'] ?? ''); if (!$brand) { $brand = $m['display_name'] ?? 'Payment method'; }
            $last4 = $m['method']['last4'] ?? '';
            echo '<div><div class="panel payment-card"><div class="payment-top"><span class="chip"></span><span class="payment-network">' . esc_html($brand) . '</span></div><div class="card-digits">' . ($last4 ? '•••• &nbsp;•••• &nbsp;•••• &nbsp;' . esc_html($last4) : esc_html($brand)) . '</div><div class="payment-bottom"><span>PAYMENT METHOD<strong>' . esc_html($brand) . '</strong></span><span>EXPIRES<strong>' . esc_html($m['expires'] ?? '—') . '</strong></span></div></div><div class="card-actions">' . (!empty($m['is_default']) ? self::badge('Default') : self::badge('Saved',true));
            foreach ($m['actions'] ?? [] as $key=>$a) { echo '<a class="text-link" href="' . esc_url($a['url']) . '"' . ($key === 'delete' ? ' data-rgac-delete-method' : '') . '>' . esc_html($a['name']) . self::icon($key === 'delete' ? 'close' : 'arrow') . '</a>'; }
            echo '</div></div>';
        } }
        $available = array_filter(WC()->payment_gateways()->get_available_payment_gateways(), function ($g) { return $g->supports('add_payment_method'); });
        if ($available) { echo '<a class="add-card" href="' . esc_url(RG_Redline_Account::url('add-payment-method')) . '"><span class="add-symbol">+</span><strong>Add payment method</strong><small>Continue with the payment provider</small></a>'; }
        elseif (!$methods) { echo '<div class="add-card"><span class="add-symbol">' . self::icon('card') . '</span><strong>No saved payment methods</strong><small>Available payment options appear at checkout.</small></div>'; }
        echo '</div>'; do_action('woocommerce_after_account_payment_methods', (bool) $methods);
    }
    public function add_payment() {
        echo '<a class="detail-back" href="' . esc_url(RG_Redline_Account::url('payments')) . '">' . self::icon('back') . ' Payment methods</a>'; $this->hero('Add payment method');
        echo '<section class="panel form-panel rgac-native">'; woocommerce_account_add_payment_method(); echo '</section>';
    }
    private static function profile_field($label, $name, $value, $type = 'text', $wide = false, $autocomplete = '') {
        echo '<label class="field' . ($wide ? ' wide' : '') . '">' . esc_html($label) . '<input type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" id="' . esc_attr($name) . '" value="' . esc_attr($value) . '"' . ($autocomplete ? ' autocomplete="' . esc_attr($autocomplete) . '"' : '') . ($name !== 'account_phone' ? ' required' : '') . '></label>';
    }
    public function details() {
        $posted = isset($_POST['rgac_form']) && $_POST['rgac_form'] === 'profile';
        $value = function ($key, $fallback) use ($posted) { return $posted && isset($_POST[$key]) && is_string($_POST[$key]) ? wc_clean(wp_unslash($_POST[$key])) : $fallback; };
        do_action('woocommerce_before_edit_account_form');
        echo '<section class="panel form-panel"><div class="profile-header"><span class="profile-avatar">' . esc_html($this->initials()) . '</span><span><strong>' . esc_html($this->name()) . '</strong><small>Personal information</small></span></div><form method="post" action="' . esc_url(RG_Redline_Account::url('details')) . '" class="woocommerce-EditAccountForm" data-rgac-profile>';
        do_action('woocommerce_edit_account_form_start'); echo '<input type="hidden" name="rgac_form" value="profile"><div class="field-grid">';
        self::profile_field('First name','account_first_name',$value('account_first_name',$this->user->first_name),'text',false,'given-name');
        self::profile_field('Last name','account_last_name',$value('account_last_name',$this->user->last_name),'text',false,'family-name');
        self::profile_field('Display name','account_display_name',$value('account_display_name',$this->name()),'text',true,'nickname');
        self::profile_field('Email address','account_email',$value('account_email',$this->user->user_email),'email',false,'email');
        self::profile_field('Phone number','account_phone',$value('account_phone',$this->customer->get_billing_phone()),'tel',false,'tel');
        echo '</div>'; do_action('woocommerce_edit_account_form_fields'); do_action('woocommerce_edit_account_form');
        echo '<div class="form-actions"><a class="text-link" href="' . esc_url(RG_Redline_Account::url('security')) . '">Password & access' . self::icon('arrow') . '</a><button class="ia-button primary" type="submit" name="save_account_details" value="Save changes">Save changes' . self::icon('arrow') . '</button></div>';
        wp_nonce_field('save_account_details','save-account-details-nonce'); echo '<input type="hidden" name="action" value="save_account_details">'; do_action('woocommerce_edit_account_form_end'); echo '</form></section>'; do_action('woocommerce_after_edit_account_form');
    }
    public function security() {
        echo '<div class="security-grid"><section class="panel security-card"><div class="security-emblem">' . self::icon('lock') . '</div><h3>Password</h3><p>Change the password used to access your account.</p><div class="password-marks" aria-label="Hidden password">••••••••••••</div><a class="ia-button primary" href="#change-password" data-rgac-password>Change password' . self::icon('key') . '</a></section><section class="panel security-card"><div class="security-emblem">' . self::icon('fingerprint') . '</div><h3>Account access</h3><div class="security-row"><span><b>Email address</b><small>' . esc_html($this->user->user_email) . '</small></span><a class="text-link" href="' . esc_url(RG_Redline_Account::url('details')) . '">Edit' . self::icon('arrow') . '</a></div><div class="security-row"><span><b>Google sign-in</b><small>Unconnected</small></span><span class="badge neutral">Unavailable</span></div><div class="security-row"><span><b>Current account</b><small>Close this session</small></span><a class="text-link" href="' . esc_url(RG_Redline_Account::logout_url()) . '" data-rgac-signout>Sign out' . self::icon('logout') . '</a></div></section></div><section class="panel form-panel" id="change-password" data-rgac-password-panel style="margin-top:20px"><h2>Change password</h2><form method="post" action="' . esc_url(RG_Redline_Account::url('security')) . '"><input type="hidden" name="rgac_form" value="password"><div class="field-grid">';
        foreach (['password_current'=>['Current password','current-password'], 'password_1'=>['New password','new-password'], 'password_2'=>['Confirm new password','new-password']] as $key=>$p) { echo '<label class="field wide">' . esc_html($p[0]) . '<input type="password" name="' . esc_attr($key) . '" autocomplete="' . esc_attr($p[1]) . '" required' . ($key !== 'password_current' ? ' minlength="12" maxlength="128"' : '') . '></label>'; }
        echo '</div>'; wp_nonce_field('rgac_change_password','rgac-password-nonce'); echo '<div class="form-actions"><span class="minor">Use 12 or more characters.</span><button type="submit" class="ia-button primary">Change password' . self::icon('key') . '</button></div></form></section>';
    }
}
