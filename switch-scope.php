<?php
// Switches between Personal and a Business. Everything else filters on $_SESSION['business_id'].
require 'includes/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $bid = (int)($_POST['business_id'] ?? 0);
    $_SESSION['business_id'] = ($bid > 0 && Business::owns(uid(), $bid)) ? $bid : null;
}
redirect('dashboard.php');