<?php
require 'includes/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_check(); Notification::markAllRead(uid()); redirect('notifications.php'); }
Notification::generate(uid());
$page = current_page();
[$rows, $total] = Notification::paginate(uid(), $page);
$title = 'Alerts'; require 'includes/header.php';
?>
<div class="d-flex justify-content-between mb-3"><h2>Alerts</h2>
  <form method="post"><?= csrf_field() ?><button class="btn btn-outline-secondary">Mark all read</button></form></div>
<div class="list-group mb-3">
<?php foreach ($rows as $n): ?>
  <a class="list-group-item list-group-item-action <?= $n['is_read'] ? '' : 'fw-bold' ?>" href="debt-view.php?id=<?= (int)$n['debt_id'] ?>">
    <span class="badge text-bg-<?= $n['notification_type']==='overdue' ? 'danger' : 'warning' ?> me-2"><?= e($n['notification_type']) ?></span>
    <?= e($n['message']) ?> <small class="text-body-secondary float-end"><?= e($n['created_at']) ?></small></a>
<?php endforeach; if (!$rows): ?><div class="list-group-item text-body-secondary">Nothing to report.</div><?php endif; ?>
</div>
<?= pagination($total, $page) ?>
<?php require 'includes/footer.php'; ?>