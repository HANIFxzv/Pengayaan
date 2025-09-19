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
       <a href="{{ url('/profile') }}" class="mb-auto mt-3 ms-2"
        ><img
          width="50"
          height="50"
          src="https://img.icons8.com/sf-black/50/back.png"
          alt="back"
      /></a>
    <div class="hero-banner">
          <div class="hero-banner" data-aos="zoom-in" data-aos-duration="1200">
      <h1>Misi SMK Negeri 4 Tasikmalaya</h1>
    </div>
    </div>

    <!-- VISI MISI -->
    <div class="col-md-10 offset-md-1 my-5">
      <h4 class="fw-bold" data-aos="fade-up" data-aos-duration="1000">
        Visi :
      </h4>
      <p
        class="text-center fw-semibold"
        data-aos="zoom-in"
        data-aos-delay="200"
      >
        “TERWUJUDNYA LULUSAN YANG CERDAS, AKTIF, KOMPETITIF, ADAPTIF, DAN
        PRODUKTIF BERLANDASKAN IMAN DAN TAKWA (CAKAP BERIMTAK)”
      </p>

      <h4 class="fw-bold mt-4" data-aos="fade-up" data-aos-duration="1000">
        Misi :
      </h4>
      <ol>
        <li data-aos="fade-right" data-aos-delay="100">
          Menyiapkan sumber daya manusia yang cerdas dan kompeten baik hardskill
          maupun softskill.
        </li>
        <li data-aos="fade-right" data-aos-delay="200">
          Meningkatkan dan mengembangkan aktivitas serta kreativitas seluruh
          warga sekolah dalam berbagai kegiatan positif.
        </li>
        <li data-aos="fade-right" data-aos-delay="300">
          Mewujudkan manajemen pengelolaan yang efektif, efesien, transparan,
          akuntabel dan layanan prima.
        </li>
        <li data-aos="fade-right" data-aos-delay="400">
          Menumbuhkan dan mengembangkan potensi serta kemampuan sumber daya
          manusia yang berdaya saing tinggi melalui berbagai kegiatan akademik
          maupun non akademik.
        </li>
        <li data-aos="fade-right" data-aos-delay="500">
          Menyelenggarakan berbagai program kegiatan dalam upaya meningkatkan
          sumber daya manusia yang mampu menyesuaikan dengan perkembangan.
        </li>
        <li data-aos="fade-right" data-aos-delay="600">
          Mengembangkan sarana prasarana serta lingkungan sekolah yang
          menyenangkan sebagai wadah menumbuhkembangkan kreasi dan inovasi untuk
          menghasilkan produk teknologi tepat guna.
        </li>
        <li data-aos="fade-right" data-aos-delay="700">
          Membangun jiwa wirausaha yang handal melalui pembelajaran Teaching
          Factory (TEFA) dan Kelas Industri.
        </li>
        <li data-aos="fade-right" data-aos-delay="800">
          Menjalin dan mengembangkan kemitraan dengan Industri dan Dunia Kerja
          (IDUKA) serta lembaga lainnya yang relevan.
        </li>
        <li data-aos="fade-right" data-aos-delay="900">
          Menanamkan dan membudayakan sikap serta perilaku yang baik pada
          aktivitas di sekolah maupun dalam kehidupan sehari-hari.
        </li>
      </ol>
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
