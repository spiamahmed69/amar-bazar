<?php
// আমার বাজার — live search suggestions (JSON endpoint).
// GET ?q=... (1–60 characters). Returns up to 8 products + up to 4 categories.
// Works in both modes: live MySQL (prepared statements, escaped LIKE) and
// demo mode (seed data + session overrides, same helpers as the shop pages).
// Output is JSON only — no HTML, no warnings.
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$out = ['products' => [], 'categories' => []];

$q = trim($_GET['q'] ?? '');
$q = mb_substr($q, 0, 60, 'UTF-8');
if ($q === '') { echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit; }

function suggest_product_row($p) {
    $price = ($p['price_min'] !== $p['price_max'])
        ? taka($p['price_min']) . ' – ' . taka($p['price_max'])
        : taka($p['price']);
    return [
        'type' => 'product',
        'id' => (int)$p['id'],
        'name' => $p['name'],
        'url' => product_url($p),
        'price' => $price,
        'image' => img_url($p['image']),
    ];
}
function suggest_category_row($c) {
    return [
        'type' => 'category',
        'name' => ($c['name_bn'] ?? '') !== '' ? $c['name_bn'] : $c['name'],
        'url' => cat_url($c['slug']),
        'count' => cat_count($c['slug']),
    ];
}

if (!is_demo()) {
    // ---- live MySQL mode ----
    // LIKE pattern with %, _ and \ escaped (MySQL's default LIKE escape is \).
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';

    // Matching categories first — their products also fill the list below.
    $cat_slugs = [];
    $cs = db()->prepare("SELECT slug, name, name_bn FROM categories WHERE name LIKE ? OR name_bn LIKE ? OR slug LIKE ? ORDER BY id LIMIT 4");
    $cs->bind_param('sss', $like, $like, $like);
    $cs->execute();
    $crs = $cs->get_result();
    while ($r = $crs->fetch_assoc()) {
        $out['categories'][] = suggest_category_row($r);
        $cat_slugs[] = $r['slug'];
    }

    // Direct product matches: Bengali name, description, or English slug
    // (the slug is the transliteration, so "chal" finds চিনিগুঁড়া চাল,
    // "modhu" finds মধু, "v" finds Vegetable Box).
    $seen = [];
    $ps = db()->prepare("SELECT p.id, p.slug, p.name, p.price, p.old_price, p.weights, p.image, c.slug AS cat FROM products p JOIN categories c ON c.id=p.category_id WHERE p.name LIKE ? OR p.description LIKE ? OR p.slug LIKE ? ORDER BY p.is_featured DESC, p.id ASC LIMIT 8");
    $ps->bind_param('sss', $like, $like, $like);
    $ps->execute();
    $prs = $ps->get_result();
    while ($r = $prs->fetch_assoc()) {
        $out['products'][] = suggest_product_row(norm_product($r));
        $seen[(int)$r['id']] = true;
    }
    // Fill remaining slots with products from the matched categories.
    if (count($out['products']) < 8 && $cat_slugs) {
        $need = 8 - count($out['products']);
        $in = implode(',', array_fill(0, count($cat_slugs), '?'));
        $types = str_repeat('s', count($cat_slugs));
        $fs = db()->prepare("SELECT p.id, p.slug, p.name, p.price, p.old_price, p.weights, p.image, c.slug AS cat FROM products p JOIN categories c ON c.id=p.category_id WHERE c.slug IN ($in) ORDER BY p.is_featured DESC, p.id ASC LIMIT $need");
        $fs->bind_param($types, ...$cat_slugs);
        $fs->execute();
        $frs = $fs->get_result();
        while ($r = $frs->fetch_assoc()) {
            if (isset($seen[(int)$r['id']])) continue;
            $out['products'][] = suggest_product_row(norm_product($r));
            $seen[(int)$r['id']] = true;
        }
    }
} else {
    // ---- demo mode: same matching over the seed + session product list ----
    $cats = [];
    foreach (get_categories() as $c) {
        $hay = $c['name'] . ' ' . ($c['name_bn'] ?? '') . ' ' . $c['slug'];
        if (mb_stripos($hay, $q, 0, 'UTF-8') === false) continue;
        $cats[] = $c;
        $out['categories'][] = suggest_category_row($c);
        if (count($out['categories']) >= 4) break;
    }
    $seen = [];
    foreach (demo_product_list() as $p) {
        if (count($out['products']) >= 8) break;
        $p = norm_product($p);
        $hay = $p['name'] . ' ' . ($p['desc'] ?? '') . ' ' . $p['slug'];
        if (mb_stripos($hay, $q, 0, 'UTF-8') === false) continue;
        $out['products'][] = suggest_product_row($p);
        $seen[(int)$p['id']] = true;
    }
    // Fill remaining slots with products from the matched categories.
    if (count($out['products']) < 8 && $cats) {
        $slugs = array_column($cats, 'slug');
        foreach (demo_product_list() as $p) {
            if (count($out['products']) >= 8) break;
            $p = norm_product($p);
            if (!in_array($p['cat'], $slugs, true) || isset($seen[(int)$p['id']])) continue;
            $out['products'][] = suggest_product_row($p);
            $seen[(int)$p['id']] = true;
        }
    }
}

echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
