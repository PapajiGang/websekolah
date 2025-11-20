<div class="sidebar">
    <div class="sidebar-header">
        <div class="brand">
            <i class="bi bi-speedometer2"></i>
            <span>Admin Panel</span>
        </div>
        <button class="toggle-btn" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'dashboard') ? 'active' : ''; ?>" href="../index.php">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'berita') ? 'active' : ''; ?>" href="../berita/index.php">
                <i class="bi bi-newspaper"></i>
                <span>Kelola Berita</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'artikel') ? 'active' : ''; ?>" href="../artikel/index.php">
                <i class="bi bi-file-text"></i>
                <span>Kelola Artikel</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'galeri') ? 'active' : ''; ?>" href="../galeri/index.php">
                <i class="bi bi-images"></i>
                <span>Kelola Galeri</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'pengumuman') ? 'active' : ''; ?>" href="../pengumuman/index.php">
                <i class="bi bi-megaphone-fill"></i>
                <span>Kelola Pengumuman</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'kegiatan') ? 'active' : ''; ?>" href="../kegiatan/index.php">
                <i class="bi bi-calendar-event"></i>
                <span>Kelola Kegiatan</span>
            </a>
        </li>
    </ul>
</div>