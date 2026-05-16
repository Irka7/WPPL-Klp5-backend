<?php
// Pastikan file ini ada di dalam folder views/mahasiswa/
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Sesuaikan path jika direktori file ini berbeda
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';

// Pastikan hanya mahasiswa yang bisa mengakses
requireRole('mahasiswa');

$pdo = getDB();
$user = currentUser();

// =========================================================
// 1. Ambil Data Mahasiswa yang Sedang Login
// =========================================================
// Asumsi: tabel mahasiswa memiliki kolom 'id_user' yang berelasi dengan tabel users
$stmtMhs = $pdo->prepare("SELECT id_mhs, nama FROM mahasiswa WHERE id_user = ?");
// Sesuaikan key session ID Anda (bisa $user['id'] atau $user['id_user'])
$stmtMhs->execute([$user['id'] ?? $user['id_user']]); 
$mhs = $stmtMhs->fetch();
$id_mhs = $mhs ? $mhs['id_mhs'] : 0;
$nama_mhs = $mhs ? htmlspecialchars($mhs['nama']) : 'Mahasiswa';

// =========================================================
// 2. Query Statistik Logbook
// =========================================================
// Total Input
$stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ?");
$stmtTotal->execute([$id_mhs]);
$totalInput = $stmtTotal->fetchColumn();

// Total Disetujui (Asumsi status bernilai 'disetujui' atau 'approved')
$stmtDisetujui = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ? AND (verif_pl = 'disetujui' AND verif_dp = 'disetujui')");
$stmtDisetujui->execute([$id_mhs]);
$totalDisetujui = $stmtDisetujui->fetchColumn();

// Total Menunggu (Berdasarkan query admin Anda: 'pending')
$stmtMenunggu = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ? AND (verif_pl = 'pending' OR verif_dp = 'pending')");
$stmtMenunggu->execute([$id_mhs]);
$totalMenunggu = $stmtMenunggu->fetchColumn();

// Total Revisi
$stmtRevisi = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ? AND (verif_pl = 'revisi' OR verif_dp = 'revisi')");
$stmtRevisi->execute([$id_mhs]);
$totalRevisi = $stmtRevisi->fetchColumn();

