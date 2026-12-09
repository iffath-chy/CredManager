<?php
require '../includes/bootstrap.php';
api_guard();
try {
    $action = $_POST['action'] ?? '';
    if ($action === 'record') {
        $res = Repayment::record((int)($_POST['debt_id'] ?? 0), uid(), (float)($_POST['amount'] ?? 0),
            $_POST['repayment_date'] ?? '', $_POST['payment_method'] ?? '', trim($_POST['notes'] ?? ''));
        json_out($res, $res['ok'] ? 200 : 422);
    }
    if ($action === 'reverse') {
        $res = Repayment::reverse((int)($_POST['repayment_id'] ?? 0), uid());
        json_out($res, $res['ok'] ? 200 : 422);
    }
    json_out(['ok' => false, 'message' => 'Unknown action.'], 400);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_out(['ok' => false, 'message' => 'Something went wrong, try again.'], 500);
}