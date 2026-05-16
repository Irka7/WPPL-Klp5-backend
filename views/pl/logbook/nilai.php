<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penilaian Logbook - E-Logbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style4.css">
</head>
<body class="bg-light">
    <div class="wrapper">
        <main class="content ms-0 w-100 p-0">
            <div class="container py-5 max-w-7xl">
                <header class="mb-4 d-flex align-items-center">
                    <button onclick="history.back()" class="btn btn-outline-secondary me-3 rounded-circle shadow-sm" style="width: 45px; height: 45px;">
                        <i class="fa fa-arrow-left"></i>
                    </button>
                    <div>
                        <h3 class="fw-bold m-0">Form Validasi Logbook</h3>
                        <p class="text-muted m-0">Mahasiswa: <strong><?= htmlspecialchars($log['nama_mhs']) ?></strong> (<?= htmlspecialchars($log['nim']) ?>)</p>
                    </div>
                </header>

                <div class="row g-4 align-items-start mb-5">
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm p-4">
                            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fa fa-file-alt me-2 text-primary"></i> Detail Laporan</h5>
                            <div class="mb-4">
                                <label class="text-muted small d-block">Judul Kegiatan</label>
                                <p class="fw-bold fs-5 text-dark m-0"><?= htmlspecialchars($log['kegiatan']) ?></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-muted small d-block">Tanggal Kegiatan</label>
                                <p class="m-0 fw-medium"><?= date('l, d F Y', strtotime($log['tanggal_kegiatan'])) ?></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-muted small d-block">Deskripsi Aktivitas</label>
                                <p class="text-secondary" style="line-height: 1.8; word-break: break-word; white-space: pre-wrap;"><?= htmlspecialchars($log['deskripsi'] ?? 'Tidak ada deskripsi.') ?></p>
                            </div>
                            <div>
                                <label class="text-muted small d-block mb-2">Foto/Bukti Dukung</label>
                                <?php if (!empty($log['foto_bukti'])): ?>
                                    <div class="text-center bg-light rounded border p-2">
                                        <img src="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" class="img-fluid rounded shadow-sm" alt="Bukti Kegiatan" style="max-height: 400px; object-fit: contain;">
                                        <div class="mt-3">
                                            <a href="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-4">Buka Gambar Penuh</a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="p-4 bg-light rounded border text-center text-muted">
                                        <i class="fa fa-image fa-2x mb-2 opacity-50"></i><br>
                                        Tidak ada foto bukti yang diunggah.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="card border-0 shadow-sm p-4 border-top border-warning border-5">
                            <h5 class="fw-bold mb-4"><i class="fa fa-edit me-2 text-warning"></i> Evaluasi Pembimbing</h5>
                            
                            <form action="/WPPL-kelompok5-develop/pl/logbook/verify" method="POST">
                                <input type="hidden" name="id_logbook" value="<?= $log['id_logbook'] ?>">

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Keputusan Validasi</label>
                                    <div class="d-flex gap-3">
                                        <input type="radio" class="btn-check" name="status" id="approve" value="disetujui" checked>
                                        <label class="btn btn-outline-success w-100 rounded-pill fw-bold" for="approve"><i class="fa fa-check me-1"></i> Setujui</label>

                                        <input type="radio" class="btn-check" name="status" id="reject" value="ditolak">
                                        <label class="btn btn-outline-danger w-100 rounded-pill fw-bold" for="reject"><i class="fa fa-times me-1"></i> Revisi</label>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Catatan / Feedback</label>
                                    <textarea name="catatan_pl" class="form-control bg-light" rows="5" placeholder="Tulis masukan untuk mahasiswa..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill shadow fw-bold">
                                    Simpan Validasi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>