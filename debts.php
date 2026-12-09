<?php
require 'includes/bootstrap.php';
require_login();
$f = ['q'=>trim($_GET['q']??''),'type'=>$_GET['type']??'','status'=>$_GET['status']??'','from'=>$_GET['from']??'','to'=>$_GET['to']??''];
$page = current_page();
try { [$rows, $total] = Debt::paginate(uid(), $f, $page); }
catch (Throwable $e) { error_log($e->getMessage()); $rows = []; $total = 0; flash('danger', 'Something went wrong, try again.'); }
$title = 'Debts'; require 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h2 class="mb-0">Debts</h2>
  <div class="d-flex gap-2"><a href="export.php" class="btn btn-outline-secondary">Export CSV</a><a href="debt-form.php" class="btn btn-primary">+ Add debt</a></div>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-3"><input name="q" class="form-control" placeholder="Contact or description" value="<?= e($f['q']) ?>"></div>
  <div class="col-6 col-md-2"><select name="type" class="form-select"><option value="">All types</option>
    <option value="lent" <?= $f['type']==='lent'?'selected':'' ?>>Lent</option><option value="borrowed" <?= $f['type']==='borrowed'?'selected':'' ?>>Borrowed</option></select></div>
  <div class="col-6 col-md-2"><select name="status" class="form-select"><option value="">All status</option>
    <?php foreach (['active','overdue','completed'] as $s): ?><option <?= $f['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  <div class="col-6 col-md-2"><input type="date" name="from" class="form-control" value="<?= e($f['from']) ?>"></div>
  <div class="col-6 col-md-2"><input type="date" name="to" class="form-control" value="<?= e($f['to']) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="table-responsive"><table class="table align-middle">
  <thead><tr><th>Contact</th><th>Description</th><th>Type</th><th class="text-end">Amount</th><th class="text-end">Outstanding</th><th>Due</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $d):
    $overdue = $d['status'] === 'active' && $d['due_date'] && $d['due_date'] < date('Y-m-d'); ?>
    <tr id="row-<?= $d['debt_id'] ?>">
      <td><a href="debt-view.php?id=<?= $d['debt_id'] ?>"><?= e($d['contact_name']) ?></a></td>
      <td><?= e($d['description']) ?></td>
      <td><span class="badge text-bg-<?= $d['debt_type']==='lent'?'success':'danger' ?>"><?= e($d['debt_type']) ?></span></td>
      <td class="text-end"><?= money($d['amount']) ?></td><td class="text-end"><?= money($d['outstanding']) ?></td>
      <td><?= e($d['due_date'] ?? '—') ?></td>
      <td><?= $d['status']==='completed' ? '<span class="badge text-bg-secondary">completed</span>' : ($overdue ? '<span class="badge text-bg-warning">overdue</span>' : '<span class="badge text-bg-primary">active</span>') ?></td>
      <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="debt-form.php?id=<?= $d['debt_id'] ?>">Edit</a>
        <button class="btn btn-sm btn-outline-danger js-delete" data-url="api/debts.php" data-id="<?= $d['debt_id'] ?>" data-row="row-<?= $d['debt_id'] ?>">Delete</button></td>
    </tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="8" class="text-center text-body-secondary py-4">No debts match.</td></tr><?php endif; ?>
  </tbody></table></div>
<?= pagination($total, $page) ?>
<?php require 'includes/footer.php'; ?>