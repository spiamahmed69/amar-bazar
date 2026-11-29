<?php
$page_title = 'Track Order';
require_once __DIR__ . '/includes/header.php';
$order = null; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oid = trim($_POST['order_id'] ?? ''); $contact = trim($_POST['contact'] ?? '');
    if ($oid === '' || $contact === '') $err = 'অর্ডার আইডি ও ইমেইল/ফোন দুটোই দিন।';
    else {
        $order = find_order($oid, $contact);
        if (!$order) $err = 'এই আইডি ও ইমেইল/ফোনে কোনো অর্ডার পাওয়া যায়নি।';
    }
}
?>
<div class="container">
  <div class="dark-banner">
    <div>
      <small>ORDER TRACKING</small>
      <h1>Track your order</h1>
      <p>অর্ডার আইডি ও বিলিং ইমেইল অথবা ফোন নম্বর দিয়ে আপনার অর্ডারের অবস্থা দেখুন।</p>
    </div>
    <span class="truck-ic" aria-hidden="true">
      <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
    </span>
  </div>
  <div class="form-card track-card" style="max-width:640px;margin:20px auto">
    <?php if ($err): ?><div class="alert err"><?= esc($err) ?></div><?php endif; ?>
    <form method="post" action="track-order.php">
      <div class="field"><label><b>Order ID, Email, or Phone</b></label><input name="order_id" placeholder="যেমন: AMB-123456" value="<?= old('order_id') ?>" required></div>
      <div class="field"><input name="contact" placeholder="বিলিং ইমেইল অথবা ফোন নম্বর" value="<?= old('contact') ?>" required></div>
      <button class="btn btn-dark" type="submit">TRACK ORDER</button>
    </form>
    <?php if ($order): ?>
      <?php $steps = ['pending' => 'অর্ডার পেয়েছি', 'processing' => 'প্রসেসিং', 'shipped' => 'পাঠানো হয়েছে', 'delivered' => 'ডেলিভার হয়েছে']; $cur = array_search($order['status'], array_keys($steps)); ?>
      <div class="steps">
        <?php $i = 0; foreach ($steps as $k => $label): ?>
          <div class="step<?= $i <= $cur ? ' done' : '' ?>"><?= esc($label) ?></div>
        <?php $i++; endforeach; ?>
      </div>
      <p>অর্ডার: <b><?= esc($order['order_id']) ?></b> • মোট: <b><?= taka($order['total']) ?></b> • অবস্থা: <b><?= esc(order_status_bn($order['status'])) ?></b></p>
      <p class="muted">ডেলিভারি: <?= esc($order['district']) ?> — <?= esc($order['address']) ?></p>
      <?php if (!empty($order['items'])): ?>
        <div class="table-wrap" style="margin-top:12px"><table>
          <thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
          <tbody>
            <?php foreach ($order['items'] as $it): ?>
              <tr><td><?= esc($it['name']) ?> <small class="muted"><?= esc($it['weight'] ?? '') ?></small></td><td><?= (int)$it['qty'] ?></td><td><?= taka((int)$it['price'] * (int)$it['qty']) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
