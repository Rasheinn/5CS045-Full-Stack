<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'nav.php';
include 'db_config.php';

$conn = new mysqli("localhost","2441880","mx64s9","db2441880");

// Fetches the logged-in user's favorite cricketers
$username = $_SESSION['username'];
$stmt = $conn->prepare("
    SELECT c.name, c.role, c.matches_played, c.strike_rate, c.team, c.image 
    FROM favorites f 
    JOIN cricketers c ON f.cricketer_id = c.id 
    WHERE f.username = ?
");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorite Cricketers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Favorite Cricketers</h2>
        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Matches Played</th>
                        <th>Strike Rate</th>
                        <th>Team</th>
                        <th>Image</th>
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
                            <td><img src="<?= htmlspecialchars($row['image'] ?? 'placeholder.jpg'); ?>" alt="Image" style="max-width: 100px;"></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center mt-4">You have no favorite cricketers yet.</p>
        <?php endif; ?>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
