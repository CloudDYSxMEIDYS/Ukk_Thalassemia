<?php
session_start();
include 'connect_db.php';

if (empty($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Delete reward
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $sql = "DELETE FROM tb_reward WHERE id_reward = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>Reward berhasil dihapus.</div>";
    }
}

// Add reward
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pendonor_id = (int) ($_POST['id_pendonor'] ?? 0);
    $power_reward = (int) ($_POST['power_reward'] ?? 0);

    if ($pendonor_id > 0 && $power_reward > 0) {
        $sql = "INSERT INTO tb_reward (id_pendonor, power_reward, tanggal) VALUES (?, ?, CURDATE())";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ii', $pendonor_id, $power_reward);
        if (mysqli_stmt_execute($stmt)) {
            $message = "<div class='alert alert-success'>Reward berhasil ditambahkan.</div>";
        }
    }
}

// Get list with pendonor info
$reward = mysqli_query($conn, "
    SELECT r.*, pd.nama_pendonor 
    FROM tb_reward r
    LEFT JOIN tb_pendonor pd ON r.id_pendonor = pd.id_pendonor
    ORDER BY r.id_reward DESC
");

// Get pendonor list for dropdown
$pendonor_list = mysqli_query($conn, "SELECT id_pendonor, nama_pendonor FROM tb_pendonor ORDER BY nama_pendonor ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reward Management - Admin Panel</title>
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
    <a href="operator.php"><i class="fas fa-user-tie me-2"></i>Operator</a>
    <a href="reward.php" class="active"><i class="fas fa-gift me-2"></i>Reward</a>
    <a href="logout.php" style="margin-top: 30px; color: #ffcccc;"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<div class="main-content">
    <h3 class="mb-4"><i class="fas fa-gift me-2"></i>Reward Management</h3>
    <?php echo $message; ?>

    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0">Tambah Reward Baru</h6>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pilih Pendonor</label>
                        <select class="form-select" name="id_pendonor" required>
                            <option value="">-- Pilih Pendonor --</option>
                            <?php while ($p = mysqli_fetch_assoc($pendonor_list)): ?>
                                <option value="<?php echo $p['id_pendonor']; ?>">
                                    <?php echo htmlspecialchars($p['nama_pendonor']); ?> (ID: <?php echo $p['id_pendonor']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Power Reward (Poin)</label>
                        <input type="number" class="form-control" name="power_reward" min="1" value="10" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Reward</button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Reward</h6>
                    <h3 class="text-danger">
                        <?php 
                            $total = mysqli_query($conn, "SELECT SUM(power_reward) as total FROM tb_reward");
                            $t = mysqli_fetch_assoc($total);
                            echo $t['total'] ?? 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Penerima</h6>
                    <h3 class="text-success">
                        <?php 
                            $count = mysqli_query($conn, "SELECT COUNT(DISTINCT id_pendonor) as cnt FROM tb_reward");
                            $c = mysqli_fetch_assoc($count);
                            echo $c['cnt'] ?? 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Reward (<?php echo mysqli_num_rows($reward); ?> data)</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Pendonor</th>
                        <th>Power Reward</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($reward)): ?>
                        <tr>
                            <td><?php echo $row['id_reward']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pendonor'] ?? 'N/A'); ?></td>
                            <td><span class="badge bg-success"><?php echo $row['power_reward']; ?> pts</span></td>
                            <td><?php echo $row['tanggal']; ?></td>
                            <td>
                                <a href="reward.php?delete=<?php echo $row['id_reward']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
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