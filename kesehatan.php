<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesehatan Orangutan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f5;
        }

        .hero {
            height: 550px;
            margin-top: 80px;
            display: flex;
            align-items: center;
            background: url('assets/img/lewis.png') center top no-repeat;
            background-size: cover;
            position: relative;
        }

        .overlay {
            background: rgba(0,0,0,0.4);
            width: 100%; height: 100%;
            display: flex; align-items: center;
        }

        .hero-text { color: white; margin-left: 100px; }
        .hero-text h1 { font-size: 50px; font-weight: 700; }
        .hero-text p { font-size: 26px; }

        /* KARTU DENGAN LAYOUT FLOAT (ANTI-SPACE KOSONG) */
        .saving-card {
            background: #198754;
            color: white;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border: none;
        }

        .card-body-custom {
            padding: 50px;
        }

        /* Styling Gambar dengan Float */
        .float-image-right {
            float: right;
            width: 40%;
            max-width: 400px;
            height: auto;
            border-radius: 10px;
            margin-left: 30px;
            margin-bottom: 15px;
        }

        .float-image-left {
            float: left;
            width: 40%;
            max-width: 400px;
            height: auto;
            border-radius: 10px;
            margin-right: 30px;
            margin-bottom: 15px;
        }

        .btn-see-more {
            background-color: #ffc107; 
            color: white;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 5px;
            transition: all 0.3s ease;
            margin-top: 25px;
            display: block;
            width: fit-content;
            clear: both; /* Memastikan tombol berada di paling bawah */
        }

        .btn-see-more:hover {
            background-color: #2d6a4f;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .section-title-card {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        p { 
            line-height: 1.8; 
            text-align: justify; 
            font-size: 15px; 
            color: #e0e0e0; 
            margin-bottom: 1rem;
        }

        /* Clearfix untuk membungkus konten float */
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        @media (max-width: 768px) {
            .hero-text { margin-left: 20px; }
            .hero-text h1 { font-size: 36px; }
            .card-body-custom { padding: 30px; }
            .float-image-right, .float-image-left { 
                float: none; 
                width: 100%; 
                max-width: 100%; 
                margin: 0 0 20px 0; 
            }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="hero">
    <div class="overlay">
        <div class="hero-text">
            <h1>Kesehatan Orangutan</h1>
            <p>Menjaga kelangsungan hidup mereka</p>
        </div>
    </div>
</div>

<div class="container mt-5">

    <div class="card saving-card">
        <div class="card-body-custom clearfix">
            <h2 class="section-title-card">Kesehatan</h2>
            <img src="assets/img/kesehatan1.png" class="float-image-right">
            <p>
                Orangutan adalah primata besar dengan ciri fisik yang sangat khas: lengan panjang yang bisa mencapai dua kali panjang kaki, tubuh berotot yang memungkinkan mereka bergerak lincah di antara pepohonan, serta rambut berwarna cokelat kemerahan yang menjadi identitas mereka. Secara biologis, orangutan memiliki sistem pencernaan yang bergantung pada buah, daun, bunga, kulit kayu, dan sesekali serangga. Pola makan ini menjadikan mereka sebagai satwa frugivora utama di hutan tropis. Kesehatan fisik orangutan sangat ditentukan oleh ketersediaan makanan alami; ketika hutan rusak dan buah berkurang, mereka mengalami kekurangan nutrisi yang berdampak pada energi, daya tahan tubuh, dan kemampuan reproduksi.
            </p>
            
            <div class="collapse" id="teori1">
                <p>Selain itu, orangutan memiliki kebiasaan unik yang berhubungan langsung dengan kesehatan mereka. Setiap malam, mereka membangun sarang baru di pepohonan untuk tidur. Sarang ini bukan hanya tempat beristirahat, tetapi juga berfungsi menjaga kebersihan dan mengurangi risiko penyakit akibat parasit. Kebiasaan berpindah sarang 2–3 kali dalam seminggu membantu mereka menghindari penumpukan kotoran dan serangga berbahaya. Dari sisi biologis, perilaku ini menunjukkan kecerdasan adaptif yang berkontribusi pada kesehatan jangka panjang.</p>
                <p>Kondisi biologis orangutan juga sangat dipengaruhi oleh siklus reproduksi. Betina biasanya melahirkan satu anak setiap 6–8 tahun, menjadikan mereka salah satu mamalia dengan tingkat reproduksi paling lambat. Hal ini berarti setiap gangguan kesehatan, baik akibat kekurangan nutrisi maupun penyakit, dapat berdampak besar pada populasi. Bayi orangutan bergantung penuh pada induknya selama bertahun‑tahun, sehingga kesehatan induk menjadi faktor penentu kelangsungan hidup generasi berikutnya.</p>
                <p>Lebih jauh lagi, kesehatan orangutan tidak bisa dilepaskan dari kualitas lingkungan. Udara bersih, air jernih, dan ketersediaan pohon buah adalah penopang utama kondisi biologis mereka. Ketika hutan tropis terganggu oleh polusi atau kebakaran, orangutan mengalami stres fisiologis yang menurunkan sistem imun. Dengan demikian, menjaga kesehatan orangutan berarti menjaga keseimbangan ekosistem hutan tropis. Mereka adalah cerminan dari kondisi lingkungan: jika orangutan sehat, maka hutan juga sehat; jika orangutan sakit, itu pertanda ekosistem sedang terganggu.</p>
            </div>
            <button class="btn btn-see-more" type="button" data-bs-toggle="collapse" data-bs-target="#teori1">See More</button>
        </div>
    </div>

    <div class="card saving-card">
        <div class="card-body-custom clearfix">
            <h2 class="section-title-card">Ancaman Penyakit dan Stres Lingkungan</h2>
            <img src="assets/img/download.png" class="float-image-left">
            <p>
                Orangutan, seperti manusia, rentan terhadap berbagai penyakit yang dapat mengancam kelangsungan hidup mereka. Infeksi saluran pernapasan, penyakit kulit, parasit usus, dan gangguan gizi sering ditemukan pada individu yang hidup di habitat terfragmentasi atau yang pernah berinteraksi dengan manusia. Penyakit zoonosis menjadi perhatian besar karena dapat menular dua arah: dari manusia ke orangutan, maupun sebaliknya. Hal ini terjadi terutama ketika orangutan dipelihara secara ilegal atau terpaksa hidup dekat dengan permukiman akibat hilangnya hutan. Kondisi ini menunjukkan bahwa kesehatan orangutan tidak bisa dipisahkan dari kesehatan manusia dan lingkungan sekitarnya.
            </p>
            
            <div class="collapse" id="teori2">
                <p>Selain penyakit, stres lingkungan juga menjadi faktor yang sangat memengaruhi kesehatan orangutan. Ketika hutan ditebang atau terbakar, orangutan harus berpindah lebih jauh untuk mencari makanan. Perjalanan panjang ini meningkatkan risiko cedera, kelelahan, dan konflik dengan manusia. Stres kronis akibat kehilangan habitat dapat menurunkan sistem imun, membuat mereka lebih rentan terhadap infeksi. Bayi orangutan yang kehilangan induk akibat perburuan atau perdagangan ilegal juga mengalami trauma psikologis yang berdampak pada perkembangan fisik dan mental mereka. Ancaman kesehatan semakin kompleks ketika dikaitkan dengan perubahan iklim. Pola musim yang bergeser mengganggu ketersediaan buah, sehingga orangutan mengalami kekurangan nutrisi.</p>
                <p>Interaksi tidak sehat dengan manusia memperburuk ancaman kesehatan. Orangutan yang dipelihara sebagai satwa peliharaan sering diberi makanan yang tidak sesuai dengan kebutuhan biologis mereka, seperti nasi, roti, atau makanan olahan. Pola makan yang salah ini menyebabkan obesitas, diabetes, dan gangguan metabolisme. Ketika dilepasliarkan kembali ke hutan, orangutan yang pernah dipelihara manusia sering kesulitan beradaptasi dengan pola makan alami, sehingga kesehatan mereka tetap terancam.</p>
            </div>
            <button class="btn btn-see-more" type="button" data-bs-toggle="collapse" data-bs-target="#teori2">See More</button>
        </div>
    </div>

    <div class="card saving-card">
        <div class="card-body-custom clearfix">
            <h2 class="section-title-card">Peran Rehabilitasi dan Perawatan Medis</h2>
            <img src="assets/img/kesehatan3.png" class="float-image-right">
            <p>
                Pusat rehabilitasi orangutan di Sumatera dan Kalimantan menjadi garda terdepan dalam menjaga kesehatan satwa yang diselamatkan dari perdagangan ilegal, konflik dengan manusia, atau kondisi sakit akibat kehilangan habitat. Di tempat ini, orangutan yang terluka atau mengalami trauma mendapat perawatan medis intensif, mulai dari pemeriksaan kesehatan rutin, pemberian nutrisi yang sesuai, hingga terapi perilaku untuk mengembalikan kemampuan alami mereka. Proses rehabilitasi tidak hanya berfokus pada penyembuhan fisik, tetapi juga pada pemulihan mental, karena banyak orangutan yang mengalami stres berat setelah kehilangan induk atau hidup dalam kondisi penangkaran yang tidak layak.
            </p>
            
            <div class="collapse" id="teori3">
                <p>Perawatan medis di pusat rehabilitasi melibatkan tim dokter hewan, ahli gizi, dan perawat satwa yang bekerja sama untuk memastikan setiap individu mendapat penanganan sesuai kebutuhannya. Bayi orangutan, misalnya, membutuhkan perhatian ekstra karena sistem imun mereka masih lemah dan ketergantungan pada induk sangat tinggi. Mereka harus diajarkan kembali cara memanjat, mencari makanan, dan membangun sarang agar siap dilepas ke alam liar. Proses ini bisa memakan waktu bertahun‑tahun, menunjukkan betapa kompleksnya upaya mengembalikan orangutan ke habitat aslinya.</p>
                <p>Selain perawatan langsung, pusat rehabilitasi juga berperan sebagai pusat penelitian medis. Para peneliti mempelajari penyakit yang sering menyererang orangutan, seperti infeksi saluran pernapasan, parasit, atau gangguan gizi, untuk menemukan metode pencegahan yang lebih efektif. Penelitian ini penting karena banyak penyakit orangutan memiliki kaitan dengan manusia, sehingga pemahaman yang lebih baik dapat membantu mencegah penyebaran zoonosis. Dengan demikian, rehabilitasi bukan hanya menyelamatkan individu, tetapi juga berkontribusi pada ilmu pengetahuan dan kesehatan global.</p>
            </div>
            <button class="btn btn-see-more" type="button" data-bs-toggle="collapse" data-bs-target="#teori3">See More</button>
        </div>
    </div>

    <div class="card saving-card">
        <div class="card-body-custom clearfix">
            <h2 class="section-title-card">Kesehatan Orangutan dan Manusia</h2>
            <img src="assets/img/kesehatan4.png" class="float-image-left">
            <p>
                Kesehatan orangutan tidak bisa dipisahkan dari kesehatan manusia, karena keduanya sama‑sama bergantung pada kualitas lingkungan. Orangutan hidup di hutan tropis yang menyediakan udara bersih, air jernih, dan sumber makanan alami. Ketika hutan rusak, kualitas lingkungan menurun, dan dampaknya tidak hanya dirasakan oleh orangutan, tetapi juga oleh masyarakat sekitar. Polusi udara akibat kebakaran hutan, berkurangnya sumber air bersih, dan hilangnya keanekaragaman hayati adalah ancaman nyata yang memengaruhi kesehatan manusia secara langsung. Dengan kata lain, kondisi orangutan adalah cerminan dari kondisi ekosistem yang juga menopang kehidupan manusia.
            </p>
            
            <div class="collapse" id="teori4">
                <p>Ancaman penyakit zoonosis memperlihatkan betapa eratnya hubungan kesehatan manusia dan orangutan. Penyakit yang menular dari satwa ke manusia, seperti influenza atau virus tertentu, dapat menyebar ketika habitat orangutan terganggu dan interaksi dengan manusia meningkat. Sebaliknya, orangutan juga bisa tertular penyakit dari manusia, terutama ketika mereka dipelihara secara ilegal atau hidup dekat dengan permukiman. Situasi ini menunjukkan bahwa menjaga jarak sehat antara manusia dan satwa liar adalah bagian penting dari menjaga kesehatan bersama.</p>
                <p>Pada akhirnya, kesehatan orangutan dan manusia adalah satu kesatuan yang tidak bisa dipisahkan. Menjaga orangutan berarti menjaga hutan, dan menjaga hutan berarti menjaga kesehatan manusia. Hubungan ini menegaskan bahwa konservasi bukan sekadar upaya melindungi satwa liar, tetapi juga investasi jangka panjang untuk kesehatan dan kesejahteraan generasi mendatang.</p>
            </div>
            <button class="btn btn-see-more" type="button" data-bs-toggle="collapse" data-bs-target="#teori4">See More</button>
        </div>
    </div>

    <div class="card saving-card">
        <div class="card-body-custom clearfix">
            <h2 class="section-title-card">Komitmen Kesejahteraan dan Aturan Kunjungan</h2>
            <img src="assets/img/pulau.png" class="float-image-right">
            <p>
                Orangutan Haven menerapkan prinsip kesejahteraan satwa (The 5 Freedoms) untuk memastikan setiap orangutan hidup dalam kondisi yang aman, sehat, nyaman, dan bebas dari gangguan. Seluruh sistem perawatan serta aturan kunjungan dirancang untuk menjaga kesejahteraan fisik maupun psikologis orangutan yang tinggal di kawasan konservasi.
            </p>
            
            <div class="collapse" id="teori5">
                <p>
                    Kesejahteraan satwa menjadi prioritas utama dalam pengelolaan Orangutan Haven. Oleh karena itu, setiap aktivitas pengunjung maupun petugas harus mengikuti aturan yang telah ditetapkan demi menciptakan lingkungan yang aman bagi orangutan.
                </p>
                <h5 class="fw-bold mt-4">Bebas dari Stres</h5>
                <p>
                    Orangutan merupakan satwa yang sensitif terhadap gangguan lingkungan. Untuk menjaga kenyamanan mereka, pengunjung dilarang berteriak, membuat suara keras, mengetuk pagar, maupun memanggil nama orangutan. Lingkungan yang tenang membantu orangutan menjalani aktivitas sehari-hari secara alami tanpa mengalami tekanan psikologis.
                </p>
                <h5 class="fw-bold mt-4">Bebas dari Penyakit (Zoonosis)</h5>
                <p>
                    Orangutan memiliki kesamaan DNA sekitar 97% dengan manusia. Karena itu mereka sangat rentan tertular berbagai penyakit manusia seperti flu, tuberkulosis (TBC), hepatitis, dan infeksi saluran pernapasan lainnya. Untuk mengurangi risiko penularan, interaksi langsung antara manusia dan orangutan dibatasi secara ketat.
                </p>
                <h5 class="fw-bold mt-4">Zonasi Jarak Aman</h5>
                <p>
                    Pengunjung hanya diperbolehkan mengamati orangutan dari area yang telah ditentukan. Area yang berada dekat dengan orangutan hanya dapat diakses oleh tim khusus seperti dokter hewan, animal keeper, tim veteriner, serta peneliti yang memiliki izin dan prosedur keselamatan tertentu.
                </p>
                <p>
                    Penerapan aturan ini bertujuan untuk menjaga kesehatan orangutan, mencegah stres, mengurangi risiko penularan penyakit, serta memastikan setiap individu dapat hidup dengan nyaman sesuai perilaku alaminya.
                </p>
            </div>
            <button class="btn btn-see-more" type="button" data-bs-toggle="collapse" data-bs-target="#teori5">See More</button>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.btn-see-more').forEach(button => {
        button.addEventListener('click', function() {
            setTimeout(() => {
                this.innerText = this.getAttribute('aria-expanded') === 'true' ? 'See Less' : 'See More';
            }, 100);
        });
    });
</script>
<footer class="bg-success text-white text-center p-3 mt-5">
    © 2026 Otan Petualang
</footer>
</body>
</html>