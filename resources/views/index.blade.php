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
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <title>SMKN 4 Tasikmalaya</title>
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
     /* CSS */
/* CSS */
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
      .card {
        transition: transform 0.3s, box-shadow 0.3s;
      }
      .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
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
       @include('Componen.menu')
      </div>
    </nav>

    <!-- HERO -->
<div class="hero-banner">
  <h1>Beranda SMK Negeri 4 Tasikmalaya</h1>
</div>

    <div class="container">
  <!-- BERITA -->
  <div class="row">
    <div class="col-12 text-center mt-5 mb-4" data-aos="fade-down">
      <h2 class="section-title">Berita</h2>
    </div>

    <?php
    $berita = [
      [
        "judul" => "Pengumuman Kelulusan Siswa Tahun Ajaran 2024/2025",
        "tanggal" => "05-05-2025",
        "icon" => "https://img.icons8.com/doodle/96/graduation-scroll.png"
      ],
      [
        "judul" => "Pengumuman Kelulusan Siswa Tahun Ajaran 2023/2024",
        "tanggal" => "06-06-2024",
        "icon" => "https://img.icons8.com/clouds/100/graduation-cap.png"
      ],
      [
        "judul" => "Hasil Seleksi PPDB Tahap 2 Tahun 2025",
        "tanggal" => "08-07-2025",
        "icon" => "https://img.icons8.com/ios/100/todo-list.png"
      ]
    ];

    $delay = 100;
    foreach ($berita as $b) {
      echo '
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="'.$delay.'">
        <div class="card">
          <div class="d-flex justify-content-center mt-3">
            <img width="96" height="96" src="'.$b["icon"].'" />
          </div>
          <div class="card-body">
            <h5 class="card-title">'.$b["judul"].'</h5>
            <p class="text-muted">'.$b["tanggal"].'</p>
            <a href="#" class="btn text-white" style="background:#013a63">Lihat Detail</a>
          </div>
        </div>
      </div>';
      $delay += 100;
    }
    ?>
  </div>

  <!-- JURUSAN -->
  <div class="row mt-5">
    <div class="col-12 text-center mb-4" data-aos="fade-down">
      <h2 class="section-title">Kompetensi Keahlian</h2>
    </div>

    <?php
    $jurusan = [
      ["kode"=>"PPLG", "nama"=>"Pengembangan Perangkat Lunak & Gim", "warna"=>"#2e8b57"],
      ["kode"=>"TJKT", "nama"=>"Teknik Jaringan Komputer & Telekomunikasi", "warna"=>"#007bff"],
      ["kode"=>"TBSM", "nama"=>"Teknik Bisnis Sepeda Motor", "warna"=>"#dc3545"],
      ["kode"=>"DKV", "nama"=>"Desain Komunikasi Visual", "warna"=>"#ca7002"],
      ["kode"=>"TOI", "nama"=>"Teknik Otomasi Industri", "warna"=>"#727272"],
    ];

    $delay = 100;
    foreach ($jurusan as $j) {
      echo '
      <div class="col-md-'.($j["kode"]=="DKV" || $j["kode"]=="TOI" ? '6' : '4').' mb-3" data-aos="flip-left" data-aos-delay="'.$delay.'">
        <div class="p-3 text-center text-white rounded" style="background:'.$j["warna"].'">
          <h5 class="mb-1 fw-bold">'.$j["kode"].'</h5>
          <small>'.$j["nama"].'</small>
        </div>
      </div>';
      $delay += 100;
    }
    ?>
  </div>

  <!-- GALERI -->
  <div class="row">
    <div class="col-12 text-center mt-5 mb-4" data-aos="fade-down">
      <h2 class="section-title">Galeri</h2>
    </div>

    <?php
    $galeri = [
      "https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/backup/lab_komputer1.jpg",
      "https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/backup/ruangkelas1.jpg",
      "https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/backup/lapang1.jpg",
      "https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/backup/rps2.jpg"
    ];

    $delay = 100;
    foreach ($galeri as $g) {
      echo '
      <div class="col-md-3" data-aos="zoom-in" data-aos-delay="'.$delay.'">
        <div class="card">
          <img src="'.$g.'" class="card-img-top"/>
        </div>
      </div>';
      $delay += 100;
    }
    ?>
  </div>
</div>


    <!-- FOOTER -->
    @include('Componen.Footer')

    <script src="./vendor/bs/bs.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>
  </body>
</html>
