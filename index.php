<?php
include "koneksi.php"; 
?>

<!DOCTYPE html>

<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>My Daily Journal</title>
    <link rel="icon" href="images\logo.png" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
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
              <a class="nav-link" href="#schedule">Jadwal Kuliah</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
            <li class="nav-item d-flex align-items-center ms-3">
              <button id="gelap" class="btn btn-dark btn-sm me-2">
                <i class="bi bi-moon-stars"></i>
              </button>
              <button id="terang" class="btn btn-danger btn-sm me-2">
                <i class="bi bi-brightness-high"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main>
      <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
        <div class="container">
          <div class="d-sm-flex flex-sm-row-reverse align-items-center">
            <img src="images\foto1.jpg" class="img-fluid ms-5" width="300" />
            <div>
              <h1 class="fw-bold display-4">
                Create Memories, Save Memories, Everyday
              </h1>
              <h4 class="lead display-6">
                Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
              </h4>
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
            <img src="images/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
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

      <section id="gallery" class="text-center p-5 bg-danger-subtle">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">Gallery</h1>
          <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img
                  src="images/carous1.jpg"
                  class="d-block w-100"
                  alt="FotoC1"
                  width="300"
                  height="390"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="images/carous2.jpg"
                  class="d-block w-100"
                  alt="FotoC2"
                  width="300"
                  height="390"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="images/carous3.jpg"
                  class="d-block w-100"
                  alt="FotoC3"
                  width="300"
                  height="390"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="images/carous4.jpg"
                  class="d-block w-100"
                  alt="FotoC4"
                  width="300"
                  height="390"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="images/carous5.jpg"
                  class="d-block w-100"
                  alt="FotoC5"
                  width="300"
                  height="390"
                />
              </div>
            </div>
            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#carouselExample"
              data-bs-slide="prev"
            >
              <span
                class="carousel-control-prev-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#carouselExample"
              data-bs-slide="next"
            >
              <span
                class="carousel-control-next-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </section>

      <section id="schedule" class="text-center p-5 bg-light">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">
            Jadwal Kuliah & Kegiatan Mahasiswa
          </h1>

          <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
            <div class="col">
              <div class="card card-schedule border-primary">
                <div class="card-header bg-primary text-white fw-semibold">
                  Senin
                </div>
                <div class="card-body">
                  <p class="mb-1 fw-semibold">09:30 - 12:00</p>
                  <p class="mb-1">Logika Informatika</p>
                  <p class="text-secondary">Ruang H.5.12</p>
                  <hr />
                  <p class="mb-1 fw-semibold">14:10 - 15:50</p>
                  <p class="mb-1">Basis Data</p>
                  <p class="text-secondary">Ruang H.5.10</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card card-schedule border-success">
                <div class="card-header bg-success text-white fw-semibold">
                  Selasa
                </div>
                <div class="card-body">
                  <p class="mb-1 fw-semibold">12:00 - 15:00</p>
                  <p class="mb-1">RPL</p>
                  <p class="text-secondary">Ruang H.5.10</p>
                  <hr />
                  <p class="mb-1 fw-semibold">15:00 - 18:00</p>
                  <p class="mb-1">Sistem Operasi</p>
                  <p class="text-secondary">Ruang H.3.2</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card card-schedule border-danger">
                <div class="card-header bg-danger text-white fw-semibold">
                  Rabu
                </div>
                <div class="card-body">
                  <p class="mb-1 fw-semibold">09:30 - 12:00</p>
                  <p class="mb-1">Kriptografi</p>
                  <p class="text-secondary">Ruang H.5.13</p>
                  <hr />
                  <p class="mb-1 fw-semibold">12:30 - 14:10</p>
                  <p class="mb-1">PBW</p>
                  <p class="text-secondary">Ruang D.2.J</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card card-schedule border-info">
                <div class="card-header bg-info text-white fw-semibold">
                  Kamis
                </div>
                <div class="card-body">
                  <p class="mb-1 fw-semibold">14:10 - 15:50</p>
                  <p class="mb-1">Basis Data</p>
                  <p class="text-secondary">Ruang D.2.K</p>
                  <hr />
                  <p class="mb-1 fw-semibold">-</p>
                  <p class="mb-1">-</p>
                  <p class="text-secondary">-</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card card-schedule border-warning">
                <div class="card-header bg-warning text-white fw-semibold">
                  Jumat
                </div>
                <div class="card-body">
                  <p class="mb-1 fw-semibold">09:30 - 12:00</p>
                  <p class="mb-1">Probabilitas dan Statistik</p>
                  <p class="text-secondary">Ruang H.3.2</p>
                  <hr />
                  <p class="mb-1 fw-semibold">12:30 - 15:00</p>
                  <p class="mb-1">Penambangan Data</p>
                  <p class="text-secondary">Ruang H.4.3</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card card-schedule border-secondary">
                <div class="card-header bg-secondary text-white fw-semibold">
                  Sabtu
                </div>
                <div class="card-body">
                  <p class="mb-1 fw-semibold">09:30 - 12:00</p>
                  <p class="mb-1">DNCC</p>
                  <p class="text-secondary">Online</p>
                  <hr />
                  <p class="mb-1 fw-semibold">-</p>
                  <p class="mb-1">-</p>
                  <p class="text-secondary">-</p>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card card-schedule border-dark">
                <div class="card-header bg-dark text-white fw-semibold">
                  Minggu
                </div>
                <div class="card-body">
                  <p class="mb-1 fw-semibold">-</p>
                  <p class="mb-1">Tidak ada kegiatan</p>
                  <p class="text-secondary">-</p>
                  <hr />
                  <p class="mb-1 fw-semibold">-</p>
                  <p class="mb-1">Tidak ada kegiatan</p>
                  <p class="text-secondary">-</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="profile" class="text-center p-5 bg-danger-subtle">
        <div class="container">
          <h1 class="fw-bold display-4 pb-4">Profil Mahasiswa</h1>
          <div class="row justify-content-center align-items-center">
            <div class="col-md-4 mb-4 mb-md-0">
              <img
                src="images/profile.JPG"
                alt="FotoProfile"
                class="rounded-circle img-fluid shadow"
                width="230"
                height="230"
              />
            </div>
            <div class="col-md-6 mb-4 mb-md-0">
              <div
                class="card card-profile shadow-lg border-0 text-center bg-white"
              >
                <div class="card-body pt-4 pb-4">
                  <h4 class="fw-bold text-center mt-3 mb-1">
                    Nabil Hibban Hardian
                  </h4>
                  <p class="text-center mb-4">Mahasiswa Teknik Informatika</p>
                  <table class="table table-borderless text-start w-50 mx-auto">
                    <tbody>
                      <tr>
                        <th scope="row" class="fw-semibold">NIM</th>
                        <td>: A11.2024.15947</td>
                      </tr>
                      <tr>
                        <th scope="row" class="fw-semibold">Program Studi</th>
                        <td>: Teknik Informatika</td>
                      </tr>
                      <tr>
                        <th scope="row" class="fw-semibold">Email</th>
                        <td>: placeholderxsx@mhs.dinus.ac.id</td>
                      </tr>
                      <tr>
                        <th scope="row" class="fw-semibold">No. HP</th>
                        <td>: +62 812 3456 7890</td>
                      </tr>
                      <tr>
                        <th scope="row" class="fw-semibold">Alamat</th>
                        <td>: Jl. Kintelan No. 54, Semarang</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/udinusofficial"
          ><i class="bi bi-instagram h2 p-2 text-dark"></i
        ></a>
        <a href="https://www.twitter.com/udinusofficial"
          ><i class="bi bi-twitter-x h2 p-2 text-dark"></i
        ></a>
        <a href="https://wa.me/+6281268577"
          ><i class="bi bi-whatsapp h2 p-2 text-dark"></i
        ></a>
      </div>
      <div>Nabil Hibban Hardian &copy; 2025</div>
    </footer>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      window.setTimeout("tampilWaktu()", 1000);

      function tampilWaktu() {
        var waktu = new Date();
        var bulan = waktu.getMonth() + 1;

        setTimeout("tampilWaktu()", 1000);
        document.getElementById("tanggal").innerHTML =
          waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML =
          waktu.getHours() +
          ":" +
          waktu.getMinutes() +
          ":" +
          waktu.getSeconds();
      }
    </script>
    <script>
      document.getElementById("gelap").onclick = () => {
        document.body.classList.add("bg-dark");

        const sections = ["hero", "gallery", "profile"];
        sections.forEach((id) => {
          const ganjil = document.getElementById(id);
          ganjil.classList.replace("bg-danger-subtle", "bg-secondary");
          ganjil.classList.add("text-white");
          ganjil.querySelectorAll(".card-profile").forEach((cardp) => {
            cardp.classList.remove("bg-white", "text-dark");
            cardp.classList.add("bg-dark", "text-white", "border-light");

            cardp.querySelectorAll("th, td, p, h4").forEach((e1) => {
              e1.classList.add("text-white");
            });

            cardp.querySelectorAll("table").forEach((tbl) => {
              tbl.classList.add("table-dark", "bg-transparent");
            });
          });
        });

        const a_sections = ["article", "schedule"];
        a_sections.forEach((id) => {
          const genap = document.getElementById(id);
          genap.classList.add("bg-dark", "text-white");
          genap.querySelectorAll(".card-article").forEach((carda) => {
            carda.classList.add("bg-secondary", "text-white");
          });
          genap.querySelectorAll(".card-schedule").forEach((cardj) => {
            cardj.classList.add("bg-dark-subtle", "text-secondary");
          });
        });

        const footer = document.querySelector("footer");
        footer.classList.add("text-white");
        footer
          .querySelectorAll("i")
          .forEach((icon) => icon.classList.replace("text-dark", "text-white"));
      };

      document.getElementById("terang").onclick = () => {
        document.body.classList.remove("bg-dark");

        const sections = ["hero", "gallery", "profile"];
        sections.forEach((id) => {
          const ganjil = document.getElementById(id);
          ganjil.classList.replace("bg-secondary", "bg-danger-subtle");
          ganjil.classList.remove("text-white");
          ganjil.querySelectorAll(".card-profile").forEach((cardp) => {
            cardp.classList.remove("bg-dark", "text-white", "border-light");
            cardp.classList.add("bg-white", "text-dark");

            cardp.querySelectorAll("th, td, p, h4").forEach((e1) => {
              e1.classList.remove("text-white");
            });

            cardp.querySelectorAll("table").forEach((tbl) => {
              tbl.classList.remove("table-dark", "bg-transparent");
            });
          });
        });

        const a_sections = ["article", "schedule"];
        a_sections.forEach((id) => {
          const genap = document.getElementById(id);
          genap.classList.remove("bg-dark", "text-white");
          genap.querySelectorAll(".card-article").forEach((carda) => {
            carda.classList.remove("bg-secondary", "text-white");
          });
          genap.querySelectorAll(".card-schedule").forEach((cardj) => {
            cardj.classList.remove("bg-dark-subtle", "text-secondary");
          });
        });

        const footer = document.querySelector("footer");
        footer.classList.remove("text-white");
        footer
          .querySelectorAll("i")
          .forEach((icon) => icon.classList.replace("text-white", "text-dark"));
      };
    </script>
  </body>
</html>
