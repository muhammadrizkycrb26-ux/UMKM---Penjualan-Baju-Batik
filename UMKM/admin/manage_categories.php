<?php
require_once '../includes/session.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();
require_once '../config/database.php';

$error = '';
$success = '';

// ==========================================
// PROSES TAMBAH KATEGORI
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));

    if (empty($name)) {
        $error = "Nama kategori tidak boleh kosong!";
    } else {
        // Cek duplikat
        $check = mysqli_query($conn, "SELECT id FROM categories WHERE name = '$name'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Kategori '$name' sudah ada!";
        } else {
            $query = "INSERT INTO categories (name) VALUES ('$name')";
            if (mysqli_query($conn, $query)) {
                header("Location: manage_categories.php?success=add");
                exit();
            } else {
                $error = "Gagal menambah kategori: " . mysqli_error($conn);
            }
        }
    }
}

// ==========================================
// PROSES EDIT KATEGORI
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_category'])) {
    $id = (int) $_POST['id'];
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));

    if (empty($name)) {
        $error = "Nama kategori tidak boleh kosong!";
    } else {
        // Cek duplikat (kecuali dirinya sendiri)
        $check = mysqli_query($conn, "SELECT id FROM categories WHERE name = '$name' AND id != $id");
        if (mysqli_num_rows($check) > 0) {
            $error = "Kategori '$name' sudah ada!";
        } else {
            $query = "UPDATE categories SET name = '$name' WHERE id = $id";
            if (mysqli_query($conn, $query)) {
                header("Location: manage_categories.php?success=edit");
                exit();
            } else {
                $error = "Gagal update kategori: " . mysqli_error($conn);
            }
        }
    }
}

// ==========================================
// PROSES HAPUS KATEGORI
// ==========================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // Cek apakah kategori digunakan oleh produk
    $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE category_id = $id");
    $used = mysqli_fetch_assoc($check);

    if ($used['total'] > 0) {
        $error = "Kategori tidak bisa dihapus! Masih digunakan oleh " . $used['total'] . " produk.";
    } else {
        mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
        header("Location: manage_categories.php?success=delete");
        exit();
    }
}

