<?php
// Loaded at the top of EVERY page: session, class autoloading, helpers.
declare(strict_types=1);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
date_default_timezone_set('Asia/Dhaka');

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (is_file($file)) require $file;
});
require_once __DIR__ . '/helpers.php';