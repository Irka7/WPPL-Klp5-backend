<?php
// Pastikan file ini ada di dalam folder views/mahasiswa/
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Sesuaikan path jika direktori file ini berbeda
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../app/helpers/auth.php';

// Pastikan hanya mahasiswa yang bisa mengakses
requireRole('mahasiswa');

$pdo = getDB();
$user = currentUser();

// =========================================================
// 1. Ambil Data Mahasiswa yang Sedang Login
// =========================================================
// Asumsi: tabel mahasiswa memiliki kolom 'id_user' yang berelasi dengan tabel users
$stmtMhs = $pdo->prepare("SELECT id_mhs, nama FROM mahasiswa WHERE id_user = ?");
// Sesuaikan key session ID Anda (bisa $user['id'] atau $user['id_user'])
$stmtMhs->execute([$user['id'] ?? $user['id_user']]); 
$mhs = $stmtMhs->fetch();
$id_mhs = $mhs ? $mhs['id_mhs'] : 0;
$nama_mhs = $mhs ? htmlspecialchars($mhs['nama']) : 'Mahasiswa';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Logbook - ELogbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="/WPPL-kelompok5-develop/public/css/style2.css">
    <style>
        @media print {
            /* 1. Sembunyikan elemen yang tidak perlu dalam laporan */
            .sidebar, .btn, .navbar, #searchInput, .card-header, .aktivitas-item, .footer-link, .breadcrumb {
                display: none !important;
            }
        
            /* 2. Atur agar konten utama memenuhi halaman */
            .wrapper {
                display: block !important;
            }
            
            .content {
                margin-left: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
        
            /* 3. Rapikan Tabel */
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            
            table {
                width: 100% !important;
                border: 1px solid #000 !important;
            }
            
            th, td {
                border: 1px solid #000 !important;
                padding: 8px !important;
                color: #000 !important;
            }
        
            /* 4. Pastikan badge status tetap berwarna saat diprint */
            .badge {
                border: 1px solid #000 !important;
                color: #000 !important;
            }
        }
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
            <li class="nav-item"><a class="nav-link active" href="/WPPL-kelompok5-develop/mahasiswa/logbook"><i class="bi bi-clock-history me-2"></i> Riwayat Logbook</a></li>
            <li class="nav-item"><a class="nav-link" href="/WPPL-kelompok5-develop/mahasiswa/profil"><i class="bi bi-person me-2"></i> Profil</a></li>
        </ul>
        <div class="p-3 mt-auto"><a href="/WPPL-kelompok5-develop/logout" class="btn btn-danger w-100">Log Out</a></div>
    </nav>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeInDown">
            <div>
                <h2>Riwayat & Rekap LogBook <strong><?= $nama_mhs ?></strong></h2>
                <p>Lihat semua catatan kegiatan Magang dan status approval</p>
            </div>
            <button class="btn btn-secondary" onclick="exportPDF()">
                <i class="bi bi-download me-2"></i> EXPORT PDF
            </button>
        </div>

        <div class="row g-3 mb-4 animate__animated animate__fadeInUp animate__delay-0_5s animate__faster">
            <div class="col-md-3">
                <div class="card p-3 h-100 border-start border-4 border-primary">
                    <div class="fw-bold text-secondary">Total Entri: <span class="fs-4 text-dark ms-2"><?= $totalInput ?></span></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 h-100 border-start border-4 border-success">
                    <div class="fw-bold text-secondary">Disetujui: <span class="fs-4 text-dark ms-2"><?= $totalDisetujui ?></span></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 h-100 border-start border-4 border-warning">
                    <div class="fw-bold text-secondary">Pending: <span class="fs-4 text-dark ms-2"><?= $totalMenunggu ?></span></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 h-100 border-start border-4 border-danger">
                    <div class="fw-bold text-secondary">Revisi: <span class="fs-4 text-dark ms-2"><?= $totalRevisi ?></span></div>
                </div>
            </div>
        </div>

        <div class="card p-3 mb-4 d-flex flex-row justify-content-between align-items-center animate__animated animate__fadeIn animate__delay-0_5s animate__faster">
            <div class="w-50 d-flex align-items-center">
                <i class="bi bi-search text-muted me-2"></i>
                <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan kegiatan atau deskripsi..." style="border: none; background: transparent; box-shadow: none;">
            </div>
        </div>

        <div id="areaPrintPDF" class="card shadow-sm border-0 animate__animated animate__fadeIn animate__delay-0_5s animate__faster">
            <div class="card-header text-white" style="background-color: #002855;">
                <i class="bi bi-file-earmark-text me-2"></i> Tabel Riwayat Logbook
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Foto</th>
                            <th>Status PL</th>
                            <th>Status DP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logbooks)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data logbook.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logbooks as $log): ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($log['tanggal_kegiatan'])) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($log['kegiatan']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars(substr($log['deskripsi'], 0, 50)) ?>...</small>
                                    </td>
                                    <td>
                                        <?php if (!empty($log['foto_bukti'])): ?>
                                            <a href="/WPPL-kelompok5-develop/public/uploads/foto_bukti/<?= htmlspecialchars($log['foto_bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-image"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                            if ($log['verif_pl'] == 'disetujui') echo '<span class="badge bg-success">Disetujui</span>';
                                            elseif ($log['verif_pl'] == 'ditolak') echo '<span class="badge bg-danger">Revisi</span>';
                                            else echo '<span class="badge bg-warning text-dark">Pending</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                            if ($log['verif_dp'] == 'disetujui') echo '<span class="badge bg-success">Disetujui</span>';
                                            elseif ($log['verif_dp'] == 'ditolak') echo '<span class="badge bg-danger">Revisi</span>';
                                            else echo '<span class="badge bg-warning text-dark">Pending</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <?php if ($log['verif_pl'] == 'ditolak' || $log['verif_dp'] == 'ditolak'): ?>
                                            <button class="btn btn-sm btn-warning" title="Edit / Revisi">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card p-4 mt-4 animate__animated animate__fadeInRight animate__delay-0_5s animate__faster">
            <h5>Keterangan Status</h5>
            <p class="mb-1"><i class="bi bi-check-circle-fill text-success"></i> <strong>Approved</strong> - Disetujui Pembimbing</p>
            <p class="mb-1"><i class="bi bi-clipboard-check-fill text-warning"></i> <strong>Pending</strong> - Menunggu Disetujui</p>
            <p class="mb-0"><i class="bi bi-x-circle-fill text-danger"></i> <strong>Revisi</strong> - Perlu Diperbaiki (Ditolak)</p>
        </div>
    </main>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
            // Kita ambil teks dari kolom 'Kegiatan' (kolom ke-2, indeks 1)
            let kegiatanCell = row.cells[1];
            
            if (kegiatanCell) {
                let textValue = kegiatanCell.textContent || kegiatanCell.innerText;
                if (textValue.toLowerCase().indexOf(filter) > -1) {
                    row.style.display = ""; // Tampilkan baris jika cocok
                } else {
                    row.style.display = "none"; // Sembunyikan jika tidak cocok
                }
            }
        });
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    function exportPDF() {
    // Memberi judul dokumen saat diprint
    document.title = "Riwayat_Logbook_PKL_Irsyad";
    // Membuka dialog print browser
    window.print();
}
</script>

</body>
</html>