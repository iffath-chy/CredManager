<?php
require '../includes/bootstrap.php';
api_guard();
try {
    $ok = Contact::delete((int)($_POST['id'] ?? 0), uid());
    json_out(['ok' => $ok, 'message' => $ok ? 'Contact deleted.' : "Can't delete: this contact still has debts. Delete or finish those first."], $ok ? 200 : 409);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_out(['ok' => false, 'message' => 'Something went wrong, try again.'], 500);
}