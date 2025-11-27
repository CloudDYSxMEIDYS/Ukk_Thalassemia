# Setup Guide - Membuat Akun Admin Pertama

Panduan langkah demi langkah untuk setup sistem Donor Darah Thalassemia dan membuat akun admin pertama.

---

## 1. Persyaratan Awal

Pastikan sudah installed:
- **XAMPP** (Apache + MySQL) — download dari https://www.apachefriends.org/
- **Web Browser** (Chrome, Edge, Firefox, dll)
- **Text Editor** (VS Code, Notepad++, dll) — opsional

---

## 2. Setup Database

### Langkah A: Buka phpMyAdmin
1. Start XAMPP (klik "Start" di Apache dan MySQL)
2. Buka browser dan ke: `http://localhost/phpmyadmin`
3. Login dengan username `root` (password kosong)

### Langkah B: Buat Database
1. Klik tab **"SQL"** di halaman utama
2. Salin dan paste kode di bawah:

```sql
CREATE DATABASE IF NOT EXISTS db_thalasemia;
```

3. Klik **"Go"** untuk jalankan
4. Database `db_thalasemia` sudah terbuat ✓

### Langkah C: Import Tabel-Tabel

1. Klik menu **"Import"** di phpMyAdmin
2. Klik **"Choose File"** dan pilih file: `database.sql`
   - File ini ada di folder: `C:\xampp\htdocs\Ukk_Thalassemia\`
3. Di bagian bawah, pastikan **"Database"** dipilih: `db_thalasemia`
4. Klik **"Go"** untuk import
5. Tunggu hingga selesai ✓

**Hasil:** Semua tabel sudah terbuat (tb_admin, tb_pendonor, tb_pasien, dll)

---

## 3. Membuat Password Hash (Bcrypt)

Admin password harus di-hash menggunakan bcrypt untuk keamanan. Ada beberapa cara:

### Cara 1: Gunakan Online Tool (Mudah)
1. Buka: https://www.bcryptgenerator.com/
2. Di bagian **"Password"**, masukkan password yang diinginkan
   - Contoh: `admin123`
3. Di bagian **"Rounds"**, gunakan nilai default (10-12)
4. Klik **"HASH"**
5. Copy hasil hash (string panjang yang dimulai dengan `$2y$`)
   - Contoh: `$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/R1K`

### Cara 2: Gunakan PHP (Local)
1. Buat file baru: `hash_password.php` di `C:\xampp\htdocs\Ukk_Thalassemia\`
2. Isi dengan kode:

```php
<?php
$password = "admin123"; // ganti dengan password yang diinginkan
$hashed = password_hash($password, PASSWORD_BCRYPT);
echo "Password: " . $password . "<br>";
echo "Hash: " . $hashed . "<br>";
?>
```

3. Buka di browser: `http://localhost/Ukk_Thalassemia/hash_password.php`
4. Copy hash yang ditampilkan

### Cara 3: Gunakan Terminal (Advanced)
Jika punya PHP installed di system:

```bash
php -r "echo password_hash('admin123', PASSWORD_BCRYPT);"
```

Copy hasilnya.

---

## 4. Insert Admin Ke Database

### Langkah A: Buka phpMyAdmin
1. Buka: `http://localhost/phpmyadmin`
2. Klik database **`db_thalasemia`**
3. Klik tabel **`tb_admin`**

### Langkah B: Insert Data Admin
1. Klik tab **"Insert"** 
2. Isi form dengan data:
   - **id_admin**: Biarkan kosong (auto-increment)
   - **username**: `admin` (atau username pilihan)
   - **nama**: `Administrator` (atau nama Anda)
   - **password**: Paste hash password dari Step 3
   - **level**: Pilih **`superadmin`** (dari dropdown)

3. Klik **"Go"** untuk insert
4. Data admin sudah tersimpan ✓

### Langkah C: Verifikasi (Optional)
1. Di phpMyAdmin, klik tabel `tb_admin`
2. Lihat data — harus ada 1 row dengan username `admin`

---

## 5. Test Login

### Test Admin Login
1. Buka URL: `http://localhost/Ukk_Thalassemia/login.php`
2. Isi form:
   - **Username**: `admin` (atau username yang dibuat)
   - **Password**: `admin123` (atau password asli, bukan hash)
3. Klik **"MASUK"**
4. Jika berhasil → redirect ke **Dashboard** ✓

