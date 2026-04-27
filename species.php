<?php
/**
 * SPECIES DETAIL PAGE
 * 
 * This page displays detailed information about a single species
 * and a list of all related field observations.
 */

require_once 'includes/db.php';

// Connect to database using PDO
$pdo = connectDB();

// Get the species unique key from the URL (e.g., species.php?key=2435035)
$key = isset($_GET['key']) ? $_GET['key'] : '';
$selected_species = null;
$observations = [];

if ($key !== '') {
    // 1. Fetch main species details using the unique GBIF key
    // We use a prepared statement to prevent SQL injection
    $stmt = $pdo->prepare("SELECT * FROM species WHERE gbif_species_key = ?");
    $stmt->execute([$key]);
    $selected_species = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. If the species exists, fetch all its associated observation records
    if ($selected_species) {
        $stmt = $pdo->prepare("SELECT * FROM observations WHERE gbif_species_key = ? ORDER BY observation_date DESC");
        $stmt->execute([$key]);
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