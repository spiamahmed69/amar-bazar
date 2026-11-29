<?php
$admin_title = 'Settings';
require_once __DIR__ . '/admin-head.php';
?>
<div class="admin-card">
  <h3 style="margin-bottom:10px">Site Settings</h3>
  <table class="admin-table" style="min-width:0"><tbody>
    <tr><th>Site Name</th><td><?= esc(SITE_NAME) ?></td></tr>
    <tr><th>Phone</th><td><?= esc(SITE_PHONE) ?> (<?= esc(SITE_PHONE_HOURS) ?>)</td></tr>
    <tr><th>Email</th><td><?= esc(SITE_EMAIL) ?></td></tr>
    <tr><th>Address</th><td><?= esc(SITE_ADDRESS) ?></td></tr>
    <tr><th>Delivery — Dhaka / Outside</th><td><?= taka(DELIVERY_DHAKA) ?> / <?= taka(DELIVERY_OUTSIDE) ?></td></tr>
    <tr><th>Free delivery over</th><td><?= taka(FREE_DELIVERY_MIN) ?></td></tr>
    <tr><th>ImgBB API key</th><td><?= IMGBB_API_KEY === '' ? '<span class="pill pill-gray">Not set — add it in includes/config.php</span>' : '<span class="pill pill-green">Set</span>' ?></td></tr>
    <tr><th>Database</th><td><?= is_demo() ? '<span class="pill pill-orange">Demo mode (no DB connected)</span>' : '<span class="pill pill-green">Connected: ' . esc(DB_NAME) . '</span>' ?></td></tr>
  </tbody></table>
  <p class="muted" style="margin-top:12px">ফোন, ইমেইল, ঠিকানা বা ডেলিভারি চার্জ বদলাতে includes/config.php ফাইলটি এডিট করুন। অ্যাডমিন পাসওয়ার্ড বদলাতে ডাটাবেসের users টেবিলে admin@amarbazar.local-এর password আপডেট করুন (password_hash দিয়ে)।</p>
</div>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
