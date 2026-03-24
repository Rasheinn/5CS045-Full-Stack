<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'nav.php';
include 'db_config.php';

$conn = new mysqli("localhost","2441880","mx64s9","db2441880");
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $matches = $_POST['matches'];
    $strike_rate = $_POST['strike_rate'];
    $team = $_POST['team'];
    $image = $_FILES['image']['name'];
    $image_path = "uploads/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
        $stmt = $conn->prepare("INSERT INTO cricketers (name, role, matches_played, strike_rate, team, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssids", $name, $role, $matches, $strike_rate, $team, $image_path);
        if ($stmt->execute()) {
            $message = "Cricketer added successfully!";
        } else {
            $message = "Failed to add cricketer. Please try again.";
        }
    } else {
        $message = "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Cricketer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Add Cricketer</h2>
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width: 500px;">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="Batsman">Batsman</option>
                    <option value="Bowler">Bowler</option>
                    <option value="All-Rounder">All-Rounder</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="matches" class="form-label">Matches Played</label>
                <input type="number" class="form-control" id="matches" name="matches" required>
            </div>
            <div class="mb-3">
                <label for="strike_rate" class="form-label">Strike Rate</label>
                <input type="number" step="0.01" class="form-control" id="strike_rate" name="strike_rate" required>
            </div>
            <div class="mb-3">
                <label for="team" class="form-label">Team</label>
                <input type="text" class="form-control" id="team" name="team" required>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image">
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Cricketer</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"  crossorigin="anonymous"></script>
</body>
</html>
