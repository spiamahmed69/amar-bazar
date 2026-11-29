<?php
$page_title = 'Checkout';
require_once __DIR__ . '/includes/header.php';
$items = cart_items();
if (!$items) redirect('cart.php');
$u = current_user();
$zone = $_SESSION['zone'] ?? 'inside';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) $errors[] = 'ফর্মটি আবার জমা দিন।';
    $f = [
        'first_name' => trim($_POST['first_name'] ?? ''), 'last_name' => trim($_POST['last_name'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''), 'email' => trim($_POST['email'] ?? ''),
        'district' => trim($_POST['district'] ?? 'ঢাকা'), 'address' => trim($_POST['address'] ?? ''),
        'notes' => trim($_POST['notes'] ?? ''), 'payment' => trim($_POST['payment'] ?? 'cod'),
    ];
    if ($f['first_name'] === '') $errors[] = 'নাম দিন।';
    if (!preg_match('/^01[3-9]\d{8}$/', $f['phone'])) $errors[] = 'সঠিক মোবাইল নম্বর দিন (01XXXXXXXXX)।';
    if ($f['address'] === '') $errors[] = 'ঠিকানা দিন।';
    if (!in_array($f['payment'], ['cod', 'bkash', 'nagad', 'card'], true)) $errors[] = 'পেমেন্ট মাধ্যম বেছে নিন।';
    if (!$errors) {
        $_SESSION['zone'] = ($f['district'] === 'ঢাকা') ? 'inside' : 'outside';
        $order = place_order(array_merge($f, ['user_id' => $u['id'] ?? null, 'items' => array_map(fn($it) => ['product_id' => $it['product']['id'], 'name' => $it['product']['name'], 'weight' => $it['weight'], 'price' => $it['price'], 'qty' => $it['qty']], $items)]));
        $_SESSION['cart'] = [];
        $_SESSION['last_order'] = $order['order_id'];
        redirect('order-success.php?order=' . urlencode($order['order_id']));
    }
    foreach ($errors as $e) echo '<div class="container"><div class="alert err">' . esc($e) . '</div></div>';
}
$sub = cart_subtotal();
$dist = $_POST['district'] ?? ($u ? 'ঢাকা' : 'ঢাকা');
$fee = delivery_fee($dist, $sub);
page_head('চেকআউট', 'অর্ডারটি সম্পূর্ণ করতে তথ্য দিন');
?>
<div class="container">
  <form method="post" action="checkout.php">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="cart-grid">
      <div class="form-card">
        <h3 style="margin-bottom:14px">Billing Details</h3>
        <div class="form-grid two">
          <div class="field"><label>First Name *</label><input name="first_name" value="<?= old('first_name', ($u['name'] ?? '') ? explode(' ', $u['name'])[0] : '') ?>" required></div>
          <div class="field"><label>Last Name</label><input name="last_name" value="<?= old('last_name') ?>"></div>
        </div>
        <div class="form-grid two">
          <div class="field"><label>Phone *</label><input name="phone" placeholder="01XXXXXXXXX" value="<?= old('phone') ?>" required></div>
          <div class="field"><label>Email (optional)</label><input type="email" name="email" value="<?= old('email', $u['email'] ?? '') ?>"></div>
        </div>
        <div class="field"><label>District *</label>
          <select name="district">
            <?php foreach ($GLOBALS['SEED_DISTRICTS'] as $d): ?><option <?= ($dist === $d) ? 'selected' : '' ?>><?= esc($d) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label>Address *</label><textarea name="address" rows="2" required><?= old('address') ?></textarea></div>
        <div class="field"><label>Order Notes (optional)</label><textarea name="notes" rows="2"><?= old('notes') ?></textarea></div>
        <?php if (!$u): ?><p class="muted">অ্যাকাউন্ট থাকলে <a href="login.php?redirect=checkout.php" style="color:var(--green);font-weight:700">লগইন করুন</a> — তথ্য আগে থেকে ভরা থাকবে।</p><?php endif; ?>
      </div>
      <div class="summary">
        <h3>Order Summary</h3>
        <?php foreach ($items as $it): ?>
          <div class="sum-row"><span><?= esc($it['product']['name']) ?> × <?= (int)$it['qty'] ?></span><b><?= taka($it['subtotal']) ?></b></div>
        <?php endforeach; ?>
        <div class="sum-row"><span>Subtotal</span><b><?= taka($sub) ?></b></div>
        <div class="sum-row"><span>Delivery (<?= esc($dist) ?>)</span><b><?= $fee === 0 ? 'FREE' : taka($fee) ?></b></div>
        <div class="sum-row total"><span>Total</span><span><?= taka($sub + $fee) ?></span></div>
        <h3 style="margin:16px 0 8px">Payment Method</h3>
        <label class="pay-opt"><input type="radio" name="payment" value="cod" checked> Cash on Delivery</label>
        <label class="pay-opt"><input type="radio" name="payment" value="bkash"> bKash</label>
        <label class="pay-opt"><input type="radio" name="payment" value="nagad"> Nagad</label>
        <label class="pay-opt"><input type="radio" name="payment" value="card"> Card (SSLCommerz)</label>
        <button class="btn btn-block" type="submit" style="margin-top:12px">অর্ডার কনফার্ম করুন</button>
      </div>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
