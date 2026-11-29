<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
if (!is_admin()) redirect('login.php');
$u = current_user();
$apage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$offer = ($_GET['offer'] ?? '') === '1';
$grp_products = in_array($apage, ['products.php', 'product-form.php'], true);
$grp_orders = in_array($apage, ['orders.php', 'order-view.php'], true);
$unread_msgs = count(admin_messages());
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc(($admin_title ?? 'Admin') . ' — Amar Bazar Admin') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="icon" type="image/png" href="../assets/img/favicon.png">
<link rel="apple-touch-icon" href="../assets/img/apple-touch-icon.png">
<meta name="theme-color" content="#673DE6">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css?v=3">
<link rel="stylesheet" href="../assets/css/admin.css?v=1">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-side" id="adminSide">
    <nav class="admin-rail" aria-label="Quick navigation">
      <a class="rail-logo" href="index.php" title="Amar Bazar Admin"><img src="../assets/img/favicon.png" alt="আমার বাজার" style="width:34px;height:34px;border-radius:8px"></a>
      <a class="rail-ic <?= $apage === 'index.php' ? 'active' : '' ?>" href="index.php" title="Dashboard"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/></svg></a>
      <a class="rail-ic <?= $grp_products ? 'active' : '' ?>" href="products.php" title="Products"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></a>
      <a class="rail-ic <?= $grp_orders ? 'active' : '' ?>" href="orders.php" title="Orders"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-2.3-1.5L14.4 21l-2.4-1.6L9.6 21l-2.3-1.5L5 21Z"/><path d="M9 8h6M9 12h6"/></svg></a>
      <a class="rail-ic <?= $apage === 'messages.php' ? 'active' : '' ?>" href="messages.php" title="Messages"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5c-1.5 0-3-.4-4.2-1.1L3 20l1.1-5.3A8.5 8.5 0 1 1 21 11.5Z"/></svg></a>
      <a class="rail-ic <?= $apage === 'report.php' ? 'active' : '' ?>" href="report.php" title="Sales &amp; Report"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15v3M12 10v8M17 6v12"/></svg></a>
      <div class="rail-spacer"></div>
      <a class="rail-ic <?= $apage === 'settings.php' ? 'active' : '' ?>" href="settings.php" title="Settings"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg></a>
      <span class="rail-av" title="<?= esc($u['name']) ?>"><?= esc(mb_substr($u['name'], 0, 1)) ?><span class="dot"></span></span>
    </nav>
    <div class="admin-menu">
      <h2 class="admin-logo"><img src="../assets/img/logo.webp" alt="আমার বাজার" style="height:40px;width:auto" onerror="this.style.display='none';this.nextElementSibling.hidden=false"><b hidden>আমার বাজার</b> Admin</h2>
      <div class="menu-label">Menu</div>
      <a class="menu-item <?= $apage === 'index.php' ? 'active' : '' ?>" href="index.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/></svg>Dashboard</a>
      <button class="menu-group <?= $grp_products ? 'open' : '' ?>" type="button" data-submenu="subProducts" aria-expanded="<?= $grp_products ? 'true' : 'false' ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>Products<span class="chev"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span></button>
      <div class="submenu <?= $grp_products ? 'open' : '' ?>" id="subProducts">
        <a href="products.php" class="<?= $apage === 'products.php' && !$offer ? 'active' : '' ?>">All Products</a>
        <a href="product-form.php" class="<?= $apage === 'product-form.php' ? 'active' : '' ?>">Add Product</a>
        <a href="products.php?offer=1" class="<?= $apage === 'products.php' && $offer ? 'active' : '' ?>">Promotion</a>
      </div>
      <button class="menu-group <?= $grp_orders ? 'open' : '' ?>" type="button" data-submenu="subOrders" aria-expanded="<?= $grp_orders ? 'true' : 'false' ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-2.3-1.5L14.4 21l-2.4-1.6L9.6 21l-2.3-1.5L5 21Z"/><path d="M9 8h6M9 12h6"/></svg>Orders<span class="chev"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span></button>
      <div class="submenu <?= $grp_orders ? 'open' : '' ?>" id="subOrders">
        <a href="orders.php" class="<?= $apage === 'orders.php' ? 'active' : '' ?>">All Orders</a>
      </div>
      <a class="menu-item <?= $apage === 'messages.php' ? 'active' : '' ?>" href="messages.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5c-1.5 0-3-.4-4.2-1.1L3 20l1.1-5.3A8.5 8.5 0 1 1 21 11.5Z"/></svg>Messages<?php if ($unread_msgs > 0): ?> <span class="pill pill-red" style="margin-left:auto"><?= (int)$unread_msgs ?></span><?php endif; ?></a>
      <a class="menu-item <?= $apage === 'report.php' ? 'active' : '' ?>" href="report.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15v3M12 10v8M17 6v12"/></svg>Sales &amp; Report</a>
      <div class="menu-label">Customization</div>
      <a class="menu-item <?= $apage === 'settings.php' ? 'active' : '' ?>" href="settings.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>Settings</a>
      <a class="menu-item" href="../index.php" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z"/></svg>View Store</a>
      <div class="menu-foot">
        <div class="menu-user">
          <div class="av"><?= esc(mb_substr($u['name'], 0, 1)) ?></div>
          <div><b><?= esc($u['name']) ?></b><br><small>Admin</small></div>
        </div>
        <div class="foot-row">
          <button class="btn btn-outline" id="sideCollapse" type="button" title="Collapse sidebar"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px"><path d="m11 17-5-5 5-5"/><path d="M18 17l-5-5 5-5"/></svg> Collapse</button>
          <a class="btn btn-outline" href="../logout.php">Logout</a>
        </div>
      </div>
    </div>
  </aside>
  <div class="admin-overlay" id="adminOverlay"></div>
  <div class="admin-main">
    <div class="admin-top">
      <button class="icon-btn" id="adminHam" aria-label="মেনু"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
      <label class="admin-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="search" id="adminSearch" placeholder="Search here..." aria-label="Search">
      </label>
      <div class="top-icons">
        <button class="top-ic" id="darkToggle" type="button" title="Dark mode" aria-label="Dark mode"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg></button>
        <button class="top-ic hide-sm" id="compactToggle" type="button" title="Compact view" aria-label="Compact view"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r="1" fill="currentColor"/><circle cx="17.5" cy="10.5" r="1" fill="currentColor"/><circle cx="8.5" cy="7.5" r="1" fill="currentColor"/><circle cx="6.5" cy="12.5" r="1" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.9 0 1.6-.7 1.6-1.6 0-.4-.2-.8-.4-1.1-.2-.3-.4-.7-.4-1.1 0-.9.7-1.6 1.6-1.6H17c3 0 5-2 5-5 0-4.5-4.5-8-10-8Z"/></svg></button>
        <a class="top-ic" href="messages.php" title="Messages" aria-label="Messages"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg><?php if ($unread_msgs > 0): ?><span class="pink-dot"></span><?php endif; ?></a>
        <a class="top-ic hide-sm" href="../index.php" target="_blank" rel="noopener" title="View Store" aria-label="View Store"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></a>
      </div>
    </div>
    <div class="page-head">
      <h1><?= esc($admin_title ?? 'Dashboard') ?></h1>
      <span class="mode-badge"><?= is_demo() ? 'Demo mode (no DB)' : 'Live DB' ?></span>
    </div>
