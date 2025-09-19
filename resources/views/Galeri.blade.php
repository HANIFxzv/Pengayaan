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

      /* HERO */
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

      @keyframes fadeUp {
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* GALERI ANIMASI */
      .card img {
        border-radius: 10px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        opacity: 0;
        animation: fadeIn 1.5s ease forwards;
      }

      .col-md-4:nth-child(1) img {
        animation-delay: 0.3s;
      }
      .col-md-4:nth-child(2) img {
        animation-delay: 0.6s;
      }
      .col-md-4:nth-child(3) img {
        animation-delay: 0.9s;
      }

      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: scale(0.95);
        }
        to {
          opacity: 1;
          transform: scale(1);
        }
      }

      .card img:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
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
  <h1>Galeri SMK Negeri 4 Tasikmalaya</h1>
</div>

    <!-- GALERI -->
    <div class="container my-5">
  <div class="row g-4">
    @php
$images = [
  "https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/12/main.jpg",
  "https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/11/tp1.jpg",
  "https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/3/main.jpg"
];
@endphp

@foreach ($images as $img)
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="d-flex justify-content-center mt-2">
        <img width="330" height="200" src="{{ $img }}" />
      </div>
    </div>
  </div>
@endforeach

  </div>
</div>

    <!-- FOOTER -->
    @include('Componen.Footer')

    <script src="./vendor/bs/bs.bundle.min.js"></script>
  </body>
</html>
