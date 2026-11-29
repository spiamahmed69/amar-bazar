<?php
$admin_title = 'Product List';
require_once __DIR__ . '/admin-head.php';
$offer_only = ($_GET['offer'] ?? '') === '1';
if (isset($_GET['delete'])) {
    $ok = admin_delete_product((int)$_GET['delete']);
    flash('ok', $ok ? 'পণ্য মুছে ফেলা হয়েছে।' : 'মুছে ফেলা যায়নি।');
    redirect('products.php' . ($offer_only ? '?offer=1' : ''));
}
[$items, $total] = get_products(['limit' => 1000, 'flag' => $offer_only ? 'offer' : null]);
?>
<?php show_flash(); ?>
<div class="admin-card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px">
    <h3><?= $offer_only ? 'Promotion (On Sale)' : 'All Products' ?> (<?= (int)$total ?>)</h3>
    <a class="btn btn-grad btn-sm" href="product-form.php">+ Add Product</a>
  </div>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $p): ?>
      <tr>
        <td><img class="thumb" src="<?= esc(admin_img_url($p['image'])) ?>" alt=""></td>
        <td><b><?= esc($p['name']) ?></b></td>
        <td><?= esc(cat_name($p['cat'])) ?></td>
        <td><?= price_html($p) ?></td>
        <td><?= (int)$p['stock'] > 0 ? '<span class="pill pill-green">In stock · ' . (int)$p['stock'] . '</span>' : '<span class="pill pill-red">Out of stock</span>' ?></td>
        <td style="white-space:nowrap;text-align:right">
          <a class="btn-mini primary" href="product-form.php?id=<?= (int)$p['id'] ?>">Edit</a>
          <a class="btn-mini" href="../product.php?slug=<?= esc($p['slug']) ?>" target="_blank">View</a>
          <a class="btn-mini danger" href="products.php?delete=<?= (int)$p['id'] ?>" onclick="return confirm('মুছে ফেলবেন?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
