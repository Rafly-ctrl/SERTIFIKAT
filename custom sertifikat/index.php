<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Sertifikat - Buat Sertifikat Profesional</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f8fafc;
            /* Override global background for landing to have specific gradient mesh */
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-color: #0f172a; /* Dark theme landing */
            color: #f8fafc;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 0;
            margin-bottom: 4rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(to right, #818cf8, #e879f9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }
        .nav-links {
            display: flex;
            gap: 1rem;
        }
        .btn-nav {
            padding: 0.6rem 1.25rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-login { color: #cbd5e1; }
        .btn-login:hover { color: white; }
        .btn-register { background: white; color: #0f172a; box-shadow: 0 0 20px rgba(255,255,255,0.2); }
        .btn-register:hover { transform: scale(1.05); box-shadow: 0 0 30px rgba(255,255,255,0.3); }

        /* Hero Section */
        .hero {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 6rem;
            position: relative;
        }
        /* Background Glow */
        .hero::before {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 120%; height: 200%;
            background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, rgba(0,0,0,0) 60%);
            z-index: -1;
            pointer-events: none;
        }

        .hero-title {
            font-size: 4rem;
            line-height: 1.1;
            letter-spacing: -0.04em;
            margin-bottom: 1.5rem;
            color: white;
            text-shadow: none; /* override global */
            background: none; /* override global */
            -webkit-text-fill-color: white;
        }
        .hero-title span {
            background: linear-gradient(to right, #818cf8, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-desc {
            font-size: 1.25rem;
            color: #94a3b8;
            margin-bottom: 3rem;
            line-height: 1.6;
        }
        
        .hero-btns {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        .btn-hero {
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.2s;
        }
        .btn-primary-hero {
            background: #4f46e5;
            color: white;
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.5);
        }
        .btn-primary-hero:hover { transform: translateY(-3px); background: #4338ca; }
        
        .btn-secondary-hero {
            background: rgba(255,255,255,0.1);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .btn-secondary-hero:hover { background: rgba(255,255,255,0.15); }

        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 6rem;
        }
        .feature-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 2rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(99, 102, 241, 0.3);
        }
        .icon-box {
            width: 50px; height: 50px;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #818cf8;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        .feature-title { font-size: 1.25rem; font-weight: 700; color: white; margin-bottom: 0.5rem; }
        .feature-desc { color: #94a3b8; font-size: 0.95rem; line-height: 1.6; }

        /* ... existing media queries ... */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .navbar { flex-direction: column; gap: 1rem; }
            .hero-btns { flex-direction: column; }
            .btn-hero { justify-content: center; }
        }

        /* --- ANIMATIONS --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulseGlow {
            0% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
            50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.7; }
            100% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
        }

        @keyframes floatCard {
            0% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
        }

        /* Apply Animations */
        .navbar { animation: fadeInUp 0.8s ease-out; }
        
        .hero-title { 
            animation: fadeInUp 0.8s ease-out 0.2s forwards; 
            opacity: 0; /* Star hidden */
        }
        
        .hero-desc { 
            animation: fadeInUp 0.8s ease-out 0.4s forwards; 
            opacity: 0;
        }
        
        .hero-btns { 
            animation: fadeInUp 0.8s ease-out 0.6s forwards; 
            opacity: 0;
        }

        .hero::before {
            animation: pulseGlow 8s infinite ease-in-out;
        }

        .features {
            animation: fadeInUp 0.8s ease-out 0.8s forwards;
            opacity: 0;
        }

        /* Interactive Card Hover */
        .feature-card {
            /* Keep existing transitions */
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.2);
            border-color: rgba(129, 140, 248, 0.4);
        }
        .feature-card:hover .icon-box {
            transform: scale(1.1) rotate(5deg);
            background: rgba(99, 102, 241, 0.2);
            transition: all 0.3s;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- Navbar -->
        <nav class="navbar">
            <div class="logo">Studio Sertifikat</div>
            <div class="nav-links">
                <a href="login.php" class="btn-nav btn-login">Masuk</a>
                <a href="register.php" class="btn-nav btn-register">Daftar Sekarang</a>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <h1 class="hero-title">
                Buat Sertifikat Profesional <br>
                <span>Dalam Hitungan Detik</span>
            </h1>
            <p class="hero-desc">
                Platform all-in-one untuk mendesain, mengelola, dan menerbitkan sertifikat digital.
                Pilih template instan atau buat desain custom sesuka hati.
            </p>
            <div class="hero-btns">
                <a href="register.php" class="btn-hero btn-primary-hero" style="padding: 1.2rem 2.5rem; font-size: 1.2rem;">
                    Buat Sertifikat Sekarang
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </a>
            </div>
        </section>

        <!-- Features Grid -->
        <section class="features">
            <!-- Feature 1 -->
            <div class="feature-card">
                <div class="icon-box">⚡</div>
                <h3 class="feature-title">Template Instan</h3>
                <p class="feature-desc">Tidak perlu skill desain. Cukup pilih template modern, classic, atau fancy, isi data, dan langsung jadi.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="feature-card">
                <div class="icon-box">🎨</div>
                <h3 class="feature-title">Custom Editor</h3>
                <p class="feature-desc">Ingin kebebasan total? Gunakan editor Drag & Drop kami untuk membuat sertifikat yang benar-benar unik.</p>
            </div>

            <!-- Feature 3 -->
            <div class="feature-card">
                <div class="icon-box">🖨️</div>
                <h3 class="feature-title">Siap Cetak (HD)</h3>
                <p class="feature-desc">Export hasil desain ke format berkualitas tinggi yang siap untuk dicetak atau dibagikan secara digital.</p>
            </div>
        </section>

        <!-- Footer -->
        <footer style="text-align: center; color: #64748b; padding-bottom: 2rem; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 2rem;">
            &copy; 2026 Studio Sertifikat. All rights reserved.
        </footer>
    </div>
</body>
</html>
