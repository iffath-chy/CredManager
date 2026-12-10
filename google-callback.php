<?php
require 'includes/bootstrap.php';
$fail = function (string $msg): never { flash('danger', $msg); redirect('login.php'); };

$state = $_SESSION['oauth_state'] ?? '';
unset($_SESSION['oauth_state']);                          // each state works once only
if (isset($_GET['error'])) $fail('Google sign-in was cancelled.');
if ($state === '' || !hash_equals($state, (string)($_GET['state'] ?? ''))) $fail('Sign-in expired. Please try again.');
$code = (string)($_GET['code'] ?? '');
if ($code === '') $fail('Google did not send a code. Please try again.');

try {
    $g = Google::userFromCode($code);
    if (!$g) $fail("Couldn't verify your Google account. Please try again.");
    $email = strtolower($g['email']);
    $name = trim($g['name'] ?? '') ?: explode('@', $email)[0];

    $user = User::findByGoogleId($g['sub']);
    if (!$user) {
        $existing = User::findByEmail($email);
        if ($existing) {                                   // same email already registered: link it
            User::linkGoogle((int)$existing['user_id'], $g['sub']);
            $user = User::find((int)$existing['user_id']);
            flash('info', 'We linked your Google account to your existing account. Use "Continue with Google" to sign in from now on.');
        } else {                                           // brand-new person
            $user = User::find(User::createFromGoogle($g['sub'], $name, $email));
        }
    }
    login_user($user);
    redirect('dashboard.php');
} catch (Throwable $e) {
    error_log($e->getMessage());
    $fail('Something went wrong, try again.');
}