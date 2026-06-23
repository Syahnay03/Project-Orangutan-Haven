<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puzzle Gambar Orangutan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            margin-top:100px;
            background:#f4f6f5;
            font-family:'Poppins', sans-serif;
        }

        .game-box{
            max-width:500px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,0.08);
            text-align:center;
        }

        h2{
            font-weight:700;
            margin-bottom:20px;
        }

        .puzzle{
            width:300px;
            height:300px;
            margin:auto;
            display:grid;
            grid-template-columns:repeat(3,1fr);
            grid-template-rows:repeat(3,1fr);
            gap:2px;
        }

        .piece{
            width:100px;
            height:100px;
            border:1px solid white;
            cursor:pointer;
            background-image:url('assets/img/fahzren.png');
            background-size:300px 300px;
            transition:0.3s;
        }

        .piece:hover{
            transform:scale(1.03);
        }

        .empty{
            background:none;
            background-color:#ddd;
        }

        .btn-custom{
            margin-top:20px;
            width:100%;
            border-radius:30px;
        }

        #message{
            margin-top:20px;
            font-size:22px;
            font-weight:bold;
            color:#198754;
        }
    </style>
</head>

<body>

<div class="game-box">

    <h2>🧩 Puzzle Gambar Orangutan</h2>

    <div class="puzzle" id="puzzle"></div>

    <button class="btn btn-success btn-custom" onclick="shufflePuzzle()">
        Acak Puzzle 🔀
    </button>

    <div id="message"></div>

</div>

<script>

let pieces = [
    0,1,2,
    3,4,5,
    6,7,null
];

const puzzle = document.getElementById("puzzle");

function renderPuzzle(){

    puzzle.innerHTML = "";

    pieces.forEach((piece,index)=>{

        let div = document.createElement("div");

        div.classList.add("piece");

        if(piece === null){

            div.classList.add("empty");

        } else {

            let x = (piece % 3) * 100;
            let y = Math.floor(piece / 3) * 100;

            div.style.backgroundPosition = `-${x}px -${y}px`;

            div.onclick = ()=>movePiece(index);
        }

        puzzle.appendChild(div);

    });

}

function movePiece(index){

    let emptyIndex = pieces.indexOf(null);

    let validMoves = [
        emptyIndex - 1,
        emptyIndex + 1,
        emptyIndex - 3,
        emptyIndex + 3
    ];

    if(validMoves.includes(index)){

        [pieces[index], pieces[emptyIndex]] =
        [pieces[emptyIndex], pieces[index]];

        renderPuzzle();
        checkWin();
    }

}

function shufflePuzzle(){

    for(let i=0;i<100;i++){

        let randomIndex = Math.floor(Math.random()*9);
        movePiece(randomIndex);

    }

    document.getElementById("message").innerHTML = "";

}

function checkWin(){

    let win = [
        0,1,2,
        3,4,5,
        6,7,null
    ];

    if(JSON.stringify(pieces) === JSON.stringify(win)){

        document.getElementById("message").innerHTML =
        "🎉 Selamat! Puzzle berhasil disusun!";

    }

}

renderPuzzle();

</script>

</body>
</html>