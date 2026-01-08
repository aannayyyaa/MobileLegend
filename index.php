<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mobile Legend: Bang Bang</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    footer div a {
      text-decoration: none;
    }

    .accordion-item:has(.accordion-collapse.show) .accordion-button {
      background-color: #dc3545 !important;
      color: white !important;
    }

    /* Saat ditutup kembali */
    .accordion-button {
      background-color: white;
      color: black;
    }
  </style>
</head>

<body>
  <!-- nav begin -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">Mobile Legend: Bang Bang</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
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
            <a class="nav-link" href="#about-me">About Me</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php" target="_blank">Login</a>
          </li>
          <li class="nav-item">
            <button id="btn-light" class="btn btn-danger me-2" type="button" title="Light theme">
              <i class="bi bi-sun-fill"></i>
            </button>
          </li>
          <li class="nav-item">
            <button id="btn-dark" class="btn btn-dark" type="button" title="Dark theme">
              <i class="bi bi-moon-fill text-white"></i>
            </button>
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
        <img src="foto/login.jpeg" alt="login" class="img-fluid" width="300" />
        <div>
          <h1 class="fw-bold display-4">About Mobile Legend:Bang Bang</h1>
          <h4 class="lead display-6">
            Pertarungan MOBA 5v5 yang cepat dan seru, langsung di genggamanmu
          </h4>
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
      <h1 class="fw-bold display-4 pb-3 text-center">Article</h1>

      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);

        while ($row = $hasil->fetch_assoc()) {
          ?>
          <div class="col">
            <div class="card h-100">
              <img src="foto/<?php echo $row['gambar']; ?>" class="card-img-top" alt="<?php echo $row['judul']; ?>">
              <div class="card-body">
                <h5 class="card-title"><?php echo $row['judul']; ?></h5>
                <p class="card-text"><?php echo $row['isi']; ?></p>
              </div>
              <div class="card-footer text-muted">
                <?php echo date("d M Y", strtotime($row['tanggal'])); ?>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>


  <!-- article end -->
  <!-- gallery begin -->
  <section id="gallery" class="text-center p-5 bg-danger-subtle mt-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">gallery</h1>
      <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="./foto/login.jpeg" class="d-block w-100" alt="Login" />
          </div>
          <div class="carousel-item">
            <img src="./foto/classic.jpg" class="d-block w-100" alt="Classic" />
          </div>
          <div class="carousel-item">
            <img src="./foto/mayhem.jpg" class="d-block w-100" alt="Mayhem" />
          </div>
          <div class="carousel-item">
            <img src="./foto/Brawl.jpg" class="d-block w-100" alt="Brawl" />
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
  <!-- Schedule begind -->
  <section id="schedule" class="pt-5 my-5">
    <header class="bg-pink text-center py-4">
      <h1 class="fw-bold">Schedule</h1>
    </header>

    <div class="container my-5">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <!-- Membaca -->
        <div class="col">
          <div class="card h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
              <i class="bi bi-book" style="font-size: 2.5rem; color: #dc3545;"></i>
              <h5 class="card-title mt-3 mb-2">Membaca</h5>
              <p class="card-text text-muted">Menambah wawasan setiap pagi sebelum beraktivitas.</p>
            </div>
          </div>
        </div>

        <!-- Menulis -->
        <div class="col">
          <div class="card h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
              <i class="bi bi-laptop" style="font-size: 2.5rem; color: #dc3545;"></i>
              <h5 class="card-title mt-3 mb-2">Menulis</h5>
              <p class="card-text text-muted">Mencatat setiap pengalaman harian di jurnal pribadi.</p>
            </div>
          </div>
        </div>

        <!-- Diskusi -->
        <div class="col">
          <div class="card h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
              <i class="bi bi-people" style="font-size: 2.5rem; color: #dc3545;"></i>
              <h5 class="card-title mt-3 mb-2">Diskusi</h5>
              <p class="card-text text-muted">Bertukar ide dengan teman dalam kelompok belajar.</p>
            </div>
          </div>
        </div>

        <!-- Olahraga -->
        <div class="col">
          <div class="card h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
              <i class="bi bi-bicycle" style="font-size: 2.5rem; color: #dc3545;"></i>
              <h5 class="card-title mt-3 mb-2">Olahraga</h5>
              <p class="card-text text-muted">Menjaga kesehatan dengan bersepeda sore hari.</p>
            </div>
          </div>
        </div>

      </div>

      <div class="row row-cols-1 row-cols-sm-2 justify-content-around mt-4">
        <!-- Movie -->
        <div class="col col-lg-3">
          <div class="card h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
              <i class="bi bi-film" style="font-size: 2.5rem; color: #dc3545;"></i>
              <h5 class="card-title mt-3 mb-2">Movie</h5>
              <p class="card-text text-muted">Menonton film yang bagus di bioskop.</p>
            </div>
          </div>
        </div>

        <!-- Belanja -->
        <div class="col col-lg-3">
          <div class="card h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
              <i class="bi bi-cart" style="font-size: 2.5rem; color: #dc3545;"></i>
              <h5 class="card-title mt-3 mb-2">Belanja</h5>
              <p class="card-text text-muted">Membeli kebutuhan bulanan di supermarket.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Schedule end -->
  <!-- About Me begind -->
  <section id="about-me" class="pt-5 bg-danger-subtle mt-5">
    <header class="bg-pink text-center py-4">
      <h1 class="fw-bold">About Me</h1>
    </header>

    <div class="container my-5 bg">
      <div class="accordion" id="accordionExample">

        <!-- Item 1 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
              aria-expanded="true" aria-controls="collapseOne">
              Universitas Dian Nuswantoro Semarang (2024 - Now)
            </button>
          </h2>

          <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <strong>This is the first item’s accordion body.</strong> …
            </div>
          </div>
        </div>

        <!-- Item 2 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              SMA Islam Sultan Agung 1 Semarang (2021-2024)
            </button>
          </h2>

          <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <strong>This is the second item’s accordion body.</strong> …
            </div>
          </div>
        </div>

        <!-- Item 3 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              SMP Nasima Semarang (2018-2021)
            </button>
          </h2>

          <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <strong>This is the third item’s accordion body.</strong> …
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- About Me end -->
    <!-- footer begin -->

    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/prabowo/">
          <i class="p-2 text-dark bi bi-instagram"></i>
        </a>
        <a href="https://x.com/prabowo">
          <i class="p-2 text-dark bi bi-twitter"></i>
        </a>
        <a href="https://wa.me/+62123456754">
          <i class="p-2 text-dark bi bi-whatsapp"></i>
        </a>
      </div>
    </footer>
    <!-- footer end -->
    <!-- Tombol Back to Top -->
    <button id="backToTop" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none">
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">
      function tampilwaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();
        const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        console.log(tanggal_full);
        console.log(jam_full);

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }


      setInterval(tampilwaktu, 1000);

    </script>
    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }

      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    </script>
    <script>
      function setupThemeToggle() {
        const btnLight = document.getElementById("btn-light");
        const btnDark = document.getElementById("btn-dark");
        const THEME_KEY = "preferredTheme";

        function setTheme(theme) {
          document.documentElement.setAttribute("data-bs-theme", theme);
          try {
            localStorage.setItem(THEME_KEY, theme);
          } catch (e) { }
        }

        try {
          const stored = localStorage.getItem(THEME_KEY);
          if (stored) {
            setTheme(stored);
          } else {
            const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
            setTheme(prefersDark ? "dark" : "light");
          }
        } catch (e) {
          const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
          document.documentElement.setAttribute("data-bs-theme", prefersDark ? "dark" : "light");
        }

        btnLight?.addEventListener("click", () => setTheme("light"));
        btnDark?.addEventListener("click", () => setTheme("dark"));
      }

      setupThemeToggle();
    </script>
</body>

</html>