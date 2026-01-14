<?php
require_once '../config.php';

if (!isset($_POST['generate'])) {
    header("Location: form.php");
    exit();
}

$name = trim($_POST['name']);
$institution = trim($_POST['institution']);
$role = trim($_POST['role']);
$template = isset($_POST['template']) ? $_POST['template'] : 'classic';
$theme_color = isset($_POST['theme_color']) ? $_POST['theme_color'] : '#daa520';

// Save to database
$stmt = $conn->prepare("INSERT INTO participants (name, institution, role, template_style, theme_color) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $institution, $role, $template, $theme_color);
$stmt->execute();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat - <?php echo htmlspecialchars($name); ?></title>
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
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Open Sans', sans-serif;
        }

        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .btn-print {
            background: #4f46e5;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .btn-back {
            background: #6b7280;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            margin-right: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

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

        /* --- CLASSIC STYLE --- */
        .style-classic .border-pattern {
            width: 100%;
            height: 100%;
            border: 10px double #1f2937;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }
        .style-classic .border-pattern::before {
            content: '';
            position: absolute;
            top: 5px; left: 5px; right: 5px; bottom: 5px;
            border: 2px solid var(--theme-color);
            pointer-events: none;
        }
        .style-classic .header-title {
            font-size: 60px;
            font-family: 'Merriweather', serif;
            font-weight: 700;
            text-transform: uppercase;
            color: #1f2937;
            letter-spacing: 5px;
            margin: 0;
            border-bottom: 2px solid var(--theme-color);
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .style-classic .person-name {
            font-family: 'Great Vibes', cursive;
            font-size: 80px;
            color: var(--theme-color);
            margin: 10px 0;
            line-height: 1.2;
        }

        /* --- MODERN STYLE --- */
        .style-modern {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding-left: 100px;
            color: #333;
        }
        .style-modern::before {
            content: '';
            position: absolute;
            top: 0; left: 0; bottom: 0;
            width: 50px;
            background: var(--theme-color);
        }
        .style-modern::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 300px;
            height: 300px;
            background: var(--theme-color);
            clip-path: polygon(100% 0, 0 0, 100% 100%);
            opacity: 0.1;
        }
        .style-modern .header-title {
            font-family: 'Roboto', sans-serif;
            font-weight: 900;
            font-size: 50px;
            text-transform: uppercase;
            color: var(--theme-color);
            margin-bottom: 10px;
        }
        .style-modern .subtitle {
            font-family: 'Roboto', sans-serif;
            font-weight: 300;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }
        .style-modern .person-name {
            font-family: 'Roboto', sans-serif;
            font-weight: 700;
            font-size: 70px;
            color: #111;
            margin-bottom: 20px;
        }
        .style-modern .description {
            font-size: 18px;
            max-width: 70%;
            line-height: 1.6;
        }

        /* --- FANCY STYLE --- */
        .style-fancy {
            width: 100%;
            height: 100%;
            border: 3px dashed var(--theme-color);
            padding: 40px;
            box-sizing: border-box;
            background-color: #fffaf0;
            text-align: center;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .style-fancy .header-title {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 700;
            font-size: 70px;
            color: var(--theme-color);
            margin-bottom: 20px;
        }
        .style-fancy .person-name {
            font-family: 'Great Vibes', cursive;
            font-size: 90px;
            color: #333;
            text-decoration: underline;
            text-decoration-color: var(--theme-color);
            margin-bottom: 30px;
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

        /* Print Settings */
        @media print {
            @page { 
                size: landscape;
                margin: 0;
            }
            body { 
                background: white;
                -webkit-print-color-adjust: exact;
            }
            .certificate-container {
                box-shadow: none;
                width: 100vw;
                height: 100vh;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="form.php" class="btn-back">Kembali</a>
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="certificate-container style-<?php echo $template; ?>">
        
        <?php if ($template === 'modern'): ?>
            <!-- MODERN TEMPLATE -->
             <div class="style-modern">
                <h1 class="header-title">Certificate of Appreciation</h1>
                <p class="subtitle">Proudly Presented To</p>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <p class="description">
                    For their outstanding performance and contribution as <br>
                    <span class="bold-text" style="font-size: 24px; color: var(--theme-color);"><?php echo htmlspecialchars($role); ?></span> <br>
                    Representing <span class="bold-text"><?php echo htmlspecialchars($institution); ?></span>
                </p>

                <div class="date-signature" style="width: 70%; margin-top: 60px;">
                    <div class="box" style="text-align: left;">
                        <p><?php echo date('d F Y'); ?></p>
                        <p style="font-size: 14px; color: #666;">Date</p>
                    </div>
                    <div class="box" style="text-align: left;">
                        <img src="" alt="" height="40"> <!-- Signature placeholder -->
                        <div class="line" style="width: 150px; border-color: var(--theme-color);"></div>
                        <p style="font-size: 14px; color: #666;">Program Director</p>
                    </div>
                </div>
            </div>

        <?php elseif ($template === 'fancy'): ?>
            <!-- FANCY TEMPLATE -->
             <div class="style-fancy">
                <h1 class="header-title">Certificate of Achievement</h1>
                <p style="font-family: 'Playfair Display', serif; font-size: 20px;">This certificate is awarded to</p>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <p class="description">
                    In recognition of your dedication as <strong><?php echo htmlspecialchars($role); ?></strong><br>
                    from <strong><?php echo htmlspecialchars($institution); ?></strong>.
                </p>

                <div class="date-signature">
                    <div class="box">
                        <div class="line" style="border-style: dashed;"></div>
                        <p>Date</p>
                    </div>
                    <div class="box">
                        <div class="line" style="border-style: dashed;"></div>
                        <p>Signature</p>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- CLASSIC TEMPLATE (Default) -->
            <div class="border-pattern">
                <h1 class="header-title">Sertifikat Penghargaan</h1>
                <p class="subtitle">Diberikan Kepada:</p>
                
                <div class="person-name"><?php echo htmlspecialchars($name); ?></div>
                
                <p class="description">
                    Atas partisipasinya yang luar biasa sebagai <br>
                    <span class="bold-text" style="font-size: 28px;"><?php echo htmlspecialchars($role); ?></span> <br>
                    Mewakili <span class="bold-text"><?php echo htmlspecialchars($institution); ?></span>
                </p>
                
                <p class="description">
                    Dalam acara "Seminar Teknologi & Inovasi Digital 2026"
                </p>

                <div class="date-signature">
                    <div class="box">
                        <p><?php echo date('d F Y'); ?></p>
                        <div style="height: 50px;"></div>
                        <div class="line"></div>
                        <p>Panitia Penyelenggara</p>
                    </div>
                    
                    <div class="box">
                        <p>Jakarta, Indonsia</p>
                         <div style="height: 50px;"></div>
                        <div class="line"></div>
                        <p>Direktur Utama</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
