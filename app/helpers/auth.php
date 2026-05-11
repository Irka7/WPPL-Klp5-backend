<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Ambil data user yang sedang login
function currentUser(): array|null {
    if (!isLoggedIn()) return null;
    return [
        'id_user' => $_SESSION['user_id'],
        'role'    => $_SESSION['role'],
        'nama'    => $_SESSION['nama'] ?? '',
    ];
}

// Ambil role user yang sedang login
function currentRole(): string|null {
    return $_SESSION['role'] ?? null;
}

// Paksa login — redirect ke login jika belum login
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /auth/login.php');
        exit;
    }
}

// Paksa role tertentu — redirect jika role tidak sesuai
function requireRole(string|array $roles): void {
    requireLogin();

    $roles = (array) $roles;
    if (!in_array(currentRole(), $roles)) {
        http_response_code(403);
        die('<h2>403 - Akses Ditolak</h2><p>Kamu tidak punya izin mengakses halaman ini.</p>');
    }
}

// Set session saat login berhasil
function loginUser(array $user, string $nama): void {
    session_regenerate_id(true); // cegah session fixation attack
    $_SESSION['user_id'] = $user['id_user'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['nama']    = $nama;
}

// Hapus session saat logout
function logoutUser(): void {
    session_unset();
    session_destroy();
    header('Location: /auth/login.php');
    exit;
}