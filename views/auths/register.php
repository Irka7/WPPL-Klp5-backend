<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembimbing Lapangan - E-Logbook JTI</title>
    <link rel="stylesheet" href="../../public/css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-side-image">
            <div class="image-overlay-text">
                <h1>JTI Polije</h1>
                <p>Sistem Informasi E-Logbook Magang</p>
            </div>
        </div>

        <div class="login-side-form">
            <div class="form-wrapper">
                <h2 class="brand-title">Registrasi Pembimbing</h2>
                <p class="brand-subtitle">Khusus untuk Pembimbing Lapangan di Instansi/Perusahaan</p>

                <form action="../../app/controllers/AuthController.php?action=register" method="POST">
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="text" name="instansi" placeholder="Instansi" required>
    <input type="text" name="jabatan" placeholder="Jabatan">
    <input type="text" name="no_hp" placeholder="No HP">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    
    <button type="submit">Daftar</button>
</form>

                <div class="footer-link">
                    Sudah memiliki akun? <a href="login.php">Login di sini</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>