<?php
require 'includes/bootstrap.php';
require_admin();
$db = Database::get();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // only admins can delete users
    csrf_check();
    $del = (int)($_POST['user_id'] ?? 0);
    if ($del === uid()) flash('danger', "You can't delete your own account here.");
    else { $db->prepare("DELETE FROM users WHERE user_id=? AND role <> 'admin'")->execute([$del]); flash('success', 'User deleted.'); }
    redirect('admin.php');
}
$stats = [
  'Users' => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
  'Debts' => $db->query("SELECT COUNT(*) FROM debts")->fetchColumn(),
  'Debts this week' => $db->query("SELECT COUNT(*) FROM debts WHERE created_at >= NOW() - INTERVAL 7 DAY")->fetchColumn(),
  'Repayments' => $db->query("SELECT COUNT(*) FROM repayments WHERE status='valid'")->fetchColumn(),
];
$page = current_page(); $total = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$users = $db->query("SELECT user_id, full_name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT " . PER_PAGE . " OFFSET " . (($page - 1) * PER_PAGE))->fetchAll();
$title = 'Admin'; require 'includes/header.php';
?>
<h2 class="mb-3">Admin dashboard</h2>
<div class="row g-3 mb-4"><?php foreach ($stats as $k => $v): ?>
  <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="small text-body-secondary"><?= e($k) ?></div><div class="fs-3"><?= (int)$v ?></div></div></div></div><?php endforeach; ?></div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th></th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['created_at']) ?></td>
  <td><?php if ($u['role'] !== 'admin'): ?><form method="post" onsubmit="return confirm('Delete this user and all their data?')"><?= csrf_field() ?>
    <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<?= pagination($total, $page) ?>
<?php require 'includes/footer.php'; ?>