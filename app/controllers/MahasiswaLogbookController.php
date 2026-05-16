<?php
require_once 'app/helpers/auth.php';

// Pastikan hanya mahasiswa yang bisa mengakses ini
requireRole('mahasiswa');

function index() {
    $pdo = getDB();
    $user = currentUser();
    
    // 1. Cari id_mhs berdasarkan id_user yang sedang login
    $stmtMhs = $pdo->prepare("SELECT id_mhs FROM mahasiswa WHERE id_user = ?");
    $stmtMhs->execute([$user['id_user']]);
    $mhs = $stmtMhs->fetch();
    $id_mhs = $mhs['id_mhs'] ?? null;

    // 2. Cari id_plotting aktif untuk mahasiswa ini
    $id_plotting = null;
    $dosen_nama = 'Belum diplot';
    $pl_nama = 'Belum diplot';

    if ($id_mhs) {
        $stmtPlot = $pdo->prepare("
            SELECT p.id_plotting, d.nama AS nama_dosen, pl.nama AS nama_pl 
            FROM plotting p
            JOIN dosen d ON p.id_dosen = d.id_dosen
            JOIN pembimbing_lapangan pl ON p.pl_id = pl.pl_id
            WHERE p.id_mhs = ?
            ORDER BY p.id_plotting DESC LIMIT 1
        ");
        $stmtPlot->execute([$id_mhs]);
        $plot = $stmtPlot->fetch();
        
        if ($plot) {
            $id_plotting = $plot['id_plotting'];
            $dosen_nama  = $plot['nama_dosen'];
            $pl_nama     = $plot['nama_pl'];
        }

        // 3. Ambil riwayat logbook mahasiswa ini
        $stmtLog = $pdo->prepare("SELECT * FROM logbook WHERE id_mhs = ? ORDER BY tanggal_kegiatan DESC, id_logbook DESC");
        $stmtLog->execute([$id_mhs]);
        $logbooks = $stmtLog->fetchAll();
    } else {
        $logbooks = [];
    }

    // Variabel untuk Layout
    $title = "Dashboard Mahasiswa | E-Logbook";
    $activePage = "dashboard";

    // Panggil View
    require_once 'views/mahasiswa/dashboard.php';
}

// function create() {
//     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//         $pdo = getDB();
//         $user = currentUser();

//         // 1. Panggil file upload.php yang baru saja kita isi
//         require_once __DIR__ . '/../helpers/upload.php';

//         $stmtMhs = $pdo->prepare("SELECT id_mhs FROM mahasiswa WHERE id_user = ?");
//         $stmtMhs->execute([$user['id_user']]);
//         $id_mhs = $stmtMhs->fetchColumn();

//         $id_plotting      = $_POST['id_plotting'];
//         $tanggal_kegiatan = $_POST['tanggal_kegiatan'];
//         $kegiatan         = trim($_POST['kegiatan']);
        
//         $verif_pl = 'pending';
//         $verif_dp = 'pending';

//         // 2. Gunakan Helper Upload
//         // Kita arahkan targetnya ke folder public/uploads/foto_bukti/ sesuai kodemu
//         $targetDir = __DIR__ . '/../../public/uploads/foto_bukti';
        
//         // Panggil fungsi uploadImage dari helpers
//         $foto_bukti = uploadImage('foto_bukti', $targetDir);

//         if ($id_mhs && $id_plotting) {
//             try {
//                 $stmt = $pdo->prepare("
//                     INSERT INTO logbook (id_mhs, id_plotting, kegiatan, foto_bukti, verif_pl, verif_dp, tanggal_kegiatan) 
//                     VALUES (?, ?, ?, ?, ?, ?, ?)
//                 ");
//                 $stmt->execute([$id_mhs, $id_plotting, $kegiatan, $foto_bukti, $verif_pl, $verif_dp, $tanggal_kegiatan]);
//             } catch (Exception $e) {
//                 // Log error
//             }
//         }
//     }
//     header("Location: /WPPL-kelompok5-develop/mahasiswa/dashboard");
//     exit;
// }

// ==========================================
// 2. FUNGSI UNTUK FORM INPUT (CREATE)
// ==========================================
function create() {
    requireRole('mahasiswa');
    $pdo = getDB();
    $user = currentUser();
    
    // 1. Ambil id_mhs
    $stmtMhs = $pdo->prepare("SELECT id_mhs FROM mahasiswa WHERE id_user = ?");
    $stmtMhs->execute([$user['id'] ?? $user['id_user']]);
    $mhs = $stmtMhs->fetch();
    
    if (!$mhs) {
        die("Data profil mahasiswa tidak ditemukan!");
    }
    $id_mhs = $mhs['id_mhs'];

    $error = '';
    $success = '';

    // 2. CEK PLOTTING: Ambil id_plotting untuk mahasiswa ini
    $stmtPlot = $pdo->prepare("SELECT id_plotting FROM plotting WHERE id_mhs = ? ORDER BY id_plotting DESC LIMIT 1");
    $stmtPlot->execute([$id_mhs]);
    $plotData = $stmtPlot->fetch();

    $id_plotting = null;
    if (!$plotData) {
        $error = "Anda belum di-ploting dengan Dosen/Pembimbing Lapangan oleh Admin. Anda belum bisa mengisi logbook.";
    } else {
        $id_plotting = $plotData['id_plotting'];
    }

    // 3. PROSES KETIKA FORM DISUBMIT
    // Pastikan form hanya diproses jika mahasiswa sudah punya id_plotting (tidak ada error di awal)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
        $tanggal = $_POST['tanggal_kegiatan'] ?? '';
        $kegiatan = $_POST['kegiatan'] ?? '';
        $deskripsi = $_POST['deskripsi'] ?? '';

        // --- TAMBAHKAN VALIDASI DESKRIPSI DI SINI ---
        if (strlen(trim($deskripsi)) < 50) {
            $error = "Deskripsi kegiatan terlalu pendek! Harap jelaskan kegiatan Anda minimal 50 karakter.";
        }
        
        $foto_bukti = '';
        
        // --- AWAL PERUBAHAN ---
        // CEK APAKAH FILE DIUPLOAD (WAJIB)
        if (!isset($_FILES['foto_bukti']) || $_FILES['foto_bukti']['error'] === UPLOAD_ERR_NO_FILE) {
            $error = "Foto bukti kegiatan wajib diupload!";
        } 
        // JIKA ADA FILE YANG DIUPLOAD, PROSES VALIDASINYA
        elseif ($_FILES['foto_bukti']['error'] === UPLOAD_ERR_OK) {
            
            // Validasi Ukuran File (Maksimal 5MB)
            $max_size = 5 * 1024 * 1024; // 5 MB dalam Bytes
            if ($_FILES['foto_bukti']['size'] > $max_size) {
                $error = "Ukuran file terlalu besar! Maksimal ukuran file adalah 5MB.";
            }

            // Validasi Format/Ekstensi File (JPG, JPEG, PNG, PDF)
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];
            $file_extension = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
            
            if (empty($error) && !in_array($file_extension, $allowed_extensions)) {
                $error = "Format file tidak valid! Harap upload file dengan format JPG, PNG, atau PDF.";
            }

            // Jika lolos validasi ukuran dan format, lakukan upload
            if (empty($error)) {
                $tmp_name = $_FILES['foto_bukti']['tmp_name'];
                $file_name = time() . '_' . basename($_FILES['foto_bukti']['name']);
                $upload_dir = __DIR__ . '/../../public/uploads/foto_bukti/';
                
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $target_file = $upload_dir . $file_name;
                if (move_uploaded_file($tmp_name, $target_file)) {
                    $foto_bukti = $file_name;
                } else {
                    $error = "Gagal mengupload foto bukti ke server.";
                }
            }
        } else {
            // Menangkap error upload lain (misalnya file rusak saat dikirim)
            $error = "Terjadi kesalahan saat memproses file upload.";
        }
        // --- AKHIR PERUBAHAN ---

        if (empty($error)) {
            try {
                // UPDATE: Tambahkan id_plotting ke query INSERT
                $sql = "INSERT INTO logbook (id_mhs, id_plotting, tanggal_kegiatan, kegiatan, deskripsi, foto_bukti, verif_pl, verif_dp) 
                        VALUES (?, ?, ?, ?, ?, ?, 'pending', 'pending')";
                $stmt = $pdo->prepare($sql);
                // UPDATE: Sertakan variabel $id_plotting
                $stmt->execute([$id_mhs, $id_plotting, $tanggal, $kegiatan, $deskripsi, $foto_bukti]);
                
                $success = "Logbook berhasil disimpan!";
            } catch (PDOException $e) {
                $error = "Gagal menyimpan data: " . $e->getMessage();
            }
        }
    }

    // Panggil View Create
    require_once __DIR__ . '/../../views/mahasiswa/logbook/create.php';
}

