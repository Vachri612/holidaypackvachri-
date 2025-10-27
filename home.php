<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Irhcav</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      /* Custom Style */
      body {
        font-family: Arial, sans-serif;
      }
      .navbar {
        background-color: #fff;
      }
      .carousel-item {
        height: 80vh;
        min-height: 400px;
        background: no-repeat center center scroll;
        background-size: cover;
        position: relative;
      }
      .carousel-caption {
        bottom: 20%;
      }
      .carousel-caption h1 {
        font-weight: bold;
        font-size: 3rem;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
      }
      .carousel-caption .btn {
        margin-top: 20px;
        font-size: 1.2rem;
        padding: 10px 20px;
      }
      .content {
        padding: 40px;
      }
      /* Destinasi Favorit */
      .destinasi {
        padding: 60px 20px;
      }
      .destinasi h3 {
        font-weight: bold;
        margin-bottom: 40px;
      }
      .destinasi-card {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      }
      .destinasi-card img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        transition: transform 0.3s ease;
      }
      .destinasi-card:hover img {
        transform: scale(1.1);
      }
      .destinasi-card .overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.4);
        display: flex;
        justify-content: center;
        align-items: center;
      }
      .destinasi-card h4 {
        color: #fff;
        font-weight: bold;
        font-size: 1.6rem;
      }
    </style>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="#">
         <img src="images/irhcav.png" alt="Logo" style="height:40px; width:auto;">
      </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Tours</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Corporate Incentive</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Company Profile</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Carousel -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active" style="background-image: url('newyork.jpg');">
          <div class="carousel-caption text-start">
            <h1>7 DAY 5 NIGHT<br>SPECIAL SPRING IN NEWYORK + DISNEY LAND</h1>
            <a href="#" class="btn btn-light btn-lg">Detail</a>
          </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item" style="background-image: url('turkey.jpg');">
          <div class="carousel-caption">
            <h1>5 DAY 4 NIGHT<br>CAPPADOCIA SEASON IN TURKEY</h1>
            <a href="#" class="btn btn-light btn-lg">Detail</a>
          </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item" style="background-image: url('china.jpg');">
          <div class="carousel-caption text-end">
            <h1>6 DAY 5 NIGHT<br>WINTER HOLIDAY IN CHINA</h1>
            <a href="#" class="btn btn-light btn-lg">Detail</a>
          </div>
        </div>
        <!-- Slide 4 -->
        <div class="carousel-item" style="background-image: url('swiss.jpg');">
          <div class="carousel-caption text-end">
            <h1>6 DAY 5 NIGHT<br>SUMMER HOLIDAY IN SWISS</h1>
            <a href="#" class="btn btn-light btn-lg">Detail</a>
          </div>
        </div>
      </div>

      <!-- Tombol Navigasi -->
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>

      <!-- Indikator -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
      </div>
    </div>

    <!-- Content -->
    <div class="content text-center">
      <h4><strong>Buat perjalanan liburanmu nyaman, menyenangkan dan berkesan.</strong></h4>
      <p>
        Memberikan pengalaman liburan yang nyaman dan berkesan merupakan suatu komitmen kami sejak awal hingga nanti.
        Segala jenis liburan, family trip, gathering bahkan honeymoon, cukup konsultasikan kepada kami. Kami akan memberikan yang terbaik.
      </p>
      <p>
        Pastikan kamu mendapatkan liburan yang nyaman, menyenangkan dan berkesan! ✌️
      </p>
    </div>

    <!-- Destinasi Favorit -->
    <section class="destinasi text-center">
      <div class="container">
        <h3>DESTINASI FAVORIT</h3>
        <div class="row g-4">
          <!-- Baris pertama -->
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34" alt="Europe">
              <div class="overlay"><h4>EUROPE</h4></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://images.unsplash.com/photo-1554797589-7241bb691973" alt="Japan">
              <div class="overlay"><h4>JAPAN</h4></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://images.unsplash.com/photo-1549693578-d683be217e58" alt="Korea">
              <div class="overlay"><h4>KOREA</h4></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://plus.unsplash.com/premium_photo-1661963652315-d5a9d26637dd?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1332" alt="Turkey">
              <div class="overlay"><h4>TURKEY</h4></div>
            </div>
          </div>
          <!-- Baris kedua -->
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://images.unsplash.com/photo-1448317846460-907988886b33?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1170" alt="New York">
              <div class="overlay"><h4>NEW YORK</h4></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://images.unsplash.com/photo-1531572753322-ad063cecc140" alt="Roma">
              <div class="overlay"><h4>ROMA</h4></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://plus.unsplash.com/premium_photo-1661963652315-d5a9d26637dd?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1332" alt="China">
              <div class="overlay"><h4>CHINA</h4></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="destinasi-card">
              <img src="https://images.unsplash.com/photo-1527668752968-14dc70a27c95?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1170" alt="Swiss">
              <div class="overlay"><h4>SWISS</h4></div>
            </div>
          </div>
        </div>
        <div class="mt-5">
      <a href="pemesanan.php" target="_blank" class="btn btn-primary btn-lg px-4 py-2 shadow">
        Pesan Tiket Sekarang
      </a>
    </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-4 text-center text-body-secondary small">
      © <span id="year"></span> Vachridytia Permana
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      document.getElementById("year").textContent = new Date().getFullYear();
    </script>
  </body>
</html>
