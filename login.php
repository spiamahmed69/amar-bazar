<?php
$page_title = 'Login';
require_once __DIR__ . '/includes/header.php';
if (current_user()) redirect('my-account.php');
$err = '';
$redirect = $_GET['redirect'] ?? 'my-account.php';
if (!preg_match('#^[a-z0-9/_.-]+\.php$#i', $redirect)) $redirect = 'my-account.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = login_user(trim($_POST['login'] ?? ''), $_POST['password'] ?? '');
    if ($u) redirect($redirect);
    $err = 'ফোন নম্বর/ইমেইল বা পাসওয়ার্ড ভুল।';
}
page_head('অ্যাকাউন্ট', 'লগইন করুন অথবা নতুন অ্যাকাউন্ট তৈরি করুন');
?>
<div class="container">
  <div class="auth-wrap">
    <div class="form-card">
      <h3 style="margin-bottom:12px">Login</h3>
      <?php if ($err): ?><div class="alert err"><?= esc($err) ?></div><?php endif; ?>
      <form method="post" action="login.php?redirect=<?= urlencode($redirect) ?>">
        <div class="field"><label>Phone Number *</label><input type="text" name="login" inputmode="tel" autocomplete="username" placeholder="01712345678 অথবা ইমেইল" value="<?= old('login') ?>" required></div>
        <div class="field"><label>Password *</label>
          <div class="pw-wrap">
            <input type="password" name="password" id="loginPw" placeholder="Enter your password" autocomplete="current-password" required>
            <button type="button" class="pw-toggle" aria-label="পাসওয়ার্ড দেখান">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>
        <label style="display:flex;gap:8px;align-items:center;margin-bottom:12px"><input type="checkbox" name="remember" style="width:auto"> Remember me</label>
        <button class="btn btn-block" type="submit">LOG IN</button>
        <p style="margin-top:10px"><a href="#" style="color:var(--primary)">Lost your password?</a></p>
      </form>
      <div class="alert info" style="margin-top:14px">ডেমো লগইন — ফোন 01712345678 / demo123 অথবা demo@amarbazar.local / demo123<br>অ্যাডমিন — admin@amarbazar.local / change-me (প্রথম লগইনের পর বদলে নিন)</div>
    </div>
    <div class="form-card">
      <h3 style="margin-bottom:12px">Register</h3>
      <p class="muted">অ্যাকাউন্ট নেই? রেজিস্টার করুন — অর্ডার ট্র্যাক ও দ্রুত চেকআউট করতে পারবেন।</p>
      <a class="btn btn-outline btn-block" href="register.php" style="margin-top:12px;color:var(--primary);border-color:var(--primary)">CREATE NEW ACCOUNT</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
