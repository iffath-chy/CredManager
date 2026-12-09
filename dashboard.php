<?php
require 'includes/bootstrap.php';
require_login();
$title = 'Dashboard'; require 'includes/header.php';
?>
<h2>Dashboard</h2>
<p>Hello, <?= e($_SESSION['name']) ?>! The real dashboard comes in a later step.</p>
<?php require 'includes/footer.php'; ?>