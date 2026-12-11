/**
 * Map of the library on the home page.
 * Uses the Leaflet library (loaded from a CDN in includes/footer.php)
 * with OpenStreetMap tiles.
 */

/**
 * Creates the map inside the element with id "map" and adds a marker
 * on the library's location.
 */
function initLibraryMap() {
    const mapElement = document.getElementById('map');

    // Leaflet is loaded from the internet: show a message if it could not load
    if (typeof L === 'undefined') {
        mapElement.textContent = 'The map could not be loaded. Please check your internet connection.';
        return;
    }

    const libraryLocation = [37.99398, 23.72101]; // Domokou 2, Athens (latitude, longitude)

    const map = L.map('map').setView(libraryLocation, 16);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    L.marker(libraryLocation)
        .addTo(map)
        .bindPopup('<strong>Municipal Library of Athens</strong><br>Domokou 2, 104 40 Athens')
        .openPopup();
}

initLibraryMap();
