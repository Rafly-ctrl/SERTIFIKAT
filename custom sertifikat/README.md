# Panduan Menjalankan Aplikasi Custom Sertifikat

Aplikasi ini dibangun menggunakan PHP Native. Berikut cara menjalankannya di VS Code dan Browser.

## Persyaratan
Pastikan Anda sudah menginstall **XAMPP** (Apache & MySQL).

## Langkah 1: Persiapan Database
1. Buka **XAMPP Control Panel** dan start module **Apache** dan **MySQL**.
2. Buka browser dan akses [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
3. Buat database baru dengan nama `custom_sertifikat`.
4. Pilih database tersebut, lalu ke menu **Import**.
5. Pilih file `database.sql` yang ada di folder project ini, lalu klik **Go/Kirim**.

## Langkah 2: Menjalankan Aplikasi

### Cara 1: Lewat Browser (Direkomendasikan)
Karena folder project Anda ada di `htdocs`, cara paling stabil adalah akses langsung via Apache XAMPP.
1. Pastikan folder project bernama `custom sertifikat` ada di dalam `C:\xampp\htdocs\`.
2. Buka browser dan akses:
   Run: [http://localhost/custom sertifikat/](http://localhost/custom sertifikat/)

### Cara 2: Lewat Terminal VS Code
Jika Anda ingin menjalankan server lewat terminal VS Code:
1. Buka Terminal di VS Code (`Ctrl + ` `).
2. Ketik perintah berikut:
   ```bash
   php -S localhost:8000
   ```
3. Buka browser dan akses: [http://localhost:8000](http://localhost:8000)

> **Catatan:** Pastikan XAMPP MySQL tetap menyala agar bisa login dan menyimpan data.
