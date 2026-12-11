<?php
/**
 * Page header: the top part of every page (head, logo and navigation menu).
 *
 * Variables a page can set before including this file:
 *   $pageTitle - title shown in the browser tab
 *   $useMap    - true to load the Leaflet map library
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Home') ?> | Municipal Library of Athens</title>
    <?php if (!empty($useMap)): ?>
        <!-- Leaflet map library (external CSS) -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
    <?php endif; ?>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="index.php">📚 Municipal Library of Athens</a>
        <nav class="nav">
            <a href="index.php">Home</a>
            <?php if (Auth::isLoggedIn()): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout (<?= e($_SESSION['username']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
