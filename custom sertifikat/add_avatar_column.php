<?php
require_once 'config.php';

// Add avatar column to users table
$sql = "ALTER TABLE users ADD COLUMN avatar VARCHAR(255) DEFAULT NULL AFTER role";

if ($conn->query($sql) === TRUE) {
    echo "Column 'avatar' added successfully to 'users' table.";
} else {
    // Check if duplicate column error
    if (strpos($conn->error, "Duplicate column name") !== false) {
        echo "Column 'avatar' already exists.";
    } else {
        echo "Error altering table: " . $conn->error;
    }
}

$conn->close();
?>
