<?php
include "koneksi.php"; 
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Garasi AutoCar</title>
    <link rel="icon" href="img/logo" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
      /* Transisi halus untuk semua perubahan warna */
      * {
        transition: background-color 0.4s ease, color 0.4s ease;
      }
    
      /* Tema gelap */
      body.dark-theme {
        background-color: #121212;
        color: #f5f5f5;
      }
    
      body.dark-theme .card {
        background-color: #1f1f1f;
        color: #f5f5f5;
        border: 1px solid #333;
      }
    
      body.dark-theme .navbar {
        background-color: #1a1a1a !important;
      }
    
      body.dark-theme section {
        background-color: #121212 !important;
        color: #f5f5f5;
      }
    
      body.dark-theme footer {
        background-color: #1a1a1a;
        color: #f5f5f5;
      }
    
      body.dark-theme a {
        color: #f5f5f5;
      }
    
      body.dark-theme .carousel-item img {
        filter: brightness(0.8);
      }

      html {
    scroll-behavior: smooth;
  }

  /*Efek hover untuk card jadwal */
  .schedule-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .schedule-card:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }

  /*Efek hover untuk profile */
  .profile-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .profile-card:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
  }

  /*Efek animasi foto profil */
  .profile-photo {
    transition: transform 0.4s ease;
  }

  .profile-photo:hover {
    transform: rotate(2deg) scale(1.05);
  }
    </style>
    
  </head>
  
  <body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
      window.setTimeout("tampilWaktu()",1000);
      function tampilWaktu() {
        var waktu = new Date();
        var bulan = waktu.getMonth() + 1;
        setTimeout("tampilWaktu()",1000);
        document.getElementById("tanggal").innerHTML =
          waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML =
          waktu.getHours() + ":" + waktu.getMinutes() + ":" + waktu.getSeconds();  
      }
    </script>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Garasi AutoCar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
            <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
            <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>

          <!-- THEME SWITCHER -->
          <div class="d-flex ms-3">
            <button id="darkBtn" class="btn btn-dark me-2"><i class="bi bi-moon-fill"></i></button>
            <button id="lightBtn" class="btn btn-light"><i class="bi bi-brightness-high-fill"></i></button>
          </div>
        </div>
      </div>
    </nav>

    <!-- HERO -->
    <section id="hero" class="text-center p-5 bg-light-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/gambar1.jpg" class="img-fluid" width="300">
          <div>
            <h1 class="fw-bold display-4">Garasi AutoCar</h1>
            <h4 class="lead display-6">Selamat datang di website garasi AutoCar yang menampilkan mobil luxury</h4>
            <h6>
              <span id="tanggal"></span>
              <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>

    <!-- article begin -->
<section id="article" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">article</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
      $sql = "SELECT * FROM article ORDER BY tanggal DESC";
      $hasil = $conn->query($sql); 

      while($row = $hasil->fetch_assoc()){
      ?>
        <div class="col">
          <div class="card h-100">
            <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
            <div class="card-body">
              <h5 class="card-title"><?= $row["judul"]?></h5>
              <p class="card-text">
                <?= $row["isi"]?>
              </p>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary">
                <?= $row["tanggal"]?>
              </small>
            </div>
          </div>
        </div>
        <?php
      }
      ?> 
    </div>
  </div>
</section>
<!-- article end -->

    <!-- GALLERY -->
    <section id="gallery" class="text-center p-5 bg-light-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="img/img8.avif" class="d-block w-100" alt="..."></div>
            <div class="carousel-item"><img src="img/img10.avif" class="d-block w-100" alt="..."></div>
            <div class="carousel-item"><img src="img/img11.jpg" class="d-block w-100" alt="..."></div>
            <div class="carousel-item"><img src="img/gambar2.jpg" class="d-block w-100" alt="..."></div>
            <div class="carousel-item"><img src="img/gambar3.jpg" class="d-block w-100" alt="..."></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>

    <!-- SCHEDULE -->
