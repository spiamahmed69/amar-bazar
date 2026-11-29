<?php
$page_title = 'আমার বাজার — খাঁটি গ্রোসারি পণ্য আপনার দরজায়';
$page_desc = 'খাঁটি গ্রোসারি পণ্য আপনার দরজায় — মসলা, সবজি, খেজুর, ঘি, তেল, মধু, চাল, আচার ও আরও অনেক কিছু। সারাদেশে ক্যাশ অন ডেলিভারি।';
require_once __DIR__ . '/includes/header.php';
$slides = get_slides();
$cats = get_categories();
[$featured] = get_products(['flag' => 'featured', 'limit' => 10]);
[$offers] = get_products(['flag' => 'offer', 'limit' => 10]);
$blogs = array_slice(get_blogs(), 0, 3);
$reviews = get_reviews();
$arrow_r = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_email'])) {
    $em = trim($_POST['newsletter_email']);
    if (filter_var($em, FILTER_VALIDATE_EMAIL)) { save_subscriber($em); flash('ok', 'ধন্যবাদ! নিউজলেটারে সাবস্ক্রাইব হয়েছে।'); }
    else flash('err', 'সঠিক ইমেইল ঠিকানা দিন।');
    redirect('index.php');
}
?>
<div class="container">
  <div class="home-layout">
    <div class="hero">
      <?php foreach ($slides as $i => $s): ?>
        <div class="hero-slide<?= $i === 0 ? ' active' : '' ?>">
          <div class="hero-cap">
            <span class="hero-badge">খাঁটি ও তাজা — প্রতিদিন</span>
            <h2><?= esc($s['t1']) ?><br><?= esc($s['t2']) ?></h2>
            <p><?= esc($s['p']) ?></p>
            <a class="btn" href="shop.php">Shop Now</a>
          </div>
          <div class="hero-img"><img src="<?= esc(img_url($s['image'])) ?>" alt="<?= esc($s['t1'] . ' ' . $s['t2']) ?>"></div>
        </div>
      <?php endforeach; ?>
      <button class="hero-arrow prev" aria-label="আগের">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
      </button>
      <button class="hero-arrow next" aria-label="পরের">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </button>
      <div class="hero-dots"><?php foreach ($slides as $i => $s): ?><button class="<?= $i === 0 ? 'active' : '' ?>" aria-label="স্লাইড <?= $i + 1 ?>"></button><?php endforeach; ?></div>
    </div>
  </div>

  <div class="trust-grid">
    <div class="trust-card">
      <span class="trust-ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg></span>
      <div><b>FAST DELIVERY</b><span>Free shipping over ৳1000</span></div>
    </div>
    <div class="trust-card">
      <span class="trust-ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1 1 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg></span>
      <div><b>AUTHORIZED PRODUCTS</b><span>Easy exchange within 30 days</span></div>
    </div>
    <div class="trust-card">
      <span class="trust-ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg></span>
      <div><b>CUSTOMER SUPPORT</b><span>9:00 AM – 11:00 PM</span></div>
    </div>
    <div class="trust-card">
      <span class="trust-ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></span>
      <div><b>FLEXIBLE PAYMENTS</b><span>bKash, Nagad, cards, COD</span></div>
    </div>
  </div>

  <div class="sec-head"><h2>All Products</h2><a class="view-all" href="shop.php">View All <?= $arrow_r ?></a></div>
  <div class="pgrid"><?php foreach ($featured as $p) echo product_card($p); ?></div>
  <div class="more-wrap"><a class="btn" href="shop.php">MORE PRODUCTS</a></div>

  <div class="sec-head"><h2>Sale Products</h2><a class="view-all" href="offers.php">View All <?= $arrow_r ?></a></div>
  <div class="pgrid"><?php foreach ($offers as $p) echo product_card($p); ?></div>
  <div class="more-wrap"><a class="btn" href="offers.php">MORE PRODUCTS</a></div>

  <div class="sec-head"><h2>Shop by Category</h2><a class="view-all" href="shop.php">View All <?= $arrow_r ?></a></div>
  <div class="cat-row">
    <?php foreach ($cats as $c) echo cat_tile($c, cat_count($c['slug'])); ?>
  </div>

  <div class="sec-head"><h2>কাস্টমাররা যা বললেন</h2></div>
  <div class="rev-grid">
    <?php foreach ($reviews as $r): ?>
      <div class="rev-card"><p>"<?= esc($r['text']) ?>"</p><b>— <?= esc($r['name']) ?></b></div>
    <?php endforeach; ?>
  </div>

  <div class="sec-head"><h2>নতুন ব্লগ পড়ুন</h2><a class="view-all" href="blogs.php">View All <?= $arrow_r ?></a></div>
  <div class="blog-grid">
    <?php foreach ($blogs as $b): ?>
      <article class="blog-card">
        <a class="bimg" href="blog.php?slug=<?= esc($b['slug']) ?>"><img src="<?= esc(img_url($b['image'])) ?>" alt="<?= esc($b['title']) ?>" loading="lazy"><span class="blog-pill">BLOGS</span></a>
        <div class="blog-body">
          <div class="blog-meta"><?= esc($b['date']) ?> • No Comments</div>
          <h3><a href="blog.php?slug=<?= esc($b['slug']) ?>"><?= esc($b['title']) ?></a></h3>
          <p class="muted"><?= esc($b['excerpt']) ?></p>
          <a class="read-more" href="blog.php?slug=<?= esc($b['slug']) ?>">READ MORE <?= $arrow_r ?></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <div class="newsletter">
    <h2>নিউজলেটার সাবস্ক্রাইব করুন</h2>
    <p class="muted">নতুন পণ্য ও অফারের খবর সবার আগে পান।</p>
    <form method="post" action="index.php">
      <input type="email" name="newsletter_email" placeholder="আপনার ইমেইল ঠিকানা" required>
      <button class="btn" type="submit">Subscribe</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
