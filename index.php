<?php require 'includes/bootstrap.php'; $title = 'Home'; require 'includes/header.php'; ?>
<div class="text-center py-5">
  <h1 class="display-5 fw-bold">Know who owes you. Know who you owe.</h1>
  <p class="lead col-lg-7 mx-auto">CredManager is a digital khata for individuals, freelancers and small shops. Track money lent and borrowed, record partial repayments in BDT, and never forget a due date.</p>
  <?php if (!is_logged_in()): ?>
    <a href="signup.php" class="btn btn-primary btn-lg">Get started</a>
    <a href="login.php" class="btn btn-outline-secondary btn-lg">Login</a>
  <?php else: ?>
    <a href="dashboard.php" class="btn btn-primary btn-lg">Go to dashboard</a>
  <?php endif; ?>
</div>
<div class="row g-3 text-center">
  <?php foreach ([['Two-way tracking','Lent and borrowed in one place, with a net balance per person.'],
                  ['Partial repayments','Bank-style balances, bKash/Nagad/Cash methods, no edits only reversals.'],
                  ['Aging report','See what is 1–30, 31–60 and 60+ days overdue.'],
                  ['Share a statement','Send a read-only link so the other person can see the balance.']] as [$h,$t]): ?>
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><h5><?= e($h) ?></h5><p class="mb-0 text-body-secondary"><?= e($t) ?></p></div></div></div>
  <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>