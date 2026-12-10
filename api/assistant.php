<?php
require '../includes/bootstrap.php';
api_guard();            // logged in + POST + CSRF token
set_time_limit(120);    // an agent loop can take a while
try {
    $action = $_POST['action'] ?? '';
    if ($action === 'ask') {
        if (!Assistant::configured()) json_out(['ok' => false, 'message' => 'The assistant is not set up yet.'], 503);
        $msg = trim((string)($_POST['message'] ?? ''));
        if ($msg === '') json_out(['ok' => false, 'message' => 'Type a question first.'], 422);
        if (mb_strlen($msg) > 500) json_out(['ok' => false, 'message' => 'Please keep it under 500 characters.'], 422);
        if (!Assistant::allowed(uid())) json_out(['ok' => false, 'message' => 'You have reached the hourly limit for the assistant. Try again later.'], 429);
        $res = Assistant::ask(uid(), $msg);
        json_out($res, $res['ok'] ? 200 : 502);
    }
    if ($action === 'confirm') { $r = Assistant::confirm((string)($_POST['id'] ?? ''), uid()); json_out($r, $r['ok'] ? 200 : 422); }
    if ($action === 'dismiss') { Assistant::dismiss((string)($_POST['id'] ?? '')); json_out(['ok' => true]); }
    if ($action === 'clear')   { Assistant::clear(); json_out(['ok' => true]); }
    json_out(['ok' => false, 'message' => 'Unknown action.'], 400);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_out(['ok' => false, 'message' => 'Something went wrong, try again.'], 500);
}