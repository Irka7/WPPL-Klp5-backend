<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="icon">📋</div>
    E-Logbook
  </div>

  <nav>
    <div class="nav-group">
      <div class="nav-label">Menu</div>
      <a href="/WPPL-kelompok5-develop/" class="nav-item active">
        <span class="icon">⊞</span> Dashboard
      </a>
      <a href="/WPPL-kelompok5-develop/admin/plotting" class="nav-item">
        <span class="icon">⇄</span> Plotting
      </a>
      <a href="/WPPL-kelompok5-develop/admin/mahasiswa" class="nav-item">
        <span class="icon">👤</span> Mahasiswa
      </a>
      <a href="/WPPL-kelompok5-develop/admin/dosen" class="nav-item">
        <span class="icon">🎓</span> Dosen
      </a>
      <a href="/WPPL-kelompok5-develop/admin/pl" class="nav-item">
        <span class="icon">🏢</span> Pemb. Lapangan
      </a>
    </div>

    <div class="nav-group">
      <div class="nav-label">Laporan</div>
      <a href="/views/admin/logbook/index.php" class="nav-item">
        <span class="icon">📒</span> Logbook
      </a>
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="user-info">
      <div class="avatar"><?= strtoupper(substr($user['nama'] ?? 'A', 0, 1)) ?></div>
      <div class="user-meta">
        <div class="user-name"><?= htmlspecialchars($user['nama'] ?? 'Admin') ?></div>
        <div class="user-role">Administrator</div>
      </div>
    </div>
    <a href="/WPPL-kelompok5-develop/logout" class="btn-logout">
      <span>⎋</span> Keluar
    </a>
  </div>
</aside>