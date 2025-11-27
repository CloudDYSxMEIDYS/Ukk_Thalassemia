Donor Darah Thalassemia — README
================================

Ringkasan singkat
-----------------
Project kecil ini menyediakan situs publik dan panel admin untuk mengelola donor darah khusus pasien thalassemia.

Fitur utama (singkat)
- Halaman publik: beranda, syarat donor, cara donor, galeri, testimoni
- Pendaftaran pendonor dan konfirmasi donor
- Panel admin: login dan dashboard statistik

Persyaratan
-----------
- XAMPP (Apache + MySQL)
- Browser modern (Chrome, Edge, Firefox)

Setup cepat (lokal)
-------------------
1. Salin folder ke: `C:\xampp\htdocs\Ukk_Thalassemia`
2. Buka phpMyAdmin: `http://localhost/phpmyadmin`
3. Buat database bernama `db_thalasemia` dan import `database.sql`
4. Periksa `connect_db.php` (default: host=localhost, user=root, pass="")
5. (Opsional) Set password admin: hash baru lalu UPDATE `tb_admin`.

URL utama
---------
- Beranda: `http://localhost/Ukk_Thalassemia/`
- Login: `http://localhost/Ukk_Thalassemia/login.php`
- Pendaftaran: `http://localhost/Ukk_Thalassemia/cara_donor.php`

File penting
-----------
- `connect_db.php` — koneksi DB (variabel `$conn` tersedia)
- `database.sql` — skema dan tabel awal
- `index.html`, `cara_donor.php`, `donor_success.php` — alur pengguna
- `login.php`, `dashboard.php`, `logout.php` — admin
- `assets/css/style.css` — styling

Database (singkat)
------------------
Beberapa tabel penting: `tb_admin`, `tb_pendonor`, `tb_pasien`, `tb_operator`, `tb_reward`, `tb_blaspesan`.
Lihat `database.sql` untuk detail kolom.

Keamanan & catatan
------------------
- Gunakan prepared statements untuk input user (sudah diterapkan di beberapa file).
- Jangan gunakan akun `root` di production.
- Implementasikan HTTPS & CSRF untuk deployment.

Langkah berikutnya (opsional)
- Rapikan form dan validasi server-side
- Tambah halaman manajemen CRUD untuk pendonor/pasien
- Tambah upload gambar untuk galeri
- Integrasi WhatsApp/API notifikasi (placeholder saat ini)

Butuh bantuan?
--------------
Beri tahu saya file mana yang ingin Anda rapikan selanjutnya. Saya bisa:
- Tidy `donor_success.php` (prepared statements + pesan singkat)
- Tambah validasi form
- Tambah halaman admin untuk menjadwalkan donor

Terima kasih — versi singkat README dibuat untuk kemudahan penggunaan lokal.

November 26, 2025
      • Error handling
