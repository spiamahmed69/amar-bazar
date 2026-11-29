<?php
http_response_code(404);
$page_title = 'Page Not Found';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container text-center" style="padding:70px 0">
  <div class="notfound-404">404 NOT FOUND!</div>
  <p class="muted" style="margin:12px 0 20px">দুঃখিত, এই পেজটি খুঁজে পাওয়া যায়নি। লিংকটি ভুল হতে পারে, অথবা পেজটি সরিয়ে নেওয়া হয়েছে।</p>
  <form action="shop.php" method="get" style="max-width:420px;margin:0 auto 18px;display:flex;border:1px solid #000;border-radius:8px;overflow:hidden">
    <input type="search" name="q" placeholder="Search for products..." style="flex:1;border:none;outline:none;padding:11px 16px">
    <button class="btn" type="submit" style="border-radius:0" aria-label="খুঁজুন">
      <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    </button>
  </form>
  <a class="btn" href="shop.php">SHOP NOW</a>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
