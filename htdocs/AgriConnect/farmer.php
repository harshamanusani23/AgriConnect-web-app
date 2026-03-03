<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json"); // Send JSON response

include("db.php");

// Fetch all farmers with their crops
$sql = "SELECT name, crop, quantity, price FROM users WHERE user_type = 'farmer'";
$result = $conn->query($sql);

$farmers = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $farmers[] = $row;
    }
}

// Return JSON response
echo json_encode($farmers);

$conn->close();
?>
