<?php
/**
 * ADD OBSERVATION PAGE
 * 
 * This page provides a form to submit new mammal sightings to the database.
 * It includes server-side validation and secure database insertion.
 */

require_once 'includes/db.php';

// Connect to database using PDO
$pdo = connectDB();

$message = '';
$error = '';

// Fetch the list of species for the dropdown menu
$stmt = $pdo->query("SELECT gbif_species_key, common_name FROM species ORDER BY common_name ASC");
$species_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Process the form submission (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and capture inputs
    $species_key = $_POST['species_key'] ?? '';
    $locality = !empty($_POST['locality']) ? trim($_POST['locality']) : null;
    $count = !empty($_POST['count']) ? (int)$_POST['count'] : null;
    $lat = $_POST['latitude'] ?? '';
    $lng = $_POST['longitude'] ?? '';
    $date = !empty($_POST['date']) ? $_POST['date'] : null;

    // Basic server-side validation
    if (empty($species_key) || empty($lat) || empty($lng)) {
        $error = "Species, Latitude, and Longitude are required fields.";
    } else {
        try {
            // Prepare the SQL statement for secure insertion
            $sql = "INSERT INTO observations (gbif_species_key, locality, individual_count, latitude, longitude, observation_date) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // Execute the query with the provided parameters
            $stmt->execute([$species_key, $locality, $count, $lat, $lng, $date]);
            
            $message = "Observation added successfully.";
        } catch (PDOException $e) {
            // Display a generic error message to the user
            $error = "An error occurred while saving the observation. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Add New Observation | Scottish Mammal Observations</title>
    
    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- CUSTOM STYLES -->
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 32px;
            border: 1px solid var(--outline-variant);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-family: var(--font-label);
            font-size: 12px;
            color: var(--on-surface-variant);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--outline);
            font-family: var(--font-body);
            font-size: 16px;
            border-radius: 4px;
        }
        .btn-submit {
            background-color: var(--primary);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .btn-submit:hover {
            opacity: 0.9;
        }
        .alert {
            padding: 16px;
            margin-bottom: 24px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #e6f4ea;
            color: #1e7e34;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #fce8e6;
            color: #d93025;
            border: 1px solid #fad2cf;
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
        .success-links {
            margin-top: 16px;
            display: flex;
            gap: 16px;
        }
        .success-links a {
            color: var(--primary);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <header class="main-header">
        <nav class="container nav-bar">
            <div class="nav-brand">Scottish Mammal Observations</div>
            <div class="nav-links">
                <a class="nav-link" href="index.php">Species Index</a>
                <a class="nav-link" href="map.php">Map View</a>
            </div>
        </nav>
    </header>

    <main class="container main-content">
        <a href="index.php" class="back-link">
            <span class="material-symbols-outlined">arrow_back</span>
            Back to list
        </a>

        <section class="page-header">
            <h1 class="page-title">Add New Observation</h1>
            <p class="page-description">Record a new field observation into the institutional database.</p>
        </section>

        <div class="form-container">
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($message); ?>
                    <div class="success-links">
                        <a href="map.php">View Map</a>
                        <a href="index.php">Back to Species List</a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="add-observation.php">
                <div class="form-group">
                    <label for="species_key">Species *</label>
                    <select name="species_key" id="species_key" class="form-control" required>
                        <option value="">-- Select Species --</option>
                        <?php foreach ($species_list as $s): ?>
                            <option value="<?php echo htmlspecialchars($s['gbif_species_key']); ?>">
                                <?php echo htmlspecialchars($s['common_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="locality">Locality</label>
                    <input type="text" name="locality" id="locality" class="form-control" placeholder="e.g. Cairngorms National Park">
                </div>

                <div class="form-group">
                    <label for="count">Individual Count</label>
                    <input type="number" name="count" id="count" class="form-control" min="1">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label for="latitude">Latitude *</label>
                        <input type="number" name="latitude" id="latitude" class="form-control" step="0.0001" required placeholder="e.g. 57.0768">
                    </div>
                    <div class="form-group">
                        <label for="longitude">Longitude *</label>
                        <input type="number" name="longitude" id="longitude" class="form-control" step="0.0001" required placeholder="e.g. -3.5186">
                    </div>
                </div>

                <div class="form-group">
                    <label for="date">Observation Date</label>
                    <input type="date" name="date" id="date" class="form-control">
                </div>

                <button type="submit" class="btn-submit">Save Observation</button>
            </form>
        </div>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p class="footer-text">&copy; <?php echo date('Y'); ?> Scottish Mammal Observations. Institutional Field Journal.</p>
        </div>
    </footer>

</body>
</html>
