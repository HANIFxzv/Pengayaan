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
          <img src="logo.png" width="45" height="50" class="me-2" />
          SMKN 4 Tasikmalaya
        </a>
        <button
          class="navbar-toggler"
          data-bs-toggle="collapse"
          data-bs-target="#nav"
          type="button"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
       @include('Componen.Menu')
      </div>
    </nav>


    <!-- HERO BANNER -->
  <div class="hero-banner">
  <h1>Estrakulikuler SMK Negeri 4 Tasikmalaya</h1>
</div>

    <div class="container">
          <div class="col-12 text-center mt-5 mb-4">
      <h2 class="section-title">Ekstrakurikuler</h2>
    </div>
  <div class="row">
    @foreach($data as $eskul)


   <div class="col-md-4">
          <div class="card">
            <div class="d-flex justify-content-center mt-2">
              <img
                width="330"
                height="200"
                src="{{ $eskul->gambar }}"
              />
            </div>
            <div class="card-body text-center">
              <a href="#" class="btn text-white" style="background: #575655"
                >{{ $eskul->nama_eskul }}</a
              >
            </div>
          </div>
    </div>
    @endforeach
  </div>
</div>


    <!-- FOOTER -->
    <footer
      class="text-white mt-5"
      style="background: #013a63"
      data-aos="fade-up"
    >
      <div class="container py-4">
        <div class="row g-3">
          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Alamat Sekolah</h6>
            <small
              >Jl. Depok, Sukamenak, Kec. Purbaratu, Kab. Tasikmalaya<br />Jawa
              Barat 46196</small
            >
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Lokasi</h6>
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2131636317513!2d108.25189907357232!3d-7.329939972086937!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1755587900137!5m2!1sid!2sid"
              width="100%"
              height="110"
              style="border: 0"
              loading="lazy"
            ></iframe>
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Info Kontak</h6>
            <small
              >Email: info@smkn4-tsm.sch.id<br />Telepon: (0265) XXXX</small
            >
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Media Sosial</h6>
            <ul class="navbar-nav flex-row gap-2">
              <li class="nav-item">
                <a
                  href="https://www.youtube.com/@smkn4tasikmalayamediaoffic704"
                  class="nav-link p-0"
                >
                  <img
                    width="48"
                    height="48"
                    src="https://img.icons8.com/color/48/youtube-play.png"
                    alt="youtube"
                  />
                </a>
              </li>
              <li class="nav-item">
                <a href="https://www.instagram.com/" class="nav-link p-0">
                  <img
                    width="50"
                    height="50"
                    src="https://img.icons8.com/fluency/50/instagram-new.png"
                    alt="instagram"
                  />
                </a>
              </li>
            </ul>
          </div>
        </div>

        <hr class="border-light my-3" />
        <div class="text-center small">
          &copy; 2025 SMKN 4 Tasikmalaya • All rights reserved
        </div>
      </div>
    </footer>

    <script src="./vendor/bs/bs.bundle.min.js"></script>
  </body>
</html>
