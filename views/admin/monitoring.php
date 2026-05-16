<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Logbook | E-Logbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style2.css">
</head>
<body>

<div class="wrapper">
    <div class="sidebar p-3" style="width: 250px; height: 100vh; position: fixed; background-color: #002855; color: white;">
        <div class="text-center mb-4 mt-3">
            <h4 class="fw-bold m-0">E-Logbook</h4>
            <small class="text-white-50">Admin Dashboard</small>
        </div>
        <div class="nav flex-column gap-2 mt-4">
            <a href="/WPPL-kelompok5-develop/admin/dashboard" class="nav-link text-white-50"><i class="bi bi-grid me-2"></i> Dashboard</a>
            <a href="/WPPL-kelompok5-develop/admin/mahasiswa" class="nav-link text-white-50"><i class="bi bi-people me-2"></i> Mahasiswa</a>
            <a href="/WPPL-kelompok5-develop/admin/dosen" class="nav-link text-white-50"><i class="bi bi-person-badge me-2"></i> Dosen</a>
            <a href="/WPPL-kelompok5-develop/admin/pl" class="nav-link text-white-50"><i class="bi bi-building me-2"></i> PL / Instansi</a>
            <a href="/WPPL-kelompok5-develop/admin/plotting" class="nav-link text-white-50"><i class="bi bi-diagram-3 me-2"></i> Plotting</a>
            <a href="/WPPL-kelompok5-develop/admin/monitoring" class="nav-link active text-white" style="background-color: #ffc107; color: #000 !important; border-radius: 8px;"><i class="bi bi-clipboard-data me-2"></i> Monitoring</a>
        </div>
        <div class="mt-auto pt-4 position-absolute bottom-0 w-100 start-0 p-3">
            <a href="/WPPL-kelompok5-develop/logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
        </div>
    </div>

    <div class="content" style="margin-left: 250px; padding: 30px;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Monitoring Logbook</h3>
                <small class="text-muted">Monitoring aktivitas logbook mahasiswa PKL</small>
            </div>
            <button class="btn btn-warning shadow-sm" onclick="window.print()">
                <i class="bi bi-file-earmark-pdf me-2"></i> Export PDF
            </button>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cari Mahasiswa</label>
                    <input type="text" class="form-control bg-light" placeholder="Cari nama mahasiswa...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Dosen</label>
                    <select class="form-select bg-light">
                        <option>Semua Dosen</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Instansi</label>
                    <select class="form-select bg-light">
                        <option>Semua Instansi</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Rekapitulasi Logbook</h5>
                    <small class="text-muted">Data approval logbook mahasiswa</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Dosen</th>
                            <th>Instansi</th>
                            <th class="text-center">Approved</th>
                            <th class="text-center">Pending</th>
                            <th class="text-center">Rejected</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($monitoringData)): ?>
                            <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data logbook.</td></tr>
                        <?php else: ?>
                            <?php foreach ($monitoringData as $index => $row): ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1 ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($row['nama_mhs']) ?></td>
                                <td><?= htmlspecialchars($row['nama_dosen'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['nama_instansi'] ?? '-') ?></td>
                                <td class="text-center"><span class="badge bg-success bg-opacity-10 text-success border border-success px-2"><?= $row['approved'] ?? 0 ?></span></td>
                                <td class="text-center"><span class="badge bg-warning bg-opacity-10 text-dark border border-warning px-2"><?= $row['pending'] ?? 0 ?></span></td>
                                <td class="text-center"><span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2"><?= $row['rejected'] ?? 0 ?></span></td>
                                <td class="text-center fw-bold"><?= $row['total_logbook'] ?? 0 ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">Detail</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-4 mb-3">
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-primary border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Logbook</small>
                        <h3 class="fw-bold mt-2 mb-0"><?= $totalLogbook ?></h3>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary p-3 rounded"><i class="bi bi-journal-text fs-4"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-success border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Approved</small>
                        <h3 class="fw-bold mt-2 mb-0"><?= $approved ?></h3>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success p-3 rounded"><i class="bi bi-check-circle-fill fs-4"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-warning border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Pending</small>
                        <h3 class="fw-bold mt-2 mb-0"><?= $pending ?></h3>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning p-3 rounded"><i class="bi bi-clock-fill fs-4"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-danger border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Rejected</small>
                        <h3 class="fw-bold mt-2 mb-0"><?= $rejected ?></h3>
                    </div>
                    <div class="icon-box bg-danger bg-opacity-10 text-danger p-3 rounded"><i class="bi bi-x-circle-fill fs-4"></i></div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>