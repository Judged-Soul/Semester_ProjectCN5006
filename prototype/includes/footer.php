<?php
/**
 * Page footer: closes the page and loads the JavaScript files it needs.
 *
 * Variables a page can set before including this file:
 *   $useMap        - true to load Leaflet and js/map.js
 *   $useValidation - true to load the form validation (js/validation.js)
 */
?>
</main>
<footer class="site-footer">
    <div class="container">
        <p>Municipal Library of Athens · Domokou 2, 104 40 Athens</p>
        <p class="small">CN5006 coursework project – not the official website of the library.</p>
    </div>
</footer>
<?php if (!empty($useMap)): ?>
    <!-- Leaflet map library (external JavaScript) and our map code -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
    <script src="js/map.js"></script>
<?php endif; ?>
<?php if (!empty($useValidation)): ?>
    <!-- Form validation in the browser -->
    <script src="js/validation.js"></script>
<?php endif; ?>
</body>
</html>
