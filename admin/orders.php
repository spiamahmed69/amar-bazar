<?php
$admin_title = 'Orders';
require_once __DIR__ . '/admin-head.php';
$orders = admin_orders();
function order_pill($s) {
    $map = ['delivered' => 'pill-green', 'pending' => 'pill-orange', 'cancelled' => 'pill-red', 'processing' => 'pill-blue', 'shipped' => 'pill-teal'];
    return '<span class="pill ' . ($map[$s] ?? 'pill-gray') . '">' . esc(order_status_bn($s)) . '</span>';
}
?>
<div class="admin-card">
  <h3 style="margin-bottom:10px">All Orders (<?= count($orders) ?>)</h3>
  <?php if (!$orders): ?><p class="empty-note">এখনো কোনো অর্ডার নেই।</p>
  <?php else: ?>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
      <tr>
        <td><b><?= esc($o['order_id']) ?></b></td>
        <td><?= esc(($o['first_name'] ?? '') . ' ' . ($o['last_name'] ?? '')) ?></td>
        <td><?= esc($o['phone'] ?? '') ?></td>
        <td><b><?= taka($o['total']) ?></b></td>
        <td><?= esc($o['payment'] ?? '') ?></td>
        <td><?= order_pill($o['status']) ?></td>
        <td style="text-align:right"><a class="btn-mini primary" href="order-view.php?order=<?= urlencode($o['order_id']) ?>">View</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
