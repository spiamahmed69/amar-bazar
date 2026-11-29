<?php // Shared footer — closes <main> opened in header.php. All icons are inline SVG — no emoji. ?>
</main>
<footer class="site-footer">
  <div class="container">
    <div class="cols">
      <div>
        <div class="flogo">
          <img src="assets/img/logo.webp" alt="আমার বাজার" onerror="this.style.display='none';this.nextElementSibling.hidden=false">
          <b class="logo-fallback" hidden>আমার বাজার</b>
        </div>
        <p>খাঁটি গ্রোসারি পণ্য আপনার দরজায় — ভেজালমুক্ত মসলা, সবজি, খেজুর, ঘি, তেল, মধু, চাল ও আচার, সৎ দামে।</p>
        <p style="margin-top:10px;display:grid;gap:6px">
          <span style="display:flex;gap:8px;align-items:center">
            <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
            <?= esc(SITE_PHONE) ?> (<?= esc(SITE_PHONE_HOURS) ?>)
          </span>
          <span style="display:flex;gap:8px;align-items:center">
            <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <?= esc(SITE_EMAIL) ?>
          </span>
          <span style="display:flex;gap:8px;align-items:center">
            <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <?= esc(SITE_ADDRESS) ?>
          </span>
        </p>
      </div>
      <div>
        <h4>Customer Service</h4>
        <ul>
          <li><a href="contact.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Contact Us</a></li>
          <li><a href="track-order.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Track Order</a></li>
          <li><a href="return-exchange.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Return &amp; Exchange</a></li>
          <li><a href="shipping-information.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Shipping Information</a></li>
          <li><a href="terms-conditions.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Terms &amp; Conditions</a></li>
          <li><a href="privacy-policy.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Privacy Policy</a></li>
        </ul>
      </div>
      <div>
        <h4>Useful Links</h4>
        <ul>
          <li><a href="shop.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>All Products</a></li>
          <li><a href="login.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Signup/Login</a></li>
          <li><a href="my-account.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>My Account</a></li>
          <li><a href="about.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>About Us</a></li>
          <li><a href="blogs.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>Blogs</a></li>
          <li><a href="faq.php"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>FAQs</a></li>
        </ul>
      </div>
      <div>
        <h4>Follow Us</h4>
        <p class="muted" style="font-size:14px">Stay connected with us</p>
        <div class="socials">
          <a href="#" aria-label="Facebook"><svg class="ic-sm" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3V2Z"/></svg></a>
          <a href="#" aria-label="X"><svg class="ic-sm" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.4 22H3.3l7.3-8.3L1 2h6.5l4.4 5.9L18.9 2Zm-1.1 18h1.7L7.1 3.9H5.3L17.8 20Z"/></svg></a>
          <a href="#" aria-label="YouTube"><svg class="ic-sm" viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.9-.5-5.6c-.27-1-1.07-1.8-2.08-2.08C18.6 3.8 12 3.8 12 3.8s-6.6 0-8.4.5A2.76 2.76 0 0 0 1.5 6.4C1 8.1 1 12 1 12s0 3.9.5 5.6c.27 1 1.07 1.8 2.08 2.08 1.8.5 8.42.5 8.42.5s6.6 0 8.4-.5a2.76 2.76 0 0 0 2.08-2.08C23 15.9 23 12 23 12ZM9.8 15.5v-7l6 3.5-6 3.5Z"/></svg></a>
          <a href="#" aria-label="Instagram"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg></a>
        </div>
        <h4 style="margin-top:16px">We Accept</h4>
        <div class="pay-badges"><span>VISA</span><span>Mastercard</span><span>AMEX</span><span>bKash</span><span>Nagad</span><span>Rocket</span><span>SSLCommerz</span><span>COD</span></div>
      </div>
    </div>
  </div>
  <div class="bottom-bar"><div class="container"><span>© 2026 আমার বাজার</span><span>Design by SP</span></div></div>
</footer>
<a class="wa-float" href="https://wa.me/8809612345678" target="_blank" rel="noopener" aria-label="WhatsApp-এ যোগাযোগ করুন">
  <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
</a>
<?php
// Fixed mobile bottom nav — Phone / Shop / Home (raised black circle) / Cart / Account.
$bn_cur = basename($_SERVER['SCRIPT_NAME'] ?? '');
$bn_cart = cart_count();
$bn_active = fn($f) => $bn_cur === $f ? 'active' : '';
$bn_account = in_array($bn_cur, ['login.php', 'register.php', 'my-account.php'], true) ? 'active' : '';
?>
<nav class="bottom-nav" aria-label="মোবাইল নেভিগেশন">
  <a class="bn-item" href="tel:<?= preg_replace('/\D/', '', SITE_PHONE) ?>">
    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
    <span>Phone</span>
  </a>
  <a class="bn-item <?= $bn_active('shop.php') ?>" href="shop.php">
    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 5 4h14l2 5.5V19a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5Z"/><path d="M7 11h2v3H7v-3Zm5 0h2v3h-2v-3Zm5 0h2v3h-2v-3Z" fill="currentColor" stroke="none"/></svg>
    <span>Shop</span>
  </a>
  <a class="bn-item bn-home <?= $bn_active('index.php') ?>" href="index.php" aria-label="Home">
    <span class="bn-home-circle">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/></svg>
    </span>
    <span>Home</span>
  </a>
  <a class="bn-item <?= $bn_active('cart.php') ?>" href="cart.php">
    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
    <?php if ($bn_cart > 0): ?><span class="bn-count"><?= $bn_cart ?></span><?php endif; ?>
    <span>Cart</span>
  </a>
  <a class="bn-item <?= $bn_account ?>" href="<?= current_user() ? 'my-account.php' : 'login.php' ?>">
    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    <span>Account</span>
  </a>
</nav>
<script src="assets/js/main.js?v=5"></script>
</body>
</html>
