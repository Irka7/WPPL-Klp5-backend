<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | E-Logbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style2.css">
</head>
<body>
<div class="wrapper">
    <div class="sidebar p-3" style="width: 250px; height: 100vh; position: fixed; background-color: #002855; color: white;">
        <div class="text-center mb-4 mt-3">
            <h4 class="fw-bold m-0">E-Logbook</h4>
            <small class="text-white-50">Monitoring PKL</small>
        </div>
        <div class="nav flex-column gap-2 mt-4">
            <a href="/WPPL-kelompok5-develop/admin/dashboard" class="nav-link active text-white" style="background-color: #ffc107; color: #000 !important; border-radius: 8px;">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>
            <a href="/WPPL-kelompok5-develop/admin/mahasiswa" class="nav-link text-white-50">
                <i class="bi bi-people me-2"></i> Mahasiswa
            </a>
            <a href="/WPPL-kelompok5-develop/admin/dosen" class="nav-link text-white-50">
                <i class="bi bi-person-badge me-2"></i> Dosen
            </a>
            <a href="/WPPL-kelompok5-develop/admin/pl" class="nav-link text-white-50">
                <i class="bi bi-building me-2"></i> PL / Instansi
            </a>
            <a href="/WPPL-kelompok5-develop/admin/plotting" class="nav-link text-white-50">
                <i class="bi bi-diagram-3 me-2"></i> Plotting
            </a>
            <a href="/WPPL-kelompok5-develop/admin/monitoring" class="nav-link text-white">
                <i class="bi bi-clipboard-data me-2"></i> Monitoring
            </a>
        </div>
        <div class="mt-auto pt-4 position-absolute bottom-0 w-100 start-0 p-3">
            <a href="/WPPL-kelompok5-develop/logout" class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </a>
        </div>
    </div>

    <div class="content" style="margin-left: 250px; padding: 30px;">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold mb-1">Dashboard Admin</h3>
                <small class="text-muted">Monitoring dan pengelolaan sistem E-Logbook</small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="fw-bold">Admin JTI</div>
                        <small class="text-muted"><?= htmlspecialchars($user['email'] ?? 'Administrator') ?></small>
                    </div>
                    <div class="profile-admin bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                        A
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
               <div class="card stat-card border-0 shadow-sm p-3 border-start border-primary border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Mahasiswa</small>
                        <h3 class="fw-bold m-0"><?= $totalMhs ?></h3>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary p-3 rounded">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-success border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Dosen</small>
                        <h3 class="fw-bold m-0"><?= $totalDosen ?></h3>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success p-3 rounded">
                        <i class="bi bi-person-badge-fill fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-warning border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total PL</small>
                        <h3 class="fw-bold m-0"><?= $totalPL ?></h3>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning p-3 rounded">
                        <i class="bi bi-building-fill fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-danger border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Logbook</small>
                        <h3 class="fw-bold m-0"><?= $totalLogbook ?></h3>
                    </div>
                    <div class="icon-box bg-danger bg-opacity-10 text-danger p-3 rounded">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-4">Quick Actions</h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="/WPPL-kelompok5-develop/admin/mahasiswa" class="text-decoration-none">
                        <div class="bg-light p-3 rounded text-center custom-hover">
                            <i class="bi bi-person-plus-fill fs-3 text-primary"></i>
                            <div class="mt-2 text-dark fw-medium">Kelola Mahasiswa</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="/WPPL-kelompok5-develop/admin/dosen" class="text-decoration-none">
                        <div class="bg-light p-3 rounded text-center custom-hover">
                            <i class="bi bi-person-workspace fs-3 text-success"></i>
                            <div class="mt-2 text-dark fw-medium">Kelola Dosen</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="/WPPL-kelompok5-develop/admin/pl" class="text-decoration-none">
                        <div class="bg-light p-3 rounded text-center custom-hover">
                            <i class="bi bi-building-add fs-3 text-warning"></i>
                            <div class="mt-2 text-dark fw-medium">Kelola PL</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="/WPPL-kelompok5-develop/admin/plotting" class="text-decoration-none">
                        <div class="bg-light p-3 rounded text-center custom-hover">
                            <i class="bi bi-diagram-3-fill fs-3 text-danger"></i>
                            <div class="mt-2 text-dark fw-medium">Input Plotting</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Monitoring Global</h5>
                    <small class="text-muted">Rekap aktivitas logbook seluruh mahasiswa</small>
                </div>
                <button class="btn btn-outline-primary shadow-sm">
                    <i class="bi bi-download me-2"></i> Export PDF
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Dosen Pembimbing</th>
                            <th>Instansi Magang</th>
                            <th class="text-center">Approved</th>
                            <th class="text-center">Pending</th>
                            <th class="text-center">Rejected</th>
                            <th class="text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($monitoringData)): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data plotting atau logbook.</td></tr>
                        <?php else: ?>
                            <?php foreach ($monitoringData as $index => $row): ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1 ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($row['nama_mhs']) ?></td>
                                <td><?= htmlspecialchars($row['nama_dosen'] ?? 'Belum di-plot') ?></td>
                                <td><?= htmlspecialchars($row['nama_instansi'] ?? 'Belum di-plot') ?></td>
                                <td class="text-center"><span class="badge bg-success bg-opacity-10 text-success border border-success px-2"><?= $row['approved'] ?? 0 ?></span></td>
                                <td class="text-center"><span class="badge bg-warning bg-opacity-10 text-dark border border-warning px-2"><?= $row['pending'] ?? 0 ?></span></td>
                                <td class="text-center"><span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2"><?= $row['rejected'] ?? 0 ?></span></td>
                                <td class="text-center fw-bold"><?= $row['total_logbook'] ?? 0 ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-hover { transition: 0.2s; }
    .custom-hover:hover { background-color: #f8f9fa !important; transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.05)!important; }
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>