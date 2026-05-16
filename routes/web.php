<?php
// routes/web.php

function handleRoute($path) {
    // Karena AuthController.php milikmu sudah mengatur logika POST dan tampilan GET,
    // kamu cukup memanggil filenya saja jika URL-nya cocok.
    if ($path == '/login' || $path == '/') {
        require_once 'app/controllers/AuthController.php';
        login();
    }
    // Route untuk Logout
    elseif ($path == '/logout') {
        require_once 'app/controllers/AuthController.php';
        logout(); // Pastikan nama fungsi ini sama dengan yang ada di AuthController.php
    }

    // Admin/Plotting
    elseif ($path == '/admin/plotting') {
        require_once 'app/controllers/PlottingController.php';
        index(); 
    }
    elseif ($path == '/admin/plotting/create') {
        require_once 'app/controllers/PlottingController.php';
        create(); 
    }
    elseif ($path == '/admin/plotting/edit') {
        require_once 'app/controllers/PlottingController.php';
        edit();
    }
    elseif ($path == '/admin/plotting/delete') {
        require_once 'app/controllers/PlottingController.php';
        delete();
    }

    // Admin/Dashboard
    elseif ($path == '/admin/dashboard') {
        require_once 'app/controllers/DashboardController.php';
        dashboard();
    }

    // Admin/Mahasiswa
    elseif ($path == '/admin/mahasiswa') {
        require_once 'app/controllers/MahasiswaController.php';
        index(); // Fungsi untuk menampilkan daftar
    }
    elseif ($path == '/admin/mahasiswa/create') {
        require_once 'app/controllers/MahasiswaController.php';
        create(); // Fungsi untuk menampilkan form dan proses simpan
    }
    elseif ($path == '/admin/mahasiswa/edit') {
        require_once 'app/controllers/MahasiswaController.php';
        edit();
    }
    elseif ($path == '/admin/mahasiswa/delete') {
        require_once 'app/controllers/MahasiswaController.php';
        delete();
    }

    // Admin/Dosen
    elseif ($path == '/admin/dosen') {
        require_once 'app/controllers/DosenController.php';
        index(); // Fungsi untuk menampilkan daftar
    }
    elseif ($path == '/admin/dosen/create') {
        require_once 'app/controllers/DosenController.php';
        create(); // Fungsi untuk menampilkan form dan proses simpan
    }
    elseif ($path == '/admin/dosen/edit') {
        require_once 'app/controllers/DosenController.php';
        edit();
    }
    elseif ($path == '/admin/dosen/delete') {
        require_once 'app/controllers/DosenController.php';
        delete();
    }

    // Admin/PL (Pembimbing Lapangan)
    elseif ($path == '/admin/pl') {
        require_once 'app/controllers/PLController.php';
        index(); 
    }
    elseif ($path == '/admin/pl/create') {
        require_once 'app/controllers/PLController.php';
        create(); 
    }
    elseif ($path == '/admin/pl/edit') {
        require_once 'app/controllers/PLController.php';
        edit();
    }
    elseif ($path == '/admin/pl/delete') {
        require_once 'app/controllers/PLController.php';
        delete();
    }

    // Admin/Monitoring
    elseif ($path == '/admin/monitoring') {
        require_once 'app/controllers/MonitoringController.php';
        indexMonitoring();
    }

    // ==========================================
    // ROUTE MAHASISWA
    // ==========================================
    elseif ($path == '/mahasiswa/dashboard') {
        require_once 'app/controllers/MahasiswaLogbookController.php';
        index(); 
    }
    elseif ($path == '/mahasiswa/logbook/create') {
        require_once 'app/controllers/MahasiswaLogbookController.php';
        create(); 
    }
    elseif ($path == '/mahasiswa/logbook') {
        require_once 'app/controllers/MahasiswaLogbookController.php';
        history(); // Memanggil fungsi history()
    }
    elseif ($path == '/mahasiswa/profil') {
        require_once 'app/controllers/MahasiswaLogbookController.php';
        profile(); 
    }

    // ==========================================
    // ROUTE DOSEN
    // ==========================================
    elseif ($path == '/dosen/dashboard') {
        require_once 'app/controllers/DosenLogbookController.php';
        index(); 
    }
    elseif ($path == '/dosen/logbook/verify') {
        require_once 'app/controllers/DosenLogbookController.php';
        verify(); 
    }
    elseif ($path == '/dosen/logbook') {
        require_once 'app/controllers/DosenLogbookController.php';
        daftarMahasiswa(); 
    }
    elseif ($path == '/dosen/logbook/validasi') {
        require_once 'app/controllers/DosenLogbookController.php';
        validasiLogbook(); 
    }
    elseif ($path == '/dosen/logbook/detail') {
        require_once 'app/controllers/DosenLogbookController.php';
        detailMahasiswa(); 
    }
    elseif ($path == '/dosen/logbook/riwayat') {
        require_once 'app/controllers/DosenLogbookController.php';
        riwayatMahasiswa(); 
    }
    elseif ($path == '/dosen/logbook/nilai') {
        require_once 'app/controllers/DosenLogbookController.php';
        nilaiLogbook(); 
    }

    // ==========================================
    // ROUTE PL
    // ==========================================
    elseif ($path == '/pl/dashboard') {
        require_once 'app/controllers/PLLogbookController.php';
        index(); 
    }
    elseif ($path == '/pl/logbook/verify') {
        require_once 'app/controllers/PLLogbookController.php';
        verify(); 
    }
    // (Di dalam blok pengecekan rute untuk PL)
    elseif ($path == '/pl/mahasiswa') {
        require_once 'app/controllers/PLLogbookController.php';
        daftarMahasiswa();
    }
    elseif ($path == '/pl/logbook/validasi') {
        require_once 'app/controllers/PLLogbookController.php';
        validasi();
    }
    elseif ($path == '/pl/mahasiswa/detail') {
        require_once 'app/controllers/PLLogbookController.php';
        detailMahasiswa();
    }
    elseif ($path == '/pl/logbook/detail') {
        require_once 'app/controllers/PLLogbookController.php';
        detail();
    }
    elseif ($path == '/pl/logbook/nilai') {
        require_once 'app/controllers/PLLogbookController.php';
        nilaiLogbook();
    }

    // Jika route tidak ditemukan
    else {
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "Halaman yang kamu cari tidak ada.";
    }
}