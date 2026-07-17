<?php
/**
 * SPECIES INDEX PAGE
 * 
 * This is the main landing page of the application that displays a catalog
 * of all mammal species in the Scottish Mammals database. The page provides
 * interactive filtering, searching, and sorting capabilities to help users
 * find specific species or explore the collection.
 * 
 * Key features demonstrated:
 * - Dynamic SQL query building based on user input
 * - Search functionality with partial matching (LIKE queries)
 * - Conservation status filtering
 * - Sortable results (alphabetical, by conservation status)
 * - Card-based responsive grid layout
 */

// Load database connection utility (provides connectDB() function)
require_once 'includes/db.php';

// Load authentication utilities (provides is_logged_in(), current_username(), etc.)
// This is needed to show the correct navigation options (Login vs Logout)
require_once 'includes/auth.php';

// Establish database connection using the configuration from config.php
// Returns a PDO instance that will be used for all database operations
$pdo = connectDB();

// =============================================================================
// FILTER & SEARCH PARAMETER COLLECTION
// =============================================================================

// Retrieve and sanitize user input from the URL query string (GET parameters)
// These values come from the filter form submission and control what data is displayed

// Search query: text entered in the search box (searches common_name and species_name)
$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Conservation status filter: dropdown selection (e.g., 'Endangered', 'Least Concern')
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'All Statuses';

// Sort order: dropdown selection (e.g., 'Common Name (A-Z)', 'Taxonomic Order')
$sort_option = isset($_GET['sort']) ? $_GET['sort'] : 'Taxonomic Order';

// =============================================================================
// DYNAMIC SQL QUERY BUILDING
// =============================================================================

// Build the base SQL query that will be modified based on filter selections
// "WHERE 1=1" is a common technique that allows us to append "AND" conditions easily
// without having to check if it's the first condition
$sql = "SELECT * FROM species WHERE 1=1";

// Array to hold parameter values for prepared statement binding
// Using prepared statements prevents SQL injection attacks
$params = [];

