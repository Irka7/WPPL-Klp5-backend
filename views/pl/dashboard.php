<?php
// Menghitung statistik sederhana dari array $logbooks untuk ditampilkan di kotak atas
$pendingCount = 0;
$approvedCount = 0;
$mhsCount = []; // Untuk menghitung jumlah mahasiswa unik

if (!empty($logbooks)) {
    foreach ($logbooks as $log) {
        if ($log['verif_pl'] == 'pending') $pendingCount++;
        if ($log['verif_pl'] == 'disetujui') $approvedCount++;
        // Menyimpan NIM sebagai key array untuk mendapatkan jumlah mahasiswa unik
        $mhsCount[$log['nim']] = true; 
    }
}
$totalMhs = count($mhsCount);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Supervisor - E-Logbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style4.css">
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <div class="p-4 text-center">
                <h4 class="fw-bold text-white">E-LOGBOOK</h4>
                <small class="text-white-50">Pembimbing Lapangan</small>
            </div>
            <div class="px-3">
                <a href="/WPPL-kelompok5-develop/pl/dashboard" class="nav-link active mb-2">
                    <i class="fa fa-home me-2"></i> Dashboard
                </a>
                <a href="/WPPL-kelompok5-develop/pl/mahasiswa" class="nav-link mb-2">
                    <i class="fa fa-users me-2"></i> Daftar Mahasiswa
                </a>
                <a href="/WPPL-kelompok5-develop/pl/logbook/validasi" class="nav-link mb-2">
                    <i class="fa fa-check-double me-2"></i> Validasi Logbook
                </a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger">
                    <i class="fa fa-sign-out-alt me-2"></i> Keluar
                </a>
            </div>
        </nav>

        <main class="content">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h3 class="fw-bold m-0">Halo, <?= htmlspecialchars($pl['nama'] ?? 'Supervisor') ?>!</h3>
                    <p class="text-muted">Pantau aktivitas harian mahasiswa magang di instansi Anda.</p>
                </div>
                <div class="profile-admin bg-warning text-dark fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-size: 1.2rem;">
                    <?= strtoupper(substr($pl['nama'] ?? 'P', 0, 1)) ?>
                </div>
            </header>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card stat-card border-start border-primary border-5 p-3 shadow-sm" style="animation-delay: 0.1s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Mahasiswa Magang</h6>
                                <h3 class="fw-bold m-0"><?= sprintf("%02d", $totalMhs) ?></h3>
                            </div>
                            <i class="fa fa-user-tie fa-2x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card border-start border-warning border-5 p-3 shadow-sm" style="animation-delay: 0.2s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Perlu Validasi</h6>
                                <h3 class="fw-bold m-0"><?= sprintf("%02d", $pendingCount) ?></h3>
                            </div>
                            <i class="fa fa-hourglass-half fa-2x text-warning opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card border-start border-success border-5 p-3 shadow-sm" style="animation-delay: 0.3s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Approved</h6>
                                <h3 class="fw-bold m-0"><?= sprintf("%02d", $approvedCount) ?></h3>
                            </div>
                            <i class="fa fa-check-double fa-2x text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Logbook Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>MAHASISWA</th>
                                <th>KEGIATAN</th>
                                <th>TANGGAL</th>
                                <th>BUKTI</th>
                                <th class="text-center">AKSI / STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logbooks)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada logbook mahasiswa.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logbooks as $log): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($log['nama_mhs']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($log['nim']) ?></small>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars(substr($log['kegiatan'], 0, 40)) ?><?= strlen($log['kegiatan']) > 40 ? '...' : '' ?></strong>
                                    </td>
                                    <td><?= date('d M Y', strtotime($log['tanggal_kegiatan'])) ?></td>
                                    <td>
                                        <?php if ($log['foto_bukti']): ?>
                                            <a href="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" target="_blank" class="text-primary text-decoration-none small"><i class="fa fa-image me-1"></i> Lihat</a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($log['verif_pl'] == 'pending'): ?>
                                            <div class="d-flex justify-content-center gap-2">
                                                <form action="/WPPL-kelompok5-develop/pl/logbook/verify" method="POST" class="m-0">
                                                    <input type="hidden" name="id_logbook" value="<?= $log['id_logbook'] ?>">
                                                    <input type="hidden" name="status" value="disetujui">
                                                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm"><i class="fa fa-check"></i></button>
                                                </form>
                                                <form action="/WPPL-kelompok5-develop/pl/logbook/verify" method="POST" class="m-0">
                                                    <input type="hidden" name="id_logbook" value="<?= $log['id_logbook'] ?>">
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm"><i class="fa fa-times"></i></button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <?php if ($log['verif_pl'] == 'disetujui'): ?>
                                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Disetujui</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">Ditolak</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>