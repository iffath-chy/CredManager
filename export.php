<?php
require 'includes/bootstrap.php';
require_login();
$rows = Debt::exportRows(uid());
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="credmanager_' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel shows UTF-8 correctly
fputcsv($out, ['ID','Contact','Type','Description','Amount','Paid','Outstanding','Loan date','Due date','Status']);
foreach ($rows as $r) {
    // Stop CSV injection: cells starting with = + - @ would run as formulas in Excel.
    $r = array_map(fn($v) => (is_string($v) && preg_match('/^[=+\-@]/', $v)) ? "'" . $v : $v, $r);
    fputcsv($out, $r);
}
fclose($out);