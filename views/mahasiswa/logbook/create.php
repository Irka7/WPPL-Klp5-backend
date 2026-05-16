<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input - ELogbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style2.css">
    <style>
        html, body { overflow: scroll; }
        .upload-area { cursor: pointer; transition: 0.3s; border: 2px dashed #dee2e6; }
        .upload-area:hover { background-color: #f8f9fa; border-color: #0d6efd; }
    </style>
</head>
<body>

<div class="wrapper animate__animated animate__fadeIn animate__faster">
    <nav class="sidebar animate__animated animate__fadeInLeft animate__faster">
        <div class="p-3">
            <h4 class="text-white">ELogbook <br><small style="font-size: 0.7em;">Magang PKL</small></h4>
        </div>
        <ul class="nav flex-column mt-4">
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/dashboard"><i class="bi bi-house-door-fill me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link active" href="/WPPL-kelompok5-develop/mahasiswa/logbook/create"><i class="bi bi-book me-2"></i> Form Input</a></li>
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/logbook"><i class="bi bi-clock-history me-2"></i> Riwayat Logbook</a></li>
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/profil"><i class="bi bi-person me-2"></i> Profil</a></li>
        </ul>
        <div class="p-3 mt-auto"><a href="/WPPL-kelompok5-develop/logout" class="btn btn-danger w-100">Log Out</a></div>
    </nav>

    <main class="content">
        <h2 class="mb-4 animate__animated animate__fadeInDown">Input Logbook Harian</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger animate__animated animate__fadeIn"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success animate__animated animate__fadeIn"><?= $success ?></div>
        <?php endif; ?>

        <div class="card shadow-sm p-4 mb-4 animate__animated animate__fadeInUp animate__faster" 
            style="background-color: #eef7ff; border-left: 5px solid #0d6efd;">
            <h5 class="fw-bold">Panduan Pengisian Logbook</h5>
            <ul class="mb-0 text-muted">
                <li>Isi logbook setiap hari sebelum pukul 23:59 WIB</li>
                <li>Deskripsikan kegiatan dengan detail dan jelas</li>
                <li>Upload foto bukti kegiatan (format: JPG, PNG, PDF)</li>
                <li>Maksimal ukuran file: 5MB</li>
            </ul>
        </div>

        <div class="card shadow-sm p-4 animate__animated animate__fadeInUp animate__faster">
            <div class="d-flex align-items-center mb-4">
                <i class="bi bi-calendar-event me-2 fs-4"></i>
                <h5 class="mb-0">Form Input Logbook</h5>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul/Topik Kegiatan</label>
                    <input type="text" name="kegiatan" class="form-control" placeholder="Masukkan judul singkat kegiatan Anda" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Kegiatan Lengkap</label>
                    <textarea name="deskripsi" class="form-control" rows="5" placeholder="Minimal 50 karakter" minlength="50" required></textarea>
                </div>

                <div class="upload-area rounded-3 p-5 text-center mb-4" onclick="document.getElementById('fileInput').click()">
                    <i class="bi bi-cloud-arrow-up fs-1 text-muted" id="uploadIcon"></i>
                    <h6 class="mt-2" id="uploadText">Klik untuk upload file bukti</h6>
                    <p class="small text-muted mb-0">Format: JPG, PNG, PDF | Maksimal: 5MB</p>
                    
                    <input type="file" name="foto_bukti" class="d-none" id="fileInput" accept=".jpg,.jpeg,.png,.pdf" onchange="showFileName()">
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Simpan Logbook</button>
                    <button type="reset" class="btn btn-outline-secondary px-4" onclick="resetFileName()">Reset Form</button>
                </div>
            </form>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // JS agar nama file yang dipilih muncul menggantikan teks "Klik untuk upload file"
    function showFileName() {
        const input = document.getElementById('fileInput');
        const text = document.getElementById('uploadText');
        if (input.files && input.files.length > 0) {
            text.innerHTML = '<span class="text-success fw-bold">' + input.files[0].name + '</span>';
        }
    }

    // Mengembalikan teks upload area ke semula saat tombol reset diklik
    function resetFileName() {
        document.getElementById('uploadText').innerText = 'Klik untuk upload file bukti';
    }
</script>
</body>
</html>