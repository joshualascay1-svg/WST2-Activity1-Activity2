<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
http_response_code(403);
$pageTitle = '403 – Access denied';
require __DIR__ . '/includes/header.php';
?>
<section class="card narrow center">
<p class="big-code">403</p>
<h1>Access denied</h1>
<p>You do not have permission to view this page.</p>
<a class="button" href="<?= BASE_URL ?>/dashboard.php">Go back to dashboard</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>