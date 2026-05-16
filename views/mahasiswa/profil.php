<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style2.css">
    <style>
        html, body { overflow: scroll; }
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
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/logbook/create"><i class="bi bi-book me-2"></i> Form Input</a></li>
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/logbook"><i class="bi bi-clock-history me-2"></i> Riwayat Logbook</a></li>
            <li class="nav-item"><a class="nav-link active" href="/WPPL-kelompok5-develop/mahasiswa/profil"><i class="bi bi-person me-2"></i> Profil</a></li>
        </ul>
        <div class="p-3 mt-auto"><a href="/WPPL-kelompok5-develop/logout" class="btn btn-danger w-100">Log Out</a></div>
    </nav>

    <main class="content">
        <h2 class="mb-4 animate__animated animate__fadeInDown">Profil</h2>

        <div class="card p-4 mb-4 animate__animated animate__fadeInUp animate__faster">
            <div class="text-center">
                <img src="/WPPL-kelompok5-develop/public/uploads/foto-default.jpg" class="rounded-circle mb-3 bg-secondary" width="100" height="100" alt="Foto" style="object-fit: cover;">
                <h5><?= htmlspecialchars($mhs['nama']) ?></h5>
                <p class="text-muted mb-1">NIM: <?= htmlspecialchars($mhs['nim']) ?></p>
                <span class="badge bg-warning text-dark px-3 py-2 mb-4"><?= htmlspecialchars($mhs['prodi']) ?></span>
            </div>

            <div class="px-3">
                <p class="mb-1"><i class="bi bi-mortarboard me-2"></i><strong>Kelas:</strong> (Belum diatur)</p>
                <p class="mb-3"><i class="bi bi-calendar-check me-2"></i><strong>Semester:</strong> (Belum diatur)</p>
            </div>
            
            <hr> 
            <div class="row text-center mt-3">
                <div class="col"><h6>IPK</h6><h3>-</h3></div>
                <div class="col"><h6>SKS</h6><h3>-</h3></div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm animate__animated animate__fadeInUp animate__faster">
            <div class="card-header-blue" style="background-color: #002855; color: white; padding: 10px 20px; border-radius: 12px 12px 0 0;">
                <i class="bi bi-person-badge"></i> Data Pribadi
            </div>
            <div class="card-body row">
                <div class="col-md-6">
                    <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($mhs['nama']) ?><br>
                       <strong>NIM:</strong> <?= htmlspecialchars($mhs['nim']) ?><br>
                       <strong>Program Studi:</strong> <?= htmlspecialchars($mhs['prodi']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Email:</strong> <?= htmlspecialchars($mhs['email']) ?><br>
                       <strong>No Telepon:</strong> (Belum diatur di DB)</p>
                    <p><strong>Tempat, Tanggal Lahir:</strong> (Belum diatur di DB)</p>
                </div>
            </div>
        </div>

        <!-- <div class="card mb-4 shadow-sm animate__animated animate__fadeInUp animate__faster">
            <div class="card-header-yellow" style="background-color: #ffc107; color: #000; padding: 10px 20px; border-radius: 12px 12px 0 0;">
                <i class="bi bi-geo-alt"></i> Alamat
            </div>
            <div class="card-body row text-center">
                <div class="col-md-6 border-end"><strong>Alamat Jember</strong><br><span class="text-muted">(Belum diatur di DB)</span></div>
                <div class="col-md-6"><strong>Alamat Asal</strong><br><span class="text-muted">(Belum diatur di DB)</span></div>
            </div>
        </div> -->

        <div class="card mb-4 shadow-sm animate__animated animate__fadeInUp animate__faster">
            <div class="card-header-blue" style="background-color: #002855; color: white; padding: 10px 20px; border-radius: 12px 12px 0 0;">
                <i class="bi bi-briefcase"></i> Informasi Magang PKL
            </div>
            <div class="card-body row">
                <?php if ($plotting): ?>
                    <div class="col-md-6">
                        <p><strong>Perusahaan:</strong> <?= htmlspecialchars($plotting['instansi']) ?><br>
                           <!-- <strong>Posisi:</strong> Peserta Magang</p> -->
                            <strong>Dosen Pembimbing:</strong> <?= htmlspecialchars($plotting['nama_dosen']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Pemb. Lapangan:</strong> <?= htmlspecialchars($plotting['nama_pl']) ?><br>
                           <!-- <strong>Dosen Pembimbing:</strong> <?= htmlspecialchars($plotting['nama_dosen']) ?></p> -->
                    </div>
                <?php else: ?>
                    <div class="col-12 text-center text-muted">
                        <p>Anda belum di-plotting ke tempat magang manapun oleh Admin.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>