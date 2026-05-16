<?php
require_once 'config/database.php';
require_once 'app/helpers/auth.php';

// Pastikan hanya Dosen yang bisa mengakses ini!
requireRole('dosen');

function index() {
    requireRole('dosen');
    $pdo = getDB();
    $user = currentUser();

    // 1. Ambil id_dosen
    $stmtDosen = $pdo->prepare("SELECT id_dosen, nama FROM dosen WHERE id_user = ?");
    $stmtDosen->execute([$user['id'] ?? $user['id_user']]);
    $dosen = $stmtDosen->fetch();
    
    if (!$dosen) {
        die("Data dosen tidak ditemukan!");
    }
    $id_dosen = $dosen['id_dosen'];

    // 2. Hitung Total Mahasiswa Bimbingan
    $stmtTotalMhs = $pdo->prepare("SELECT COUNT(DISTINCT id_mhs) FROM plotting WHERE id_dosen = ?");
    $stmtTotalMhs->execute([$id_dosen]);
    $totalMhs = $stmtTotalMhs->fetchColumn();

    // 3. Hitung Total Logbook Pending
    $stmtPending = $pdo->prepare("
        SELECT COUNT(*) FROM logbook l 
        JOIN plotting p ON l.id_plotting = p.id_plotting 
        WHERE p.id_dosen = ? AND l.verif_dp = 'pending'
    ");
    $stmtPending->execute([$id_dosen]);
    $totalPending = $stmtPending->fetchColumn();

    // 4. Ambil Daftar Antrean Validasi (Maksimal 5)
    $stmtAntrean = $pdo->prepare("
        SELECT l.*, m.nama AS nama_mhs, m.nim 
        FROM logbook l 
        JOIN plotting p ON l.id_plotting = p.id_plotting
        JOIN mahasiswa m ON l.id_mhs = m.id_mhs
        WHERE p.id_dosen = ? AND l.verif_dp = 'pending'
        ORDER BY l.tanggal_kegiatan ASC LIMIT 5
    ");
    $stmtAntrean->execute([$id_dosen]);
    $antreanValidasi = $stmtAntrean->fetchAll();

    // 5. Ambil Riwayat Aktivitas Terbaru
    $stmtAktivitas = $pdo->prepare("
        SELECT l.*, m.nama AS nama_mhs 
        FROM logbook l 
        JOIN plotting p ON l.id_plotting = p.id_plotting
        JOIN mahasiswa m ON l.id_mhs = m.id_mhs
        WHERE p.id_dosen = ? AND l.verif_dp != 'pending'
        ORDER BY l.created_at DESC LIMIT 4
    ");
    $stmtAktivitas->execute([$id_dosen]);
    $riwayatAktivitas = $stmtAktivitas->fetchAll();

    // Variabel untuk Layout
    $title = "Dashboard Dosen | E-Logbook";
    $activePage = "dashboard";

    // Panggil View Dashboard
    require_once 'views/dosen/dashboard.php';
}

// function index() {
//     $pdo = getDB();
//     $user = currentUser();
    
//     // 1. Cari id_dosen berdasarkan id_user yang sedang login
//     $stmtDosen = $pdo->prepare("SELECT id_dosen, nama FROM dosen WHERE id_user = ?");
//     $stmtDosen->execute([$user['id_user']]);
//     $dosen = $stmtDosen->fetch();
//     $id_dosen = $dosen['id_dosen'] ?? null;

//     // 2. Ambil daftar logbook dari mahasiswa bimbingannya
//     $logbooks = [];
//     if ($id_dosen) {
//         // Query ini menggabungkan logbook, plotting, dan mahasiswa
//         // Tapi HANYA mengambil yang id_dosen-nya cocok dengan dosen yang sedang login
//         $query = "
//             SELECT l.*, m.nama AS nama_mhs, m.nim 
//             FROM logbook l
//             JOIN plotting p ON l.id_plotting = p.id_plotting
//             JOIN mahasiswa m ON p.id_mhs = m.id_mhs
//             WHERE p.id_dosen = ?
//             ORDER BY l.tanggal_kegiatan DESC, l.id_logbook DESC
//         ";
//         $stmtLog = $pdo->prepare($query);
//         $stmtLog->execute([$id_dosen]);
//         $logbooks = $stmtLog->fetchAll();
//     }

//     // Variabel untuk Layout
//     $title = "Dashboard Dosen | E-Logbook";
//     $activePage = "dashboard";

//     // Panggil View
//     require_once 'views/dosen/dashboard.php';
// }

// Fungsi untuk Dosen menekan tombol Setuju/Tolak
function verify() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $id_logbook = $_POST['id_logbook'];
        $status     = $_POST['status']; // 'disetujui' atau 'ditolak'
        
        // (Opsional) Jika database Anda punya kolom catatan_dp untuk menyimpan feedback
        $catatan    = $_POST['catatan'] ?? ''; 

        try {
            // Jika ada kolom catatan di database: 
            // $stmt = $pdo->prepare("UPDATE logbook SET verif_dp = ?, catatan_dp = ? WHERE id_logbook = ?");
            // $stmt->execute([$status, $catatan, $id_logbook]);

            // Jika belum ada kolom catatan, gunakan ini:
            $stmt = $pdo->prepare("UPDATE logbook SET verif_dp = ? WHERE id_logbook = ?");
            $stmt->execute([$status, $id_logbook]);
        } catch (Exception $e) {
            // Log error
        }
    }
    // Setelah dinilai, kembalikan ke halaman Antrean Validasi
    header("Location: /WPPL-kelompok5-develop/dosen/logbook/validasi");
    exit;
}

// ==========================================
// FUNGSI UNTUK HALAMAN "DAFTAR MAHASISWA"
// ==========================================
function daftarMahasiswa() {
    requireRole('dosen');
    $pdo = getDB();
    $user = currentUser();

    // Ambil id_dosen
    $stmtDosen = $pdo->prepare("SELECT id_dosen FROM dosen WHERE id_user = ?");
    $stmtDosen->execute([$user['id'] ?? $user['id_user']]);
    $id_dosen = $stmtDosen->fetchColumn();

    // 1. Statistik
    $stmtTotal = $pdo->prepare("SELECT COUNT(DISTINCT id_mhs) FROM plotting WHERE id_dosen = ?");
    $stmtTotal->execute([$id_dosen]);
    $totalMahasiswa = $stmtTotal->fetchColumn();

    // Mahasiswa yang punya logbook
    $stmtAktif = $pdo->prepare("SELECT COUNT(DISTINCT l.id_mhs) FROM logbook l JOIN plotting p ON l.id_plotting = p.id_plotting WHERE p.id_dosen = ?");
    $stmtAktif->execute([$id_dosen]);
    $mahasiswaAktif = $stmtAktif->fetchColumn();

    // Mahasiswa yang logbooknya butuh divalidasi (pending)
    $stmtPerhatian = $pdo->prepare("SELECT COUNT(DISTINCT l.id_mhs) FROM logbook l JOIN plotting p ON l.id_plotting = p.id_plotting WHERE p.id_dosen = ? AND l.verif_dp = 'pending'");
    $stmtPerhatian->execute([$id_dosen]);
    $perluPerhatian = $stmtPerhatian->fetchColumn();

    // 2. Daftar Mahasiswa dan Instansi Magangnya
    $queryMhs = "
        SELECT m.id_mhs, m.nim, m.nama, pl.instansi, 
               (SELECT MAX(tanggal_kegiatan) FROM logbook WHERE id_mhs = m.id_mhs) as aktivitas_terakhir
        FROM plotting p
        JOIN mahasiswa m ON p.id_mhs = m.id_mhs
        LEFT JOIN pembimbing_lapangan pl ON p.pl_id = pl.pl_id
        WHERE p.id_dosen = ?
    ";
    $stmtMhs = $pdo->prepare($queryMhs);
    $stmtMhs->execute([$id_dosen]);
    $daftarMahasiswa = $stmtMhs->fetchAll();

    // Panggil View
    require_once 'views/dosen/logbook/index.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN "VALIDASI LOGBOOK"
// ==========================================
function validasiLogbook() {
    requireRole('dosen');
    $pdo = getDB();
    $user = currentUser();

    $stmtDosen = $pdo->prepare("SELECT id_dosen FROM dosen WHERE id_user = ?");
    $stmtDosen->execute([$user['id'] ?? $user['id_user']]);
    $id_dosen = $stmtDosen->fetchColumn();

    // Ambil semua antrean logbook yang pending untuk dosen ini
    $queryValidasi = "
        SELECT l.id_logbook, l.kegiatan, l.tanggal_kegiatan, m.nama AS nama_mhs, m.nim 
        FROM logbook l 
        JOIN plotting p ON l.id_plotting = p.id_plotting
        JOIN mahasiswa m ON l.id_mhs = m.id_mhs
        WHERE p.id_dosen = ? AND l.verif_dp = 'pending'
        ORDER BY l.tanggal_kegiatan ASC
    ";
    $stmtValidasi = $pdo->prepare($queryValidasi);
    $stmtValidasi->execute([$id_dosen]);
    $antreanValidasi = $stmtValidasi->fetchAll();

    // Panggil View
    require_once __DIR__ . '/../../views/dosen/logbook/validasi.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN "DETAIL MAHASISWA"
// ==========================================
function detailMahasiswa() {
    requireRole('dosen');
    $pdo = getDB();
    
    // Ambil ID Mahasiswa dari URL (misal: detail?id=5)
    $id_mhs = $_GET['id'] ?? null;
    if (!$id_mhs) {
        header("Location: /WPPL-kelompok5-develop/dosen/logbook");
        exit;
    }

    // 1. Ambil Profil Mahasiswa & Informasi Plotting (Instansi, PL)
    $queryMhs = "
        SELECT m.*, u.email, pl.instansi, pl.nama as nama_pl
        FROM mahasiswa m
        JOIN users u ON m.id_user = u.id_user
        JOIN plotting p ON m.id_mhs = p.id_mhs
        LEFT JOIN pembimbing_lapangan pl ON p.pl_id = pl.pl_id
        WHERE m.id_mhs = ?
    ";
    $stmtMhs = $pdo->prepare($queryMhs);
    $stmtMhs->execute([$id_mhs]);
    $mhs = $stmtMhs->fetch();

    if (!$mhs) {
        die("Mahasiswa tidak ditemukan atau Anda tidak memiliki akses.");
    }

    // 2. Ambil Statistik Logbook Mahasiswa Tersebut
    $stmtStat = $pdo->prepare("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN (verif_pl = 'disetujui' AND verif_dp = 'disetujui') THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN (verif_pl = 'pending' OR verif_dp = 'pending') THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN (verif_pl = 'ditolak' OR verif_dp = 'ditolak') THEN 1 ELSE 0 END) as rejected
        FROM logbook WHERE id_mhs = ?
    ");
    $stmtStat->execute([$id_mhs]);
    $stat = $stmtStat->fetch();

    // 3. Ambil Semua Riwayat Logbook Mahasiswa
    $stmtLogs = $pdo->prepare("SELECT * FROM logbook WHERE id_mhs = ? ORDER BY tanggal_kegiatan DESC");
    $stmtLogs->execute([$id_mhs]);
    $logbooks = $stmtLogs->fetchAll();

    // Panggil View
    require_once __DIR__ . '/../../views/dosen/logbook/detail.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN "RIWAYAT LOGBOOK MAHASISWA"
// ==========================================
function riwayatMahasiswa() {
    requireRole('dosen');
    $pdo = getDB();
    
    // Ambil ID Mahasiswa dari URL
    $id_mhs = $_GET['id'] ?? null;
    if (!$id_mhs) {
        header("Location: /WPPL-kelompok5-develop/dosen/logbook");
        exit;
    }

    // 1. Ambil Nama dan NIM Mahasiswa untuk Header
    $stmtMhs = $pdo->prepare("SELECT nama, nim FROM mahasiswa WHERE id_mhs = ?");
    $stmtMhs->execute([$id_mhs]);
    $mhs = $stmtMhs->fetch();

    // 2. Ambil Semua Logbook Mahasiswa tersebut
    // Kita urutkan dari yang terbaru (tanggal_kegiatan DESC)
    $stmtLogs = $pdo->prepare("
        SELECT id_logbook, kegiatan, tanggal_kegiatan, verif_dp, verif_pl 
        FROM logbook 
        WHERE id_mhs = ? 
        ORDER BY tanggal_kegiatan DESC
    ");
    $stmtLogs->execute([$id_mhs]);
    $logbooks = $stmtLogs->fetchAll();

    // Hitung total untuk badge
    $totalLog = count($logbooks);

    // Panggil View Riwayat
    require_once __DIR__ . '/../../views/dosen/logbook/riwayat.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN "FORM PENILAIAN LOGBOOK"
// ==========================================
function nilaiLogbook() {
    requireRole('dosen');
    $pdo = getDB();
    
    // Ambil ID Logbook dari URL (misal: nilai?id=10)
    $id_logbook = $_GET['id'] ?? null;
    if (!$id_logbook) {
        header("Location: /WPPL-kelompok5-develop/dosen/logbook/validasi");
        exit;
    }

    // Ambil detail logbook beserta nama mahasiswa yang membuatnya
    $query = "
        SELECT l.*, m.nama AS nama_mhs, m.nim 
        FROM logbook l
        JOIN mahasiswa m ON l.id_mhs = m.id_mhs
        WHERE l.id_logbook = ?
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id_logbook]);
    $log = $stmt->fetch();

    if (!$log) {
        die("Data logbook tidak ditemukan atau sudah dihapus.");
    }

    // Panggil View
    require_once __DIR__ . '/../../views/dosen/logbook/nilai.php';
}