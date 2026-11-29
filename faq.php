<?php
$page_title = 'FAQ — প্রায়শই জিজ্ঞাসিত প্রশ্ন';
require_once __DIR__ . '/includes/header.php';
$faqs = get_faqs();
lavender_banner('প্রায়শই জিজ্ঞাসিত প্রশ্ন', 'অর্ডার, ডেলিভারি ও পেমেন্ট নিয়ে সাধারণ প্রশ্নের উত্তর');
?>
<div class="container" style="max-width:820px">
  <div style="margin-top:16px">
    <?php $qi = 0; foreach ($faqs as $f): $qi++; ?>
      <div class="faq-item">
        <button class="faq-q" type="button"><span style="text-align:left"><span class="faq-num"><?= $qi ?>.</span> <?= esc($f['q']) ?></span> <span>+</span></button>
        <div class="faq-a"><ul><li><b>উত্তর:</b> <?= esc($f['a']) ?></li></ul></div>
      </div>
    <?php endforeach; ?>
  </div>
  <p class="muted text-center" style="margin-top:18px">আরও প্রশ্ন থাকলে <a href="contact.php" style="color:var(--green);font-weight:700">যোগাযোগ করুন</a> — ফোন <?= esc(SITE_PHONE) ?></p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
