<?php
require 'includes/bootstrap.php';
if (is_logged_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? '')); $pass = $_POST['password'] ?? '';
    if ($email === '' || $pass === '') {
        $error = "Email and password can't be empty.";
    } else {
        try {
            $r = User::authenticate($email, $pass);
            if ($r['user']) {
                session_regenerate_id(true);           // stops session fixation
                $u = $r['user'];
                $_SESSION['user_id'] = (int)$u['user_id'];
                $_SESSION['name'] = $u['full_name'];
                $_SESSION['role'] = $u['role'];
                $_SESSION['theme'] = $u['theme'];
                $_SESSION['business_id'] = null;
                redirect('dashboard.php');
            }
            $error = $r['error'];
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Something went wrong, try again.';
        }
    }
}
$title = 'Login'; require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-4">
  <h2 class="mb-3">Login</h2>
    <?php if (Google::configured()): ?>
    <a href="google-login.php" class="btn btn-google w-100 mb-3"><i class="bi bi-google me-2"></i>Continue with Google</a>
    <div class="divider"><span>or</span></div>
  <?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-primary w-100">Login</button>
  </form>
  <p class="mt-3 text-center">No account? <a href="signup.php">Sign up</a></p>
</div></div>
<?php require 'includes/footer.php'; ?>