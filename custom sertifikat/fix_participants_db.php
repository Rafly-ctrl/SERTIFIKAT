<?php
require_once 'config.php';

// Check if user_id column exists
$check = $conn->query("SHOW COLUMNS FROM participants LIKE 'user_id'");
if ($check->num_rows == 0) {
    if ($conn->query("ALTER TABLE participants ADD COLUMN user_id INT NULL AFTER id")) {
        echo "Berhasil menambahkan kolom user_id ke tabel participants.";
    } else {
        echo "Gagal: " . $conn->error;
    }
} else {
    echo "Kolom user_id sudah ada.";
}
?>
