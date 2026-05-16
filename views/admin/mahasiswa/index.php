<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mahasiswa | E-Logbook</title>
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
            <a href="/WPPL-kelompok5-develop/admin/mahasiswa" class="nav-link active text-white" style="background-color: #ffc107; color: #000 !important; border-radius: 8px;">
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

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Kelola Mahasiswa</h3>
                <small class="text-muted">Manajemen data mahasiswa magang</small>
            </div>
            <button class="btn btn-warning shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMahasiswa">
                <i class="bi bi-plus-circle me-2"></i> Tambah Mahasiswa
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
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Email</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($mahasiswa)): ?>
                            <?php foreach ($mahasiswa as $index => $m): ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1 ?></td>
                                <td class="font-monospace text-secondary"><?= htmlspecialchars($m['nim']) ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($m['nama']) ?></td>
                                <td><?= htmlspecialchars($m['prodi']) ?></td>
                                <td><?= htmlspecialchars($m['email']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-2">Aktif</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary rounded-pill px-3 me-1 shadow-sm" 
                                        onclick="openEditModal(this)"
                                        data-id="<?= $m['id_mhs'] ?>"
                                        data-nim="<?= htmlspecialchars($m['nim']) ?>"
                                        data-nama="<?= htmlspecialchars($m['nama']) ?>"
                                        data-prodi="<?= htmlspecialchars($m['prodi']) ?>"
                                        data-email="<?= htmlspecialchars($m['email']) ?>">
                                        Edit
                                    </button>
                                    <a href="/WPPL-kelompok5-develop/admin/mahasiswa/delete?id=<?= $m['id_mhs'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus data mahasiswa ini? (Data plotting & logbook yang terhubung juga akan hilang)');">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data mahasiswa yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahMahasiswa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/mahasiswa/create" method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-person-plus-fill me-2 text-primary"></i> Tambah Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">NIM</label>
                        <input type="text" name="nim" class="form-control bg-light" placeholder="Masukkan NIM" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control bg-light" placeholder="Masukkan nama mahasiswa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Program Studi</label>
                        <input type="text" name="prodi" class="form-control bg-light" placeholder="Contoh: Teknik Informatika" required>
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

<div class="modal fade" id="modalEditMahasiswa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="/WPPL-kelompok5-develop/admin/mahasiswa/edit" method="POST">
                <input type="hidden" name="id_mhs" id="edit_id">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pt-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">NIM</label>
                        <input type="text" name="nim" id="edit_nim" class="form-control bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Program Studi</label>
                        <input type="text" name="prodi" id="edit_prodi" class="form-control bg-light" required>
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
    // Fungsi untuk melempar data dari tabel ke dalam form Modal Edit
    function openEditModal(btn) {
        // Isi input form dengan data-* yang ada di tombol edit
        document.getElementById('edit_id').value = btn.getAttribute('data-id');
        document.getElementById('edit_nim').value = btn.getAttribute('data-nim');
        document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
        document.getElementById('edit_prodi').value = btn.getAttribute('data-prodi');
        document.getElementById('edit_email').value = btn.getAttribute('data-email');
        
        // Memanggil modal Edit Bootstrap secara JavaScript
        var editModal = new bootstrap.Modal(document.getElementById('modalEditMahasiswa'));
        editModal.show();
    }
</script>

</body>
</html>