// ==========================================
// 3. FUNGSI UNTUK RIWAYAT LOGBOOK (HISTORY)
// ==========================================
function history() {
    requireRole('mahasiswa');
    $pdo = getDB();
    $user = currentUser();

    // 1. Ambil id_mhs
    $stmtMhs = $pdo->prepare("SELECT id_mhs FROM mahasiswa WHERE id_user = ?");
    $stmtMhs->execute([$user['id'] ?? $user['id_user']]);
    $mhs = $stmtMhs->fetch();

    if (!$mhs) {
        die("Data profil mahasiswa tidak ditemukan!");
    }
    $id_mhs = $mhs['id_mhs'];

    // 2. Statistik (Berdasarkan enum database Anda: pending, disetujui, ditolak)
    $stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ?");
    $stmtTotal->execute([$id_mhs]);
    $totalInput = $stmtTotal->fetchColumn();

    $stmtDisetujui = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ? AND (verif_pl = 'disetujui' AND verif_dp = 'disetujui')");
    $stmtDisetujui->execute([$id_mhs]);
    $totalDisetujui = $stmtDisetujui->fetchColumn();

    $stmtMenunggu = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ? AND (verif_pl = 'pending' OR verif_dp = 'pending')");
    $stmtMenunggu->execute([$id_mhs]);
    $totalMenunggu = $stmtMenunggu->fetchColumn();

    $stmtRevisi = $pdo->prepare("SELECT COUNT(*) FROM logbook WHERE id_mhs = ? AND (verif_pl = 'ditolak' OR verif_dp = 'ditolak')");
    $stmtRevisi->execute([$id_mhs]);
    $totalRevisi = $stmtRevisi->fetchColumn();

    // 3. Ambil Semua Data Logbook milik Mahasiswa tersebut
    $stmtLogs = $pdo->prepare("SELECT * FROM logbook WHERE id_mhs = ? ORDER BY tanggal_kegiatan DESC");
    $stmtLogs->execute([$id_mhs]);
    $logbooks = $stmtLogs->fetchAll();

    // 4. Panggil View
    require_once __DIR__ . '/../../views/mahasiswa/logbook/index.php';
}

