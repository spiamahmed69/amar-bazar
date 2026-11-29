<?php
$page_title = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name'] ?? ''); $e = trim($_POST['email'] ?? ''); $s = trim($_POST['subject'] ?? ''); $m = trim($_POST['message'] ?? '');
    if ($n === '' || !filter_var($e, FILTER_VALIDATE_EMAIL) || $m === '') flash('err', 'নাম, সঠিক ইমেইল ও মেসেজ দিন।');
    else { save_message($n, $e, $s, $m); flash('ok', 'ধন্যবাদ! আপনার মেসেজ পৌঁছেছে — শীঘ্রই যোগাযোগ করবো।'); }
    redirect('contact.php');
}
grey_banner('Contact Us', 'যেকোনো প্রশ্ন বা সাহায্যের জন্য আমাদের জানান');
?>
<div class="container">
  <div class="info-cards">
    <div class="info-card">
      <span class="ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>
      <div><b>Office Address</b><p class="muted"><?= esc(SITE_ADDRESS) ?></p></div>
    </div>
    <div class="info-card">
      <span class="ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg></span>
      <div><b>Phone &amp; Mobile</b><p class="muted"><?= esc(SITE_PHONE) ?><br><?= esc(SITE_PHONE_HOURS) ?></p></div>
    </div>
    <div class="info-card">
      <span class="ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></span>
      <div><b>Email</b><p class="muted"><?= esc(SITE_EMAIL) ?></p></div>
    </div>
    <div class="info-card">
      <span class="ic"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
      <div><b>Support Hours</b><p class="muted">সকাল ৯টা – রাত ১১টা<br>সপ্তাহে ৭ দিন</p></div>
    </div>
  </div>

  <h2 style="margin:8px 0 4px">Official Chat &amp; Support</h2>
  <p class="muted">দ্রুত উত্তরের জন্য WhatsApp-এ মেসেজ করুন, অথবা নিচের ফর্মটি পূরণ করুন — আমাদের সাপোর্ট টিম ২৪ ঘণ্টার মধ্যে উত্তর দেবে।</p>
  <p style="margin:12px 0">
    <a class="btn wa-btn" style="max-width:340px" href="https://wa.me/8809612345678" target="_blank" rel="noopener">
      <svg class="ic-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
      WhatsApp-এ চ্যাট করুন
    </a>
  </p>

  <h2 style="margin:8px 0 4px">Our Office Hours</h2>
  <div class="hours-grid">
    <div><span>Saturday</span><b>10:00 – 20:00</b></div>
    <div><span>Sunday</span><b>10:00 – 20:00</b></div>
    <div><span>Monday</span><b>10:00 – 20:00</b></div>
    <div><span>Tuesday</span><b>10:00 – 20:00</b></div>
    <div><span>Wednesday</span><b>10:00 – 20:00</b></div>
    <div><span>Thursday</span><b>10:00 – 20:00</b></div>
    <div class="fri"><span>Friday</span><b>Will be closed</b></div>
  </div>

  <div class="form-card" style="max-width:640px;margin:20px auto">
    <h3 style="margin-bottom:12px">Get In Touch</h3>
    <form method="post" action="contact.php">
      <div class="form-grid two">
        <div class="field"><label>Name *</label><input name="name" required></div>
        <div class="field"><label>Email *</label><input type="email" name="email" required></div>
      </div>
      <div class="field"><label>Subject</label><input name="subject"></div>
      <div class="field"><label>Message *</label><textarea name="message" rows="5" required></textarea></div>
      <button class="btn" type="submit">Send Message</button>
    </form>
  </div>

  <div class="map-wrap">
    <iframe title="আমার বাজার — ঢাকা, বাংলাদেশ" src="https://www.google.com/maps?q=Dhaka,Bangladesh&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
