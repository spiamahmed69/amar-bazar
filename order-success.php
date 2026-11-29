<?php
$page_title = 'Order Confirmed';
require_once __DIR__ . '/includes/header.php';
$oid = $_GET['order'] ?? ($_SESSION['last_order'] ?? '');
$order = null;
if ($oid !== '') {
    if (!is_demo()) {
        $st = db()->prepare("SELECT * FROM orders WHERE order_id=?");
        $st->bind_param('s', $oid); $st->execute();
        $order = $st->get_result()->fetch_assoc() ?: null;
    } else {
        foreach ($_SESSION['demo_orders'] ?? [] as $o) if ($o['order_id'] === $oid) { $order = $o; break; }
    }
}
page_head('অর্ডার কনফার্ম হয়েছে!', 'ধন্যবাদ — আপনার অর্ডারটি আমরা পেয়েছি।');
?>
<div class="container">
  <?php if ($order): ?>
    <div class="form-card" style="max-width:560px;margin:16px auto">
      <p>অর্ডার আইডি: <b><?= esc($order['order_id']) ?></b></p>
      <p>মোট: <b><?= taka($order['total']) ?></b> (<?= esc($order['payment']) ?>)</p>
      <p>ডেলিভারি: <b><?= esc($order['district']) ?> — <?= esc($order['address']) ?></b></p>
      <p class="muted">আমরা শীঘ্রই ফোনে যোগাযোগ করবো। অর্ডারের অবস্থা দেখতে Track Order পেজে আইডিটি ব্যবহার করুন।</p>
      <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap">
        <a class="btn" href="track-order.php">Track Order</a>
        <a class="btn btn-outline" href="shop.php">Continue Shopping</a>
      </div>
    </div>
  <?php else: ?>
    <div class="empty"><p>অর্ডারটি খুঁজে পাওয়া যায়নি।</p><a class="btn" href="shop.php">শপিং শুরু করুন</a></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
