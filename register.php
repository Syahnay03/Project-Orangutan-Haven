<?php
require_once 'config/koneksi.php';
$msg = '';
$msg_type = '';

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $msg = "Email sudah terdaftar!";
        $msg_type = "danger";
    } else {
        // Enkripsi password sebelum simpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insert = mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')");
        
        if ($insert) {
            $msg = "Akun berhasil dibuat! Silakan <a href='login.php' class='alert-link'>Login</a>.";
            $msg_type = "success";
        } else {
            $msg = "Gagal mendaftar, coba lagi.";
            $msg_type = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
        .card { border-top: 5px solid #198754; border-radius: 10px; }
        .btn-success { background-color: #198754; border: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow p-4">
                <h3 class="text-center text-success mb-4">Buat Akun Admin</h3>
                <?php if ($msg) echo "<div class='alert alert-$msg_type'>$msg</div>"; ?>
                <form method="POST">
                    <div class="mb-3"><label>Nama Lengkap</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6" 
                               pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$" 
                               title="Minimal 6 karakter, wajib kombinasi huruf dan angka.">
                        <small class="text-muted">Min. 6 karakter, kombinasi huruf & angka.</small>
                    </div>
                    <button type="submit" name="register" class="btn btn-success w-100">Daftar</button>
                </form>
                <p class="text-center mt-3">Sudah punya akun? <a href="login.php" class="text-success">Login</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>