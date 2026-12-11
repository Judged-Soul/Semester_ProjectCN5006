<?php
/**
 * Common dashboard.
 * Every user comes here after logging in. Only logged-in users can open it,
 * and the menu that is shown depends on the user's role.
 */
require_once __DIR__ . '/includes/init.php';
Auth::requireLogin();

// Menu of each role: page => [title, short description]
$menus = [
    ROLE_MEMBER => [
        'member_catalogue.php'    => ['Book catalogue', 'Search the catalogue and reserve available books.'],
        'member_reservations.php' => ['My reservations', 'See and cancel your reservations.'],
        'member_loans.php'        => ['My loans', 'See the books you have borrowed and their due dates.'],
    ],
    ROLE_LIBRARIAN => [
        'librarian_books.php'        => ['Manage books', 'Add, edit and remove book copies.'],
        'librarian_reservations.php' => ['Reservations', 'See and handle the members\' reservations.'],
        'librarian_loans.php'        => ['Loans', 'Register loans and returns of books.'],
    ],
];

$roleId = $_SESSION['role_id'];
$menu = $menus[$roleId] ?? [];

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<section class="container page">
    <h1>Welcome, <?= e($_SESSION['username']) ?></h1>
    <p>You are logged in as <span class="badge"><?= e(ROLE_NAMES[$roleId] ?? 'Unknown role') ?></span></p>

    <h2><?= e(ROLE_NAMES[$roleId] ?? '') ?> menu</h2>
    <div class="cards">
        <?php foreach ($menu as $page => [$title, $description]): ?>
            <a class="card" href="<?= e($page) ?>">
                <h3><?= e($title) ?></h3>
                <p><?= e($description) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
