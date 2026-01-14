<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Default variables
$name = "";
$institution = "";
$role = "";
$template = "classic";
$theme_color = "#daa520";
$generated_date = date('d F Y');

// CASE 1: CREATE NEW (POST)
if (isset($_POST['generate'])) {
    $name = trim($_POST['name']);
    $institution = trim($_POST['institution']);
    $role = trim($_POST['role']);
    $template = isset($_POST['template']) ? $_POST['template'] : 'classic';
    $theme_color = isset($_POST['theme_color']) ? $_POST['theme_color'] : '#daa520';
    $title_text = trim($_POST['title_text']);
    $subtitle_text = trim($_POST['subtitle_text']);
    $desc_text = trim($_POST['desc_text']);
    $lead_text = trim($_POST['lead_text']);
    $footer_text = trim($_POST['footer_text']);
    $date_text = trim($_POST['date_text']);
    $signature_text = trim($_POST['signature_text']);

    // Save to database
    $stmt = $conn->prepare("INSERT INTO participants (user_id, name, institution, role, template_style, theme_color, title_text, subtitle_text, desc_text, lead_text, footer_text, date_text, signature_text) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssssssss", $user_id, $name, $institution, $role, $template, $theme_color, $title_text, $subtitle_text, $desc_text, $lead_text, $footer_text, $date_text, $signature_text);
    $stmt->execute();
    $stmt->close();
    
    // We render directly from the POST data for immediate feedback

// CASE 2: VIEW EXISTING (GET)
} elseif (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Fetch from database securely
    $stmt = $conn->prepare("SELECT name, institution, role, template_style, theme_color, generated_at, title_text, subtitle_text, desc_text, lead_text, footer_text, date_text, signature_text FROM participants WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $institution = $row['institution'];
        $role = $row['role'];
        $template = $row['template_style'];
        $theme_color = $row['theme_color'];
        $title_text = $row['title_text'];
        $subtitle_text = $row['subtitle_text'];
        $desc_text = $row['desc_text'];
        $lead_text = $row['lead_text'];
        $footer_text = $row['footer_text'];
        $date_text = $row['date_text'];
        $signature_text = $row['signature_text'];
        $generated_date = date('d F Y', strtotime($row['generated_at']));
    } else {
        // Not found or unauthorized
        echo "Sertifikat tidak ditemukan atau Anda tidak memiliki akses.";
        exit();
    }
    $stmt->close();

} else {
    // Neither POST nor GET
    header("Location: instant_create.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Instan - <?php echo htmlspecialchars($name); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&family=Roboto:wght@300;500;900&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --theme-color: <?php echo $theme_color; ?>;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f0f0f0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Open Sans', sans-serif;
            overflow-x: hidden;
        }

        /* Premium Toolbar and UI */
        .no-print {
            position: fixed;
            top: 0; left: 0; width: 100%;
            height: 70px;
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 1000;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .toolbar-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: #333;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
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
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .btn-secondary {
            background: white;
            color: #334155;
            border: 1px solid #cbd5e1;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .btn-secondary:hover { background: #f1f5f9; color: #0f172a; transform: translateY(-1px); }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }
        .btn-primary:hover { box-shadow: 0 6px 15px rgba(37, 99, 235, 0.4); transform: translateY(-1px); }

        /* Icon styling */
        .toolbar-title span { color: white; }
        .toolbar-title svg { stroke: #94a3b8; }


        .certificate-container {
            width: 297mm; /* A4 Landscape */
            height: 210mm;
            background: white;
            position: relative;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* --- MINIMAL STYLE --- */
        .style-minimal {
            text-align: center;
            padding: 60px;
            border: 15px solid white;
            outline: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            background: linear-gradient(to bottom right, #fafafa, #fff);
            box-sizing: border-box;
        }
        .style-minimal .header-title {
            font-family: 'Open Sans', sans-serif;
            font-weight: 300;
            text-transform: uppercase;
            letter-spacing: 12px;
            font-size: 28px;
            color: #4b5563;
            margin-bottom: 40px;
            margin-top: 0;
        }
        .style-minimal .person-name {
            font-family: 'Playfair Display', serif;
            font-size: 96px;
            font-weight: 700;
            color: #1f2937;
            margin: 10px 0 30px 0;
            line-height: 1;
            /* Underline effect */
            background-image: linear-gradient(to right, transparent, var(--theme-color), transparent);
            background-position: bottom;
            background-size: 80% 3px;
            background-repeat: no-repeat;
            padding-bottom: 30px;
        }
        .style-minimal .description {
            font-family: 'Open Sans', sans-serif;
            font-size: 18px;
            color: #6b7280;
            max-width: 700px;
            line-height: 1.8;
            margin: 0 auto;
        }

        /* --- MODERN STYLE --- */
        /* Used in screenshot presumably */
        .style-modern {
            text-align: center;
            height: 100%;
            padding: 50px;
            box-sizing: border-box;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border: 1px solid #f3f4f6;
        }
        .style-modern .header-title {
            font-family: 'Playfair Display', serif;
            font-size: 64px;
            font-weight: 700;
            color: var(--theme-color);
            margin: 0;
            letter-spacing: -1px;
            line-height: 1.1;
        }
        .style-modern .subtitle {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #9ca3af;
            margin-top: 10px;
            margin-bottom: 40px;
        }
        .style-modern .person-name {
            font-family: 'Great Vibes', cursive;
            font-size: 110px;
            color: #1f2937;
            margin: 0;
            line-height: 1;
            padding: 20px 0;
            text-shadow: 2px 2px 0px rgba(0,0,0,0.05);
        }
        .style-modern .description {
             font-size: 18px;
             color: #4b5563;
             font-weight: 400;
             max-width: 650px;
             line-height: 1.8;
             margin: 10px auto;
        }
        .style-modern .role-badge {
            display: inline-block;
            background: #f3f4f6;
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 700;
            color: var(--theme-color);
            margin: 10px 0;
            font-size: 20px;
            letter-spacing: 0.5px;
        }

        .style-corporate {
            width: 100%;
            height: 100%;
            display: flex;
            background: #fff;
        }
        .style-corporate .sidebar {
            width: 80px;
            height: 100%;
            background: var(--theme-color);
            display: flex;
            align-items: flex-end;
            padding-bottom: 40px;
            justify-content: center;
        }
        .style-corporate .content {
            flex: 1;
            padding: 60px 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .style-corporate .header-title {
            font-family: 'Merriweather', serif;
            font-size: 48px;
            color: #1f2937;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-weight: 900;
        }
        .style-corporate .person-name {
            font-family: 'Great Vibes', cursive;
            font-size: 90px;
            color: var(--theme-color);
            margin: 20px 0 30px 0;
        }
        .style-corporate .badge-decoration {
            width: 100px;
            height: 100px;
            border: 2px solid #fff;
            border-radius: 50%;
            opacity: 0.5;
        }

        /* --- DARK STYLE --- */
        .style-dark {
            width: 100%;
            height: 100%;
            background: #111827;
            color: #f3f4f6;
            padding: 40px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--theme-color);
            position: relative;
            overflow: hidden;
        }
        .style-dark::before {
            content: '';
            position: absolute;
            top: -50px; right: -50px;
            width: 200px; height: 200px;
            background: var(--theme-color);
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
        }
        .style-dark::after {
            content: '';
            position: absolute;
            bottom: -50px; left: -50px;
            width: 200px; height: 200px;
            background: var(--theme-color);
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
        }
        .style-dark .header-title {
            font-family: 'Roboto', sans-serif;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 60px;
            letter-spacing: 2px;
            background: linear-gradient(to right, #fff, var(--theme-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }
        .style-dark .person-name {
            font-family: 'Playfair Display', serif;
            font-size: 80px;
            color: #fff;
            text-shadow: 0 0 20px var(--theme-color);
            margin: 30px 0;
        }
        .style-dark .description {
            color: #9ca3af;
        }

        /* --- ORNATE STYLE --- */
        .style-ornate {
            width: 100%; height: 100%;
            padding: 15px;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .style-ornate .ornament-border-inner {
            width: 100%; height: 100%;
            border: 5px double var(--theme-color);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .style-ornate .corner-tl, .style-ornate .corner-tr, .style-ornate .corner-bl, .style-ornate .corner-br {
            position: absolute;
            width: 50px; height: 50px;
            border-color: var(--theme-color);
            border-style: solid;
        }
        .style-ornate .corner-tl { top: 10px; left: 10px; border-width: 5px 0 0 5px; }
        .style-ornate .corner-tr { top: 10px; right: 10px; border-width: 5px 5px 0 0; }
        .style-ornate .corner-bl { bottom: 10px; left: 10px; border-width: 0 0 5px 5px; }
        .style-ornate .corner-br { bottom: 10px; right: 10px; border-width: 0 5px 5px 0; }

        .style-ornate .header-title {
            font-family: 'Playfair Display', serif;
            font-size: 50px;
            color: var(--theme-color);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
        }
        .style-ornate .separator-line {
            width: 200px; height: 3px;
            background: var(--theme-color);
            margin: 20px 0;
            position: relative;
        }
        .style-ornate .separator-line::after {
            content: '★'; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            background: #fff; padding: 0 10px; color: var(--theme-color); font-size: 20px;
        }
        .style-ornate .person-name {
            font-family: 'Great Vibes', cursive;
            font-size: 70px;
            color: #111;
            margin: 10px 0;
        }
        .style-ornate .role-text {
            font-weight: bold; font-size: 20px; text-transform: uppercase; letter-spacing: 1px;
        }

        /* --- GEOMETRIC STYLE --- */
        .style-geometric {
            width: 100%; height: 100%;
            background: #f8fafc;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .style-geometric .geo-bg-1 {
            position: absolute; top: -150px; right: -150px;
            width: 400px; height: 400px;
            background: var(--theme-color);
            opacity: 0.1;
            transform: rotate(45deg);
        }
        .style-geometric .geo-bg-2 {
            position: absolute; bottom: -100px; left: -100px;
            width: 300px; height: 300px;
            background: #1e293b;
            opacity: 0.05;
            border-radius: 50%;
        }
        .style-geometric .content-wrapper {
            z-index: 2;
            text-align: center;
            width: 80%;
            height: 80%;
            border: 2px solid white;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(5px);
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .style-geometric .header-title {
            font-family: 'Inter', sans-serif;
            font-weight: 900;
            font-size: 50px;
            color: #1e293b;
            margin: 0;
            letter-spacing: -2px;
        }
        .style-geometric .person-name {
            font-family: 'Inter', sans-serif;
             font-weight: 300;
            font-size: 60px;
            color: var(--theme-color);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* --- NATURE STYLE --- */
        .style-nature {
            width: 100%; height: 100%;
            background: #f0fdf4;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border: 10px solid #dcfce7;
            position: relative;
        }
        .style-nature .leaf-corner-tl {
            position: absolute; top: 0; left: 0;
            width: 150px; height: 150px;
            background: radial-gradient(circle at top left, var(--theme-color), transparent 70%);
            opacity: 0.2;
            border-bottom-right-radius: 100%;
        }
        .style-nature .leaf-corner-br {
             position: absolute; bottom: 0; right: 0;
            width: 150px; height: 150px;
            background: radial-gradient(circle at bottom right, var(--theme-color), transparent 70%);
            opacity: 0.2;
            border-top-left-radius: 100%;
        }
        .style-nature .header-title {
            font-family: 'Merriweather', serif;
            font-style: italic;
            color: #166534;
            font-size: 40px;
        }
        .style-nature .person-name {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 70px;
            color: #14532d;
            border-bottom: 2px solid #86efac;
            padding: 0 20px 10px 20px;
        }
        .style-nature .leaf-divider { margin: 20px 0; }
        
        /* --- TECH STYLE --- */
        .style-tech {
            width: 100%; height: 100%;
            background: #000;
            color: #fff;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid var(--theme-color);
        }
        .style-tech .tech-overlay {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background-image:
                linear-gradient(rgba(0, 255, 0, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 0, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
        }
        .style-tech .tech-corner-decor {
            position: absolute; top: 20px; left: 20px; right: 20px; bottom: 20px;
            border: 2px solid var(--theme-color);
            clip-path: polygon(
                0 0, 20px 0, 20px 2px, 2px 2px, 2px 20px, 0 20px,
                0 100%, 20px 100%, 20px calc(100% - 2px), 2px calc(100% - 2px), 2px calc(100% - 20px), 0 calc(100% - 20px),
                100% 100%, calc(100% - 20px) 100%, calc(100% - 20px) calc(100% - 2px), calc(100% - 2px) calc(100% - 2px), calc(100% - 2px) calc(100% - 20px), 100% calc(100% - 20px),
                100% 0, calc(100% - 20px) 0, calc(100% - 20px) 2px, calc(100% - 2px) 2px, calc(100% - 2px) 20px, 100% 20px
            );
        }
        .style-tech .header-title {
            font-family: 'Courier New', monospace;
            color: var(--theme-color);
            text-shadow: 0 0 10px var(--theme-color);
            font-size: 40px;
        }
        .style-tech .person-name {
            font-family: 'Roboto', sans-serif;
            font-weight: 900;
            font-size: 60px;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 5px;
            text-shadow: 2px 2px 0px rgba(255,255,255,0.2);
            margin: 20px 0;
        }

         /* --- WATERCOLOR STYLE --- */
        .style-watercolor {
            width: 100%; height: 100%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .style-watercolor .splash-bg-1 {
            position: absolute; top: -100px; left: -100px; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(244,114,182,0.2) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%; filter: blur(20px);
        }
        .style-watercolor .splash-bg-2 {
            position: absolute; bottom: -100px; right: -100px; width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(167,139,250,0.2) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%; filter: blur(30px);
        }
        .style-watercolor .header-title {
            font-family: 'Playfair Display', serif;
            font-size: 50px; color: #db2777;
        }
        .style-watercolor .person-name {
            font-family: 'Great Vibes', cursive;
            font-size: 90px;
        }

        /* --- VINTAGE STYLE --- */
        .style-vintage {
            width: 100%; height: 100%;
            background: #fffbeb; /* Light parchment */
            padding: 20px;
            display: flex;
            box-sizing: border-box;
        }
        .style-vintage .vintage-border-outer {
            border: 8px double #92400e;
            width: 100%; height: 100%;
            padding: 10px;
            box-sizing: border-box;
        }
        .style-vintage .vintage-border-inner {
            border: 2px solid #b45309;
            width: 100%; height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            background: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(180, 83, 9, 0.05) 10px, rgba(180, 83, 9, 0.05) 20px);
        }
        .style-vintage .seal-mark {
            position: absolute; bottom: 40px; right: 80px;
            width: 100px; height: 100px;
            border: 4px solid #92400e;
            border-radius: 50%;
            opacity: 0.2;
        }
        .style-vintage .person-name {
            font-family: 'Playfair Display', serif;
            font-size: 70px;
            font-weight: 700;
            margin: 20px 0;
        }

        /* Shared Helpers */
        .description {
            font-size: 18px;
            color: #374151;
            margin: 20px 0;
            line-height: 1.6;
        }
        .bold-text {
            font-weight: 700;
            color: #111827;
        }
        .date-signature {
            display: flex;
            justify-content: space-between;
            width: 80%;
            margin-top: 50px;
        }
        .box { text-align: center; }
        .line {
            width: 200px;
            border-bottom: 1px solid #1f2937;
            margin-bottom: 10px;
        }
        
        .person-name {
            /* Ensure text doesn't wrap so we can measure using JS */
            white-space: nowrap;
            overflow: visible; 
            max-width: 100%; /* Prevent overflowing the container */
            display: block; /* Default block behavior, but allow inline-block via specific overrides if needed */
        }

        /* Print Settings */
        @media print {
            @page { 
                size: landscape;
                margin: 0;
            }
            body { 
                margin: 0;
                padding: 0;
                background: white;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .certificate-container {
                box-shadow: none;
                margin: 0;
                width: 100vw; /* Force full viewport width */
                height: 100vh; /* Force full viewport height */
                max-width: 100%;
                max-height: 100%;
                page-break-after: always;
                border: none; /* remove borders if any */
                border-radius: 0;
                position: absolute;
                top: 0;
                left: 0;
            }
            .no-print {
                display: none !important;
            }
            .style-dark {
                 /* Ensure dark background prints */
                 background: #111827 !important;
                 color: #fff !important;
            }
        }
    </style>
</head>
<body>

<?php
    // Determine Back Button Logic
    // If coming from POST (Create New), back goes to Form to create another or retry
    // If coming from GET (Dashboard/History), back goes to Dashboard
    $back_url = "dashboard.php?tab=instant";
    $back_title = "Kembali ke Dashboard";
    
    if (isset($_POST['generate'])) {
        $back_url = "instant_create.php";
        $back_title = "Buat Baru / Kembali";
    }
    ?>

    <div class="no-print">
        <div class="toolbar-title">
            <a href="<?php echo $back_url; ?>" class="btn-action btn-secondary" title="<?php echo $back_title; ?>">
                <svg style="width:20px;height:20px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
            </a>
            <span>Preview Sertifikat Instan</span>
        </div>
        
        <div class="btn-group">
            <a href="instant_create.php" class="btn-action btn-secondary">
               <svg style="width:18px;height:18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
               Buat Baru
            </a>
            <button class="btn-action btn-primary" onclick="window.print()">
               <svg style="width:18px;height:18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
               Cetak / Simpan PDF
            </button>
        </div>
    </div>
    
    <!-- Spacing for fixed header -->
    <div class="no-print" style="position: relative; height: 80px; background: transparent; border: none; box-shadow: none;"></div>

    <div class="certificate-container style-<?php echo $template; ?>">
        
        <?php if ($template === 'modern'): ?>
            <!-- MODERN TEMPLATE -->
             <div class="style-modern">
                <h1 class="header-title"><?php echo !empty($title_text) ? htmlspecialchars($title_text) : 'Certificate of Appreciation'; ?></h1>
                <p class="subtitle"><?php echo !empty($subtitle_text) ? htmlspecialchars($subtitle_text) : 'PROUDLY PRESENTED TO'; ?></p>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <div class="role-badge"><?php echo htmlspecialchars($role); ?></div>

                <p class="description">
                    <?php if(!empty($desc_text)): ?>
                        <?php echo htmlspecialchars($desc_text); ?>
                    <?php else: ?>
                        <?php echo !empty($lead_text) ? htmlspecialchars($lead_text) : 'For their outstanding performance and unwavering dedication.'; ?> <br>
                        <?php echo !empty($footer_text) ? htmlspecialchars($footer_text) : 'We wish them continued success in their future endeavors at <strong>' . htmlspecialchars($institution) . '</strong>.'; ?>
                    <?php endif; ?>
                </p>

                <div class="date-signature" style="width: 80%; margin-top: auto; padding-bottom: 20px;">
                    <div class="box" style="text-align: left;">
                        <p style="font-weight: 600; font-size: 18px; margin-bottom: 5px; color: #111;"><?php echo !empty($date_text) ? htmlspecialchars($date_text) : date('d F Y'); ?></p>
                        <p style="font-size: 13px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px;">Date</p>
                    </div>
                    <div class="box" style="text-align: right;">
                        <div style="font-family: 'Great Vibes', cursive; font-size: 32px; color: #111; margin-bottom: -10px;">
                            <?php echo !empty($signature_text) ? htmlspecialchars($signature_text) : 'Director'; ?>
                        </div>
                        <div style="width: 150px; border-bottom: 1px solid #d1d5db; height: 10px; display: inline-block;"></div>
                        <p style="font-size: 13px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-top: 5px;">Signature</p>
                    </div>
                </div>
            </div>

        <?php elseif ($template === 'fancy'): ?>
            <!-- FANCY TEMPLATE -->
             <div class="style-fancy">
                <h1 class="header-title"><?php echo !empty($title_text) ? htmlspecialchars($title_text) : 'Certificate of Achievement'; ?></h1>
                <p style="font-family: 'Playfair Display', serif; font-size: 20px;"><?php echo !empty($subtitle_text) ? htmlspecialchars($subtitle_text) : 'This certificate is awarded to'; ?></p>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <p class="description">
                    <?php if(!empty($desc_text)): ?>
                        <?php echo htmlspecialchars($desc_text); ?>
                    <?php else: ?>
                        <?php echo !empty($lead_text) ? htmlspecialchars($lead_text) : 'In recognition of your dedication as'; ?> <strong><?php echo htmlspecialchars($role); ?></strong><br>
                        <?php echo !empty($footer_text) ? htmlspecialchars($footer_text) : 'from <strong>' . htmlspecialchars($institution) . '</strong>.'; ?>
                    <?php endif; ?>
                </p>

                <div class="date-signature">
                    <div class="box">
                        <div class="line" style="border-style: dashed;"></div>
                        <p><?php echo !empty($date_text) ? htmlspecialchars($date_text) : 'Date'; ?></p>
                    </div>
                    <div class="box">
                        <div class="line" style="border-style: dashed;"></div>
                        <p><?php echo !empty($signature_text) ? htmlspecialchars($signature_text) : 'Signature'; ?></p>
                    </div>
                </div>
            </div>

        <?php elseif ($template === 'minimal'): ?>
            <!-- MINIMAL TEMPLATE -->
            <div class="style-minimal">
                <h1 class="header-title"><?php echo !empty($title_text) ? htmlspecialchars($title_text) : 'CERTIFICATE OF COMPLETION'; ?></h1>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <p class="description">
                    <?php if(!empty($desc_text)): ?>
                        <?php echo htmlspecialchars($desc_text); ?>
                    <?php else: ?>
                        <?php echo !empty($lead_text) ? htmlspecialchars($lead_text) : 'Has successfully completed the requirements for'; ?> <br>
                        <strong style="color: var(--theme-color); display:block; margin: 10px 0; font-size: 24px;"><?php echo htmlspecialchars($role); ?></strong>
                        <?php echo !empty($footer_text) ? htmlspecialchars($footer_text) : 'at <strong>' . htmlspecialchars($institution) . '</strong>.'; ?>
                    <?php endif; ?>
                </p>

                <div class="date-signature" style="width: 60%; margin-top: 60px;">
                    <div class="box">
                        <p style="margin-bottom: 5px; font-weight: 600;"><?php echo !empty($date_text) ? htmlspecialchars($date_text) : date('d F Y'); ?></p>
                        <p style="font-size: 12px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px;">Date Awarded</p>
                    </div>
                    <div class="box">
                        <div class="line" style="width: 150px; border-color: #e5e7eb;"></div>
                        <p style="font-size: 12px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px;"><?php echo !empty($signature_text) ? htmlspecialchars($signature_text) : 'Authorized Signature'; ?></p>
                    </div>
                </div>
            </div>

        <?php elseif ($template === 'corporate'): ?>
            <!-- CORPORATE TEMPLATE -->
            <div class="style-corporate">
                <div class="sidebar">
                    <div class="badge-decoration"></div>
                </div>
                <div class="content">
                    <h1 class="header-title"><?php echo !empty($title_text) ? htmlspecialchars($title_text) : 'Certificate'; ?><?php if(empty($title_text)): ?><br><span style="font-weight: 300; font-size: 32px; color: #6b7280;">Of Participation</span><?php endif; ?></h1>
                    <div style="width: 50px; height: 5px; background: var(--theme-color); margin: 20px 0;"></div>
                    
                    <p style="font-size: 18px; color: #6b7280; letter-spacing: 1px; text-transform: uppercase;"><?php echo !empty($subtitle_text) ? htmlspecialchars($subtitle_text) : 'Presented to'; ?></p>
                    <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                    
                    <p class="description" style="text-align: left; max-width: 80%;">
                        <?php if(!empty($desc_text)): ?>
                            <?php echo htmlspecialchars($desc_text); ?>
                        <?php else: ?>
                            <?php echo !empty($lead_text) ? htmlspecialchars($lead_text) : 'For their valuable contribution and active participation as'; ?> <strong><?php echo htmlspecialchars($role); ?></strong> <?php echo !empty($footer_text) ? htmlspecialchars($footer_text) : 'in the event organized by <strong>' . htmlspecialchars($institution) . '</strong>.'; ?>
                        <?php endif; ?>
                    </p>
                    
                    <div class="date-signature" style="width: 100%; margin-top: auto;">
                        <div class="box" style="text-align: left;">
                             <p style="font-weight: 700; color: #111;"><?php echo !empty($date_text) ? htmlspecialchars($date_text) : date('d . m . Y'); ?></p>
                             <p style="font-size: 13px; color: #6b7280;">DATE</p>
                        </div>
                        <div class="box" style="text-align: left;">
                             <div style="width: 150px; border-bottom: 1px solid #ccc; height: 20px;"></div>
                             <p style="font-size: 13px; color: #6b7280; margin-top: 5px;"><?php echo !empty($signature_text) ? htmlspecialchars($signature_text) : 'SIGNATURE'; ?></p>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($template === 'dark'): ?>
            <!-- DARK TEMPLATE -->
            <div class="style-dark">
                <h1 class="header-title"><?php echo !empty($title_text) ? htmlspecialchars($title_text) : 'Certificate of Excellence'; ?></h1>
                <p style="color: #9ca3af; letter-spacing: 4px; text-transform: uppercase; font-size: 14px; margin-bottom: 40px;"><?php echo !empty($subtitle_text) ? htmlspecialchars($subtitle_text) : 'This is to certify that'; ?></p>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <p class="description" style="color: #d1d5db; max-width: 700px; text-align: center;">
                    <?php if(!empty($desc_text)): ?>
                            <?php echo htmlspecialchars($desc_text); ?>
                    <?php else: ?>
                        <?php echo !empty($lead_text) ? htmlspecialchars($lead_text) : 'Has demonstrated outstanding performance and dedication as'; ?> <br>
                        <span style="color: var(--theme-color); font-size: 28px; font-weight: 700; display: block; margin: 15px 0;"><?php echo htmlspecialchars($role); ?></span>
                        <?php echo !empty($footer_text) ? htmlspecialchars($footer_text) : 'We are proud to acknowledge their achievement at ' . htmlspecialchars($institution) . '.'; ?>
                    <?php endif; ?>
                </p>

                <div class="date-signature" style="margin-top: 60px;">
                    <div class="box">
                        <p style="color: white;"><?php echo !empty($date_text) ? htmlspecialchars($date_text) : date('F d, Y'); ?></p>
                        <div style="width: 50px; height: 2px; background: var(--theme-color); margin: 5px auto;"></div>
                        <p style="font-size: 12px; color: #6b7280; margin-top: 5px;">DATE</p>
                    </div>
                    <div class="box">
                        <p style="color: white;"><?php echo !empty($signature_text) ? htmlspecialchars($signature_text) : 'Dr. Director'; ?></p>
                        <div style="width: 50px; height: 2px; background: var(--theme-color); margin: 5px auto;"></div>
                        <p style="font-size: 12px; color: #6b7280; margin-top: 5px;">SIGNATURE</p>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- CLASSIC TEMPLATE (Default) -->
            <div class="border-pattern">
                <h1 class="header-title"><?php echo !empty($title_text) ? htmlspecialchars($title_text) : 'Sertifikat Penghargaan'; ?></h1>
                <p class="subtitle"><?php echo !empty($subtitle_text) ? htmlspecialchars($subtitle_text) : 'Diberikan Kepada:'; ?></p>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <p class="description">
                    <?php if(!empty($desc_text)): ?>
                            <?php echo htmlspecialchars($desc_text); ?>
                    <?php else: ?>
                        <?php echo !empty($lead_text) ? htmlspecialchars($lead_text) : 'Atas partisipasinya yang luar biasa sebagai'; ?> <br>
                        <span class="bold-text" style="font-size: 28px;"><?php echo htmlspecialchars($role); ?></span> <br>
                        <?php echo !empty($footer_text) ? htmlspecialchars($footer_text) : 'Mewakili <span class="bold-text">' . htmlspecialchars($institution) . '</span>'; ?>
                    <?php endif; ?>
                </p>
                
                <?php if(empty($desc_text) && empty($footer_text)): ?>
                <p class="description">
                    Dalam acara "Seminar Teknologi & Inovasi Digital 2026"
                </p>
                <?php endif; ?>

                <div class="date-signature">
                    <div class="box">
                        <p><?php echo !empty($date_text) ? htmlspecialchars($date_text) : date('d F Y'); ?></p>
                        <div style="height: 50px;"></div>
                        <div class="line"></div>
                        <p>Panitia Penyelenggara</p>
                    </div>
                    
                    <div class="box">
                        <p>Jakarta, Indonsia</p>
                         <div style="height: 50px;"></div>
                        <div class="line"></div>
                        <p><?php echo !empty($signature_text) ? htmlspecialchars($signature_text) : 'Direktur Utama'; ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script>
        function adjustLongText(elementClass) {
            const elements = document.querySelectorAll(elementClass);
            elements.forEach(el => {
                let currentSize = parseFloat(window.getComputedStyle(el, null).getPropertyValue('font-size'));
                
                // Allow reducing down to 20px
                while (el.scrollWidth > el.clientWidth && currentSize > 20) {
                    currentSize -= 1;
                    el.style.fontSize = currentSize + 'px';
                }
            });
        }

        // Run on load
        window.onload = function() {
            adjustLongText('.person-name');
            // Optional: adjust header if needed
            // adjustLongText('.header-title'); 
        };

        // Re-run before print to be safe
        window.onbeforeprint = function() {
             adjustLongText('.person-name');
        };
    </script>
</body>
</html>
    <!-- Floating Control Panel for Manual Adjustments (Modern Glass) -->
    <div class="control-panel no-print" id="controlPanel">
        <div class="drag-handle">::</div>
        <div class="control-group">
            <label>Size</label>
            <input type="range" id="sizeSlider" min="20" max="200" value="80">
        </div>
        <div class="separator"></div>
        <div class="control-group">
            <label>Vert (Y)</label>
            <input type="range" id="ySlider" min="-200" max="200" value="0">
        </div>
        <div class="separator"></div>
        <div class="control-group">
            <label>Horiz (X)</label>
            <input type="range" id="xSlider" min="-300" max="300" value="0">
        </div>
        <button class="close-btn-mini" onclick="document.getElementById('controlPanel').style.display='none'">&times;</button>
    </div>

    <style>
        .control-panel {
            display: none; /* Hidden by default */
            position: fixed;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            /* Modern Dark Glassmorphism */
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            z-index: 9999;
            width: auto;
            min-width: 450px;
            flex-direction: row;
            align-items: center;
            gap: 15px;
            animation: floatUp 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes floatUp {
            from { transform: translate(-50%, 20px); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }

        .drag-handle {
            color: rgba(255,255,255,0.4);
            font-weight: bold;
            letter-spacing: -2px;
            cursor: move;
            margin-right: 5px;
            user-select: none;
        }

        .separator {
            width: 1px;
            height: 25px;
            background: rgba(255,255,255,0.1);
        }

        .control-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 120px;
        }
        .control-group label {
            font-size: 9px;
            text-transform: uppercase;
            font-weight: 700;
            color: rgba(255,255,255,0.7);
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }
        .control-group input[type="range"] {
            width: 100%;
            height: 4px;
            cursor: pointer;
            accent-color: #38bdf8; /* Light blue accent */
            background: rgba(255,255,255,0.1);
            border-radius: 2px;
            appearance: none;
        }
        .control-group input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 12px;
            width: 12px;
            border-radius: 50%;
            background: #38bdf8;
            cursor: pointer;
        }

        .close-btn-mini {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            margin-left: 5px;
            transition: background 0.2s;
        }
        .close-btn-mini:hover {
            background: rgba(239, 68, 68, 0.8); /* Red on hover */
        }
         
        /* Interactive Name Styling */
        .person-name {
            cursor: pointer; 
            position: relative;
            user-select: none;
            transition: all 0.2s;
            border: 2px dashed transparent;
            border-radius: 8px;
            padding: 5px 15px;
            z-index: 10; /* Ensure on top */
        }
        .person-name:hover {
            border-color: rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.05);
            text-shadow: 0 0 15px rgba(255,255,255,0.2);
        }
    </style>

    <script>
        const nameEl = document.querySelector('.person-name');
        const controlPanel = document.getElementById('controlPanel');
        const sizeSlider = document.getElementById('sizeSlider');
        const ySlider = document.getElementById('ySlider');
        const xSlider = document.getElementById('xSlider');

        // Toggle Panel on Name Click
        nameEl.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent document click from closing it immediately
            controlPanel.style.display = 'flex';
            
            // Highlight element
            nameEl.style.border = "2px dashed var(--theme-color)";
        });

        // Close when clicking outside
        document.addEventListener('click', (e) => {
            if (!controlPanel.contains(e.target) && e.target !== nameEl) {
                controlPanel.style.display = 'none';
                nameEl.style.border = "2px dashed transparent";
            }
        });

        // Initialize sliders
        if(nameEl) {
            let currentSize = parseInt(window.getComputedStyle(nameEl).fontSize);
            sizeSlider.value = currentSize;

            sizeSlider.addEventListener('input', (e) => {
                nameEl.style.fontSize = e.target.value + 'px';
            });

            ySlider.addEventListener('input', (e) => { updateTransform(); });
            xSlider.addEventListener('input', (e) => { updateTransform(); });

            function updateTransform() {
                 nameEl.style.transform = `translate(${xSlider.value}px, ${ySlider.value}px)`;
            }

            // --- DRAG LOGIC ---
            let isDragging = false;
            let startX, startY;
            // We need to track cumulative translation because sliders are absolute
            // Simplification: We update sliders on drag, so sliders remain source of truth
            
            nameEl.addEventListener('mousedown', (e) => {
                isDragging = true;
                startX = e.clientX;
                startY = e.clientY;
                controlPanel.style.display = 'flex'; // Show controls on drag start too
            });
            
            document.addEventListener('mousemove', (e) => {
                if (!isDragging) return;
                e.preventDefault();
                
                const currentXVal = parseInt(xSlider.value);
                const currentYVal = parseInt(ySlider.value);
                
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;
                
                // Update sliders
                xSlider.value = currentXVal + dx;
                ySlider.value = currentYVal + dy;
                
                updateTransform();
                
                // Reset start for next frame (since we updated base value)
                startX = e.clientX;
                startY = e.clientY;
            });

            document.addEventListener('mouseup', () => {
                isDragging = false;
            });
        }
    </script>
</body>
</html>
