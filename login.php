<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) { 
	header("location:admin.php"); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['user'];
  
  //menggunakan fungsi enkripsi md5 supaya sama dengan password  yang tersimpan di database
  $password = md5($_POST['pass']);

	//prepared statement
  $stmt = $conn->prepare("SELECT username 
                          FROM user 
                          WHERE username=? AND password=?");

	//parameter binding 
  $stmt->bind_param("ss", $username, $password);//username string dan password string
  
  //database executes the statement
  $stmt->execute();
  
  //menampung hasil eksekusi
  $hasil = $stmt->get_result();
  
  //mengambil baris dari hasil sebagai array asosiatif
  $row = $hasil->fetch_array(MYSQLI_ASSOC);

  //check apakah ada baris hasil data user yang cocok
  if (!empty($row)) {
    //jika ada, simpan variable username pada session
    $_SESSION['username'] = $row['username'];

    //mengalihkan ke halaman admin
    header("location:admin.php");
  } else {
	  //jika tidak ada (gagal), alihkan kembali ke halaman login
    header("location:login.php");
  }

	//menutup koneksi database
  $stmt->close();
  $conn->close();
} else {
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | My Daily Journal</title>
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
  <div class="container mt-5 pt-5">
  <div class="row">
    <div class="col-12 col-sm-8 col-md-6 m-auto">
      <div class="card border-0 shadow rounded-5">
        <div class="card-body">
          <div class="text-center mb-3">
            <i class="bi bi-person-circle h1 display-4"></i>
            <p>My Daily Journal</p>
            <hr />
          </div>
          <form action="" method="post">
            <input
              type="text"
              name="user"
              class="form-control my-4 py-2 rounded-4"
              placeholder="Username"
            />
            <input
              type="password"
              name="pass"
              class="form-control my-4 py-2 rounded-4"
              placeholder="Password"
            />
            <div class="text-center my-3 d-grid">
              <button class="btn btn-danger rounded-4">Login</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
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
<?php
}
?>