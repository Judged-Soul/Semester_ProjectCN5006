<?php
/**
 * Shared template for the pages of the dashboard menu.
 *
 * In Part A these pages are empty placeholders; their features are built
 * in Part B. The page sets $pageTitle and checks the role before including it.
 */
require __DIR__ . '/header.php';
?>
<section class="container page">
    <h1><?= e($pageTitle) ?></h1>
    <p class="placeholder">This page is a placeholder. Its features will be added in Part B.</p>
    <a class="btn" href="dashboard.php">Back to dashboard</a>
</section>
<?php require __DIR__ . '/footer.php'; ?>
