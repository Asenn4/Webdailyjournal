<?php
include "koneksi.php"; 
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>F1</title>
    <link rel="icon" href="/img/f1.jpg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <!-- nav begin -->
    <nav id="navbar" class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">F1</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
            <li>
              <button type="button" id="tombolhtm" class="btn btn-dark"><i class="bi bi-moon-stars-fill"></i></button>
            </li>
            <li>
              <button type="button" id="tombolpth" class="btn btn-danger"><i class="bi bi-brightness-high"></i></button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->
    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="./img/pit_stop.jpeg" class="img-fluid" width="300" style="border-radius: 8px;">
          <div>
            <h1 class="fw-bold display-4">
              Formula 1 dimulai pada tahun 1950
            </h1>
            <h4 class="lead display-6">
              F1 terus berkembang dengan inovasi teknologi dan keselamatan lebih ketat
            </h4>
            <h6>
              <span id="tanggal"></span>
              <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>
     <!-- hero end -->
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
     <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="./img/carlos_mexico.jpeg" class="d-block w-100" style="border-radius: 10px;">
            </div>
            <div class="carousel-item">
              <img src="./img/carlos_singapore.jpeg" class="d-block w-100" style="border-radius: 10px;">
            </div>
            <div class="carousel-item">
              <img src="./img/leclerc_cocpit.jpeg" class="d-block w-100" style="border-radius: 10px;">
            </div>
            <div class="carousel-item">
              <img src="./img/max_cocpit.jpeg" class="d-block w-100" style="border-radius: 10px;">
            </div>
            <div class="carousel-item">
              <img src="./img/max_win.jpeg" class="d-block w-100" style="border-radius: 10px;">
            </div>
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
    <!-- gallery end -->
    <!-- schedule begin -->
     <section id="schedule" class="text-center p-5">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">Schedule</h1>
          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">

            <div class="col">
              <div class="card border-primary mb-3 h-100" >
                <div class="card-header bg-primary text-white">Senin</div>
                <div class="card-body">
                  <h5 class="card-title">LOGIKA INFORMATIKA</h5>
                  <p class="card-text"> H.5.12 <br> 09.30-12.00</p>
                </div>
                <div class="card-body">
                  <h5 class="card-title">BASIS DATA</h5>
                  <p class="card-text"> H.5.10 <br> 14.10-15.50</p>
                </div>
              </div>
            </div>
            
            <div class="col">
              <div class="card border-secondary mb-3 h-100">
                <div class="card-header bg-success text-white">Selasa</div>
                <div class="card-body">
                  <h5 class="card-title">REKAYASA PERANGKAT LUNAK</h5>
                  <p class="card-text">H.5.10 <br> 12.30-15.00</p>
                </div>
                <div class="card-body">
                  <h5 class="card-title">SISTEM OPERASI</h5>
                  <p class="card-text">H.3.2 <br> 15.30-18.00</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card border-danger mb-3 h-100">
                <div class="card-header bg-danger text-white">Rabu</div>
                <div class="card-body">
                  <h5 class="card-title">KRIPTOGRAFI</h5>
                  <p class="card-text">H.5.13 <br> 09.30-12.00</p>
                </div>
                <div class="card-body">
                  <h5 class="card-title">PEMROGRAMAN BERBASIS WEB</h5>
                  <p class="card-text">D.2.J <br> 12.30-14.10</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card border-warning mb-3 h-100">
                <div class="card-header bg-warning text-white">Kamis</div>
                <div class="card-body">
                  <h5 class="card-title">BASIS DATA</h5>
                  <p class="card-text">D.2.K <br> 14.10-15.50</p>
                </div>
              </div>
            </div>
            
            <div class="col">
              <div class="card border-info mb-3 h-100">
                <div class="card-header bg-info text-white">Jumat</div>
                <div class="card-body">
                  <h5 class="card-title">PROBABILITAS DAN STATISTIK</h5>
                  <p class="card-text">H.3.2 <br> 09.30-12.00</p>
                </div>
                <div class="card-body">
                  <h5 class="card-title">PENAMBANGAN DATA</h5>
                  <p class="card-text">H.4.3 <br> 13.00-15.00</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card border-primary mb-3 h-100">
                <div class="card-header bg-primary text-white">Sabtu</div>
                <div class="card-body">
                  <h5 class="card-title">Tidak ada Jadwal</h5>
                  <p class="card-text"></p>
                </div>
              </div>
            </div>
            
            <div class="col">
              <div class="card border-success mb-3 h-100">
                <div class="card-header bg-success text-white">Minggu</div>
                <div class="card-body">
                  <h5 class="card-title">Tidak ada Jadwal</h5>
                  <p class="card-text"></p>
                </div>
              </div>
            </div>
            
          </div> 
        </div>
     </section>
    <!-- schedule end -->
    <!-- profile begin -->
     <section id="profile" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Profile</h1>
        <div class="row align-items-center justify-content-center">
      <div class="col-md-4 mb-4 mb-md-0">
        <img src="./img/A11.jpg" alt="Profile" class="img-fluid rounded-circle shadow" width="250">
      </div>
      <div class="col-md-6">
        <div class="card mx-auto shadow-lg" style="max-width: 400px;">
          <div class="card-body">
            <h4 class="card-title fw-bold">Riziq Izza Lathif Hilman</h4>
            <p>Mahasiswa Teknik Informatika</p>
            <table id="table" class="table table-borderless text-start">
              <tr>
                <th class="text-end">NIM :</th>
                <td class="text-start">A11.2024.16012</td>
              </tr>
              <tr>
                <th class="text-end">Program Studi :</th>
                <td class="text-start">Teknik Informatika</td>
              </tr>
              <tr>
                <th class="text-end">Email :</th>
                <td class="text-start">1112416012@mhs.dinus.ac.id</td>
              </tr>
              <tr>
                <th class="text-end">Telepon :</th>
                <td class="text-start">+62 882006493676</td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
      </div>
     </section>
    <!-- footer begin -->
    <footer id="footer" class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/f1/"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="https://twitter.com/F1"><i class="bi bi-twitter-x h2 p-2 text-dark"></i></a>
        <a href="https://www.youtube.com/@Formula1"><i class="bi bi-youtube h2 p-2 text-dark"></i></a>
        <a href="https://www.tiktok.com/@f1"><i class="bi bi-tiktok h2 p-2 text-dark"></i></a>
      </div>
      <div>
        Riziq Izza Lathif Hilman &copy; 2025
      </div>
    </footer>
    <!-- footer end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <script type="text/javascript">
        window.setTimeout("tampilWaktu()",1000);

        function tampilWaktu() {
        var waktu = new Date();
        var bulan = waktu.getMonth() + 1;

        setTimeout("tampilWaktu()", 1000);
        document.getElementById("tanggal").innerHTML = waktu.getDate() + "/" + bulan + "/"+ waktu.getFullYear();
        document.getElementById("jam").innerHTML = waktu.getHours () + ":" + waktu.getMinutes() + waktu.getSeconds();
        }
    </script>

    <script type="text/javascript">
      document.getElementById("tombolhtm").onclick = function () {
        document.body.classList.remove("bg-light", "text-dark");
        document.body.classList.add("bg-dark", "text-light");

        var navbar = document.getElementById("navbar");
        navbar.classList.remove("bg-body-tertiary", "navbar-light");
        navbar.classList.add("bg-dark", "navbar-dark");

        var hero = document.getElementById("hero");
        hero.classList.remove("bg-danger-subtle", "text-dark");
        hero.classList.add("bg-secondary", "text-light");

        var article = document.getElementById("article");
        article.classList.remove("text-dark");
        article.classList.add("bg-dark", "text-light");

        var cards = document.querySelectorAll(".card");
        cards.forEach(function(card) {
          card.classList.add("bg-secondary", "text-light", "border-secondary");
        });

        var gallery = document.getElementById("gallery");
        gallery.classList.remove("bg-danger-subtle", "text-dark");
        gallery.classList.add("bg-secondary", "text-light");

        var schedule = document.getElementById("schedule");
        schedule.classList.remove("text-dark");
        schedule.classList.add("bg-dark", "text-light");

        var profile = document.getElementById("profile");
        profile.classList.remove("bg-danger-subtle", "text-dark");
        profile.classList.add("bg-secondary", "text-light");

        var table = document.getElementById("table");
        table.classList.remove("text-dark");
        table.classList.add("bg-dark", "text-light");

        var footer = document.getElementById("footer");
        footer.classList.remove("bg-light", "text-dark");
        footer.classList.add("bg-dark", "text-light");

        var footerIcons = footer.querySelectorAll("i");
        footerIcons.forEach(function(icon) {
          icon.classList.remove("text-dark");
          icon.classList.add("text-light");
        });
      };

      document.getElementById("tombolpth").onclick = function () {
        document.body.classList.remove("bg-dark", "text-light");
        document.body.classList.add("bg-light", "text-dark");

        var navbar = document.getElementById("navbar");
        navbar.classList.remove("bg-dark", "navbar-dark");
        navbar.classList.add("bg-body-tertiary", "navbar-light");

        var hero = document.getElementById("hero");
        hero.classList.remove("bg-dark", "text-light");
        hero.classList.add("bg-danger-subtle", "text-dark");

        var article = document.getElementById("article");
        article.classList.remove("bg-dark", "text-light");
        article.classList.add("text-dark");

        var cards = document.querySelectorAll(".card");
        cards.forEach(function(card) {
          card.classList.remove("bg-secondary", "text-light", "border-secondary");
        });

        var gallery = document.getElementById("gallery");
        gallery.classList.remove("bg-dark", "text-light");
        gallery.classList.add("bg-danger-subtle", "text-dark");

        var schedule = document.getElementById("schedule");
        schedule.classList.remove("bg-dark", "text-light");
        schedule.classList.add("text-dark");

        var profile = document.getElementById("profile");
        profile.classList.remove("bg-dark", "text-light");
        profile.classList.add("bg-danger-subtle", "text-dark");

        var footer = document.getElementById("footer");
        footer.classList.remove("bg-dark", "text-light");
        footer.classList.add("bg-light", "text-dark");

        var footerIcons = footer.querySelectorAll("i");
        footerIcons.forEach(function(icon) {
          icon.classList.remove("text-light");
          icon.classList.add("text-dark");
        });
      };
    </script>
  </body>
</html>