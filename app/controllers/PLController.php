<?php
require_once 'app/helpers/auth.php';
requireRole('admin');

function index() {
    $pdo = getDB();
    // Ambil data PL digabung dengan email dari tabel users
    $stmt = $pdo->query("SELECT pl.*, u.email FROM pembimbing_lapangan pl JOIN users u ON pl.id_user = u.id_user ORDER BY pl.pl_id DESC");
    $pembimbing = $stmt->fetchAll();

    require_once 'views/admin/pl/index.php';
}

function create() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        
        $nama     = trim($_POST['nama']);
        $instansi = trim($_POST['instansi']);
        $jabatan  = trim($_POST['jabatan']);
        $no_hp    = trim($_POST['no_hp']);
        $email    = trim($_POST['email']);
        
        // Default password untuk PL kita buat sama dengan Nomor HP-nya
        $password = password_hash($no_hp, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();
            
            // 1. Insert ke tabel users
            $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'pembimbing_lapangan')");
            $stmtUser->execute([$email, $password]);
            $id_user = $pdo->lastInsertId();

            // 2. Insert ke tabel pembimbing_lapangan
            $stmtPL = $pdo->prepare("INSERT INTO pembimbing_lapangan (id_user, nama, instansi, jabatan, no_hp) VALUES (?, ?, ?, ?, ?)");
            $stmtPL->execute([$id_user, $nama, $instansi, $jabatan, $no_hp]);
            
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/pl");
    exit;
}

function edit() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        
        $pl_id    = $_POST['pl_id']; // Primary key PL
        $nama     = trim($_POST['nama']);
        $instansi = trim($_POST['instansi']);
        $jabatan  = trim($_POST['jabatan']);
        $no_hp    = trim($_POST['no_hp']);
        $email    = trim($_POST['email']);

        try {
            // Cari id_user dari tabel PL
            $stmt = $pdo->prepare("SELECT id_user FROM pembimbing_lapangan WHERE pl_id = ?");
            $stmt->execute([$pl_id]);
            $id_user = $stmt->fetchColumn();

            if ($id_user) {
                $pdo->beginTransaction();
                
                $stmtPL = $pdo->prepare("UPDATE pembimbing_lapangan SET nama = ?, instansi = ?, jabatan = ?, no_hp = ? WHERE pl_id = ?");
                $stmtPL->execute([$nama, $instansi, $jabatan, $no_hp, $pl_id]);

                $stmtUser = $pdo->prepare("UPDATE users SET email = ? WHERE id_user = ?");
                $stmtUser->execute([$email, $id_user]);
                
                $pdo->commit();
            }
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/pl");
    exit;
}

function delete() {
    $pdo = getDB();
    $pl_id = $_GET['id'] ?? null;
    if ($pl_id) {
        $stmt = $pdo->prepare("SELECT id_user FROM pembimbing_lapangan WHERE pl_id = ?");
        $stmt->execute([$pl_id]);
        $id_user = $stmt->fetchColumn();
        
        if ($id_user) {
            // Karena tabel berelasi, menghapus di tabel 'users' otomatis akan menghapus di 'pembimbing_lapangan' (jika ada ON DELETE CASCADE), 
            // atau jika tidak, kita bisa menghapus users-nya
            $delStmt = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
            $delStmt->execute([$id_user]);
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/pl");
    exit;
}