<?php require 'includes/bootstrap.php'; $title = 'Home'; require 'includes/header.php'; ?>
<section class="hero mb-4">
  <h1>Know who owes you.<br>Know who you owe.</h1>
  <p class="lead col-lg-7 mx-auto mt-3 mb-4">A digital khata for individuals, freelancers and small shops. Track money lent and borrowed, record partial repayments in BDT, and never miss a due date.</p>
  <?php if (!is_logged_in()): ?>
    <a href="signup.php" class="btn btn-primary btn-lg">Get started free</a>
    <a href="login.php" class="btn btn-outline-primary btn-lg">Log in</a>
  <?php else: ?>
    <a href="dashboard.php" class="btn btn-primary btn-lg">Open my dashboard</a>
  <?php endif; ?>
</section>
<div class="row g-3">
  <?php foreach ([['bi-arrow-left-right','Two-way tracking','Lent and borrowed in one place, with a net balance per person.'],
                  ['bi-piggy-bank','Partial repayments','bKash, Nagad or cash. Mistakes are reversed, never erased.'],
                  ['bi-hourglass-split','Aging report','See what is 1–30, 31–60 and 60+ days overdue.'],
                  ['bi-share','Share a statement','Send a read-only link so the other person sees the balance.']] as [$ic,$h,$t]): ?>
    <div class="col-md-6 col-lg-3"><div class="card h-100 feature"><div class="card-body">
      <i class="bi <?= $ic ?>"></i><h5 class="mt-2"><?= e($h) ?></h5><p class="mb-0 text-body-secondary"><?= e($t) ?></p></div></div></div>
  <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>