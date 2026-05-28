<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $captcha_input = $_POST['captcha'];
    
    if ($captcha_input != $_SESSION['captcha']) {
        $error = "CAPTCHA salah!";
    } 
    elseif (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } elseif (strlen($password) < 4) {
        $error = "Password minimal 4 karakter!";
    } elseif ($password != $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username '$username' sudah digunakan! Silakan pilih username lain.";
        } else {
            $hashed_password = md5($password);
            $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', 'buyer')";
            
            if (mysqli_query($conn, $query)) {
                $success = "Pendaftaran berhasil! Silakan login.";
                header("refresh:2; url=login.php");
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Batik Nusantara</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            max-width: 480px;
            width: 100%;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 40px 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease;
        }

        .register-card:hover {
            transform: translateY(-5px);
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            font-size: 64px;
            margin-bottom: 15px;
            animation: wave 2s ease-in-out infinite;
        }

        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(10deg); }
            75% { transform: rotate(-10deg); }
        }

        .register-header h1 {
            font-size: 28px;
            color: #1a1a2e;
        }

        .register-header h1 span {
            color: #e94560;
        }

        .register-header p {
            color: #666;
            font-size: 14px;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-style: normal;
            font-size: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.1);
        }

        .captcha-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
        }

        .captcha-box {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            padding: 12px 20px;
            border-radius: 12px;
            text-align: center;
            flex: 1;
            font-family: 'Courier New', monospace;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 8px;
            color: white;
        }

        .refresh-captcha {
            background: #f0f0f0;
            border: none;
            padding: 12px 18px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 20px;
            transition: all 0.3s;
        }

        .refresh-captcha:hover {
            background: #e0e0e0;
            transform: rotate(15deg);
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
        }

        /* Link kembali ke beranda */
        .back-home {
            text-align: center;
            margin-top: 15px;
        }

        .back-home a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s;
        }

        .back-home a:hover {
            color: #e94560;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .login-link a {
            color: #e94560;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .requirements {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 12px;
            color: #666;
        }

        .requirements ul {
            margin-left: 20px;
            margin-top: 5px;
        }

        .requirements li {
            margin: 3px 0;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        .alert-success {
            background: #d1fae5;
            color: #059669;
            border-left: 4px solid #059669;
        }

        .role-badge {
            background: #e94560;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin-top: 10px;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 30px 20px;
            }
            
            .register-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <!-- ========== TOMBOL KEMBALI KE BERANDA ========== -->
            <div class="back-home">
                <a href="index.php">
                    ← Kembali ke Beranda
                </a>
            </div>

            <div class="register-header">
                <div class="logo-icon">🦋</div>
                <h1>Daftar <span>Akun Baru</span></h1>
                <p>Bergabunglah untuk berbelanja batik</p>
                <div class="role-badge">🛍️ Registrasi sebagai Pembeli</div>
            </div>

            <?php if($error): ?>
                <div class="alert alert-error">
                    <span>⚠️</span>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success">
                    <span>✅</span>
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <div class="requirements">
                <strong>📋 Persyaratan:</strong>
                <ul>
                    <li>Username minimal 3 karakter</li>
                    <li>Password minimal 4 karakter</li>
                    <li>Password dan konfirmasi harus sama</li>
                    <li>Anda akan terdaftar sebagai <strong>Pembeli</strong> (bukan Admin)</li>
                </ul>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>👤 Username</label>
                    <div class="input-icon">
                        <i>👤</i>
                        <input type="text" name="username" placeholder="Minimal 3 karakter" required autocomplete="off">
                    </div>
                </div>

                <div class="form-group">
                    <label>🔒 Password</label>
                    <div class="input-icon">
                        <i>🔒</i>
                        <input type="password" name="password" placeholder="Minimal 4 karakter" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>✓ Konfirmasi Password</label>
                    <div class="input-icon">
                        <i>✓</i>
                        <input type="password" name="confirm_password" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>🔐 Verifikasi Keamanan</label>
                    <div class="captcha-container">
                        <div class="captcha-box">
                            <span id="captchaText"></span>
                        </div>
                        <button type="button" class="refresh-captcha" onclick="refreshCaptcha()">
                            🔄
                        </button>
                    </div>
                    <input type="text" name="captcha" placeholder="Masukkan 4 karakter di atas" maxlength="4" required autocomplete="off" style="margin-top: 12px; width: 100%; padding: 12px; border-radius: 12px; border: 2px solid #e0e0e0;">
                </div>

                <button type="submit" class="btn-register">📝 Daftar Sekarang</button>
            </form>

            <div class="login-link">
                <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
            </div>
        </div>
    </div>

    <script>
        let currentCaptcha = '';
        
        function generateCaptcha() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let captcha = '';
            for(let i = 0; i < 4; i++) {
                captcha += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return captcha;
        }
        
        function updateCaptchaDisplay() {
            currentCaptcha = generateCaptcha();
            document.getElementById('captchaText').textContent = currentCaptcha;
            fetch('../includes/save_captcha.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'captcha=' + encodeURIComponent(currentCaptcha)
            }).catch(err => console.log('CAPTCHA saved via session'));
        }
        
        function refreshCaptcha() {
            updateCaptchaDisplay();
            const captchaBox = document.querySelector('.captcha-box');
            captchaBox.style.transform = 'scale(0.95)';
            setTimeout(() => {
                captchaBox.style.transform = 'scale(1)';
            }, 150);
        }
        
        updateCaptchaDisplay();
    </script>
</body>
</html>