<?php
include 'db_config.php';

$conn = new mysqli("localhost","2441880","mx64s9","db2441880");

if (isset($_GET['query'])) {
    $query = "%" . $_GET['query'] . "%";
   $stmt = $conn->prepare("
        SELECT id, name, role, matches_played, strike_rate, team, notable_achievements, image
        FROM cricketers
        WHERE name LIKE ? OR role LIKE ?
    ");;
    $stmt->bind_param("s", $query);
    $stmt->execute();
    $result = $stmt->get_result();

    $names = [];
    while ($row = $result->fetch_assoc()) {
        $names[] = $row['name'];
    }

    echo json_encode($names);
}
?>
