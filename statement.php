<?php
// PUBLIC read-only page. Access = knowing the random token. No login needed.
require 'includes/bootstrap.php';
$t = $_GET['t'] ?? '';
$d = preg_match('/^[a-f0-9]{32}$/', $t) ? Debt::findByToken($t) : null;
if (!$d) { redirect('404.php'); }
$reps = array_filter(Debt::repayments((int)$d['debt_id']), fn($r) => $r['status'] === 'valid');
$title = 'Statement'; require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
<h2>Statement</h2>
<p class="text-body-secondary">Prepared by <?= e($d['owner_name']) ?> for <?= e($d['contact_name']) ?></p>
<div class="card mb-3"><div class="card-body">
  <p class="mb-1"><?= e($d['description']) ?> (<?= e($d['loan_date']) ?>)</p>
  <p class="mb-1">Original: <strong><?= money($d['amount']) ?></strong> · Paid: <strong><?= money($d['paid']) ?></strong></p>
  <p class="fs-4 mb-0">Outstanding: <?= money($d['outstanding']) ?></p></div></div>
<table class="table"><thead><tr><th>Date</th><th>Method</th><th class="text-end">Amount</th></tr></thead><tbody>
<?php foreach ($reps as $r): ?><tr><td><?= e($r['repayment_date']) ?></td><td><?= e($r['payment_method']) ?></td><td class="text-end"><?= money($r['amount']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require 'includes/footer.php'; ?>