<?php
require_once 'app/helpers/auth.php';

// ==========================================
// FUNGSI UNTUK DASHBOARD ADMIN
// ==========================================
function dashboard() {
    requireRole('admin');
    $pdo = getDB();
    $user = currentUser();

    try {
        // 1. Hitung Statistik Kotak Atas
        $totalMhs    = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
        $totalDosen  = $pdo->query("SELECT COUNT(*) FROM dosen")->fetchColumn();
        $totalPL     = $pdo->query("SELECT COUNT(*) FROM pembimbing_lapangan")->fetchColumn();
        $totalLogbook = $pdo->query("SELECT COUNT(*) FROM logbook")->fetchColumn();

        // 2. Ambil Data Monitoring Global (Tabel Rekap)
        // PERBAIKAN: Menambahkan kolom teks ke dalam GROUP BY agar MySQL tidak error
        $queryMonitoring = "
            SELECT 
                m.id_mhs, m.nama AS nama_mhs, 
                d.nama AS nama_dosen, 
                pl.instansi AS nama_instansi,
                COUNT(l.id_logbook) AS total_logbook,
                SUM(CASE WHEN (l.verif_dp = 'disetujui' AND l.verif_pl = 'disetujui') THEN 1 ELSE 0 END) AS approved,
                SUM(CASE WHEN (l.verif_dp = 'pending' OR l.verif_pl = 'pending') THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN (l.verif_dp = 'ditolak' OR l.verif_pl = 'ditolak') THEN 1 ELSE 0 END) AS rejected
            FROM plotting p
            JOIN mahasiswa m ON p.id_mhs = m.id_mhs
            LEFT JOIN dosen d ON p.id_dosen = d.id_dosen
            LEFT JOIN pembimbing_lapangan pl ON p.pl_id = pl.pl_id
            LEFT JOIN logbook l ON m.id_mhs = l.id_mhs
            GROUP BY m.id_mhs, m.nama, d.nama, pl.instansi 
            ORDER BY m.nama ASC
            LIMIT 10
        ";
        $stmt = $pdo->query($queryMonitoring);
        $monitoringData = $stmt->fetchAll();

    } catch (PDOException $e) {
        // Jika ada error database, tampilkan error-nya alih-alih layar blank/500
        die("<h1>ERROR DATABASE:</h1><p>" . $e->getMessage() . "</p>");
    }

    // 3. Panggil View
    // Cek apakah filenya bernama dashboard.php atau dashboardadmin2.php
    $viewPath = __DIR__ . '/../../views/admin/dashboard.php';

    if (file_exists($viewPath)) {
        require_once $viewPath;
    } elseif (file_exists($altViewPath)) {
        require_once $altViewPath;
    } else {
        die("<h1>ERROR VIEW:</h1><p>File View dashboard tidak ditemukan di folder views/admin/</p>");
    }
}