<?php
// আমার বাজার — database layer. MySQLi when a DB is reachable, otherwise demo mode
// (seed data + session storage) so pages never render blank.
// Output buffering first: several pages include the header (which prints HTML)
// and then redirect() (login, register, cart, checkout). Without this,
// header('Location: …') fails with "headers already sent" warnings.
ob_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/seed_data.php';

if (session_status() === PHP_SESSION_NONE) session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'amar_bazar');
// LIVE (InfinityFree — set these values in the live includes/db.php only):
// DB_HOST sql312.infinityfree.com, DB_USER if0_43475595,
// DB_NAME if0_43475595_amarbazar, DB_PASS = the live password.

$GLOBALS['DB'] = null;
$GLOBALS['DEMO'] = true;
try {
    mysqli_report(MYSQLI_REPORT_OFF);
    $c = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($c && !$c->connect_errno) {
        // Bengali (UTF-8) content comes back as "??????" without this:
        // the server defaults the connection to latin1 and converts
        // multibyte text to '?' on retrieval. Tables are utf8mb4 already.
        $c->set_charset('utf8mb4');
        $GLOBALS['DB'] = $c; $GLOBALS['DEMO'] = false;
    }
} catch (Throwable $e) { $GLOBALS['DB'] = null; }

function db() { return $GLOBALS['DB']; }
function is_demo() { return $GLOBALS['DEMO']; }

function norm_product($r) {
    $w = $r['weights'];
    if (is_string($w)) { $w = json_decode($w, true) ?: []; }
    $prices = array_column($w, 1);
    $r['weights'] = $w;
    $r['price'] = $prices ? (int)$prices[0] : (int)($r['price'] ?? 0);
    $r['price_min'] = $prices ? (int)min($prices) : $r['price'];
    $r['price_max'] = $prices ? (int)max($prices) : $r['price'];
    $r['old_price'] = isset($r['old_price']) && $r['old_price'] !== '' ? (int)$r['old_price'] : null;
    foreach (['is_featured','is_bestseller','is_offer','is_new'] as $f) $r[$f] = !empty($r[$f]) ? 1 : 0;
    $r['stock'] = (int)($r['stock'] ?? 20);
    return $r;
}
function norm_cat($r) { return $r; }

function get_categories() {
    if (!is_demo()) {
        $rs = db()->query("SELECT * FROM categories ORDER BY id");
        $out = [];
        while ($rs && ($r = $rs->fetch_assoc())) $out[] = norm_cat($r);
        if ($out) return $out;
    }
    global $SEED_CATEGORIES;
    $out = [];
    foreach ($SEED_CATEGORIES as $i => $c) { $c['id'] = $i + 1; $out[] = norm_cat($c); }
    return $out;
}
function cat_by_slug($slug) {
    foreach (get_categories() as $c) if ($c['slug'] === $slug) return $c;
    return null;
}
function cat_name($slug) { $c = cat_by_slug($slug); return $c ? $c['name'] : $slug; }
function cat_count($slug) {
    $n = 0;
    foreach (get_products(['limit' => 1000])[0] as $p) if ($p['cat'] === $slug) $n++;
    return $n;
}

function demo_product_list() {
    // Seed products + session overrides from admin (demo mode only).
    global $SEED_PRODUCTS;
    $list = $SEED_PRODUCTS;
    $over = $_SESSION['demo_products'] ?? [];
    $del = $_SESSION['demo_deleted'] ?? [];
    $by_id = [];
    foreach ($list as $p) $by_id[(int)$p['id']] = $p;
    foreach ($over as $id => $p) $by_id[(int)$id] = $p;
    foreach ($del as $id) unset($by_id[(int)$id]);
    ksort($by_id);
    return array_values($by_id);
}

