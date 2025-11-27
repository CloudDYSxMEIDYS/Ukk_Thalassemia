<?php
// Halaman sukses pendaftaran pendonor
$id = htmlspecialchars($_GET['id'] ?? 'N/A');
$nama = htmlspecialchars(urldecode($_GET['nama'] ?? 'Pendonor'));
$hp = htmlspecialchars(urldecode($_GET['hp'] ?? ''));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pendaftaran Sukses - Donor Darah Thalassemia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { background: linear-gradient(135deg, #E8FF00 0%, #fff 100%); min-height: 100vh; display: flex; align-items: center; }
    .success-box { background: white; border-radius: 15px; padding: 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
    .success-icon { font-size: 4rem; color: #28a745; margin-bottom: 20px; }
    .success-box h2 { color: #1a1a1a; font-weight: 700; margin-bottom: 10px; }
    .info-box { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; text-align: left; }
    .info-box p { margin: 8px 0; }
    .info-label { font-weight: 600; color: #dc3545; }
  </style>
</head>
<body>
<div class="container">
  <div class="success-box">
    <div class="success-icon">
      <i class="fas fa-check-circle"></i>
    </div>
    <h2>Pendaftaran Berhasil!</h2>
    <p class="text-muted">Terima kasih telah mendaftar sebagai pendonor.</p>

    <div class="info-box">
      <p><span class="info-label">Nama:</span> <?php echo $nama; ?></p>
      <p><span class="info-label">ID Pendonor:</span> <strong><?php echo $id; ?></strong></p>
      <p><span class="info-label">No HP:</span> <?php echo $hp; ?></p>
    </div>

    <div class="alert alert-info">
      <i class="fas fa-info-circle me-2"></i>
      <strong>Langkah berikutnya:</strong><br>
      Admin akan menghubungi Anda via WhatsApp dalam 24 jam untuk konfirmasi dan penjadwalan screening.
    </div>

    <div class="d-grid gap-2">
      <a href="index.html" class="btn btn-primary"><i class="fas fa-home me-2"></i>Kembali ke Beranda</a>
      <a href="donor_success.php" class="btn btn-outline-secondary"><i class="fas fa-check me-2"></i>Sudah Melakukan Donor?</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>