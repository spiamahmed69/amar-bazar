<?php
$page_title = 'Shop — All Products';
$page_desc = 'আমার বাজার-এর সব খাঁটি ও অর্গানিক পণ্য — মধু, ঘি, তেল, মসলা, চাল, ডাল।';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/listing.php';
shop_ajax_entry('Shop', 'সব খাঁটি ও অর্গানিক পণ্য এক জায়গায়', 'shop.php', []);
require_once __DIR__ . '/includes/header.php';
render_shop('Shop', 'সব খাঁটি ও অর্গানিক পণ্য এক জায়গায়', 'shop.php', []);
require_once __DIR__ . '/includes/footer.php';
