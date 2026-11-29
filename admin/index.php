<?php
$admin_title = 'Dashboard';
require_once __DIR__ . '/admin-head.php';
$st = admin_stats();
$orders = admin_orders();
$recent = array_slice($orders, 0, 8);
// Delivered % and stock % — real data only
$delivered = 0; foreach ($orders as $o) if (($o['status'] ?? '') === 'delivered') $delivered++;
$delivered_pct = $orders ? (int)round($delivered / count($orders) * 100) : 0;
[$all_products] = get_products(['limit' => 1000]);
$in_stock = 0; foreach ($all_products as $pp) if ((int)($pp['stock'] ?? 0) > 0) $in_stock++;
$stock_pct = $all_products ? (int)round($in_stock / count($all_products) * 100) : 0;
// Last 7 days orders (count per day, from real created_at)
$days = [];
for ($i = 6; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i days")); $days[$d] = 0; }
foreach ($orders as $o) { $d = substr($o['created_at'] ?? '', 0, 10); if (isset($days[$d])) $days[$d]++; }
$max_day = max($days) ?: 1;
function status_pill($s) {
    $map = ['delivered' => 'pill-green', 'pending' => 'pill-orange', 'cancelled' => 'pill-red', 'processing' => 'pill-blue', 'shipped' => 'pill-teal'];
    return '<span class="pill ' . ($map[$s] ?? 'pill-gray') . '">' . esc(order_status_bn($s)) . '</span>';
}
?>
<div class="page-head" style="margin-top:-8px">
  <span class="date-line"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg> <?= esc(date('j F, Y')) ?></span>
</div>
<div class="stat-cards">
  <div class="stat-card grad-purple">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6.5 12 3l9 3.5"/><path d="M3 6.5V18l9 3.5 9-3.5V6.5"/><path d="M3 6.5 12 10l9-3.5"/><path d="M12 10v11.5"/></svg></span>
    <small>Total Revenue</small><b><?= taka($st['revenue']) ?></b><span>All orders</span>
  </div>
  <div class="stat-card grad-pink">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-2.3-1.5L14.4 21l-2.4-1.6L9.6 21l-2.3-1.5L5 21Z"/><path d="M9 8h6M9 12h6"/></svg></span>
    <small>Total Orders</small><b><?= (int)$st['orders'] ?></b><span><?= (int)$delivered ?> delivered</span>
  </div>
  <div class="stat-card grad-blue">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></span>
    <small>Products</small><b><?= (int)$st['products'] ?></b><span><?= (int)$in_stock ?> in stock</span>
  </div>
  <div class="stat-card grad-teal">
    <span class="sc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
    <small>Customers</small><b><?= (int)$st['customers'] ?></b><span>Registered users</span>
  </div>
</div>

<div class="quick-links">
  <div class="ql-title">Quick Links</div>
  <a class="ql-item" href="products.php"><span class="ql-ic ql-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></span><span>Products</span></a>
  <a class="ql-item" href="product-form.php"><span class="ql-ic ql-purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span><span>Add Product</span></a>
  <a class="ql-item" href="orders.php"><span class="ql-ic ql-pink"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-2.3-1.5L14.4 21l-2.4-1.6L9.6 21l-2.3-1.5L5 21Z"/><path d="M9 8h6M9 12h6"/></svg></span><span>Orders</span></a>
  <a class="ql-item" href="messages.php"><span class="ql-ic ql-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5c-1.5 0-3-.4-4.2-1.1L3 20l1.1-5.3A8.5 8.5 0 1 1 21 11.5Z"/></svg></span><span>Messages</span></a>
  <a class="ql-item" href="settings.php"><span class="ql-ic ql-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg></span><span>Settings</span></a>
</div>

<div class="progress-grid">
  <div class="progress-card">
    <div class="pc-top"><span class="pc-num"><?= (int)$delivered_pct ?><small>%</small></span><span class="pc-pct"><?= (int)$delivered ?> / <?= (int)count($orders) ?> orders</span></div>
    <div class="pc-label">Orders Delivered</div>
    <div class="progress-track"><div class="progress-fill pink" style="width:<?= (int)$delivered_pct ?>%"></div></div>
    <div class="pc-foot"><span>Delivered orders share</span><span><?= (int)$delivered_pct ?>%</span></div>
  </div>
  <div class="progress-card">
    <div class="pc-top"><span class="pc-num"><?= (int)$stock_pct ?><small>%</small></span><span class="pc-pct"><?= (int)$in_stock ?> / <?= (int)count($all_products) ?> products</span></div>
    <div class="pc-label">Stock Level</div>
    <div class="progress-track"><div class="progress-fill green" style="width:<?= (int)$stock_pct ?>%"></div></div>
    <div class="pc-foot"><span>Products with stock available</span><span><?= (int)$stock_pct ?>%</span></div>
  </div>
</div>

<div class="admin-card chart-card">
  <h3 style="margin-bottom:12px">Orders — Last 7 Days</h3>
  <?php if (!array_sum($days)): ?><p class="empty-note">এখনো কোনো অর্ডার নেই।</p><?php endif; ?>
  <div class="chart-bars">
    <?php foreach ($days as $d => $n): $h = $n > 0 ? max(8, (int)round($n / $max_day * 110)) : 4; ?>
    <div class="chart-col">
      <span class="bar-val"><?= (int)$n ?></span>
      <div class="bar <?= $n === 0 ? 'zero' : '' ?>" style="height:<?= (int)$h ?>px" title="<?= esc($d) ?>: <?= (int)$n ?> orders"></div>
      <span class="bar-day"><?= esc(date('D', strtotime($d))) ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="admin-card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px">
    <h3>Recent Orders</h3>
    <a class="btn btn-sm btn-outline" href="orders.php">View All</a>
  </div>
  <?php if (!$recent): ?><p class="empty-note">এখনো কোনো অর্ডার নেই।</p>
  <?php else: ?>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($recent as $o): ?>
      <tr>
        <td><b><?= esc($o['order_id']) ?></b></td>
        <td><?= esc(trim(($o['first_name'] ?? '') . ' ' . ($o['last_name'] ?? ''))) ?></td>
        <td><b><?= taka($o['total']) ?></b></td>
        <td><?= status_pill($o['status']) ?></td>
        <td style="text-align:right"><a class="btn-mini primary" href="order-view.php?order=<?= urlencode($o['order_id']) ?>">View</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
