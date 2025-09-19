<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
      rel="stylesheet"
    />
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <title>Profil Sekolah</title>
    <style>
      * {
        font-family: "Poppins", sans-serif;
      }

      .navbar {
        backdrop-filter: blur(8px);
        background-color: rgba(1, 58, 99, 0.85) !important;
      }

      .navbar-brand,
      .nav-link {
        color: #fff !important;
        font-weight: 500;
      }

    .hero-banner {
  text-align: center;
  padding: 80px 20px;
}

.hero-banner h1 {
  font-size: 3rem;
  font-weight: 800;
  background: linear-gradient(90deg, #1e3c72, #2a5298); /* gradasi biru */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  text-fill-color: transparent;
  letter-spacing: 2px;
  animation: fadeIn 1.2s ease-in-out;
}

/* Animasi fade-in */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
      .section-title {
        color: #013a63;
        font-weight: 600;
        border-bottom: 3px solid #013a63;
        display: inline-block;
        padding-bottom: 4px;
      }

      footer {
        background-color: #013a63;
      }
    </style>
  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top" data-aos="fade-down">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
          <img src="logo.png" width="45" height="50" class="me-2" /> SMKN
          4 Tasikmalaya
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#nav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        @include('Componen.Menu')
      </div>
    </nav>

    <!-- HERO BANNER -->
<div class="hero-banner">
  <h1>Profil SMK Negeri 4 Tasikmalaya</h1>
</div>

    <!-- CONTENT -->
    <div class="container">
      <div class="row">
        <div class="col-12 text-center mt-5" data-aos="fade-up">
          <h2 class="section-title">Sejarah Sekolah</h2>
        </div>
        <div
          class="col-md-10 offset-md-1 mt-3"
          data-aos="fade-up"
          data-aos-delay="200"
        >
          <p>
            Sejalan dengan Program Pemerintah dibidang pendidikan Menengah
            Kejuruan ...
          </p>
        </div>

        <div class="col-12 text-center mt-5" data-aos="fade-up">
          <h2 class="section-title">Visi & Misi</h2>
        </div>

        <div class="col-md-10 offset-md-1 mt-3" data-aos="fade-right">
          <h5>Visi:</h5>
          <p>
            "Dengan Berlandaskan Iman dan Taqwa Menghasilkan Tamatan yang
            Cerdas, Akhlak mulia, Kreatif, Aktif, Produktif (CAKAP)"
          </p>

          <h5>Misi:</h5>
          <ul>
            <li>Menyiapkan Sumber Daya Manusia ...</li>
            <li>Meningkatkan dan mengembangkan aktifitas ...</li>
            <li>Mewujudkan manajemen pengelolaan ...</li>
          </ul>
          <div class="judul text-center mt-3 mb-4" data-aos="zoom-in">
            <a
              class="btn text-white"
              style="background: #013a63"
              href="{{ url('/misi') }}"
              role="button"
              >Lihat lebih banyak</a
            >
          </div>
        </div>
      </div>
    </div>

    <!-- Identitas -->
    <div class="col-12 text-center mt-5" data-aos="fade-up">
      <h2 class="section-title">Identitas Sekolah</h2>
    </div>

    <div class="col-md-10 offset-md-1 mt-3" data-aos="fade-left">
      <h5>Nama:</h5>
      <p>SMKN 4 Tasikmalaya</p>
      <h5>NPSN:</h5>
      <p>20276063</p>
      <h5>Nomor Statistik Sekolah:</h5>
      <p>401327810004</p>
      <h5>Alamat:</h5>
      <p>Jl Depok RT 02 RW 05, Sukamenak, Purbarattu, Kota Tasikmalaya</p>
      <div class="judul text-center mt-3 mb-4" data-aos="zoom-in">
        <a
          class="btn text-white"
          style="background: #013a63"
          href="{{ url('/identitas') }}"
          role="button"
          >Lihat lebih banyak</a
        >
      </div>
    </div>

    <!-- Guru -->
    <div class="col-12 text-center mt-5" data-aos="fade-up">
      <h2 class="section-title">Pendidik dan Tenaga Kependidikan</h2>
    </div>
    <div class="container mt-4">
      <div class="row g-4">
        <div class="col-md-6" data-aos="flip-left">
          <div class="card border rounded p-3">
            <h5>Jumlah Guru PNS</h5>
            <p>Laki-laki : 7 orang</p>
            <p>Perempuan : 11 orang</p>
            <p class="fw-bold">Total : 18 orang</p>
          </div>
        </div>

        <div class="col-md-6" data-aos="flip-right">
          <div class="card border rounded p-3">
            <h5>Jumlah Guru Honorer</h5>
            <p>Laki-laki : 20 orang</p>
            <p>Perempuan : 10 orang</p>
            <p class="fw-bold">Total : 30 orang</p>
          </div>
        </div>
      </div>
    </div>

    <!-- FOOTER -->
    @include('Componen.Footer')

    <script src="./vendor/bs/bs.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 1000,
        once: true,
      });
    </script>
  </body>
</html>
