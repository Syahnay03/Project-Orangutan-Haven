<?php 
include 'config/koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Pengembang - Orangutan Haven</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f7f6; }
        .header-section { padding: 120px 0 50px 0; }
        
        /* Kartu dengan tinggi seragam */
        .team-card { 
            border-radius: 20px; 
            border: none; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: 0.4s; 
            height: 100%; 
            display: flex;
            flex-direction: column;
            padding: 2rem !important;
        }
        .team-card:hover { transform: translateY(-10px) scale(1.03); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        
        /* Modifikasi profil-img agar ada efek pointer saat diarahkan */
        .profile-img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 4px solid #198754; margin-bottom: 15px; cursor: pointer; transition: 0.2s; }
        .profile-img:hover { transform: scale(1.1); filter: brightness(90%); }
        
        /* Memastikan badge selalu di bagian bawah */
        .badge-role { 
            background: #ffc107; 
            color: #333; 
            padding: 8px 12px; 
            border-radius: 15px; 
            font-size: 0.8rem; 
            font-weight: 600; 
            display: inline-block; 
            margin-top: auto; 
        }
        
        .contribution-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

        /* Style Tambahan untuk Dokumentasi Kunjungan */
        .doc-card {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: 0.4s;
            height: 100%;
        }
        .doc-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .doc-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            cursor: pointer;
            transition: 0.3s;
        }
        .doc-img:hover {
            filter: brightness(85%);
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container header-section text-center">
    <h1 class="fw-bold text-success">Tim Pengembang Website Orangutan Haven</h1>
    <p class="text-muted mt-3">"Website Orangutan Haven dikembangkan sebagai media edukasi dan konservasi orangutan."</p>
</div>

<div class="container mb-5">
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM tim_pengembang");
        while ($member = mysqli_fetch_array($query)) {
            // Ditambahkan atribut data-bs-toggle dan data-bs-target agar gambar memicu modal saat diklik
            echo '<div class="col">
                    <div class="card team-card text-center">
                        <img src="assets/img/'.$member['foto'].'" class="profile-img mx-auto" alt="'.$member['nama'].'" data-bs-toggle="modal" data-bs-target="#imageModal'.$member['id'].'">
                        <h5 class="fw-bold">'.$member['nama'].'</h5>
                        <p class="small text-success mb-2">'.$member['prodi'].'</p>
                        <span class="badge-role">'.$member['peran'].'</span>
                    </div>
                  </div>';

            // Struktur Modal Bootstrap diletakkan di dalam loop agar setiap ID gambar sesuai dengan tombolnya
            echo '<div class="modal fade" id="imageModal'.$member['id'].'" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content bg-transparent border-0">
                            <div class="modal-body p-0 position-relative text-center">
                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                                <img src="assets/img/'.$member['foto'].'" class="img-fluid rounded-4 shadow-lg" style="max-height: 80vh; width: auto;" alt="'.$member['nama'].'">
                                <h4 class="text-white mt-3 fw-bold">'.$member['nama'].'</h4>
                                <p class="text-light small">'.$member['peran'].'</p>
                            </div>
                        </div>
                    </div>
                  </div>';
        }
        ?>
    </div>
</div>

<div class="container mb-5">
    <div class="contribution-box text-center">
        <h4 class="fw-bold text-success mb-3">Kontribusi Proyek</h4>
        <p class="text-muted" style="max-width: 800px; margin: auto;">Pengembangan website ini merupakan hasil kerja keras tim yang mencakup desain antarmuka, pengembangan sistem otentikasi, manajemen basis data, hingga pengujian sistem untuk memastikan pengalaman pengguna yang optimal.</p>
    </div>
</div>

<!-- ================= SECTION DOKUMENTASI KUNJUNGAN ================= -->
<div class="container mb-5">
    <div class="text-center mb-5">
        <h3 class="fw-bold text-success">Dokumentasi Kunjungan Lapangan</h3>
        <p class="text-muted">Momen berharga saat tim pengembang berkunjung langsung ke Orangutan Haven.</p>
        <div style="width: 80px; height: 4px; background: #198754; margin: 15px auto; border-radius: 2px;"></div>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <!-- Dokumentasi 1 -->
        <div class="col">
            <div class="card doc-card">
                <!-- Pastikan mengganti 'kunjungan1.jpg' dengan nama file foto asli di folder assets/img -->
                <img src="assets/img/kunjungan1.jpg" class="card-img-top doc-img" alt="Kunjungan 1" data-bs-toggle="modal" data-bs-target="#docModal1">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-1">Observasi Lapangan</h6>
                    <p class="text-muted small mb-0">Mempelajari langsung habitat buatan yang ada di Orangutan Haven.</p>
                </div>
            </div>
        </div>

        <!-- Dokumentasi 2 (Sudah Diganti) -->
        <div class="col">
            <div class="card doc-card">
                <!-- Pastikan mengganti 'kunjungan2.jpg' dengan nama file foto asli di folder assets/img -->
                <img src="assets/img/kunjungan2.png" class="card-img-top doc-img" alt="Foto Bersama" data-bs-toggle="modal" data-bs-target="#docModal2">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-1">Foto Bersama Tim</h6>
                    <p class="text-muted small mb-0">Mengabadikan momen kebersamaan tim setelah melakukan observasi di lokasi.</p>
                </div>
            </div>
        </div>

        <!-- Dokumentasi 3 -->
        <div class="col">
            <div class="card doc-card">
                <!-- Pastikan mengganti 'kunjungan3.jpg' dengan nama file foto asli di folder assets/img -->
                <img src="assets/img/kunjungan3.jpg" class="card-img-top doc-img" alt="Kunjungan 3" data-bs-toggle="modal" data-bs-target="#docModal3">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-1">Edukasi Konservasi</h6>
                    <p class="text-muted small mb-0">Mendengarkan arahan dari pihak pengelola dan perawat satwa.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS DOKUMENTASI KUNJUNGAN ================= -->
<div class="modal fade" id="docModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 position-relative text-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="assets/img/kunjungan1.jpg" class="img-fluid rounded-4 shadow-lg" style="max-height: 85vh; width: auto;" alt="Kunjungan 1">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="docModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 position-relative text-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="assets/img/kunjungan2.png" class="img-fluid rounded-4 shadow-lg" style="max-height: 85vh; width: auto;" alt="Foto Bersama">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="docModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 position-relative text-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="assets/img/kunjungan1.jpg" class="img-fluid rounded-4 shadow-lg" style="max-height: 85vh; width: auto;" alt="Kunjungan 3">
            </div>
        </div>
    </div>
</div>
<!-- ================= END SECTION DOKUMENTASI ================= -->

<div class="container text-center py-5">
    <a href="index.php" class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>