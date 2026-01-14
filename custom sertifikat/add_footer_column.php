<?php
require_once 'config.php';

$sql = "ALTER TABLE participants ADD COLUMN footer_text VARCHAR(255) DEFAULT NULL";

if ($conn->query($sql) === TRUE) {
    echo "Footer column added successfully";
} else {
    echo "Error adding footer column: " . $conn->error;
}
?>
