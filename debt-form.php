<?php
require 'includes/bootstrap.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? Debt::find($id, uid()) : null;
if ($id && !$d) redirect('404.php');
$d = $d ?? ['contact_id'=>(int)($_GET['contact']??0),'debt_type'=>'lent','amount'=>'','description'=>'','reference_no'=>'','loan_date'=>date('Y-m-d'),'due_date'=>''];
$contacts = Contact::options(uid());
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = ['contact_id'=>(int)($_POST['contact_id']??0),'debt_type'=>$_POST['debt_type']??'','amount'=>trim($_POST['amount']??''),
          'description'=>trim($_POST['description']??''),'reference_no'=>trim($_POST['reference_no']??''),
          'loan_date'=>$_POST['loan_date']??'','due_date'=>$_POST['due_date']??''];
    if (!Contact::find($d['contact_id'], uid())) $errors[] = 'Choose a contact (add one first if the list is empty).';
    if (!in_array($d['debt_type'], ['lent','borrowed'], true)) $errors[] = 'Choose lent or borrowed.';
    if (!is_numeric($d['amount']) || (float)$d['amount'] <= 0) $errors[] = 'Amount must be more than 0.';
    if ($d['description'] === '') $errors[] = "Description can't be empty.";
    if (!valid_date($d['loan_date'])) $errors[] = 'Loan date is not valid.';
    if ($d['due_date'] !== '' && !valid_date($d['due_date'])) $errors[] = 'Due date is not valid.';
    if ($d['due_date'] !== '' && $d['due_date'] < $d['loan_date']) $errors[] = 'Due date cannot be before the loan date.';
    if ($id && is_numeric($d['amount'])) {
        $cur = Debt::find($id, uid());
        if ($cur && (float)$d['amount'] < (float)$cur['paid']) $errors[] = 'Amount cannot be less than what is already repaid (' . money($cur['paid']) . ').';
    }
    if (!$errors) {
        try { $new = Debt::save(uid(), $id ?: null, $d); flash('success', 'Debt saved.'); redirect('debt-view.php?id=' . $new); }
        catch (PDOException $e) { error_log($e->getMessage()); $errors[] = 'Something went wrong, try again.'; }
    }
}
$title = $id ? 'Edit debt' : 'Add debt'; require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-8 col-lg-6">
<h2 class="mb-3"><?= e($title) ?></h2>
<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<?php if (!$contacts): ?><div class="alert alert-info">You have no contacts yet. <a href="contact-form.php">Add one first.</a></div><?php endif; ?>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Contact</label><select name="contact_id" class="form-select" required>
    <option value="">Choose…</option>
    <?php foreach ($contacts as $c): ?><option value="<?= $c['contact_id'] ?>" <?= (int)$d['contact_id']===(int)$c['contact_id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
  <div class="mb-3"><label class="form-label">Type</label><select name="debt_type" class="form-select">
    <option value="lent" <?= $d['debt_type']==='lent'?'selected':'' ?>>Lent (they owe me)</option>
    <option value="borrowed" <?= $d['debt_type']==='borrowed'?'selected':'' ?>>Borrowed (I owe them)</option></select></div>
  <div class="mb-3"><label class="form-label">Amount (৳)</label><input name="amount" type="number" step="0.01" min="0.01" class="form-control" value="<?= e((string)$d['amount']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Description</label><input name="description" maxlength="255" class="form-control" value="<?= e($d['description']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Reference no. (optional)</label><input name="reference_no" class="form-control" value="<?= e($d['reference_no']) ?>"></div>
  <div class="row"><div class="col-6 mb-3"><label class="form-label">Loan date</label><input type="date" name="loan_date" class="form-control" value="<?= e($d['loan_date']) ?>" required></div>
  <div class="col-6 mb-3"><label class="form-label">Due date</label><input type="date" name="due_date" class="form-control" value="<?= e((string)$d['due_date']) ?>"></div></div>
  <button class="btn btn-primary">Save</button> <a href="debts.php" class="btn btn-link">Cancel</a>
</form></div></div>
<?php require 'includes/footer.php'; ?>