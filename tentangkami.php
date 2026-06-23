<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Tentang Kami - Orangutan Haven</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .hero-about {
            background: url('assets/img/team.jpg') center/cover no-repeat;
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
        }
        .hero-about::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .hero-text {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .section-title {
            font-weight: 700;
            margin-bottom: 20px;
        }
        .card-team img {
            height: 220px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- HERO -->
<div class="hero-about">
    <div class="hero-text">
        <h1>Tentang Kami</h1>
        <p>Komitmen untuk melindungi, merawat, dan melestarikan orang utan serta habitatnya</p>
    </div>
</div>

<!-- INTRO -->
<div class="container mt-5">
    <h2 class="section-title">Visi dan Misi</h2>
    <p style="text-align: justify;">
        Kami adalah tim yang berdedikasi untuk edukasi dan konservasi orang utan di Sumatera dan Kalimantan.
        Visi kami adalah menciptakan kesadaran global bahwa melindungi orang utan berarti melindungi hutan tropis
        sebagai paru-paru dunia. Misi kami meliputi penelitian, rehabilitasi, edukasi masyarakat, serta pengembangan
        ekowisata berkelanjutan yang memberi manfaat tanpa merusak alam dan habitat satwa.
    </p>
</div>

<!-- VALUES -->
<div class="container mt-5">
    <h2 class="section-title">Nilai-Nilai Kami</h2>
    <ul style="text-align: justify;">
        <li><strong>Konservasi:</strong> Menjaga orang utan dan hutan tropis sebagai satu kesatuan ekosistem.</li>
        <li><strong>Edukasi:</strong> Memberikan pengetahuan kepada masyarakat tentang pentingnya menjaga alam.</li>
        <li><strong>Kolaborasi:</strong> Bekerja sama dengan pemerintah, NGO, akademisi, dan komunitas lokal.</li>
        <li><strong>Keberlanjutan:</strong> Memanfaatkan sumber daya alam secara bijak tanpa merusak habitat satwa.</li>
    </ul>
</div>

<!-- TEAM -->
<div class="container mt-5">
    <h2 class="section-title">Tim Kami</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card card-team shadow border-0">
                <img src="assets/img/team1.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">Bapak Sofyantan</h5>
                    <p class="text-muted">Pendiri & Pembina Orangutan Haven</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-team shadow border-0">
                <img src="assets/img/team2.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">Tim Edukasi</h5>
                    <p class="text-muted">Mengembangkan materi edukasi dan penelitian</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-team shadow border-0">
                <img src="assets/img/team3.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">Relawan Konservasi</h5>
                    <p class="text-muted">Mendukung kegiatan lapangan dan rehabilitasi</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-success text-white text-center p-3 mt-5">
    © 2026 Orangutan Haven - Tentang Kami
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>