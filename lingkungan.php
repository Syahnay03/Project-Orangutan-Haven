<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lingkungan Hidup - Orangutan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7f5;
            color: #333;
            overflow-x: hidden;
        }

        /* --- STYLE KOTAK SESUAI SKETSA (Header Hijau, Isi Putih) --- */
        .box-materi {
            margin-bottom: 50px;
            border: 2px solid #198754;
            border-radius: 15px;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .box-header {
            background-color: #198754; /* Judul Berwarna Hijau */
            padding: 20px 30px;
        }

        .box-header h2 {
            color: white;
            margin: 0;
            font-weight: 700;
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            text-align: center;
        }

        .box-body {
            padding: 30px;
            background-color: white; /* Isi Putih */
        }

        .theory-text {
            font-size: 17px;
            line-height: 1.9;
            color: #444;
            text-align: justify;
        }

        /* Dekorasi Daun */
        .leaf-decoration {
            position: fixed;
            z-index: 0;
            pointer-events: none;
            opacity: 0.4;
        }
        .leaf-left { left: -100px; top: 15%; width: 350px; transform: rotate(15deg); }
        .leaf-right { right: -100px; bottom: 5%; width: 400px; transform: rotate(-20deg); }

        .hero {
            background: url('assets/img/hutan.jpeg') center/cover no-repeat;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            color: white;
            text-align: center;
        }
        .hero::before { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .hero-content { position: relative; z-index: 3; }

        .nav-link:hover { background-color: #e9f7ef; color: #198754 !important; }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div style="margin-top:80px;">
    <!-- ELEMEN DAUN -->
    <img src="https://purepng.com/public/uploads/large/purepng.com-monstera-leafleavesleafmonstera-leafgreen-plants-1411526815340ly68s.png" class="leaf-decoration leaf-left" alt="leaf-left">
    <img src="https://purepng.com/public/uploads/large/purepng.com-monstera-leafleavesleafmonstera-leafgreen-plants-1411526815340ly68s.png" class="leaf-decoration leaf-right" alt="leaf-right">

    <!-- HERO -->
    <div class="hero">
        <div class="hero-content px-3">
            <h1>Lingkungan Hidup</h1>
            <p class="lead">Habitat alami orangutan dan tantangan yang dihadapi</p>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container main-wrapper mt-5">
        <div class="row">
            
            <!-- SIDEBAR NAVIGASI -->
            <div class="col-lg-3 mb-4">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    <div class="p-4 bg-white shadow-sm rounded-4 border-start border-success border-4">
                        <h5 class="fw-bold mb-3 text-success">Daftar Materi</h5>
                        <nav id="theory-nav" class="nav flex-column">
                            <a class="nav-link py-2 ps-0 text-dark border-bottom" href="#section1"><i class="bi bi-house-door me-2"></i> Habitat Orangutan</a>
                            <a class="nav-link py-2 ps-0 text-dark border-bottom" href="#section2"><i class="bi bi-recycle me-2"></i> Peran Ekosistem</a>
                            <a class="nav-link py-2 ps-0 text-dark border-bottom" href="#section3"><i class="bi bi-exclamation-triangle me-2"></i> Ancaman Lingkungan</a>
                            <a class="nav-link py-2 ps-0 text-dark" href="#section4"><i class="bi bi-shield-check me-2"></i> Upaya Pelestarian</a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- AREA ISI MATERI (SEMUA ISI ASLI DIMASUKKAN) -->
            <div class="col-lg-9">
                
                <!-- Bagian 1: Habitat -->
                <div id="section1" class="box-materi">
                    <div class="box-header">
                        <h2><i class="bi bi-geo-alt-fill me-2"></i> Rumah dan Penopang Kehidupan Orang Utan</h2>
                    </div>
                    <div class="box-body">
                        <div class="theory-text">
                            <p>Hutan tropis Sumatera dan Kalimantan adalah salah satu ekosistem paling kompleks di dunia, dengan lapisan kanopi yang rapat, keanekaragaman tumbuhan, dan siklus air yang menjaga keseimbangan kehidupan. Bagi orang utan, hutan bukan sekadar tempat tinggal, melainkan ruang hidup yang membentuk perilaku dan evolusi mereka. Orang utan lebih banyak beraktivitas di kanopi, memanfaatkan pohon tinggi untuk mencari buah, daun, dan serangga. Setiap malam mereka membangun sarang baru di pepohonan, sebuah kebiasaan yang menunjukkan betapa eratnya hubungan mereka dengan lingkungan hutan.</p>
                            <p>Secara ekologis, orang utan berperan sebagai seed disperser atau penyebar biji. Buah yang mereka konsumsi akan tersebar melalui pergerakan mereka, membantu regenerasi pohon dan menjaga siklus hutan tetap hidup. Tanpa orang utan, banyak jenis pohon akan kesulitan berkembang biak, sehingga keseimbangan ekosistem bisa terganggu. Oleh karena itu, orang utan sering disebut sebagai “arsitek hutan” yang memastikan kelestarian ekosistem tropis.</p>
                            <p>Namun, lingkungan hutan tropis kini menghadapi tekanan besar. Deforestasi untuk perkebunan kelapa sawit, penebangan liar, dan kebakaran hutan mengurangi luas habitat alami. Fragmentasi hutan membuat populasi orang utan terisolasi, sehingga sulit mencari pasangan dan mempertahankan keberlangsungan generasi. Perubahan iklim juga mengganggu pola musim, memengaruhi ketersediaan buah, dan menambah risiko kelaparan.</p>
                        </div>
                        <img src="assets/img/hutan.jpeg" class="img-fluid rounded-4 mt-4 shadow" alt="Hutan" style="width: 100%; height: 400px; object-fit: cover;">
                    </div>
                </div>

                <!-- Bagian 2: Peran Ekosistem -->
                <div id="section2" class="box-materi">
                    <div class="box-header">
                        <h2><i class="bi bi-recycle me-2"></i> Peran dalam Ekosistem Orangutan</h2>
                    </div>
                    <div class="box-body">
                        <div class="theory-text">
                            <p>Orang utan bukan sekadar penghuni hutan, melainkan “arsitek ekosistem.” Dengan memakan buah dan menyebarkan biji, mereka membantu regenerasi pohon dan menjaga siklus kehidupan hutan. Pergerakan orang utan dari satu pohon ke pohon lain memastikan keanekaragaman tumbuhan tetap terjaga.</p>
                            <div class="p-4 my-4 bg-light rounded-4 border-start border-success border-5" style="font-size: 19px; font-weight: 600; color: #198754; font-style: italic;">
                                "Orangutan bukan hanya penghuni hutan, tetapi juga penjaga keseimbangan alam."
                            </div>
                            <p>Penyebaran biji oleh orangutan berkontribusi terhadap tumbuhnya generasi pohon baru. Mereka sering disebut "petani hutan" karena melalui kotoran dan sisa makanan, biji-bijian tersebar hingga ke area yang jauh, membantu hutan melakukan regenerasi secara alami.</p>
                            <p>Selain itu, saat orangutan membuat sarang di atas pohon, mereka mematahkan ranting yang secara tidak langsung membuka celah cahaya matahari ke lantai hutan. Ini sangat penting bagi pertumbuhan tumbuhan bawah yang membutuhkan energi matahari untuk hidup.</p>
                        </div>
                    <div class="alert alert-success mt-4">
                        <h5 class="fw-bold">🌳 Peran Penting Orangutan bagi Ekosistem</h5>
                        <h6 class="mt-3 fw-bold">1. Penyebar Benih Alami</h6>
                        <p>Orangutan mengonsumsi berbagai jenis buah dan mampu menjelajah area hingga beberapa hektar. Melalui kotorannya, benih tersebar ke berbagai lokasi sehingga membantu pertumbuhan pohon baru dan regenerasi hutan.</p>
                        <h6 class="mt-3 fw-bold">2. Pembuka Kanopi Hutan</h6>
                        <p>Orangutan tidak menggunakan sarang yang sama terus-menerus. Saat membangun sarang baru dengan melipat ranting dan daun, mereka menciptakan celah pada kanopi hutan sehingga sinar matahari dapat mencapai lantai hutan dan membantu pertumbuhan tumbuhan bawah.</p>
                     </div>
                    </div>
                </div>

                <!-- Bagian 3: Ancaman -->
                <div id="section3" class="box-materi">
                    <div class="box-header" style="background-color: #dc3545;"> <!-- Tetap Merah sesuai konteks bahaya -->
                        <h2><i class="bi bi-exclamation-triangle-fill me-2"></i> Ancaman Lingkungan dan Dampak Global</h2>
                    </div>
                    <div class="box-body">
                        <div class="theory-text">
                            <p>Kerusakan hutan tropis telah mencapai tingkat yang mengkhawatirkan. Deforestasi besar-besaran untuk perkebunan dan pembangunan infrastruktur telah mengurangi luas hutan secara drastis. Akibatnya, orang utan kehilangan ruang hidup alami yang selama jutaan tahun menjadi tempat mereka berkembang biak.</p>
                            <p>Ancaman tidak berhenti di situ. Kebakaran hutan, baik karena faktor alam maupun ulah manusia, menghancurkan ribuan hektar habitat dalam waktu singkat. Asap dari kebakaran tidak hanya merusak kesehatan orang utan, tetapi juga menimbulkan krisis kesehatan bagi manusia di wilayah sekitarnya.</p>
                            <p>Dampak global dari hilangnya hutan adalah pemanasan global. Pohon yang seharusnya menyerap karbon dioksida justru hilang, membuat suhu bumi semakin panas. Kehilangan hutan berarti kehilangan sistem penopang kehidupan global.</p>
                        </div>
                        <img src="assets/img/leuser.png" class="img-fluid rounded-4 mt-4 shadow" alt="Ancaman" style="width: 100%; height: 400px; object-fit: cover;">
                    </div>
                </div>

                <!-- Bagian 4: Pelestarian -->
                <div id="section4" class="box-materi">
                    <div class="box-header">
                        <h2><i class="bi bi-people-fill me-2"></i> Upaya Pelestarian dan Peran Manusia</h2>
                    </div>
                    <div class="box-body">
                        <div class="theory-text">
                            <p>Melindungi orang utan berarti melindungi hutan tropis. Konservasi berbasis ekosistem menekankan bahwa menjaga satwa liar harus dimulai dari menjaga habitatnya. Upaya ini menuntut keterlibatan berbagai pihak: pemerintah, LSM, dan masyarakat lokal.</p>
                            <p>Masyarakat lokal dapat berkontribusi melalui praktik agroforestri, yaitu menggabungkan pertanian dengan pelestarian pohon. Selain itu, ekowisata berkelanjutan menjadi cara untuk memanfaatkan keindahan alam tanpa merusaknya.</p>
                            <p>Pendidikan lingkungan juga menjadi kunci. Generasi muda perlu memahami bahwa hutan adalah sistem ekologis yang menjaga kualitas udara dan air kita. Dengan edukasi yang tepat, perilaku merusak alam dapat diminimalisir demi masa depan yang lebih hijau.</p>
                        </div>
                    </div>
                </div>

            </div> <!-- End Col-lg-9 -->
        </div>
    </div>
</div>

<footer class="bg-success text-white text-center p-3 mt-5">
    © 2026 Otan Petualang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>