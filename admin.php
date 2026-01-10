<?php
session_start();
include "koneksi.php";

// cek login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// whitelist halaman
$allowed_pages = ['dashboard', 'article', 'gallery', 'user'];
$page = (isset($_GET['page']) && in_array($_GET['page'], $allowed_pages))
        ? $_GET['page']
        : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Garasi AutoCar | Admin</title>

<link rel="icon" href="img/img11.jpg">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- =================== ADMIN THEME =================== -->
<style>
body{
    background:#f8f9fa;
    color:#212529;
    transition:.3s;
    margin-bottom:120px;
}
body.dark-theme{
    background:#121212;
    color:#f5f5f5;
}

/* NAVBAR */
.navbar{
    background:#fff!important;
    border-bottom:1px solid #ddd;
}
body.dark-theme .navbar{
    background:#1a1a1a!important;
    border-bottom:1px solid #333;
}
.navbar .nav-link{color:#212529!important;}
body.dark-theme .nav-link{color:#f5f5f5!important;}
.navbar-brand{font-weight:bold}

/* CONTENT */
#content{min-height:70vh}

/* CARD */
.card{
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}
body.dark-theme .card{
    background:#1f1f1f;
    color:#f5f5f5;
}

/* TABLE */
body.dark-theme table{color:#fff}
body.dark-theme th{background:#000}

/* FOOTER */
footer{
    background:#fff;
    border-top:1px solid #ddd;
}
body.dark-theme footer{
    background:#1a1a1a;
    border-top:1px solid #333;
}

/* BUTTON */
.btn-danger{
    background:#000;
    border:#000;
}
.btn-danger:hover{
    background:#333;
    border:#333;
}
</style>
</head>

<body>

<!-- =================== NAVBAR =================== -->
<nav class="navbar navbar-expand-sm sticky-top">
<div class="container">
    <a class="navbar-brand" href=".">Garasi Auto</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="admin.php?page=dashboard">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="admin.php?page=article">Article</a></li>
            <li class="nav-item"><a class="nav-link" href="admin.php?page=gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="admin.php?page=user">User</a></li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle fw-bold" data-bs-toggle="dropdown">
                    <?= $_SESSION['username'] ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                </ul>
            </li>

            <!-- DARK MODE -->
            <li class="nav-item ms-3">
                <button id="darkBtn" class="btn btn-dark btn-sm me-1">🌙</button>
                <button id="lightBtn" class="btn btn-light btn-sm">☀️</button>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- =================== CONTENT =================== -->
<section id="content" class="p-5">
<div class="container">
    <h4 class="border-bottom pb-2"><?= ucfirst($page) ?></h4>
    <?php include $page.".php"; ?>
</div>
</section>

<!-- =================== FOOTER =================== -->
<footer class="text-center p-4">
    <div>Dhani Kurniawan © 2025</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
darkBtn.onclick=()=>document.body.classList.add('dark-theme');
lightBtn.onclick=()=>document.body.classList.remove('dark-theme');
</script>

</body>
</html>
