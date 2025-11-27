<?php
session_start();
include 'connect_db.php';

if (empty($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Delete pasien
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $sql = "DELETE FROM tb_pasien WHERE id_pasien = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>Pasien berhasil dihapus.</div>";
    }
}

// Add/Edit pasien
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_pasien'] ?? 0);
    $nama = trim($_POST['nama_pasien'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $umur = (int) ($_POST['umur'] ?? 0);
    $gol = trim($_POST['golongan_darah'] ?? '');
    $kebutuhan = trim($_POST['kebutuhan_tranfusi'] ?? '');
    $jadwal = $_POST['jadwal_tranfus_terdekat'] ?: null;
    $kondisi = trim($_POST['kondisi'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if ($id > 0) {
        $sql = "UPDATE tb_pasien SET nama_pasien=?, alamat=?, umur=?, golongan_darah=?, kebutuhan_tranfusi=?, jadwal_tranfus_terdekat=?, kondisi=?, no_hp=? WHERE id_pasien=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssidssss', $nama, $alamat, $umur, $gol, $kebutuhan, $jadwal, $kondisi, $no_hp, $id);
    } else {
        $sql = "INSERT INTO tb_pasien (nama_pasien, alamat, umur, golongan_darah, kebutuhan_tranfusi, jadwal_tranfus_terdekat, kondisi, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssidssss', $nama, $alamat, $umur, $gol, $kebutuhan, $jadwal, $kondisi, $no_hp);
    }
    
    if (mysqli_stmt_execute($stmt)) {
        $message = $id > 0 ? "<div class='alert alert-success'>Pasien berhasil diupdate.</div>" : "<div class='alert alert-success'>Pasien berhasil ditambahkan.</div>";
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $sql = "SELECT * FROM tb_pasien WHERE id_pasien = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $edit_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$pasien = mysqli_query($conn, "SELECT * FROM tb_pasien ORDER BY id_pasien DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - Admin Panel</title>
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
    <a href="pendonor.php"><i class="fas fa-users me-2"></i>Data Pendonor</a>
    <a href="pasien.php" class="active"><i class="fas fa-hospital-user me-2"></i>Data Pasien</a>
    <a href="operator.php"><i class="fas fa-user-tie me-2"></i>Operator</a>
    <a href="reward.php"><i class="fas fa-gift me-2"></i>Reward</a>
    <a href="logout.php" style="margin-top: 30px; color: #ffcccc;"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<div class="main-content">
    <h3 class="mb-4"><i class="fas fa-hospital-user me-2"></i>Data Pasien</h3>
    <?php echo $message; ?>

    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0"><?php echo $edit_data ? 'Edit Pasien' : 'Tambah Pasien Baru'; ?></h6>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pasien</label>
                        <input type="text" class="form-control" name="nama_pasien" value="<?php echo htmlspecialchars($edit_data['nama_pasien'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" class="form-control" name="no_hp" value="<?php echo htmlspecialchars($edit_data['no_hp'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Umur</label>
                        <input type="number" class="form-control" name="umur" min="0" value="<?php echo $edit_data['umur'] ?? ''; ?>" required>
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
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kebutuhan Tranfusi</label>
                        <input type="text" class="form-control" name="kebutuhan_tranfusi" placeholder="Contoh: Rutin 2 bulan" value="<?php echo htmlspecialchars($edit_data['kebutuhan_tranfusi'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="2"><?php echo htmlspecialchars($edit_data['alamat'] ?? ''); ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jadwal Tranfusi Terdekat</label>
                        <input type="date" class="form-control" name="jadwal_tranfus_terdekat" value="<?php echo $edit_data['jadwal_tranfus_terdekat'] ?? ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi Kesehatan</label>
                        <input type="text" class="form-control" name="kondisi" value="<?php echo htmlspecialchars($edit_data['kondisi'] ?? ''); ?>">
                    </div>
                </div>
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_pasien" value="<?php echo $edit_data['id_pasien']; ?>">
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Update</button>
                    <a href="pasien.php" class="btn btn-secondary">Batal</a>
                <?php else: ?>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Pasien (<?php echo mysqli_num_rows($pasien); ?> data)</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Golongan</th>
                        <th>Kebutuhan</th>
                        <th>Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($pasien)): ?>
                        <tr>
                            <td><?php echo $row['id_pasien']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pasien']); ?></td>
                            <td><?php echo $row['umur']; ?></td>
                            <td><?php echo htmlspecialchars($row['golongan_darah']); ?></td>
                            <td><?php echo htmlspecialchars($row['kebutuhan_tranfusi']); ?></td>
                            <td><?php echo $row['jadwal_tranfus_terdekat']; ?></td>
                            <td>
                                <a href="pasien.php?edit=<?php echo $row['id_pasien']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="pasien.php?delete=<?php echo $row['id_pasien']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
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