<?php
$theme = $_SESSION['theme'] ?? 'dark';
$unread = 0;
if (is_logged_in()) {
    $s = Database::get()->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
    $s->execute([uid()]);
    $unread = (int)$s->fetchColumn();
}
$cur = basename($_SERVER['SCRIPT_NAME']);
$on = fn(array $files): string => in_array($cur, $files, true) ? ' active' : '';
$nav = [
    ['dashboard.php',     'bi-house-door', 'Home',     ['dashboard.php']],
    ['debts.php',         'bi-cash-coin',  'Debts',    ['debts.php', 'debt-form.php', 'debt-view.php']],
    ['contacts.php',      'bi-people',     'Contacts', ['contacts.php', 'contact-form.php']],
    ['assistant.php',     'bi-stars',      'Assistant', ['assistant.php']],
    ['notifications.php', 'bi-bell',       'Alerts',   ['notifications.php']],
];
$scopeForm = function (): void { ?>
  <form method="post" action="<?= BASE_URL ?>/switch-scope.php" class="scope-form">
    <?= csrf_field() ?>
    <select name="business_id" class="form-select form-select-sm" aria-label="Workspace" onchange="this.form.submit()">
      <option value="0">Personal</option>
      <?php foreach (Business::forUser(uid()) as $b): ?>
        <option value="<?= $b['business_id'] ?>" <?= ((int)($_SESSION['business_id'] ?? 0) === (int)$b['business_id']) ? 'selected' : '' ?>>
          <?= e($b['business_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
<?php };
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="<?= e($theme) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf" content="<?= csrf_token() ?>">
  <title><?= e($title ?? 'CredManager') ?> | CredManager</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= is_logged_in() ? 'app' : 'public' ?>">

<?php if (is_logged_in()): ?>
<!-- ===== desktop sidebar ===== -->
<aside class="sidebar">
  <a class="brand" href="<?= BASE_URL ?>/dashboard.php"><span class="brand-logo"><i class="bi bi-wallet2"></i></span> CredManager</a>
  <?php foreach ($nav as [$href, $icon, $label, $files]): ?>
    <a class="side-link<?= $on($files) ?>" href="<?= BASE_URL ?>/<?= $href ?>">
      <i class="bi <?= $icon ?>"></i> <?= $label ?>
      <?php if ($label === 'Alerts' && $unread): ?><span class="badge text-bg-danger"><?= $unread ?></span><?php endif; ?>
    </a>
  <?php endforeach; ?>
  <?php if (is_admin()): ?>
    <a class="side-link<?= $on(['admin.php']) ?>" href="<?= BASE_URL ?>/admin.php"><i class="bi bi-shield-lock"></i> Admin</a>
  <?php endif; ?>
  <div class="sidebar-foot">
    <?php $scopeForm(); ?>
    <a class="side-link<?= $on(['profile.php']) ?>" href="<?= BASE_URL ?>/profile.php"><i class="bi bi-person-circle"></i> <?= e($_SESSION['name'] ?? 'Profile') ?></a>
    <div class="d-flex justify-content-between px-2">
      <button type="button" class="icon-btn js-theme" title="Switch light/dark"><i class="bi bi-circle-half"></i></button>
      <a class="icon-btn" href="<?= BASE_URL ?>/logout.php" title="Log out"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </div>
</aside>

<div class="content">
  <!-- ===== phone top bar ===== -->
  <header class="topbar">
    <a class="brand" href="<?= BASE_URL ?>/dashboard.php"><span class="brand-logo"><i class="bi bi-wallet2"></i></span> CredManager</a>
    <div class="d-flex align-items-center gap-2">
      <?php $scopeForm(); ?>
      <button type="button" class="icon-btn js-theme" title="Switch light/dark"><i class="bi bi-circle-half"></i></button>
      <a class="icon-btn" href="<?= BASE_URL ?>/logout.php" title="Log out"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </header>
  <main class="page">

<?php else: ?>
<header class="pubbar">
  <a class="brand" href="<?= BASE_URL ?>/"><span class="brand-logo"><i class="bi bi-wallet2"></i></span> CredManager</a>
  <div class="d-flex align-items-center gap-2">
    <button type="button" class="icon-btn js-theme" title="Switch light/dark"><i class="bi bi-circle-half"></i></button>
    <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/login.php">Log in</a>
    <a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>/signup.php">Sign up</a>
  </div>
</header>
<main class="page">
<?php endif; ?>

<?php foreach (flashes() as [$type, $msg]): ?>
  <div class="alert alert-<?= e($type) ?> alert-dismissible fade show"><?= e($msg) ?>
    <button class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endforeach; ?>