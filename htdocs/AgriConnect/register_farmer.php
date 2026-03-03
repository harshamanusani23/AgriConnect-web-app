<?php
include 'db.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $crop = $_POST['crop'];
    $quantity = $_POST['quantity'];
    $location = $_POST['location'];
    

    // Insert data into farmers table
    $stmt = $conn->prepare("INSERT INTO farmers (name, crop, quantity, location, contact) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $crop, $quantity, $location, $contact);

    if ($stmt->execute()) {
        echo "Farmer registered successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
