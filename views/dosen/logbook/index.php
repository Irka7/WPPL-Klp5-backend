<!-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Logbook - E-Logbook JTI</title>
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
                <a href="/WPPL-kelompok5-develop/dosen/logbook" class="nav-link active mb-2"><i class="fa fa-check-double me-2"></i> Validasi Logbook</a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
            </div>
        </nav>

        <main class="content">
            <header class="mb-5">
                <h3 class="fw-bold m-0">Antrean Validasi & Mahasiswa</h3>
                <p class="text-muted">Kelola mahasiswa bimbingan dan berikan penilaian logbook langsung dari sini.</p>
            </header>

            <div class="card p-4 border-0 shadow-sm mb-5">
                <h5 class="fw-bold mb-3"><i class="fa fa-clock text-warning me-2"></i> Menunggu Validasi</h5>
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>MAHASISWA</th>
                                <th>JUDUL LOGBOOK</th>
                                <th>TANGGAL UPLOAD</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>Andi Wijaya</strong><br>
                                    <small class="text-muted">E41220001</small>
                                </td>
                                <td>Implementasi API Login & Register</td>
                                <td>13 Mei 2026</td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalValidasi_1">
                                         Validasi
                                    </button>
                                    <button class="btn btn-info btn-sm rounded-pill px-3 shadow-sm text-white" data-bs-toggle="modal" data-bs-target="#modalDetail_1">
                                         Profil
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </main>
    </div>

    <div class="modal fade" id="modalDetail_1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold">Profil Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-4 text-center border-end">
                            <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center border" style="width: 120px; height: 120px;">
                                <i class="fa fa-user fa-4x text-muted"></i>
                            </div>
                            <h5 class="fw-bold mb-1">Andi Wijaya</h5>
                            <p class="text-muted mb-2">E41220001</p>
                            <span class="badge bg-primary px-3 py-2 rounded-pill">Teknik Informatika</span>
                        </div>
                        <div class="col-md-8 ps-4">
                            <h6 class="fw-bold small text-uppercase text-muted mb-3">Informasi Magang</h6>
                            <p class="small mb-2"><strong>Instansi:</strong> PT. Telkom Indonesia - Jember</p>
                            <p class="small mb-2"><strong>Pembimbing Lapangan:</strong> Pak Eko Prasetyo</p>
                            
                            <h6 class="fw-bold small text-uppercase text-muted mt-4 mb-3">Statistik Logbook</h6>
                            <div class="row text-center g-2">
                                <div class="col-4"><div class="border rounded p-2"><h5 class="text-success fw-bold m-0">38</h5><small>Disetujui</small></div></div>
                                <div class="col-4"><div class="border rounded p-2"><h5 class="text-warning fw-bold m-0">5</h5><small>Pending</small></div></div>
                                <div class="col-4"><div class="border rounded p-2"><h5 class="text-danger fw-bold m-0">2</h5><small>Revisi</small></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalValidasi_1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold"><i class="fa fa-check-double me-2"></i> Penilaian Logbook</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <div class="card p-4 border-0 shadow-sm h-100">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div>
                                        <h4 class="fw-bold">Implementasi API Login & Register</h4>
                                        <p class="text-muted small"><i class="fa fa-calendar me-2"></i> Diunggah pada: 13 Mei 2026</p>
                                    </div>
                                    <div class="text-end">
                                        <h6 class="fw-bold m-0">Andi Wijaya</h6>
                                        <small class="text-muted">E41220001</small>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <h6 class="fw-bold border-bottom pb-2">Deskripsi Pekerjaan:</h6>
                                    <p class="text-secondary" style="line-height: 1.8;">
                                        Hari ini saya melakukan riset mengenai API Midtrans dan mencoba melakukan integrasi pada modul checkout...
                                    </p>
                                </div>
                                <div>
                                    <h6 class="fw-bold border-bottom pb-2">Lampiran Bukti:</h6>
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <div class="text-center">
                                            <i class="fa fa-file-image fa-3x text-muted mb-2"></i>
                                            <p class="text-muted small m-0">Klik untuk melihat gambar</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card p-4 border-0 shadow-sm h-100 border-start border-warning border-5">
                                <h5 class="fw-bold mb-3"><i class="fa fa-edit me-2 text-warning"></i> Berikan Feedback</h5>
                                
                                <form action="/WPPL-kelompok5-develop/dosen/logbook/verify" method="POST">
                                    <input type="hidden" name="id_logbook" value="1">
                                    
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold">Catatan / Alasan Revisi (Opsional)</label>
                                        <textarea name="feedback" class="form-control" rows="6" placeholder="Tulis catatan jika ada revisi, atau apresiasi..."></textarea>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" name="status" value="disetujui" class="btn btn-success py-2 rounded-pill fw-bold">
                                            <i class="fa fa-check-circle me-2"></i> Setujui Logbook
                                        </button>
                                        <button type="submit" name="status" value="ditolak" class="btn btn-danger py-2 rounded-pill fw-bold">
                                            <i class="fa fa-undo-alt me-2"></i> Kembalikan untuk Revisi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa - E-Logbook JTI</title>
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
                <a href="/WPPL-kelompok5-develop/dosen/logbook/validasi" class="nav-link mb-2"><i class="fa fa-check-double me-2"></i> Validasi Logbook</a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
            </div>
        </nav>

        <main class="content">
            <header class="mb-5">
                <h3 class="fw-bold m-0">Daftar Mahasiswa Bimbingan</h3>
                <p class="text-muted">Kelola dan pantau seluruh mahasiswa yang Anda bimbing.</p>
            </header>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card stat-card border-start border-primary border-5">
                        <div>
                            <h6 class="text-muted mb-1">Total Mahasiswa</h6>
                            <h3 class="fw-bold m-0"><?= $totalMahasiswa ?></h3>
                        </div>
                        <div class="icon-box bg-icon-blue"><i class="fa fa-users"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card border-start border-success border-5"> 
                        <div>
                            <h6 class="text-muted mb-1">Mahasiswa Aktif</h6>
                            <h3 class="fw-bold m-0"><?= $mahasiswaAktif ?></h3>
                        </div>
                        <div class="icon-box bg-icon-green"><i class="fa fa-user-check"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card border-start border-danger border-5"> 
                        <div>
                            <h6 class="text-muted mb-1">Perlu Perhatian</h6>
                            <h3 class="fw-bold m-0"><?= $perluPerhatian ?></h3>
                        </div>
                        <div class="icon-box bg-icon-red"><i class="fa fa-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>

            <div class="card p-4 border-0 shadow-sm mb-4">
                <h5 class="fw-bold mb-4">Data Mahasiswa</h5>
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>MAHASISWA</th>
                                <th>NIM</th>
                                <th>PERUSAHAAN</th>
                                <th>AKTIVITAS TERAKHIR</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($daftarMahasiswa)): ?>
                                <tr><td colspan="5" class="text-center py-3">Belum ada mahasiswa bimbingan.</td></tr>
                            <?php else: ?>
                                <?php foreach($daftarMahasiswa as $mhs): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($mhs['nama']) ?></strong></td>
                                    <td><?= htmlspecialchars($mhs['nim']) ?></td>
                                    <td><?= htmlspecialchars($mhs['instansi'] ?? 'Belum diatur') ?></td>
                                    <td><?= $mhs['aktivitas_terakhir'] ? date('d M Y', strtotime($mhs['aktivitas_terakhir'])) : 'Belum ada logbook' ?></td>
                                    <td class="text-center">
                                        <a href="/WPPL-kelompok5-develop/dosen/logbook/detail?id=<?= $mhs['id_mhs'] ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                                            Lihat Detail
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