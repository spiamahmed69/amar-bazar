<?php
// আমার বাজার — shared helpers: formatting, product cards, cart, flash, CSRF.
function esc($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function taka($n) { return '৳' . number_format((int)$n); }
function img_url($img) {
    if (!$img) return 'assets/img/p14.jpeg';
    if (strpos($img, 'http') === 0 || strpos($img, '/') === 0) return $img;
    return 'assets/img/' . $img;
}
function admin_img_url($img) {
    if (!$img) return '../assets/img/p14.jpeg';
    if (strpos($img, 'http') === 0 || strpos($img, '/') === 0) return $img;
    return '../assets/img/' . $img;
}
function product_url($p) { return 'product.php?slug=' . urlencode($p['slug']); }
function cat_url($slug) { return 'category.php?slug=' . urlencode($slug); }
function price_html($p) {
    if ($p['price_min'] !== $p['price_max']) {
        return taka($p['price_min']) . ' – ' . taka($p['price_max']);
    }
    $h = taka($p['price']);
    if (!empty($p['old_price']) && $p['old_price'] > $p['price']) $h .= ' <span class="old">' . taka($p['old_price']) . '</span>';
    return $h;
}
function discount_pct($p) {
    if (!empty($p['old_price']) && $p['old_price'] > $p['price']) {
        return (int)round(100 * ($p['old_price'] - $p['price']) / $p['old_price']);
    }
    return 0;
}
function stars_html() {
    // No earned ratings yet — five empty SVG stars + "0 reviews" (honest).
    $s = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2Z"/></svg>';
    return '<span class="stars">' . str_repeat($s, 5) . ' <small>0 reviews</small></span>';
}
function product_card($p) {
    $pct = discount_pct($p);
    $badge = $pct > 0 ? '<span class="sale-badge">-' . $pct . '%</span>' : '';
    $w = $p['weights'][0] ?? ['1 পিস', $p['price']];
    $html = '<article class="pcard">';
    $html .= '<a class="pimg" href="' . product_url($p) . '"><img src="' . esc(img_url($p['image'])) . '" alt="' . esc($p['name']) . '" loading="lazy">' . $badge . '</a>';
    $html .= '<div class="pbody">';
    $html .= '<h3 class="ptitle"><a href="' . product_url($p) . '">' . esc($p['name']) . '</a></h3>';
    $html .= stars_html();
    $html .= '<div class="price">' . price_html($p) . '</div>';
    $cart_svg = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>';
    $html .= '<div class="buy-row-card">';
    $html .= '<a class="btn" href="cart.php?add=' . (int)$p['id'] . '&w=0&buy=1">Buy Now</a>';
    $html .= '<a class="cart-sq" href="cart.php?add=' . (int)$p['id'] . '&w=0" aria-label="Add to Cart">' . $cart_svg . '</a>';
    $html .= '</div>';
    $html .= '</div></article>';
    return $html;
}
function cat_tile($c, $count) {
    return '<a class="cat-tile" href="' . cat_url($c['slug']) . '"><img src="' . esc(img_url($c['image'])) . '" alt="' . esc($c['name']) . '" loading="lazy"><b>' . esc($c['name']) . ' (' . (int)$count . ')</b></a>';
}
function page_head($title, $sub = '', $crumbs = []) {
    echo '<div class="page-head"><div class="container">';
    if ($crumbs) {
        echo '<div class="crumbs"><a href="index.php">Home</a>';
        foreach ($crumbs as $c) echo ' / ' . $c;
        echo '</div>';
    }
    echo '<h1>' . esc($title) . '</h1>';
    if ($sub !== '') echo '<p class="page-sub">' . esc($sub) . '</p>';
    echo '</div></div>';
}
function archive_banner($title, $sub = '') {
    // Full-width purple banner used on Shop / Category / Offers / New Arrivals.
    echo '<div class="archive-banner"><h1>' . esc($title) . '</h1>';
    if ($sub !== '') echo '<p>' . esc($sub) . '</p>';
    echo '</div>';
}
function lavender_banner($title, $sub = '') {
    // Lavender banner used on FAQ / About / Return / Terms / Shipping / Privacy / Blogs.
    echo '<div class="lavender-banner"><h1>' . esc($title) . '</h1>';
    if ($sub !== '') echo '<p>' . esc($sub) . '</p>';
    echo '</div>';
}
function grey_banner($title, $sub = '') {
    // Light-grey banner used on Contact.
    echo '<div class="grey-banner"><h1>' . esc($title) . '</h1>';
    if ($sub !== '') echo '<p>' . esc($sub) . '</p>';
    echo '</div>';
}
function flash($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function show_flash() {
    if (empty($_SESSION['flash'])) return;
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    echo '<div class="container"><div class="alert ' . esc($f['type']) . '">' . esc($f['msg']) . '</div></div>';
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check() {
    return !empty($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']);
}
function redirect($url) { header('Location: ' . $url); exit; }
function old($key, $def = '') { return esc($_POST[$key] ?? $def); }

// ---------- cart (session) ----------
function cart_key($pid, $w) { return (int)$pid . ':' . (int)$w; }
function cart_add($pid, $w, $qty = 1) {
    $p = get_product_by_id($pid);
    if (!$p) return false;
    $w = max(0, min(count($p['weights']) - 1, (int)$w));
    $k = cart_key($pid, $w);
    $_SESSION['cart'][$k] = min(99, ($_SESSION['cart'][$k] ?? 0) + max(1, (int)$qty));
    return true;
}
function cart_remove($key) { unset($_SESSION['cart'][$key]); }
function cart_set_qty($key, $qty) {
    $qty = (int)$qty;
    if ($qty <= 0) unset($_SESSION['cart'][$key]);
    else $_SESSION['cart'][$key] = min(99, $qty);
}
function cart_items() {
    $out = [];
    foreach ($_SESSION['cart'] ?? [] as $key => $qty) {
        [$pid, $w] = array_map('intval', explode(':', $key));
        $p = get_product_by_id($pid);
        if (!$p) continue;
        $w = max(0, min(count($p['weights']) - 1, $w));
        $opt = $p['weights'][$w];
        $out[] = ['key' => $key, 'product' => $p, 'weight' => $opt[0], 'price' => (int)$opt[1], 'qty' => (int)$qty, 'subtotal' => (int)$opt[1] * (int)$qty];
    }
    return $out;
}
function cart_count() { $n = 0; foreach ($_SESSION['cart'] ?? [] as $q) $n += (int)$q; return $n; }
function cart_subtotal() { $s = 0; foreach (cart_items() as $it) $s += $it['subtotal']; return $s; }
function delivery_fee($district, $subtotal) {
    if ($subtotal >= FREE_DELIVERY_MIN) return 0;
    return ($district === 'ঢাকা') ? DELIVERY_DHAKA : DELIVERY_OUTSIDE;
}
function order_status_bn($s) {
    return ['pending' => 'অপেক্ষমাণ', 'processing' => 'প্রসেসিং', 'shipped' => 'পাঠানো হয়েছে', 'delivered' => 'ডেলিভার হয়েছে', 'cancelled' => 'বাতিল'][$s] ?? $s;
}
function pager($base, $page, $pages) {
    if ($pages <= 1) return '';
    $h = '<div class="pager">';
    for ($i = 1; $i <= $pages; $i++) {
        $h .= ($i === $page) ? '<span class="cur">' . $i . '</span>' : '<a href="' . $base . 'page=' . $i . '">' . $i . '</a>';
    }
    return $h . '</div>';
}
