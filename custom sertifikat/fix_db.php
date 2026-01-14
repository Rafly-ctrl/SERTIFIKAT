<?php
require_once 'config.php';

echo "<h1>Database Fixer</h1>";

// 1. Check Users Table
$sql = "SHOW COLUMNS FROM users LIKE 'full_name'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<p>[FIXING] Kolom 'full_name' tidak ditemukan di tabel users.</p>";
    
    // Check if 'name' exists (from older schema)
    $checkOld = $conn->query("SHOW COLUMNS FROM users LIKE 'name'");
    if ($checkOld->num_rows > 0) {
        $sql = "ALTER TABLE users CHANGE COLUMN name full_name VARCHAR(100) NOT NULL";
        if ($conn->query($sql)) {
            echo "<p style='color:green'>[SUCCESS] Berhasil mengubah kolom 'name' menjadi 'full_name'.</p>";
        } else {
            echo "<p style='color:red'>[ERROR] Gagal mengubah kolom: " . $conn->error . "</p>";
        }
    } else {
        $sql = "ALTER TABLE users ADD COLUMN full_name VARCHAR(100) NOT NULL AFTER id";
        if ($conn->query($sql)) {
            echo "<p style='color:green'>[SUCCESS] Berhasil menambahkan kolom 'full_name'.</p>";
        } else {
            echo "<p style='color:red'>[ERROR] Gagal menambahkan kolom: " . $conn->error . "</p>";
        }
    }
} else {
    echo "<p style='color:blue'>[OK] Kolom 'full_name' sudah ada.</p>";
}

echo "<hr>";
echo "<p>Selesai. Silakan coba Register/Login kembali.</p>";
echo "<a href='index.php'>Kembali ke Beranda</a>";
?>