// ==========================================
// AMBIL SEMUA KATEGORI
// ==========================================
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Batik Nusantara</title>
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
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Header */
        .page-header {
            background: white;
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .page-header h2 {
            color: #1a1a2e;
            font-size: 24px;
        }

        .page-header h2 span {
            color: #e94560;
        }

        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            z-index: 1000;
            animation: slideIn 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .toast-success {
            background: linear-gradient(135deg, #4CAF50, #45a049);
        }

        .toast-error {
            background: linear-gradient(135deg, #f44336, #da190b);
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .form-card h3 {
            color: #1a1a2e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e94560;
            display: inline-block;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            max-width: 400px;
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

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        .table-header {
            margin-bottom: 20px;
        }

        .table-header h3 {
            color: #1a1a2e;
            font-size: 20px;
        }

        .category-table {
            width: 100%;
            border-collapse: collapse;
        }

        .category-table th,
        .category-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .category-table th {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            font-weight: 600;
        }

        .category-table tr:hover {
            background: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            background: #2196F3;
            color: white;
            padding: 6px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
        }

        .btn-edit:hover {
            background: #0b7dda;
            transform: scale(1.05);
        }

        .btn-delete {
            background: #f44336;
            color: white;
            padding: 6px 15px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s;
        }

        .btn-delete:hover {
            background: #da190b;
            transform: scale(1.05);
        }

        /* Modal Edit */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            padding: 30px;
            max-width: 450px;
            width: 90%;
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e94560;
        }

        .modal-header h3 {
            color: #1a1a2e;
            font-size: 20px;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .modal-close:hover {
            color: #e94560;
        }

        .modal-body {
            margin-bottom: 25px;
        }

        .modal-body label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .modal-body input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
        }

        .modal-body input:focus {
            outline: none;
            border-color: #e94560;
        }

        .modal-footer {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-cancel {
            background: #f0f0f0;
            color: #666;
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        .info-footer {
            background: linear-gradient(135deg, #e3f2fd, #bbdef5);
            border-radius: 15px;
            padding: 15px 20px;
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .action-buttons {
                flex-direction: column;
                gap: 8px;
            }

            .btn-edit,
            .btn-delete {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h2>📁 <span>Kelola Kategori</span> Produk</h2>
            <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
        </div>

        <!-- Toast Notifikasi -->
        <?php if (isset($_GET['success'])): ?>
            <?php if ($_GET['success'] == 'add'): ?>
                <div class="toast toast-success" id="toast">✅ Kategori berhasil ditambahkan!</div>
            <?php elseif ($_GET['success'] == 'edit'): ?>
                <div class="toast toast-success" id="toast">✏️ Kategori berhasil diubah!</div>
            <?php elseif ($_GET['success'] == 'delete'): ?>
                <div class="toast toast-success" id="toast">🗑️ Kategori berhasil dihapus!</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="toast toast-error" id="toast">❌ <?= $error ?></div>
        <?php endif; ?>

        <!-- Form Tambah Kategori -->
        <div class="form-card">
            <h3>➕ Tambah Kategori Baru</h3>
            <form method="POST">
                <div class="form-group">
                    <label>📝 Nama Kategori</label>
                    <input type="text" name="name" placeholder="Masukkan nama kategori baru" required
                        autocomplete="off">
                </div>
                <button type="submit" name="add_category" class="btn-submit">💾 Simpan Kategori</button>
            </form>
        </div>

        <!-- Tabel Daftar Kategori -->
        <div class="table-container">
            <div class="table-header">
                <h3>📋 Daftar Kategori</h3>
            </div>

            <table class="category-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($categories) > 0): ?>
                        <?php $no = 1;
                        while ($row = mysqli_fetch_assoc($categories)): ?>
                            <tr>
                                <td style="text-align: center"><?= $no++ ?></td>
                                <td><strong>🦋 <?= htmlspecialchars($row['name']) ?></strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit"
                                            onclick="openEditModal(<?= $row['id'] ?>, '<?= addslashes($row['name']) ?>')">✏️
                                            Edit</button>
                                        <button class="btn-delete"
                                            onclick="confirmDelete(<?= $row['id'] ?>, '<?= addslashes($row['name']) ?>')">🗑️
                                            Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 40px; color: #999;">
                                📭 Belum ada kategori. Silakan tambah kategori baru di atas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="info-footer">
            💡 <strong>Informasi:</strong> Kategori yang sudah digunakan oleh produk tidak bisa dihapus. Anda dapat
            mengedit nama kategori kapan saja.
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>✏️ Edit Kategori</h3>
                <button class="modal-close" onclick="closeEditModal()">&times;</button>
            </div>
            <form method="POST" id="editForm">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <label>📝 Nama Kategori</label>
                    <input type="text" name="name" id="edit_name" required autocomplete="off">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                    <button type="submit" name="edit_category" class="btn-save">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toast auto hilang
        const toast = document.getElementById('toast');
        if (toast) {
            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(() => {
                    const url = new URL(window.location.href);
                    url.searchParams.delete('success');
                    window.history.replaceState({}, document.title, url.pathname);
                }, 300);
            }, 3000);
        }

        // Modal Edit
        const editModal = document.getElementById('editModal');
        const editId = document.getElementById('edit_id');
        const editName = document.getElementById('edit_name');

        function openEditModal(id, name) {
            editId.value = id;
            editName.value = name;
            editModal.style.display = 'flex';
            editName.focus();
        }

        function closeEditModal() {
            editModal.style.display = 'none';
        }

        // Konfirmasi Hapus
        function confirmDelete(id, name) {
            if (confirm(`⚠️ Apakah Anda yakin ingin menghapus kategori "${name}"?\n\nKategori yang sudah digunakan oleh produk TIDAK BISA dihapus.`)) {
                window.location.href = `?delete=${id}`;
            }
        }

        // Tutup modal klik di luar
        window.onclick = function (event) {
            if (event.target === editModal) {
                closeEditModal();
            }
        }

        // Enter key submit
        editName.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                document.getElementById('editForm').submit();
            }
        });
    </script>
</body>

</html>