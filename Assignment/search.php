<?php 
session_start();
?>

<?php
include 'nav.php';
include 'db_config.php';

$conn = new mysqli("localhost","2441880","mx64s9","db2441880");
$whereClauses = [];
$params = [];
$types = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['name'])) {
        $whereClauses[] = "name LIKE ?";
        $params[] = "%" . $_POST['name'] . "%";
        $types .= 's';
    }
    if (!empty($_POST['role'])) {
        $whereClauses[] = "role = ?";
        $params[] = $_POST['role'];
        $types .= 's';
    }
    if (!empty($_POST['team'])) {
        $whereClauses[] = "team = ?";
        $params[] = $_POST['team'];
        $types .= 's';
    }

    if (isset($_POST['add_to_favorites'])) {
        $cricketer_id = $_POST['cricketer_id'];
        $username = $_SESSION['username'];
    
        $stmt = $conn->prepare("INSERT IGNORE INTO favorites (username, cricketer_id) VALUES (?, ?)");
        $stmt->bind_param("si", $username, $cricketer_id);
    
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Cricketer added to favorites!</div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to add to favorites. Please try again.</div>";
        }
    }
   
    $query = "SELECT * FROM cricketers";
    if ($whereClauses) {
        $query .= " WHERE " . implode(" AND ", $whereClauses);
    }

    $stmt = $conn->prepare($query);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Cricketers</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body class="text-center">

    <h2 class="mt-4">Search Cricketers</h2>

    <!-- Search Form -->
    <div class="container mt-5">
        <form method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter cricketer's name">
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role:</label>
                <select id="role" name="role" class="form-select">
                    <option value="">--Select Role--</option>
                    <option value="Batsman">Batsman</option>
                    <option value="Bowler">Bowler</option>
                    <option value="All-Rounder">All-Rounder</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="team" class="form-label">Team:</label>
                <input type="text" id="team" name="team" class="form-control" placeholder="Enter team name">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <!-- Search Results -->
    <div class="search-results">
        <?php if (isset($result)): ?>
            <h3 class="text-center">Search Results:</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        					
						<th>Name</th>
						<th>Role</th>
						<th>Matches Played</th>
						<th>Strike Rate</th>
						<th>Team</th>
						<th>Image</th>
						<?php if (isset($_SESSION['username'])): ?>
							<th>Favorites</th>
						<?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['role']); ?></td>
                            <td><?= htmlspecialchars($row['matches_played']); ?></td>
                            <td><?= htmlspecialchars($row['strike_rate']); ?></td>
                            <td><?= htmlspecialchars($row['team']); ?></td>
                            <td>
							<img src="<?= htmlspecialchars($row['image'] ?? 'images/placeholder.jpg'); ?>" 
								 alt="<?= htmlspecialchars($row['name']); ?>" 
								 style="max-width: 100px; height: auto; border-radius: 5px;">
							</td>

                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="cricketer_id" value="<?= $row['id']; ?>">
                                        <button type="submit" name="add_to_favorites" class="btn btn-success">Add to Favorites</button>
                                    </form>
                                </td>
                            
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        <?php else: ?>
            <p>No results found. Try a different search.</p>
        <?php endif; ?>
    </div>

    <!-- Footer Section -->
    <footer class="mt-5">
            <p>&copy; <?= date('Y'); ?> Legendary Cricketers Hub. All Rights Reserved.</p>
        </footer>
        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
