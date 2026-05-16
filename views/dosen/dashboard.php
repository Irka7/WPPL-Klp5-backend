<?php
// Pastikan error ditampilkan jika ada masalah
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosbim - E-Logbook JTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style3.css">
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <div class="p-4 text-center">
                <h4 class="fw-bold">E-LOGBOOK</h4>
                <small class="text-white-50">Dosen Pembimbing</small>
            </div>
            <div class="px-3">
                <a href="/WPPL-kelompok5-develop/dosen/dashboard" class="nav-link active mb-2"><i class="fa fa-home me-2"></i> Dashboard</a>
                <a href="/WPPL-kelompok5-develop/dosen/logbook" class="nav-link mb-2"><i class="fa fa-users me-2"></i> Daftar Mahasiswa</a>
                <a href="/WPPL-kelompok5-develop/dosen/logbook/validasi" class="nav-link mb-2"><i class="fa fa-check-double me-2"></i> Validasi Logbook</a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
            </div>
        </nav>

        <main class="content">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h3 class="fw-bold m-0">Ringkasan Monitoring</h3>
                    <p class="text-muted">Pantau progres bimbingan Anda secara real-time.</p>
                </div>
                <div class="profile-admin"><?= strtoupper(substr($dosen['nama'], 0, 1)) ?></div>
            </header>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card stat-card border-start border-primary border-5" style="animation-delay: 0.1s;">
                        <div>
                            <h6 class="text-muted mb-1">Total Mahasiswa</h6>
                            <h3 class="fw-bold m-0"><?= $totalMhs ?></h3>
                        </div>
                        <div class="icon-box bg-icon-blue">
                            <i class="fa fa-user-graduate"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card border-start border-warning border-5" style="animation-delay: 0.2s;">
                        <div>
                            <h6 class="text-muted mb-1">Pending Review</h6>
                            <h3 class="fw-bold m-0"><?= $totalPending ?></h3>
                        </div>
                        <div class="icon-box bg-icon-yellow">
                            <i class="fa fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card p-4 border-0 shadow-sm mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0">Validasi Logbook Terkini</h5>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle table-hover">
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th>NIM</th>
                                        <th>NAMA MAHASISWA</th>
                                        <th>KEGIATAN</th>
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($antreanValidasi)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">Semua logbook sudah tervalidasi.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($antreanValidasi as $log): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($log['nim']) ?></td>
                                            <td><strong><?= htmlspecialchars($log['nama_mhs']) ?></strong></td>
                                            <td><small class="text-muted"><?= htmlspecialchars(substr($log['kegiatan'], 0, 35)) ?>...</small></td>
                                            <td class="text-center">
                                                <a href="/WPPL-kelompok5-develop/dosen/logbook/nilai?id=<?= $log['id_logbook'] ?>" class="btn btn-primary btn-sm rounded-pill px-3">Validasi</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card p-4 border-0 shadow-sm">
                        <h5 class="fw-bold mb-4">Riwayat Aktivitas</h5>
                        <div class="aktivitas-wrapper">
                            <?php if(empty($riwayatAktivitas)): ?>
                                <p class="text-muted small">Belum ada riwayat aktivitas.</p>
                            <?php else: ?>
                                <?php foreach($riwayatAktivitas as $akt): ?>
                                <div class="aktivitas-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <?php if($akt['verif_dp'] == 'disetujui'): ?>
                                            <h6 class="mb-1 fw-bold text-success">Approved Logbook</h6>
                                        <?php else: ?>
                                            <h6 class="mb-1 fw-bold text-danger">Rejected Logbook</h6>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mb-1 small"><?= htmlspecialchars($akt['nama_mhs']) ?> - "<?= htmlspecialchars(substr($akt['kegiatan'], 0, 20)) ?>..."</p>
                                    <small class="text-muted"><?= date('d M Y', strtotime($akt['created_at'])) ?></small>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>