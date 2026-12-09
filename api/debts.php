<?php
require '../includes/bootstrap.php';
api_guard();
try {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? 'delete';
    if ($action === 'delete') {
        $ok = Debt::delete($id, uid());
        json_out(['ok' => $ok, 'message' => $ok ? 'Debt deleted.' : 'Debt not found.'], $ok ? 200 : 404);
    }
    if ($action === 'share' || $action === 'unshare') {
        if (!Debt::find($id, uid())) json_out(['ok' => false, 'message' => 'Debt not found.'], 404);
        $token = Debt::setToken($id, uid(), $action === 'share');
        $url = $token ? ((($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . $_SERVER['HTTP_HOST']) . BASE_URL . '/statement.php?t=' . $token) : '';
        json_out(['ok' => true, 'url' => $url]);
    }
    json_out(['ok' => false, 'message' => 'Unknown action.'], 400);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_out(['ok' => false, 'message' => 'Something went wrong, try again.'], 500);
}