<?php
require_once 'app/helpers/auth.php';

// Pastikan hanya pl yang bisa mengakses ini!
requireRole('pembimbing_lapangan');

function index() {
    $pdo = getDB();
    $user = currentUser();
    
    // 1. Cari pl_id berdasarkan id_user yang sedang login
    $stmtPL = $pdo->prepare("SELECT pl_id, nama FROM pembimbing_lapangan WHERE id_user = ?");
    $stmtPL->execute([$user['id_user']]);
    $pl = $stmtPL->fetch();
    $pl_id = $pl['pl_id'] ?? null;

    // 2. Ambil daftar logbook dari mahasiswa bimbingannya
    $logbooks = [];
    if ($pl_id) {
        // Query ini menggabungkan logbook, plotting, dan mahasiswa
        // Tapi HANYA mengambil yang pl_id-nya cocok dengan pl yang sedang login
        $query = "
            SELECT l.*, m.nama AS nama_mhs, m.nim 
            FROM logbook l
            JOIN plotting p ON l.id_plotting = p.id_plotting
            JOIN mahasiswa m ON l.id_mhs = m.id_mhs
            WHERE p.pl_id = ?
            ORDER BY l.tanggal_kegiatan DESC, l.id_logbook DESC
        ";
        $stmtLog = $pdo->prepare($query);
        $stmtLog->execute([$pl_id]);
        $logbooks = $stmtLog->fetchAll();
    }

    // Variabel untuk Layout
    $title = "Dashboard Pembimbing Lapangan | E-Logbook";
    $activePage = "dashboard";

    // Panggil View
    require_once 'views/pl/dashboard.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN DAFTAR MAHASISWA (PL)
// ==========================================
function daftarMahasiswa() {
    requireRole('pembimbing_lapangan');
    $pdo = getDB();
    $user = currentUser();

    // 1. Dapatkan pl_id dari user yang sedang login
    $stmtPL = $pdo->prepare("SELECT pl_id FROM pembimbing_lapangan WHERE id_user = ?");
    $stmtPL->execute([$user['id_user']]);
    $pl_id = $stmtPL->fetchColumn();

    // 2. Ambil data mahasiswa bimbingan + Hitung total approved
    $queryMhs = "
        SELECT m.id_mhs, m.nim, m.nama, m.prodi,
               (SELECT COUNT(*) 
                FROM logbook l 
                WHERE l.id_mhs = m.id_mhs 
                AND l.verif_pl = 'disetujui') AS total_approved
        FROM plotting p
        JOIN mahasiswa m ON p.id_mhs = m.id_mhs
        WHERE p.pl_id = ?
    ";
    $stmtMhs = $pdo->prepare($queryMhs);
    $stmtMhs->execute([$pl_id]);
    $daftarMahasiswa = $stmtMhs->fetchAll();

    // Panggil View
    require_once __DIR__ . '/../../views/pl/mahasiswa.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN ANTREAN VALIDASI (PL)
// ==========================================
function validasi() {
    requireRole('pembimbing_lapangan');
    $pdo = getDB();
    $user = currentUser();

    // 1. Dapatkan pl_id
    $stmtPL = $pdo->prepare("SELECT pl_id FROM pembimbing_lapangan WHERE id_user = ?");
    $stmtPL->execute([$user['id_user']]);
    $pl_id = $stmtPL->fetchColumn();

    // 2. Ambil logbook yang status verif_pl-nya masih 'pending'
    $query = "
        SELECT l.*, m.nama AS nama_mhs, m.nim 
        FROM logbook l
        JOIN plotting p ON l.id_plotting = p.id_plotting
        JOIN mahasiswa m ON l.id_mhs = m.id_mhs
        WHERE p.pl_id = ? AND l.verif_pl = 'pending'
        ORDER BY l.tanggal_kegiatan ASC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$pl_id]);
    $antrean = $stmt->fetchAll();

    // Panggil View yang ada di dalam folder logbook
    require_once __DIR__ . '/../../views/pl/logbook/validasi.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN DETAIL LOGBOOK (PL)
// ==========================================
function detail() {
    requireRole('pembimbing_lapangan');
    $pdo = getDB();
    
    // Ambil ID dari URL (misal: detail?id=10)
    $id_logbook = $_GET['id'] ?? null;
    if (!$id_logbook) {
        header("Location: /WPPL-kelompok5-develop/pl/dashboard");
        exit;
    }

    // Ambil detail logbook digabung dengan data mahasiswa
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
        die("Data logbook tidak ditemukan.");
    }

    // Panggil View
    require_once __DIR__ . '/../../views/pl/logbook/detail.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN DETAIL MAHASISWA (PL)
// ==========================================
function detailMahasiswa() {
    requireRole('pembimbing_lapangan');
    $pdo = getDB();
    $user = currentUser();

    $id_mhs = $_GET['id'] ?? null;
    if (!$id_mhs) {
        header("Location: /WPPL-kelompok5-develop/pl/mahasiswa");
        exit;
    }

    // 1. Dapatkan pl_id dari user yang sedang login
    $stmtPL = $pdo->prepare("SELECT pl_id FROM pembimbing_lapangan WHERE id_user = ?");
    $stmtPL->execute([$user['id_user']]);
    $pl_id = $stmtPL->fetchColumn();

    // 2. Ambil Profil Mahasiswa beserta Dosen Pembimbingnya
    $queryMhs = "
        SELECT m.*, u.email, d.nama AS nama_dosen
        FROM mahasiswa m
        JOIN users u ON m.id_user = u.id_user
        JOIN plotting p ON m.id_mhs = p.id_mhs
        LEFT JOIN dosen d ON p.id_dosen = d.id_dosen
        WHERE m.id_mhs = ? AND p.pl_id = ?
    ";
    $stmtMhs = $pdo->prepare($queryMhs);
    $stmtMhs->execute([$id_mhs, $pl_id]);
    $mhs = $stmtMhs->fetch();

    if (!$mhs) {
        die("Data mahasiswa tidak ditemukan atau bukan bimbingan Anda.");
    }

    // 3. Ambil Riwayat Logbook Mahasiswa ini
    $queryLogs = "
        SELECT l.* FROM logbook l
        JOIN plotting p ON l.id_plotting = p.id_plotting
        WHERE l.id_mhs = ? AND p.pl_id = ?
        ORDER BY l.tanggal_kegiatan DESC
    ";
    $stmtLogs = $pdo->prepare($queryLogs);
    $stmtLogs->execute([$id_mhs, $pl_id]);
    $logbooks = $stmtLogs->fetchAll();
    $totalLogs = count($logbooks);

    // Panggil View
    require_once __DIR__ . '/../../views/pl/mahasiswa_detail.php';
}

// ==========================================
// FUNGSI UNTUK HALAMAN FORM PENILAIAN (PL)
// ==========================================
function nilaiLogbook() {
    requireRole('pembimbing_lapangan');
    $pdo = getDB();
    
    // Ambil ID Logbook dari URL
    $id_logbook = $_GET['id'] ?? null;
    if (!$id_logbook) {
        header("Location: /WPPL-kelompok5-develop/pl/logbook/validasi");
        exit;
    }

    // Ambil detail logbook beserta nama mahasiswa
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
        die("Data logbook tidak ditemukan.");
    }

    // Panggil View
    require_once __DIR__ . '/../../views/pl/logbook/nilai.php';
}

// ==========================================
// PERBARUI FUNGSI VERIFY() ANDA MENJADI INI:
// ==========================================
function verify() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $id_logbook = $_POST['id_logbook'];
        $status     = $_POST['status']; // 'disetujui' atau 'ditolak'
        $catatan_pl = $_POST['catatan_pl'] ?? '';

        try {
            // Coba update status beserta catatan evaluasinya
            $stmt = $pdo->prepare("UPDATE logbook SET verif_pl = ?, catatan_pl = ? WHERE id_logbook = ?");
            $stmt->execute([$status, $catatan_pl, $id_logbook]);
        } catch (Exception $e) {
            // Fallback: Jika tabel logbook Anda belum punya kolom 'catatan_pl'
            $stmt = $pdo->prepare("UPDATE logbook SET verif_pl = ? WHERE id_logbook = ?");
            $stmt->execute([$status, $id_logbook]);
        }
    }
    // Kembali ke antrean validasi
    header("Location: /WPPL-kelompok5-develop/pl/logbook/validasi");
    exit;
}