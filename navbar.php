<!-- File: navbar.php -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #003d82;">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="https://mipsmsidorejo.my.id/media_library/images/fabf0a1a2397c9882a107462e4fda11d.jpeg" alt="Logo" height="40" class="me-2">
        <strong>MI PSM SIDOREJO</strong>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>" href="index.php?page=home">Home</a>
        </li>

        <!-- ==================== MENU DROPDOWN INFORMASI ==================== -->
        <li class="nav-item dropdown <?php echo in_array($page, ['berita', 'artikel', 'galeri', 'kegiatan', 'pengumuman']) ? 'active' : ''; ?>">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Informasi
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="index.php?page=berita">Berita</a></li>
                <li><a class="dropdown-item" href="index.php?page=artikel">Artikel</a></li>
                <li><a class="dropdown-item" href="index.php?page=galeri">Galeri</a></li>
                <li><a class="dropdown-item" href="index.php?page=kegiatan">Kegiatan</a></li>
                <li><a class="dropdown-item" href="index.php?page=pengumuman">Pengumuman</a></li>
            </ul>
        </li>
        <!-- ========================================================= -->

        <li class="nav-item">
            <a class="nav-link <?php echo ($page == 'tentang') ? 'active' : ''; ?>" href="index.php?page=tentang">Tentang</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="admin/login.php">Admin</a>
        </li>
      </ul>
    </div>
  </div>
</nav>