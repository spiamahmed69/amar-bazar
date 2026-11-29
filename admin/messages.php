<?php
$admin_title = 'Messages';
require_once __DIR__ . '/admin-head.php';
$msgs = admin_messages();
?>
<div class="admin-card">
  <h3 style="margin-bottom:10px">Contact Messages (<?= count($msgs) ?>)</h3>
  <?php if (!$msgs): ?><p class="empty-note">এখনো কোনো মেসেজ নেই।</p>
  <?php else: ?>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($msgs as $m): ?>
      <tr>
        <td><b><?= esc($m['name']) ?></b></td>
        <td><?= esc($m['email']) ?></td>
        <td><?= esc($m['subject'] ?? '—') ?></td>
        <td><?= esc($m['message']) ?></td>
        <td style="white-space:nowrap"><?= esc(substr($m['created_at'] ?? '', 0, 10)) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/admin-foot.php'; ?>
