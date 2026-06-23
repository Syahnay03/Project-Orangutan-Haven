<!-- menu data -->
<?php include 'config/koneksi.php'; ?>
<?php $page = basename($_SERVER['PHP_SELF']); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Orangutan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f2f2f2;
            font-family: 'Poppins', sans-serif;
        }

        /* HERO */
        .hero {
            background: url('assets/img/krismon1.png') center/cover no-repeat;
            height: 550px;
            margin-top: 80px;
            display: flex;
            align-items: center;
        }

        .overlay {
            background: rgba(0,0,0,0.4);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .hero-text {
            color: white;
            margin-left: 100px;
        }

        .hero-text h1 {
            font-size: 64px;
            font-weight: 700;
        }

        .hero-text p {
            font-size: 26px;
        }

        /* CONTENT */
        .content {
            padding: 80px 0;
        }

        .wrapper {
            max-width: 1400px;
            margin: auto;
        }

        /* 🔥 SPACING */
        .section {
            display: flex;
            align-items: stretch;
            margin-bottom: 120px;
            padding-bottom: 40px;
            border-bottom: 1px solid #ddd;
        }

        /* TEXT */
        .text-col {
            flex-direction: column;
            justify-content: center;
            padding-right: 20px;
        }

        .judul {
            font-size: 36px;
            font-weight: 700;
            color: #ffc107;
            letter-spacing: 1px;
        }

        .info {
            font-size: 18px;
            margin-bottom: 6px;
        }

        .deskripsi {
            font-size: 18px;
            line-height: 1.9;
            text-align: justify;
            margin-top: 15px;
        }

        /* IMAGE */
        .img-col {
            display: flex;
        }

        .img-wrapper {
            width: 100%;
            display: flex;
        }

        .img-detail {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px;
            flex: 1;
            transition: 0.3s;
        }

        .img-detail:hover {
            transform: scale(1.03);
        }

        /* 🔥 ANIMASI */
        .fade-left,
        .fade-right {
            opacity: 0;
            transition: all 0.8s ease;
        }

        .fade-left {
            transform: translateX(-60px);
        }

        .fade-right {
            transform: translateX(60px);
        }

        .show {
            opacity: 1;
            transform: translateX(0);
        }

        /* NAVBAR HOVER */
        .nav-link {
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffc107 !important;
        }


        /* MOBILE */
        @media (max-width: 768px) {

            .section {
                flex-direction: column;
                margin-bottom: 80px;
            }

            .hero-text {
                margin-left: 20px;
            }

            .hero-text h1 {
                font-size: 36px;
            }

            .hero-text p {
                font-size: 18px;
            }

            .img-detail {
                height: 250px;
                margin-top: 20px;
            }
        }

    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<!-- HERO -->
<div class="hero">
    <div class="overlay">
        <div class="hero-text">
            <h1>ORANGUTAN</h1>
            <p>Kenali lebih dekat kehidupan mereka</p>
        </div>
    </div>
</div>

<!-- CONTENT -->
<div class="content">
<div class="container-fluid px-5">
<div class="wrapper">

<?php
$query = mysqli_query($conn, "SELECT * FROM orangutan");
$no = 1;

while($row = mysqli_fetch_assoc($query)){

    $kiri = ($no % 2 == 1);
?>

<div class="row section">

    <?php if($kiri){ ?>
        <!-- TEXT -->
        <div class="col-md-6 text-col fade-left">
            <h2 class="judul"><?= strtoupper($row['nama']); ?></h2>

            <div class="info"><b>Jenis Kelamin:</b> <?= $row['jenis_kelamin']; ?></div>
            <div class="info"><b>Tanggal penyelamatan:</b> <?= $row['tanggal_penyelamatan']; ?></div>
            <div class="info"><b>Tahun lahir:</b> <?= $row['tahun_lahir']; ?></div>
            <div class="info"><b>Kondisi:</b> <?= $row['kondisi']; ?></div>

            <p class="deskripsi">
                <?= nl2br($row['deskripsi']); ?>
            </p>
        </div>

       <!-- IMAGE -->
<div class="col-md-6 img-col fade-left">
    <div class="img-wrapper" style="flex-direction: column;">

        <img src="assets/img/<?= $row['gambar']; ?>" 
             class="img-detail"
             onerror="this.src='assets/img/default.jpg';">

        <!-- REFERENSI -->
        <small style="
            margin-top:10px;
            text-align:center;
            color:#666;
            font-size:14px;
        ">
            Sumber:
            <a href="<?= $row['sumber']; ?>" target="_blank">
                <?= $row['sumber']; ?>
            </a>
        </small>

    </div>
</div>

    <?php } else { ?>

    <!-- IMAGE -->
    <div class="col-md-6 img-col fade-left">
        <div class="img-wrapper" style="flex-direction: column;">

            <img src="assets/img/<?= $row['gambar']; ?>" 
                 class="img-detail"
                 onerror="this.src='assets/img/default.jpg';">

            <!-- REFERENSI -->
            <small style="
                margin-top:10px;
                text-align:center;
                color:#666;
                font-size:14px;
            ">
                Sumber:
                <a href="<?= $row['sumber']; ?>" target="_blank">
                    <?= $row['sumber']; ?>
                </a>
            </small>

        </div>
    </div>

        <!-- TEXT -->
        <div class="col-md-6 text-col fade-right">
            <h2 class="judul"><?= strtoupper($row['nama']); ?></h2>

            <div class="info"><b>Jenis Kelamin:</b> <?= $row['jenis_kelamin']; ?></div>
            <div class="info"><b>Tanggal penyelamatan:</b> <?= $row['tanggal_penyelamatan']; ?></div>
            <div class="info"><b>Tahun lahir:</b> <?= $row['tahun_lahir']; ?></div>
            <div class="info"><b>Kondisi:</b> <?= $row['kondisi']; ?></div>

            <p class="deskripsi">
                <?= nl2br($row['deskripsi']); ?>
            </p>
        </div>

    <?php } ?>

</div>

<?php 
$no++; 
} 
?>

</div>
</div>
</div>

<!-- ANIMASI JS -->
<script>
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if(entry.isIntersecting){
            entry.target.classList.add('show');
        }
    });
});

document.querySelectorAll('.fade-left, .fade-right').forEach(el => {
    observer.observe(el);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<footer class="bg-success text-white text-center p-3 mt-5">
    © 2026 Otan Petualang
</footer>
</body>
</html>