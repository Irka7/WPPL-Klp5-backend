<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dosen | E-Logbook</title>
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
            <a href="/WPPL-kelompok5-develop/admin/dashboard" class="nav-link text-white-50">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>
            <a href="/WPPL-kelompok5-develop/admin/mahasiswa" class="nav-link text-white-50">
                <i class="bi bi-people me-2"></i> Mahasiswa
            </a>
            <a href="/WPPL-kelompok5-develop/admin/dosen" class="nav-link active text-white" style="background-color: #ffc107; color: #000 !important; border-radius: 8px;">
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

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Kelola Dosen</h3>
                <small class="text-muted">Manajemen data dosen pembimbing</small>
            </div>
            <button class="btn btn-warning shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahDosen">
                <i class="bi bi-plus-circle me-2"></i> Tambah Dosen
            </button>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari dosen...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama Dosen</th>
                            <th>Email</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($dosen)): ?>
                            <?php foreach ($dosen as $index => $d): ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1 ?></td>
                                <td class="font-monospace text-secondary"><?= htmlspecialchars($d['nip']) ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($d['nama']) ?></td>
                                <td><?= htmlspecialchars($d['email']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-2">Aktif</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary rounded-pill px-3 me-1 shadow-sm"
                                        onclick="openEditModal(this)"
                                        data-id="<?= $d['id_dosen'] ?>"
                                        data-nip="<?= htmlspecialchars($d['nip']) ?>"
                                        data-nama="<?= htmlspecialchars($d['nama']) ?>"
                                        data-email="<?= htmlspecialchars($d['email']) ?>">
                                        Edit
                                    </button>
                                    <a href="/WPPL-kelompok5-develop/admin/dosen/delete?id=<?= $d['id_dosen'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus dosen ini? Semua data plotting yang terhubung juga akan terpengaruh.');">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data dosen yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-4 g-4">
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-primary border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Dosen</small>
                        <h3 class="fw-bold m-0 mt-1"><?= count($dosen ?? []) ?></h3>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary p-3 rounded">
                        <i class="bi bi-person-badge-fill fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-success border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Dosen Aktif</small>
                        <h3 class="fw-bold m-0 mt-1"><?= count($dosen ?? []) ?></h3>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success p-3 rounded">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm p-3 border-start border-warning border-5 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Bimbingan</small>
                        <h3 class="fw-bold m-0 mt-1">-</h3>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning p-3 rounded">
                        <i class="bi bi-diagram-3-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modalTambahDosen" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/dosen/create" method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-person-plus-fill me-2 text-primary"></i> Tambah Dosen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">NIP</label>
                        <input type="text" name="nip" class="form-control bg-light" placeholder="Masukkan NIP" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Dosen</label>
                        <input type="text" name="nama" class="form-control bg-light" placeholder="Masukkan nama dosen" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" class="form-control bg-light" placeholder="Masukkan email aktif" required>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditDosen" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/dosen/edit" method="POST">
                <input type="hidden" name="id_dosen" id="edit_id">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit Dosen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">NIP</label>
                        <input type="text" name="nip" id="edit_nip" class="form-control bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Dosen</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control bg-light" required>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4 shadow-sm">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fungsi untuk melempar data dari tabel ke form Modal Edit
    function openEditModal(btn) {
        document.getElementById('edit_id').value = btn.getAttribute('data-id');
        document.getElementById('edit_nip').value = btn.getAttribute('data-nip');
        document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
        document.getElementById('edit_email').value = btn.getAttribute('data-email');
        
        // Buka modal secara programatis
        var editModal = new bootstrap.Modal(document.getElementById('modalEditDosen'));
        editModal.show();
    }
</script>

</body>
</html>