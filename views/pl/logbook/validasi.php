<?php 
// Hitung total antrean
$totalPending = count($antrean); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Logbook - E-Logbook</title>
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
                <a href="/WPPL-kelompok5-develop/pl/mahasiswa" class="nav-link mb-2">
                    <i class="fa fa-users me-2"></i> Daftar Mahasiswa
                </a>
                <a href="/WPPL-kelompok5-develop/pl/logbook/validasi" class="nav-link active mb-2">
                    <i class="fa fa-check-double me-2"></i> Validasi Logbook
                </a>
                <hr class="bg-white-50">
                <a href="/WPPL-kelompok5-develop/logout" class="nav-link text-danger">
                    <i class="fa fa-sign-out-alt me-2"></i> Keluar
                </a>
            </div>
        </nav>

        <main class="content">
            <header class="mb-5 d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold m-0">Validasi Logbook Harian</h3>
                    <p class="text-muted">Daftar laporan masuk dari seluruh mahasiswa magang yang perlu divalidasi.</p>
                </div>
                <div class="badge bg-danger px-4 py-2 rounded-pill shadow-sm">
                    <?= $totalPending ?> Laporan Menunggu
                </div>
            </header>

            <div class="card p-4 border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-muted small">
                            <tr>
                                <th>TANGGAL</th>
                                <th>NAMA MAHASISWA</th>
                                <th>JUDUL KEGIATAN</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($antrean)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fa fa-check-circle fa-3x text-success mb-3 opacity-50"></i><br>
                                        Semua laporan sudah divalidasi! Tidak ada antrean saat ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($antrean as $log): ?>
                                <tr>
                                    <td class="text-muted"><?= date('d M Y', strtotime($log['tanggal_kegiatan'])) ?></td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($log['nama_mhs']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($log['nim']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($log['kegiatan']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-icon-yellow text-warning px-3 py-2">Pending</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="/WPPL-kelompok5-develop/pl/logbook/nilai?id=<?= $log['id_logbook'] ?>" class="btn btn-warning btn-sm text-white px-4 rounded-pill shadow-sm fw-bold">
                                            Validasi
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-center">
                    <small class="text-muted">Menampilkan <?= $totalPending ?> antrean laporan yang belum divalidasi.</small>
                </div>
            </div>
        </main>
    </div>
</body>
</html>