<?php
require 'includes/bootstrap.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$d = Debt::find($id, uid());
if (!$d) redirect('404.php');
$reps = Debt::repayments($id);

// WhatsApp reminder link (no API needed): Bangladesh numbers 01XXXXXXXXX -> 8801XXXXXXXXX
$wa = '';
if ($d['debt_type'] === 'lent' && $d['status'] === 'active' && $d['contact_phone']) {
    $num = preg_replace('/\D/', '', $d['contact_phone']);
    if (str_starts_with($num, '0')) $num = '88' . $num;
    $msg = "Assalamu alaikum {$d['contact_name']}, a gentle reminder about the " . number_format((float)$d['outstanding'], 2)
         . " BDT for \"{$d['description']}\"" . ($d['due_date'] ? " due on {$d['due_date']}" : '') . ". Thank you!";
    $wa = 'https://wa.me/' . $num . '?text=' . rawurlencode($msg);
}
$shareUrl = $d['share_token'] ? (($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . $_SERVER['HTTP_HOST'] . BASE_URL . '/statement.php?t=' . $d['share_token']) : '';
$title = 'Debt details'; require 'includes/header.php';
?>
<div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
  <h2 class="mb-0"><?= e($d['contact_name']) ?> <span class="badge text-bg-<?= $d['debt_type']==='lent'?'success':'danger' ?> fs-6"><?= e($d['debt_type']) ?></span></h2>
  <div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-outline-secondary" href="debt-form.php?id=<?= $id ?>">Edit</a>
    <?php if ($wa): ?><a class="btn btn-outline-success" target="_blank" rel="noopener" href="<?= e($wa) ?>">WhatsApp reminder</a><?php endif; ?>
    <button id="shareBtn" class="btn btn-outline-primary" data-id="<?= $id ?>" data-on="<?= $d['share_token'] ? 1 : 0 ?>"><?= $d['share_token'] ? 'Stop sharing' : 'Create share link' ?></button>
  </div>
</div>
<div id="shareBox" class="alert alert-info <?= $shareUrl ? '' : 'd-none' ?>">Read-only statement link: <input id="shareUrl" class="form-control mt-1" readonly value="<?= e($shareUrl) ?>"></div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-body-secondary">Original amount</div><div class="fs-4"><?= money($d['amount']) ?></div></div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-body-secondary">Repaid</div><div class="fs-4" id="paidBox"><?= money($d['paid']) ?></div></div></div></div>
  <div class="col-md-4"><div class="card border-primary"><div class="card-body"><div class="small text-body-secondary">Outstanding</div><div class="fs-4" id="outBox"><?= money($d['outstanding']) ?></div></div></div></div>
</div>
<p><?= e($d['description']) ?> · loaned <?= e($d['loan_date']) ?> · due <?= e($d['due_date'] ?? '—') ?> · <strong id="statusBox"><?= e($d['status']) ?></strong></p>

<div class="card mb-4" id="repayCard" <?= $d['status']==='completed' ? 'hidden' : '' ?>><div class="card-header">Record a repayment</div><div class="card-body">
  <form id="repayForm" class="row g-2" novalidate>
    <input type="hidden" name="action" value="record"><input type="hidden" name="debt_id" value="<?= $id ?>">
    <div class="col-md-3"><input name="amount" type="number" step="0.01" min="0.01" class="form-control" placeholder="Amount ৳" required></div>
    <div class="col-md-3"><input name="repayment_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div class="col-md-2"><select name="payment_method" class="form-select"><?php foreach (['Cash','bKash','Nagad','Bank','Other'] as $m): ?><option><?= $m ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><input name="notes" class="form-control" placeholder="Note (optional)"></div>
    <div class="col-md-1 d-grid"><button class="btn btn-primary" id="repayBtn"><span class="spinner-border spinner-border-sm d-none"></span> <span class="lbl">Add</span></button></div>
  </form><div id="repayMsg" class="mt-2"></div></div></div>

<h5>Repayment history</h5>
<div class="table-responsive"><table class="table align-middle" id="repTable"><thead><tr><th>Date</th><th>Method</th><th class="text-end">Amount</th><th>Note</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($reps as $r): ?>
  <tr class="<?= $r['status']==='reversed' ? 'text-decoration-line-through text-body-secondary' : '' ?>">
    <td><?= e($r['repayment_date']) ?></td><td><?= e($r['payment_method']) ?></td><td class="text-end"><?= money($r['amount']) ?></td><td><?= e($r['notes']) ?></td>
    <td><?= e($r['status']) ?></td>
    <td><?php if ($r['status']==='valid'): ?><button class="btn btn-sm btn-outline-warning js-reverse" data-id="<?= $r['repayment_id'] ?>">Reverse</button><?php endif; ?></td></tr>
<?php endforeach; if (!$reps): ?><tr><td colspan="6" class="text-body-secondary text-center py-3">No repayments yet.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>