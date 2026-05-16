<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Profil Mahasiswa - E-Logbook</title>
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
                <a href="/WPPL-kelompok5-develop/pl/dashboard" class="nav-link mb-2">
                    <i class="fa fa-home me-2"></i> Dashboard
                </a>
                <a href="/WPPL-kelompok5-develop/pl/mahasiswa" class="nav-link active mb-2">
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
            <header class="mb-4 d-flex align-items-center">
                <a href="/WPPL-kelompok5-develop/pl/mahasiswa" class="btn btn-outline-secondary me-3 rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <div>
                    <h3 class="fw-bold m-0">Detail Profil Mahasiswa</h3>
                    <p class="text-muted m-0">Informasi akademik dan riwayat progres magang</p>
                </div>
            </header>

            <div class="row g-4 align-items-start mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 text-center">
                        <div class="mx-auto bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 32px; font-weight: bold;">
                            <?= strtoupper(substr($mhs['nama'], 0, 2)) ?>
                        </div>
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($mhs['nama']) ?></h4>
                        <p class="text-muted small mb-3"><?= htmlspecialchars($mhs['nim']) ?></p>
                        <hr>
                        <div class="text-start">
                            <div class="mb-3">
                                <label class="text-muted small d-block">Program Studi</label>
                                <span class="fw-semibold"><?= htmlspecialchars($mhs['prodi'] ?? 'Teknik Informatika') ?></span>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small d-block">Alamat Email</label>
                                <span class="fw-semibold"><?= htmlspecialchars($mhs['email']) ?></span>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small d-block">Dosen Pembimbing</label>
                                <span class="fw-semibold"><i class="fa fa-chalkboard-teacher me-2 text-primary"></i> <?= htmlspecialchars($mhs['nama_dosen'] ?? 'Belum diatur') ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0">Riwayat Logbook</h5>
                            <span class="badge bg-icon-blue text-primary px-3 py-2">Total: <?= $totalLogs ?> Laporan</span>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table align-middle table-hover">
                                <thead class="table-light text-muted small">
                                    <tr>
                                        <th>TGL</th>
                                        <th>KEGIATAN</th>
                                        <th>STATUS</th>
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody style="font-size: 14px;">
                                    <?php if (empty($logbooks)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat logbook dari mahasiswa ini.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($logbooks as $log): ?>
                                        <tr class="<?= $log['verif_pl'] == 'pending' ? 'table-warning-light' : '' ?>">
                                            <td><?= date('d/m', strtotime($log['tanggal_kegiatan'])) ?></td>
                                            <td>
                                                <strong class="<?= $log['verif_pl'] == 'pending' ? 'text-dark' : 'text-secondary' ?>">
                                                    <?= htmlspecialchars(substr($log['kegiatan'], 0, 40)) ?><?= strlen($log['kegiatan']) > 40 ? '...' : '' ?>
                                                </strong>
                                            </td>
                                            <td>
                                                <?php if ($log['verif_pl'] == 'pending'): ?>
                                                    <span class="badge bg-icon-yellow text-warning px-2 py-1">Pending</span>
                                                <?php elseif ($log['verif_pl'] == 'disetujui'): ?>
                                                    <span class="badge bg-icon-green text-success px-2 py-1">Approved</span>
                                                <?php else: ?>
                                                    <span class="badge bg-icon-red text-danger px-2 py-1">Rejected</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($log['verif_pl'] == 'pending'): ?>
                                                    <a href="/WPPL-kelompok5-develop/pl/logbook/nilai?id=<?= $log['id_logbook'] ?>" class="btn btn-warning btn-sm text-white px-3 rounded-pill fw-bold">Validasi</a>
                                                <?php else: ?>
                                                    <a href="/WPPL-kelompok5-develop/pl/logbook/detail?id=<?= $log['id_logbook'] ?>" class="btn btn-outline-primary btn-sm px-3 rounded-pill">Detail</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>