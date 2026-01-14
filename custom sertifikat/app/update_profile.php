<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = trim($_POST['full_name']);

// Basic Validation
if (empty($full_name)) {
    echo "<script>alert('Nama tidak boleh kosong'); window.location='dashboard.php';</script>";
    exit();
}

// Prepare update query
$update_sql = "UPDATE users SET full_name = ? WHERE id = ?";
$params = [$full_name, $user_id];
$types = "si";

// Handle Avatar Upload
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['avatar']['name'];
    $filetype = $_FILES['avatar']['type'];
    $filesize = $_FILES['avatar']['size'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Format file tidak valid (Gunakan jpg, jpeg, png)'); window.location='dashboard.php';</script>";
        exit();
    }

    if ($filesize > 5 * 1024 * 1024) { // 5MB
        echo "<script>alert('Ukuran file terlalu besar (Max 5MB)'); window.location='dashboard.php';</script>";
        exit();
    }

    // Ensure upload dir exists
    $upload_dir = "../assets/uploads/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Generate unique name
    $new_filename = "avatar_" . $user_id . "_" . time() . "." . $ext;
    $destination = $upload_dir . $new_filename;

    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $destination)) {
        $update_sql = "UPDATE users SET full_name = ?, avatar = ? WHERE id = ?";
        $params = [$full_name, $new_filename, $user_id];
        $types = "ssi";
    } else {
        echo "<script>alert('Gagal mengupload gambar'); window.location='dashboard.php';</script>";
        exit();
    }
}

// Execute Update
$stmt = $conn->prepare($update_sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    // Update Session
    $_SESSION['full_name'] = $full_name;
    header("Location: dashboard.php");
} else {
    echo "Error updating profile: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
