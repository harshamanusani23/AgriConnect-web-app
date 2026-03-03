<?php
include 'db.php'; // Ensure database connection is included

$result = $conn->query("SELECT id, name, crop, quantity, location, contact FROM farmers WHERE status = 'pending'");
$farmers = [];

while ($row = $result->fetch_assoc()) {
    $farmers[] = $row;
}

echo json_encode($farmers);

$conn->close();
?>
