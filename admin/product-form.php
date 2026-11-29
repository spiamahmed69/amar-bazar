<?php
$admin_title = 'Product Form';
require_once __DIR__ . '/admin-head.php';
$id = (int)($_GET['id'] ?? 0);
$p = $id ? get_product_by_id($id) : null;
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weights = [];
    foreach (explode("\n", trim($_POST['weights'] ?? '')) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        [$label, $price] = array_map('trim', explode('|', $line) + [1 => '0']);
        if ($label !== '' && (int)$price > 0) $weights[] = [$label, (int)$price];
    }
    if (!$weights) $weights = [['১ পিস', (int)($_POST['price'] ?? 0)]];
    $img = trim($_POST['image'] ?? '');
    if (!empty($_FILES['imgfile']['tmp_name']) && $_FILES['imgfile']['error'] === UPLOAD_ERR_OK) {
        $up = imgbb_upload($_FILES['imgfile']['tmp_name'], $_POST['name'] ?? 'product');
        if ($up['ok']) $img = $up['url']; else $msg = $up['error'];
    }
    $data = [
        'name' => trim($_POST['name'] ?? ''), 'slug' => trim($_POST['slug'] ?? ''),
        'cat' => $_POST['cat'] ?? 'honey', 'weights' => json_encode($weights, JSON_UNESCAPED_UNICODE),
        'price' => $weights[0][1], 'old_price' => ($_POST['old_price'] ?? '') !== '' ? (int)$_POST['old_price'] : null,
        'image' => $img ?: 'p14.jpeg', 'desc' => trim($_POST['desc'] ?? ''),
        'stock' => (int)($_POST['stock'] ?? 20),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0, 'is_bestseller' => isset($_POST['is_bestseller']) ? 1 : 0,
        'is_offer' => isset($_POST['is_offer']) ? 1 : 0, 'is_new' => isset($_POST['is_new']) ? 1 : 0,
    ];
    if ($data['name'] === '' || $data['slug'] === '') $msg = 'নাম ও slug দুটোই দিন।';
    else {
        $ok = admin_save_product($data, $id ?: null);
        if ($ok) { flash('ok', 'পণ্য সংরক্ষণ হয়েছে।'); redirect('products.php'); }
        $msg = is_demo() ? 'সংরক্ষণ করা যায়নি।' : 'সংরক্ষণ ব্যর্থ হয়েছে।';
    }
}
$wtext = $p ? implode("\n", array_map(fn($w) => $w[0] . '|' . $w[1], $p['weights'])) : "৫০০ গ্রাম|0";
$cats = get_categories();
?>
<?php if ($msg): ?><div class="alert err"><?= esc($msg) ?></div><?php endif; ?>
<?php if (is_demo()): ?><div class="alert info">ডেমো মোড চলছে — পরিবর্তন এই সেশনে দেখা যাবে। স্থায়ীভাবে সংরক্ষণ করতে লাইভ ডাটাবেস সংযুক্ত করুন।</div><?php endif; ?>
<div class="admin-card">
  <form method="post" action="product-form.php<?= $id ? '?id=' . $id : '' ?>" enctype="multipart/form-data">
    <div class="form-grid two">
      <div class="field"><label>Product Name *</label><input name="name" value="<?= esc($p['name'] ?? '') ?>" required></div>
      <div class="field"><label>Slug *</label><input name="slug" value="<?= esc($p['slug'] ?? '') ?>" placeholder="english-slug" required></div>
    </div>
    <div class="form-grid two">
      <div class="field"><label>Category</label><select name="cat"><?php foreach ($cats as $c): ?><option value="<?= esc($c['slug']) ?>" <?= ($p['cat'] ?? '') === $c['slug'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Stock</label><input type="number" name="stock" value="<?= (int)($p['stock'] ?? 20) ?>" min="0"></div>
    </div>
    <div class="field"><label>Weights &amp; Prices — প্রতি লাইনে: লেবেল|দাম (যেমন: ৫০০ গ্রাম|625)</label><textarea name="weights" rows="3"><?= esc($wtext) ?></textarea></div>
    <div class="form-grid two">
      <div class="field"><label>Old Price (optional — ছাড় দেখাতে)</label><input type="number" name="old_price" value="<?= esc($p['old_price'] ?? '') ?>" min="0"></div>
      <div class="field"><label>Image URL</label><input name="image" value="<?= esc($p['image'] ?? '') ?>" placeholder="assets/img/xxx.jpg অথবা https://…"></div>
    </div>
    <div class="field"><label>ImgBB Upload (key বসানো থাকলে)</label><input type="file" name="imgfile" accept="image/*"><small class="muted">ImgBB key <?= IMGBB_API_KEY === '' ? 'এখনো বসানো হয়নি' : 'বসানো আছে' ?>।</small></div>
    <div class="field"><label>Description</label><textarea name="desc" rows="3"><?= esc($p['desc'] ?? '') ?></textarea></div>
    <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:14px">
      <label><input type="checkbox" name="is_featured" <?= !empty($p['is_featured']) ? 'checked' : '' ?>> Featured</label>
      <label><input type="checkbox" name="is_bestseller" <?= !empty($p['is_bestseller']) ? 'checked' : '' ?>> Best Seller</label>
      <label><input type="checkbox" name="is_offer" <?= !empty($p['is_offer']) ? 'checked' : '' ?>> On Offer</label>
      <label><input type="checkbox" name="is_new" <?= !empty($p['is_new']) ? 'checked' : '' ?>> New Arrival</label>
    </div>
    <button class="btn btn-grad" type="submit">Save Product</button>
    <a class="btn btn-outline" href="products.php">Cancel</a>
  </form>
</div>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
