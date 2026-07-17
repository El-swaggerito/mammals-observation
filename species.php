<?php
/**
 * SPECIES DETAIL PAGE
 * 
 * This page displays comprehensive information about a single mammal species,
 * including its taxonomy, conservation status, physical characteristics, habitat,
 * and a complete history of all recorded field observations for that species.
 * 
 * Key features demonstrated:
 * - URL parameter handling to identify which species to display
 * - Database queries with prepared statements for security
 * - SQL SELECT with WHERE clause for specific record retrieval
 * - Related data fetching (observations linked to the species)
 * - Conditional display logic for missing or null data
 * - Responsive two-column layout for species information
 * - Data table for displaying observation history
 * 
 * The page expects a 'key' parameter in the URL (e.g., species.php?key=red-deer)
 * which corresponds to the gbif_species_key in the database. If no key is provided
 * or the species doesn't exist, an appropriate error message is displayed.
 */

// Load database connection utility for database operations
require_once 'includes/db.php';

// Load authentication utilities for dynamic navigation (Login/Logout links)
require_once 'includes/auth.php';

// Establish database connection using PDO
$pdo = connectDB();

// =============================================================================
// URL PARAMETER HANDLING
// =============================================================================

// Retrieve the species key from the URL query string
// The 'key' parameter identifies which species to display (e.g., ?key=red-deer)
// If no key is provided, default to empty string
$key = isset($_GET['key']) ? $_GET['key'] : '';

// Initialize variables to hold the species data and its observations
$selected_species = null;  // Will hold the species record from the database
$observations = [];        // Will hold all observations for this species

// =============================================================================
// DATABASE QUERIES (Only if a key was provided)
// =============================================================================

if ($key !== '') {
    
    // -------------------------------------------------------------------------
    // QUERY 1: Fetch species details using the unique GBIF key
    // -------------------------------------------------------------------------
    
    // Prepare a SELECT statement with a placeholder for the key
    // Using prepared statements prevents SQL injection attacks
    $stmt = $pdo->prepare("SELECT * FROM species WHERE gbif_species_key = ?");
    
    // Execute the prepared statement with the actual key value
    $stmt->execute([$key]);
    
    // Fetch the result as an associative array (column names become keys)
    $selected_species = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // -------------------------------------------------------------------------
    // QUERY 2: Fetch all observations for this species (if species exists)
    // -------------------------------------------------------------------------
    
    // Only fetch observations if the species was found in the database
    if ($selected_species) {
        
        // Prepare a SELECT to get all observations for this species
        // ORDER BY observation_date DESC sorts with most recent first
        $stmt = $pdo->prepare("SELECT * FROM observations WHERE gbif_species_key = ? ORDER BY observation_date DESC");
        
        // Execute with the species key
        $stmt->execute([$key]);
        
        // Fetch all results as an array of associative arrays
        $observations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $selected_species ? htmlspecialchars($selected_species['common_name']) . ' | ' : ''; ?>Scottish Mammal Observations</title>
    
    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- CUSTOM STYLES -->
    <link rel="stylesheet" href="css/styles.css">
    <style>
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
        .observations-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
            background: #fff;
            border: 1px solid var(--outline-variant);
        }
        .observations-table th, .observations-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--outline-variant);
        }
        .observations-table th {
            background-color: var(--surface-container);
            font-family: var(--font-label);
            font-size: 12px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--on-surface-variant);
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            margin-top: 24px;
        }
        @media (min-width: 768px) {
            .detail-grid {
                grid-template-columns: 400px 1fr;
            }
        }
        .detail-image {
            width: 100%;
            height: auto;
            border: 1px solid var(--outline-variant);
        }
        .detail-info section {
            margin-bottom: 24px;
        }
        .detail-label {
            font-family: var(--font-label);
            font-size: 12px;
            color: var(--on-surface-variant);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: block;
            margin-bottom: 4px;
        }
        .detail-value {
            font-size: 18px;
            color: var(--on-surface);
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
                <a class="nav-link" href="map.php">Map View</a>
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

        <?php if ($selected_species): ?>
            <!-- Selected species -->
            <section class="page-header">
                <h1 class="page-title"><?php echo htmlspecialchars($selected_species['common_name']); ?></h1>
                <p class="card-scientific-name" style="font-size: 20px; font-style: italic; color: var(--secondary);">
                    <?php echo htmlspecialchars($selected_species['species_name']); ?>
                </p>
            </section>

            <div class="detail-grid">
                <div class="detail-visual">
                    <img src="<?php echo htmlspecialchars($selected_species['image_url']); ?>" alt="<?php echo htmlspecialchars($selected_species['common_name']); ?>" class="detail-image">
                    
                    <div style="margin-top: 24px; padding: 16px; background: var(--surface-container-low); border-left: 4px solid var(--primary);">
                        <span class="detail-label">CONSERVATION STATUS</span>
                        <span class="detail-value" style="font-weight: 600; color: var(--primary);">
                            <?php echo htmlspecialchars($selected_species['iucn_red_list_category']); ?>
                        </span>
                    </div>
                </div>

                <div class="detail-info">
                    <section>
                        <span class="detail-label">TYPICAL HABITAT</span>
                        <p class="detail-value"><?php echo htmlspecialchars($selected_species['habitat']); ?></p>
                    </section>

                    <section>
                        <span class="detail-label">DIETARY CATEGORY</span>
                        <p class="detail-value"><?php echo htmlspecialchars($selected_species['dietary_category']); ?></p>
                    </section>

                    <section>
                        <span class="detail-label">AVERAGE BODY MASS</span>
                        <p class="detail-value"><?php echo htmlspecialchars($selected_species['body_mass_kg']); ?> kg</p>
                    </section>

                    <hr style="border: 0; border-top: 1px solid var(--outline-variant); margin: 32px 0;">

                    <!-- Observations table -->
                    <section>
                        <h2 class="section-title" style="font-family: var(--font-headline); font-size: 24px; margin-bottom: 16px;">Field Observations</h2>
                        <table class="observations-table">
                            <thead>
                                <tr>
                                    <th>Location</th>
                                    <th>Date</th>
                                    <th>Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($observations)): ?>
                                    <?php foreach ($observations as $obs): ?>
                                        <tr>
                                            <td><?php echo $obs['locality'] ? htmlspecialchars($obs['locality']) : 'Location not recorded'; ?></td>
                                            <td><?php echo $obs['observation_date'] ? htmlspecialchars($obs['observation_date']) : 'Date not available'; ?></td>
                                            <td><?php echo $obs['individual_count'] ? htmlspecialchars($obs['individual_count']) : 'Not recorded'; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: var(--on-surface-variant); padding: 32px;">No observation records available for this species.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </section>
                </div>
            </div>

        <?php else: ?>
            <div style="padding: 80px 0; text-align: center;">
                <h1 class="page-title">Species not found</h1>
                <p style="margin-top: 16px; color: var(--on-surface-variant);">The requested species key does not match our archival records.</p>
                <a href="index.php" class="btn-details" style="display: inline-block; margin-top: 24px;">Return to Index</a>
            </div>
        <?php endif; ?>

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

</body>
</html>