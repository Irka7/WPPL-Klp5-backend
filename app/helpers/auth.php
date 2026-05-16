<?php
// Pastikan session sudah menyala
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengecek apakah ada data user di session
function isLoggedIn() {
    return isset($_SESSION['user']);
}

// Mengambil role user yang sedang login
function currentRole() {
    return $_SESSION['user']['role'] ?? null;
}

// Menyimpan data saat login berhasil (dipanggil di AuthController)
function loginUser($user, $nama) {
    $_SESSION['user'] = [
        'id_user' => $user['id_user'],
        'email'   => $user['email'],
        'role'    => $user['role'],
        'nama'    => $nama
    ];
}

// ----------------------------------------------------
// INI ADALAH FUNGSI UNTUK MEMAKSA REDIRECT KE LOGIN
// ----------------------------------------------------
function requireAuth() {
    if (!isLoggedIn()) {
        // Jika belum login, tendang ke halaman login
        header("Location: /WPPL-kelompok5-develop/login");
        exit;
    }
}

// Fungsi untuk membatasi akses berdasarkan role (misal: hanya admin)
function requireRole($role) {
    // 1. Pastikan dia sudah login dulu
    requireAuth(); 

    // 2. Pastikan role-nya sesuai
    if (currentRole() !== $role) {
        // Jika login tapi bukan admin, hentikan akses
        http_response_code(403);
        die("<h1>403 Forbidden</h1><p>Akses ditolak. Anda bukan " . htmlspecialchars($role) . ".</p>");
    }
}

// (Opsional) Mengambil seluruh data user yang login
function currentUser() {
    return $_SESSION['user'] ?? null;
}