<?php
session_start();

require_once 'config/database.php';
require_once 'routes/web.php';

// Ambil path dari URL
$request_uri = $_SERVER['REQUEST_URI'];
// Hapus nama folder project dari path agar tersisa /login, /dashboard, dll.
$path = str_replace('/WPPL-kelompok5-develop', '', $request_uri);
// Hilangkan query string jika ada (misal /login?error=1 jadi /login)
$path = explode('?', $path)[0];

handleRoute($path);