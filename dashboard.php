<?php
session_start();
include 'connect_db.php';

if (!isset($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Donor Darah Thalassemia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #dc3545;
            --dark: #1a1a1a;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--primary) 0%, #bd2130 100%);
            color: white;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            padding: 20px 0;
            overflow-y: auto;
        }
        
        .sidebar .brand {
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .sidebar .brand h5 {
            margin: 0;
            font-weight: 700;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-menu li {
            margin: 0;
        }
        
        .sidebar-menu a {
            display: block;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #E8FF00;
        }
        
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            border-left-color: #E8FF00;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .topbar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            border-left: 4px solid var(--primary);
        }
        
        .stat-card h6 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .stat-card h3 {
            color: var(--primary);
            margin: 0;
            font-weight: 700;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            color: var(--primary);
            opacity: 0.2;
            text-align: right;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <h5><img src="img/smk-hidayah-150x150.png" alt="SMK Hidayah" class="logo-sekolah"><i class="fas fa-droplet me-2"></i>DONOR DARAH</h5>
            <small>Thalassemia Indonesia</small>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-home me-2"></i>Dashboard</a></li>
            <li><a href="pendonor.php"><i class="fas fa-users me-2"></i>Data Pendonor</a></li>
            <li><a href="pasien.php"><i class="fas fa-hospital-user me-2"></i>Data Pasien</a></li>
            <li><a href="operator.php"><i class="fas fa-user-tie me-2"></i>Operator</a></li>
            <li><a href="reward.php"><i class="fas fa-gift me-2"></i>Reward</a></li>
            <li><hr style="border-color: rgba(255,255,255,0.1); margin: 10px 0;"></li>
            <li><a href="profile.php"><i class="fas fa-user-circle me-2"></i>Profil</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div>
                <h5 class="mb-0">Selamat Datang, <?php echo $_SESSION['nama']; ?></h5>
                <small class="text-muted">Level: <?php echo strtoupper($_SESSION['level']); ?></small>
            </div>
            <div>
                <i class="fas fa-bell me-3 text-muted"></i>
                <img src="https://via.placeholder.com/40" alt="Avatar" class="rounded-circle" width="40">
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="stat-card">
                    <h6>Total Pendonor</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3><?php 
                            $query = "SELECT COUNT(*) as total FROM tb_pendonor";
                            $result = mysqli_query($conn, $query);
                            $data = mysqli_fetch_assoc($result);
                            echo $data['total'];
                        ?></h3>
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h6>Total Pasien</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3><?php 
                            $query = "SELECT COUNT(*) as total FROM tb_pasien";
                            $result = mysqli_query($conn, $query);
                            $data = mysqli_fetch_assoc($result);
                            echo $data['total'];
                        ?></h3>
                        <div class="stat-icon"><i class="fas fa-hospital-user"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h6>Total Donasi</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3><?php 
                            $query = "SELECT COUNT(*) as total FROM tb_operator WHERE tanggal_donor IS NOT NULL";
                            $result = mysqli_query($conn, $query);
                            $data = mysqli_fetch_assoc($result);
                            echo $data['total'];
                        ?></h3>
                        <div class="stat-icon"><i class="fas fa-heart"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h6>Total Reward</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3><?php 
                            $query = "SELECT COUNT(*) as total FROM tb_reward";
                            $result = mysqli_query($conn, $query);
                            $data = mysqli_fetch_assoc($result);
                            echo $data['total'];
                        ?></h3>
                        <div class="stat-icon"><i class="fas fa-gift"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h6 class="mb-0"><i class="fas fa-history me-2"></i>Donasi Terbaru</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Pendonor</th>
                                        <th>Pasien</th>
                                        <th>Tgl Donor</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT op.id_operator, pd.nama_pendonor, ps.nama_pasien, op.tanggal_donor, op.hasil_screening
                                             FROM tb_operator op
                                             LEFT JOIN tb_pendonor pd ON op.pendonor_masuk = pd.id_pendonor
                                             LEFT JOIN tb_pasien ps ON op.pasien_tujuan = ps.id_pasien
                                             WHERE op.tanggal_donor IS NOT NULL
                                             ORDER BY op.tanggal_donor DESC
                                             LIMIT 5";
                                    $result = mysqli_query($conn, $query);
                                    
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $status = !empty($row['hasil_screening']) ? 'Selesai' : 'Pending';
                                            $badge = $status == 'Selesai' ? 'success' : 'warning';
                                            echo "<tr>
                                                <td>{$row['nama_pendonor']}</td>
                                                <td>{$row['nama_pasien']}</td>
                                                <td>" . date('d/m/Y', strtotime($row['tanggal_donor'])) . "</td>
                                                <td><span class='badge bg-{$badge}'>{$status}</span></td>
                                            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center py-3'>Belum ada data</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Penting</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-3">
                            <strong>Syarat Donor:</strong><br>
                            <small>• Usia 17-60 tahun<br>• Berat min 45kg<br>• Hemoglobin cukup</small>
                        </div>
                        <div class="alert alert-warning">
                            <strong>Periode Donor:</strong><br>
                            <small>Minimal 3 bulan dari donor sebelumnya</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
