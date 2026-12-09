<?php
require 'includes/bootstrap.php';
if (is_logged_in()) redirect('dashboard.php');
$errors = []; $old = ['name' => '', 'email' => '', 'type' => 'personal'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = ['name' => trim($_POST['name'] ?? ''), 'email' => strtolower(trim($_POST['email'] ?? '')), 'type' => $_POST['type'] ?? 'personal'];
    $pass = $_POST['password'] ?? ''; $conf = $_POST['confirm'] ?? '';
    if ($old['name'] === '') $errors[] = "Name can't be empty.";
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (strlen($pass) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($pass !== $conf) $errors[] = 'Passwords do not match.';
    if (!in_array($old['type'], ['personal', 'business'], true)) $errors[] = 'Invalid account type.';
    if (!$errors) {
        try {
            if (User::findByEmail($old['email'])) {
                $errors[] = 'That email is already registered.';
            } else {
                User::create($old['name'], $old['email'], $pass, $old['type']);
                flash('success', 'Account created. Please log in.');
                redirect('login.php');
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = 'Something went wrong, try again.';
        }
    }
}
$title = 'Sign up'; require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
  <h2 class="mb-3">Create account</h2>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" class="needs-check" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Full name</label><input name="name" class="form-control" value="<?= e($old['name']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Account type</label>
      <select name="type" class="form-select">
        <option value="personal" <?= $old['type']==='personal'?'selected':'' ?>>Personal</option>
        <option value="business" <?= $old['type']==='business'?'selected':'' ?>>Business / shop</option>
      </select></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="8" required></div>
    <div class="mb-3"><label class="form-label">Confirm password</label><input type="password" name="confirm" class="form-control" required></div>
    <button class="btn btn-primary w-100">Sign up</button>
  </form>
</div></div>
<?php require 'includes/footer.php'; ?>