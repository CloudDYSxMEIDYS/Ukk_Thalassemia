<?php
session_start();
include 'connect_db.php';

// Simple admin check
if (empty($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit;
}
$admin_id = (int) $_SESSION['id_admin'];
$message = '';

// Handle scheduling form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pendonor_id'])) {
    $pendonor_id = (int) $_POST['pendonor_id'];
    $jadwal = $_POST['jadwal_screening'] ?: null;
    $pasien = !empty($_POST['pasien_tujuan']) ? (int) $_POST['pasien_tujuan'] : null;

    if (empty($jadwal)) {
        $message = "<div class='alert alert-danger'>Pilih tanggal jadwal terlebih dahulu.</div>";
    } else {
        $sql = "INSERT INTO tb_operator (id_admin, pendonor_masuk, jadwal_screening, pasien_tujuan) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'iisi', $admin_id, $pendonor_id, $jadwal, $pasien);
        $ok = mysqli_stmt_execute($stmt);
        if ($ok) {
            // Notify pendonor via tb_blaspesan (placeholder)
            $q = mysqli_prepare($conn, "SELECT no_hp, nama_pendonor FROM tb_pendonor WHERE id_pendonor = ?");
            mysqli_stmt_bind_param($q, 'i', $pendonor_id);
            mysqli_stmt_execute($q);
            $res = mysqli_stmt_get_result($q);
            $row = mysqli_fetch_assoc($res);
            $no_hp = $row['no_hp'] ?? '';
            $nama = $row['nama_pendonor'] ?? '';

            $jenis = 'jadwal_screening';
            $waktu = date('Y-m-d H:i:s');
            $alt = '';
            $s2 = mysqli_prepare($conn, "INSERT INTO tb_blaspesan (jenis_pesan, kirim_ke, trigger_waktu, nomor_hp_alternatif) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($s2, 'ssss', $jenis, $no_hp, $waktu, $alt);
            mysqli_stmt_execute($s2);

            $message = "<div class='alert alert-success'>Jadwal berhasil dibuat untuk pendonor ID {$pendonor_id} (".htmlspecialchars($nama).").</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal membuat jadwal. Coba lagi.</div>";
        }
        @mysqli_stmt_close($stmt);
    }
}

// Ambil daftar pendonor yang belum dijadwalkan (belum ada di tb_operator)
$sql = "SELECT * FROM tb_pendonor WHERE id_pendonor NOT IN (SELECT pendonor_masuk FROM tb_operator) ORDER BY id_pendonor DESC";
$pendonor_list = mysqli_query($conn, $sql);

// Ambil daftar pasien untuk pilihan (opsional)
$patients = mysqli_query($conn, "SELECT id_pasien, nama_pasien FROM tb_pasien ORDER BY nama_pasien ASC");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Penjadwalan Pendonor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  <h3>Penjadwalan Pendonor</h3>
  <?php echo $message; ?>

  <p class="text-muted">Daftar pendonor yang belum dijadwalkan. Pilih tanggal screening dan (opsional) pasien tujuan.</p>

  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Umur</th>
          <th>Golongan</th>
          <th>No HP</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($p = mysqli_fetch_assoc($pendonor_list)): ?>
          <tr>
            <td><?php echo $p['id_pendonor']; ?></td>
            <td><?php echo htmlspecialchars($p['nama_pendonor']); ?></td>
            <td><?php echo (int)$p['umur']; ?></td>
            <td><?php echo htmlspecialchars($p['golongan_darah']); ?></td>
            <td><?php echo htmlspecialchars($p['no_hp']); ?></td>
            <td>
              <form method="POST" class="d-flex gap-2 align-items-center">
                <input type="hidden" name="pendonor_id" value="<?php echo $p['id_pendonor']; ?>">
                <input type="date" name="jadwal_screening" class="form-control form-control-sm" required>
                <select name="pasien_tujuan" class="form-select form-select-sm">
                  <option value="">- Pilih pasien (opsional) -</option>
                  <?php mysqli_data_seek($patients, 0); while ($pt = mysqli_fetch_assoc($patients)): ?>
                    <option value="<?php echo $pt['id_pasien']; ?>"><?php echo htmlspecialchars($pt['nama_pasien']); ?></option>
                  <?php endwhile; ?>
                </select>
                <button class="btn btn-sm btn-primary" type="submit">Jadwalkan</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <p class="small text-muted mt-4">Setelah menjadwalkan, system membuat record di `tb_operator` dan menambahkan pesan ke `tb_blaspesan` sebagai placeholder notifikasi.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>