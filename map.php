<?php
/**
 * OBSERVATION MAP PAGE
 * 
 * This page displays all recorded mammal observations on an interactive map using
 * Leaflet.js - an open-source JavaScript library for mobile-friendly interactive maps.
 * 
 * Key features demonstrated:
 * - Interactive map with pan and zoom capabilities
 * - Custom markers for each observation location
 * - Popup information windows showing observation details
 * - Integration with OpenStreetMap for free, open map tiles
 * - SQL JOIN query to combine observation data with species names
 * 
 * The map is centered on Scotland and shows all observations that have valid
 * latitude and longitude coordinates. Each marker can be clicked to reveal
 * details about the sighting including species name, location, date, and count.
 */

// Load database connection utility (provides connectDB() function for database access)
require_once 'includes/db.php';

// Load authentication utilities (provides is_logged_in() for dynamic navigation)
// Even though this page is publicly viewable, we need auth functions for the nav menu
require_once 'includes/auth.php';

// Establish database connection using PDO
$pdo = connectDB();

// =============================================================================
// FETCH OBSERVATIONS WITH SPECIES NAMES (SQL JOIN QUERY)
// =============================================================================

// Query to retrieve all observations that have valid geographic coordinates
// Uses a SQL JOIN to combine data from the observations and species tables
// This allows us to display the species common name along with the observation data
$stmt = $pdo->query("
    SELECT 
        s.common_name,      -- Species name from the species table
        o.locality,         -- Location description from observations
        o.latitude,         -- Geographic coordinate (required for map marker)
        o.longitude,        -- Geographic coordinate (required for map marker)
        o.observation_date, -- When the sighting occurred
        o.individual_count  -- How many animals were seen
    FROM observations o 
    -- JOIN with species table to get species names using the foreign key relationship
    JOIN species s ON o.gbif_species_key = s.gbif_species_key 
    -- Only include observations that have valid coordinates (essential for map display)
    WHERE o.latitude IS NOT NULL AND o.longitude IS NOT NULL
");

// Fetch all results as an associative array for use in the JavaScript map code
$observations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Observation Map of Scotland | Scottish Mammal Observations</title>
    
    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- LEAFLET CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <!-- CUSTOM STYLES -->
    <link rel="stylesheet" href="css/styles.css">
    <style>
        #map {
            height: 600px;
            width: 100%;
            border: 1px solid var(--outline-variant);
            margin-top: 24px;
            z-index: 1;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .leaflet-popup-content-wrapper {
            border-radius: 0;
            padding: 8px;
        }
        .leaflet-popup-content h3 {
            margin: 0 0 8px 0;
            font-family: var(--font-headline);
            color: var(--primary);
        }
        .leaflet-popup-content p {
            margin: 4px 0;
            font-size: 14px;
            color: var(--on-surface-variant);
        }
    </style>
</head>
<body>

    <!-- HEADER START -->
    <header class="main-header">
        <nav class="container nav-bar">
            <div class="nav-brand">
                Scottish Mammal Observations
            </div>
            <div class="nav-links">
                <a class="nav-link" href="index.php">Species Index</a>
                <a class="nav-link active" href="map.php">Map View</a>
                <?php if (is_logged_in()): ?>
                    <a class="nav-link" href="add-observation.php">Add Observation</a>
                    <a class="nav-link" href="logout.php">Logout (<?php echo htmlspecialchars(current_username()); ?>)</a>
                <?php else: ?>
                    <a class="nav-link" href="login.php">Login</a>
                    <a class="nav-link" href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <!-- HEADER END -->

    <main class="container main-content">
        <a href="index.php" class="back-link">
            <span class="material-symbols-outlined">arrow_back</span>
            Back to list
        </a>

        <!-- PAGE HEADER SECTION START -->
        <section class="page-header">
            <h1 class="page-title">Observation Map of Scotland</h1>
            <p class="page-description">
                Observation points are plotted using latitude and longitude coordinates. This interactive map provides a geographical overview of recent mammal sightings across the Scottish landscape.
            </p>
        </section>
        <!-- PAGE HEADER SECTION END -->

        <!-- MAP CONTAINER -->
        <div id="map"></div>

    </main>

    <!-- FOOTER START -->
    <footer class="main-footer">
        <div class="container">
            <p class="footer-text">
                &copy; <?php echo date('Y'); ?> Scottish Mammal Observations. Institutional Field Journal.
            </p>
        </div>
    </footer>
    <!-- FOOTER END -->

    <!-- LEAFLET JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <script>
        // Initialize the map centered on Scotland
        var map = L.map('map').setView([56.4907, -4.2026], 6);

        // Add OpenStreetMap tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Convert PHP observations array to JavaScript
        var observations = <?php echo json_encode($observations); ?>;

        // Plot markers for each observation
        observations.forEach(function(obs) {
            if (obs.latitude && obs.longitude) {
                // Handle missing data logic
                var locality = obs.locality ? obs.locality : 'Location not recorded';
                var date = obs.observation_date ? obs.observation_date : 'Date not available';
                var count = obs.individual_count ? obs.individual_count : 'Not recorded';

                var popupContent = `
                    <div class="map-popup">
                        <h3>${obs.common_name}</h3>
                        <p><strong>Location:</strong> ${locality}</p>
                        <p><strong>Date:</strong> ${date}</p>
                        <p><strong>Count:</strong> ${count}</p>
                    </div>
                `;

                L.marker([obs.latitude, obs.longitude])
                    .addTo(map)
                    .bindPopup(popupContent);
            }
        });
    </script>

</body>
</html>