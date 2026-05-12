<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';

// Generate CSRF token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Kalau sudah login, langsung redirect ke dashboard
if (isLoggedIn()) {
    redirectToDashboard(currentRole());
}

// Proses form login
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi CSRF
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Request tidak valid. Silakan coba lagi.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Email dan password wajib diisi.';
        } else {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $error = 'Email atau password salah.';
            } else {
                // Ambil nama berdasarkan role
                $nama = getNamaByRole($pdo, $user['id_user'], $user['role']);

                // Set session
                loginUser($user, $nama);

                // Redirect ke dashboard sesuai role
                redirectToDashboard($user['role']);
            }
        }
    }
}

// --- TAMBAHKAN KODE INI DI BARIS 69 ---

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'register') {
    $pdo = getDB();
    
    // Ambil data dari form
    $nama     = trim($_POST['nama'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $jabatan  = trim($_POST['jabatan'] ?? '');
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi sederhana
    if (empty($nama) || empty($email) || empty($password)) {
        header("Location: ../../views/auths/register.php?error=Data wajib diisi");
        exit;
    }

    try {
        $pdo->beginTransaction(); // Transaksi atomik agar data sinkron di 2 tabel

        // 1. Simpan ke tabel users
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'pembimbing_lapangan')");
        $stmtUser->execute([$email, $hashed_password]);
        
        $id_user = $pdo->lastInsertId();

        // 2. Simpan ke tabel pembimbing_lapangan
        $stmtPL = $pdo->prepare("INSERT INTO pembimbing_lapangan (id_user, nama, instansi, jabatan, no_hp) VALUES (?, ?, ?, ?, ?)");
        $stmtPL->execute([$id_user, $nama, $instansi, $jabatan, $no_hp]);

        $pdo->commit();
        header("Location: " . $base_url . "/login?success=Registrasi Berhasil"); // Redirect ke login
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: ../../views/auths/register.php?error=Registrasi Gagal");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'register') {
    $pdo = getDB();
    

    $nama     = trim($_POST['nama'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $jabatan  = trim($_POST['jabatan'] ?? '');
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nama) || empty($email) || empty($password)) {
        header("Location: ../../views/auths/register.php?error=Data wajib diisi");
        exit;
    }

    try {
        $pdo->beginTransaction();

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'pembimbing_lapangan')");
        $stmtUser->execute([$email, $hashed_password]);
        
        $id_user = $pdo->lastInsertId();

        $stmtPL = $pdo->prepare("INSERT INTO pembimbing_lapangan (id_user, nama, instansi, jabatan, no_hp) VALUES (?, ?, ?, ?, ?)");
        $stmtPL->execute([$id_user, $nama, $instansi, $jabatan, $no_hp]);

        $pdo->commit();
        header("Location: " . $base_url . "/login?success=Registrasi Berhasil"); // Redirect ke login
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: ../../views/auths/register.php?error=Registrasi Gagal");
        exit;
    }
}

// Tampilkan halaman login
require_once __DIR__ . '/../../views/auths/login.php';


// ──────────────────────────────────────────
// Helper functions
// ──────────────────────────────────────────

function getNamaByRole(PDO $pdo, int $id_user, string $role): string {
    $queries = [
        'mahasiswa'           => "SELECT nama FROM mahasiswa WHERE id_user = ?",
        'dosen'               => "SELECT nama FROM dosen WHERE id_user = ?",
        'pembimbing_lapangan' => "SELECT nama FROM pembimbing_lapangan WHERE id_user = ?",
        'admin'               => "SELECT nama_admin AS nama FROM admin WHERE id_user = ?",
    ];

    if (!isset($queries[$role])) return 'Pengguna';

    $stmt = $pdo->prepare($queries[$role]);
    $stmt->execute([$id_user]);
    $row = $stmt->fetch();

    return $row['nama'] ?? 'Pengguna';
}

function redirectToDashboard(string $role): void {
    $base_url = '/Elogbook_WP3L'; // Nama folder project
    
    $routes = [
        'mahasiswa'           => $base_url . '/views/mahasiswa/dashboard.php',
        'dosen'               => $base_url . '/views/dosen/dashboard.php',
        'pembimbing_lapangan' => $base_url . '/views/pl/dashboard.php',
        'admin'               => $base_url . '/views/admin/dashboard.php',
    ];

    $url = $routes[$role] ?? $base_url . '/login';
    header("Location: $url");
    exit;
}