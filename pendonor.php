<?php
session_start();
include 'connect_db.php';

if (empty($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Delete pendonor
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $sql = "DELETE FROM tb_pendonor WHERE id_pendonor = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>Pendonor berhasil dihapus.</div>";
    }
}

// Add/Edit pendonor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_pendonor'] ?? 0);
    $nama = trim($_POST['nama_pendonor'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $umur = (int) ($_POST['umur'] ?? 0);
    $gol = trim($_POST['golongan_darah'] ?? '');
    $berat = (float) ($_POST['berat_badan'] ?? 0);
    $tgl_terakhir = $_POST['tanggal_terakhir_donor'] ?: null;
    $kesediaan = trim($_POST['kesediaan_dicarikan_pasien'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if ($id > 0) {
        // Update
        $sql = "UPDATE tb_pendonor SET nama_pendonor=?, alamat=?, umur=?, golongan_darah=?, berat_badan=?, tanggal_terakhir_donor=?, kesediaan_dicarikan_pasien=?, no_hp=? WHERE id_pendonor=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssidsissi', $nama, $alamat, $umur, $gol, $berat, $tgl_terakhir, $kesediaan, $no_hp, $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "<div class='alert alert-success'>Pendonor berhasil diupdate.</div>";
        }
    } else {
        // Insert
        $sql = "INSERT INTO tb_pendonor (nama_pendonor, alamat, umur, golongan_darah, berat_badan, tanggal_terakhir_donor, kesediaan_dicarikan_pasien, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssidsiss', $nama, $alamat, $umur, $gol, $berat, $tgl_terakhir, $kesediaan, $no_hp);
        if (mysqli_stmt_execute($stmt)) {
            $message = "<div class='alert alert-success'>Pendonor berhasil ditambahkan.</div>";
        }
    }
}

// Get edit data
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $sql = "SELECT * FROM tb_pendonor WHERE id_pendonor = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $edit_data = mysqli_fetch_assoc($result);
}

// Get list
$pendonor = mysqli_query($conn, "SELECT * FROM tb_pendonor ORDER BY id_pendonor DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendonor - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%); color: white; min-height: 100vh; position: fixed; left: 0; top: 0; width: 250px; padding: 20px 0; overflow-y: auto; }
        .sidebar a { color: rgba(255,255,255,0.8); padding: 12px 20px; display: block; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); color: white; }
        .main-content { margin-left: 250px; padding: 20px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-sm { padding: 4px 8px; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="sidebar">
    <div style="padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px;">
        <img src="img/smk-hidayah-150x150.png" alt="SMK Hidayah" style="height: 50px; margin-bottom: 10px;">
        <h5 style="margin: 0;">ADMIN PANEL</h5>
    </div>
    <a href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a>
    <a href="pendonor.php" class="active"><i class="fas fa-users me-2"></i>Data Pendonor</a>
    <a href="pasien.php"><i class="fas fa-hospital-user me-2"></i>Data Pasien</a>
    <a href="operator.php"><i class="fas fa-user-tie me-2"></i>Operator</a>
    <a href="reward.php"><i class="fas fa-gift me-2"></i>Reward</a>
    <a href="logout.php" style="margin-top: 30px; color: #ffcccc;"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<div class="main-content">
    <h3 class="mb-4"><i class="fas fa-users me-2"></i>Data Pendonor</h3>
    <?php echo $message; ?>

    <!-- Form Tambah/Edit -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0"><?php echo $edit_data ? 'Edit Pendonor' : 'Tambah Pendonor Baru'; ?></h6>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pendonor</label>
                        <input type="text" class="form-control" name="nama_pendonor" value="<?php echo htmlspecialchars($edit_data['nama_pendonor'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" class="form-control" name="no_hp" value="<?php echo htmlspecialchars($edit_data['no_hp'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Umur</label>
                        <input type="number" class="form-control" name="umur" min="10" value="<?php echo $edit_data['umur'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.1" class="form-control" name="berat_badan" value="<?php echo $edit_data['berat_badan'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Golongan Darah</label>
                        <select class="form-select" name="golongan_darah" required>
                            <option value="">Pilih...</option>
                            <option value="O+" <?php echo ($edit_data['golongan_darah'] ?? '') === 'O+' ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo ($edit_data['golongan_darah'] ?? '') === 'O-' ? 'selected' : ''; ?>>O-</option>
                            <option value="A+" <?php echo ($edit_data['golongan_darah'] ?? '') === 'A+' ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo ($edit_data['golongan_darah'] ?? '') === 'A-' ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo ($edit_data['golongan_darah'] ?? '') === 'B+' ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo ($edit_data['golongan_darah'] ?? '') === 'B-' ? 'selected' : ''; ?>>B-</option>
                            <option value="AB+" <?php echo ($edit_data['golongan_darah'] ?? '') === 'AB+' ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo ($edit_data['golongan_darah'] ?? '') === 'AB-' ? 'selected' : ''; ?>>AB-</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="2"><?php echo htmlspecialchars($edit_data['alamat'] ?? ''); ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Terakhir Donor</label>
                        <input type="date" class="form-control" name="tanggal_terakhir_donor" value="<?php echo $edit_data['tanggal_terakhir_donor'] ?? ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bersedia Dicarikan Pasien?</label>
                        <select class="form-select" name="kesediaan_dicarikan_pasien">
                            <option value="yes" <?php echo ($edit_data['kesediaan_dicarikan_pasien'] ?? '') === 'yes' ? 'selected' : ''; ?>>Ya</option>
                            <option value="no" <?php echo ($edit_data['kesediaan_dicarikan_pasien'] ?? '') === 'no' ? 'selected' : ''; ?>>Tidak</option>
                        </select>
                    </div>
                </div>
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_pendonor" value="<?php echo $edit_data['id_pendonor']; ?>">
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Update</button>
                    <a href="pendonor.php" class="btn btn-secondary">Batal</a>
                <?php else: ?>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Pendonor (<?php echo mysqli_num_rows($pendonor); ?> data)</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Golongan</th>
                        <th>Berat</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($pendonor)): ?>
                        <tr>
                            <td><?php echo $row['id_pendonor']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pendonor']); ?></td>
                            <td><?php echo $row['umur']; ?></td>
                            <td><?php echo htmlspecialchars($row['golongan_darah']); ?></td>
                            <td><?php echo $row['berat_badan']; ?> kg</td>
                            <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                            <td>
                                <a href="pendonor.php?edit=<?php echo $row['id_pendonor']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="pendonor.php?delete=<?php echo $row['id_pendonor']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>