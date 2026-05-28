<?php
require_once '../includes/session.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();
require_once '../config/database.php';

$id = (int) $_GET['id'];
$error = '';
$success = '';

// Ambil data produk
$query = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header("Location: manage_products.php");
    exit();
}

// Proses update produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url'] ?? '');

    // Proses upload gambar baru
    $image_name = $product['image'];
    $target_dir = "../uploads/";

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Prioritas 1: Upload file baru
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $file_size = $_FILES['image']['size'];
        $file_tmp = $_FILES['image']['tmp_name'];

        if (in_array($file_ext, $allowed)) {
            if ($file_size <= 2 * 1024 * 1024) {
                // Hapus gambar lama jika ada
                if (!empty($product['image']) && file_exists($target_dir . $product['image'])) {
                    unlink($target_dir . $product['image']);
                }

                $image_name = time() . '_' . uniqid() . '.' . $file_ext;
                $destination = $target_dir . $image_name;

                if (!move_uploaded_file($file_tmp, $destination)) {
                    $error = "Gagal mengupload gambar.";
                }
            } else {
                $error = "Ukuran file terlalu besar (maksimal 2MB)";
            }
        } else {
            $error = "Format file tidak didukung. Gunakan: JPG, JPEG, PNG, GIF, WEBP";
        }
    }
    // Prioritas 2: URL gambar
    elseif (!empty($image_url)) {
        // Hapus gambar lama jika ada
        if (!empty($product['image']) && file_exists($target_dir . $product['image'])) {
            unlink($target_dir . $product['image']);
        }
        $image_name = $image_url;
    }
    // Prioritas 3: Hapus gambar jika checkbox dicentang
    elseif (isset($_POST['delete_image']) && $_POST['delete_image'] == 'yes') {
        if (!empty($product['image']) && file_exists($target_dir . $product['image'])) {
            unlink($target_dir . $product['image']);
            $image_name = '';
            $success = "Gambar berhasil dihapus!";
        }
    }

    // Update database
    if (empty($error)) {
        $update_query = "UPDATE products SET 
                        name='$name', 
                        price='$price', 
                        description='$description', 
                        stock='$stock', 
                        image='$image_name' 
                        WHERE id=$id";

        if (mysqli_query($conn, $update_query)) {
            header("Location: manage_products.php?success=update");
            exit();
        } else {
            $error = "Gagal update produk: " . mysqli_error($conn);
        }
    }
}

