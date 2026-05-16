<?php
// Tampilkan error jika ada masalah
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Panggil file koneksi
require_once 'config/database.php';

try {
    // 2. EKSEKUSI FUNGSI getDB() dari database.php
    $db = getDB();

    // Data Admin yang akan diinput
    $email = 'admin@mail.com';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $role = 'admin';
    $nama_admin = 'Administrator Sistem';

    // Mulai Transaksi 
    $db->beginTransaction();

    // Insert ke tabel users
    $queryUser = "INSERT INTO users (email, password, role) VALUES (:email, :password, :role)";
    $stmtUser = $db->prepare($queryUser);
    $stmtUser->execute([
        ':email'    => $email,
        ':password' => $password,
        ':role'     => $role
    ]);

    // Ambil id_user yang baru saja dibuat
    $id_user = $db->lastInsertId();

    // Insert ke tabel admin
    $queryAdmin = "INSERT INTO admin (id_user, nama_admin) VALUES (:id_user, :nama_admin)";
    $stmtAdmin = $db->prepare($queryAdmin);
    $stmtAdmin->execute([
        ':id_user'    => $id_user,
        ':nama_admin' => $nama_admin
    ]);

    // Commit transaksi
    $db->commit();

    echo "<h3>Berhasil!</h3>";
    echo "Admin berhasil dibuat di database. <br>";
    echo "Email: <b>$email</b> <br>";
    echo "Password: <b>admin123</b> <br><br>";
    echo "<span style='color:red;'><b>PENTING: Segera hapus file seed_admin.php ini dari laptop/server Anda!</b></span>";

} catch (PDOException $e) {
    // Rollback jika ada error database
    if (isset($db)) {
        $db->rollBack();
    }
    die("Gagal eksekusi database: " . $e->getMessage());
} catch (Exception $e) {
    // Tangkap error umum lainnya
    die("Terjadi kesalahan: " . $e->getMessage());
}