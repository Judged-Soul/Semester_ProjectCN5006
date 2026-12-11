<?php
/**
 * "Forbidden Action" page.
 * Shown by Auth::requireRole() when a user opens a page of another role.
 */
$pageTitle = 'Forbidden Action';
require __DIR__ . '/header.php';
?>
<section class="container page">
    <div class="alert alert-error forbidden">
        <h1>Forbidden Action</h1>
        <p>Your role does not have access to this page.</p>
    </div>
    <a class="btn" href="dashboard.php">Back to dashboard</a>
</section>
<?php require __DIR__ . '/footer.php'; ?>
