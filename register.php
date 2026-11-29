<?php
$page_title = 'Register';
require_once __DIR__ . '/includes/header.php';
if (current_user()) redirect('my-account.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $pass = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^01[3-9]\d{8}$/', $phone) || strlen($pass) < 6) {
        $err = 'সব তথ্য সঠিকভাবে দিন — ফোন 01XXXXXXXXX, পাসওয়ার্ড কমপক্ষে ৬ অক্ষর।';
    } elseif (empty($_POST['terms'])) {
        $err = 'অ্যাকাউন্ট তৈরি করতে Terms and Conditions-এ সম্মতি দিন।';
    } elseif (find_user_by_email($email)) {
        $err = 'এই ইমেইলে ইতিমধ্যে অ্যাকাউন্ট আছে — লগইন করুন।';
    } else {
        create_user($name, $email, $phone, $pass);
        login_user($email, $pass);
        flash('ok', 'অ্যাকাউন্ট তৈরি হয়েছে — স্বাগতম!');
        redirect('my-account.php');
    }
}
page_head('অ্যাকাউন্ট তৈরি করুন', 'এক মিনিটেই রেজিস্টার করুন');
?>
<div class="container">
  <div class="form-card" style="max-width:520px;margin:16px auto">
    <h3 style="margin-bottom:4px">Create Your Account</h3>
    <p class="muted" style="margin-bottom:14px">এক মিনিটেই রেজিস্টার করুন — অর্ডার ট্র্যাক ও দ্রুত চেকআউট করতে পারবেন।</p>
    <?php if ($err): ?><div class="alert err"><?= esc($err) ?></div><?php endif; ?>
    <form method="post" action="register.php">
      <div class="field"><label>Full Name *</label><input name="name" value="<?= old('name') ?>" required></div>
      <div class="field"><label>Phone Number *</label><input name="phone" placeholder="01XXXXXXXXX" value="<?= old('phone') ?>" required></div>
      <div class="field"><label>Email *</label><input type="email" name="email" value="<?= old('email') ?>" required></div>
      <div class="field"><label>Password *</label>
        <div class="pw-wrap">
          <input type="password" name="password" required>
          <button type="button" class="pw-toggle" aria-label="পাসওয়ার্ড দেখান">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>
      <label style="display:flex;gap:8px;align-items:flex-start;margin-bottom:14px;font-size:14px"><input type="checkbox" name="terms" value="1" style="width:auto;margin-top:3px"> <span>I agree to the <a href="terms-conditions.php" style="color:var(--primary);font-weight:700">Terms and Conditions</a></span></label>
      <button class="btn btn-block" type="submit">CREATE ACCOUNT</button>
      <p style="margin-top:10px">Already have an account? <a href="login.php" style="color:var(--primary);font-weight:700">Login Here</a></p>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
