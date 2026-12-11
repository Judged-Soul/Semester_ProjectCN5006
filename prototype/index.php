<?php
/**
 * Public home page of the library.
 * Shows information about the library with pictures, a map with the
 * library's location and the Login / Register options.
 */
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Home';
$useMap = true; // loads the Leaflet map library (see header.php and footer.php)
require __DIR__ . '/includes/header.php';
?>

<?php if (isset($_GET['logged_out'])): ?>
    <div class="container">
        <p class="alert alert-success">You have logged out.</p>
    </div>
<?php endif; ?>

<!-- Introduction -->
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Municipal Library of Athens</h1>
            <p>One of the oldest libraries in Greece, serving the people of Athens since 1835.
                Borrow books, study in our reading rooms and discover the history of the city.</p>
            <div class="buttons">
                <?php if (Auth::isLoggedIn()): ?>
                    <a class="btn" href="dashboard.php">Go to dashboard</a>
                <?php else: ?>
                    <a class="btn" href="register.php">Register</a>
                    <a class="btn btn-outline" href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
        <img src="pictures/library-building.jpg" alt="Drawing of the library building">
    </div>
</section>

<!-- About the library -->
<section class="container section">
    <h2>About the library</h2>
    <p>The Municipal Library of Athens was founded in 1835 by Mayor Anargyros Petrakis. Today it is
        housed in a historic building on Domokou Street, right next to Larissa Station. After a full
        renovation, the library reopened in February 2025 with two new reading rooms, more computers
        and better Wi-Fi.</p>

    <div class="features">
        <article class="feature">
            <img src="pictures/reading-room.jpg" alt="Reading room with desks and lamps">
            <h3>Reading rooms</h3>
            <p>Two quiet, renovated reading rooms with computers and free Wi-Fi for study and research.</p>
        </article>
        <article class="feature">
            <img src="pictures/books.jpg" alt="Bookcase full of books">
            <h3>Book collection</h3>
            <p>About 25,000 books on many subjects on open shelves. Members can borrow books for free.</p>
        </article>
        <article class="feature">
            <img src="pictures/archive.jpg" alt="Old newspapers and books from the archive">
            <h3>Historic archive</h3>
            <p>Rare editions, newspapers and journals from the 19th century and material on the history of Athens.</p>
        </article>
    </div>
</section>

<!-- Address, opening hours and map -->
<section class="container section visit">
    <div>
        <h2>Visit us</h2>
        <p><strong>Address:</strong> Domokou 2, 104 40 Athens<br>
            Next to Larissa Station (Metro Line 2)</p>
        <h3>Opening hours</h3>
        <ul class="hours">
            <li>Monday, Tuesday, Friday: 09:00 - 17:00</li>
            <li>Wednesday, Thursday: 11:00 - 19:00</li>
            <li>First Saturday of the month: 10:00 - 14:00</li>
        </ul>
    </div>
    <div id="map" class="map"></div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