### Jika Login Gagal
**Kemungkinan penyebab:**
- Password tidak di-hash dengan benar → gunakan bcrypt generator ulang
- Username salah → cek di phpMyAdmin apakah username sudah benar
- Database tidak terkoneksi → cek `connect_db.php` (localhost, root, db_thalasemia)

---

## 6. Create Admin Tambahan (Optional)

Ulangi Step 3-4 untuk membuat admin/operator lain dengan level berbeda:

| Username | Nama | Level | Fungsi |
|---|---|---|---|
| admin | Administrator | superadmin | Super admin (akses penuh) |
| operator1 | Operator 1 | operator | Penjadwalan pendonor |
| admin2 | Admin 2 | admin | Admin (akses penuh tanpa super) |

---

## 7. Navigasi Sistem

### Untuk Public (Pendonor)
```
http://localhost/Ukk_Thalassemia/ 
    ↓
Klik "Daftar Sekarang" 
    ↓
cara_donor.php (isi form pendaftaran)
    ↓
pendaftaran_sukses.php (terima ID pendonor)
```

### Untuk Admin
```
http://localhost/Ukk_Thalassemia/login.php
    ↓
Login dengan username & password
    ↓
Auto-redirect:
  • Superadmin/Admin → dashboard.php
  • Operator → admin_schedule.php
```

---

## 8. Menu Admin Setelah Login

### Dashboard (Superadmin/Admin)
- **Statistik**: Total pendonor, pasien, donasi, reward
- **Riwayat donasi terbaru**
- **Sidebar menu**:
  - Dashboard
  - Data Pendonor
  - Data Pasien
  - Operator
  - Reward
  - Profil
  - Logout

### Penjadwalan (Operator)
- **Daftar pendonor** yang belum dijadwalkan
- **Inline form** untuk pilih tanggal & pasien
- **Tombol "Jadwalkan"** untuk create schedule

---

## 9. Database Connection

File: `C:\xampp\htdocs\Ukk_Thalassemia\connect_db.php`

Konfigurasi default:
```php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'db_thalasemia';
```

Jika berbeda (production), update file ini.

---

## 10. Troubleshooting

### Error: "Koneksi gagal ke database"
- Pastikan MySQL running (XAMPP panel)
- Cek `connect_db.php` — apakah host, user, password benar?
- Cek database name: harus `db_thalasemia`

### Error: "Username tidak ditemukan"
- Cek di phpMyAdmin, apakah username sudah di-insert ke tb_admin?
- Pastikan tidak ada typo

### Error: "Password salah"
- Cek apakah password sudah di-hash dengan bcrypt
- Jangan paste hash di login form — gunakan password asli
- Verify hash di phpMyAdmin — lihat kolom `password`

### Lupa Password Admin
1. Buka phpMyAdmin
2. Klik tabel `tb_admin`
3. Edit row admin
4. Update kolom `password` dengan hash bcrypt baru
5. Klik save

---

## 11. Keamanan Dasar

⚠️ **Untuk Production (Server Asli), lakukan:**

1. **Ganti default password** (user `root`)
2. **Gunakan HTTPS** (bukan HTTP)
3. **Disable file upload** jika tidak perlu
4. **Set database credentials** di environment variable (bukan hardcoded)
5. **Backup database** secara berkala
6. **Update PHP & MySQL** ke versi terbaru

---

## 12. File Penting

```
Ukk_Thalassemia/
├── connect_db.php          ← Database connection
├── database.sql            ← SQL schema & tabel
├── login.php               ← Admin login page
├── dashboard.php           ← Admin dashboard
├── admin_schedule.php      ← Operator scheduling
├── cara_donor.php          ← Pendonor registration
├── donor_success.php       ← Post-donation form
└── index.html              ← Public homepage
```

---

## Quick Checklist

```
□ XAMPP installed & running
□ Apache & MySQL active
□ Database db_thalasemia created
□ database.sql imported
□ Password di-hash dengan bcrypt
□ Admin account inserted ke tb_admin
□ Login test berhasil
□ Dashboard accessible
□ Pendonor bisa daftar
□ Admin bisa schedule pendonor
```

---

## Next Steps

Setelah setup selesai:
1. ✅ Test seluruh flow (register pendonor → admin schedule → confirm donation)
2. ✅ Customize homepage (logo, kontak, info)
3. ✅ Add foto kegiatan ke galeri
4. ✅ Create CRUD pages (manage pendonor, pasien, etc) — optional
5. ✅ Deploy ke production (jika siap)

---

**Support:** Untuk pertanyaan, cek file dokumentasi lain atau hubungi developer.

**Version:** 1.0 | November 26, 2025

