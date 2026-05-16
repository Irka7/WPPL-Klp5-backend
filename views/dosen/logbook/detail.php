<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa - E-Logbook JTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style3.css">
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
                <a href="/WPPL-kelompok5-develop/dosen/logbook/validasi" class="nav-link mb-2"><i class="fa fa-check-double me-2"></i> Validasi Logbook</a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
            </div>
        </nav>

        <main class="content">
            <header class="mb-4 d-flex align-items-center">
                <a href="/WPPL-kelompok5-develop/dosen/logbook" class="btn btn-outline-secondary me-3 rounded-circle">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <h3 class="fw-bold m-0">Profil Mahasiswa</h3>
            </header>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card p-4 border-0 shadow-sm text-center h-100" style="animation-delay: 0.1s;">
                        <div class="position-relative mx-auto mb-3" style="width: 150px; height: 150px;">
                            <div class="bg-light rounded-circle h-100 w-100 d-flex align-items-center justify-content-center border">
                                <i class="fa fa-user fa-5x text-muted"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($mhs['nama']) ?></h4>
                        <p class="text-muted mb-3"><?= htmlspecialchars($mhs['nim']) ?></p>
                        <span class="badge bg-icon-blue text-primary px-3 py-2 rounded-pill mb-4">Teknik Informatika</span>
                        
                        <div class="text-start border-top pt-4">
                            <h6 class="fw-bold small text-uppercase text-muted mb-3">Kontak & Alamat</h6>
                            <p class="small mb-2"><i class="fa fa-envelope me-2 text-primary"></i> <?= htmlspecialchars($mhs['email']) ?></p>
                            <p class="small mb-2"><i class="fa fa-phone me-2 text-primary"></i> <?= htmlspecialchars($mhs['no_hp'] ?? '-') ?></p>
                            <p class="small"><i class="fa fa-map-marker-alt me-2 text-primary"></i> <?= htmlspecialchars($mhs['alamat'] ?? '-') ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="card stat-card border-start border-primary border-5 p-3">
                                <h6 class="text-muted small">Total Input</h6>
                                <h4 class="fw-bold m-0"><?= $stat['total'] ?></h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card stat-card border-start border-success border-5 p-3">
                                <h6 class="text-muted small">Approved</h6>
                                <h4 class="fw-bold m-0"><?= $stat['approved'] ?? 0 ?></h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card stat-card border-start border-warning border-5 p-3">
                                <h6 class="text-muted small">Pending</h6>
                                <h4 class="fw-bold m-0"><?= $stat['pending'] ?? 0 ?></h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card stat-card border-start border-danger border-5 p-3">
                                <h6 class="text-muted small">Rejected</h6>
                                <h4 class="fw-bold m-0"><?= $stat['rejected'] ?? 0 ?></h4>
                            </div>
                        </div>
                    </div>

                    <div class="card p-4 border-0 shadow-sm mb-4" style="animation-delay: 0.2s;">
                        <h5 class="fw-bold mb-4 border-bottom pb-2">Informasi Instansi & Pembimbing</h5>
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Instansi Magang</label>
                                <p class="fw-bold"><i class="fa fa-building me-2 text-primary"></i> <?= htmlspecialchars($mhs['instansi'] ?? 'Belum diatur') ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Dosen Pembimbing</label>
                                <p class="fw-bold"><i class="fa fa-chalkboard-teacher me-2 text-primary"></i> Anda</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Pembimbing Lapangan</label>
                                <p class="fw-bold"><i class="fa fa-user-tie me-2 text-primary"></i> <?= htmlspecialchars($mhs['nama_pl'] ?? 'Belum ada PL') ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="/WPPL-kelompok5-develop/dosen/logbook/riwayat?id=<?= $mhs['id_mhs'] ?>" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                            <i class="fa fa-tasks me-2"></i> Validasi Logbook Sekarang
                        </a>
                        <button class="btn btn-outline-primary px-4 py-2 rounded-pill">
                            <i class="fa fa-print me-2"></i> Cetak Ringkasan
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>