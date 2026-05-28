<?php
session_start();
require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $captcha_input = $_POST['captcha'];
    
    // Validasi CAPTCHA
    if ($captcha_input != $_SESSION['captcha']) {
        $error = "CAPTCHA salah!";
    } else {
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: buyer/dashboard.php");
            }
            exit();
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Batik Nusantara</title>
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
            position: relative;
            overflow-x: hidden;
            padding: 20px;
        }

        /* Floating Bubbles */
        .bubble {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            pointer-events: none;
            animation: float 8s infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 450px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 40px 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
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

        .login-header h1 {
            font-size: 28px;
            color: #1a1a2e;
        }

        .login-header h1 span {
            color: #e94560;
        }

        .login-header p {
            color: #666;
            font-size: 14px;
        }

        /* Tombol kembali ke beranda */
        .back-home {
            text-align: center;
            margin-bottom: 20px;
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

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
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

        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .register-link a {
            color: #e94560;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .demo-credentials {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
            border-left: 4px solid #e94560;
        }

        .demo-credentials p {
            font-size: 12px;
            color: #666;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .credential-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .credential-item {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-family: monospace;
            cursor: pointer;
        }

        .credential-item .role {
            color: #e94560;
            font-weight: bold;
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

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<?php
// Generate floating bubbles
for($i = 1; $i <= 15; $i++) {
    $size = rand(20, 100);
    $left = rand(0, 100);
    $duration = rand(6, 15);
    $delay = rand(0, 8);
    echo '<div class="bubble" style="width: ' . $size . 'px; height: ' . $size . 'px; left: ' . $left . '%; bottom: -' . $size . 'px; animation-duration: ' . $duration . 's; animation-delay: ' . $delay . 's;"></div>';
}
?>

<div class="login-container">
    <div class="login-card">
        <!-- ========== TOMBOL KEMBALI KE BERANDA ========== -->
        <div class="back-home">
            <a href="index.php">
                ← Kembali ke Beranda
            </a>
        </div>

        <div class="login-header">
            <div class="logo-icon">🦋</div>
            <h1><span>Batik</span> Nusantara</h1>
            <p>Admin & Customer Management System</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-error">
                <span>⚠️</span>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="loginForm">
            <div class="form-group">
                <label>👤 Username</label>
                <div class="input-icon">
                    <i>👤</i>
                    <input type="text" name="username" id="username" placeholder="Masukkan username" required autocomplete="off">
                </div>
            </div>

            <div class="form-group">
                <label>🔒 Password</label>
                <div class="input-icon">
                    <i>🔒</i>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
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
                <input type="text" name="captcha" id="captchaInput" placeholder="Masukkan 4 karakter di atas" maxlength="4" required autocomplete="off" style="margin-top: 12px; width: 100%; padding: 12px; border-radius: 12px; border: 2px solid #e0e0e0;">
            </div>

            <button type="submit" class="btn-login">
                🚪 Login Sekarang
            </button>
        </form>

        <div class="demo-credentials">
            <p>📋 Demo Akun (Klik untuk isi otomatis)</p>
            <div class="credential-list">
                <div class="credential-item" onclick="fillCredentials('admin', 'admin123')">
                    <span class="role">👑 Admin:</span>
                    <span class="details">admin / admin123</span>
                </div>
                <div class="credential-item" onclick="fillCredentials('buyer1', 'buyer123')">
                    <span class="role">🛒 Pembeli:</span>
                    <span class="details">buyer1 / buyer123</span>
                </div>
            </div>
        </div>

        <!-- ========== LINK REGISTER ========== -->
        <div class="register-link">
            <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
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
        // Simpan ke session melalui AJAX
        fetch('includes/save_captcha.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'captcha=' + encodeURIComponent(currentCaptcha)
        });
    }
    
    function refreshCaptcha() {
        updateCaptchaDisplay();
        const captchaBox = document.querySelector('.captcha-box');
        captchaBox.style.transform = 'scale(0.95)';
        setTimeout(() => {
            captchaBox.style.transform = 'scale(1)';
        }, 150);
    }
    
    function fillCredentials(username, password) {
        document.getElementById('username').value = username;
        document.getElementById('password').value = password;
        
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.style.backgroundColor = '#e8f0fe';
            setTimeout(() => {
                input.style.backgroundColor = 'white';
            }, 500);
        });
    }
    
    updateCaptchaDisplay();
</script>

</body>
</html>