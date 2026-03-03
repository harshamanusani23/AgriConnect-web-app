<?php
include 'db.php';

$name = $_POST['name'];
$crop = $_POST['crop'];
$quantity = $_POST['quantity'];
$location = $_POST['location'];
$contact = $_POST['contact'];

$sql = "INSERT INTO farmers (name, crop, quantity, location, contact) 
        VALUES ('$name', '$crop', '$quantity', '$location', '$contact')";

if ($conn->query($sql) === TRUE) {
    echo "Farmer added successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
