<?php
require_once 'includes/session.php';
require_once 'config/database.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$error = '';
$success = '';

// Ambil data user saat ini
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi username unik (kecuali username sendiri)
    $check_user = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' AND id != $user_id");
    if (mysqli_num_rows($check_user) > 0) {
        $error = "Username '$username' sudah digunakan!";
    }
    // Jika ada isian password
    elseif (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
        // Validasi password lama
        $check_pass = mysqli_query($conn, "SELECT password FROM users WHERE id = $user_id");
        $user_data = mysqli_fetch_assoc($check_pass);

        if (md5($current_password) != $user_data['password']) {
            $error = "Password saat ini salah!";
        } elseif (strlen($new_password) < 4) {
            $error = "Password baru minimal 4 karakter!";
        } elseif ($new_password != $confirm_password) {
            $error = "Konfirmasi password baru tidak cocok!";
        } else {
            $new_password_md5 = md5($new_password);
            $update_query = "UPDATE users SET username = '$username', password = '$new_password_md5' WHERE id = $user_id";

            if (mysqli_query($conn, $update_query)) {
                $_SESSION['username'] = $username;
                $success = "Profil berhasil diperbarui!";
                // Refresh data user
                $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
                $user = mysqli_fetch_assoc($result);
            } else {
                $error = "Gagal update profil: " . mysqli_error($conn);
            }
        }
    }
    // Update hanya username
    else {
        $update_query = "UPDATE users SET username = '$username' WHERE id = $user_id";
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['username'] = $username;
            $success = "Username berhasil diperbarui!";
            $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
            $user = mysqli_fetch_assoc($result);
        } else {
            $error = "Gagal update username: " . mysqli_error($conn);
        }
    }
}

// Tentukan link kembali berdasarkan role
$dashboard_link = ($role == 'admin') ? 'admin/dashboard.php' : 'buyer/dashboard.php';
$role_name = ($role == 'admin') ? 'Administrator' : 'Pembeli';
$role_icon = ($role == 'admin') ? '👑' : '🛍️';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Batik Nusantara</title>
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
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Card Utama */
        .profile-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        /* Header Profil */
        .profile-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .profile-header::before {
            content: '🦋';
            position: absolute;
            font-size: 100px;
            opacity: 0.1;
            right: 20px;
            bottom: -20px;
        }

        .avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 48px;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .profile-header h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .profile-header .role-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-top: 10px;
        }

        /* Body */
        .profile-body {
            padding: 30px;
        }

        /* Info Box */
        .info-box {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-left: 4px solid #e94560;
        }

        .info-icon {
            font-size: 32px;
        }

        .info-content h4 {
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-content p {
            color: #1a1a2e;
            font-weight: 600;
            font-size: 16px;
        }

        /* Alert */
        .alert {
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            color: #059669;
            border-left: 4px solid #059669;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        /* Form */
        .form-section {
            margin-top: 25px;
        }

        .form-title {
            font-size: 18px;
            color: #1a1a2e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e94560;
            display: inline-block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group label i {
            margin-right: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.1);
        }

        /* Tombol */
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-save {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
        }

        .btn-back {
            flex: 1;
            padding: 14px;
            background: #f0f0f0;
            color: #666;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: #e0e0e0;
        }

        /* Note */
        .note {
            background: #fff3cd;
            border-radius: 12px;
            padding: 12px 15px;
            margin-top: 20px;
            font-size: 13px;
            color: #856404;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .profile-body {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .info-box {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="profile-card">
            <!-- Header Profil -->
            <div class="profile-header">
                <div class="avatar">
                    <?= $role_icon ?>
                </div>
                <h2>
                    <?= htmlspecialchars($user['username']) ?>
                </h2>
                <div class="role-badge">
                    <?= $role_icon ?>
                    <?= $role_name ?>
                </div>
            </div>

            <!-- Body -->
            <div class="profile-body">
                <!-- Alert Sukses -->
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <span>✅</span>
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <!-- Alert Error -->
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <span>❌</span>
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- Info Akun -->
                <div class="info-box">
                    <div class="info-icon">📧</div>
                    <div class="info-content">
                        <h4>ID Akun</h4>
                        <p>#
                            <?= $user['id'] ?>
                        </p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">📅</div>
                    <div class="info-content">
                        <h4>Bergabung Sejak</h4>
                        <p>
                            <?= date('d F Y', strtotime($user['created_at'])) ?>
                        </p>
                    </div>
                </div>

                <!-- Form Edit Profil -->
                <div class="form-section">
                    <div class="form-title">✏️ Edit Profil</div>

                    <form method="POST">
                        <div class="form-group">
                            <label>👤 Username</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>"
                                required>
                        </div>

                        <hr style="margin: 20px 0; border: none; border-top: 1px solid #e0e0e0;">

                        <div class="form-title" style="font-size: 16px;">🔐 Ganti Password (Opsional)</div>
                        <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Kosongkan jika tidak ingin
                            mengganti password</p>

                        <div class="form-group">
                            <label>🔒 Password Saat Ini</label>
                            <input type="password" name="current_password" placeholder="Masukkan password saat ini">
                        </div>

                        <div class="form-group">
                            <label>🆕 Password Baru</label>
                            <input type="password" name="new_password" placeholder="Minimal 4 karakter">
                        </div>

                        <div class="form-group">
                            <label>✓ Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" placeholder="Ulangi password baru">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
                            <a href="<?= $dashboard_link ?>" class="btn-back">← Kembali ke Dashboard</a>
                        </div>
                    </form>

                    <div class="note">
                        <span>💡</span>
                        <strong>Catatan:</strong> Username bisa diubah kapan saja. Password hanya akan berubah jika Anda
                        mengisi ketiga kolom password dengan benar.
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>