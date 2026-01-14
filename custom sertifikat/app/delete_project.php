<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$project_id = intval($_GET['id']);

// Securely delete only if it belongs to the logged-in user
$stmt = $conn->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $project_id, $user_id);

if ($stmt->execute()) {
    // Success
    $status = "deleted";
} else {
    // Error
    $status = "error";
}

$stmt->close();
$conn->close();

// Redirect back to the dashboard (custom tab is default)
header("Location: dashboard.php?msg=" . $status);
exit();
?>
