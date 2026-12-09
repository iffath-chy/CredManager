<?php
require 'includes/bootstrap.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$c = $id ? Contact::find($id, uid()) : null;
if ($id && !$c) redirect('404.php');
$c = $c ?? ['name'=>'','contact_type'=>'individual','phone'=>'','email'=>'','address'=>'','notes'=>''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $c = ['name'=>trim($_POST['name']??''),'contact_type'=>$_POST['contact_type']??'individual','phone'=>trim($_POST['phone']??''),
          'email'=>trim($_POST['email']??''),'address'=>trim($_POST['address']??''),'notes'=>trim($_POST['notes']??'')];
    if ($c['name'] === '') $errors[] = "Name can't be empty.";
    if (!in_array($c['contact_type'], ['individual','customer','supplier','other'], true)) $errors[] = 'Invalid type.';
    if ($c['email'] !== '' && !filter_var($c['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid.';
    if ($c['phone'] !== '' && !preg_match('/^[0-9+\- ]{6,20}$/', $c['phone'])) $errors[] = 'Phone may only have digits, +, - and spaces.';
    if (!$errors) {
        try { Contact::save(uid(), $id ?: null, $c); flash('success', 'Contact saved.'); redirect('contacts.php'); }
        catch (PDOException $e) { error_log($e->getMessage()); $errors[] = 'Something went wrong, try again.'; }
    }
}
$title = $id ? 'Edit contact' : 'Add contact'; require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-8 col-lg-6">
<h2 class="mb-3"><?= e($title) ?></h2>
<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" value="<?= e($c['name']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Type</label><select name="contact_type" class="form-select">
    <?php foreach (['individual','customer','supplier','other'] as $t): ?><option <?= $c['contact_type']===$t?'selected':'' ?>><?= $t ?></option><?php endforeach; ?></select></div>
  <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?= e($c['phone']) ?>"></div>
  <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($c['email']) ?>"></div></div>
  <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?= e($c['address']) ?></textarea></div>
  <div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"><?= e($c['notes']) ?></textarea></div>
  <button class="btn btn-primary">Save</button> <a href="contacts.php" class="btn btn-link">Cancel</a>
</form></div></div>
<?php require 'includes/footer.php'; ?>