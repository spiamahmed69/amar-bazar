<?php
$admin_title = 'Order Details';
require_once __DIR__ . '/admin-head.php';
$oid = $_GET['order'] ?? '';
$o = $oid ? admin_order($oid) : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $o) {
    set_order_status($oid, $_POST['status'] ?? 'pending');
    flash('ok', 'অর্ডারের অবস্থা আপডেট হয়েছে।');
    redirect('order-view.php?order=' . urlencode($oid));
}
function view_pill($s) {
    $map = ['delivered' => 'pill-green', 'pending' => 'pill-orange', 'cancelled' => 'pill-red', 'processing' => 'pill-blue', 'shipped' => 'pill-teal'];
    return '<span class="pill ' . ($map[$s] ?? 'pill-gray') . '">' . esc(order_status_bn($s)) . '</span>';
}
?>
<?php show_flash(); ?>
<?php if (!$o): ?>
  <div class="admin-card"><p>অর্ডারটি পাওয়া যায়নি।</p><a class="btn btn-grad" href="orders.php">All Orders</a></div>
<?php else: ?>
  <div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
      <h3><?= esc($o['order_id']) ?> — <?= taka($o['total']) ?></h3>
      <?= view_pill($o['status']) ?>
    </div>
    <p style="margin-top:10px;line-height:1.9"><b>Customer:</b> <?= esc(($o['first_name'] ?? '') . ' ' . ($o['last_name'] ?? '')) ?> • <?= esc($o['phone'] ?? '') ?> • <?= esc($o['email'] ?? '') ?><br>
    <b>Address:</b> <?= esc($o['district'] ?? '') ?> — <?= esc($o['address'] ?? '') ?><br>
    <b>Payment:</b> <?= esc($o['payment'] ?? '') ?> • <b>Date:</b> <?= esc($o['created_at'] ?? '') ?><br>
    <b>Notes:</b> <?= esc($o['notes'] ?? '—') ?></p>
    <div class="table-wrap" style="margin-top:12px"><table class="admin-table">
      <thead><tr><th>Product</th><th>Weight</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
      <tbody>
        <?php foreach ($o['items'] as $it): ?>
        <tr><td><?= esc($it['name']) ?></td><td><?= esc($it['weight']) ?></td><td><?= taka($it['price']) ?></td><td><?= (int)$it['qty'] ?></td><td><b><?= taka($it['price'] * $it['qty']) ?></b></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <form method="post" action="order-view.php?order=<?= urlencode($oid) ?>" style="margin-top:16px;display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <label style="font-weight:700">Status:</label>
      <select name="status" style="width:auto;min-width:200px">
        <?php foreach (['pending' => 'অপেক্ষমাণ', 'processing' => 'প্রসেসিং', 'shipped' => 'পাঠানো হয়েছে', 'delivered' => 'ডেলিভার হয়েছে', 'cancelled' => 'বাতিল'] as $k => $v): ?>
          <option value="<?= $k ?>" <?= $o['status'] === $k ? 'selected' : '' ?>><?= esc($v) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-grad btn-sm" type="submit">Update Status</button>
    </form>
  </div>
<?php endif; ?>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
