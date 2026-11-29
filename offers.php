<?php
$page_title = 'Offers — ছাড়ের পণ্য';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/listing.php';
shop_ajax_entry('Offers', 'ছাড়ের সব পণ্য — সীমিত সময়ের অফার', 'offers.php', ['flag' => 'offer']);
require_once __DIR__ . '/includes/header.php';
render_shop('Offers', 'ছাড়ের সব পণ্য — সীমিত সময়ের অফার', 'offers.php', ['flag' => 'offer']);
require_once __DIR__ . '/includes/footer.php';
