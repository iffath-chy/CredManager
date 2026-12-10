<?php
require 'includes/bootstrap.php';
require_login();
$user = User::find(uid());
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'info') {
            $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $type = $_POST['type'] ?? 'personal';
            if ($name === '') $errors[] = "Name can't be empty.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
            if (!in_array($type, ['personal','business'], true)) $errors[] = 'Invalid account type.';
            $other = User::findByEmail($email);
            if ($other && (int)$other['user_id'] !== uid()) $errors[] = 'That email is used by another account.';
            if (!$errors) { User::updateProfile(uid(), $name, $email, $type); $_SESSION['name'] = $name; flash('success', 'Profile updated.'); redirect('profile.php'); }
        } elseif ($action === 'password') {
            $new = $_POST['new'] ?? '';
            if (strlen($new) < 8) $errors[] = 'New password must be at least 8 characters.';
            elseif ($new !== ($_POST['confirm'] ?? '')) $errors[] = 'New passwords do not match.';
            elseif (!User::changePassword(uid(), $_POST['current'] ?? '', $new)) $errors[] = 'Current password is wrong.';
            else { flash('success', 'Password changed.'); redirect('profile.php'); }
        } elseif ($action === 'business') {
            $bn = trim($_POST['business_name'] ?? '');
            if ($bn === '') $errors[] = "Business name can't be empty.";
            else { Business::create(uid(), $bn, trim($_POST['phone'] ?? '')); flash('success', 'Business added. Switch to it from the top bar.'); redirect('profile.php'); }
        }
    } catch (Throwable $e) { error_log($e->getMessage()); $errors[] = 'Something went wrong, try again.'; }
}
$title = 'Profile'; require 'includes/header.php';
?>
<h2 class="mb-3">Profile</h2>
<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<div class="row g-4">
  <div class="col-lg-4"><div class="card"><div class="card-header">Your info</div><div class="card-body">
    <form method="post" novalidate><?= csrf_field() ?><input type="hidden" name="action" value="info">
      <div class="mb-2"><label class="form-label">Name</label><input name="name" class="form-control" value="<?= e($user['full_name']) ?>" required></div>
      <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Account type</label><select name="type" class="form-select">
        <option value="personal" <?= $user['account_type']==='personal'?'selected':'' ?>>Personal</option><option value="business" <?= $user['account_type']==='business'?'selected':'' ?>>Business</option></select></div>
      <button class="btn btn-primary">Save</button></form></div></div></div>
<?php if (!empty($user['password'])): ?>
  <div class="col-lg-4"><div class="card"><div class="card-header">Change password</div><div class="card-body">
    <form method="post" novalidate><?= csrf_field() ?><input type="hidden" name="action" value="password">
      <div class="mb-2"><input type="password" name="current" class="form-control" placeholder="Current password" required></div>
      <div class="mb-2"><input type="password" name="new" class="form-control" placeholder="New password (8+ chars)" minlength="8" required></div>
      <div class="mb-3"><input type="password" name="confirm" class="form-control" placeholder="Confirm new password" required></div>
      <button class="btn btn-primary">Change</button></form></div></div></div>
<?php else: ?>
  <div class="col-lg-4"><div class="card"><div class="card-header">Password</div>
    <div class="card-body text-body-secondary">You sign in with Google, so there is no password to change.</div></div></div>
<?php endif; ?>
  <div class="col-lg-4"><div class="card"><div class="card-header">Businesses</div><div class="card-body">
    <ul class="small"><?php foreach (Business::forUser(uid()) as $b): ?><li><?= e($b['business_name']) ?></li><?php endforeach; ?></ul>
    <form method="post" novalidate><?= csrf_field() ?><input type="hidden" name="action" value="business">
      <div class="mb-2"><input name="business_name" class="form-control" placeholder="Business name" required></div>
      <div class="mb-3"><input name="phone" class="form-control" placeholder="Phone (optional)"></div>
      <button class="btn btn-outline-primary">Add business</button></form></div></div></div>
</div>