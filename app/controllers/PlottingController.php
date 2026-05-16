<?php
require_once 'app/helpers/auth.php';
requireRole('admin');

function index() {
    $pdo = getDB();

    // 1. Ambil Data Plotting untuk Tabel
    $query = "SELECT p.*, m.nama AS nama_mhs, m.nim, d.nama AS nama_dosen, pl.nama AS nama_pl 
              FROM plotting p
              JOIN mahasiswa m ON p.id_mhs = m.id_mhs
              JOIN dosen d ON p.id_dosen = d.id_dosen
              JOIN pembimbing_lapangan pl ON p.pl_id = pl.pl_id
              ORDER BY p.id_plotting DESC";
    $plotting = $pdo->query($query)->fetchAll();

    // 2. Ambil Data untuk Dropdown Modal (Hanya mahasiswa yang belum di-plot bisa ditambahkan di sini)
    // Untuk menyederhanakan, kita ambil semua dulu.
    $mahasiswa = $pdo->query("SELECT id_mhs, nama, nim FROM mahasiswa ORDER BY nama ASC")->fetchAll();
    $dosen     = $pdo->query("SELECT id_dosen, nama FROM dosen ORDER BY nama ASC")->fetchAll();
    $pl        = $pdo->query("SELECT pl_id, nama FROM pembimbing_lapangan ORDER BY nama ASC")->fetchAll();

    require_once 'views/admin/plotting/index.php';
}

function create() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $id_mhs   = $_POST['id_mhs'];
        $id_dosen = $_POST['id_dosen'];
        $pl_id    = $_POST['pl_id'];

        try {
            $stmt = $pdo->prepare("INSERT INTO plotting (id_mhs, id_dosen, pl_id, date_created) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$id_mhs, $id_dosen, $pl_id]);
        } catch (Exception $e) {
            // Log error jika perlu
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/plotting");
    exit;
}

function edit() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = getDB();
        $id_plotting = $_POST['id_plotting'];
        $id_mhs      = $_POST['id_mhs'];
        $id_dosen    = $_POST['id_dosen'];
        $pl_id       = $_POST['pl_id'];

        try {
            $stmt = $pdo->prepare("UPDATE plotting SET id_mhs = ?, id_dosen = ?, pl_id = ? WHERE id_plotting = ?");
            $stmt->execute([$id_mhs, $id_dosen, $pl_id, $id_plotting]);
        } catch (Exception $e) {
            // Log error
        }
    }
    header("Location: /WPPL-kelompok5-develop/admin/plotting");
    exit;
}

function delete() {
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM plotting WHERE id_plotting = ?");
        $stmt->execute([$id]);
    }
    header("Location: /WPPL-kelompok5-develop/admin/plotting");
    exit;
}