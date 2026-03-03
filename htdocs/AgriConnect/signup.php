<?php
include 'db.php'; // Database connection

$userType = $_POST['userType'];
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Secure password hashing

$sql = "INSERT INTO users (user_type, name, email, password) VALUES ('$userType', '$name', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Account created successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
