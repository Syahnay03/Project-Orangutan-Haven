<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/koneksi.php';
/** @var mysqli $conn */

// Mengambil data statistik jumlah dari database
$count_materi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM materi"))['total'];
$count_orangutan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orangutan"))['total'];
$count_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Orangutan Haven</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        
        <?php include 'sidebar.php'; ?>

        <main class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-2 mb-4 border-bottom">
                <h2 class="h3 fw-bold">Dashboard Sistem</h2>
                <div class="text-secondary"><?= date('l, d F Y'); ?></div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card text-white bg-info h-100 shadow-sm border-0">
                        <div class="card-body d-flex justify-content-between align-items-center p-4">
                            <div>
                                <h1 class="display-4 fw-bold mb-0"><?= $count_materi; ?></h1>
                                <div class="fw-semibold fs-5 text-wrap">Total Materi Konten</div>
                            </div>
                            <div class="fs-1 text-white-50">📝</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success h-100 shadow-sm border-0">
                        <div class="card-body d-flex justify-content-between align-items-center p-4">
                            <div>
                                <h1 class="display-4 fw-bold mb-0"><?= $count_orangutan; ?></h1>
                                <div class="fw-semibold fs-5 text-wrap">Total Orangutan</div>
                            </div>
                            <div class="fs-1 text-white-50">🦧</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-danger h-100 shadow-sm border-0">
                        <div class="card-body d-flex justify-content-between align-items-center p-4">
                            <div>
                                <h1 class="display-4 fw-bold mb-0"><?= $count_users; ?></h1>
                                <div class="fw-semibold fs-5 text-wrap">Total Pengguna Admin</div>
                            </div>
                            <div class="fs-1 text-white-50">👥</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0 fw-bold">Informasi Sistem</h5>
                </div>
                <div class="card-body p-4">
                    <p class="fw-bold fs-5 mb-2">Selamat datang di Panel Kontrol Informasi Orangutan Haven.</p>
                    <p class="text-secondary">Gunakan menu di sisi kiri untuk memanipulasi data publik, melakukan penambahan materi pembelajaran, atau memperbarui informasi kondisi pelestarian satwa liar.</p>
                </div>
            </div>
        </main>

    </div>
</div>

</body>
</html>