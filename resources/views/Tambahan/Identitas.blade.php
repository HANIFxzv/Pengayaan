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
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"
      rel="stylesheet"
    />

    <title>Identitas Sekolah</title>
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
    <nav class="navbar navbar-expand-lg sticky-top">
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
     <a href="{{ url('/profile') }}" class="mb-auto mt-3 ms-2">
        <img
          width="50"
          height="50"
          src="https://img.icons8.com/sf-black/50/back.png"
          alt="back"
        />
      </a>
    <div class="hero-banner" data-aos="zoom-in" data-aos-duration="1200">
      <div class="hero-banner">
        <h1>Identitas SMK Negeri 4 Tasikmalaya</h1>
    </div>
    </div>

    <!-- IDENTITAS SEKOLAH -->
    <div class="container my-5">
      <div class="row">
        <div class="col-12 text-center mb-4">
          <h2
            class="section-title"
            data-aos="fade-down"
            data-aos-duration="1000"
          >
            Identitas Sekolah Menengah Kejuruan Negeri 4 Tasikmalaya
          </h2>
        </div>

        <div class="col-md-10 offset-md-1">
          <table
            class="table table-borderless"
            data-aos="fade-up"
            data-aos-duration="1200"
          >
            <tbody>
              <tr>
                <td width="220"><strong>a. Nama Sekolah</strong></td>
                <td>: SMK Negeri 4 Kota Tasikmalaya</td>
              </tr>
              <tr>
                <td><strong>b. NPSN</strong></td>
                <td>: 20276063</td>
              </tr>
              <tr>
                <td><strong>c. Nomor Statistik Sekolah</strong></td>
                <td>: 401327810004</td>
              </tr>
              <tr>
                <td><strong>d. Alamat</strong></td>
                <td>:</td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="100">
                <td>&nbsp;&nbsp;&nbsp;Jalan</td>
                <td>: Jl Depok RT 02 RW 05</td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="200">
                <td>&nbsp;&nbsp;&nbsp;Kelurahan</td>
                <td>: Sukamenak</td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="300">
                <td>&nbsp;&nbsp;&nbsp;Kecamatan</td>
                <td>: Purbaratu</td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="400">
                <td>&nbsp;&nbsp;&nbsp;Kota</td>
                <td>: Tasikmalaya</td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="500">
                <td>&nbsp;&nbsp;&nbsp;Provinsi</td>
                <td>: Jawa Barat</td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="600">
                <td>&nbsp;&nbsp;&nbsp;Telp / Fax</td>
                <td>: (0265) 7528981</td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="700">
                <td>&nbsp;&nbsp;&nbsp;Website</td>
                <td>
                  :
                  <a href="http://www.smkn4-tsm.sch.id">www.smkn4-tsm.sch.id</a>
                </td>
              </tr>
              <tr data-aos="fade-right" data-aos-delay="800">
                <td>&nbsp;&nbsp;&nbsp;E-mail</td>
                <td>: info@smkn4-tsm.sch.id</td>
              </tr>
              <!-- lanjut dengan data lainnya sama -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- FOOTER -->
    @include('Componen.Footer')

    <script src="./vendor/bs/bs.bundle.min.js"></script>
    <!-- AOS Script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
      AOS.init();
    </script>
  </body>
</html>
