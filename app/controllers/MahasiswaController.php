<?php
require_once 'app/helpers/auth.php';
requireRole('admin');

function index() {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT m.*, u.email FROM mahasiswa m JOIN users u ON m.id_user = u.id_user ORDER BY m.id_mhs DESC");
    $mahasiswa = $stmt->fetchAll();

    // Tampilkan pesan error/sukses jika ada dari session (opsional untuk pengembangan ke depan)
    require_once 'views/admin/mahasiswa/index.php';
}

function create() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $nim      = trim($_POST['nim']);
        $nama     = trim($_POST['nama']);
        $prodi    = trim($_POST['prodi']);
        $email    = trim($_POST['email']);
        $password = password_hash($nim, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();
            $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'mahasiswa')");
            $stmtUser->execute([$email, $password]);
            $id_user = $pdo->lastInsertId();

            $stmtMhs = $pdo->prepare("INSERT INTO mahasiswa (id_user, nim, nama, prodi) VALUES (?, ?, ?, ?)");
            $stmtMhs->execute([$id_user, $nim, $nama, $prodi]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            // Jika mau, bisa set session error di sini
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/mahasiswa");
    exit;
}

function edit() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $id_mhs = $_POST['id_mhs']; // Sekarang ID diambil dari input hidden di modal
        $nim    = trim($_POST['nim']);
        $nama   = trim($_POST['nama']);
        $prodi  = trim($_POST['prodi']);
        $email  = trim($_POST['email']);

        try {
            // Ambil id_user dulu
            $stmt = $pdo->prepare("SELECT id_user FROM mahasiswa WHERE id_mhs = ?");
            $stmt->execute([$id_mhs]);
            $id_user = $stmt->fetchColumn();

            if ($id_user) {
                $pdo->beginTransaction();
                $stmtMhs = $pdo->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, prodi = ? WHERE id_mhs = ?");
                $stmtMhs->execute([$nim, $nama, $prodi, $id_mhs]);

                $stmtUser = $pdo->prepare("UPDATE users SET email = ? WHERE id_user = ?");
                $stmtUser->execute([$email, $id_user]);
                $pdo->commit();
            }
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/mahasiswa");
    exit;
}

function delete() {
    $pdo = getDB();
    $id_mhs = $_GET['id'] ?? null;
    if ($id_mhs) {
        $stmt = $pdo->prepare("SELECT id_user FROM mahasiswa WHERE id_mhs = ?");
        $stmt->execute([$id_mhs]);
        $id_user = $stmt->fetchColumn();
        if ($id_user) {
            $delStmt = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
            $delStmt->execute([$id_user]);
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/mahasiswa");
    exit;
}