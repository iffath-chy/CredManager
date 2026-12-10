<?php if (is_logged_in()): ?>
  </main>
</div>
<!-- ===== phone bottom tab bar ===== -->
<nav class="tabbar">
  <?php foreach ($nav as [$href, $icon, $label, $files]): ?>
    <a class="<?= $on($files) ?>" href="<?= BASE_URL ?>/<?= $href ?>">
      <i class="bi <?= $icon ?>"></i><?= $label ?>
      <?php if ($label === 'Alerts' && $unread): ?><span class="badge text-bg-danger tab-badge"><?= $unread ?></span><?php endif; ?>
    </a>
  <?php endforeach; ?>
  <a class="<?= $on(['profile.php']) ?>" href="<?= BASE_URL ?>/profile.php"><i class="bi bi-person-circle"></i>Profile</a>
</nav>
<?php else: ?>
</main>
<footer class="text-center text-body-secondary small py-4">CredManager &copy; <?= date('Y') ?> — SWE-322 Web Programming Practice Lab</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/script.js"></script>
<?= $extraScripts ?? '' ?>
</body>
</html>