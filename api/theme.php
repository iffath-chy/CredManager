<?php
require '../includes/bootstrap.php';
api_guard();
$theme = ($_POST['theme'] ?? '') === 'dark' ? 'dark' : 'light';
User::setTheme(uid(), $theme);
$_SESSION['theme'] = $theme;
json_out(['ok' => true, 'theme' => $theme]);