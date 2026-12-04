<?php
$theme = $_SESSION['theme'] ?? 'light';
$unread = 0;
if (is_logged_in()) {
    $s = Database::get()->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
    $s->execute([uid()]);
    $unread = (int)$s->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="<?= e($theme) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf" content="<?= csrf_token() ?>">
  <title><?= e($title ?? 'CredManager') ?> | CredManager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">CredManager</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
      <?php if (is_logged_in()): ?>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/debts.php">Debts</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contacts.php">Contacts</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/notifications.php">Alerts
          <?php if ($unread): ?><span class="badge text-bg-danger"><?= $unread ?></span><?php endif; ?></a></li>
        <?php if (is_admin()): ?><li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin.php">Admin</a></li><?php endif; ?>
      <?php endif; ?>
      </ul>
      <div class="d-flex gap-2 align-items-center">
        <button id="themeToggle" class="btn btn-sm btn-outline-secondary" type="button">🌓</button>
        <?php if (is_logged_in()): ?>
          <form method="post" action="<?= BASE_URL ?>/switch-scope.php" class="d-flex gap-1">
            <?= csrf_field() ?>
            <select name="business_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="0">Personal</option>
              <?php foreach (Business::forUser(uid()) as $b): ?>
                <option value="<?= $b['business_id'] ?>" <?= ((int)($_SESSION['business_id'] ?? 0) === (int)$b['business_id']) ? 'selected' : '' ?>>
                  <?= e($b['business_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
          <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/profile.php"><?= e($_SESSION['name'] ?? 'Profile') ?></a>
          <a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/login.php">Login</a>
          <a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>/signup.php">Sign up</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php foreach (flashes() as [$type, $msg]): ?>
  <div class="alert alert-<?= e($type) ?> alert-dismissible fade show"><?= e($msg) ?>
    <button class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endforeach; ?>