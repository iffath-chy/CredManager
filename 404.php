<?php require 'includes/bootstrap.php'; http_response_code(404); $title = 'Not found'; require 'includes/header.php'; ?>
<div class="text-center py-5"><h1 class="display-1">404</h1><p class="lead">That page doesn't exist.</p>
<a href="<?= BASE_URL ?>/" class="btn btn-primary">Back home</a></div>
<?php require 'includes/footer.php'; ?>