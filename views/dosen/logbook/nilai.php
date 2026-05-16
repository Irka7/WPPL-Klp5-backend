<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Logbook - E-Logbook JTI</title>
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
                <a href="/WPPL-kelompok5-develop/dosen/logbook" class="nav-link mb-2"><i class="fa fa-users me-2"></i> Daftar Mahasiswa</a>
                <a href="/WPPL-kelompok5-develop/dosen/logbook/validasi" class="nav-link active mb-2"><i class="fa fa-check-double me-2"></i> Validasi Logbook</a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
            </div>
        </nav>

        <main class="content">
            <header class="mb-4 d-flex align-items-center">
                <button onclick="history.back()" class="btn btn-outline-secondary me-3 rounded-circle">
                    <i class="fa fa-arrow-left"></i>
                </button>
                <h3 class="fw-bold m-0">Form Penilaian Logbook</h3>
            </header>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card p-4 border-0 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <span class="badge <?= $log['verif_dp'] == 'disetujui' ? 'bg-icon-green text-success' : ($log['verif_dp'] == 'ditolak' ? 'bg-icon-red text-danger' : 'bg-icon-yellow text-warning') ?> px-3 py-2 mb-2">
                                    Status: <?= ucfirst($log['verif_dp']) ?>
                                </span>
                                <h4 class="fw-bold"><?= htmlspecialchars($log['kegiatan']) ?></h4>
                                <p class="text-muted small"><i class="fa fa-calendar me-2"></i> Diunggah pada: <?= date('d M Y', strtotime($log['tanggal_kegiatan'])) ?></p>
                            </div>
                            <div class="text-end">
                                <h6 class="fw-bold m-0"><?= htmlspecialchars($log['nama_mhs']) ?></h6>
                                <small class="text-muted"><?= htmlspecialchars($log['nim']) ?></small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold border-bottom pb-2">Deskripsi Pekerjaan:</h6>
                            <p class="text-secondary" style="line-height: 1.8;">
                                <?= nl2br(htmlspecialchars($log['deskripsi'] ?? 'Tidak ada deskripsi.')) ?>
                            </p>
                        </div>

                        <div>
                            <h6 class="fw-bold border-bottom pb-2">Lampiran Bukti:</h6>
                            <?php if (!empty($log['foto_bukti'])): ?>
                                <div class="rounded border bg-light text-center p-3">
                                    <img src="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" alt="Bukti Kegiatan" class="img-fluid rounded mb-2" style="max-height: 300px; object-fit: contain;">
                                    <br>
                                    <a href="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" target="_blank" class="btn btn-sm btn-primary mt-2"><i class="fa fa-external-link-alt me-2"></i>Lihat Gambar/PDF Penuh</a>
                                </div>
                            <?php else: ?>
                                <div class="rounded border bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                    <p class="text-muted m-0"><i class="fa fa-image me-2"></i> Tidak ada foto bukti yang diunggah.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card p-4 border-0 shadow-sm mb-4 border-start border-warning border-5">
                        <h5 class="fw-bold mb-3"><i class="fa fa-edit me-2 text-warning"></i> Berikan Keputusan</h5>
                        
                        <form action="/WPPL-kelompok5-develop/dosen/logbook/verify" method="POST">
                            <input type="hidden" name="id_logbook" value="<?= $log['id_logbook'] ?>">

                            <div class="mb-4">
                                <label class="form-label small fw-bold">Catatan / Alasan Revisi</label>
                                <textarea name="catatan" class="form-control" rows="6" placeholder="Tulis catatan di sini jika logbook perlu direvisi atau berikan apresiasi jika sudah bagus..."></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="status" value="disetujui" class="btn btn-success py-2 rounded-pill shadow-sm">
                                    <i class="fa fa-check-circle me-2"></i> Setujui Logbook
                                </button>
                                <button type="submit" name="status" value="ditolak" class="btn btn-danger py-2 rounded-pill shadow-sm">
                                    <i class="fa fa-undo-alt me-2"></i> Kembalikan untuk Revisi
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card p-3 border-0 shadow-sm bg-light">
                        <p class="small text-muted m-0">
                            <i class="fa fa-info-circle me-2 text-primary"></i> 
                            Logbook yang <strong>Disetujui</strong> akan masuk ke riwayat bimbingan. 
                            Logbook yang <strong>Direvisi</strong> akan dikembalikan ke dashboard mahasiswa untuk diperbaiki.
                        </p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>