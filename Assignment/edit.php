<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'nav.php';
include 'db_config.php';

$conn = new mysqli("localhost","2441880","mx64s9","db2441880");
$cricketer = null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['search'])) {
        $name = $_POST['name'];
        $stmt = $conn->prepare("SELECT * FROM cricketers WHERE name LIKE ?");
        $searchTerm = "%" . $name . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        $cricketer = $result->fetch_assoc();
    } elseif (isset($_POST['save'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $role = $_POST['role'];
        $matches = $_POST['matches'];
        $strike_rate = $_POST['strike_rate'];
        $team = $_POST['team'];

        $stmt = $conn->prepare("UPDATE cricketers SET name=?, role=?, matches_played=?, strike_rate=?, team=? WHERE id=?");
        $stmt->bind_param("ssidsi", $name, $role, $matches, $strike_rate, $team, $id);
        if ($stmt->execute()) {
            $message = "Cricketer details updated successfully!";
        } else {
            $message = "Failed to update details. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Cricketer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"  crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Edit Cricketer</h2>
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="POST" class="mx-auto" style="max-width: 500px;">
            <div class="mb-3">
                <label for="search-name" class="form-label">Search Cricketer by Name</label>
                <input type="text" class="form-control" id="search-name" name="name" required>
                <button type="submit" name="search" class="btn btn-primary w-100 mt-3">Search</button>
            </div>
        </form>
        <?php if ($cricketer): ?>
            <form method="POST" class="mt-4">
                <input type="hidden" name="id" value="<?= $cricketer['id'] ?>">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= $cricketer['name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <input type="text" class="form-control" id="role" name="role" value="<?= $cricketer['role'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="matches" class="form-label">Matches Played</label>
                    <input type="number" class="form-control" id="matches" name="matches" value="<?= $cricketer['matches_played'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="strike_rate" class="form-label">Strike Rate</label>
                    <input type="number" step="0.01" class="form-control" id="strike_rate" name="strike_rate" value="<?= $cricketer['strike_rate'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="team" class="form-label">Team</label>
                    <input type="text" class="form-control" id="team" name="team" value="<?= $cricketer['team'] ?>" required>
                </div>
                <button type="submit" name="save" class="btn btn-success w-100">Save Changes</button>
            </form>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
