<?php
// Koneksi database sederhana untuk lingkungan lokal (XAMPP)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'db_thalasemia';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Gagal koneksi ke database. Pastikan MySQL (XAMPP) berjalan dan konfigurasi benar.');
}

// Tidak perlu menampilkan apa-apa di halaman — file ini hanya menyediakan variabel `$conn`.

