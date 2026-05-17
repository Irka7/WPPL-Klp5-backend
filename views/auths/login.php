<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Logbook JTI</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="login-container">
        <div class="login-side-image">
            <div class="image-overlay-text">
                <h1>E-Logbook Magang</h1>
                <p>Sistem Informasi Logbook Magang Mahasiswa TIF Polije
                </p>
            </div>
        </div>

        <div class="login-side-form">
            <div class="form-wrapper">
                <div class="brand-header">
                    <h2 class="brand-title">Selamat Datang</h2>
                    <p class="brand-subtitle">Silakan login ke sistem E-Logbook PKL</p>
                </div>
                <?php if (!empty($error)): ?>
    <div style="background-color: #f8d7da; color: #842029; padding: 12px 16px; margin-bottom: 20px; border-radius: 8px; font-size: 14px; font-weight: 600; display: flex; align-items: center; width: 100%; box-sizing: border-box;">
        <i class="bi bi-exclamation-circle-fill" style="margin-right: 8px;"></i> <?= $error ?>
    </div>
<?php endif; ?>
                <form action="" method="POST" class="login-form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>"/>

                    <div class="input-group">
                        <label>Email/Username</label>
                        <input
                          type="email"
                          id="email"
                          name="email"
                          placeholder="email@kampus.ac.id"
                          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                          required
                          autocomplete="email"
                        />
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input
                          type="password"
                          id="password"
                          name="password"
                          placeholder="••••••••"
                          required
                          autocomplete="current-password"
                        />
                    </div>

                    <button type="submit" class="btn-login">Masuk ke Dashboard</button>
                </form>

                <div class="footer-link">
                    Belum punya akun? <a href="register.php">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</html>