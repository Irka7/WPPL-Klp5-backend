<?php
require_once 'app/helpers/auth.php';

function indexMonitoring() {
    requireRole('admin');
    $pdo = getDB();

    try {
        // 1. Hitung Statistik Kotak Bawah
        $totalLogbook = $pdo->query("SELECT COUNT(*) FROM logbook")->fetchColumn();
        $approved = $pdo->query("SELECT COUNT(*) FROM logbook WHERE verif_dp = 'disetujui' AND verif_pl = 'disetujui'")->fetchColumn();
        $pending = $pdo->query("SELECT COUNT(*) FROM logbook WHERE verif_dp = 'pending' OR verif_pl = 'pending'")->fetchColumn();
        $rejected = $pdo->query("SELECT COUNT(*) FROM logbook WHERE verif_dp = 'ditolak' OR verif_pl = 'ditolak'")->fetchColumn();

        // 2. Ambil Data Tabel Rekapitulasi (Mirip dengan dashboard, tapi tanpa LIMIT)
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
        ";
        $stmt = $pdo->query($queryMonitoring);
        $monitoringData = $stmt->fetchAll();

    } catch (PDOException $e) {
        die("<h1>ERROR DATABASE:</h1><p>" . $e->getMessage() . "</p>");
    }

    // Panggil View
    require_once __DIR__ . '/../../views/admin/monitoring.php';
}