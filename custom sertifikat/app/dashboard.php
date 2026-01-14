<?php
session_start();
require_once '../config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Fetch latest user data
$stmt = $conn->prepare("SELECT full_name, role, avatar FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$full_name = $user['full_name']; // Update local variable
$role_label = ucfirst($user['role']) . ' Account';
$avatar = $user['avatar'];

// Handle New Custom Project Creation (existing logic)
if (isset($_POST['create_project'])) {
    // Simplified: Just one blank template
    $title = isset($_POST['project_title']) && !empty($_POST['project_title']) ? $_POST['project_title'] : "Sertifikat Baru " . date("d/m H:i");
    $template = 'custom';
    
    // Blank Canvas Defaults
    $defaults = [
        ['id' => 't1', 'type' => 'text', 'text' => $full_name, 'x' => 400, 'y' => 300, 'size' => 40, 'color' => '#333333', 'family' => "'Open Sans', sans-serif"]
    ];

    $default_data = json_encode(['elements' => $defaults]); 
    
    $stmt = $conn->prepare("INSERT INTO projects (user_id, title, template_style, design_data) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $title, $template, $default_data);
    $stmt->execute();
    $new_id = $stmt->insert_id;
    $stmt->close();
    
    header("Location: editor.php?id=" . $new_id);
    exit();
}

// Fetch Custom Projects
$stmt = $conn->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY updated_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$projects = $stmt->get_result();

// Fetch Instant Certificates
$stmt = $conn->prepare("SELECT * FROM participants WHERE user_id = ? ORDER BY generated_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$instants = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo htmlspecialchars($full_name); ?></title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .avatar-img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; }
        .edit-profile-btn { 
            font-size: 0.75rem; color: #6366f1; cursor: pointer; margin-top: 4px; display: inline-block; 
            text-decoration: none; border-bottom: 1px dashed #6366f1; 
        }
        .edit-profile-btn:hover { color: #4338ca; border-color: #4338ca; }
    </style>
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header">
        <div class="logo-mobile">Studio Sertifikat</div>
        <button class="menu-toggle" onclick="toggleSidebar()">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
        </button>
    </div>

    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="user-profile">
                <div class="avatar">
                    <?php if (!empty($avatar) && file_exists("../assets/uploads/" . $avatar)): ?>
                        <img src="../assets/uploads/<?php echo htmlspecialchars($avatar); ?>" alt="Profile" class="avatar-img">
                    <?php else: ?>
                        <?php echo strtoupper(substr($full_name, 0, 1)); ?>
                    <?php endif; ?>
                </div>
                <div class="user-info">
                    <div style="font-weight: 700; color: white;"><?php echo htmlspecialchars($full_name); ?></div>
                    <div style="font-size: 0.8rem; color: #94a3b8; margin-bottom: 2px;"><?php echo $role_label; ?></div>
                    <a href="#" onclick="document.getElementById('profileModal').style.display='flex'; return false;" class="edit-profile-btn">Edit Profil</a>
                </div>
            </div>
            
            <nav class="nav-menu">
                <!-- Proyek Custom Button (Default Active) -->
                <a href="#" class="nav-item active" onclick="switchTab(this, 'custom'); toggleSidebar(); return false;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Proyek Custom
                </a>
                
                <!-- Sertifikat Instan Button -->
                <a href="#" class="nav-item" onclick="switchTab(this, 'instant'); toggleSidebar(); return false;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Sertifikat Instan
                </a>
            </nav>

            <a href="../logout.php" class="nav-item" style="margin-top: auto; color: #ef4444;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar
            </a>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.75rem; background: linear-gradient(to right, #ffffff 0%, #a5b4fc 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -1px;">
                Halo, <?php echo htmlspecialchars($full_name); ?>! <span style="-webkit-text-fill-color: initial;">✨</span>
            </h1>
            <p style="color: #94a3b8; margin-bottom: 3.5rem; font-size: 1.15rem; line-height: 1.6; max-width: 600px;">
                Eksplorasi kreativitas tanpa batas. Kelola seluruh aset sertifikat dan proyek desain Anda dalam satu <i>workspace</i> yang terintegrasi dan profesional.
            </p>

            <!-- Content Area -->
            <div id="area-custom" class="tab-area">
                <div class="dashboard-grid">
                    <!-- Create New -->
                    <div class="clean-card create-dashed" onclick="document.getElementById('newModal').style.display='flex'">
                        <div class="create-icon">+</div>
                        <div style="font-weight: 600; color: #cbd5e1; font-size: 1.1rem;">Buat Desain Baru</div>
                    </div>

                    <!-- Custom Projects -->
                     <?php 
                     $projects->data_seek(0); // Reset pointer 
                     while($row = $projects->fetch_assoc()): 
                     ?>
                        <div class="clean-card">
                            <div class="card-preview">
                                <div style="font-size: 3rem; color: <?php echo $row['theme_color']; ?>; opacity: 0.8; font-family: 'Great Vibes', cursive;">Aa</div>
                                <div style="position: absolute; top: 15px; right: 15px; background:rgba(255,255,255,0.1); backdrop-filter:blur(5px); padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight:600; color: #cbd5e1; border: 1px solid rgba(255,255,255,0.1);">
                                    <?php echo ucfirst($row['template_style']); ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="card-title"><?php echo htmlspecialchars($row['title']); ?></div>
                                <div class="card-meta">Edited <?php echo date("d M", strtotime($row['updated_at'])); ?></div>
                                <div style="display: flex; gap: 10px; margin-top: 10px;">
                                    <a href="editor.php?id=<?php echo $row['id']; ?>" class="btn-action" style="flex: 1; text-align: center;">Edit Canvas</a>
                                    <a href="delete_project.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus proyek ini? Data desain akan hilang permanen.');" class="btn-action" style="width: 40px; background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); display: flex; align-items: center; justify-content: center; padding: 0;">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div id="area-instant" class="tab-area" style="display: none;">
                <div class="dashboard-grid">
                    <!-- Create New -->
                    <a href="instant_create.php" class="clean-card create-dashed" style="text-decoration: none;">
                        <div class="create-icon">⚡</div>
                        <div style="font-weight: 600; color: #cbd5e1; font-size: 1.1rem;">Buat Sertifikat Cepat</div>
                    </a>

                    <!-- Instant History -->
                    <?php 
                     $instants->data_seek(0);
                     while($row = $instants->fetch_assoc()): 
                     ?>
                        <div class="clean-card">
                            <div class="card-preview">
                                <div style="font-size: 3rem; color: #f59e0b; opacity: 0.8;">★</div>
                                <div style="position: absolute; top: 15px; right: 15px; background:rgba(255,255,255,0.1); backdrop-filter:blur(5px); padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight:600; color: #cbd5e1; border: 1px solid rgba(255,255,255,0.1);">
                                    <?php echo ucfirst($row['template_style']); ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="card-title"><?php echo htmlspecialchars($row['name']); ?></div>
                                <div class="card-meta"><?php echo htmlspecialchars($row['role']); ?> • <?php echo date("d M", strtotime($row['generated_at'])); ?></div>
                                <div style="display: flex; gap: 10px; margin-top: 10px;">
                                    <a href="instant_view.php?id=<?php echo $row['id']; ?>" class="btn-action" style="flex: 1; text-align: center;">Lihat File</a>
                                    <a href="delete_certificate.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus sertifikat ini? Data tidak bisa dikembalikan.');" class="btn-action" style="width: 40px; background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); display: flex; align-items: center; justify-content: center; padding: 0;">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

        </main>
    </div>

    <!-- Modal for New Custom Project -->
    <div id="newModal" class="modal" onclick="if(event.target === this) this.style.display='none'">
        <div class="modal-content">
            <h3 style="margin-bottom: 2rem; font-size: 1.5rem;">Mulai Proyek Desain</h3>
            <form method="POST">
                <input type="hidden" name="create_project" value="1">
                <input type="hidden" name="template" value="custom"> 
                
                <div class="form-group">
                    <label style="color: #cbd5e1; margin-bottom: 0.5rem; display: block;">Nama Proyek</label>
                    <input type="text" name="project_title" placeholder="Contoh: Sertifikat Webinar 2024" style="width: 100%; padding: 1rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 12px; font-size: 1rem;" required>
                </div>

                <div style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2); padding: 1rem; border-radius: 12px; margin: 1.5rem 0; color: #a5b4fc; font-size: 0.9rem; line-height: 1.5;">
                    💡 Anda akan diarahkan ke editor kosong. Gunakan fitur <strong>Pencarian Aset</strong> dan <strong>Teks</strong> untuk mendesain sertifikat dari nol sesuai keinginan Anda.
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="button" class="btn btn-secondary btn-full" onclick="document.getElementById('newModal').style.display='none'" style="background: rgba(255,255,255,0.05); border:none; color: white;">Batal</button>
                    <button type="submit" class="btn btn-full" style="background: #6366f1; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);">Buat Canvas Kosong &rarr;</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Edit Profile -->
    <div id="profileModal" class="modal" onclick="if(event.target === this) this.style.display='none'">
        <div class="modal-content">
            <h3 style="margin-bottom: 2rem; font-size: 1.5rem;">Edit Profil</h3>
            <form action="update_profile.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group" style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 100px; height: 100px; background: #334155; border-radius: 50%; margin: 0 auto 1rem; overflow: hidden; display: flex; align-items: center; justify-content: center; border: 2px solid #6366f1;">
                         <?php if (!empty($avatar) && file_exists("../assets/uploads/" . $avatar)): ?>
                            <img src="../assets/uploads/<?php echo htmlspecialchars($avatar); ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <span style="font-size: 2.5rem; color: white;"><?php echo strtoupper(substr($full_name, 0, 1)); ?></span>
                        <?php endif; ?>
                    </div>
                    <label style="cursor: pointer; background: rgba(99, 102, 241, 0.1); color: #818cf8; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.9rem;">
                        Upload Foto Baru
                        <input type="file" name="avatar" accept="image/*" style="display: none;">
                    </label>
                </div>

                <div class="form-group">
                    <label style="color: #cbd5e1; margin-bottom: 0.5rem; display: block;">Nama Lengkap</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" style="width: 100%; padding: 1rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 12px; font-size: 1rem;" required>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="button" class="btn btn-secondary btn-full" onclick="document.getElementById('profileModal').style.display='none'" style="background: rgba(255,255,255,0.05); border:none; color: white;">Batal</button>
                    <button type="submit" class="btn btn-full" style="background: #6366f1; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(el, areaId) {
            // Remove active from all nav items
            document.querySelectorAll('.nav-item').forEach(t => t.classList.remove('active'));
            // Add active to clicked sidebar item
            if(el) el.classList.add('active');
            
            // Hide all areas
            document.querySelectorAll('.tab-area').forEach(a => a.style.display = 'none');
            // Show target
            document.getElementById('area-' + areaId).style.display = 'block';
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        // Check URL param for tab
        window.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            if(tab === 'instant') {
                const navItem = document.querySelectorAll('.nav-item')[1]; // Second item is instant
                switchTab(navItem, 'instant');
            }
        });
    </script>
</body>
</html>
</html>
