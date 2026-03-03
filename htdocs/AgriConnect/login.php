<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("db.php");

echo "Debugging Start!<br>";

echo "<pre>";
print_r($_POST);
echo "</pre>";

// Ensure form submission is via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("❌ Error: No form submission detected.");
}

// Validate input fields
if (empty($_POST["email"]) || empty($_POST["password"]) || empty($_POST["userType"])) {
    die("❌ Error: Email, password, and user type are required.");
}

$email = trim($_POST["email"]);
$password = trim($_POST["password"]);
$userType = trim($_POST["userType"]); // Get user type from form

// Prepare SQL statement to check if user exists
$stmt = $conn->prepare("SELECT id, email, password, user_type FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch user data
    $user = $result->fetch_assoc();

    // Ensure correct user type
    if ($user["user_type"] !== $userType) {
        die("❌ Error: Incorrect user type. You cannot log in as " . htmlspecialchars($userType));
    }

    // Plain-text password check (for now)
    if ($password === $user["password"]) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["user_type"] = $user["user_type"];

        // Redirect based on user type
        if ($userType === "farmer") {
            header("Location: pesticides.html");
        } else {
            header("Location: customer.html");
        }
        exit();
    } else {
        die("❌ Error: Invalid password.");
    }
} else {
    die("❌ Error: Invalid email. No such user exists.");
}
?>
