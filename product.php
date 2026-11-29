<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$p = $slug ? get_product($slug) : null;
if (!$p) { $page_title = 'Product Not Found'; require_once __DIR__ . '/includes/header.php'; http_response_code(404); page_head('পণ্যটি পাওয়া যায়নি', 'দুঃখিত, এই পণ্যটি আর নেই।'); echo '<div class="container"><p><a class="btn" href="shop.php">সব পণ্য দেখুন</a></p></div>'; require_once __DIR__ . '/includes/footer.php'; exit; }
$page_title = $p['name'];
require_once __DIR__ . '/includes/header.php';
$cat = cat_by_slug($p['cat']);
$w0 = $p['weights'][0];
[$related] = get_products(['cat' => $p['cat'], 'limit' => 5]);
$related = array_values(array_filter($related, fn($x) => $x['id'] !== $p['id']));
$related = array_slice($related, 0, 4);
$sku = 'AMB-' . (1000 + (int)$p['id']);
$wa_text = urlencode('আমার বাজার — ' . $p['name'] . ' (' . taka($w0[1]) . ') কিনতে চাই।');
$wa_url = 'https://wa.me/8809612345678?text=' . $wa_text;
$cart_svg = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>';
$basket_svg = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 11 4-7"/><path d="m19 11-4-7"/><path d="M2 11h20"/><path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/><path d="M9 11V6a3 3 0 0 1 6 0v5"/></svg>';
$wa_svg = '<svg class="ic-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>';
?>
<div class="container">
  <div class="page-head">
    <div class="crumbs"><a href="index.php">Home</a> / <a href="<?= cat_url($p['cat']) ?>"><?= esc(cat_name($p['cat'])) ?></a> / <?= esc($p['name']) ?></div>
  </div>
  <div class="pdetail">
    <div class="gallery">
      <div class="main-img">
        <img id="mainImg" src="<?= esc(img_url($p['image'])) ?>" alt="<?= esc($p['name']) ?>">
        <?php $pct = discount_pct($p); if ($pct > 0): ?><span class="sale-badge" style="top:12px;left:12px">-<?= $pct ?>%</span><?php endif; ?>
      </div>
    </div>
    <div class="pinfo">
      <?php if ($p['stock'] > 0): ?>
        <span class="stock-pill">
          <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          In Stock
        </span>
      <?php else: ?>
        <span class="stock-pill" style="background:#fef2f2;color:#991b1b">Out of Stock</span>
      <?php endif; ?>
      <h1><?= esc($p['name']) ?></h1>
      <?= stars_html() ?>
      <p class="pdesc"><?= esc($p['desc']) ?></p>
      <div class="price"><span id="pPrice"><?= price_html($p) ?></span></div>
      <form method="get" action="cart.php" id="buyForm">
        <input type="hidden" name="add" value="<?= (int)$p['id'] ?>">
        <div>
          <strong>Size</strong>
          <select class="size-select" name="w" id="wSelect" aria-label="Size">
            <?php foreach ($p['weights'] as $i => $w): ?>
              <option value="<?= $i ?>" data-price="<?= (int)$w[1] ?>" data-old="<?= $i === 0 && !empty($p['old_price']) ? (int)$p['old_price'] : '' ?>"><?= esc($w[0]) ?> — <?= taka($w[1]) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="buy-row">
          <span class="qty"><button type="button" data-act="minus" aria-label="কমান">-</button><input type="number" name="qty" value="1" min="1" max="99" aria-label="পরিমাণ"><button type="button" data-act="plus" aria-label="বাড়ান">+</button></span>
          <button class="btn btn-dark" type="submit" id="addBtn"><?= $cart_svg ?> ADD TO CART</button>
          <button class="btn" type="submit" name="buy" value="1"><?= $basket_svg ?> BUY NOW</button>
        </div>
      </form>
      <a class="btn wa-btn" href="<?= esc($wa_url) ?>" target="_blank" rel="noopener"><?= $wa_svg ?> WhatsApp</a>
      <div class="meta" style="margin-top:16px">
        <div>SKU: <b><?= esc($sku) ?></b></div>
        <div>Category: <b><a href="<?= cat_url($p['cat']) ?>"><?= esc(cat_name($p['cat'])) ?></a></b></div>
        <div>Availability: <b><?= $p['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?></b></div>
      </div>
    </div>
  </div>
  <div class="tabs">
    <div class="tab-btns">
      <button class="active" data-tab="desc">Description</button>
      <button data-tab="info">Additional information</button>
      <button data-tab="rev">Reviews (0)</button>
    </div>
    <div class="tab-pane active" id="tab-desc"><p><?= esc($p['desc']) ?></p><p>আমার বাজারের প্রতিটি পণ্য সংগ্রহের সময় মান যাচাই করা হয়। ভেজালমুক্ত ও খাঁটি পণ্য সরাসরি আপনার দরজায় পৌঁছে দেওয়া হয়।</p></div>
    <div class="tab-pane" id="tab-info">
      <table style="min-width:0"><tbody>
        <tr><th>Weight</th><td><?= esc(implode(', ', array_column($p['weights'], 0))) ?></td></tr>
        <tr><th>Category</th><td><?= esc(cat_name($p['cat'])) ?></td></tr>
        <tr><th>SKU</th><td><?= esc($sku) ?></td></tr>
      </tbody></table>
    </div>
    <div class="tab-pane" id="tab-rev"><p class="muted">এই পণ্যের এখনো কোনো রিভিউ নেই। প্রথম রিভিউটি আপনিই দিন — পণ্যটি কিনে আপনার অভিজ্ঞতা জানান।</p></div>
  </div>
  <?php if ($related): ?>
    <div class="sec-head"><h2>Related Products</h2><a class="view-all" href="<?= cat_url($p['cat']) ?>">View All
      <svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></div>
    <div class="pgrid"><?php foreach ($related as $rp) echo product_card($rp); ?></div>
  <?php endif; ?>
</div>
<script>
(function(){
  var sel=document.getElementById('wSelect'),priceEl=document.getElementById('pPrice');
  if(sel&&priceEl){
    var base=priceEl.textContent;
    sel.addEventListener('change',function(){
      var opt=sel.options[sel.selectedIndex];
      var h='৳'+Number(opt.dataset.price).toLocaleString('en-US');
      if(opt.dataset.old){h+=' <span class="old">৳'+Number(opt.dataset.old).toLocaleString('en-US')+'</span>';}
      priceEl.innerHTML=h;
    });
  }
})();
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
