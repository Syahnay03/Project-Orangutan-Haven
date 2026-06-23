<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edukasi Orangutan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7f6;
        }

        .section-spacing {
            padding: 80px 0;
        }

        .intro-box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .card {
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px) scale(1.02);
        }

        .btn-warning {
            border-radius: 30px;
            padding: 8px 20px;
            background-color: #ffc107;
            border: none;
            font-weight: 600;
        }

        .pohon-box {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        /* HERO */
        .hero {
            height: 90vh;
            position: relative;
            overflow: hidden;
            background: black;
        }

        .bg-video {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: translate(-50%, -50%) scale(1.02);
            filter: contrast(1.08) brightness(1.05) saturate(1.1);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
        }

        .overlay {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .hero-text {
            color: white;
            margin-left: 80px;
            max-width: 500px;
        }

        .hero-text h1 {
            font-size: 42px;
            font-weight: 700;
            text-shadow: 2px 4px 15px rgba(0,0,0,0.6);
        }

        .hero-text p {
            font-size: 18px;
        }

        /* STYLE UNTUK ELEMEN TENGAH */
        .middle-decoration {
            text-align: center;
            padding: 40px 0;
            background: #e9f5ee;
            margin: 40px 0;
            border-top: 2px dashed #198754;
            border-bottom: 2px dashed #198754;
        }

        .visible-scale{ opacity:1; transform:translate(-50%,-50%) scale(1); }
        .hidden-scale{ opacity:0; transform:translate(-50%,-50%) scale(0.3); }

        .firefly{
            width:8px; height:8px; border-radius:50%; background:gold;
            position:absolute; box-shadow:0 0 12px gold;
            animation:kelapkelip 2s infinite alternate;
        }

        @keyframes kelapkelip{
            from{ opacity:0.3; transform:scale(0.8); }
            to{ opacity:1; transform:scale(1.3); }
        }

        #btn-reset{ display:none; }
        #btn-reset.visible{ display:inline-block; }

        .row.text-center { display: flex; flex-wrap: wrap; }
        .row.text-center > div { display: flex; }
        .card { display: flex; flex-direction: column; width: 100%; }
        .card-body { display: flex; flex-direction: column; flex: 1; }
        .card-body p { min-height: 48px; }
        .card-body button { margin-top: auto; }

        .footer-orangutan{
    background:#198754;
    color:white;
    padding:50px 0;
}

.footer-orangutan hr{
    border-color:rgba(255,255,255,0.3);
}

.social-icons a{
    color:white;
    font-size:28px;
    margin:0 10px;
    transition:0.3s;
}

.social-icons a:hover{
    color:#ffc107;
}

.footer-logo{
    display:flex;
    justify-content:center;
    align-items:center;
    margin-bottom:15px;
}

.footer-logo img{
    width:240px;
    max-width:100%;
    height:auto;
    object-fit:contain;
}
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<!-- HERO -->
<div class="hero">
    <video autoplay muted loop playsinline class="bg-video">
        <source src="assets/video/orangutan.mp4" type="video/mp4">
    </video>
    <div class="overlay">
        <div class="hero-text">
            <h1>WELCOME ORANGUTAN HAVEN</h1>
            <p>Lindungi, Rawat, dan Lestarikan</p>
        </div>
    </div>
</div>

<!-- INTRO -->
<div class="container section-spacing">
    <div class="intro-box">
        <h2 class="fw-bold">Menjaga Alam Bukan Sekadar Menanam Pohon, Tetapi Melindungi Habitat Hewan dan Menghentikan Perburuan Satwa Liar</h2>
        <p class="text-muted" style="text-align: justify;">
            Melindungi satwa liar adalah salah satu tantangan dan tanggung jawab terbesar yang dihadapi dunia saat ini untuk menjaga kelestarian spesies endemik. Indonesia, sebagai rumah bagi hutan tropis yang kaya akan alam dan keanekaragaman hayati, Orangutan bukan sekadar satwa liar, mereka adalah bagian penting dalam ekosistem hutan.Peran mereka sebagai biji-biji bakal pohon  yang disebarkan Orangutan tersebut dan juga bisa berpindah pindah tempat dan biasanya 2-3 kali mereka membuat rumah/sarangnya. Dan nantinya akan membantu menjaga regenerasi pohon dan keseimbangan lingkungan yang dapat memberikan cahaya matahari yang menyerap karbondioksida,menghasilkan oksigen. Fungsinya akan bermanfaat bagi manusia. Sayangnya Orangutan tersebut akan mengalami ancaman serius terhadap kelangsungan hidup. Salah satunya adalah hilangnya habitat dan tempat tinggal mereka yang mengakibatkan konversi hutan yang menjadikan hutan tersebut lahan pertanian atau perkebunan kelapa sawit, Perburuan ilegal, serta perubahan iklim terhadap kelangsungan hidup Orangutan.
        </p>
    </div>
</div>

<!-- JUDUL JEJAK KEHIDUPAN -->
<div class="container text-center" style="margin-top: 20px; margin-bottom: -20px;">
    <div style="font-size: 35px; color: #198754; margin-bottom: 5px;">
        🍃 <span style="opacity: 0.4;">🌿</span> 🍃
    </div>
    <h2 class="fw-bold" style="color: #2c3e50; letter-spacing: 1px;">JEJAK KEHIDUPAN ORANGUTAN</h2>
    <div style="width: 80px; height: 4px; background: #198754; margin: 15px auto; border-radius: 2px;"></div>
</div>

<!-- CARD SECTION -->
<div class="container section-spacing">
  <div class="row text-center">
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow border-0">
        <img src="assets/img/orangutan2.jpeg" class="card-img-top" style="height:220px; object-fit:cover;">
        <div class="card-body">
          <h5 class="fw-bold">Awal Kehidupan Orang Utan</h5>
          <p class="text-muted">Jejak Orang Utan di Sumatera dan Kalimantan</p>
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalSejarah1">Lihat</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow border-0">
        <img src="assets/img/hutan.jpeg" class="card-img-top" style="height:220px; object-fit:cover;">
        <div class="card-body">
          <h5 class="fw-bold">Ancaman dan Perubahan</h5>
          <p class="text-muted">Dari Hutan Luas ke Ancaman Kepunahan</p>
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalSejarah2">Lihat</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow border-0">
        <img src="assets/img/orangutan3.png" class="card-img-top" style="height:220px; object-fit:cover;">
        <div class="card-body">
          <h5 class="fw-bold">Perlindungan dan Harapan</h5>
          <p class="text-muted">Konservasi: Menyelamatkan Masa Depan Orang Utan</p>
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalSejarah3">Lihat</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow border-0">
        <img src="assets/img/tentang.png" class="card-img-top" style="height:220px; object-fit:cover;">
        <div class="card-body">
          <h5 class="fw-bold">Tentang Orangutan Haven</h5>
          <p class="text-muted">Sejarah, tujuan, dan partner konservasi</p>
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalTentang">Lihat</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ELEMEN TENGAH AGAR TIDAK KOSONG -->
<div class="middle-decoration">
    <div class="container">
        <h4 class="fw-bold text-success mb-0">Mari Simak Proses Regenerasi Hutan Secara Visual di Bawah Ini</h4>
        <small class="text-muted">Keajaiban alam dimulai dari langkah kecil sang Orangutan</small>
    </div>
</div>

<!-- ANIMASI POHON -->
<div class="container section-spacing">
    <div class="pohon-box text-center">
        <h3 class="mb-4">Proses Pertumbuhan Pohon 🌳</h3>
        <div id="canvas-container" style="position:relative; width:100%; max-width:700px; margin:auto; height:450px; overflow:hidden; border-radius:20px; background:linear-gradient(to bottom,#dff6ff,#f5fff2);">
            <div id="stage-seed" class="visible-scale" style="position:absolute; left:50%; top:70%; transform:translate(-50%,-50%); font-size:70px; transition:1s;">🌰</div>
            <div id="stage-sprout" class="hidden-scale" style="position:absolute; left:50%; top:65%; transform:translate(-50%,-50%); font-size:90px; transition:1s;">🌱</div>
            <div id="stage-tree" class="hidden-scale" style="position:absolute; left:50%; top:52%; transform:translate(-50%,-50%); font-size:180px; transition:1.2s;">🌳</div>
        </div>
        <div id="narrative-content" class="mt-4 fs-5 text-muted" style="text-align:justify; line-height:1.9;">
            Klik area animasi untuk memulai pertumbuhan pohon
        </div>
        <button id="btn-reset" class="btn btn-success mt-4">Ulangi</button>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer-orangutan">
    <div class="container">
        <div class="row align-items-center">

           <div class="col-md-4 text-center mb-4">

    <div class="footer-logo">
        <img src="assets/img/logo bg.png" alt="Orangutan Haven">
    </div>

    <div class="social-icons mt-4">
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-linkedin"></i></a>
        <a href="#"><i class="bi bi-tiktok"></i></a>
    </div>

</div>

            <div class="col-md-8">
                <h4 class="fw-bold">ORANGUTAN HAVEN</h4>

                <p>
                    Jl. Bunga Sedap Malam IX No.3, Sempakata,
                    Medan Selayang, Sumatera Utara
                </p>

                <p>
                    📍 Jl. Jamin Ginting KM 28.5,
                    Desa Bintang Meriah, Pancur Batu
                </p>

                <p>✉ comms@orangutanhaven.com</p>
                <p>☎ (+62) 812-6580-6216</p>
            </div>

        </div>

        <hr>

        <div class="text-center">
            © 2026 Orangutan Haven | Edukasi dan Konservasi Orangutan
        </div>
    </div>
</footer>
         

<!-- MODAL 1 -->
<div class="modal fade" id="modalSejarah1" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<div class="modal-header bg-success text-white"><h5 class="modal-title">Awal Kehidupan Orang Utan</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<div class="modal-body" style="text-align: justify; max-height:70vh; overflow-y:auto; line-height:1.8;">
<p>Orang utan adalah primata besar yang telah berevolusi selama jutaan tahun dan kini hanya bertahan di hutan tropis Sumatera dan Kalimantan. Fosil menunjukkan bahwa nenek moyang mereka dahulu tersebar luas di Asia, namun perubahan lingkungan dan aktivitas manusia menyebabkan populasi mereka menyusut drastis.</p>
<p>Di Indonesia, terdapat tiga spesies utama:</p>
<ul>
    <li><b>Orang utan Sumatera</b> (Pongo abelii)</li>
    <li><b>Orang utan Kalimantan</b> (Pongo pygmaeus)</li>
    <li><b>Orang utan Tapanuli</b> (Pongo tapanuliensis)</li>
</ul>
<p>Spesies Tapanuli yang ditemukan pada tahun 2017 merupakan salah satu kera besar paling langka di dunia.</p>
<hr>
<h6 class="fw-bold text-success">Peran dalam Ekosistem</h6>
<p>Kehidupan orang utan sangat bergantung pada hutan hujan tropis. Mereka membangun sarang di pepohonan setiap malam dan berpindah tempat untuk mencari makanan seperti buah, daun, dan serangga.</p>
<p>Sebagai penyebar biji, orang utan berperan penting dalam menjaga regenerasi hutan. Mereka dikenal sebagai “arsitek hutan” karena membantu menjaga keseimbangan ekosistem.</p>
<hr>
<p>Keberadaan orang utan bukan sekadar bagian dari satwa liar, tetapi juga komponen penting dalam sistem ekologis yang mendukung kehidupan manusia. Melindungi orang utan berarti menjaga keseimbangan alam dan masa depan lingkungan.</p>
<p class="fw-bold text-center mt-4">🌿 "Menjaga hutan berarti menjaga kehidupan" 🌿</p>
</div>
</div>
</div>
</div>

<!-- MODAL 2 -->
<div class="modal fade" id="modalSejarah2" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<div class="modal-header bg-success text-white"><h5 class="modal-title">Ancaman dan Perubahan</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<div class="modal-body" style="text-align: justify; max-height:70vh; overflow-y:auto; line-height:1.8;">
<p>Dalam satu abad terakhir, populasi orang utan mengalami penurunan drastis. Deforestasi akibat ekspansi perkebunan kelapa sawit, pertambangan, dan kebakaran hutan mengakibatkan hilangnya habitat alami.</p>
<p>Fragmentasi hutan membuat orang utan terisolasi dalam kantong kecil yang tidak cukup untuk menopang populasi jangka panjang. Selain itu, perburuan ilegal menjadi ancaman serius, di mana bayi orang utan sering diperdagangkan setelah induknya dibunuh.</p>
<p>Perubahan iklim juga memperburuk kondisi dengan mengganggu ketersediaan makanan dan keseimbangan ekosistem hutan.</p>
<hr>
<h6 class="fw-bold text-success">Dampak Utama</h6>
<ul>
    <li>Hilangnya habitat alami</li>
    <li>Menurunnya populasi secara drastis</li>
    <li>Terputusnya keseimbangan ekosistem</li>
    <li>Meningkatnya risiko kepunahan</li>
</ul>
<hr>
<p>Data IUCN menunjukkan bahwa ketiga spesies orang utan kini berstatus <b>Critically Endangered</b>. Ancaman ini bukan hanya berdampak pada satu spesies, tetapi juga pada fungsi ekologis penting yang menjaga keseimbangan hutan tropis.</p>
<p>Situasi ini menunjukkan betapa besar pengaruh aktivitas manusia terhadap lingkungan. Oleh karena itu, upaya konservasi bukan lagi pilihan, melainkan kebutuhan mendesak untuk menjaga keberlangsungan ekosistem yang menjadi paru-paru dunia.</p>
<p class="fw-bold text-center mt-4">⚠️ "Selamatkan habitat, selamatkan kehidupan" ⚠️</p>
</div>
</div>
</div>
</div>

<!-- MODAL 3 -->
<div class="modal fade" id="modalSejarah3" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<div class="modal-header bg-success text-white"><h5 class="modal-title">Perlindungan dan Harapan</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<div class="modal-body" style="text-align: justify; max-height:70vh; overflow-y:auto; line-height:1.8;">
<p>Upaya konservasi orang utan dilakukan melalui berbagai strategi, seperti rehabilitasi di pusat perawatan seperti Orangutan Care Center and Quarantine (OCCQ) di Kalimantan, pelepasliaran ke hutan lindung, serta kampanye edukasi masyarakat.</p>
<p>Kolaborasi antara pemerintah, NGO, akademisi, dan komunitas lokal menjadi kunci keberhasilan. Program konservasi tidak hanya berfokus pada penyelamatan individu, tetapi juga mencakup:</p>
<ul>
    <li>Pemulihan habitat alami</li>
    <li>Penegakan hukum terhadap perburuan liar</li>
    <li>Peningkatan kesadaran masyarakat</li>
</ul>
<hr>
<p>Keberhasilan konservasi ditandai dengan meningkatnya kesadaran masyarakat serta kelahiran orang utan di suaka margasatwa. Generasi muda kini mulai menunjukkan kepedulian terhadap isu lingkungan dan satwa liar.</p>
<p>Dengan dukungan global, orang utan dapat terus menjadi simbol hutan tropis Indonesia dan bukti bahwa manusia mampu memperbaiki kesalahan masa lalu.</p>
<p>Meskipun ancaman masih ada, harapan tetap hidup selama ada komitmen bersama untuk menjaga keberlangsungan spesies dan ekosistemnya.</p>
<p class="fw-bold text-center mt-4">🌿 Harapan ada di tangan kita semua 🌿</p>
</div>
</div>
</div>
</div>

<!-- MODAL 4 -->
<div class="modal fade" id="modalTentang" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<div class="modal-header bg-success text-white"><h5 class="modal-title">Tentang Orangutan Haven</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<div class="modal-body" style="text-align: justify; max-height:70vh; overflow-y:auto; line-height:1.8;">
<h5 class="fw-bold text-success">Tentang Orangutan Haven</h5>
<p>Orangutan Haven adalah proyek yang dipromosikan oleh YEL (Yayasan Ekosistem Lestari), sebuah organisasi nirlaba yang telah berkolaborasi selama lebih dari 20 tahun dan mengembangkan proyek-proyek di Sumatera untuk melindungi orangutan dan ekosistem alami. Saat ini, sudah ada 6 orangutan yang tinggal di Suaka Orangutan. Mereka pernah menjadi korban pelecehan dan kekerasan di masa lalu, tetapi telah memulai kehidupan baru mereka di rumah permanen mereka.</p>
<p>Kami juga bekerja sama erat dengan SOCP (Program Konservasi Orangutan Sumatera), yang bertujuan untuk melindungi orangutan di alam liar di sekitar Sumatera Utara.</p>
<hr>
<h5 class="fw-bold text-success">Sejarah</h5>
<p>Proyek ini dimulai pada tahun 2017 sebagai tempat perlindungan bagi orangutan yang tidak dapat dilepasliarkan ke alam. Seiring waktu, proyek ini berkembang menjadi pusat konservasi, edukasi, dan praktik berkelanjutan bagi masa depan lingkungan. Saat ini, beberapa orangutan telah hidup di suaka dengan lingkungan yang dirancang menyerupai habitat alami menggunakan bahan ramah lingkungan.</p>
<hr>
<h5 class="fw-bold text-success">Tujuan & Peran</h5>
<p>Tujuan utama kami adalah meningkatkan kesadaran masyarakat terhadap pentingnya menjaga satwa liar dan lingkungan. Melalui edukasi dan kolaborasi, kami mendorong masyarakat untuk menjadi bagian dari solusi pelestarian alam.</p>
<hr>

<h5 class="fw-bold text-success">Habitat & Fasilitas di Orangutan Haven</h5>

<p>
Untuk mendukung perilaku alami (natural behavior) orangutan, Orangutan Haven menyediakan lingkungan buatan yang dirancang menyerupai habitat aslinya.
</p>

<h6 class="fw-bold mt-3">Media Panjat & Tempat Tinggal</h6>
<p>
Disediakan berbagai fasilitas seperti tower (menara), pohon tinggi, tali, dan jaring-jaring agar orangutan dapat bergelantung, hidup di ketinggian, serta membangun sarang baru setiap hari sebagaimana perilaku alaminya di hutan.
</p>

<h6 class="fw-bold mt-3">Manajemen Nutrisi</h6>
<p>
Pemberian pakan dilakukan secara terukur untuk menjaga kesehatan dan mencegah obesitas. Jumlah makanan disesuaikan sekitar 10% dari berat badan dan dibagi dalam empat waktu makan, yaitu pukul 08.00, 11.00, 14.00, dan 16.00. Seluruh menu disusun oleh dokter hewan dengan memperhatikan kebutuhan nutrisi serta kadar gula yang aman bagi orangutan.
</p>
<hr>
<h5 class="fw-bold text-success">Partner & Kolaborasi</h5>
<h6 class="fw-bold mt-3">Yayasan Ekosistem Lestari (YEL)</h6>
<p>Didirikan pada awal tahun 2000, YEL adalah organisasi nirlaba yang berfokus pada konservasi, pendidikan lingkungan, dan pengembangan masyarakat di sekitar kawasan konservasi. Berbasis di Medan, Sumatera Utara, YEL memiliki misi melestarikan lingkungan dengan manfaat berkelanjutan bagi masyarakat.</p>
<ul>
    <li>Promosi dan dukungan konservasi alam di Indonesia</li>
    <li>Meningkatkan kesadaran lingkungan berkelanjutan</li>
    <li>Pengelolaan program pendidikan lingkungan & konservasi</li>
    <li>Dukungan terhadap pelestarian lingkungan</li>
    <li>Penyediaan bantuan kemanusiaan</li>
</ul>
<h6 class="fw-bold mt-4">Program Konservasi Orangutan Sumatera (SOCP)</h6>
<p>SOCP merupakan program kolaborasi YEL bersama PanEco Foundation (Swiss) dan pemerintah Indonesia. Program ini menangani berbagai aspek konservasi orangutan di Sumatera.</p>
<ul>
    <li>Penyelamatan, karantina, dan pelepasliaran orangutan</li>
    <li>Survei dan pemantauan populasi liar</li>
    <li>Penelitian ekologi dan perilaku orangutan</li>
    <li>Konservasi habitat</li>
    <li>Edukasi dan peningkatan kesadaran masyarakat</li>
</ul>
<p>Sejak 2002, pusat karantina SOCP telah merawat lebih dari 430 orangutan, dengan ratusan individu berhasil dilepasliarkan kembali ke habitat alami di Jambi dan Aceh.</p>
<h6 class="fw-bold mt-4">Proyek Kopi Orang-Utan</h6>
<p>Proyek ini bekerja sama dengan petani lokal di dataran tinggi Gayo, Aceh, untuk memproduksi kopi organik ramah lingkungan. Petani berkomitmen tidak melakukan penebangan hutan dan mendapatkan insentif ekonomi dari praktik berkelanjutan.</p>
<h6 class="fw-bold mt-4">PanEco Foundation (Swiss)</h6>
<p>PanEco mendukung proyek konservasi dan pendidikan lingkungan serta berperan dalam pengelolaan, pendanaan, dan pelaksanaan program konservasi bersama SOCP. Selain itu, PanEco juga menjalankan program edukasi dan pembangunan berkelanjutan di Swiss.</p>
<hr>
<h5 class="fw-bold text-success">Visi</h5>
<p>Kami membayangkan dunia yang berlandaskan rasa hormat, perlindungan, dan kepedulian terhadap orangutan dan lingkungan.</p>
<p class="fw-bold text-center mt-4">🌿 "Lindungi Alam, Jaga Kehidupan" 🌿</p>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', () => {
    const stageSeed = document.getElementById('stage-seed');
    const stageSprout = document.getElementById('stage-sprout');
    const stageTree = document.getElementById('stage-tree');
    const narrativeContent = document.getElementById('narrative-content');
    const btnReset = document.getElementById('btn-reset');
    const canvasContainer = document.getElementById('canvas-container');
    let currentStage = 0;

    function mulaiAnimasiOtomatis() {

        setTimeout(() => {
            stageSeed.classList.remove('visible-scale');
            stageSeed.classList.add('hidden-scale');

            stageSprout.classList.remove('hidden-scale');
            stageSprout.classList.add('visible-scale');

            narrativeContent.innerHTML =
            "Di lantai hutan tropis yang lembap, sebuah permulaan baru tengah menanti. Apa yang tampak sebagai sisa pencernaan sebuah primata sejatinya adalah kapsul kehidupan yang krusial bagi suksesi hutan.";

            currentStage = 1;
        }, 3000);

        setTimeout(() => {
            stageSprout.classList.remove('visible-scale');
            stageSprout.classList.add('hidden-scale');

            stageTree.classList.remove('hidden-scale');
            stageTree.classList.add('visible-scale');
            stageTree.classList.add('tree-moving');

            narrativeContent.innerHTML =
            "Asam lambung sang orangutan telah melakukan skarifikasi—melunakkan cangkang benih yang keras dan memecah masa dormansi. Kini, di atas medium tanah yang diperkaya oleh nutrisi organik, embrio flora merespons panggilan cahaya dan merekah menjadi tunas muda.";

            btnReset.classList.add('visible');
            buatKunangKunang();
            currentStage = 2;

            setTimeout(() => {
                narrativeContent.innerHTML =
                "Waktu menjalin kesabaran. Tunas rapuh itu kini menjelma menjadi raksasa kanopi. Akar-akarnya mencengkeram bumi, sementara dedaunannya mendaur ulang karbon dan menawarkan peneduh. Inilah bukti empiris fenomena endozoochori.";
            }, 3000);

        }, 6000);
    }

    btnReset.addEventListener('click', () => {
        stageTree.classList.remove('visible-scale');
        stageTree.classList.add('hidden-scale');
        stageTree.classList.remove('tree-moving');

        stageSprout.classList.remove('visible-scale');
        stageSprout.classList.add('hidden-scale');

        stageSeed.classList.remove('hidden-scale');
        stageSeed.classList.add('visible-scale');

        narrativeContent.innerHTML =
        "Klik area animasi untuk memulai pertumbuhan pohon";

        document.querySelectorAll('.firefly').forEach(e => e.remove());

        btnReset.classList.remove('visible');
        currentStage = 0;

        mulaiAnimasiOtomatis();
    });

    function buatKunangKunang() {
        for (let i = 0; i < 15; i++) {
            let firefly = document.createElement('div');
            firefly.classList.add('firefly');
            firefly.style.left = Math.random() * 100 + "%";
            firefly.style.top = Math.random() * 100 + "%";
            canvasContainer.appendChild(firefly);
        }
    }

    // Jalankan otomatis saat halaman dibuka
    setTimeout(() => {
        mulaiAnimasiOtomatis();
    }, 1000);
});
</script>


</body>
</html>