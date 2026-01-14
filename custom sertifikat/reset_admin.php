<?php
require_once 'config.php';

$password = 'admin123';
$hashed = password_hash($password, PASSWORD_DEFAULT);
$username = 'admin';

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hashed, $username);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Password admin berhasil di-reset menjadi: <b>admin123</b>";
    } else {
        echo "Password sudah admin123 atau user admin belum ada.";
        // Try insert if not exists
        $conn->query("INSERT IGNORE INTO users (full_name, username, password, role) VALUES ('Administrator', 'admin', '$hashed', 'admin')");
        echo "<br>Jika belum ada, user admin telah dibuat.";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
<br>
<a href="login.php">Login Sekarang</a>