// =========================================================
// 3. Query Aktivitas Terbaru (5 Logbook Terakhir)
// =========================================================
// Ganti nama kolom 'kegiatan' dan 'tanggal' jika di database Anda namanya berbeda
$stmtAktivitas = $pdo->prepare("
    SELECT kegiatan, tanggal_kegiatan, verif_pl, verif_dp 
    FROM logbook 
    WHERE id_mhs = ? 
    ORDER BY tanggal_kegiatan DESC 
    LIMIT 5
");
$stmtAktivitas->execute([$id_mhs]);
$recentLogs = $stmtAktivitas->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa - E-Logbook</title>
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style2.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
      .content { position: relative; z-index: 1; }
      .content .row:last-child { overflow-x: clip; }
    </style>
</head>

<body>

<div class="wrapper animate__animated animate__fadeIn animate__faster">
    <nav class="sidebar animate__animated animate__fadeInLeft animate__faster">
        <div class="p-3">
            <h4 class="text-white">ELogbook <br><small style="font-size: 0.7em;">Magang PKL</small></h4>
        </div>
        <ul class="nav flex-column mt-4">
            <li class="nav-item"><a class="nav-link active" href="/WPPL-kelompok5-develop/mahasiswa/dashboard"><i class="bi bi-house-door-fill me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/logbook/create"><i class="bi bi-book me-2"></i> Form Input</a></li>
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/logbook"><i class="bi bi-clock-history me-2"></i> Riwayat Logbook</a></li>
            <li class="nav-item"><a class="nav-link" href="/mahasiswa/profil"><i class="bi bi-person me-2"></i> Profil</a></li>
        </ul>
        <div class="p-3 mt-auto">
            <a href="/WPPL-kelompok5-develop/logout" class="btn btn-danger w-100">Log Out</a>
        </div>
    </nav>

    <main class="content" text-center>
        <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeInDown">
            <div>
                <h2>Dashboard</h2>
                <p class="text-muted mb-0">Selamat datang kembali, <strong><?= $nama_mhs ?></strong></p>
            </div>
            <div class="bg-warning px-3 py-1 rounded fw-bold">Status : Aktif</div>
        </div>

        <div class="row g-3 mb-4 animate__animated animate__fadeInUp animate__delay-0_5s animate__faster">
            <div class="col-md-3">
                <div class="card stat-card d-flex flex-row align-items-end justify-content-between p-3">
                    <div>
                        <h6 class="text-muted">Total Input</h6>
                        <h3><?= $totalInput ?></h3>
                    </div>
                    <div class="icon-box bg-icon-blue"><i class="bi bi-book"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card d-flex flex-row align-items-end justify-content-between p-3">
                    <div>
                        <h6 class="text-muted">Disetujui</h6>
                        <h3><?= $totalDisetujui ?></h3>
                    </div>
                    <div class="icon-box bg-icon-green"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card d-flex flex-row align-items-end justify-content-between p-3">
                    <div>
                        <h6 class="text-muted">Menunggu</h6>
                        <h3><?= $totalMenunggu ?></h3>
                    </div>
                    <div class="icon-box bg-icon-yellow"><i class="bi bi-clock"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card d-flex flex-row align-items-end justify-content-between p-3">
                    <div>
                        <h6 class="text-muted">Revisi</h6>
                        <h3><?= $totalRevisi ?></h3>
                    </div>
                    <div class="icon-box bg-icon-red"><i class="bi bi-x-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="card p-4 mb-4 animate__animated animate__fadeInUp animate__delay-0_5s animate__faster">
            <h5>Progress Magang PKL</h5>
            <div class="progress my-3" style="height: 20px;">
                <div class="progress-bar" style="width: 75%"></div>
            </div>
            <div class="row text-center">
                <div class="col">
                    <h6>Hari 90 dari 120</h6><p class="text-muted mb-0">75.0% Selesai</p>
                </div>
                <div class="col">
                    <h6>15</h6><p class="text-muted mb-0">Hari Tersisa</p>
                </div>
                <div class="col">
                    <h6><?= $totalDisetujui ?></h6><p class="text-muted mb-0">Logs Disetujui</p>
                </div>
                <div class="col">
                    <h6>-</h6><p class="text-muted mb-0">Attendance Rate</p>
                </div>
            </div>
        </div>

        <div class="row animate__animated animate__fadeInUp animate__delay-0_5s animate__faster">
            
            <div class="col-md-8">
                <div class="card p-4 animate__animated animate__fadeInLeft animate__delay-0_5s animate__faster">
                    <h5>Aktivitas Terbaru</h5>
                    
                    <?php if (empty($recentLogs)): ?>
                        <p class="text-muted small mt-2">Belum ada aktivitas logbook yang diinputkan.</p>
                    <?php else: ?>
                        <?php foreach ($recentLogs as $log): ?>
                            <div class="aktivitas-item mt-3 pb-2 border-bottom">
                                <strong><?= htmlspecialchars($log['kegiatan']) ?></strong> - 
                                <?= date('d M Y', strtotime($log['tanggal_kegiatan'])) ?>
                                
                                <?php 
                                // Penentuan Badge Status
                                if ($log['verif_pl'] == 'disetujui' && $log['verif_dp'] == 'disetujui') {
                                    echo '<span class="badge bg-success ms-2">Disetujui</span>';
                                } elseif ($log['verif_pl'] == 'revisi' || $log['verif_dp'] == 'revisi') {
                                    echo '<span class="badge bg-danger ms-2">Revisi</span>';
                                } else {
                                    echo '<span class="badge bg-warning text-dark ms-2">Menunggu</span>';
                                }
                                ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 bg-warning animate__animated animate__fadeInRight animate__delay-0_5s animate__faster">
                    <h5><i class="bi bi-bell-fill"></i> Notifikasi</h5>
                    <?php if ($totalRevisi > 0): ?>
                        <div class="card p-2 mt-2">
                            <strong>Logbook Perlu Direvisi</strong> 
                            <span class="badge bg-danger rounded-5 mt-1">Anda memiliki <?= $totalRevisi ?> catatan revisi</span>
                        </div>
                    <?php else: ?>
                        <div class="card p-2 mt-2 text-muted">Belum ada notifikasi penting.</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</div>
</body>
</html>