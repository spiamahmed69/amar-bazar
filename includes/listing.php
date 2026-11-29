<?php
// Shared shop listing (Shop / Category / Offers / New Arrivals) — Barir Bazar style:
// purple banner, left filter card, 4-col grid, numbered pagination.
// Categories are MULTI-SELECT (cat[]=slug, OR logic). On mobile the filter
// is a slide-in drawer from the left; on desktop it is a normal sidebar.
// Results refresh via AJAX (?ajax=1 returns only the results fragment).
// All icons are inline SVG — no emoji.
function shop_selected_cats($opts) {
    // Selected categories: repeated ?cat[]=slug params (checkboxes), or a
    // single ?cat=slug for back-compat. Anything not a real category slug
    // is ignored. On a category page with no explicit selection, the page's
    // own category is the selection.
    $valid = array_column(get_categories(), 'slug');
    $req = $_GET['cat'] ?? null;
    $sel = [];
    if (is_array($req)) {
        foreach ($req as $s) if (in_array($s, $valid, true)) $sel[] = $s;
    } elseif (is_string($req) && $req !== '' && in_array($req, $valid, true)) {
        $sel[] = $req;
    }
    if (!$sel && !empty($opts['cat'])) $sel = [$opts['cat']];
    return array_values(array_unique($sel));
}
function shop_hidden_inputs($arr, $exclude = []) {
    // Hidden inputs for a GET form, preserving current params — including
    // array params such as cat[] (a plain esc() on an array would break).
    $h = '';
    foreach ($arr as $k => $v) {
        if (in_array($k, $exclude, true)) continue;
        if (is_array($v)) {
            foreach ($v as $x) $h .= '<input type="hidden" name="' . esc($k) . '[]" value="' . esc($x) . '">';
        } else {
            $h .= '<input type="hidden" name="' . esc($k) . '" value="' . esc($v) . '">';
        }
    }
    return $h;
}
function shop_listing_data($opts) {
    $page = max(1, (int)($_GET['page'] ?? 1));
    $per = 12;
    $q = trim($_GET['q'] ?? '');
    $sort = $_GET['sort'] ?? 'featured';
    $min = $_GET['min'] ?? '';
    $max = $_GET['max'] ?? '';
    $cats_sel = shop_selected_cats($opts);
    $o = array_merge($opts, ['cats' => $cats_sel, 'q' => $q, 'sort' => $sort, 'min' => $min, 'max' => $max, 'limit' => $per, 'offset' => ($page - 1) * $per]);
    [$items, $total] = get_products($o);
    $pages = max(1, (int)ceil($total / $per));
    $qs = $_GET; unset($qs['page'], $qs['ajax']);
    return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages, 'per' => $per,
        'q' => $q, 'sort' => $sort, 'min' => $min, 'max' => $max, 'cats_sel' => $cats_sel, 'qs' => $qs, 'cats' => get_categories()];
}
function render_shop_results($d, $base) {
    // Toolbar + product grid + pagination only (also the ?ajax=1 fragment).
    $items = $d['items']; $total = $d['total']; $page = $d['page']; $pages = $d['pages']; $per = $d['per'];
    $q = $d['q']; $sort = $d['sort']; $min = $d['min']; $max = $d['max']; $qs = $d['qs'];
    ?>
    <div class="toolbar">
      <span class="muted">Showing <?= $total ? (($page - 1) * $per + 1) : 0 ?>–<?= min($total, $page * $per) ?> of <?= $total ?> results<?= $q !== '' ? ' for "' . esc($q) . '"' : '' ?></span>
      <form method="get" action="<?= esc($base) ?>" class="sort-form" style="display:flex;gap:8px;align-items:center">
        <?= shop_hidden_inputs($qs, ['sort', 'page']) ?>
        <select name="sort" onchange="this.form.requestSubmit()" aria-label="সাজান">
          <option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Sort: Featured</option>
          <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
          <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
          <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A–Z</option>
        </select>
      </form>
    </div>
    <?php if (!$items): ?>
      <div class="empty"><p>কোনো পণ্য পাওয়া যায়নি।</p><a class="btn" href="shop.php">সব পণ্য দেখুন</a></div>
    <?php else: ?>
      <div class="pgrid four">
        <?php foreach ($items as $p) echo product_card($p); ?>
      </div>
      <?php
      $pq = $qs; $pq['sort'] = $sort; if ($min !== '') $pq['min'] = $min; if ($max !== '') $pq['max'] = $max;
      $b = $base . (strpos($base, '?') === false ? '?' : '&') . http_build_query($pq) . '&';
      echo pager($b, $page, $pages);
      ?>
    <?php endif; ?>
    <?php
}
function shop_ajax_entry($title, $sub, $base, $opts) {
    // ?ajax=1 returns only the results fragment (toolbar + grid + pager)
    // so the product list can refresh without a full page reload.
    // Call this at the top of shop.php / category.php / offers.php /
    // new-arrivals.php, before the header is included.
    if (($_GET['ajax'] ?? '') !== '1') return;
    header('Content-Type: text/html; charset=utf-8');
    render_shop_results(shop_listing_data($opts), $base);
    exit;
}
function render_shop($title, $sub, $base, $opts) {
    $d = shop_listing_data($opts);
    $cats = $d['cats']; $cats_sel = $d['cats_sel']; $q = $d['q']; $sort = $d['sort']; $min = $d['min']; $max = $d['max']; $qs = $d['qs'];
    $search_svg = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>';
    $chev = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';
    $x_svg = '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>';
    ?>
    <?php archive_banner($title, $sub); ?>
    <div class="container">
      <div class="shop-layout">
        <button class="btn btn-dark filter-toggle" id="filterToggle" aria-label="ফিল্টার খুলুন">
          <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3Z"/></svg>
          Filter দেখান
        </button>
        <div class="filter-overlay" id="filterOverlay"></div>
        <aside class="shop-side" id="shopSide" aria-label="ফিল্টার">
          <div class="filter-head"><b>Filter</b><button type="button" class="filter-close" id="filterClose" aria-label="বন্ধ করুন"><?= $x_svg ?></button></div>
          <form method="get" action="<?= esc($base) ?>" id="filterForm">
            <?= shop_hidden_inputs($qs, ['min', 'max', 'page', 'q', 'sort', 'cat', 'ajax']) ?>
            <div class="side-card">
              <h3>Search Products</h3>
              <div class="suggest-anchor">
                <div class="filter-row">
                  <input type="search" name="q" class="live-search" autocomplete="off" placeholder="Search products..." value="<?= esc($q) ?>" aria-label="পণ্য খুঁজুন">
                  <button type="submit" aria-label="খুঁজুন"><?= $search_svg ?></button>
                </div>
              </div>
            </div>
            <div class="side-card">
              <h3>Categories</h3>
              <ul>
                <li><a href="shop.php" class="<?= empty($cats_sel) ? 'active' : '' ?>">All Products <span><?= (int)get_products(['limit' => 1000])[1] ?></span></a></li>
                <?php foreach ($cats as $c): ?>
                  <li><label><span><input type="checkbox" name="cat[]" value="<?= esc($c['slug']) ?>" <?= in_array($c['slug'], $cats_sel, true) ? 'checked' : '' ?> style="width:auto;margin-right:6px"> <?= esc($c['name']) ?></span> <span><?= cat_count($c['slug']) ?></span></label></li>
                <?php endforeach; ?>
              </ul>
              <div class="filter-sec">
                <button type="button" class="filter-sec-btn">Size <?= $chev ?></button>
                <div class="sec-body" style="display:none">
                  <label style="display:flex;gap:8px;align-items:center;padding:4px 0"><input type="checkbox" style="width:auto"> ছোট প্যাক</label>
                  <label style="display:flex;gap:8px;align-items:center;padding:4px 0"><input type="checkbox" style="width:auto"> মাঝারি প্যাক</label>
                  <label style="display:flex;gap:8px;align-items:center;padding:4px 0"><input type="checkbox" style="width:auto"> বড় প্যাক</label>
                </div>
              </div>
              <div class="filter-sec">
                <button type="button" class="filter-sec-btn">Price Range <?= $chev ?></button>
                <div class="sec-body" style="display:none">
                  <div class="price-row">
                    <input type="number" name="min" placeholder="Min ৳" value="<?= esc($min) ?>" min="0">
                    <input type="number" name="max" placeholder="Max ৳" value="<?= esc($max) ?>" min="0">
                  </div>
                </div>
              </div>
              <div class="filter-sec">
                <button type="button" class="filter-sec-btn">Average Rating <?= $chev ?></button>
                <div class="sec-body" style="display:none">
                  <p class="muted" style="font-size:14px">এখনো কোনো রেটিং নেই — সব পণ্যেই 0 reviews।</p>
                </div>
              </div>
              <div class="filter-sec">
                <button type="button" class="filter-sec-btn">Stock Status <?= $chev ?></button>
                <div class="sec-body" style="display:none">
                  <label style="display:flex;gap:8px;align-items:center;padding:4px 0"><input type="checkbox" checked style="width:auto"> In Stock</label>
                </div>
              </div>
              <button class="btn btn-block mt" type="submit">Apply Filter</button>
              <a class="btn btn-outline btn-block mt" id="filterReset" href="<?= esc($base) ?>">Reset All</a>
            </div>
            <div class="side-card">
              <h3>Need Help?</h3>
              <p class="muted" style="font-size:14px">ফোন: <?= esc(SITE_PHONE) ?><br>সকাল ৯টা – রাত ১১টা</p>
            </div>
          </form>
        </aside>
        <div class="shop-results" id="shopResults">
          <?php render_shop_results($d, $base); ?>
        </div>
      </div>
    </div>
    <?php
}
