<?php
session_start();
include 'connect_db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pendonor = (int) ($_POST['id_pendonor'] ?? 0);
    $hasil = trim($_POST['hasil_screening'] ?? '');
    $tgl_donor = $_POST['tanggal_donor'] ?: date('Y-m-d');
    $catatan = trim($_POST['catatan'] ?? '');

    // Validasi
    $errors = [];
    if ($id_pendonor === 0) $errors[] = 'ID Pendonor harus diisi dan valid.';
    if ($hasil === '') $errors[] = 'Pilih hasil screening.';

    if (count($errors) > 0) {
        $message = "<div class='alert alert-danger'><ul class='mb-0'>";
        foreach ($errors as $e) $message .= "<li>".htmlspecialchars($e)."</li>";
        $message .= "</ul></div>";
    } else {
        // Cek apakah pendonor ada
        $cek = mysqli_prepare($conn, "SELECT id_pendonor, nama_pendonor FROM tb_pendonor WHERE id_pendonor = ?");
        mysqli_stmt_bind_param($cek, 'i', $id_pendonor);
        mysqli_stmt_execute($cek);
        $res = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($res) === 0) {
            $message = "<div class='alert alert-danger'>ID Pendonor tidak ditemukan.</div>";
        } else {
            $pendonor = mysqli_fetch_assoc($res);
            $nama_pendonor = $pendonor['nama_pendonor'];

            // Insert ke tb_operator
            $sql = "INSERT INTO tb_operator (pendonor_masuk, hasil_screening, tanggal_donor, kendala) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'isss', $id_pendonor, $hasil, $tgl_donor, $catatan);
            $ok = mysqli_stmt_execute($stmt);

            if ($ok) {
                // Tambah reward (10 points)
                $power_reward = 10;
                $sql2 = "INSERT INTO tb_reward (id_pendonor, power_reward, tanggal) VALUES (?, ?, CURDATE())";
                $s2 = mysqli_prepare($conn, $sql2);
                mysqli_stmt_bind_param($s2, 'ii', $id_pendonor, $power_reward);
                mysqli_stmt_execute($s2);

                $message = "<div class='alert alert-success'>Terima kasih " . htmlspecialchars($nama_pendonor) . "! Donasi Anda berhasil dicatat.<br>Anda mendapatkan <strong>".  $power_reward ." points</strong> reward.</div>";
                $message .= "<p><a href='index.html' class='btn btn-primary'>Kembali ke Beranda</a></p>";
            } else {
                $message = "<div class='alert alert-danger'>Gagal menyimpan data donasi. Coba lagi.</div>";
            }
            @mysqli_stmt_close($stmt);
            @mysqli_stmt_close($s2);
        }
        @mysqli_stmt_close($cek);
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Konfirmasi Donor - Donor Darah Thalassemia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.html">Donor Darah Thalassemia</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.html">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="cara_donor.php">Cara Mendonor</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <h3>Formulir Konfirmasi Donor</h3>
      <?php echo $message; ?>

      <form method="POST">
        <div class="mb-2">
          <label class="form-label">ID Pendonor</label>
          <input type="number" name="id_pendonor" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Hasil Screening</label>
          <select name="hasil_screening" class="form-select">
            <option value="Lulus">Lulus</option>
            <option value="Tidak Lulus">Tidak Lulus</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">Tanggal Donor</label>
          <input type="date" name="tanggal_donor" class="form-control">
        </div>
        <div class="mb-2">
          <label class="form-label">Catatan / Kendala</label>
          <textarea name="catatan" class="form-control" rows="3"></textarea>
        </div>
        <button class="btn btn-success" type="submit">Kirim Konfirmasi</button>
      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>