<?php
require 'includes/bootstrap.php';
require_login();
$q = trim($_GET['q'] ?? ''); $page = current_page();
try { [$rows, $total] = Contact::paginate(uid(), $q, $page); }
catch (Throwable $e) { error_log($e->getMessage()); $rows = []; $total = 0; flash('danger', 'Something went wrong, try again.'); }
$title = 'Contacts'; require 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h2 class="mb-0">Contacts</h2><a href="contact-form.php" class="btn btn-primary">+ Add contact</a>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-sm-8 col-md-6"><input name="q" class="form-control" placeholder="Search name or phone" value="<?= e($q) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-primary">Search</button></div>
</form>
<div class="table-responsive"><table class="table align-middle">
  <thead><tr><th>Name</th><th>Type</th><th>Phone</th><th class="text-end">Net balance</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $c): ?>
    <tr id="row-<?= $c['contact_id'] ?>">
      <td><?= e($c['name']) ?></td><td><span class="badge text-bg-secondary"><?= e($c['contact_type']) ?></span></td>
      <td><?= e($c['phone']) ?></td>
      <td class="text-end <?= $c['net'] > 0 ? 'text-success' : ($c['net'] < 0 ? 'text-danger' : '') ?>">
        <?= $c['net'] > 0 ? 'They owe you ' : ($c['net'] < 0 ? 'You owe ' : '') ?><?= money(abs($c['net'])) ?></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-secondary" href="contact-form.php?id=<?= $c['contact_id'] ?>">Edit</a>
        <button class="btn btn-sm btn-outline-danger js-delete" data-url="api/contacts.php" data-id="<?= $c['contact_id'] ?>" data-row="row-<?= $c['contact_id'] ?>">Delete</button>
      </td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="5" class="text-center text-body-secondary py-4">No contacts found.</td></tr><?php endif; ?>
  </tbody></table></div>
<?= pagination($total, $page) ?>
<?php require 'includes/footer.php'; ?>