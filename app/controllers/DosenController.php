<?php
require_once 'app/helpers/auth.php';
requireRole('admin');

function index() {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT d.*, u.email FROM dosen d JOIN users u ON d.id_user = u.id_user ORDER BY d.id_dosen DESC");
    $dosen = $stmt->fetchAll();

    // Tampilkan pesan error/sukses jika ada dari session (opsional untuk pengembangan ke depan)
    require_once 'views/admin/dosen/index.php';
}

function create() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $nip      = trim($_POST['nip']);
        $nama     = trim($_POST['nama']);
        $email    = trim($_POST['email']);
        $password = password_hash($nip, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();
            
            // 1. Insert ke tabel users
            $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'dosen')");
            $stmtUser->execute([$email, $password]);
            $id_user = $pdo->lastInsertId();

            // 2. Insert ke tabel dosen
            $stmtDosen = $pdo->prepare("INSERT INTO dosen (id_user, nip, nama) VALUES (?, ?, ?)");
            $stmtDosen->execute([$id_user, $nip, $nama]);
            
            $pdo->commit();
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            // --- KITA MUNCULKAN ERRORNYA DI SINI ---
            die("<h1>GAGAL MENYIMPAN DATA!</h1><p>Error dari Database: " . $e->getMessage() . "</p><br><a href='/WPPL-kelompok5-develop/admin/dosen'>Kembali</a>");
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/dosen");
    exit;
}

function edit() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $id_dosen = $_POST['id_dosen']; // Sekarang ID diambil dari input hidden di modal
        $nip    = trim($_POST['nip']);
        $nama   = trim($_POST['nama']);
        $email  = trim($_POST['email']);

        try {
            // Ambil id_user dulu
            $stmt = $pdo->prepare("SELECT id_user FROM dosen WHERE id_dosen = ?");
            $stmt->execute([$id_dosen]);
            $id_user = $stmt->fetchColumn();

            if ($id_user) {
                $pdo->beginTransaction();
                $stmtMhs = $pdo->prepare("UPDATE dosen SET nip = ?, nama = ? WHERE id_dosen = ?");
                $stmtMhs->execute([$nip, $nama, $id_dosen]);

                $stmtUser = $pdo->prepare("UPDATE users SET email = ? WHERE id_user = ?");
                $stmtUser->execute([$email, $id_user]);
                $pdo->commit();
            }
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/dosen");
    exit;
}

function delete() {
    $pdo = getDB();
    $id_dosen = $_GET['id'] ?? null;
    if ($id_dosen) {
        $stmt = $pdo->prepare("SELECT id_user FROM dosen WHERE id_dosen = ?");
        $stmt->execute([$id_dosen]);
        $id_user = $stmt->fetchColumn();
        if ($id_user) {
            $delStmt = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
            $delStmt->execute([$id_user]);
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/dosen");
    exit;
}