<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Magang - E-Logbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style4.css">
</head>
<body class="bg-light">
    <div class="wrapper">
        <main class="content ms-0 w-100 p-0">
            <div class="container py-5 max-w-7xl">
                <header class="mb-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <button onclick="history.back()" class="btn btn-outline-secondary me-3 rounded-circle shadow-sm" style="width: 45px; height: 45px;">
                            <i class="fa fa-arrow-left"></i>
                        </button>
                        <div>
                            <h3 class="fw-bold m-0">Detail Laporan Kegiatan</h3>
                            <p class="text-muted m-0">Review laporan kegiatan harian mahasiswa</p>
                        </div>
                    </div>
                    
                    <?php if ($log['verif_pl'] == 'disetujui'): ?>
                        <span class="badge bg-success px-4 py-2 fs-6 rounded-pill shadow-sm">
                            <i class="fa fa-check-double me-1"></i> Terverifikasi
                        </span>
                    <?php elseif ($log['verif_pl'] == 'ditolak'): ?>
                        <span class="badge bg-danger px-4 py-2 fs-6 rounded-pill shadow-sm">
                            <i class="fa fa-times me-1"></i> Ditolak
                        </span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark px-4 py-2 fs-6 rounded-pill shadow-sm">
                            <i class="fa fa-hourglass-half me-1"></i> Pending
                        </span>
                    <?php endif; ?>
                </header>

                <div class="row g-4 align-items-start mb-5">
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm p-4">
                            <h5 class="fw-bold mb-4 border-bottom pb-2 text-primary"><i class="fa fa-file-alt me-2"></i> Informasi Kegiatan</h5>
                            <div class="mb-4">
                                <label class="text-muted small d-block mb-1">Mahasiswa</label>
                                <p class="fw-bold m-0 fs-6"><?= htmlspecialchars($log['nama_mhs']) ?> <span class="text-muted fw-normal">(<?= htmlspecialchars($log['nim']) ?>)</span></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-muted small d-block mb-1">Tanggal Kegiatan</label>
                                <p class="fw-bold m-0"><?= date('d F Y', strtotime($log['tanggal_kegiatan'])) ?></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-muted small d-block mb-1">Judul Aktivitas</label>
                                <p class="fw-bold fs-5 text-dark m-0"><?= htmlspecialchars($log['kegiatan']) ?></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-muted small d-block mb-1">Isi Laporan / Deskripsi</label>
                                <p class="text-secondary" style="white-space: pre-wrap; word-break: break-word; line-height: 1.7;"><?= htmlspecialchars($log['deskripsi'] ?? 'Tidak ada deskripsi rinci.') ?></p>
                            </div>
                            <div>
                                <label class="text-muted small d-block mb-2">Lampiran Bukti</label>
                                <?php if (!empty($log['foto_bukti'])): ?>
                                    <div class="text-center bg-light rounded border p-2">
                                        <img src="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" class="img-fluid rounded" alt="Bukti Kegiatan" style="max-height: 400px; object-fit: contain;">
                                        <div class="mt-3">
                                            <a href="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                                <i class="fa fa-external-link-alt me-2"></i> Buka Gambar Penuh
                                            </a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="p-4 bg-light rounded border text-center text-muted d-flex flex-column justify-content-center align-items-center" style="min-height: 150px;">
                                        <i class="fa fa-image fa-2x mb-2 opacity-50"></i>
                                        <span>Tidak ada lampiran bukti visual.</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="card border-0 shadow-sm p-4 bg-light mb-4">
                            <h5 class="fw-bold mb-4"><i class="fa fa-comment-dots me-2 text-secondary"></i> Hasil Evaluasi PL</h5>
                            
                            <div class="mb-4">
                                <label class="text-muted small d-block mb-2">Catatan Pembimbing Lapangan</label>
                                <div class="p-3 bg-white rounded border fst-italic text-secondary" style="min-height: 120px;">
                                    <?php 
                                        // Cek jika ada kolom catatan_pl di database. Jika belum ada, tampilkan pesan default.
                                        $catatan = $log['catatan_pl'] ?? '';
                                        if (empty($catatan)) {
                                            echo "<em>Tidak ada catatan tambahan yang diberikan oleh pembimbing.</em>";
                                        } else {
                                            echo '"' . nl2br(htmlspecialchars($catatan)) . '"';
                                        }
                                    ?>
                                </div>
                            </div>

                            <?php if ($log['verif_pl'] != 'pending'): ?>
                            <div class="alert alert-info border-0 shadow-sm small m-0 d-flex align-items-start">
                                <i class="fa fa-info-circle me-3 mt-1 fs-5"></i> 
                                <div>Laporan ini sudah <strong>divalidasi</strong> dan tidak dapat diubah kembali untuk menjaga integritas data.</div>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-warning border-0 shadow-sm small m-0 d-flex align-items-start">
                                <i class="fa fa-exclamation-triangle me-3 mt-1 fs-5"></i> 
                                <div>Laporan ini masih berstatus <strong>Pending</strong>. Silakan masuk ke menu Validasi untuk menyetujui atau menolak laporan ini.</div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>