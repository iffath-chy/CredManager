<?php
// Loaded at the top of EVERY page: session, class autoloading, helpers.
declare(strict_types=1);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
date_default_timezone_set('Asia/Dhaka');

// Last-resort handler: any uncaught error shows a friendly page, details go to the log only.
set_exception_handler(function (Throwable $e): void {
    error_log($e->getMessage());
    http_response_code(500);
    exit('<div style="font-family:sans-serif;text-align:center;margin-top:20vh"><h1>Something went wrong, try again.</h1><p><a href="/CredManager/">Back home</a></p></div>');
});

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (is_file($file)) require $file;
});
require_once __DIR__ . '/helpers.php';