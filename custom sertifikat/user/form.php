<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Peserta - E-Sertifikat</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Buat Sertifikat Anda</h1>
        
        <div class="card">
            <h2>Data Peserta</h2>
            <form action="certificate.php" method="POST">
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" required placeholder="Contoh: Budi Santoso">
                </div>
                
                <div class="form-group">
                    <label for="institution">Asal Instansi</label>
                    <input type="text" id="institution" name="institution" required placeholder="Contoh: Universitas Indonesia">
                </div>
                
                <div class="form-group">
                    <label>Pilih Desain Sertifikat</label>
                    <div class="template-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-top: 0.5rem;">
                        <label class="template-card" style="border: 2px solid #e5e7eb; padding: 1rem; border-radius: 8px; cursor: pointer; transition: all 0.3s;">
                            <input type="radio" name="template" value="classic" checked style="display: none;">
                            <div class="preview" style="height: 80px; background: #fffaf0; border: 4px double #daa520; margin-bottom: 0.5rem; position: relative;">
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #daa520; font-family: serif; font-size: 0.5rem;">Classic Gold</div>
                            </div>
                            <div style="text-align: center; font-weight: 600;">Classic</div>
                        </label>
                        
                        <label class="template-card" style="border: 2px solid #e5e7eb; padding: 1rem; border-radius: 8px; cursor: pointer; transition: all 0.3s;">
                            <input type="radio" name="template" value="modern" style="display: none;">
                            <div class="preview" style="height: 80px; background: #e0f2fe; border-left: 8px solid #0284c7; margin-bottom: 0.5rem; position: relative;">
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #0284c7; font-family: sans-serif; font-size: 0.5rem; font-weight: bold;">Modern Tech</div>
                            </div>
                            <div style="text-align: center; font-weight: 600;">Modern</div>
                        </label>

                        <label class="template-card" style="border: 2px solid #e5e7eb; padding: 1rem; border-radius: 8px; cursor: pointer; transition: all 0.3s;">
                            <input type="radio" name="template" value="fancy" style="display: none;">
                            <div class="preview" style="height: 80px; background: #fdf2f8; border: 2px dashed #db2777; margin-bottom: 0.5rem; position: relative;">
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #db2777; font-family: cursive; font-size: 0.5rem;">Fancy Arts</div>
                            </div>
                            <div style="text-align: center; font-weight: 600;">Fancy</div>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="color">Warna Tema</label>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <input type="color" id="theme_color" name="theme_color" value="#daa520" style="width: 50px; height: 50px; padding: 0; border: none; border-radius: 8px; cursor: pointer;">
                        <span style="color: var(--text-muted); font-size: 0.9rem;">Klik kotak untuk ubah warna</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="role">Sebagai</label>
                    <select id="role" name="role" required>
                        <option value="" disabled selected>Pilih Peran...</option>
                        <option value="Peserta">Peserta</option>
                        <option value="Pembicara">Pembicara</option>
                        <option value="Panitia">Panitia</option>
                        <option value="Juara 1">Juara 1</option>
                        <option value="Juara 2">Juara 2</option>
                        <option value="Juara 3">Juara 3</option>
                    </select>
                </div>
                
                <button type="submit" name="generate" class="btn">Generate Sertifikat</button>
            </form>
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="../index.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>