// ==========================================
// 4. FUNGSI UNTUK PROFIL MAHASISWA
// ==========================================
function profile() {
    requireRole('mahasiswa');
    $pdo = getDB();
    $user = currentUser();

    // 1. Ambil data mahasiswa & email (Join dengan tabel users)
    $stmtMhs = $pdo->prepare("
        SELECT m.*, u.email 
        FROM mahasiswa m 
        JOIN users u ON m.id_user = u.id_user 
        WHERE m.id_user = ?
    ");
    $stmtMhs->execute([$user['id'] ?? $user['id_user']]);
    $mhs = $stmtMhs->fetch();

    if (!$mhs) {
        die("Data profil mahasiswa tidak ditemukan!");
    }
    $id_mhs = $mhs['id_mhs'];

    // 2. Ambil data Plotting (Instansi, Pembimbing Lapangan, Dosen Pembimbing)
    $stmtPlot = $pdo->prepare("
        SELECT p.id_plotting, pl.instansi, pl.nama as nama_pl, d.nama as nama_dosen
        FROM plotting p
        LEFT JOIN pembimbing_lapangan pl ON p.pl_id = pl.pl_id
        LEFT JOIN dosen d ON p.id_dosen = d.id_dosen
        WHERE p.id_mhs = ? 
        ORDER BY p.id_plotting DESC LIMIT 1
    ");
    $stmtPlot->execute([$id_mhs]);
    $plotting = $stmtPlot->fetch();

    // 3. Panggil View
    require_once __DIR__ . '/../../views/mahasiswa/profil.php';
}