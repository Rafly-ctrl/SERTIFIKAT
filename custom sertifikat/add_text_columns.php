<?php
require_once 'config.php';

$sql = "ALTER TABLE participants 
        ADD COLUMN title_text VARCHAR(255) DEFAULT NULL,
        ADD COLUMN subtitle_text VARCHAR(255) DEFAULT NULL,
        ADD COLUMN desc_text TEXT DEFAULT NULL";

if ($conn->query($sql) === TRUE) {
    echo "Columns added successfully";
} else {
    echo "Error adding columns: " . $conn->error;
}
?>
