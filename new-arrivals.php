<?php
$page_title = 'New Arrivals — নতুন পণ্য';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/listing.php';
shop_ajax_entry('New Arrivals', 'সদ্য যোগ হওয়া নতুন পণ্য', 'new-arrivals.php', ['flag' => 'new']);
require_once __DIR__ . '/includes/header.php';
render_shop('New Arrivals', 'সদ্য যোগ হওয়া নতুন পণ্য', 'new-arrivals.php', ['flag' => 'new']);
require_once __DIR__ . '/includes/footer.php';
