<?php $page = basename($_SERVER['PHP_SELF']); ?>

<style>
/* NAVBAR BASE */
.navbar-dark .navbar-nav .nav-link {
    color: white;
    transition: 0.3s;
}

/* MENU AKTIF */
.navbar-dark .navbar-nav .nav-link.text-warning {
    color: #ffc107 !important;
    font-weight: 700;
}

/* HOVER */
.navbar-dark .navbar-nav .nav-link:hover {
    color: white !important;
    opacity: 0.8;
    transform: translateY(-2px);
}

/* EFEK NAVBAR */
#navbar {
    transition: top 0.4s ease-in-out;
}
</style>

<nav id="navbar"
     class="navbar navbar-expand-lg navbar-dark bg-success fixed-top py-3 shadow"
     style="z-index:9999; top:0;">

    <div class="container-fluid px-4">

        <a class="navbar-brand fw-bold fs-3 d-flex align-items-center"
           href="index.php">

            <img src="assets/img/logo.png"
                 width="65"
                 height="65"
                 class="me-2 rounded-circle">

            Orangutan Haven
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link fs-5 mx-3 <?= ($page == 'index.php') ? 'fw-bold text-warning' : '' ?>"
                       href="index.php">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 mx-3 <?= ($page == 'data.php') ? 'fw-bold text-warning' : '' ?>"
                       href="data.php">
                        Data
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 mx-3 <?= ($page == 'lingkungan.php') ? 'fw-bold text-warning' : '' ?>"
                       href="lingkungan.php">
                        Lingkungan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 mx-3 <?= ($page == 'kesehatan.php') ? 'fw-bold text-warning' : '' ?>"
                       href="kesehatan.php">
                        Kesehatan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 mx-3 <?= ($page == 'kuis.php') ? 'fw-bold text-warning' : '' ?>"
                       href="kuis.php">
                        Kuis
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 mx-3 <?= ($page == 'tim.php') ? 'fw-bold text-warning' : '' ?>"
                       href="tim.php">
                        Tim Pengembang
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="login.php"
                       class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill">
                        Login Admin
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<script>
let prevScrollPos = window.pageYOffset;
const navbar = document.getElementById("navbar");

window.addEventListener("scroll", function () {

    let currentScrollPos = window.pageYOffset;

    if (prevScrollPos > currentScrollPos) {
        // Scroll ke atas → navbar muncul
        navbar.style.top = "0";
    } else {
        // Scroll ke bawah → navbar hilang
        navbar.style.top = "-120px";
    }

    prevScrollPos = currentScrollPos;
});
</script>