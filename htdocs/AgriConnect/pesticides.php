<?php
// Enable debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json"); // Ensure JSON response

include("db.php");

// Fetch pesticides from database
$sql = "SELECT name, category, price, location, image FROM pesticides";
$result = $conn->query($sql);

$products = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Fix incorrect image URLs
        if (strpos($row["image"], "http") === 0) {
            // If it's an online URL, use as is
            $row["image"] = $row["image"];
        } else {
            // If it's a local file, add the correct path without "images/" folder
            $row["image"] = "http://localhost/AgriConnect/" . $row["image"];
        }
        $products[] = $row;
    }
} else {
    die(json_encode(["error" => "No products found in database."]));
}

// Return JSON response
echo json_encode($products);

$conn->close();
?>
