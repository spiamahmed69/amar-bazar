<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$b = $slug ? get_blog($slug) : null;
if (!$b) { $page_title = 'Blog Not Found'; require_once __DIR__ . '/includes/header.php'; http_response_code(404); page_head('ব্লগটি পাওয়া যায়নি'); echo '<div class="container"><p><a class="btn" href="blogs.php">সব ব্লগ দেখুন</a></p></div>'; require_once __DIR__ . '/includes/footer.php'; exit; }
$page_title = $b['title'];
require_once __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $n = trim($_POST['cname'] ?? ''); $e = trim($_POST['cemail'] ?? ''); $c = trim($_POST['comment'] ?? '');
    if ($n === '' || !filter_var($e, FILTER_VALIDATE_EMAIL) || $c === '') flash('err', 'নাম, সঠিক ইমেইল ও মন্তব্য দিন।');
    else { save_comment((int)$b['id'], $n, $e, trim($_POST['website'] ?? ''), $c); flash('ok', 'ধন্যবাদ! আপনার মন্তব্য জমা হয়েছে।'); }
    redirect('blog.php?slug=' . urlencode($slug));
}
?>
<div class="container">
  <article class="article">
    <div class="page-head">
      <div class="crumbs"><a href="index.php">Home</a> / <a href="blogs.php">Blogs</a></div>
      <h1><?= esc($b['title']) ?></h1>
      <p class="blog-meta">আমার বাজার • <?= esc($b['date']) ?> • No Comments</p>
    </div>
    <div class="hero-img"><img src="<?= esc(img_url($b['image'])) ?>" alt="<?= esc($b['title']) ?>"></div>
    <?php foreach ($b['body'] as $para): ?><p><?= esc($para) ?></p><?php endforeach; ?>
    <div class="form-card" style="margin-top:26px">
      <h3 style="margin-bottom:12px">Leave a Reply</h3>
      <form method="post" action="blog.php?slug=<?= esc($slug) ?>">
        <div class="field"><label>Comment *</label><textarea name="comment" rows="4" required></textarea></div>
        <div class="form-grid two">
          <div class="field"><label>Name *</label><input name="cname" required></div>
          <div class="field"><label>Email *</label><input type="email" name="cemail" required></div>
        </div>
        <div class="field"><label>Website</label><input name="website" placeholder="https:// (optional)"></div>
        <button class="btn" type="submit">Post Comment</button>
      </form>
    </div>
  </article>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
