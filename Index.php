<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Top 5 Game In My Opinion</title>
    <link rel="icon" href="img/Niko ONESHOT.jpg"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <!-- nav begin -->
    <nav>
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">My beloved Games</a>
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
          <a class="nav-link" href="#Schedule">Schedule</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#About Me">About Me</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php" target="_blank">Login</a>
        </li>
        <li class="nav-item ms-3">
          <button id="lightButton" class="btn btn-light">
            <i class="bi bi-brightness-high-fill"></i>
          </button>
        </li>
        <li class="nav-item ms-2">
          <button id="darkButton" class="btn btn-dark">
            <i class="bi bi-moon-fill"></i>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>

    <!-- nav end --> 
    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg- text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/download (1).jpg" class="img-fluid" width="300">
          <div>
            <h1 class="fw-bold display-4">PC Games That I Will Recommend For You To Play in 2025</h1>
            <h4 class="lead display-6">Game Pc yang Rekommended untuk Dimainkan Tahun 2025</h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    
    <!-- hero end --> 
    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
    <h1 class="fw-bold pb-3 text-capitalize">Article</h1>
    <div class="row justify-content-center g-4 justify-content-center">
    <?php
    $sql = "SELECT * FROM article ORDER BY tanggal DESC";
    $hasil = $conn->query($sql); 

    while($row = $hasil->fetch_assoc()) {
 
    ?>
    <!-- col begin -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title"><?= $row["judul"]?></h5>
            <p class="card-text"><?= $row["isi"]?>
            </p>
          </div>
          <div class="card-footer">
            <small class="text-body-secondary">
                <?= $row["tanggal"]?>
            </small>
          </div>
        </div>
      </div>
    <!-- col end -->
     <?php
     }
     ?>
    </div>
  </div>
    </section>
    <!-- article end --> 
    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-subtle">
      <div class="container">
        <h1 class="fw-bold ">Gallery</h1>
        <div id="carouselExampleIndicators" class="carousel slide">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4" aria-label="Slide 5"></button>
          </div>

          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/clair-obscur-expedition-33-8-1920x1080-636e16d08dc7.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/Nine-Sols-review-6.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/hollow-knight-nintendo-switch-gd-games-99213.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/yakuza-0-gameplay-4.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/a00v0qwp4g6a1.jpg" class="d-block w-100" alt="...">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    <!-- gallery end --> 
    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/devleen__/"><i class="bi bi-instagram h2 text-dark"></i></a>
        <a href="https://wa.me/085951626434"><i class="bi bi-whatsapp h2 text-dark"></i></a>
        <a href="https://steamcommunity.com/profiles/76561199069585790/"><i class="bi bi-steam h2 text-dark"></i></a>
      </div>
      <div>
        Tadeus Lin Enrico Devlen #2025
      </div>
    </footer>
    <!-- footer end -->
    <!-- Schedule Begin-->
<section id="Schedule" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold pb-3 text-capitalize">Schedule</h1>
    <div class="row justify-content-center g-4">
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <i class="bi bi-book display-4 mt-3"></i>
          <div class="card-body">
            <h5 class="card-title">Membaca</h5>
            <p class="card-text">Menambah wawasan setiap pagi sebelum beraktivitas</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <i class="bi bi-laptop display-4 mt-3"></i>
          <div class="card-body">
            <h5 class="card-title">Menulis</h5>
            <p class="card-text">Mencatat setiap pengalaman harian di jurnal pribadi</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <i class="bi bi-person-fill display-4 mt-3"></i>
          <div class="card-body">
            <h5 class="card-title">Diskusi</h5>
            <p class="card-text">Bertukar ide dengan teman dalam kelompok belajar</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <i class="bi bi-bicycle display-4 mt-3"></i>
          <div class="card-body">
            <h5 class="card-title">Olahraga</h5>
            <p class="card-text">Menjaga kesehatan dengan bersepeda sore hari</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <i class="bi bi-film display-4 mt-3"></i>
          <div class="card-body">
            <h5 class="card-title">Menonton</h5>
            <p class="card-text">Menonton film yang bagus di bioskop</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <i class="bi bi-bag display-4 mt-3"></i>
          <div class="card-body">
            <h5 class="card-title">Belanja</h5>
            <p class="card-text">Membeli kebutuhan bulanan di supermarket</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
    <!-- Schedule end-->
    <!-- About Me-->
<section id="About Me" class="text-center p-5 bg-">
  <div class="container">
    <h1 class="fw-bold pb-3 text-capitalize">About Me</h1>
    <div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button bg-danger" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        Universitas Dian Nuswantoro Semarang (2024)
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <strong>This is the first item’s accordion body.</strong> It is shown by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It’s also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        SMA SEDES SAPIENTIAE (2024-2021)
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <strong>This is the second item’s accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It’s also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        SMA SEDES SAPIENTIAE (2021-2018)
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <strong>This is the third item’s accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It’s also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
      </div>
    </div>
  </div>
</div>
<script>
  document.getElementById("darkButton").onclick = function () {
      document.body.style.backgroundColor = "black";
      document.body.style.color = "white";
  };

  document.getElementById("lightButton").onclick = function () {
      document.body.style.backgroundColor = "white";
      document.body.style.color = "black";
  };
</script>
<script type="text/javascript">
  function TampilWaktu(){
    const waktu = new Date();
    const tanggal = waktu.getDate();
    const bulan = waktu.getMonth();
    const tahun = waktu.getFullYear();
    const jam = waktu.getHours();
    const menit = waktu.getMinutes();
    const detik = waktu.getSeconds();

    const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];
    const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
    const jam_full = jam + ":" + menit + ":" + detik; 
    document.getElementById("tanggal").innerHTML = tanggal_full
    document.getElementById("jam").innerHTML = jam_full;
  }
  setInterval(TampilWaktu,1000)
</script>
<script type="text/javascript"> 
  const backToTop = document.getElementById("backToTop");
window.addEventListener("load", function () {
    const backToTop = document.getElementById("backToTop");

    window.addEventListener("scroll", function () {
      if (window.scrollY > 300) {
        backToTop.classList.remove("d-none");
        backToTop.classList.add("d-flex", "justify-content-center", "align-items-center");
      } else {
        backToTop.classList.add("d-none");
        backToTop.classList.remove("d-flex");
      }
    });

    backToTop.addEventListener("click", function () {
      window.scrollTo({top: 0,behavior: "smooth"});
    });
  });
</script>
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 ">

      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>