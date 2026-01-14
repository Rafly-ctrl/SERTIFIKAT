<?php
require_once 'config.php';

$sql = "ALTER TABLE participants 
        ADD COLUMN lead_text VARCHAR(255) DEFAULT NULL,
        ADD COLUMN date_text VARCHAR(100) DEFAULT NULL,
        ADD COLUMN signature_text VARCHAR(100) DEFAULT NULL";

if ($conn->query($sql) === TRUE) {
    echo "Columns added successfully";
} else {
    echo "Error adding columns: " . $conn->error;
}
?>
