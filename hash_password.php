<?php
/**
 * Password Hash Helper
 * Gunakan file ini untuk generate bcrypt hash password admin
 * Akses: http://localhost/Ukk_Thalassemia/hash_password.php
 */

$result = '';
$password_input = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_input = trim($_POST['password'] ?? '');
    
    if ($password_input === '') {
        $result = '<div class="alert alert-danger">Password tidak boleh kosong!</div>';
    } else {
        $hashed = password_hash($password_input, PASSWORD_BCRYPT);
        $result = '<div class="alert alert-success">
            <strong>Password Hash Generated:</strong><br>
            <code style="word-break: break-all;">' . htmlspecialchars($hashed) . '</code><br><br>
            <small>Copy hash di atas ke kolom <strong>password</strong> di tabel tb_admin</small>
        </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Password Hash</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%); min-height: 100vh; display: flex; align-items: center; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .card-header { background: #dc3545; color: white; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-lock me-2"></i>Generate Password Hash</h4>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small">
                        Gunakan tool ini untuk generate bcrypt hash password admin.
                        Hasil hash bisa langsung di-copy ke database tb_admin.
                    </p>

                    <?php echo $result; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Masukkan Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Contoh: admin123" required autofocus>
                            <small class="text-muted">Minimal 8 karakter, gunakan kombinasi huruf + angka</small>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-key me-2"></i>Generate Hash
                        </button>
                    </form>

                    <hr>

                    <div class="alert alert-info small">
                        <strong><i class="fas fa-info-circle me-2"></i>Cara pakai:</strong><br>
                        1. Masukkan password yang diinginkan<br>
                        2. Klik "Generate Hash"<br>
                        3. Copy hash yang dihasilkan<br>
                        4. Paste ke kolom <strong>password</strong> di tabel tb_admin di phpMyAdmin
                    </div>

                    <a href="index.html" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-home me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>