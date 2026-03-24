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
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM cricketers WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Cricketer deleted successfully!";
        } else {
            $message = "Failed to delete cricketer. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Cricketer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Delete Cricketer</h2>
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
            <div class="mt-4">
                <h4>Are you sure you want to delete this cricketer?</h4>
                <p><strong>Name:</strong> <?= htmlspecialchars($cricketer['name']); ?></p>
                <p><strong>Role:</strong> <?= htmlspecialchars($cricketer['role']); ?></p>
                <p><strong>Matches Played:</strong> <?= htmlspecialchars($cricketer['matches_played']); ?></p>
                <p><strong>Strike Rate:</strong> <?= htmlspecialchars($cricketer['strike_rate']); ?></p>
                <p><strong>Team:</strong> <?= htmlspecialchars($cricketer['team']); ?></p>
                <p><img src="<?= htmlspecialchars($cricketer['image'] ?? 'placeholder.jpg'); ?>" alt="Cricketer Image" class="img-fluid" style="max-width: 150px;"></p>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $cricketer['id']; ?>">
                    <button type="submit" name="delete" class="btn btn-danger w-100">Delete Cricketer</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"  crossorigin="anonymous"></script>
</body>
</html>
