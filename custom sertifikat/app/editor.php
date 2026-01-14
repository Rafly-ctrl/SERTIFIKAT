<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Get Project Data
$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();

if (!$project) {
    die("Project not found or access denied.");
}

// Handle Save AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_design'])) {
    $design_data = $_POST['design_data'];
    
    $update = $conn->prepare("UPDATE projects SET design_data = ? WHERE id = ?");
    $update->bind_param("si", $design_data, $id);
    
    if ($update->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}

$design = json_decode($project['design_data'], true);

// Migration
if (isset($design['texts']) && !isset($design['elements'])) {
    $design['elements'] = array_map(function($t) {
        $t['type'] = 'text';
        return $t;
    }, $design['texts']);
    unset($design['texts']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sertifikat - <?php echo htmlspecialchars($project['title']); ?></title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cinzel:wght@400;700&family=Dancing+Script:wght@400;700&family=Great+Vibes&family=Inter:wght@400;600&family=Lato:wght@300;400;700&family=Lora:ital,wght@0,400;0,700;1,400&family=Merriweather:wght@300;400;700&family=Montserrat:wght@400;700&family=Nunito:wght@300;400;700&family=Open+Sans:wght@400;600&family=Parisienne&family=Pinyon+Script&family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --bg-dark: #0f172a;
            --panel-bg: #1e293b;
            --border: rgba(255,255,255,0.1);
            --text-muted: #94a3b8;
        }
        body { 
            overflow: hidden; 
            height: 100vh; 
            display: flex; 
            flex-direction: column; 
            background: var(--bg-dark); 
            color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }
        
        /* Premium Toolbar */
        .toolbar {
            height: 70px;
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 50;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .toolbar-title { 
            font-weight: 500; 
            font-size: 1rem; 
            display: flex; 
            align-items: center; 
            gap: 1.2rem; 
            color: #e2e8f0; 
        }
        
        .back-btn { 
            width: 40px; height: 40px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            color: #cbd5e1; 
            text-decoration: none; 
            transition: all 0.2s ease; 
        }
        .back-btn:hover { 
            background: rgba(255,255,255,0.1); 
            border-color: rgba(255,255,255,0.2);
            color: white; 
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
        }

        .title-group {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        .breadcrumb { font-size: 0.75rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .project-name { font-size: 1.1rem; font-weight: 700; color: white; letter-spacing: -0.5px; }

        /* Premium Buttons */
        .btn-group { display: flex; gap: 0.8rem; }
        
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .btn-save {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        .btn-save:hover { box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); transform: translateY(-1px); }
        .btn-save:active { transform: translateY(0); }
        
        .btn-download {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }
        .btn-download:hover { box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transform: translateY(-1px); }
        .btn-download:active { transform: translateY(0); }

        /* Editor Layout */
        .editor-container { display: flex; flex: 1; height: calc(100vh - 70px); }
        
        .sidebar-editor {
            width: 320px;
            background: var(--panel-bg);
            border-right: 1px solid var(--border);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            z-index: 40;
            box-shadow: 4px 0 24px rgba(0,0,0,0.2);
            overflow-y: auto;
        }
        
        .section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 0.8rem;
            font-weight: 700;
        }

        /* Canvas */
        .canvas-area {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: auto;
            position: relative;
            background: radial-gradient(#334155 1px, transparent 1px);
            background-size: 24px 24px;
            background-color: #0f172a;
        }
        #certificate-canvas {
            width: 800px;
            height: 600px;
            background: white;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            position: relative;
            background-size: cover;
            background-position: center;
            /* No transition during drag */
        }
        
        /* Draggable Elements */
        .draggable-text, .draggable-image {
            position: absolute;
            cursor: move;
            user-select: none;
            transition: outline 0.1s;
        }
        .draggable-text:hover, .draggable-text.active { 
            outline: 2px dashed var(--primary); 
            background: rgba(99, 102, 241, 0.05); 
        }
        .draggable-image:hover, .draggable-image.active { outline: 2px dashed var(--primary); }
        
        /* Resize Handles */
        .resize-handle {
            width: 10px; height: 10px;
            background: white;
            border: 1px solid var(--primary);
            position: absolute;
            border-radius: 50%;
            z-index: 100;
            display: none;
        }
        .active .resize-handle { display: block; }
        .handle-nw { top: -6px; left: -6px; cursor: nw-resize; }
        .handle-ne { top: -6px; right: -6px; cursor: ne-resize; }
        .handle-se { bottom: -6px; right: -6px; cursor: se-resize; }
        .handle-sw { bottom: -6px; left: -6px; cursor: sw-resize; }
        
        /* Form Elements */
        .control-group { margin-bottom: 1rem; }
        .control-group label { display: block; font-size: 0.85rem; margin-bottom: 0.4rem; color: #cbd5e1; font-weight: 500; }
        
        input, select {
            background: #0f172a; 
            border: 1px solid #334155; 
            color: white; 
            border-radius: 6px; 
            padding: 0.7rem; 
            width: 100%;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        input:focus, select:focus {
            background: #1e293b; border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        /* Asset Grid */
        .asset-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.6rem;
            max-height: 220px;
            overflow-y: auto;
            padding-right: 5px;
        }
        .asset-item {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.6rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            aspect-ratio: 1;
        }
        .asset-item:hover { background: rgba(99, 102, 241, 0.15); border-color: var(--primary); transform: translateY(-2px); }
        .asset-item svg { width: 100%; height: auto; max-width: 32px; fill: white; opacity: 0.8; }

        /* Tabs */
        .tabs { display: flex; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .tab-btn { 
            flex: 1;
            background: transparent; 
            border: none; 
            color: var(--text-muted); 
            font-weight: 600; 
            cursor: pointer; 
            padding-bottom: 0.5rem;
            border-bottom: 2px solid transparent;
            transition: 0.2s;
        }
        .tab-btn.active { color: var(--primary); border-bottom-color: var(--primary); }

        /* Secondary Buttons */
        .btn-outline {
            background: transparent;
            border: 1px solid #475569;
            color: #e2e8f0;
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
            font-size: 0.85rem;
        }
        .btn-outline:hover { background: #334155; border-color: #64748b; }
        
        .btn-danger { background: #ef4444; color: white; border: none; width: 100%; padding: 0.8rem; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .btn-danger:hover { background: #dc2626; }

        /* Backgrounds */
        .bg-classic { background-image: url('https://img.freepik.com/free-vector/elegant-white-gold-certificate-template_1017-23576.jpg'); }
        .bg-modern { background-image: url('https://img.freepik.com/free-vector/flat-modern-certificate-template_23-2148882705.jpg'); } 
        .bg-fancy { background-image: url('https://img.freepik.com/free-vector/gradient-geometric-shapes-certificate-template_23-2149463518.jpg'); }
        .bg-custom { background-color: white; background-image: none; border: none; }
    </style>
</head>
<body>

<div class="toolbar">
    <div class="toolbar-title">
        <a href="dashboard.php" class="back-btn" title="Kembali ke Dashboard">
            <svg style="width:20px;height:20px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        </a>
        <div style="height: 24px; width: 1px; background: rgba(255,255,255,0.1);"></div>
        <div class="title-group">
            <span class="breadcrumb">Editor</span>
            <span class="project-name"><?php echo htmlspecialchars($project['title']); ?></span>
        </div>
    </div>
    <div class="btn-group">
        <button id="saveBtn" class="btn-action btn-save">
           <svg style="width:18px;height:18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
           Simpan
        </button>
        <button id="downloadBtn" class="btn-action btn-download">
           <svg style="width:18px;height:18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
           Download PDF
        </button>
    </div>
</div>

<div class="editor-container">
    <div class="sidebar-editor">
        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" onclick="switchSidebar('create')">Tambah</button>
            <button class="tab-btn" onclick="switchSidebar('edit')">Properti</button>
        </div>

        <div id="panel-create">
            <div class="control-group">
                <div class="section-title">Pencarian Aset</div>
                <input type="text" id="searchAsset" placeholder="Cari: pita, lencana, garis..." autocomplete="off">
            </div>
            
            <div class="section-title" style="margin-top: 1.5rem;">Ornamen</div>
            <div class="asset-grid" id="assetGrid">
                <!-- Assets Injected by JS -->
            </div>
            
            <div class="section-title" style="margin-top: 1.5rem;">Elemen Dasar</div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                 <button class="btn-outline" onclick="addText('Teks', 24)">+ Teks Biasa</button>
                 <button class="btn-outline" onclick="addText('Nama Peserta', 40, true)">+ Nama</button>
                 <button class="btn-outline" onclick="addText('Instansi', 20)">+ Instansi</button>
                 <button class="btn-outline" onclick="addAsset(assets[3])">+ Bunga</button>
            </div>
        </div>

        <div id="panel-edit" style="display: none;">
            <div id="no-selection" style="text-align: center; color: var(--text-muted); padding: 3rem 1rem; border: 2px dashed rgba(255,255,255,0.05); border-radius: 8px;">
                <p>Klik elemen di canvas untuk mengedit.</p>
            </div>

            <div id="edit-controls" style="display: none;">
                <div class="control-group">
                    <div class="section-title">Tipe Elemen</div>
                    <div id="elementTypeDisplay" style="color: var(--primary); font-weight: 700; margin-bottom: 0.5rem;">TEXT</div>
                </div>

                <!-- Text Specific -->
                <div id="text-props">
                     <div class="control-group">
                        <label>Konten Teks</label>
                        <textarea id="textContent" rows="3" style="resize:vertical;"></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 0.8rem; align-items: end;">
                        <div class="control-group">
                            <label>Warna</label>
                            <input type="color" id="textColor" style="height: 42px; padding: 2px; width: 100%;">
                        </div>
                        <div class="control-group">
                            <label>Jenis Font</label>
                            <select id="textFamily" style="font-family: 'Inter', sans-serif;">
                                <optgroup label="Script / Tulisan Tangan">
                                    <option value="'Great Vibes', cursive" style="font-family: 'Great Vibes', cursive;">Great Vibes</option>
                                    <option value="'Alex Brush', cursive" style="font-family: 'Alex Brush', cursive;">Alex Brush</option>
                                    <option value="'Dancing Script', cursive" style="font-family: 'Dancing Script', cursive;">Dancing Script</option>
                                    <option value="'Pinyon Script', cursive" style="font-family: 'Pinyon Script', cursive;">Pinyon Script</option>
                                    <option value="'Parisienne', cursive" style="font-family: 'Parisienne', cursive;">Parisienne</option>
                                </optgroup>
                                <optgroup label="Serif / Klasik">
                                    <option value="'Playfair Display', serif" style="font-family: 'Playfair Display', serif;">Playfair Display</option>
                                    <option value="'Cinzel', serif" style="font-family: 'Cinzel', serif;">Cinzel (Roman)</option>
                                    <option value="'Merriweather', serif" style="font-family: 'Merriweather', serif;">Merriweather</option>
                                    <option value="'Lora', serif" style="font-family: 'Lora', serif;">Lora</option>
                                    <option value="'Roboto Slab', serif" style="font-family: 'Roboto Slab', serif;">Roboto Slab</option>
                                </optgroup>
                                <optgroup label="Sans-Serif / Modern">
                                    <option value="'Open Sans', sans-serif" style="font-family: 'Open Sans', sans-serif;">Open Sans</option>
                                    <option value="'Montserrat', sans-serif" style="font-family: 'Montserrat', sans-serif;">Montserrat</option>
                                    <option value="'Lato', sans-serif" style="font-family: 'Lato', sans-serif;">Lato</option>
                                    <option value="'Poppins', sans-serif" style="font-family: 'Poppins', sans-serif;">Poppins</option>
                                    <option value="'Nunito', sans-serif" style="font-family: 'Nunito', sans-serif;">Nunito</option>
                                    <option value="'Inter', sans-serif" style="font-family: 'Inter', sans-serif;">Inter</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Image/Icon Specific -->
                <div id="image-props" style="display: none;">
                    <div class="control-group">
                         <label>Warna Ikon</label>
                         <input type="color" id="imgColor" style="height: 42px; padding: 2px; width: 100%;">
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem; font-style: italic;">* Warna hanya berlaku untuk ikon SVG.</p>
                </div>

                <div style="margin-top: 3rem; pt: 1rem; border-top: 1px solid var(--border);">
                    <button class="btn-danger" onclick="deleteActive()">
                        Hapus Elemen
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="canvas-area">
        <div id="certificate-canvas" class="bg-<?php echo $project['template_style']; ?>"></div>
    </div>
</div>

<script>
    const canvas = document.getElementById('certificate-canvas');
    let designData = <?php echo json_encode($design); ?>;
    let activeElementId = null;
    
    // Ensure elements array exists
    if (!designData.elements) designData.elements = [];

    // --- ASSET LIBRARY (SVG PATHS) ---
    // --- ASSET LIBRARY (SVG PATHS) ---
    // Premium Assets for Certificates
    const assets = [
        // --- MEDALS & BADGES ---
        { id: 'badge_star', name: 'Lencana Bintang Star Badge', svg: '<svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/></svg>'}, 
        { id: 'badge_poly', name: 'Lencana Poligon Polygon Badge', svg: '<svg viewBox="0 0 24 24"><path d="M22 12l-4.6 9h-10.8L2 12l4.6-9h10.8L22 12z" fill="currentColor"/></svg>' },
        { id: 'badge_rosette', name: 'Rosette Lencana Bunga', svg: '<svg viewBox="0 0 24 24"><path d="M20 12l2.3-2.3-1.4-3.5 3.1-1.8-2.6-2.6-1.8 3.1-3.5-1.4L14 2l-2 3.5L8.5 2 6.2 4.3 4.8 1.2 3 2.8 1.2 4.8 4.3 6.2 2 8.5 5.5 10 2 12l-2.3 2.3 1.4 3.5-3.1 1.8 2.6 2.6 1.8-3.1 3.5 1.4L10 22l2-3.5 3.5 3.5 2.3-2.3 1.4 3.1 1.8-1.6 1.6-1.8-3.1-1.4L20 14.5 23.5 13 20 12zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z" fill="currentColor"/></svg>'},
        { id: 'medal_ribbon', name: 'Medali Pita Medal Ribbon', svg: '<svg viewBox="0 0 24 24"><path d="M12 2l-3 6h6l-3-6zm-5 7l-2 6h3.5l2.5-4-4-2zm10 0l4 2 2.5 4h3.5l-2-6h-8zM12 11c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zm0 8c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z" fill="currentColor"/></svg>'},

        // --- RIBBONS ---
        { id: 'ribbon_simple', name: 'Pita Sederhana Simple Ribbon', svg: '<svg viewBox="0 0 24 24"><path d="M21 12l-4.35 1.45.95 4.55-3.6-3.6-2.05-2.05L12 12l.05.05L10 14.4 6.4 18l.95-4.55L3 12l4.35-1.45L6.4 6l3.6 3.6 2.05 2.05L12 12l-.05-.05L14 9.6l3.6-3.6-.95 4.55L21 12z" fill="currentColor"/></svg>'},
        { id: 'ribbon_banner', name: 'Pita Banner Text Box', svg: '<svg viewBox="0 0 24 24"><path d="M21 4H3C2.45 4 2 4.45 2 5v14c0 .55.45 1 1 1h18c.55 0 1-.45 1-1V5c0-.55-.45-1-1-1zm-1 14H4V6h16v12z" fill="currentColor"/><path d="M6 8h12v2H6zm0 3h8v2H6zm0 3h12v2H6z" opacity=".3" fill="currentColor"/></svg>'},
        { id: 'ribbon_flag', name: 'Pita Bendera Flag', svg: '<svg viewBox="0 0 24 24"><path d="M14.4 6L14 4H5v17h2v-7h5.6l.4 2h7V6z" fill="currentColor"/></svg>'},

        // --- LAURELS & NATURE (Gandum/Padi) ---
        { id: 'wheat_left', name: 'Padi Gandum Kiri Wheat Left', svg: '<svg viewBox="0 0 24 24"><path d="M10 21c-2.5-2.5-4-6-4-10S7.5 4 10 2v2c-2 1-3 4-3 7s1 6 3 8v2z" fill="currentColor"/><path d="M13.5 21c-2-2-3-5-3-9s1-7 3-9c1.5 1.5 2.5 4 2.5 7s-1 6.5-2.5 11z" opacity="0.7" fill="currentColor"/></svg>'},
        { id: 'wheat_right', name: 'Padi Gandum Kanan Wheat Right', svg: '<svg viewBox="0 0 24 24"><path d="M14 21c2.5-2.5 4-6 4-10S16.5 4 14 2v2c2 1 3 4 3 7s-1 6-3 8v2z" fill="currentColor"/><path d="M10.5 21c2-2 3-5 3-9s-1-7-3-9c-1.5 1.5-2.5 4-2.5 7s1 6.5 2.5 11z" opacity="0.7" fill="currentColor"/></svg>'},
        { id: 'leaf', name: 'Daun Alam Leaf', svg: '<svg viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.73.66C7 18 10 14 10 14s-3.03 2-6.22 3.17l-1-.77C6.07 9.87 12 7 12 7s-5.63-2.13-9.5-2.5l2.48-1.74C8 3 13.9 6 15 7s4-2 7-1l-2 3s-1.8 1-3 1z" fill="currentColor"/></svg>'},

        // --- DECORATIVE ELEMENTS ---
        { id: 'line_deco', name: 'Garis Dekorasi Divider Line', svg: '<svg viewBox="0 0 24 24"><path d="M2,11h20v2H2V11z M4,8h16v1H4V8z M4,15h16v1H4V15z" fill="currentColor"/></svg>' },
        { id: 'corner_tl', name: 'Sudut Siku Klasik Corner', svg: '<svg viewBox="0 0 24 24"><path d="M3 3v8h2V5h6V3H3zm0 0" fill="currentColor"/><path d="M5 7h2v2H5zM7 5h2v2H7z" opacity="0.5" fill="currentColor"/></svg>' },
        { id: 'corner_br', name: 'Sudut Bawah Corner', svg: '<svg viewBox="0 0 24 24"><path d="M21 21v-8h-2v6h-6v2h8zm0 0" fill="currentColor"/><path d="M19 17h-2v-2h2zM17 19h-2v-2h2z" opacity="0.5" fill="currentColor"/></svg>' },
        
        // --- ICONS ---
        { id: 'trophy', name: 'Piala Juara Trophy', svg: '<svg viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z" fill="currentColor"/></svg>' },
        { id: 'crown', name: 'Mahkota Crown King', svg: '<svg viewBox="0 0 24 24"><path d="M5 16h14a1 1 0 011 1v4H4v-4a1 1 0 011-1zm-.1-1L3 6l4.5 3L12 3l4.5 6L21 6l-1.9 9H4.9z" fill="currentColor"/></svg>'},
        { id: 'star_filled', name: 'Bintang Tunggal Star', svg: '<svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" fill="currentColor"/></svg>'},
    ];

    function initLibrary() {
        const grid = document.getElementById('assetGrid');
        grid.innerHTML = '';
        const search = document.getElementById('searchAsset').value.toLowerCase();
        
        assets.filter(a => a.name.toLowerCase().includes(search)).forEach(asset => {
            const el = document.createElement('div');
            el.className = 'asset-item';
            el.innerHTML = asset.svg;
            el.onclick = () => addAsset(asset);
            el.title = asset.name;
            grid.appendChild(el);
        });
    }

    document.getElementById('searchAsset').addEventListener('input', initLibrary);
    initLibrary();

    // --- RENDER ENGINE ---
    function render() {
        canvas.innerHTML = '';
        
        designData.elements.forEach((item) => {
            const el = document.createElement('div');
            el.id = item.id;
            el.style.left = item.x + 'px';
            el.style.top = item.y + 'px';
            
            // Content Wrapper to separate content from handles
            const content = document.createElement('div');
            content.className = 'element-content';
            content.style.width = '100%';
            content.style.height = '100%';
            content.style.pointerEvents = 'none'; // Let clicks pass to el
            
            if (item.type === 'text') {
                el.className = 'draggable-text';
                content.innerText = item.text;
                content.style.fontFamily = item.family; // Apply to content directly
                el.style.fontSize = item.size + 'px';
                el.style.color = item.color;
                el.style.fontFamily = item.family;
                el.style.whiteSpace = 'pre-wrap'; 
            } else if (item.type === 'asset') {
                el.className = 'draggable-image';
                el.style.width = item.size + 'px';
                el.style.height = item.size + 'px'; 
                el.style.color = item.color; 
                content.innerHTML = item.svg; 
            }
            
            el.appendChild(content);
            
            // Add Resize Handles
            ['nw', 'ne', 'se', 'sw'].forEach(pos => {
                const h = document.createElement('div');
                h.className = `resize-handle handle-${pos}`;
                h.onmousedown = (e) => initResize(e, el, item, pos);
                el.appendChild(h);
            });
            
            if(item.id === activeElementId) el.classList.add('active');
            
            el.onmousedown = function(e) {
                if(e.target.classList.contains('resize-handle')) return; 
                if(activeElementId !== item.id) setActive(item.id);
                dragElement(e, el, item);
            };
            
            canvas.appendChild(el);
        });
    }

    // Resize Logic
    function initResize(e, el, item, pos) {
        e.stopPropagation(); // Stop drag start
        e.preventDefault();
        
        let startX = e.clientX;
        let startY = e.clientY;
        let startSize = item.size;
        let startXPos = item.x;
        let startYPos = item.y;
        let tick = false;

        function resizeMove(e) {
            e.preventDefault();
            if (!tick) {
                requestAnimationFrame(() => {
                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;
                    
                    // Determine size change based on handle position
                    // We use the larger delta to determine sizing to keep aspect ratio 1:1 feel for consistency
                    let change = 0;
                    
                    if (pos === 'se') change = Math.max(dx, dy);
                    else if (pos === 'sw') change = Math.max(-dx, dy);
                    else if (pos === 'ne') change = Math.max(dx, -dy);
                    else if (pos === 'nw') change = Math.max(-dx, -dy);

                    let newSize = Math.max(10, startSize + change);
                    let sizeDiff = newSize - startSize;
                    
                    item.size = newSize;

                    // Compensate Position for West/North resizing
                    if (pos.includes('w')) item.x = startXPos - sizeDiff;
                    if (pos.includes('n')) item.y = startYPos - sizeDiff;

                    // Update Visuals
                    el.style.left = item.x + 'px';
                    el.style.top = item.y + 'px';

                    if (item.type === 'text') {
                        el.style.fontSize = newSize + 'px';
                    } else {
                        el.style.width = newSize + 'px';
                        el.style.height = newSize + 'px';
                    }
                    
                    tick = false;
                });
                tick = true;
            }
        }

        document.addEventListener('mousemove', resizeMove);
        document.addEventListener('mouseup', () => {
            document.removeEventListener('mousemove', resizeMove);
        }, {once: true});
    }
    
    function setActive(id) {
        // Optimisation: Don't re-render everything
        if(activeElementId) {
            const oldEl = document.getElementById(activeElementId);
            if(oldEl) oldEl.classList.remove('active');
        }
        
        activeElementId = id;
        const newEl = document.getElementById(activeElementId);
        if(newEl) newEl.classList.add('active');
        
        switchSidebar('edit');
        
        const item = designData.elements.find(t => t.id === id);
        if (item) {
            document.getElementById('no-selection').style.display = 'none';
            document.getElementById('edit-controls').style.display = 'block';
            document.getElementById('elementTypeDisplay').innerText = item.type.toUpperCase();

            if (item.type === 'text') {
                document.getElementById('text-props').style.display = 'block';
                document.getElementById('image-props').style.display = 'none';
                document.getElementById('textContent').value = item.text;
                document.getElementById('textColor').value = item.color;
                document.getElementById('textFamily').value = item.family || "'Open Sans', sans-serif";
            } else {
                document.getElementById('text-props').style.display = 'none';
                document.getElementById('image-props').style.display = 'block';
                document.getElementById('imgColor').value = item.color;
            }
        }
    }
    
    function updateActive() {
        if (!activeElementId) return;
        const item = designData.elements.find(t => t.id === activeElementId);
        const el = document.getElementById(activeElementId);
        if(!el) return;
        
        const content = el.querySelector('.element-content');
        if(!content) return;
        
        if (item.type === 'text') {
            item.text = document.getElementById('textContent').value;
            item.color = document.getElementById('textColor').value;
            item.family = document.getElementById('textFamily').value;
            
            content.innerText = item.text;
            content.style.fontFamily = item.family; // Apply to content directly
            el.style.color = item.color;
            el.style.fontFamily = item.family;
        } else {
            item.color = document.getElementById('imgColor').value;
            
            el.style.color = item.color;
            content.innerHTML = item.svg; 
        }
    }

    // Add Asset Logic
    window.addAsset = function(asset) {
        const newId = 'a' + Date.now();
        designData.elements.push({
            id: newId,
            type: 'asset',
            svg: asset.svg,
            x: 400 - 30, // Center approx
            y: 300 - 30,
            size: 60,
            color: '#6366f1'
        });
        setActive(newId);
    }
    
    // Add Text Logic
    window.addText = function(defaultText, size, isName) {
        const newId = 't' + Date.now();
        designData.elements.push({
            id: newId,
            type: 'text',
            text: defaultText,
            x: 400, // Center X
            y: 300, // Center Y
            size: size,
            color: '#333333',
            family: "'Open Sans', sans-serif"
        });
        setActive(newId);
    }

    window.deleteActive = function() {
        if(!activeElementId) return;
        
        Swal.fire({
            title: 'Hapus elemen?',
            text: "Anda tidak bisa mengembalikannya lagi!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#334155',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                designData.elements = designData.elements.filter(t => t.id !== activeElementId);
                activeElementId = null;
                switchSidebar('create');
                render();
                Swal.fire({
                    title: 'Terhapus!',
                    icon: 'success',
                    timer: 1000,
                    showConfirmButton: false
                });
            }
        });
    }
    
    function switchSidebar(mode) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        if(mode === 'create') {
            document.querySelector('.tab-btn:first-child').classList.add('active');
            document.getElementById('panel-create').style.display = 'block';
            document.getElementById('panel-edit').style.display = 'none';
        } else {
            document.querySelector('.tab-btn:last-child').classList.add('active');
            document.getElementById('panel-create').style.display = 'none';
            document.getElementById('panel-edit').style.display = 'block';
        }
    }

    // Listeners
    ['textContent', 'textColor', 'textFamily', 'imgColor'].forEach(id => {
        document.getElementById(id).addEventListener('input', updateActive);
    });
    
    // Drag Logic
    // Drag Logic (Optimized)
    function dragElement(e, el, item) {
        e.preventDefault();
        let startX = e.clientX;
        let startY = e.clientY;
        let tick = false;
        
        function moveHandler(e) {
            e.preventDefault();
            if (!tick) {
                requestAnimationFrame(() => {
                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;
                    startX = e.clientX; 
                    startY = e.clientY;
                    
                    item.x += dx; 
                    item.y += dy;
                    
                    el.style.left = item.x + 'px'; 
                    el.style.top = item.y + 'px';
                    
                    tick = false;
                });
                tick = true;
            }
        }
        
        document.addEventListener('mousemove', moveHandler);
        
        document.onmouseup = function() { 
             document.removeEventListener('mousemove', moveHandler);
             document.onmouseup = null; 
        };
    }
    
    // Save
    document.getElementById('saveBtn').onclick = () => {
        const btn = document.getElementById('saveBtn');
        const origContent = btn.innerHTML;
        btn.innerHTML = '<span class="loading-spinner"></span> Menyimpan...';
        btn.disabled = true;

         fetch(window.location.href, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'save_design=1&design_data=' + encodeURIComponent(JSON.stringify(designData))
        })
        .then(res => res.json())
        .then(data => {
            btn.innerHTML = origContent;
            btn.disabled = false;
            
            if(data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Disimpan!',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    background: '#1e293b',
                    color: '#fff'
                });
            } else {
                Swal.fire('Error', 'Gagal menyimpan', 'error');
            }
        })
        .catch(() => {
            btn.innerHTML = origContent;
            btn.disabled = false;
        });
    };
    
    // PDF Download
    document.getElementById('downloadBtn').onclick = async () => {
        // Deselect everything first
        activeElementId = null; 
        render(); 

        const { jsPDF } = window.jspdf;
        const btn = document.getElementById('downloadBtn');
        btn.innerHTML = 'Generating PDF...';
        btn.disabled = true;

        try {
            // High quality capture
            const canvasEl = document.getElementById("certificate-canvas");
            const canvasImg = await html2canvas(canvasEl, { 
                scale: 2, 
                useCORS: true,
                backgroundColor: null
            });
            
            const imgData = canvasImg.toDataURL('image/jpeg', 1.0);
            
            // Landscape A4 default (297x210mm)
            // But we match canvas ratio
            const pdf = new jsPDF({
                orientation: 'landscape',
                unit: 'px',
                format: [canvasEl.offsetWidth, canvasEl.offsetHeight]
            });

            pdf.addImage(imgData, 'JPEG', 0, 0, canvasEl.offsetWidth, canvasEl.offsetHeight);
            pdf.save('Sertifikat-' + Date.now() + '.pdf');
            
            Swal.fire({
                icon: 'success',
                title: 'PDF Terunduh!',
                text: 'File sertifikat telah berhasil diunduh.',
                confirmButtonColor: '#3b82f6'
            });
            
        } catch (err) {
            console.error(err);
            Swal.fire('Error', 'Gagal membuat PDF', 'error');
        } finally {
            btn.innerHTML = `
           <svg style="width:18px;height:18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
           Download PDF`;
            btn.disabled = false;
        }
    };

    // Deselect when clicking canvas background
    document.getElementById('certificate-canvas').addEventListener('mousedown', function(e) {
        if (e.target.id === 'certificate-canvas') {
            if (activeElementId) {
                const oldEl = document.getElementById(activeElementId);
                if (oldEl) oldEl.classList.remove('active');
                activeElementId = null;
                switchSidebar('create');
            }
        }
    });

    render();
</script>
</body>
</html>
