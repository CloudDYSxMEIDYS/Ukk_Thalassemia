<?php
session_start();
include 'connect_db.php';

if (empty($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Delete operator record
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $sql = "DELETE FROM tb_operator WHERE id_operator = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>Record berhasil dihapus.</div>";
    }
}

// Get list with joins
$operator = mysqli_query($conn, "
    SELECT op.*, pd.nama_pendonor, ps.nama_pasien, ad.nama as nama_admin
    FROM tb_operator op
    LEFT JOIN tb_pendonor pd ON op.pendonor_masuk = pd.id_pendonor
    LEFT JOIN tb_pasien ps ON op.pasien_tujuan = ps.id_pasien
    LEFT JOIN tb_admin ad ON op.id_admin = ad.id_admin
    ORDER BY op.id_operator DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Records - Admin Panel</title>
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
    <a href="pasien.php"><i class="fas fa-hospital-user me-2"></i>Data Pasien</a>
    <a href="operator.php" class="active"><i class="fas fa-user-tie me-2"></i>Operator</a>
    <a href="reward.php"><i class="fas fa-gift me-2"></i>Reward</a>
    <a href="logout.php" style="margin-top: 30px; color: #ffcccc;"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<div class="main-content">
    <h3 class="mb-4"><i class="fas fa-user-tie me-2"></i>Operator - Donation Records</h3>
    <?php echo $message; ?>

    <div class="card">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Transaksi Donasi (<?php echo mysqli_num_rows($operator); ?> data)</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Pendonor</th>
                        <th>Pasien</th>
                        <th>Admin</th>
                        <th>Jadwal</th>
                        <th>Tgl Donor</th>
                        <th>Hasil</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($operator)): ?>
                        <tr>
                            <td><?php echo $row['id_operator']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pendonor'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pasien'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_admin'] ?? '-'); ?></td>
                            <td><?php echo $row['jadwal_screening']; ?></td>
                            <td><?php echo $row['tanggal_donor']; ?></td>
                            <td>
                                <?php 
                                    $hasil = $row['hasil_screening'] ?? '';
                                    if ($hasil === 'Lulus') {
                                        echo "<span class='badge bg-success'>Lulus</span>";
                                    } elseif ($hasil === 'Tidak Lulus') {
                                        echo "<span class='badge bg-danger'>Tidak Lulus</span>";
                                    } else {
                                        echo "<span class='badge bg-warning'>Pending</span>";
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="operator.php?delete=<?php echo $row['id_operator']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px; padding: 15px; background: #f0f8ff; border-radius: 8px; border-left: 4px solid #0066cc;">
        <p class="mb-0">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Info:</strong> Untuk membuat jadwal donasi baru, gunakan fitur 
            <a href="admin_schedule.php">Penjadwalan Pendonor</a>.
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>