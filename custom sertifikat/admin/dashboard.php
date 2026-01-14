<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

// Handle Delete Participant
if (isset($_GET['delete_participant'])) {
    $id = $_GET['delete_participant'];
    $stmt = $conn->prepare("DELETE FROM participants WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

// Handle Delete User
if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    
    // Prevent deleting self or other admins
    $check = $conn->query("SELECT role FROM users WHERE id = $id")->fetch_assoc();
    if ($check && $check['role'] !== 'admin') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: dashboard.php");
    exit();
}

// Fetch Participants
$participants = $conn->query("SELECT * FROM participants ORDER BY generated_at DESC");

// Fetch Users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .table-container {
            overflow-x: auto;
            margin-top: 1rem;
            margin-bottom: 3rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #f3f4f6;
            font-weight: 600;
            color: #374151;
        }
        tr:hover { background: #f9fafb; }
        .data-card {
            max-width: 1200px;
        }
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
            background: #ef4444;
            color: white;
            border-radius: 4px;
            text-decoration: none;
        }
        .btn-sm:hover { background: #dc2626; }
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #111827;
            border-left: 4px solid var(--primary);
            padding-left: 1rem;
        }
        .badge {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-admin { background: #fee2e2; color: #991b1b; }
        .badge-user { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Dashboard Admin</h1>
            <a href="../logout.php" class="btn btn-secondary" style="width: auto;">Logout</a>
        </div>
        
        <div class="card data-card">
            
            <!-- SECTION 1: REGISTERED USERS -->
            <h2 class="section-title">Data User Terdaftar</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users->num_rows > 0): ?>
                            <?php while($row = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td>
                                        <?php 
                                            // Handle missing full_name column gracefully just in case
                                            echo htmlspecialchars($row['full_name'] ?? $row['username']); 
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($row['role'] == 'admin') ? 'badge-admin' : 'badge-user'; ?>">
                                            <?php echo strtoupper($row['role']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <?php if ($row['role'] !== 'admin'): ?>
                                            <a href="dashboard.php?delete_user=<?php echo $row['id']; ?>" class="btn-sm" onclick="return confirm('Hapus user ini? Semua project dia akan hilang!')">Hapus</a>
                                        <?php else: ?>
                                            <span style="color: #ccc; font-size: 0.8rem;">Protected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center;">Belum ada user.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- SECTION 2: PUBLIC PARTICIPANTS -->
            <h2 class="section-title" style="margin-top: 3rem;">Data Peserta (Form Publik)</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Instansi</th>
                            <th>Peran</th>
                            <th>Waktu Generate</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($participants->num_rows > 0): ?>
                            <?php while($row = $participants->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['institution']); ?></td>
                                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                                    <td><?php echo $row['generated_at']; ?></td>
                                    <td>
                                        <a href="dashboard.php?delete_participant=<?php echo $row['id']; ?>" class="btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center;">Belum ada data.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</body>
</html>
