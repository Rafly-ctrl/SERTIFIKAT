<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$full_name_default = $_SESSION['full_name'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Sertifikat Instan</title>
    <!-- Modern Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Great+Vibes&family=Merriweather:wght@700&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --surface: #ffffff;
            --background: #f8fafc;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-light: #64748b;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 0;
            background: var(--background);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            line-height: 1.5;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* --- Header --- */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.75rem;
            letter-spacing: -1px;
        }
        .page-subtitle {
            color: var(--text-light);
            font-size: 1.125rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* --- Main Card --- */
        .main-card {
            background: var(--surface);
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            border: 1px solid var(--border);
        }

        /* --- Template Grid --- */
        .section-label {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.5rem;
            color: var(--text-main);
            font-weight: 700;
            font-size: 1.25rem;
        }
        .step-badge {
            background: #e0e7ff;
            color: var(--primary);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: 800;
        }

        .template-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        /* Hidden Radio */
        .template-option input[type="radio"] {
            display: none;
        }

        /* Template Card */
        .template-card {
            border: 2px solid var(--border);
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background: white;
            position: relative;
        }

        .template-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #cbd5e1;
        }

        /* Active State */
        .template-option input[type="radio"]:checked + .template-card {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            transform: translateY(-5px);
        }

        /* Active Checkmark Badge */
        .check-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--primary);
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.2s;
            z-index: 10;
        }
        .template-option input[type="radio"]:checked + .template-card .check-badge {
            opacity: 1;
            transform: scale(1);
        }

        /* Preview Area */
        .preview-box {
            height: 160px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            text-align: center;
        }

        /* Template Specific Styles */
        .preview-classic { background: #fffbeb; border-bottom: 1px solid #fef3c7; }
        .text-classic { font-family: 'Merriweather', serif; color: #b45309; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; border-bottom: 2px solid #d97706; padding-bottom: 8px; }

        .preview-modern { background: #f0f9ff; border-bottom: 1px solid #e0f2fe; }
        .text-modern { font-family: 'Inter', sans-serif; font-weight: 800; text-transform: uppercase; color: #0284c7; font-size: 1rem; letter-spacing: -0.5px; }

        .preview-fancy { background: #fdf2f8; border-bottom: 1px dashed #fbcfe8; }
        .text-fancy { font-family: 'Great Vibes', cursive; color: #db2777; font-size: 2rem; text-shadow: 2px 2px 0px rgba(219, 39, 119, 0.1); }

        /* Ornate Preview */
        .preview-ornate { background: #fffbeb; border: 4px double #b45309; position: relative; }
        .ornament-corner-tl { position: absolute; top: 5px; left: 5px; width: 20px; height: 20px; border-top: 2px solid #b45309; border-left: 2px solid #b45309; }
        .ornament-corner-br { position: absolute; bottom: 5px; right: 5px; width: 20px; height: 20px; border-bottom: 2px solid #b45309; border-right: 2px solid #b45309; }
        .text-ornate { font-family: 'Playfair Display', serif; color: #b45309; font-size: 1.2rem; font-style: italic; font-weight: 700; }

        /* Geometric Preview */
        .preview-geometric { background: #f8fafc; position: relative; overflow: hidden; }
        .geo-shape { position: absolute; top: -20px; right: -20px; width: 60px; height: 60px; background: var(--primary); transform: rotate(45deg); opacity: 0.2; }
        .text-geometric { font-family: 'Inter', sans-serif; font-weight: 900; letter-spacing: 2px; color: #1e293b; z-index: 1; }

        /* Nature Preview */
        .preview-nature { background: #f0fdf4; border-radius: 4px; border: 1px solid #bbf7d0; position: relative; overflow: hidden; }
        .leaf-decor { position: absolute; bottom: 0; left: 0; width: 100%; height: 5px; background: #22c55e; }
        .text-nature { font-family: 'Merriweather', serif; color: #15803d; font-style: italic; }

        /* Tech Preview */
        .preview-tech { background: #0f0f0f; position: relative; overflow: hidden; border: 1px solid #333; }
        .tech-grid { position: absolute; top:0; left:0; right:0; bottom:0; background-image: linear-gradient(#333 1px, transparent 1px), linear-gradient(90deg, #333 1px, transparent 1px); background-size: 20px 20px; opacity: 0.3; }
        .text-tech { font-family: 'Courier New', monospace; color: #00ff00; font-weight: bold; text-shadow: 0 0 5px #00ff00; z-index: 1; font-size: 0.9rem; }

        /* Watercolor Preview */
        .preview-watercolor { background: #fff; position: relative; overflow: hidden; }
        .paint-splash { position: absolute; width: 150px; height: 150px; background: radial-gradient(circle, rgba(236,72,153,0.3) 0%, rgba(255,255,255,0) 70%); top: -50px; left: -50px; border-radius: 50%; }
        .text-watercolor { font-family: 'Playfair Display', serif; color: #be185d; font-style: italic; font-size: 1.1rem; z-index: 1; }
        
        /* Vintage Preview */
        .preview-vintage { background: #fef3c7; border: 1px solid #d97706; position: relative; padding: 10px; }
        .vintage-border { border: 2px solid #92400e; width: 100%; height: 100%; }
        .text-vintage { font-family: 'Merriweather', serif; color: #92400e; font-weight: 900; letter-spacing: 1px; font-size: 0.8rem; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }

        .preview-minimal { background: #ffffff; border-bottom: 1px solid #f3f4f6; }
        .text-minimal { font-family: 'Plus Jakarta Sans', sans-serif; color: #374151; font-weight: 300; letter-spacing: 4px; font-size: 0.8rem; }

        .preview-corporate { background: #f8fafc; border-bottom: 1px solid #e2e8f0; border-left: 10px solid #2563eb; }
        .text-corporate { font-family: 'Merriweather', serif; color: #1e3a8a; font-weight: 900; font-size: 0.8rem; text-transform: uppercase; }

        .preview-dark { background: #0f172a; border-bottom: 1px solid #1e293b; }
        .text-dark { font-family: 'Inter', sans-serif; font-weight: 900; color: white; font-size: 1rem; letter-spacing: 1px; background: linear-gradient(90deg, #fff, #6366f1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }


        .card-footer { padding: 1.25rem; text-align: center; }
        .card-title { font-weight: 700; color: var(--text-main); font-size: 1rem; margin-bottom: 4px; }
        .card-desc { font-size: 0.85rem; color: var(--text-light); }


        /* --- Form Elements --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .form-group input[type="text"],
        .form-group select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--text-main);
            background: #fff;
            transition: all 0.2s;
            font-family: inherit;
        }

        .form-group input[type="text"]:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        /* Color Picker */
        .color-picker-wrapper {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
        }
        .color-picker-input {
            width: 40px; height: 40px;
            border: none;
            padding: 0;
            background: none;
            cursor: pointer;
            border-radius: 8px;
        }
        .color-picker-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        /* Custom Text Section */
        .advanced-options {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            margin-top: 2rem;
        }
        .advanced-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }
        .advanced-title {
            font-weight: 700;
            color: var(--text-main);
            font-size: 1.1rem;
        }
        .badge-optional {
            background: #f1f5f9;
            color: var(--text-light);
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        /* Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }
        
        .btn {
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            flex: 2;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        .btn-secondary {
            background: white;
            color: var(--text-main);
            border: 1px solid var(--border);
            flex: 1;
        }
        .btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; }
            .btn { width: 100%; }
        }
        
        small {
            color: var(--text-light);
            font-size: 0.8rem;
            margin-top: 4px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="page-header">
            <h1 class="page-title">Buat Sertifikat Baru</h1>
            <p class="page-subtitle">Desain profesional dalam hitungan detik. Pilih template, sesuaikan data, dan cetak langsung.</p>
        </div>
        
        <div class="main-card">
            <form action="instant_view.php" method="POST">
                
                <!-- STEP 1 -->
                <div class="section-label">
                    <div class="step-badge">1</div>
                    <span>Pilih Desain Template</span>
                </div>

                <div class="template-grid">
                    
                    <!-- CLASSIC -->
                    <label class="template-option">
                        <input type="radio" name="template" value="classic" checked>
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-classic">
                                <div class="text-classic">Sertifikat<br>Penghargaan</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Classic Gold</div>
                                <div class="card-desc">Formal, Tradisional & Elegan</div>
                            </div>
                        </div>
                    </label>
                    
                    <!-- MODERN -->
                    <label class="template-option">
                        <input type="radio" name="template" value="modern">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-modern">
                                <div class="text-modern">CERTIFICATE</div>
                                <div style="font-size:0.65rem; color:#0ea5e9; text-transform:uppercase; margin-top:5px; font-weight:600;">Of Appreciation</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Modern Tech</div>
                                <div class="card-desc">Bersih, Minimalis & Kekinian</div>
                            </div>
                        </div>
                    </label>
                    
                    <!-- FANCY -->
                    <label class="template-option">
                        <input type="radio" name="template" value="fancy">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-fancy">
                                <div class="text-fancy">Achievement</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Fancy Arts</div>
                                <div class="card-desc">Kreatif, Unik & Penuh Warna</div>
                            </div>
                        </div>
                    </label>

                    <!-- ORNATE GOLD (NEW) -->
                    <label class="template-option">
                        <input type="radio" name="template" value="ornate">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-ornate">
                                <div class="ornament-corner-tl"></div>
                                <div class="ornament-corner-br"></div>
                                <div class="text-ornate">Certificate</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Ornate Gold</div>
                                <div class="card-desc">Klasik, Mewah & Penuh Ornamen</div>
                            </div>
                        </div>
                    </label>

                    <!-- GEOMETRIC (NEW) -->
                    <label class="template-option">
                        <input type="radio" name="template" value="geometric">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-geometric">
                                <div class="geo-shape"></div>
                                <div class="text-geometric">AWARD</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Modern Geometric</div>
                                <div class="card-desc">Pola Abstrak & Futuristik</div>
                            </div>
                        </div>
                    </label>

                    <!-- NATURE (NEW) -->
                    <label class="template-option">
                        <input type="radio" name="template" value="nature">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-nature">
                                <div class="leaf-decor"></div>
                                <div class="text-nature">Appreciation</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Nature Elegance</div>
                                <div class="card-desc">Natural, Segar & Estetik</div>
                            </div>
                        </div>
                    </label>

                    <!-- TECH / CYBERPUNK (NEW) -->
                    <label class="template-option">
                        <input type="radio" name="template" value="tech">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-tech">
                                <div class="tech-grid"></div>
                                <div class="text-tech">&lt;CERTIFICATE /&gt;</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Cyber Tech</div>
                                <div class="card-desc">Futuristik, Neon, Digital</div>
                            </div>
                        </div>
                    </label>

                    <!-- WATERCOLOR (NEW) -->
                    <label class="template-option">
                        <input type="radio" name="template" value="watercolor">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-watercolor">
                                <div class="paint-splash"></div>
                                <div class="text-watercolor">Achievement</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Watercolor Art</div>
                                <div class="card-desc">Seni, Lembut, Artistik</div>
                            </div>
                        </div>
                    </label>

                     <!-- VINTAGE (NEW) -->
                    <label class="template-option">
                        <input type="radio" name="template" value="vintage">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-vintage">
                                <div class="vintage-border"></div>
                                <div class="text-vintage">CERTIFICATE</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Classic Vintage</div>
                                <div class="card-desc">Jadul, Kertas Tua, Autentik</div>
                            </div>
                        </div>
                    </label>

                    <!-- MINIMAL -->
                    <label class="template-option">
                        <input type="radio" name="template" value="minimal">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-minimal">
                                <div class="text-minimal">COMPLETION</div>
                                <div style="width: 40px; height: 1px; background: #e5e7eb; margin-top: 10px;"></div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Minimal Clean</div>
                                <div class="card-desc">Simpel, Putih Bersih & Rapi</div>
                            </div>
                        </div>
                    </label>

                    <!-- CORPORATE -->
                    <label class="template-option">
                        <input type="radio" name="template" value="corporate">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-corporate">
                                <div class="text-corporate">PARTICIPATION</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Corporate Blue</div>
                                <div class="card-desc">Profesional, Tegas & Bisnis</div>
                            </div>
                        </div>
                    </label>

                    <!-- DARK -->
                    <label class="template-option">
                        <input type="radio" name="template" value="dark">
                        <div class="template-card">
                            <div class="check-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <div class="preview-box preview-dark">
                                <div class="text-dark">EXCELLENCE</div>
                                <div style="font-size: 0.5rem; color: #a5b4fc; margin-top: 4px; letter-spacing: 2px; text-transform:uppercase;">Premium Award</div>
                            </div>
                            <div class="card-footer">
                                <div class="card-title">Dark Premium</div>
                                <div class="card-desc">Gelap, Mewah & Eksklusif</div>
                            </div>
                        </div>
                    </label>
                    
                </div>

                <!-- STEP 2 -->
                <div class="section-label">
                    <div class="step-badge">2</div>
                    <span>Isi Data Sertifikat</span>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Peserta / Penerima</label>
                        <input type="text" name="name" required placeholder="Contoh: Budi Santoso" value="<?php echo $full_name_default; ?>" style="font-weight: 600;">
                    </div>
                    
                    <div class="form-group">
                        <label>Asal Instansi / Institusi</label>
                        <input type="text" name="institution" required placeholder="Contoh: Universitas Indonesia">
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Peran / Predikat</label>
                        <select name="role" required>
                            <option value="Peserta">Peserta</option>
                            <option value="Panitia">Panitia</option>
                            <option value="Pembicara">Pembicara</option>
                            <option value="Juara 1">Juara 1</option>
                            <option value="Juara 2">Juara 2</option>
                            <option value="Juara 3">Juara 3</option>
                            <option value="Penghargaan Khusus">Penghargaan Khusus</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Warna Aksen Dominan</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="theme_color" value="#daa520" class="color-picker-input">
                            <span class="color-picker-label">Klik kotak warna untuk mengganti tema.</span>
                        </div>
                    </div>
                </div>

                <!-- Custom Text Section -->
                <div class="advanced-options">
                    <div class="advanced-header">
                        <div class="advanced-title">Kustomisasi Teks Lanjutan</div>
                        <span class="badge-optional">Opsional</span>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Judul Utama (Header)</label>
                            <input type="text" name="title_text" id="titleInput" placeholder="Sesuai template...">
                        </div>
                        <div class="form-group">
                            <label>Sub-Judul (Presented To)</label>
                            <input type="text" name="subtitle_text" id="subtitleInput" placeholder="Sesuai template...">
                        </div>
                    </div>
                    
                     <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label>Pengantar Peran (Lead Text)</label>
                        <input type="text" name="lead_text" id="leadInput" placeholder="Contoh: Atas dedikasinya yang luar biasa sebagai...">
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label>Teks Penutup (Footer Text)</label>
                        <input type="text" name="footer_text" id="footerInput" placeholder="Contoh: Mewakili segenap panitia acara...">
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tanggal (Date Text)</label>
                            <input type="text" name="date_text" id="dateInput" placeholder="Contoh: 14 Januari 2026">
                        </div>
                        <div class="form-group">
                            <label>Penandatangan (Signature)</label>
                            <input type="text" name="signature_text" id="signatureInput" placeholder="Contoh: Dr. Rektor, M.Kom">
                        </div>
                    </div>

                    <div class="form-group" style="border-top: 1px dashed var(--border); padding-top: 1.5rem; margin-top: 1.5rem;">
                        <label style="color: #ef4444;">Overwrite Body (Hanya jika perlu ubah total)</label>
                        <input type="text" name="desc_text" id="descInput" placeholder="Isi ini akan menggantikan SEMUA teks deskripsi utama...">
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="dashboard.php?tab=instant" class="btn btn-secondary">Batal & Kembali</a>
                    <button type="submit" name="generate" class="btn btn-primary">
                        Buat Sertifikat Sekarang &rarr;
                    </button>
                </div>
                
            </form>
        </div>
    </div>
    <script>
        const templates = {
            'classic': { title: 'Sertifikat Penghargaan', subtitle: 'Diberikan Kepada:' },
            'modern': { title: 'Certificate of Appreciation', subtitle: 'Proudly Presented To' },
            'fancy': { title: 'Certificate of Achievement', subtitle: 'This certificate is awarded to' },
            'minimal': { title: 'CERTIFICATE OF COMPLETION', subtitle: '' },
            'corporate': { title: 'Certificate Of Participation', subtitle: 'Presented to' },
            'dark': { title: 'Certificate of Excellence', subtitle: 'This is to certify that' }
        };

        const radios = document.querySelectorAll('input[name="template"]');
        const titleInput = document.getElementById('titleInput');
        const subtitleInput = document.getElementById('subtitleInput');

        radios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                const val = e.target.value;
                if(templates[val]) {
                    titleInput.placeholder = `Default: ${templates[val].title}`;
                    subtitleInput.placeholder = `Default: ${templates[val].subtitle}`;
                }
            });
        });
    </script>
</body>
</html>
