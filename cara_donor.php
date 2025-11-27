<?php
session_start();
include 'connect_db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Ambil data + sanitize ringan
  $nama   = trim($_POST['nama_pendonor'] ?? '');
  $alamat = trim($_POST['alamat'] ?? '');
  $umur   = (int) ($_POST['umur'] ?? 0);
  $gol    = trim($_POST['golongan_darah'] ?? '');
  $berat  = (float) ($_POST['berat_badan'] ?? 0);
  $tgl_terakhir = $_POST['tanggal_terakhir_donor'] ?: null;
  $kesediaan = trim($_POST['kesediaan_dicarikan_pasien'] ?? 'no');
  $no_hp = trim($_POST['no_hp'] ?? '');

  // Validasi server-side sederhana
  $errors = [];
  if ($nama === '') $errors[] = 'Nama harus diisi.';
  if ($umur < 17) $errors[] = 'Umur minimal 17 tahun.';
  if ($berat < 45) $errors[] = 'Berat badan minimal 45 kg.';
  // nomor HP: hanya angka dan +, panjang 9-15 digit
  $hp_clean = preg_replace('/[^0-9+]/', '', $no_hp);
  if ($hp_clean === '' || !preg_match('/^\+?[0-9]{9,15}$/', $hp_clean)) $errors[] = 'Masukkan nomor HP/WA yang valid.';

  if (count($errors) === 0) {
    // Simpan ke tb_pendonor (prepared statement)
    $sql = "INSERT INTO tb_pendonor (nama_pendonor, alamat, umur, golongan_darah, berat_badan, tanggal_terakhir_donor, kesediaan_dicarikan_pasien, no_hp)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssidsiss', $nama, $alamat, $umur, $gol, $berat, $tgl_terakhir, $kesediaan, $hp_clean);
    $ok = mysqli_stmt_execute($stmt);

    if ($ok) {
      $id_pendonor = mysqli_insert_id($conn);

      // Tambah entri pesan (placeholder WA)
      $sql2 = "INSERT INTO tb_blaspesan (jenis_pesan, kirim_ke, trigger_waktu, nomor_hp_alternatif) VALUES (?, ?, ?, ?)";
      $jenis = 'konfirmasi_pendaftaran';
      $waktu = date('Y-m-d H:i:s');
      $alt = '';
      $s2 = mysqli_prepare($conn, $sql2);
      mysqli_stmt_bind_param($s2, 'ssss', $jenis, $hp_clean, $waktu, $alt);
      mysqli_stmt_execute($s2);

      // Redirect ke halaman sukses pendaftaran
      header('Location: pendaftaran_sukses.php?id='.$id_pendonor.'&nama='.urlencode($nama).'&hp='.urlencode($hp_clean));
      exit;
    } else {
      $message = "<div class='alert alert-danger'>Gagal mendaftar. Coba lagi.</div>";
    }
    @mysqli_stmt_close($stmt);
    @mysqli_stmt_close($s2);
  } else {
    // Tampilkan error gabungan
    $message = "<div class='alert alert-danger'><ul class='mb-0'>";
    foreach ($errors as $e) $message .= "<li>".htmlspecialchars($e)."</li>";
    $message .= "</ul></div>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cara Mendonor - Donor Darah Thalassemia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.html"><i class="fas fa-droplet me-2"></i>Donor Darah Thalassemia</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.html">Beranda</a></li>
        <li class="nav-item"><a class="nav-link active" href="cara_donor.php">Cara Mendonor</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row">
    <div class="col-lg-8">
      <h2 class="mb-4">Cara Mendonor</h2>

      <ol>
        <li><strong>Mendaftar sebagai pendonor</strong> — isi form pendaftaran di samping dengan data lengkap.</li>
        <li><strong>Menunggu konfirmasi admin</strong> — admin akan menghubungi Anda via WhatsApp untuk verifikasi dan penjadwalan.</li>
        <li><strong>Admin menjadwalkan screening & memilih pasien</strong> — admin akan mengatur jadwal screening dan mengkoordinasikan pasien jika diperlukan.</li>
        <li><strong>Melakukan donor darah</strong> — datang ke rumah sakit/rumah donor yang ditunjuk sesuai jadwal.</li>
        <li><strong>Mengisi form setelah donor</strong> — setelah donor berhasil, isi formulir konfirmasi donor untuk mencatat donasi.</li>
        <li><strong>Mendapatkan point reward & testimoni</strong> — setelah konfirmasi donor, Anda akan mendapatkan reward points, dapat menulis testimoni, dan menunggu reminder untuk jadwal berikutnya.</li>
      </ol>

      <hr>

      <h4 class="mt-4">Form Konfirmasi Donor (Jika sudah melakukan donor)</h4>
      <p>Jika Anda sudah melakukan donor, silakan isi formulir konfirmasi <a href="donor_success.php">di sini</a>.</p>

    </div>

    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Form Pendaftaran Pendonor</h5>
          <?php echo $message; ?>
          <form method="POST">
            <div class="mb-2">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="nama_pendonor" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" class="form-control" rows="2"></textarea>
            </div>
            <div class="row">
              <div class="col-6 mb-2">
                <label class="form-label">Umur</label>
                <input type="number" name="umur" class="form-control" min="10" required>
              </div>
              <div class="col-6 mb-2">
                <label class="form-label">Berat Badan (kg)</label>
                <input type="number" step="0.1" name="berat_badan" class="form-control" required>
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label">Golongan Darah</label>
              <select name="golongan_darah" class="form-select" required>
                <option value="">Pilih...</option>
                <option>O+</option>
                <option>O-</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">Tanggal Terakhir Donor (jika ada)</label>
              <input type="date" name="tanggal_terakhir_donor" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">Bersedia dicarikan pasien?</label>
              <select name="kesediaan_dicarikan_pasien" class="form-select">
                <option value="yes">Yes</option>
                <option value="no">No</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">Nomor HP (WhatsApp)</label>
              <input type="text" name="no_hp" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100 mt-3" type="submit"><i class="fas fa-user-plus me-2"></i>Daftar Sebagai Pendonor</button>
          </form>
        </div>
      </div>

      <div class="mt-3 text-center small text-muted">
        Nomor admin WA (placeholder): +62 812-3456-7890
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>