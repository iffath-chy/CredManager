<?php
require 'includes/bootstrap.php';
if (is_logged_in()) redirect('dashboard.php');
if (!Google::configured()) { flash('danger', 'Google sign-in is not set up yet.'); redirect('login.php'); }
$_SESSION['oauth_state'] = bin2hex(random_bytes(16));   // random one-time value
header('Location: ' . Google::authUrl($_SESSION['oauth_state']));
exit;