function get_products($opts = []) {
    // Categories: $opts['cats'] is an array of slugs (OR logic — a product
    // matches if it belongs to ANY of them). $opts['cat'] (single slug) is
    // kept for back-compat (product.php related items, category pages).
    $cats = $opts['cats'] ?? null;
    if ($cats === null && !empty($opts['cat'])) $cats = [$opts['cat']];
    if (!is_array($cats)) $cats = $cats ? [$cats] : [];
    $cats = array_values(array_filter(array_map('strval', $cats), fn($s) => $s !== ''));
    $q = trim($opts['q'] ?? '');
    $sort = $opts['sort'] ?? 'featured'; $min = $opts['min'] ?? null; $max = $opts['max'] ?? null;
    $limit = $opts['limit'] ?? 1000; $offset = $opts['offset'] ?? 0;
    $flag = $opts['flag'] ?? null; // offer | new | featured | bestseller
    if (!is_demo()) {
        $where = []; $types = ''; $params = [];
        if ($cats) { $where[] = 'c.slug IN (' . implode(',', array_fill(0, count($cats), '?')) . ')'; $types .= str_repeat('s', count($cats)); $params = array_merge($params, $cats); }
        if ($q !== '') { $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%'; $where[] = "(p.name LIKE ? OR p.description LIKE ?)"; $types .= 'ss'; $params[] = $like; $params[] = $like; }
        if ($min !== null && $min !== '') { $where[] = "p.price>=?"; $types .= 'i'; $params[] = (int)$min; }
        if ($max !== null && $max !== '') { $where[] = "p.price<=?"; $types .= 'i'; $params[] = (int)$max; }
        if ($flag === 'offer') $where[] = "p.is_offer=1";
        if ($flag === 'new') $where[] = "p.is_new=1";
        if ($flag === 'featured') $where[] = "p.is_featured=1";
        if ($flag === 'bestseller') $where[] = "p.is_bestseller=1";
        $sql = "SELECT p.*, c.slug AS cat FROM products p JOIN categories c ON c.id=p.category_id";
        if ($where) $sql .= " WHERE " . implode(' AND ', $where);
        $ord = ['price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC', 'newest' => 'p.id DESC', 'name' => 'p.name ASC'];
        $sql .= " ORDER BY " . ($ord[$sort] ?? 'p.is_featured DESC, p.id ASC');
        $cnt = db()->prepare(str_replace('p.*, c.slug AS cat', 'COUNT(*)', $sql));
        if ($types) $cnt->bind_param($types, ...$params);
        $cnt->execute(); $total = (int)$cnt->get_result()->fetch_row()[0];
        $sql .= " LIMIT ? OFFSET ?"; $types .= 'ii'; $params[] = (int)$limit; $params[] = (int)$offset;
        $st = db()->prepare($sql);
        if ($types) $st->bind_param($types, ...$params);
        $st->execute(); $rs = $st->get_result();
        $out = [];
        while ($r = $rs->fetch_assoc()) $out[] = norm_product($r);
        return [$out, $total];
    }
    global $SEED_PRODUCTS;
    $list = [];
    foreach (demo_product_list() as $p) {
        $p = norm_product($p);
        if ($cats && !in_array($p['cat'], $cats, true)) continue;
        if ($q !== '' && stripos($p['name'] . ' ' . $p['desc'], $q) === false) continue;
        if ($min !== null && $min !== '' && $p['price'] < (int)$min) continue;
        if ($max !== null && $max !== '' && $p['price'] > (int)$max) continue;
        if ($flag === 'offer' && !$p['is_offer']) continue;
        if ($flag === 'new' && !$p['is_new']) continue;
        if ($flag === 'featured' && !$p['is_featured']) continue;
        if ($flag === 'bestseller' && !$p['is_bestseller']) continue;
        $list[] = $p;
    }
    if ($sort === 'price_asc') usort($list, fn($a,$b)=>$a['price']<=>$b['price']);
    elseif ($sort === 'price_desc') usort($list, fn($a,$b)=>$b['price']<=>$a['price']);
    elseif ($sort === 'newest') usort($list, fn($a,$b)=>$b['id']<=>$a['id']);
    elseif ($sort === 'name') usort($list, fn($a,$b)=>strcmp($a['name'],$b['name']));
    $total = count($list);
    return [array_slice($list, (int)$offset, (int)$limit), $total];
}
function get_product($slug) {
    if (!is_demo()) {
        $st = db()->prepare("SELECT p.*, c.slug AS cat FROM products p JOIN categories c ON c.id=p.category_id WHERE p.slug=?");
        $st->bind_param('s', $slug); $st->execute();
        $r = $st->get_result()->fetch_assoc();
        if ($r) return norm_product($r);
    }
    global $SEED_PRODUCTS;
    foreach (demo_product_list() as $p) if ($p['slug'] === $slug) return norm_product($p);
    return null;
}
function get_product_by_id($id) {
    if (!is_demo()) {
        $st = db()->prepare("SELECT p.*, c.slug AS cat FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=?");
        $st->bind_param('i', $id); $st->execute();
        $r = $st->get_result()->fetch_assoc();
        if ($r) return norm_product($r);
    }
    global $SEED_PRODUCTS;
    foreach (demo_product_list() as $p) if ((int)$p['id'] === (int)$id) return norm_product($p);
    return null;
}
function get_blogs() {
    if (!is_demo()) {
        $rs = db()->query("SELECT * FROM blogs ORDER BY id");
        $out = [];
        while ($rs && ($r = $rs->fetch_assoc())) { $r['body'] = json_decode($r['body'], true) ?: [$r['body']]; $out[] = $r; }
        if ($out) return $out;
    }
    global $SEED_BLOGS;
    $out = [];
    foreach ($SEED_BLOGS as $b) { $b['body'] = json_decode($b['body'], true) ?: []; $out[] = $b; }
    return $out;
}
function get_blog($slug) {
    if (!is_demo()) {
        $st = db()->prepare("SELECT * FROM blogs WHERE slug=?");
        $st->bind_param('s', $slug); $st->execute();
        $r = $st->get_result()->fetch_assoc();
        if ($r) { $r['body'] = json_decode($r['body'], true) ?: [$r['body']]; return $r; }
    }
    foreach (get_blogs() as $b) if ($b['slug'] === $slug) return $b;
    return null;
}
function get_faqs() {
    if (!is_demo()) {
        $rs = db()->query("SELECT * FROM faqs ORDER BY sort_order, id");
        $out = [];
        while ($rs && ($r = $rs->fetch_assoc())) $out[] = ['q' => $r['question'], 'a' => $r['answer']];
        if ($out) return $out;
    }
    global $SEED_FAQS;
    return $SEED_FAQS;
}
function get_reviews() {
    global $SEED_REVIEWS;
    return $SEED_REVIEWS;
}
function get_slides() {
    global $SEED_SLIDES;
    return $SEED_SLIDES;
}

// ---------- orders ----------
function new_order_id() { return 'AMB-' . str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT); }
function place_order($d) {
    $oid = new_order_id();
    $items = $d['items']; // each: product_id, name, weight, price, qty
    $sub = 0; foreach ($items as $it) $sub += $it['price'] * $it['qty'];
    $delivery = ($sub >= FREE_DELIVERY_MIN) ? 0 : (($d['district'] === 'ঢাকা') ? DELIVERY_DHAKA : DELIVERY_OUTSIDE);
    $order = [
        'order_id' => $oid, 'user_id' => $d['user_id'] ?? null,
        'first_name' => $d['first_name'], 'last_name' => $d['last_name'],
        'phone' => $d['phone'], 'email' => $d['email'], 'district' => $d['district'],
        'address' => $d['address'], 'notes' => $d['notes'] ?? '',
        'payment' => $d['payment'], 'subtotal' => $sub, 'delivery' => $delivery,
        'total' => $sub + $delivery, 'status' => 'pending',
        'created_at' => date('Y-m-d H:i:s'), 'items' => $items,
    ];
    if (!is_demo()) {
        $st = db()->prepare("INSERT INTO orders (order_id,user_id,first_name,last_name,phone,email,district,address,notes,payment,subtotal,delivery,total,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,'pending')");
        $uid = $order['user_id'] ?: null;
        $st->bind_param('sissssssssiid', $oid, $uid, $d['first_name'], $d['last_name'], $d['phone'], $d['email'], $d['district'], $d['address'], $order['notes'], $d['payment'], $sub, $delivery, $order['total']);
        $st->execute();
        $dbid = db()->insert_id;
        $it = db()->prepare("INSERT INTO order_items (order_id,product_id,name,weight,price,qty) VALUES (?,?,?,?,?,?)");
        foreach ($items as $x) { $it->bind_param('iissii', $dbid, $x['product_id'], $x['name'], $x['weight'], $x['price'], $x['qty']); $it->execute(); }
    } else {
        $_SESSION['demo_orders'][] = $order;
    }
    return $order;
}
function find_order($oid, $contact) {
    // $contact is the billing email OR the phone number used at checkout.
    $oid = trim($oid); $contact = trim($contact);
    $phone = normalize_bd_phone($contact);
    if (!is_demo()) {
        $st = db()->prepare("SELECT * FROM orders WHERE order_id=? AND (email=? OR phone=?)");
        $st->bind_param('sss', $oid, $contact, $phone); $st->execute();
        $o = $st->get_result()->fetch_assoc();
        if (!$o) return null;
        $it = db()->prepare("SELECT * FROM order_items WHERE order_id=?");
        $it->bind_param('i', $o['id']); $it->execute();
        $o['items'] = $it->get_result()->fetch_all(MYSQLI_ASSOC);
        return $o;
    }
    foreach ($_SESSION['demo_orders'] ?? [] as $o) {
        if ($o['order_id'] === $oid && ($o['email'] === $contact || normalize_bd_phone($o['phone'] ?? '') === $phone)) return $o;
    }
    return null;
}
function my_orders($user_id, $email) {
    if (!is_demo()) {
        $st = db()->prepare("SELECT * FROM orders WHERE user_id=? OR email=? ORDER BY id DESC");
        $st->bind_param('is', $user_id, $email); $st->execute();
        return $st->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    $out = [];
    foreach ($_SESSION['demo_orders'] ?? [] as $o) {
        if (($user_id && (int)($o['user_id'] ?? 0) === (int)$user_id) || $o['email'] === $email) $out[] = $o;
    }
    return array_reverse($out);
}

// ---------- users / auth ----------
function demo_users() {
    if (!isset($_SESSION['demo_users'])) {
        $_SESSION['demo_users'] = [
            ['id' => 1, 'name' => 'Amar Bazar Admin', 'email' => 'admin@amarbazar.local', 'phone' => '09612 345 678', 'password' => password_hash('change-me', PASSWORD_DEFAULT), 'role' => 'admin'],
            ['id' => 2, 'name' => 'Demo Customer', 'email' => 'demo@amarbazar.local', 'phone' => '01712345678', 'password' => password_hash('demo123', PASSWORD_DEFAULT), 'role' => 'customer'],
        ];
    }
    return $_SESSION['demo_users'];
}
function find_user_by_email($email) {
    if (!is_demo()) {
        $st = db()->prepare("SELECT * FROM users WHERE email=?");
        $st->bind_param('s', $email); $st->execute();
        return $st->get_result()->fetch_assoc() ?: null;
    }
    foreach (demo_users() as $u) if (strcasecmp($u['email'], $email) === 0) return $u;
    return null;
}
function normalize_bd_phone($s) {
    // 01712345678, +8801712345678, 8801712345678 -> 01712345678
    $d = preg_replace('/[^\d]/', '', (string)$s);
    if (strpos($d, '880') === 0 && strlen($d) === 13) $d = '0' . substr($d, 3);
    return $d;
}
function is_bd_mobile($s) { return preg_match('/^01[3-9]\d{8}$/', normalize_bd_phone($s)) === 1; }
function find_user_by_phone($phone) {
    $phone = normalize_bd_phone($phone);
    if (!is_demo()) {
        $st = db()->prepare("SELECT * FROM users WHERE phone=?");
        $st->bind_param('s', $phone); $st->execute();
        return $st->get_result()->fetch_assoc() ?: null;
    }
    foreach (demo_users() as $u) if (normalize_bd_phone($u['phone'] ?? '') === $phone) return $u;
    return null;
}
function create_user($name, $email, $phone, $pass) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    if (!is_demo()) {
        $st = db()->prepare("INSERT INTO users (name,email,phone,password,role) VALUES (?,?,?,?,'customer')");
        $st->bind_param('ssss', $name, $email, $phone, $hash); $st->execute();
        return db()->insert_id;
    }
    $users = demo_users();
    $id = max(array_column($users, 'id')) + 1;
    $users[] = ['id' => $id, 'name' => $name, 'email' => $email, 'phone' => $phone, 'password' => $hash, 'role' => 'customer'];
    $_SESSION['demo_users'] = $users;
    return $id;
}
function login_user($identity, $pass) {
    // $identity is a Bangladeshi mobile (01[3-9]xxxxxxxx) or an email address.
    $identity = trim($identity);
    $u = is_bd_mobile($identity) ? find_user_by_phone($identity) : find_user_by_email($identity);
    if (!$u || !password_verify($pass, $u['password'])) return null;
    $_SESSION['user_id'] = (int)$u['id'];
    $_SESSION['user_name'] = $u['name'];
    $_SESSION['user_email'] = $u['email'];
    $_SESSION['user_role'] = $u['role'];
    return $u;
}
function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    return ['id' => $_SESSION['user_id'], 'name' => $_SESSION['user_name'] ?? '', 'email' => $_SESSION['user_email'] ?? '', 'role' => $_SESSION['user_role'] ?? 'customer'];
}
function is_admin() { $u = current_user(); return $u && $u['role'] === 'admin'; }
function logout_user() { unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']); }

// ---------- admin ----------
function admin_stats() {
    if (!is_demo()) {
        $q = fn($sql) => (int)(db()->query($sql)->fetch_row()[0] ?? 0);
        return [
            'products' => $q("SELECT COUNT(*) FROM products"),
            'orders' => $q("SELECT COUNT(*) FROM orders"),
            'revenue' => $q("SELECT COALESCE(SUM(total),0) FROM orders"),
            'customers' => $q("SELECT COUNT(*) FROM users WHERE role='customer'"),
        ];
    }
    $rev = 0; foreach ($_SESSION['demo_orders'] ?? [] as $o) $rev += $o['total'];
    return ['products' => count(demo_product_list()), 'orders' => count($_SESSION['demo_orders'] ?? []), 'revenue' => $rev, 'customers' => count(demo_users()) - 1];
}
function admin_orders() {
    if (!is_demo()) {
        $rs = db()->query("SELECT * FROM orders ORDER BY id DESC");
        return $rs ? $rs->fetch_all(MYSQLI_ASSOC) : [];
    }
    return array_reverse($_SESSION['demo_orders'] ?? []);
}
function admin_order($oid) {
    if (!is_demo()) {
        $st = db()->prepare("SELECT * FROM orders WHERE order_id=?");
        $st->bind_param('s', $oid); $st->execute();
        $o = $st->get_result()->fetch_assoc();
        if (!$o) return null;
        $it = db()->prepare("SELECT * FROM order_items WHERE order_id=?");
        $it->bind_param('i', $o['id']); $it->execute();
        $o['items'] = $it->get_result()->fetch_all(MYSQLI_ASSOC);
        return $o;
    }
    foreach ($_SESSION['demo_orders'] ?? [] as $o) if ($o['order_id'] === $oid) return $o;
    return null;
}
function set_order_status($oid, $status) {
    $allowed = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (!in_array($status, $allowed, true)) return false;
    if (!is_demo()) {
        $st = db()->prepare("UPDATE orders SET status=? WHERE order_id=?");
        $st->bind_param('ss', $status, $oid); return $st->execute();
    }
    foreach ($_SESSION['demo_orders'] as &$o) if ($o['order_id'] === $oid) { $o['status'] = $status; return true; }
    return false;
}
function admin_save_product($data, $id = null) {
    // $data: name, slug, cat, weights(json), old_price, image, desc, stock, flags
    $cat_id = 1;
    foreach (get_categories() as $c) if ($c['slug'] === $data['cat']) $cat_id = (int)$c['id'];
    if (!is_demo()) {
        if ($id) {
            $st = db()->prepare("UPDATE products SET name=?,slug=?,category_id=?,price=?,old_price=?,weights=?,image=?,description=?,stock=?,is_featured=?,is_bestseller=?,is_offer=?,is_new=? WHERE id=?");
            $st->bind_param('ssiisssiiiiiii', $data['name'], $data['slug'], $cat_id, $data['price'], $data['old_price'], $data['weights'], $data['image'], $data['desc'], $data['stock'], $data['is_featured'], $data['is_bestseller'], $data['is_offer'], $data['is_new'], $id);
            return $st->execute();
        }
        $st = db()->prepare("INSERT INTO products (name,slug,category_id,price,old_price,weights,image,description,stock,is_featured,is_bestseller,is_offer,is_new) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $st->bind_param('ssiisssiiiiii', $data['name'], $data['slug'], $cat_id, $data['price'], $data['old_price'], $data['weights'], $data['image'], $data['desc'], $data['stock'], $data['is_featured'], $data['is_bestseller'], $data['is_offer'], $data['is_new']);
        return $st->execute();
    }
    // Demo mode: keep edits in the session so the admin feels real.
    $over = $_SESSION['demo_products'] ?? [];
    $pid = $id ?: (max(array_map('intval', array_keys($over) + [20])) + 1);
    if (!$id) {
        $maxid = 0; foreach (demo_product_list() as $pp) $maxid = max($maxid, (int)$pp['id']);
        $pid = $maxid + 1;
    }
    $over[$pid] = ['id' => $pid, 'slug' => $data['slug'], 'name' => $data['name'], 'cat' => $data['cat'],
        'weights' => $data['weights'], 'old_price' => $data['old_price'], 'image' => $data['image'],
        'desc' => $data['desc'], 'stock' => $data['stock'], 'is_featured' => $data['is_featured'],
        'is_bestseller' => $data['is_bestseller'], 'is_offer' => $data['is_offer'], 'is_new' => $data['is_new']];
    $_SESSION['demo_products'] = $over;
    return true;
}
function admin_delete_product($id) {
    if (is_demo()) {
        $_SESSION['demo_deleted'][] = (int)$id;
        $over = $_SESSION['demo_products'] ?? [];
        unset($over[(int)$id]);
        $_SESSION['demo_products'] = $over;
        return true;
    }
    $st = db()->prepare("DELETE FROM products WHERE id=?");
    $st->bind_param('i', $id); return $st->execute();
}
function save_message($name, $email, $subject, $msg) {
    if (!is_demo()) {
        $st = db()->prepare("INSERT INTO messages (name,email,subject,message) VALUES (?,?,?,?)");
        $st->bind_param('ssss', $name, $email, $subject, $msg); $st->execute();
    }
    $_SESSION['demo_messages'][] = ['name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $msg, 'created_at' => date('Y-m-d H:i:s')];
    return true;
}
function save_comment($blog_id, $name, $email, $website, $comment) {
    if (!is_demo()) {
        $st = db()->prepare("INSERT INTO comments (blog_id,name,email,website,comment) VALUES (?,?,?,?,?)");
        $st->bind_param('issss', $blog_id, $name, $email, $website, $comment); $st->execute();
    }
    return true;
}
function save_subscriber($email) {
    if (!is_demo()) {
        $st = db()->prepare("INSERT IGNORE INTO subscribers (email) VALUES (?)");
        $st->bind_param('s', $email); $st->execute();
    }
    return true;
}
function admin_messages() {
    if (!is_demo()) {
        $rs = db()->query("SELECT * FROM messages ORDER BY id DESC LIMIT 20");
        return $rs ? $rs->fetch_all(MYSQLI_ASSOC) : [];
    }
    return array_reverse($_SESSION['demo_messages'] ?? []);
}
