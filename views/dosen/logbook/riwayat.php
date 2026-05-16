<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Logbook - E-Logbook JTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style2.css">
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <div class="p-4 text-center">
                <h4 class="fw-bold text-white">E-LOGBOOK</h4>
                <small class="text-white-50">Dosen Pembimbing</small>
            </div>
            <div class="px-3">
                <a href="/WPPL-kelompok5-develop/dosen/dashboard" class="nav-link mb-2"><i class="fa fa-home me-2"></i> Dashboard</a>
                <a href="/WPPL-kelompok5-develop/dosen/logbook" class="nav-link active mb-2"><i class="fa fa-users me-2"></i> Daftar Mahasiswa</a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
            </div>
        </nav>

        <main class="content">
            <header class="mb-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="/WPPL-kelompok5-develop/dosen/logbook/detail?id=<?= $_GET['id'] ?>" class="btn btn-outline-secondary me-3 rounded-circle">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                    <div>
                        <h3 class="fw-bold m-0">Logbook Mahasiswa</h3>
                        <p class="text-muted m-0">Menampilkan semua progres dari <strong><?= htmlspecialchars($mhs['nama']) ?></strong></p>
                    </div>
                </div>
                <span class="badge bg-primary px-3 py-2">Total: <?= $totalLog ?> Logbook</span>
            </header>

            <div class="card p-4 border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>TANGGAL</th>
                                <th>JUDUL KEGIATAN</th>
                                <th>STATUS PL</th>
                                <th>STATUS DOSEN</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($logbooks)): ?>
                                <tr><td colspan="5" class="text-center py-4">Belum ada data logbook untuk mahasiswa ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($logbooks as $log): ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($log['tanggal_kegiatan'])) ?></td>
                                    <td><strong><?= htmlspecialchars(substr($log['kegiatan'], 0, 50)) ?>...</strong></td>
                                    <td>
                                        <?php if ($log['verif_pl'] == 'pending'): ?>
                                            <span class="badge bg-icon-yellow text-warning px-2 py-1">Pending</span>
                                        <?php elseif ($log['verif_pl'] == 'disetujui'): ?>
                                            <span class="badge bg-icon-green text-success px-2 py-1">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-icon-red text-danger px-2 py-1">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($log['verif_dp'] == 'pending'): ?>
                                            <span class="badge bg-icon-yellow text-warning px-2 py-1">Pending</span>
                                        <?php elseif ($log['verif_dp'] == 'disetujui'): ?>
                                            <span class="badge bg-icon-green text-success px-2 py-1">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-icon-red text-danger px-2 py-1">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="/WPPL-kelompok5-develop/dosen/logbook/nilai?id=<?= $log['id_logbook'] ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                                            <?= $log['verif_dp'] == 'pending' ? 'Validasi' : 'Detail' ?>
                                        </a>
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