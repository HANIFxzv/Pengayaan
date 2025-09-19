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
     <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- AOS Animation CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css"
      rel="stylesheet"
    />
    <title>Estrakulikuler Sekolah</title>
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

      @keyframes fadeInDown {
        from {
          opacity: 0;
          transform: translateY(-40px);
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
      .icon-wrapper {
        width: 50px;
        height: 50px;
        background-color: #c4c4c6; /* abu-abu soft */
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
    <div class="hero-banner">
      <div class="hero-banner">
        <h1>Kontak SMK Negeri 4 Tasikmalaya</h1>
      </div>
    </div>

    <!-- Kontak -->
    <div class="container mt-4">
      <div class="row g-4">
        <div class="col-md-6">
          <div
            class="card border-0 shadow-sm rounded-3 p-3 d-flex flex-row align-items-center"
          >
            <div
              class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3"
            >
              <img
                width="32"
                height="32"
                src="https://img.icons8.com/color/48/apple-phone.png"
                alt="phone"
              />
            </div>
            <div>
              <h6 class="mb-1 fw-bold">(0265) 334889</h6>
              <p class="mb-0 text-muted">Telepon</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div
            class="card border-0 shadow-sm rounded-3 p-3 d-flex flex-row align-items-center"
          >
            <div
              class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3"
            >
              <img
                width="50"
                height="50"
                src="https://img.icons8.com/clouds/50/new-post.png"
                alt="new-post"
              />
            </div>
            <div>
              <h6 class="mb-1 fw-bold">info@smkn4-tsm.sch.id</h6>
              <p class="mb-0 text-muted">Email</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 mx-auto">
          <div
            class="card border-0 shadow-sm rounded-3 p-3 d-flex flex-row align-items-center"
          >
            <div
              class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3"
            >
              <img
                width="45"
                height="45"
                src="https://img.icons8.com/ios/50/marker--v1.png"
                alt="marker--v1"
              />
            </div>
            <div>
              <h6 class="mb-1 fw-bold">
                Jl. Depok, Sukamenak, Kec. Purbaratu, Kab. Tasikmalaya<br />Jawa
                Barat 46196
              </h6>
              <p class="mb-0 text-muted">Alamat</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- FOOTER -->
    @include('Componen.Footer')

    <!-- Bootstrap JS -->
    <script src="./vendor/bs/bs.bundle.min.js"></script>
    <!-- AOS Animation JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>
  </body>
</html>
