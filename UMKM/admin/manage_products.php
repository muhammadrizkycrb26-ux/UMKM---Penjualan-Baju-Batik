<?php
require_once '../includes/session.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();
require_once '../config/database.php';

$error = '';
$success = '';

// Handle tambah produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url'] ?? '');

    // Upload gambar
    $image_name = '';

    // Prioritas 1: Upload file
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed)) {
            $image_name = time() . '_' . uniqid() . '.' . $file_ext;
            $target_file = $target_dir . $image_name;
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        } else {
            $error = "Format file tidak didukung";
        }
    }
    // Prioritas 2: URL gambar
    elseif (!empty($image_url)) {
        $image_name = $image_url;
    }

    if (empty($error)) {
        $query = "INSERT INTO products (name, price, description, image, stock) 
                  VALUES ('$name', '$price', '$description', '$image_name', '$stock')";

        if (mysqli_query($conn, $query)) {
            header("Location: manage_products.php?success=add");
            exit();
        } else {
            $error = "Gagal menambah produk: " . mysqli_error($conn);
        }
    }
}

// Handle hapus produk
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $query = "SELECT image FROM products WHERE id=$id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($product['image'] && file_exists("../uploads/" . $product['image'])) {
        unlink("../uploads/" . $product['image']);
    }

    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: manage_products.php?success=delete");
    exit();
}

