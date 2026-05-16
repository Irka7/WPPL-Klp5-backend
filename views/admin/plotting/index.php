<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plotting Mahasiswa | E-Logbook</title>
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
            <a href="/WPPL-kelompok5-develop/admin/pl" class="nav-link text-white-50">
                <i class="bi bi-building me-2"></i> PL / Instansi
            </a>
            <a href="/WPPL-kelompok5-develop/admin/plotting" class="nav-link active text-white" style="background-color: #ffc107; color: #000 !important; border-radius: 8px;">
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
                <h3 class="fw-bold">Plotting Mahasiswa</h3>
                <small class="text-muted">Manajemen plotting mahasiswa dan dosen pembimbing</small>
            </div>
            <button class="btn btn-warning shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPlotting">
                <i class="bi bi-plus-circle me-2"></i> Tambah Plotting
            </button>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari mahasiswa...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-nowrap">
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Dosen Pembimbing</th>
                            <th>Pembimbing Lapang</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($plotting)): ?>
                            <?php foreach ($plotting as $index => $p): ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1 ?></td>
                                <td>
                                    <strong class="text-primary"><?= htmlspecialchars($p['nama_mhs']) ?></strong><br>
                                    <small class="text-muted font-monospace"><?= htmlspecialchars($p['nim']) ?></small>
                                </td>
                                <td class="fw-medium"><?= htmlspecialchars($p['nama_dosen']) ?></td>
                                <td>
                                    <?= htmlspecialchars($p['nama_pl']) ?><br>
                                    </td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3">Aktif</span>
                                </td>
                                <td class="text-nowrap text-center">
                                    <button class="btn btn-sm btn-primary rounded-pill px-3 me-1 shadow-sm"
                                        onclick="openEditModal(this)"
                                        data-id="<?= $p['id_plotting'] ?>"
                                        data-mhs="<?= $p['id_mhs'] ?>"
                                        data-dosen="<?= $p['id_dosen'] ?>"
                                        data-pl="<?= $p['pl_id'] ?>">
                                        Edit
                                    </button>
                                    <a href="/WPPL-kelompok5-develop/admin/plotting/delete?id=<?= $p['id_plotting'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus plotting ini? Data logbook mahasiswa yang bersangkutan akan kehilangan referensi penilai.');">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data plotting. Silakan tambahkan plotting baru.</td>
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
                        <small class="text-muted">Total Plotting</small>
                        <h3 class="fw-bold m-0 mt-1"><?= count($plotting ?? []) ?></h3>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary p-3 rounded">
                        <i class="bi bi-diagram-3-fill fs-4"></i>
                    </div>
                </div>
            </div>
            </div>

    </div>
</div>

<div class="modal fade" id="modalTambahPlotting" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/plotting/create" method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-link-45deg me-2 text-primary"></i> Tambah Plotting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Mahasiswa</label>
                        <select name="id_mhs" class="form-select bg-light" required>
                            <option value="">-- Silakan Pilih --</option>
                            <?php foreach ($mahasiswa as $m): ?>
                                <option value="<?= $m['id_mhs'] ?>"><?= htmlspecialchars($m['nim'] . ' - ' . $m['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Dosen Pembimbing</label>
                        <select name="id_dosen" class="form-select bg-light" required>
                            <option value="">-- Silakan Pilih --</option>
                            <?php foreach ($dosen as $d): ?>
                                <option value="<?= $d['id_dosen'] ?>"><?= htmlspecialchars($d['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Pilih Pembimbing Lapangan (PL)</label>
                        <select name="pl_id" class="form-select bg-light" required>
                            <option value="">-- Silakan Pilih --</option>
                            <?php foreach ($pl as $p_l): ?>
                                <option value="<?= $p_l['pl_id'] ?>"><?= htmlspecialchars($p_l['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Plotting</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditPlotting" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/plotting/edit" method="POST">
                <input type="hidden" name="id_plotting" id="edit_id">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit Plotting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Mahasiswa</label>
                        <select name="id_mhs" id="edit_mhs" class="form-select bg-light" required>
                            <option value="">-- Silakan Pilih --</option>
                            <?php foreach ($mahasiswa as $m): ?>
                                <option value="<?= $m['id_mhs'] ?>"><?= htmlspecialchars($m['nim'] . ' - ' . $m['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Dosen Pembimbing</label>
                        <select name="id_dosen" id="edit_dosen" class="form-select bg-light" required>
                            <option value="">-- Silakan Pilih --</option>
                            <?php foreach ($dosen as $d): ?>
                                <option value="<?= $d['id_dosen'] ?>"><?= htmlspecialchars($d['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Pilih Pembimbing Lapangan (PL)</label>
                        <select name="pl_id" id="edit_pl" class="form-select bg-light" required>
                            <option value="">-- Silakan Pilih --</option>
                            <?php foreach ($pl as $p_l): ?>
                                <option value="<?= $p_l['pl_id'] ?>"><?= htmlspecialchars($p_l['nama'] . ' (' . $p_l['instansi'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4 shadow-sm">Update Plotting</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fungsi melempar data ke modal edit
    function openEditModal(btn) {
        document.getElementById('edit_id').value = btn.getAttribute('data-id');
        document.getElementById('edit_mhs').value = btn.getAttribute('data-mhs');
        document.getElementById('edit_dosen').value = btn.getAttribute('data-dosen');
        document.getElementById('edit_pl').value = btn.getAttribute('data-pl');
        
        var editModal = new bootstrap.Modal(document.getElementById('modalEditPlotting'));
        editModal.show();
    }
</script>

</body>
</html>