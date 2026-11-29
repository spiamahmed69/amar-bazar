<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) redirect('index.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = login_user(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
    if ($u && $u['role'] === 'admin') redirect('index.php');
    $err = 'ইমেইল বা পাসওয়ার্ড ভুল, অথবা অ্যাকাউন্টটি অ্যাডমিন নয়।';
}
?>
<!DOCTYPE html><html lang="bn"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — আমার বাজার</title>
<link rel="icon" type="image/png" href="../assets/img/favicon.png">
<link rel="apple-touch-icon" href="../assets/img/apple-touch-icon.png">
<meta name="theme-color" content="#673DE6">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css?v=3">
<link rel="stylesheet" href="../assets/css/admin.css?v=1"></head>
<body class="admin-login">
  <div class="login-card">
    <div class="login-logo">
      <img src="../assets/img/logo.webp" alt="আমার বাজার" style="height:48px;width:auto" onerror="this.style.display='none';this.nextElementSibling.hidden=false">
      <b hidden>আমার বাজার</b>
    </div>
    <h2>Admin Login</h2>
    <p class="login-sub">আমার বাজার অ্যাডমিন প্যানেলে স্বাগতম</p>
    <?php if ($err): ?><div class="alert err"><?= esc($err) ?></div><?php endif; ?>
    <form method="post" action="login.php">
      <div class="field"><label>Email</label><input type="email" name="email" required></div>
      <div class="field"><label>Password</label>
        <div class="pw-wrap"><input type="password" name="password" required>
        <button class="pw-toggle" type="button" aria-label="পাসওয়ার্ড দেখান"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
      </div>
      <button class="btn btn-grad" type="submit">Login</button>
    </form>
    <div class="demo-hint"><b>ডেমো অ্যাডমিন</b> — admin@amarbazar.local / change-me<br>প্রথম লগইনের পর পাসওয়ার্ড বদলে নিন।</div>
    <p class="text-center" style="margin-top:16px"><a href="../index.php" style="color:var(--adm-purple);font-weight:700"><svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg> Back to site</a></p>
  </div>
<script src="../assets/js/main.js?v=2"></script>
</body></html>
