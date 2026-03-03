<?php
include 'db.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = ($_GET['status'] === 'accepted') ? 'accepted' : 'denied';

    $stmt = $conn->prepare("UPDATE farmers SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo "Farmer status updated successfully!";
    } else {
        echo "Error updating farmer status.";
    }

    $stmt->close();
}

$conn->close();
?>
