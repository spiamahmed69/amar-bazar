<?php
$page_title = 'My Account';
require_once __DIR__ . '/includes/header.php';
$u = current_user();
if (!$u) redirect('login.php?redirect=my-account.php');
$orders = my_orders((int)$u['id'], $u['email']);
page_head('My Account', 'স্বাগতম, ' . $u['name']);
$status_class = ['pending' => 'st-pending', 'processing' => 'st-processing', 'shipped' => 'st-shipped', 'delivered' => 'st-delivered', 'cancelled' => 'st-cancelled'];
?>
<div class="container">
  <div class="form-card acct-profile">
    <span class="acct-avatar" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
    <div class="acct-info">
      <b><?= esc($u['name']) ?></b>
      <span><?= esc($u['email']) ?></span>
      <span><?= ($u['role'] ?? '') === 'admin' ? 'অ্যাডমিন' : 'কাস্টমার' ?> অ্যাকাউন্ট</span>
    </div>
    <a class="btn btn-outline acct-logout" href="logout.php">Logout <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg></a>
  </div>
  <div class="acct-links">
    <a href="shop.php"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 5 4h14l2 5.5V19a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5Z"/><path d="M7 11h2v3H7v-3Zm5 0h2v3h-2v-3Zm5 0h2v3h-2v-3Z" fill="currentColor" stroke="none"/></svg><span>Shop Now</span></a>
    <a href="track-order.php"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg><span>Track Order</span></a>
    <a href="contact.php"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg><span>Contact Us</span></a>
  </div>
  <h2 style="margin:20px 0 10px">আমার অর্ডারসমূহ</h2>
  <?php if (!$orders): ?>
    <div class="empty">
      <span class="empty-ic" aria-hidden="true"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 9.4 7.55 4.24"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="M3.3 7 12 12l8.7-5"/><path d="M12 22V12"/></svg></span>
      <p style="font-size:16px;font-weight:700;margin-bottom:4px">এখনো কোনো অর্ডার নেই।</p>
      <p class="muted" style="margin-bottom:16px">প্রথম অর্ডারটি করুন — খাঁটি পণ্য আপনার দরজায় পৌঁছে যাবে।</p>
      <a class="btn" href="shop.php">শপিং শুরু করুন <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
    </div>
  <?php else: ?>
    <div class="order-list">
      <?php foreach ($orders as $o): ?>
      <article class="order-card">
        <div class="oc-top">
          <b><?= esc($o['order_id']) ?></b>
          <span class="status-pill <?= $status_class[$o['status']] ?? 'st-pending' ?>"><?= esc(order_status_bn($o['status'])) ?></span>
        </div>
        <div class="oc-meta">
          <span><?= esc(substr($o['created_at'] ?? '', 0, 10)) ?></span>
          <?php if (!empty($o['items'])): ?><span><?= count($o['items']) ?>টি পণ্য</span><?php endif; ?>
          <span class="oc-total"><?= taka($o['total']) ?></span>
        </div>
        <a class="btn btn-outline btn-sm oc-track" href="track-order.php">Track Order <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
      </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
