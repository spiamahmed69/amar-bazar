<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/listing.php';
$slug = $_GET['slug'] ?? '';
$cat = cat_by_slug($slug);
if (!$cat) { $page_title = 'Category Not Found'; require_once __DIR__ . '/includes/header.php'; http_response_code(404); page_head('Category Not Found', 'এই ক্যাটাগরিটি পাওয়া যায়নি।'); echo '<div class="container"><p><a class="btn" href="shop.php">সব পণ্য দেখুন</a></p></div>'; require_once __DIR__ . '/includes/footer.php'; exit; }
$page_title = $cat['name'] . ' — আমার বাজার';
shop_ajax_entry($cat['name'], $cat['name_bn'] . ' ক্যাটাগরির সব পণ্য', 'category.php?slug=' . urlencode($slug), ['cat' => $slug]);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/listing.php';
render_shop($cat['name'], $cat['name_bn'] . ' ক্যাটাগরির সব পণ্য', 'category.php?slug=' . urlencode($slug), ['cat' => $slug]);
require_once __DIR__ . '/includes/footer.php';