// ---------------------------------------------------------------------------
// SEARCH FILTER: Common name or scientific name contains search text
// ---------------------------------------------------------------------------
if ($search_query !== '') {
    // Use LIKE with wildcards (%) to match partial text in either common or scientific name
    // The OR operator allows matching in either field
    $sql .= " AND (common_name LIKE ? OR species_name LIKE ?)";
    
    // Add the search query with wildcards to the parameters array
    // Using wildcards allows "red" to match "Red Deer", "Red Fox", etc.
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

// ---------------------------------------------------------------------------
// CONSERVATION STATUS FILTER: Exact match on IUCN status
// ---------------------------------------------------------------------------
if ($status_filter !== 'All Statuses') {
    // Exact match on the conservation status category
    // This allows users to see only species that are Endangered, Vulnerable, etc.
    $sql .= " AND iucn_red_list_category = ?";
    $params[] = $status_filter;
}

// ---------------------------------------------------------------------------
// SORTING: Order results alphabetically by common name
// ---------------------------------------------------------------------------
if ($sort_option === 'Common Name (A-Z)') {
    // Sort alphabetically in ascending order (A to Z)
    $sql .= " ORDER BY common_name ASC";
} else {
    // Default sorting: alphabetical by common name
    // This provides consistent ordering when no sort preference is selected
    $sql .= " ORDER BY common_name ASC";
}

// =============================================================================
// QUERY EXECUTION AND RESULT FETCHING
// =============================================================================

// Prepare the SQL statement using PDO's prepare method
// This creates a compiled version of the query that can be executed with parameters
$stmt = $pdo->prepare($sql);

// Execute the prepared statement with the collected parameters
// PDO automatically escapes and sanitizes the parameters to prevent SQL injection
$stmt->execute($params);

// Fetch all results as an associative array where column names are the keys
// This makes it easy to access data like $species[0]['common_name'] in the template
$species = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Scottish Mammal Observations | Species Index</title>
    
    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- CUSTOM STYLES -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <!-- HEADER START -->
    <header class="main-header">
        <nav class="container nav-bar">
            <div class="nav-brand">
                Scottish Mammal Observations
            </div>
            <div class="nav-links">
                <a class="nav-link active" href="index.php">Species Index</a>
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
        
        <!-- PAGE HEADER SECTION START -->
        <section class="page-header">
            <h1 class="page-title">Species Index</h1>
            <p class="page-description">
                A systematic archival database of mammal species documented across the Scottish Highlands and Islands. Institutional record of biological distribution and conservation status.
            </p>
        </section>
        <!-- PAGE HEADER SECTION END -->

        <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
            <a href="add-observation.php" class="btn-details" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background-color: var(--primary); color: white; border-radius: 4px; font-weight: 600; font-size: 14px;">
                <span class="material-symbols-outlined" style="font-size: 18px;">add_location</span>
                Add Observation
            </a>
        </div>

        <!-- SEARCH AND FILTERS START -->
        <form method="GET" action="index.php" class="filters-container">
            <div class="filter-group">
                <label class="filter-label">SEARCH ARCHIVE</label>
                <div class="input-wrapper">
                    <span class="material-symbols-outlined">search</span>
                    <input name="q" class="form-input with-icon" placeholder="Search by name or scientific classification..." type="text" value="<?php echo htmlspecialchars($search_query); ?>"/>
                </div>
            </div>
            
            <div class="filter-group fixed-width-md">
                <label class="filter-label">CONSERVATION STATUS</label>
                <select name="status" class="form-select">
                    <option <?php echo $status_filter === 'All Statuses' ? 'selected' : ''; ?>>All Statuses</option>
                    <option <?php echo $status_filter === 'Critically Endangered' ? 'selected' : ''; ?>>Critically Endangered</option>
                    <option <?php echo $status_filter === 'Endangered' ? 'selected' : ''; ?>>Endangered</option>
                    <option <?php echo $status_filter === 'Vulnerable' ? 'selected' : ''; ?>>Vulnerable</option>
                    <option <?php echo $status_filter === 'Near Threatened' ? 'selected' : ''; ?>>Near Threatened</option>
                    <option <?php echo $status_filter === 'Least Concern' ? 'selected' : ''; ?>>Least Concern</option>
                    <option <?php echo $status_filter === 'Recovering' ? 'selected' : ''; ?>>Recovering</option>
                </select>
            </div>
            
            <div class="filter-group fixed-width-sm">
                <label class="filter-label">SORT BY</label>
                <select name="sort" class="form-select">
                    <option <?php echo $sort_option === 'Taxonomic Order' ? 'selected' : ''; ?>>Taxonomic Order</option>
                    <option <?php echo $sort_option === 'Common Name (A-Z)' ? 'selected' : ''; ?>>Common Name (A-Z)</option>
                    <option <?php echo $sort_option === 'Recent Observations' ? 'selected' : ''; ?>>Recent Observations</option>
                </select>
            </div>

            <div class="filter-actions" style="display: flex; gap: 8px; align-items: flex-end;">
                <button type="submit" class="btn-details" style="padding: 10px 20px;">Apply Filters</button>
                <?php if ($search_query !== '' || $status_filter !== 'All Statuses' || $sort_option !== 'Taxonomic Order'): ?>
                    <a href="index.php" class="btn-details" style="padding: 10px 20px; background: var(--surface-container); color: var(--on-surface); text-decoration: none;">Clear</a>
                <?php endif; ?>
            </div>
        </form>
        <!-- SEARCH AND FILTERS END -->

        <!-- SPECIES GRID START -->
        <div class="species-grid">
            
            <!-- Dynamic species card loop -->
            <?php if (!empty($species)): ?>
                <?php foreach ($species as $item): ?>
                <article class="species-card">
                    <div class="card-image-wrapper">
                        <img alt="<?php echo htmlspecialchars($item['common_name']); ?>" class="card-image" src="<?php echo htmlspecialchars($item['image_url']); ?>"/>
                    </div>
                    <div class="card-content">
                        <div class="badge-wrapper">
                            <?php 
                            $status_class = 'status-least-concern';
                            if (strpos(strtolower($item['iucn_red_list_category']), 'endangered') !== false) {
                                $status_class = 'status-endangered';
                            } elseif (strpos(strtolower($item['iucn_red_list_category']), 'vulnerable') !== false) {
                                $status_class = 'status-vulnerable';
                            } elseif (strpos(strtolower($item['iucn_red_list_category']), 'recovering') !== false) {
                                $status_class = 'status-recovering';
                            }
                            ?>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($item['iucn_red_list_category']); ?>
                            </span>
                        </div>
                        <h3 class="card-title"><?php echo htmlspecialchars($item['common_name']); ?></h3>
                        <p class="card-scientific-name"><?php echo htmlspecialchars($item['species_name']); ?></p>
                        
                        <div class="card-meta" style="margin-top: 12px; font-size: 14px; color: var(--on-surface-variant);">
                            <p><strong>Habitat:</strong> <?php echo htmlspecialchars($item['habitat']); ?></p>
                            <p><strong>Diet:</strong> <?php echo htmlspecialchars($item['dietary_category']); ?></p>
                        </div>

                        <div class="card-footer">
                            <a href="species.php?key=<?php echo htmlspecialchars($item['gbif_species_key']); ?>" class="btn-details" style="display: block; text-align: center;">View Details</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; padding: 60px 0; text-align: center;">
                    <span class="material-symbols-outlined" style="font-size: 48px; color: var(--outline); margin-bottom: 16px;">search_off</span>
                    <h3 style="font-family: var(--font-headline); font-size: 24px;">No matches found</h3>
                    <p style="color: var(--on-surface-variant); margin-top: 8px;">Try adjusting your filters or search terms.</p>
                    <a href="index.php" style="display: inline-block; margin-top: 24px; color: var(--primary); font-weight: 500;">View all species</a>
                </div>
            <?php endif; ?>
            <!-- Dynamic species card loop end -->

        </div>
        <!-- SPECIES GRID END -->

        <!-- PAGINATION START -->
        <div class="load-more-container">
            <button class="btn-load-more">
                <span class="material-symbols-outlined">expand_more</span>
                LOAD ARCHIVE CONTINUATION
            </button>
        </div>
        <!-- PAGINATION END -->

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