<?php
session_start();
include 'connect_db.php';

if (empty($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$id_admin = $_SESSION['id_admin'];

// Get admin data
$sql = "SELECT * FROM tb_admin WHERE id_admin = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id_admin);
mysqli_stmt_execute($stmt);
$admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nama = trim($_POST['nama'] ?? '');
    
    if (!empty($nama)) {
        $sql = "UPDATE tb_admin SET nama = ? WHERE id_admin = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'si', $nama, $id_admin);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['nama'] = $nama;
            $message = "<div class='alert alert-success'>Profil berhasil diperbarui.</div>";
            // Refresh data
            $sql = "SELECT * FROM tb_admin WHERE id_admin = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'i', $id_admin);
            mysqli_stmt_execute($stmt);
            $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        }
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    if (!empty($old_pass) && !empty($new_pass) && !empty($confirm_pass)) {
        if ($new_pass === $confirm_pass) {
            if (password_verify($old_pass, $admin['password'])) {
                $hashed = password_hash($new_pass, PASSWORD_BCRYPT);
                $sql = "UPDATE tb_admin SET password = ? WHERE id_admin = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'si', $hashed, $id_admin);
                if (mysqli_stmt_execute($stmt)) {
                    $message = "<div class='alert alert-success'>Password berhasil diubah.</div>";
                }
            } else {
                $message = "<div class='alert alert-danger'>Password lama tidak sesuai.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Password baru tidak cocok.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    <a href="reward.php"><i class="fas fa-gift me-2"></i>Reward</a>
    <a href="profile.php" class="active"><i class="fas fa-user-circle me-2"></i>Profil</a>
    <a href="logout.php" style="margin-top: 30px; color: #ffcccc;"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<div class="main-content">
    <h3 class="mb-4"><i class="fas fa-user-circle me-2"></i>Profil Admin</h3>
    <?php echo $message; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0">Informasi Profil</h6>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">ID Admin</label>
                            <input type="text" class="form-control" value="<?php echo $admin['id_admin']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin['username']); ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($admin['nama']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <input type="text" class="form-control" value="<?php echo strtoupper($admin['level']); ?>" readonly>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0">Ubah Password</h6>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input type="password" class="form-control" name="old_password" required>
                            <small class="text-muted">Masukkan password lama untuk verifikasi</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-warning"><i class="fas fa-key me-2"></i>Ubah Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>