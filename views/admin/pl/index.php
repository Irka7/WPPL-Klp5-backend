<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola PL / Instansi | E-Logbook</title>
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
            <a href="/WPPL-kelompok5-develop/admin/dosen" class="nav-link text-white-50">
                <i class="bi bi-person-badge me-2"></i> Dosen
            </a>
            <a href="/WPPL-kelompok5-develop/admin/pl" class="nav-link active text-white" style="background-color: #ffc107; color: #000 !important; border-radius: 8px;">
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
                <h3 class="fw-bold">Kelola PL / Instansi</h3>
                <small class="text-muted">Manajemen data pembimbing lapang dan instansi magang</small>
            </div>
            <button class="btn btn-warning shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPL">
                <i class="bi bi-plus-circle me-2"></i> Tambah Instansi & PL
            </button>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari instansi atau nama...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-nowrap">
                            <th>No</th>
                            <th>Nama Instansi</th>
                            <th>Pembimbing Lapang</th>
                            <th>Jabatan</th>
                            <th>No Telepon</th>
                            <th>Email Login</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pembimbing)): ?>
                            <?php foreach ($pembimbing as $index => $p): ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1 ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($p['instansi']) ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($p['nama']) ?></td>
                                <td><?= htmlspecialchars($p['jabatan']) ?></td>
                                <td class="font-monospace text-muted"><?= htmlspecialchars($p['no_hp']) ?></td>
                                <td><?= htmlspecialchars($p['email']) ?></td>
                                <td class="text-nowrap text-center">
                                    <button class="btn btn-sm btn-primary rounded-pill px-3 me-1 shadow-sm"
                                        onclick="openEditModal(this)"
                                        data-id="<?= $p['pl_id'] ?>"
                                        data-nama="<?= htmlspecialchars($p['nama']) ?>"
                                        data-instansi="<?= htmlspecialchars($p['instansi']) ?>"
                                        data-jabatan="<?= htmlspecialchars($p['jabatan']) ?>"
                                        data-nohp="<?= htmlspecialchars($p['no_hp']) ?>"
                                        data-email="<?= htmlspecialchars($p['email']) ?>">
                                        Edit
                                    </button>
                                    <a href="/WPPL-kelompok5-develop/admin/pl/delete?id=<?= $p['pl_id'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus data PL ini?');">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data Instansi / PL yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modalTambahPL" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/pl/create" method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-building-add me-2 text-primary"></i> Tambah PL & Instansi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Instansi / Perusahaan</label>
                        <input type="text" name="instansi" class="form-control bg-light" placeholder="Contoh: PT Telkom Indonesia" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Pembimbing Lapangan</label>
                        <input type="text" name="nama" class="form-control bg-light" placeholder="Masukkan nama pembimbing" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control bg-light" placeholder="Contoh: IT Supervisor" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Nomor Telepon / HP</label>
                            <input type="text" name="no_hp" class="form-control bg-light" placeholder="0812345..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Email Login</label>
                            <input type="email" name="email" class="form-control bg-light" placeholder="email@instansi.com" required>
                        </div>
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

<div class="modal fade" id="modalEditPL" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/pl/edit" method="POST">
                <input type="hidden" name="pl_id" id="edit_id">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit PL & Instansi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Instansi / Perusahaan</label>
                        <input type="text" name="instansi" id="edit_instansi" class="form-control bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Pembimbing Lapangan</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Jabatan</label>
                        <input type="text" name="jabatan" id="edit_jabatan" class="form-control bg-light" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Nomor Telepon / HP</label>
                            <input type="text" name="no_hp" id="edit_nohp" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Email Login</label>
                            <input type="email" name="email" id="edit_email" class="form-control bg-light" required>
                        </div>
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
    // Fungsi melempar data dari tabel ke Modal Edit
    function openEditModal(btn) {
        document.getElementById('edit_id').value = btn.getAttribute('data-id');
        document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
        document.getElementById('edit_instansi').value = btn.getAttribute('data-instansi');
        document.getElementById('edit_jabatan').value = btn.getAttribute('data-jabatan');
        document.getElementById('edit_nohp').value = btn.getAttribute('data-nohp');
        document.getElementById('edit_email').value = btn.getAttribute('data-email');
        
        var editModal = new bootstrap.Modal(document.getElementById('modalEditPL'));
        editModal.show();
    }
</script>

</body>
</html>