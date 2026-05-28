<?php
require_once '../includes/session.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();
require_once '../config/database.php';

// ==========================================
// FILTER
// ==========================================
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$stock_status = isset($_GET['stock_status']) ? $_GET['stock_status'] : 'all';

// Query dasar
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";

// Filter pencarian
if (!empty($search)) {
    $query .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

// Filter kategori
if ($category_id > 0) {
    $query .= " AND p.category_id = $category_id";
}

// Filter status stok
if ($stock_status == 'low') {
    $query .= " AND p.stock < 10";
} elseif ($stock_status == 'medium') {
    $query .= " AND p.stock >= 10 AND p.stock < 50";
} elseif ($stock_status == 'high') {
    $query .= " AND p.stock >= 50";
}

$query .= " ORDER BY p.stock ASC";
$products = mysqli_query($conn, $query);

// ==========================================
// STATISTIK
// ==========================================
// Total produk
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];

// Total stok
$total_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(stock), 0) as total FROM products"))['total'];

// Stok menipis (<10)
$low_stock_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE stock < 10"))['total'];

// Total nilai stok
$total_value = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(price * stock), 0) as total FROM products"))['total'];

// Ambil kategori untuk filter
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok - Batik Nusantara</title>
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

        /* Print & Export */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-print,
        .btn-excel {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-print {
            background: #2196F3;
            color: white;
        }

        .btn-excel {
            background: #4CAF50;
            color: white;
        }

        .btn-print:hover,
        .btn-excel:hover {
            transform: translateY(-2px);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: bold;
            color: #1a1a2e;
        }

        .stat-card .label {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        .stat-card.warning .value {
            color: #e94560;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .filter-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #1a1a2e;
        }

        .filter-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 150px;
        }

        .filter-group label {
            display: block;
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: #e94560;
        }

        .btn-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-reset {
            background: #f0f0f0;
            color: #666;
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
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

        .table-header h3 {
            color: #1a1a2e;
            font-size: 20px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .report-table th {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        .report-table tr:hover {
            background: #f8f9fa;
        }

        .product-image {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 8px;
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

        .tfoot-total {
            background: #f0f2f5;
            font-weight: bold;
        }

        /* Print Style */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .page-header,
            .action-buttons,
            .filter-section,
            .btn-back,
            .btn-print,
            .btn-excel {
                display: none;
            }

            .container {
                padding: 0;
            }

            .stat-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .report-table th {
                background: #ddd;
                color: black;
            }
        }

        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
            }

            .filter-group {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h2>📊 <span>Laporan Stok</span> Produk</h2>
            <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn-print" onclick="window.print()">🖨️ Cetak Laporan</button>
            <button class="btn-excel" onclick="exportToExcel()">📊 Export ke Excel</button>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📦</div>
                <div class="value"><?= number_format($total_products) ?></div>
                <div class="label">Total Produk</div>
            </div>
            <div class="stat-card">
                <div class="icon">📊</div>
                <div class="value"><?= number_format($total_stock) ?></div>
                <div class="label">Total Stok</div>
            </div>
            <div class="stat-card warning">
                <div class="icon">⚠️</div>
                <div class="value"><?= number_format($low_stock_count) ?></div>
                <div class="label">Stok Menipis (&lt;10)</div>
            </div>
            <div class="stat-card">
                <div class="icon">💰</div>
                <div class="value">Rp <?= number_format($total_value, 0, ',', '.') ?></div>
                <div class="label">Total Nilai Stok</div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">🔍 Filter Laporan</div>
            <form method="GET" class="filter-form" id="filterForm">
                <div class="filter-group">
                    <label>🔎 Cari Produk</label>
                    <input type="text" name="search" placeholder="Nama atau deskripsi..."
                        value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="filter-group">
                    <label>📁 Kategori</label>
                    <select name="category">
                        <option value="0">Semua Kategori</option>
                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($cat['name']) ?> </option>
                            <?php endwhile; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label>📊 Status Stok</label>
                    <select name="stock_status">
                        <option value="all" <?= $stock_status == 'all' ? 'selected' : '' ?>>Semua</option>
                        <option value="low" <?= $stock_status == 'low' ? 'selected' : '' ?>>Stok Menipis (&lt;10)</option>
                        <option value="medium" <?= $stock_status == 'medium' ? 'selected' : '' ?>>Stok Sedang (10-49)
                        </option>
                        <option value="high" <?= $stock_status == 'high' ? 'selected' : '' ?>>Stok Banyak (≥50)</option>
                    </select>
                </div>
                <button type="submit" class="btn-filter">🔍 Filter</button>
                <a href="stock_report.php" class="btn-reset">⟳ Reset</a>
            </form>
        </div>

        <!-- Table -->
        <div class="table-container">
            <div class="table-header">
                <h3>📋 Daftar Stok Produk</h3>
                <div>Total: <?= mysqli_num_rows($products) ?> produk</div>
            </div>

            <table class="report-table" id="reportTable">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th width="120">Harga</th>
                        <th width="80">Stok</th>
                        <th width="100">Status</th>
                        <th width="120">Nilai Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $total_nilai = 0;
                    if (mysqli_num_rows($products) > 0):
                        while ($row = mysqli_fetch_assoc($products)):
                            // Tentukan status stok
                            if ($row['stock'] >= 50) {
                                $stock_class = 'stock-high';
                                $stock_status_text = '✅ Stok Banyak';
                            } elseif ($row['stock'] >= 10) {
                                $stock_class = 'stock-medium';
                                $stock_status_text = '⚠️ Stok Sedang';
                            } else {
                                $stock_class = 'stock-low';
                                $stock_status_text = '🔴 Stok Menipis';
                            }

                            $nilai_stok = $row['price'] * $row['stock'];
                            $total_nilai += $nilai_stok;
                            ?>
                            <tr>
                                <td style="text-align: center"><?= $no++ ?></td>
                                <td>
                                    <?php if (!empty($row['image']) && file_exists("../uploads/" . $row['image'])): ?>
                                        <img src="../uploads/<?= $row['image'] ?>" class="product-image">
                                    <?php else: ?>
                                        <span style="color:#999;">📷</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                                <td><?= $row['category_name'] ?? '-' ?></td>
                                <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                                <td style="text-align: center"><strong><?= number_format($row['stock']) ?></strong></td>
                                <td><span class="stock-badge <?= $stock_class ?>"><?= $stock_status_text ?></span></td>
                                <td>Rp <?= number_format($nilai_stok, 0, ',', '.') ?></td>
                            </tr>
                        <?php
                        endwhile;
                    else:
                        ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 50px;">
                                📭 Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (mysqli_num_rows($products) > 0): ?>
                    <tfoot>
                        <tr class="tfoot-total">
                            <td colspan="7" style="text-align: right"><strong>Total Nilai Stok:</strong></td>
                            <td><strong>Rp <?= number_format($total_nilai, 0, ',', '.') ?></strong></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <script>
        // Export ke Excel
        function exportToExcel() {
            let table = document.getElementById('reportTable');
            let html = table.outerHTML;
            let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
            let link = document.createElement('a');
            link.href = url;
            link.download = 'laporan_stok_' + new Date().toISOString().slice(0, 19) + '.xls';
            link.click();
        }
    </script>
</body>

</html>