// Ambil data fresh setelah update
$query = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Batik Nusantara</title>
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

        .edit-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .card-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 25px 30px;
            position: relative;
        }

        .card-header::before {
            content: '🦋';
            position: absolute;
            font-size: 80px;
            opacity: 0.1;
            right: 20px;
            bottom: -10px;
        }

        .card-header h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .card-header p {
            opacity: 0.8;
            font-size: 14px;
        }

        .card-body {
            padding: 30px;
        }

        /* Current Image */
        .current-image-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }

        .current-image-card h4 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .current-image-card img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .delete-image-checkbox {
            margin-top: 15px;
        }

        /* File Upload */
        .file-upload-container {
            border: 2px dashed #ddd;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            background: #fafafa;
        }

        .file-upload-container.drag-over {
            border-color: #e94560;
            background: #fef5f7;
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-choose-area {
            position: relative;
            cursor: pointer;
        }

        .file-choose-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .file-icon {
            font-size: 48px;
        }

        .file-text {
            font-weight: 600;
            color: #333;
            font-size: 16px;
        }

        .file-hint {
            font-size: 12px;
            color: #999;
        }

        .or-divider {
            margin: 15px 0;
            position: relative;
            text-align: center;
        }

        .or-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e0e0e0;
        }

        .or-divider span {
            background: #fafafa;
            padding: 0 15px;
            position: relative;
            color: #999;
            font-size: 12px;
        }

        .url-input {
            margin-top: 15px;
        }

        .url-input input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
        }

        .url-input input:focus {
            outline: none;
            border-color: #e94560;
        }

        .preview-area {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            background: #e8f0fe;
            border-radius: 12px;
            margin-top: 15px;
        }

        .preview-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .preview-info {
            flex: 1;
            text-align: left;
        }

        .preview-name {
            font-weight: 600;
            color: #333;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .preview-size {
            font-size: 12px;
            color: #666;
        }

        .btn-clear {
            background: #f44336;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-clear:hover {
            background: #da190b;
        }

        /* Form */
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

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e94560;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-update {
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

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
        }

        .btn-cancel {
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
        }

        .btn-cancel:hover {
            background: #e0e0e0;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .card-body {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="edit-card">
            <div class="card-header">
                <h2>✏️ Edit Produk</h2>
                <p>Ubah informasi produk batik Anda</p>
            </div>

            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-error">❌ <?= $error ?></div>
                <?php endif; ?>

                <!-- Gambar Saat Ini -->
                <div class="current-image-card">
                    <h4>🖼️ Gambar Saat Ini</h4>
                    <?php if (!empty($product['image']) && file_exists("../uploads/" . $product['image'])): ?>
                        <img src="../uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" id="currentImage">
                    <?php else: ?>
                        <img src="https://placehold.co/150x150/2c3e50/white?text=No+Image" alt="No Image" id="currentImage">
                    <?php endif; ?>
                    <div class="delete-image-checkbox">
                        <label>
                            <input type="checkbox" name="delete_image_check" id="deleteImageCheck" value="yes">
                            🗑️ Hapus gambar ini
                        </label>
                    </div>
                </div>

                <!-- Upload Gambar Baru -->
                <div class="file-upload-container" id="dropZone">
                    <div class="file-choose-area">
                        <input type="file" name="image" id="fileInput" accept="image/*">
                        <div class="file-choose-label">
                            <div class="file-icon">📁</div>
                            <div class="file-text">Klik atau drag & drop gambar baru</div>
                            <div class="file-hint">Format: JPG, PNG, GIF, WEBP (Max 2MB)</div>
                        </div>
                    </div>

                    <div class="or-divider">
                        <span>atau</span>
                    </div>

                    <div class="url-input">
                        <input type="text" name="image_url" id="imageUrl"
                            placeholder="Masukkan URL gambar baru (jika ada)">
                    </div>

                    <div class="preview-area" id="previewArea" style="display: none;">
                        <img id="previewImage" class="preview-img" src="#" alt="Preview">
                        <div class="preview-info">
                            <div class="preview-name" id="previewName"></div>
                            <div class="preview-size" id="previewSize"></div>
                        </div>
                        <button type="button" class="btn-clear" onclick="clearFile()">✖️ Hapus</button>
                    </div>
                </div>

                <form method="POST" enctype="multipart/form-data" id="editForm">
                    <input type="hidden" name="delete_image" id="deleteImageInput" value="">

                    <div class="form-group">
                        <label>📝 Nama Produk</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>💰 Harga</label>
                        <input type="number" name="price" value="<?= $product['price'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>📦 Stok</label>
                        <input type="number" name="stock" value="<?= $product['stock'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>📝 Deskripsi</label>
                        <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-update">💾 Simpan Perubahan</button>
                        <a href="manage_products.php" class="btn-cancel">❌ Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ========== FILE UPLOAD ==========
        const fileInput = document.getElementById('fileInput');
        const dropZone = document.getElementById('dropZone');
        const previewArea = document.getElementById('previewArea');
        const previewImage = document.getElementById('previewImage');
        const previewName = document.getElementById('previewName');
        const previewSize = document.getElementById('previewSize');
        const imageUrl = document.getElementById('imageUrl');
        const currentImage = document.getElementById('currentImage');
        const deleteImageCheck = document.getElementById('deleteImageCheck');
        const deleteImageInput = document.getElementById('deleteImageInput');

        // Handle hapus gambar checkbox
        deleteImageCheck.addEventListener('change', function () {
            deleteImageInput.value = this.checked ? 'yes' : '';
            if (this.checked) {
                currentImage.src = 'https://placehold.co/150x150/2c3e50/white?text=Image+Deleted';
                // Reset file input dan preview
                clearFile();
            } else {
                <?php if (!empty($product['image']) && file_exists("../uploads/" . $product['image'])): ?>
                    currentImage.src = '../uploads/<?= $product['image'] ?>';
                <?php else: ?>
                    currentImage.src = 'https://placehold.co/150x150/2c3e50/white?text=No+Image';
                <?php endif; ?>
            }
        });

        // Fungsi validasi dan preview file
        function handleFile(file) {
            if (!file) return false;

            if (!file.type.startsWith('image/')) {
                alert('❌ File harus berupa gambar!');
                return false;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('❌ Ukuran file terlalu besar! Maksimal 2MB.');
                return false;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                previewImage.src = event.target.result;
                currentImage.src = event.target.result;
            }
            reader.readAsDataURL(file);

            previewName.textContent = file.name;
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            previewSize.textContent = `${sizeMB} MB`;
            previewArea.style.display = 'flex';

            // Jika upload file baru, uncheck delete image
            deleteImageCheck.checked = false;
            deleteImageInput.value = '';
            imageUrl.value = '';

            return true;
        }

        // Choose file
        fileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) handleFile(file);
        });

        // Drag & Drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('drag-over');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('drag-over');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('drag-over');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                handleFile(file);
                fileInput.files = e.dataTransfer.files;
            } else {
                alert('❌ Harap drop file gambar!');
            }
        });

        // URL gambar
        imageUrl.addEventListener('input', function () {
            const url = this.value.trim();
            if (url) {
                previewImage.src = url;
                currentImage.src = url;
                previewName.textContent = 'Gambar dari URL';
                previewSize.textContent = '';
                previewArea.style.display = 'flex';
                fileInput.value = '';
                deleteImageCheck.checked = false;
                deleteImageInput.value = '';
            } else if (!fileInput.files.length && !deleteImageCheck.checked) {
                previewArea.style.display = 'none';
                <?php if (!empty($product['image']) && file_exists("../uploads/" . $product['image'])): ?>
                    currentImage.src = '../uploads/<?= $product['image'] ?>';
                <?php endif; ?>
            }
        });

        // Hapus pilihan file
        function clearFile() {
            fileInput.value = '';
            imageUrl.value = '';
            previewArea.style.display = 'none';
            previewImage.src = '';
            if (!deleteImageCheck.checked) {
                <?php if (!empty($product['image']) && file_exists("../uploads/" . $product['image'])): ?>
                    currentImage.src = '../uploads/<?= $product['image'] ?>';
                <?php else: ?>
                    currentImage.src = 'https://placehold.co/150x150/2c3e50/white?text=No+Image';
                <?php endif; ?>
            }
        }

        // Konfirmasi sebelum submit
        const form = document.getElementById('editForm');
        form.addEventListener('submit', function (e) {
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                if (!file.type.startsWith('image/')) {
                    e.preventDefault();
                    alert('❌ Format file tidak didukung!');
                    return false;
                }
                if (file.size > 2 * 1024 * 1024) {
                    e.preventDefault();
                    alert('❌ Ukuran file terlalu besar! Maksimal 2MB.');
                    return false;
                }
            }

            if (deleteImageCheck.checked && fileInput.files.length > 0) {
                if (!confirm('⚠️ Anda memilih hapus gambar dan upload gambar baru. Lanjutkan?')) {
                    e.preventDefault();
                    return false;
                }
            } else if (deleteImageCheck.checked) {
                if (!confirm('⚠️ Yakin ingin menghapus gambar produk ini?')) {
                    e.preventDefault();
                    return false;
                }
            }
        });
    </script>
</body>

</html>