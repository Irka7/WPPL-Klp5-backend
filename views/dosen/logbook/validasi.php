<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Validasi Logbook - E-Logbook JTI</title>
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
            <header class="mb-5">
                <h3 class="fw-bold m-0">Antrean Validasi Logbook</h3>
                <p class="text-muted">Periksa dan berikan penilaian pada logbook yang baru masuk.</p>
            </header>

            <div class="card p-4 border-0 shadow-sm">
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
                            <?php if(empty($antreanValidasi)): ?>
                                <tr><td colspan="4" class="text-center py-4">Semua logbook telah divalidasi.</td></tr>
                            <?php else: ?>
                                <?php foreach($antreanValidasi as $log): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($log['nama_mhs']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($log['nim']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($log['kegiatan']) ?></td>
                                    <td><?= date('d M Y', strtotime($log['tanggal_kegiatan'])) ?></td>
                                    <td class="text-center">
                                        <a href="/WPPL-kelompok5-develop/dosen/logbook/nilai?id=<?= $log['id_logbook'] ?>" class="btn btn-warning btn-sm rounded-pill px-3 shadow-sm">
                                             Validasi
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