<?php
// Mengambil nama file yang sedang diakses untuk efek menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-3 col-lg-2 p-0 bg-success min-vh-100 shadow text-white d-flex flex-column">
    <div class="p-4 text-center border-bottom border-translucent">
        <img src="../assets/img/logo.png" alt="Logo Orangutan Haven" class="img-fluid mb-3 rounded-circle" style="max-height: 80px; object-fit: contain;">
        <h5 class="fw-bold mb-0 text-uppercase tracking-wide">Orangutan Haven</h5>
    </div>
    
    <ul class="nav flex-column p-3 gap-1 flex-grow-1">
        <li class="nav-item">
            <a href="index.php" class="nav-link text-white rounded d-flex align-middle gap-2 p-2 <?= ($current_page == 'index.php') ? 'bg-white bg-opacity-25 fw-bold' : ''; ?>">
                📊 Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="materi.php" class="nav-link text-white rounded d-flex align-middle gap-2 p-2 <?= ($current_page == 'materi.php') ? 'bg-white bg-opacity-25 fw-bold' : ''; ?>">
                📝 Data Materi
            </a>
        </li>
        <li class="nav-item">
            <a href="orangutan.php" class="nav-link text-white rounded d-flex align-middle gap-2 p-2 <?= ($current_page == 'orangutan.php') ? 'bg-white bg-opacity-25 fw-bold' : ''; ?>">
                🦧 Data Orangutan
            </a>
        </li>
    </ul>

    <div class="p-3 bg-dark bg-opacity-25 border-top border-translucent mt-auto">
        <div class="small mb-2 text-white-50">Masuk sebagai:</div>
        <div class="fw-bold text-truncate mb-2">👤 <?= htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></div>
        <a href="../logout.php" class="btn btn-warning btn-sm w-100 fw-bold">Logout</a>
    </div>
</div>