// Ambil semua produk
$query = "SELECT * FROM products ORDER BY created_at DESC";
$products = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Batik Nusantara</title>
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
            max-width: 1400px;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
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

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* File Upload - Choose File + Drag & Drop */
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
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
        }

        .preview-area {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            background: #f0f2f5;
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
            margin-top: 10px;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box input {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            width: 250px;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
        }

        .product-table th,
        .product-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .product-table th {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
        }

        .product-table tr:hover {
            background: #f8f9fa;
        }

        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
        }

        .stock-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .stock-high {
            background: #d4edda;
            color: #155724;
        }

        .stock-medium {
            background: #fff3cd;
            color: #856404;
        }

        .stock-low {
            background: #f8d7da;
            color: #721c24;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background: #2196F3;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
        }

        .btn-delete {
            background: #f44336;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .info-footer {
            background: linear-gradient(135deg, #e3f2fd, #bbdef5);
            border-radius: 15px;
            padding: 15px 20px;
            margin-top: 20px;
            text-align: center;
        }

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
            border-radius: 20px;
            padding: 30px;
            max-width: 400px;
            text-align: center;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .modal-confirm {
            background: #f44336;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            cursor: pointer;
        }

        .modal-cancel {
            background: #f0f0f0;
            color: #666;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .table-header {
                flex-direction: column;
            }

            .search-box input {
                width: 100%;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h2>📦 <span>Kelola Produk</span> UMKM</h2>
            <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
        </div>

        <!-- Toast -->
        <?php if (isset($_GET['success'])): ?>
            <?php if ($_GET['success'] == 'add'): ?>
                <div class="toast toast-success" id="toast">✅ Produk berhasil ditambahkan!</div>
            <?php elseif ($_GET['success'] == 'delete'): ?>
                <div class="toast toast-success" id="toast">🗑️ Produk berhasil dihapus!</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="toast toast-error" id="toast">❌ <?= $error ?></div>
        <?php endif; ?>

        <!-- Form Tambah Produk -->
        <div class="form-card">
            <h3>➕ Tambah Produk Baru</h3>
            <form method="POST" enctype="multipart/form-data" id="productForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label>📝 Nama Produk</label>
                        <input type="text" name="name" placeholder="Masukkan nama produk" required>
                    </div>
                    <div class="form-group">
                        <label>💰 Harga</label>
                        <input type="number" name="price" placeholder="Masukkan harga" required>
                    </div>
                    <div class="form-group">
                        <label>📦 Stok</label>
                        <input type="number" name="stock" placeholder="Masukkan jumlah stok" required>
                    </div>
                    <div class="form-group">
                        <label>📝 Deskripsi</label>
                        <textarea name="description" placeholder="Deskripsi produk..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>🖼️ Gambar Produk</label>

                        <!-- Choose File + Drag & Drop Area -->
                        <div class="file-upload-container" id="dropZone">
                            <div class="file-choose-area">
                                <input type="file" name="image" id="fileInput" accept="image/*">
                                <div class="file-choose-label">
                                    <div class="file-icon">📁</div>
                                    <div class="file-text">Klik atau drag & drop gambar di sini</div>
                                    <div class="file-hint">Format: JPG, PNG, GIF, WEBP (Max 2MB)</div>
                                </div>
                            </div>

                            <div class="or-divider">
                                <span>atau</span>
                            </div>

                            <!-- URL Gambar -->
                            <div class="url-input">
                                <input type="text" name="image_url" id="imageUrl"
                                    placeholder="Masukkan URL gambar (jika ada)">
                            </div>

                            <!-- Preview Area -->
                            <div class="preview-area" id="previewArea" style="display: none;">
                                <img id="previewImage" class="preview-img" src="#" alt="Preview">
                                <div class="preview-info">
                                    <div class="preview-name" id="previewName"></div>
                                    <div class="preview-size" id="previewSize"></div>
                                </div>
                                <button type="button" class="btn-clear" onclick="clearFile()">✖️ Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" name="add_product" class="btn-submit">💾 Simpan Produk</button>
            </form>
        </div>

        <!-- Tabel Produk -->
        <div class="table-container">
            <div class="table-header">
                <h3>📋 Daftar Produk</h3>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="🔍 Cari produk..." onkeyup="searchTable()">
                </div>
            </div>

            <table class="product-table" id="productTable">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Produk</th>
                        <th width="120">Harga</th>
                        <th width="80">Stok</th>
                        <th width="100">Gambar</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($products)):
                        if ($row['stock'] >= 50)
                            $stock_class = 'stock-high';
                        elseif ($row['stock'] >= 10)
                            $stock_class = 'stock-medium';
                        else
                            $stock_class = 'stock-low';
                        ?>
                        <tr>
                            <td style="text-align: center"><strong><?= $no++ ?></strong></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                            <td><span class="stock-badge <?= $stock_class ?>"><?= $row['stock'] ?></span></td>
                            <td>
                                <?php if (!empty($row['image']) && file_exists("../uploads/" . $row['image'])): ?>
                                    <img src="../uploads/<?= $row['image'] ?>" class="product-image">
                                <?php else: ?>
                                    <span style="color: #999;">📷 Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Edit</a>
                                    <button class="btn-delete"
                                        onclick="showDeleteModal(<?= $row['id'] ?>, '<?= addslashes($row['name']) ?>')">🗑️
                                        Hapus</button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($products) == 0): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;">📭 Belum ada produk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="info-footer">
            <small>💡 <strong>Informasi:</strong> Klik atau drag & drop untuk upload gambar. Stok yang menipis (≤10)
                akan ditandai warna merah.</small>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-icon">🗑️</div>
            <h4>Hapus Produk?</h4>
            <p id="deleteProductName">Apakah Anda yakin ingin menghapus produk ini?</p>
            <div class="modal-buttons">
                <button class="modal-confirm" id="confirmDeleteBtn">Ya, Hapus</button>
                <button class="modal-cancel" onclick="closeModal()">Batal</button>
            </div>
        </div>
    </div>

    <script>
        // ========== CHOOSE FILE + DRAG & DROP ==========
        const fileInput = document.getElementById('fileInput');
        const dropZone = document.getElementById('dropZone');
        const previewArea = document.getElementById('previewArea');
        const previewImage = document.getElementById('previewImage');
        const previewName = document.getElementById('previewName');
        const previewSize = document.getElementById('previewSize');
        const imageUrl = document.getElementById('imageUrl');

        // Fungsi validasi dan preview file
        function handleFile(file) {
            if (!file) return false;

            // Validasi tipe
            if (!file.type.startsWith('image/')) {
                alert('❌ File harus berupa gambar!');
                return false;
            }

            // Validasi ukuran (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('❌ Ukuran file terlalu besar! Maksimal 2MB.');
                return false;
            }

            // Preview gambar
            const reader = new FileReader();
            reader.onload = function (event) {
                previewImage.src = event.target.result;
            }
            reader.readAsDataURL(file);

            // Info file
            previewName.textContent = file.name;
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            previewSize.textContent = `${sizeMB} MB`;
            previewArea.style.display = 'flex';

            return true;
        }

        // Choose file
        fileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                handleFile(file);
                imageUrl.value = ''; // Kosongkan URL jika upload file
            }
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
                imageUrl.value = '';
            } else {
                alert('❌ Harap drop file gambar!');
            }
        });

        // URL gambar
        imageUrl.addEventListener('input', function () {
            const url = this.value.trim();
            if (url) {
                previewImage.src = url;
                previewName.textContent = 'Gambar dari URL';
                previewSize.textContent = '';
                previewArea.style.display = 'flex';
                fileInput.value = ''; // Kosongkan file input
            } else if (!fileInput.files.length) {
                previewArea.style.display = 'none';
            }
        });

        // Hapus pilihan
        function clearFile() {
            fileInput.value = '';
            imageUrl.value = '';
            previewArea.style.display = 'none';
            previewImage.src = '';
        }

        // ========== TOAST AUTO HILANG ==========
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

        // ========== MODAL HAPUS ==========
        let deleteId = null;

        function showDeleteModal(id, name) {
            deleteId = id;
            document.getElementById('deleteProductName').innerHTML = `Apakah Anda yakin ingin menghapus produk "<strong>${name}</strong>"?`;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteId = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (deleteId) window.location.href = `?delete=${deleteId}`;
        });

        window.onclick = function (event) {
            if (event.target === document.getElementById('deleteModal')) closeModal();
        }

        // ========== PENCARIAN ==========
        function searchTable() {
            const filter = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.getElementById('productTable').getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const nameCell = rows[i].getElementsByTagName('td')[1];
                if (nameCell) {
                    const text = nameCell.textContent.toLowerCase();
                    rows[i].style.display = text.includes(filter) ? '' : 'none';
                }
            }
        }
    </script>
</body>

</html>