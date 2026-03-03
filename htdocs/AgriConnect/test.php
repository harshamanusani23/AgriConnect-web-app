<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Debugging Start!<br>";

echo "<pre>";
print_r($_SERVER); // Shows request method
print_r($_POST);   // Shows received form data
echo "</pre>";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("❌ Error: No form submission detected.");
}

if (empty($_POST["email"]) || empty($_POST["password"])) {
    die("❌ Error: Email and password are required.");
}

echo "✅ Success! Form submitted correctly.";
?>
