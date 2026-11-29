<?php
$page_title = 'Blogs';
require_once __DIR__ . '/includes/header.php';
$blogs = get_blogs();
lavender_banner('ব্লগ', 'খাবার, স্বাস্থ্য ও রান্না নিয়ে আমাদের লেখা');
?>
<div class="container">
  <div class="blog-grid">
    <?php foreach ($blogs as $b): ?>
      <article class="blog-card">
        <a class="bimg" href="blog.php?slug=<?= esc($b['slug']) ?>"><img src="<?= esc(img_url($b['image'])) ?>" alt="<?= esc($b['title']) ?>" loading="lazy"><span class="blog-pill">BLOGS</span></a>
        <div class="blog-body">
          <div class="blog-meta"><?= esc($b['date']) ?> • No Comments</div>
          <h3><a href="blog.php?slug=<?= esc($b['slug']) ?>"><?= esc($b['title']) ?></a></h3>
          <p class="muted"><?= esc($b['excerpt']) ?></p>
          <a class="read-more" href="blog.php?slug=<?= esc($b['slug']) ?>">READ MORE</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
