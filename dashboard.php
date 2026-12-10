<?php
require 'includes/bootstrap.php';
require_login();
try {
    Notification::generate(uid());
    $t = Debt::totals(uid());
    $ag = Debt::aging(uid());
    $monthly = Debt::monthly(uid());
} catch (Throwable $e) {
    error_log($e->getMessage());
    flash('danger', 'Something went wrong, try again.');
    $t = array_fill_keys(['receivable','payable','overdue_amount','active_count','completed_count','overdue_count'], 0);
    $ag = ['b1' => 0, 'b2' => 0, 'b3' => 0]; $monthly = [];
}
$months = array_values(array_unique(array_column($monthly, 'm')));
$lent = $borrowed = [];
foreach ($months as $m) {
    $lent[] = 0; $borrowed[] = 0;
    foreach ($monthly as $r) if ($r['m'] === $m) {
        if ($r['debt_type'] === 'lent') $lent[count($lent)-1] = (float)$r['total'];
        else $borrowed[count($borrowed)-1] = (float)$r['total'];
    }
}
$net = $t['receivable'] - $t['payable'];
$title = 'Dashboard'; require 'includes/header.php';
?>
<?php $h = (int)date('G'); $greet = $h < 12 ? 'Good morning' : ($h < 18 ? 'Good afternoon' : 'Good evening'); ?>
<h2 class="mb-3"><?= $greet ?>, <?= e(explode(' ', $_SESSION['name'])[0]) ?>
  <small class="text-body-secondary fs-6"><?= !empty($_SESSION['business_id']) ? 'Business' : 'Personal' ?></small></h2>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card border-success"><div class="card-body"><div class="small text-body-secondary">To receive</div><div class="fs-4 text-success"><?= money($t['receivable']) ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card border-danger"><div class="card-body"><div class="small text-body-secondary">To pay</div><div class="fs-4 text-danger"><?= money($t['payable']) ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="small text-body-secondary">Net position</div><div class="fs-4"><?= money($net) ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card border-warning"><div class="card-body"><div class="small text-body-secondary">Overdue (<?= (int)$t['overdue_count'] ?>)</div><div class="fs-4 text-warning"><?= money($t['overdue_amount']) ?></div></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-7"><div class="card"><div class="card-header">Lent vs borrowed (last 6 months)</div>
    <div class="card-body"><?php if ($months): ?><canvas id="monthChart" height="140"></canvas><?php else: ?><p class="text-body-secondary mb-0">No data yet. <a href="debt-form.php">Add a debt</a>.</p><?php endif; ?></div></div></div>
  <div class="col-lg-5"><div class="card"><div class="card-header">Aging report (overdue)</div>
    <ul class="list-group list-group-flush">
      <li class="list-group-item d-flex justify-content-between">1–30 days <strong><?= money($ag['b1']) ?></strong></li>
      <li class="list-group-item d-flex justify-content-between">31–60 days <strong><?= money($ag['b2']) ?></strong></li>
      <li class="list-group-item d-flex justify-content-between">60+ days <strong class="text-danger"><?= money($ag['b3']) ?></strong></li>
      <li class="list-group-item d-flex justify-content-between text-body-secondary">Active / completed <span><?= (int)$t['active_count'] ?> / <?= (int)$t['completed_count'] ?></span></li>
    </ul></div></div>
</div>
<?php
$extraScripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script><script>
const css = getComputedStyle(document.documentElement);
Chart.defaults.color = css.getPropertyValue("--bs-secondary-color").trim() || "#b3b3b3";
Chart.defaults.borderColor = css.getPropertyValue("--bs-border-color").trim() || "#2a2a2a";
Chart.defaults.font.family = "Figtree, system-ui, sans-serif";
if (document.getElementById("monthChart")) new Chart(document.getElementById("monthChart"), {type:"bar",
 data:{labels:' . json_encode($months) . ',datasets:[{label:"Lent",data:' . json_encode($lent) . ',backgroundColor:"#1db954",borderRadius:6},{label:"Borrowed",data:' . json_encode($borrowed) . ',backgroundColor:"#e22134",borderRadius:6}]},
 options:{responsive:true,plugins:{legend:{labels:{usePointStyle:true}}},scales:{x:{grid:{display:false}}}}});</script>';
require 'includes/footer.php'; ?>