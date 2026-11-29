<?php
$page_title = 'Your Cart';
require_once __DIR__ . '/includes/header.php';
if (isset($_GET['add'])) {
    cart_add((int)$_GET['add'], (int)($_GET['w'] ?? 0), (int)($_GET['qty'] ?? 1));
    if (!empty($_GET['buy'])) redirect('checkout.php');
    redirect('cart.php');
}
if (isset($_GET['remove'])) { cart_remove($_GET['remove']); redirect('cart.php'); }
if (isset($_GET['clear'])) { $_SESSION['cart'] = []; redirect('cart.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty'])) {
    foreach ($_POST['qty'] as $k => $v) cart_set_qty($k, $v);
    if (isset($_POST['zone'])) $_SESSION['zone'] = ($_POST['zone'] === 'outside') ? 'outside' : 'inside';
    redirect('cart.php');
}
$zone = $_SESSION['zone'] ?? 'inside';
$items = cart_items();
$sub = cart_subtotal();
$fee = delivery_fee($zone === 'inside' ? 'ঢাকা' : 'চট্টগ্রাম', $sub);
if (!$items) { echo '<div class="container text-center" style="padding:28px 0 0"><h1 style="font-size:clamp(24px,4vw,32px)">CART</h1></div>'; } else { page_head('আপনার কার্ট', count($items) . 'টি পণ্য'); }
?>
<div class="container">
  <?php if (!$items): ?>
    <div class="empty">
      <span class="empty-ic" aria-hidden="true"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></span>
      <h2>আপনার কার্ট এখনো খালি</h2>
      <p class="muted" style="margin-bottom:16px">পছন্দের পণ্য কার্টে যোগ করুন, তারপর চেকআউট করুন।</p>
      <a class="btn" href="shop.php">Shop Now <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
    </div>
  <?php else: ?>
    <form method="post" action="cart.php">
    <div class="cart-grid">
      <div>
        <div class="cart-head" aria-hidden="true"><span>Product</span><span>Price</span><span>Quantity</span><span>Subtotal</span><span></span></div>
        <div class="cart-items">
          <?php foreach ($items as $it): $p = $it['product']; ?>
          <article class="cart-item">
            <a class="ci-prod" href="<?= product_url($p) ?>">
              <img class="cart-thumb" src="<?= esc(img_url($p['image'])) ?>" alt="">
              <span class="ci-name"><?= esc($p['name']) ?><small class="muted"><?= esc($it['weight']) ?> &middot; <?= taka($it['price']) ?></small></span>
            </a>
            <span class="ci-price"><?= taka($it['price']) ?></span>
            <span class="qty ci-qty"><button type="button" data-act="minus" aria-label="পরিমাণ কমান">&minus;</button><input type="number" class="cart-qty" name="qty[<?= esc($it['key']) ?>]" value="<?= (int)$it['qty'] ?>" min="0" max="99" aria-label="পরিমাণ"><button type="button" data-act="plus" aria-label="পরিমাণ বাড়ান">+</button></span>
            <span class="ci-sub"><?= taka($it['subtotal']) ?></span>
            <a class="rm ci-rm" href="cart.php?remove=<?= urlencode($it['key']) ?>" title="সরান" aria-label="সরান"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></a>
          </article>
          <?php endforeach; ?>
        </div>
        <div class="cart-actions">
          <a class="btn btn-outline" href="shop.php">Continue Shopping</a>
          <a class="btn btn-outline" href="cart.php?clear=1">Clear Cart</a>
        </div>
      </div>
      <div class="summary">
        <h3>Order Summary</h3>
        <div class="sum-row"><span>Subtotal</span><b><?= taka($sub) ?></b></div>
        <?php if ($sub < FREE_DELIVERY_MIN): ?>
        <p class="free-ship-hint">আর <b><?= taka(FREE_DELIVERY_MIN - $sub) ?></b> অর্ডার করলে ডেলিভারি সম্পূর্ণ ফ্রি!</p>
        <?php else: ?>
        <p class="free-ship-hint ok">অভিনন্দন! আপনার অর্ডারে ডেলিভারি সম্পূর্ণ ফ্রি।</p>
        <?php endif; ?>
        <div style="margin:10px 0">
          <label class="pay-opt"><input type="radio" name="zone" value="inside" <?= $zone === 'inside' ? 'checked' : '' ?> onchange="this.form.submit()"> ঢাকার ভিতরে — <?= taka(DELIVERY_DHAKA) ?></label>
          <label class="pay-opt"><input type="radio" name="zone" value="outside" <?= $zone === 'outside' ? 'checked' : '' ?> onchange="this.form.submit()"> ঢাকার বাইরে — <?= taka(DELIVERY_OUTSIDE) ?></label>
        </div>
        <div class="sum-row"><span>Delivery Charge</span><b><?= $fee === 0 ? 'FREE' : taka($fee) ?></b></div>
        <div class="sum-row total"><span>Total</span><span><?= taka($sub + $fee) ?></span></div>
        <a class="btn btn-block" href="checkout.php" style="margin-top:12px">Checkout <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
      </div>
    </div>
    </form>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
