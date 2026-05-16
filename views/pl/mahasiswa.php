<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - E-Logbook</title>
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
            <header class="mb-5">
                <h3 class="fw-bold m-0">Monitoring Mahasiswa Magang</h3>
                <p class="text-muted">Daftar seluruh mahasiswa yang sedang menjalankan magang di instansi Anda.</p>
            </header>

            <div class="card p-4 border-0 shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Data Mahasiswa</h5>
                    <div class="input-group w-50">
                        <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari berdasarkan nama atau NIM...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>MAHASISWA</th>
                                <th>NIM</th>
                                <th>PROGRAM STUDI</th>
                                <th class="text-center">TOTAL APPROVED</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftarMahasiswa)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada mahasiswa magang yang di-plot ke Anda.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftarMahasiswa as $mhs): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($mhs['nama']) ?></strong></td>
                                    <td><?= htmlspecialchars($mhs['nim']) ?></td>
                                    <td><?= htmlspecialchars($mhs['prodi'] ?? 'Teknik Informatika') ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-icon-green text-success px-3 py-2 mb-1">
                                            <?= $mhs['total_approved'] ?> Approved
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="/WPPL-kelompok5-develop/pl/mahasiswa/detail?id=<?= $mhs['id_mhs'] ?>" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                                            Lihat Profil
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <nav class="mt-4">
                    <ul class="pagination pagination-sm justify-content-end m-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </main>
    </div>
</body>
</html>