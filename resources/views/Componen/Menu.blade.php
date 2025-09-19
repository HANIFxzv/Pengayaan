<?php
              $menu = [
                ["title" => "Beranda", "link" => url('/')],
                ["title" => "Profil Sekolah", "link" => url('/profile')],
                ["title" => "Ekstrakurikuler", "link" => url('/eskul')],
                ["title" => "Galeri", "link" => url('/galeri')],
                ["title" => "kontak", "link" => url('/kontak')],
              ];
              $current_page = basename($_SERVER['PHP_SELF']);
          ?>
          
          <ul class="navbar-nav">
            <?php foreach ($menu as $item): ?>
              <div class="nav-item">
                <?php if ($current_page == $item['link']): ?>
                  <a class="nav-link active" aria-current="page" href="<?= $item['link']; ?>">
                    <?= $item['title']; ?>
                </a>
            <?php else: ?>
                <a class="nav-link" href="<?= $item['link']; ?>">
                    <?= $item['title']; ?>
                </a>
            <?php endif; ?>
            </div>
    <?php endforeach; ?>