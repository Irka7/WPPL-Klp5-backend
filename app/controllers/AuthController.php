<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';

// BUNGKUS LOGIKA LOGIN KE DALAM FUNGSI INI
function login() {
    // Generate CSRF token jika belum ada
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Kalau sudah login, langsung redirect ke dashboard
    if (isLoggedIn()) {
        redirectToDashboard(currentRole());
    }

    $error = '';

    // Proses form login
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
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
                    $nama = getNamaByRole($pdo, $user['id_user'], $user['role']);
                    loginUser($user, $nama);
                    redirectToDashboard($user['role']);
                }
            }
        }
    }

    // // Proses form Registrasi PL
    // if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'register') {
    //     $pdo = getDB();
    //     $nama     = trim($_POST['nama'] ?? '');
    //     $instansi = trim($_POST['instansi'] ?? '');
    //     $jabatan  = trim($_POST['jabatan'] ?? '');
    //     $no_hp    = trim($_POST['no_hp'] ?? '');
    //     $email    = trim($_POST['email'] ?? '');
    //     $password = $_POST['password'] ?? '';

    //     if (empty($nama) || empty($email) || empty($password)) {
    //         header("Location: ../../views/auths/register.php?error=Data wajib diisi");
    //         exit;
    //     }

    //     try {
    //         $pdo->beginTransaction();
    //         $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    //         $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'pembimbing_lapangan')");
    //         $stmtUser->execute([$email, $hashed_password]);
            
    //         $id_user = $pdo->lastInsertId();
    //         $stmtPL = $pdo->prepare("INSERT INTO pembimbing_lapangan (id_user, nama, instansi, jabatan, no_hp) VALUES (?, ?, ?, ?, ?)");
    //         $stmtPL->execute([$id_user, $nama, $instansi, $jabatan, $no_hp]);

    //         $pdo->commit();
    //         header("Location: /WPPL-kelompok5-develop/login?success=Registrasi Berhasil");
    //         exit;
    //     } catch (Exception $e) {
    //         $pdo->rollBack();
    //         header("Location: ../../views/auths/register.php?error=Registrasi Gagal");
    //         exit;
    //     }
    // }

    // Tampilkan halaman login
    require_once __DIR__ . '/../../views/auths/login.php';
}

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
    $base_url = '/WPPL-kelompok5-develop'; 
    $routes = [
        'mahasiswa'           => $base_url . '/mahasiswa/dashboard',
        'dosen'               => $base_url . '/dosen/dashboard',
        'pembimbing_lapangan' => $base_url . '/pl/dashboard',
        'admin'               => $base_url . '/admin/dashboard',
    ];
    $url = $routes[$role] ?? $base_url . '/login';
    header("Location: $url");
    exit;
}

function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: /WPPL-kelompok5-develop/login");
    exit(); 
}