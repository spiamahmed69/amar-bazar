<?php
$admin_title = 'Sales & Report';
require_once __DIR__ . '/admin-head.php';
$orders = admin_orders();
$by_status = [];
$revenue = 0;
foreach ($orders as $o) { $by_status[$o['status']] = ($by_status[$o['status']] ?? 0) + 1; if ($o['status'] !== 'cancelled') $revenue += $o['total']; }
function report_pill($s) {
    $map = ['delivered' => 'pill-green', 'pending' => 'pill-orange', 'cancelled' => 'pill-red', 'processing' => 'pill-blue', 'shipped' => 'pill-teal'];
    return '<span class="pill ' . ($map[$s] ?? 'pill-gray') . '">' . esc(order_status_bn($s)) . '</span>';
}
?>
<div class="stat-cards">
  <div class="stat-card grad-purple">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-2.3-1.5L14.4 21l-2.4-1.6L9.6 21l-2.3-1.5L5 21Z"/><path d="M9 8h6M9 12h6"/></svg></span>
    <small>Total Orders</small><b><?= count($orders) ?></b><span>All time</span>
  </div>
  <div class="stat-card grad-pink">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6.5 12 3l9 3.5"/><path d="M3 6.5V18l9 3.5 9-3.5V6.5"/><path d="M3 6.5 12 10l9-3.5"/><path d="M12 10v11.5"/></svg></span>
    <small>Revenue (excl. cancelled)</small><b><?= taka($revenue) ?></b><span>All time</span>
  </div>
  <div class="stat-card grad-blue">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
    <small>Delivered</small><b><?= (int)($by_status['delivered'] ?? 0) ?></b><span>Orders completed</span>
  </div>
  <div class="stat-card grad-teal">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
    <small>Pending</small><b><?= (int)($by_status['pending'] ?? 0) ?></b><span>Awaiting action</span>
  </div>
</div>
<div class="admin-card">
  <h3 style="margin-bottom:12px">Orders by Status</h3>
  <?php if (!$by_status): ?><p class="empty-note">এখনো কোনো অর্ডার নেই।</p>
  <?php else: ?>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>Status</th><th>Count</th></tr></thead>
    <tbody>
      <?php foreach ($by_status as $s => $n): ?>
      <tr><td><?= report_pill($s) ?></td><td><b><?= (int)$n ?></b></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
