<?php
// Shared header — included by every public page after db.php + functions.php.
// Pages set $page_title / $page_desc before including this file.
// All icons are inline SVG — no emoji anywhere.
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
$title = ($page_title ?? 'আমার বাজার') . ' | আমার বাজার — খাঁটি গ্রোসারি';
$desc = $page_desc ?? 'খাঁটি গ্রোসারি পণ্য আপনার দরজায় — মসলা, সবজি, খেজুর, ঘি, তেল, মধু, চাল, আচার ও আরও অনেক কিছু। সারাদেশে ক্যাশ অন ডেলিভারি।';
$cur = basename($_SERVER['SCRIPT_NAME'] ?? '');
$nav_active = fn($f) => $cur === $f ? 'active' : '';
$cats = get_categories();
$cart_n = cart_count();
$cart_total = cart_subtotal();
$u = current_user();
$offer_count = get_products(['flag' => 'offer', 'limit' => 1000])[1];
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($desc) ?>">
<link rel="canonical" href="<?= esc(SITE_URL . '/' . $cur) ?>">
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#673DE6">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=8">
</head>
<body>
<header class="site-header">
  <div class="container">
    <div class="topbar">
      <button class="icon-btn hamburger" id="hamburger" aria-label="মেনু" style="border:none">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <a class="logo" href="index.php" aria-label="আমার বাজার">
        <img src="assets/img/logo.webp" alt="আমার বাজার" onerror="this.style.display='none';this.nextElementSibling.hidden=false">
        <b class="logo-fallback" hidden>আমার বাজার</b>
      </a>
      <div class="search-wrap suggest-anchor">
        <form action="shop.php" method="get" role="search">
          <input type="search" name="q" class="live-search" autocomplete="off" placeholder="Search for products..." value="<?= esc($_GET['q'] ?? '') ?>" aria-label="পণ্য খুঁজুন">
          <button type="submit" aria-label="খুঁজুন">
            <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
          </button>
        </form>
      </div>
      <div class="h-icons">
        <a href="contact.php" aria-label="অবস্থান" title="ঢাকা, বাংলাদেশ">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
        </a>
        <a href="<?= $u ? 'my-account.php' : 'login.php' ?>" aria-label="অ্যাকাউন্ট" title="<?= $u ? esc($u['name']) : 'অ্যাকাউন্ট' ?>">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
        <a href="cart.php" aria-label="কার্ট">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
          <?php if ($cart_n > 0): ?><span class="cart-count"><?= $cart_n ?></span><?php endif; ?>
          <span class="cart-txt"><?= taka($cart_total) ?></span>
        </a>
      </div>
    </div>
    <div class="mobile-search suggest-anchor">
      <form action="shop.php" method="get" role="search">
        <input type="search" name="q" class="live-search" autocomplete="off" placeholder="Search for products..." value="<?= esc($_GET['q'] ?? '') ?>" aria-label="পণ্য খুঁজুন">
        <button type="submit" aria-label="খুঁজুন">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        </button>
      </form>
    </div>
  </div>
</header>
<div class="drawer-overlay" id="drawerOverlay"></div>
<aside class="drawer" id="drawer" aria-label="সাইড নেভিগেশন">
  <div class="drawer-head">
    <span class="drawer-user">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <span class="online" aria-hidden="true"></span>
    </span>
    <div>
      <?php if ($u): ?>
        <b><?= esc($u['name']) ?></b>
        <a href="my-account.php">My Account</a>
      <?php else: ?>
        <b>স্বাগতম!</b>
        <a href="login.php">Sign In</a>
      <?php endif; ?>
    </div>
    <button class="drawer-close" id="drawerClose" aria-label="বন্ধ করুন">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
  </div>
  <div class="drawer-search suggest-anchor">
    <form action="shop.php" method="get" role="search">
      <input type="search" name="q" class="live-search" autocomplete="off" placeholder="Search for products..." aria-label="পণ্য খুঁজুন">
      <button type="submit" aria-label="খুঁজুন">
        <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      </button>
    </form>
  </div>
  <nav class="drawer-nav">
    <a href="index.php" class="<?= $nav_active('index.php') ?>">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/></svg>
      <span class="lbl">Home</span>
    </a>
    <a href="shop.php" class="<?= $nav_active('shop.php') ?>">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 5 4h14l2 5.5V19a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5Z"/><path d="M7 11h2v3H7v-3Zm5 0h2v3h-2v-3Zm5 0h2v3h-2v-3Z" fill="currentColor" stroke="none"/></svg>
      <span class="lbl">Shop</span>
      <span class="count"><?= (int)get_products(['limit' => 1000])[1] ?></span>
    </a>
    <a href="offers.php" class="<?= $nav_active('offers.php') ?>">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41 12 22 2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/><circle cx="7" cy="7" r="1.5" fill="currentColor" stroke="none"/></svg>
      <span class="lbl">Offers</span>
      <span class="count"><?= (int)$offer_count ?></span>
    </a>
    <a href="track-order.php" class="<?= $nav_active('track-order.php') ?>">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
      <span class="lbl">Track Order</span>
    </a>
    <a href="blogs.php" class="<?= $nav_active('blogs.php') ?>">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg>
      <span class="lbl">Blogs</span>
      <span class="count"><?= count(get_blogs()) ?></span>
    </a>
    <a href="faq.php" class="<?= $nav_active('faq.php') ?>">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
      <span class="lbl">FAQ</span>
    </a>
    <a href="contact.php" class="<?= $nav_active('contact.php') ?>">
      <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
      <span class="lbl">Contact Us</span>
    </a>
    <div class="drawer-sec">Categories</div>
    <?php foreach ($cats as $c): ?>
      <a href="<?= cat_url($c['slug']) ?>" class="<?= (($_GET['slug'] ?? '') === $c['slug']) ? 'active' : '' ?>">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>
        <span class="lbl"><?= esc($c['name']) ?></span>
        <span class="count"><?= cat_count($c['slug']) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="drawer-promo">
    <b>FREE Delivery</b>
    <p>১,০০০ টাকা বা তার বেশি অর্ডারে সারাদেশে ডেলিভারি সম্পূর্ণ ফ্রি।</p>
    <a href="shop.php">Shop Now</a>
  </div>
  <div class="drawer-foot">
    <div class="theme-toggle" role="group" aria-label="থিম">
      <button type="button" id="themeLight" class="active">
        <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <span class="lbl">Light</span>
      </button>
      <button type="button" id="themeDark">
        <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
        <span class="lbl">Dark</span>
      </button>
    </div>
  </div>
</aside>
<main>
<?php show_flash(); ?>