<section id="schedule" class="text-center p-5 bg-light-subtle">
  <div class="container">
    <h1 class="fw-bold display-5 pb-3">Jadwal Kuliah & Kegiatan Mahasiswa</h1>
    <div class="row row-cols-1 row-cols-md-4 g-4">
      <div class="col">
        <div class="card h-100 shadow-sm schedule-card">
          <div class="card-body">
            <h5 class="card-title">Senin</h5>
            <p class="card-text">08:00 - 09:40 <br> Sistem Operasi <br> Ruang: H.5.6</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 shadow-sm schedule-card">
          <div class="card-body">
            <h5 class="card-title">Selasa</h5>
            <p class="card-text">07:00 - 09:30 <br> Logika Informatika <br> Ruang: H.5.1</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 shadow-sm schedule-card">
          <div class="card-body">
            <h5 class="card-title">Rabu</h5>
            <p class="card-text">12:30 - 14:10 <br> Basis Data <br> Ruang: D.2.J</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 shadow-sm schedule-card">
          <div class="card-body">
            <h5 class="card-title">Kamis</h5>
            <p class="card-text">08:40 - 10:20 <br> Techno Preneurship <br> Ruang: H.4.4</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 shadow-sm schedule-card">
          <div class="card-body">
            <h5 class="card-title">Jumat</h5>
            <p class="card-text">07.00 - 09:30 <br> Probabilitas dan statistik <br> Ruang: H.5.9</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 shadow-sm schedule-card">
          <div class="card-body">
            <h5 class="card-title">Sabtu</h5>
            <p class="card-text">07:30 - 09:00 <br> Rekayasa Perangkat lunak <br> Ruang: H.3.9</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 shadow-sm schedule-card">
          <div class="card-body">
            <h5 class="card-title">Minggu</h5>
            <p class="card-text">Tidak ada jadwal </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROFILE -->
<section id="profile" class="text-center p-5 bg-light-subtle">
  <div class="container">
    <h1 class="fw-bold display-5 pb-4">Profil Mahasiswa</h1>
    <div class="row justify-content-center align-items-center">
      <div class="col-md-4 mb-3 mb-md-0">
        <img src="img/A11.webp" alt="Foto Mahasiswa" class="rounded-circle img-fluid shadow profile-photo" width="200">
      </div>
      <div class="col-md-6">
        <div class="card shadow-sm p-3 text-start mx-auto profile-card" style="max-width: 400px;">
          <div class="card-body">
            <h4 class="card-title fw-bold">Dhani Kurniawan</h4>
            <p class="card-text mb-1"><strong>NIM:</strong> A11.2024.15894</p>
            <p class="card-text mb-1"><strong>Program Studi:</strong> Teknik Informatika</p>
            <p class="card-text mb-1"><strong>Email:</strong> 111202415894@mhs.dinus.ac.id</p>
            <p class="card-text mb-1"><strong>Telepon:</strong> 0896-7437-1027</p>
            <p class="card-text"><strong>Alamat:</strong> Kendal, Jawa Tengah</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- FOOTER -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/dh4nnn1_"><i class="bi bi-instagram"></i></a>
        <a href="https://www.twitter.com/dh4nn1_"><i class="bi bi-twitter"></i></a>
        <a href="https://wa.me/089674371027"><i class="bi bi-whatsapp"></i></a>
      </div>
      Dhani Kurniawan &copy; 2025
    </footer>

    <!-- THEME SWITCH SCRIPT -->
    <script>
      const darkBtn = document.getElementById('darkBtn');
      const lightBtn = document.getElementById('lightBtn');
      const body = document.body;

      darkBtn.addEventListener('click', () => {
        body.classList.add('dark-theme');
      });

      lightBtn.addEventListener('click', () => {
        body.classList.remove('dark-theme');
      });
    </script>

  </body>
</html>
