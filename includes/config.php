<?php
// আমার বাজার — configuration. Live DB values are set on the server only;
// local placeholders here are for local development.
define('SITE_NAME', 'আমার বাজার');
define('SITE_TAGLINE', 'Pure & Organic Grocery');
define('SITE_PHONE', '09612 345 678');
define('SITE_PHONE_HOURS', '9:00 AM – 11:00 PM');
define('SITE_EMAIL', 'support@amarbazar.com');
define('SITE_ADDRESS', 'Dhaka, Bangladesh');
define('SITE_URL', 'https://spproject.great-site.net/amar-bazar');
define('DELIVERY_DHAKA', 60);
define('DELIVERY_OUTSIDE', 120);
define('FREE_DELIVERY_MIN', 1000);
// ImgBB API key — set later in the live includes/config.php or via env.
// Leave empty until the owner provides the key; admin upload shows a notice.
define('IMGBB_API_KEY', getenv('IMGBB_API_KEY') ?: '');
define('ADMIN_EMAIL', 'admin@amarbazar.local');
