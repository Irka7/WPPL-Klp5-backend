<?php

function uploadImage($fileInputName, $targetDirectory) {
    // Cek apakah ada file yang diunggah dan tidak ada error
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return ''; // Kembalikan string kosong jika tidak ada file
    }

    $file = $_FILES[$fileInputName];
    $fileName = $file['name'];
    $tmpName = $file['tmp_name'];

    // Ambil ekstensi file dan pastikan huruf kecil semua
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Batasi hanya boleh file gambar
    $allowedExt = ['jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowedExt)) {
        return ''; // Tolak jika bukan gambar
    }

    // Buat folder jika ternyata belum ada (0777 untuk izin tulis di Linux Mint)
    if (!is_dir($targetDirectory)) {
        mkdir($targetDirectory, 0777, true);
    }

    // Buat nama file unik agar tidak tertimpa jika ada file bernama sama
    $newFileName = uniqid('bukti_') . '_' . time() . '.' . $ext;
    $destination = $targetDirectory . '/' . $newFileName;

    // Pindahkan file dari memori sementara ke folder tujuan
    if (move_uploaded_file($tmpName, $destination)) {
        return $newFileName; // Berhasil, kembalikan nama file barunya
    }

    return ''; // Gagal pindah file
}