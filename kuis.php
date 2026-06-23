<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Kuis Orangutan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f5;
            font-family: 'Poppins', sans-serif;
        }
        .quiz-box {
            max-width: 800px;
            margin: 120px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="quiz-box">
    <h2 class="text-center mb-4">🧠 Kuis Orangutan (10 Soal)</h2>

    <form method="POST">
        
        <?php
        $soal = [
            "Orangutan hidup di pulau?",
            "Makanan utama orangutan adalah?",
            "Orangutan termasuk hewan?",
            "Habitat orangutan adalah?",
            "Orangutan aktif di?",
            "Jumlah anak biasanya?",
            "Peran orangutan di hutan?",
            "Ancaman terbesar orangutan?",
            "Orangutan membuat apa untuk tidur?",
            "Warna rambut orangutan?"
        ];

        $pilihan = [
            ["Sumatera & Kalimantan","Jawa","Bali","Papua"],
            ["Daging","Buah","Ikan","Rumput"],
            ["Reptil","Mamalia","Burung","Ikan"],
            ["Laut","Hutan tropis","Padang pasir","Gunung es"],
            ["Siang hari","Malam","Sore saja","Tidak aktif"],
            ["Banyak","1 anak","10 anak","Tidak punya anak"],
            ["Pemangsa","Penyebar biji","Penggali tanah","Perusak"],
            ["Hujan","Deforestasi","Angin","Gempa"],
            ["Lubang","Sarang","Gua","Kolam"],
            ["Hitam","Coklat kemerahan","Putih","Hijau"]
        ];

        for($i=0; $i<10; $i++){
            echo "<div class='mb-3'>";
            echo "<label><b>".($i+1).". ".$soal[$i]."</b></label>";

            foreach($pilihan[$i] as $key => $p){
                echo "<div class='form-check'>";
                echo "<input class='form-check-input' type='radio' name='jawaban[$i]' value='$key'>";
                echo "<label class='form-check-label'>$p</label>";
                echo "</div>";
            }
            echo "</div>";
        }
        ?>

        <button type="submit" name="submit" class="btn btn-success w-100">Kirim Jawaban</button>
    </form>

    <?php
    if(isset($_POST['submit'])){
        $kunci = [0,1,1,1,0,1,1,1,1,1]; // jawaban benar
        $skor = 0;

        foreach($_POST['jawaban'] as $i => $j){
            if($j == $kunci[$i]){
                $skor++;
            }
        }

        echo "<div class='alert alert-info mt-4 text-center'>";
        echo "<h4>Skor kamu: $skor / 10</h4>";

        if($skor == 10){
            echo "🔥 Sempurna! Kamu ahli orangutan!";
        } elseif($skor >= 7){
            echo "👍 Bagus! Pengetahuanmu sudah oke";
        } else {
            echo "📚 Yuk belajar lagi!";
        }

        echo "</div>";
    }
    ?>
</div>

</body>
</html>