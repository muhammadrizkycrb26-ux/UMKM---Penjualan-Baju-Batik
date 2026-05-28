<?php
require_once '../includes/session.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();
require_once '../config/database.php';

// Catat aktivitas (opsional)
$admin_name = $_SESSION['username'];
mysqli_query($conn, "INSERT INTO activity_logs (admin_name, action, details) VALUES ('$admin_name', 'Dashboard diakses', 'Melihat halaman dashboard')");

// Query statistik
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$total_stock_result = mysqli_query($conn, "SELECT COALESCE(SUM(stock), 0) as total FROM products");
$total_stock = mysqli_fetch_assoc($total_stock_result)['total'];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE stock < 10"))['total'];
$total_value_result = mysqli_query($conn, "SELECT COALESCE(SUM(price * stock), 0) as total FROM products");
$total_value = mysqli_fetch_assoc($total_value_result)['total'];

// Ambil produk dengan stok menipis untuk notifikasi
$low_stock_products = mysqli_query($conn, "SELECT name, stock FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 5");

// Ambil stok per kategori untuk grafik
$stock_by_category = mysqli_query($conn, "
    SELECT c.name as category_name, COALESCE(SUM(p.stock), 0) as total_stock 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id
");

// Ambil nilai stok per kategori untuk grafik pie
$value_by_category = mysqli_query($conn, "
    SELECT c.name as category_name, COALESCE(SUM(p.price * p.stock), 0) as total_value 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id
");

// Ambil produk untuk ditampilkan (6 terbaru)
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 6");

// Ambil aktivitas terbaru
$activities = mysqli_query($conn, "SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Batik Nusantara</title>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo span {
            color: #e94560;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 25px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: #e94560;
        }

        .logout-btn {
            background: #e94560;
        }

        .logout-btn:hover {
            background: #c72a4a;
        }

        /* Notifikasi Stok */
        .stock-warning {
            background: #f44336;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Real-time Clock */
        .real-time {
            font-family: monospace;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 12px;
            border-radius: 20px;
        }

        /* Container */
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '🦋';
            position: absolute;
            font-size: 100px;
            opacity: 0.2;
            right: 20px;
            bottom: -20px;
        }

        .welcome-banner h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .date-info {
            margin-top: 10px;
            font-size: 14px;
            opacity: 0.9;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #1a1a2e;
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .chart-card h3 {
            margin-bottom: 15px;
            color: #1a1a2e;
            border-left: 3px solid #e94560;
            padding-left: 12px;
        }

        canvas {
            max-height: 300px;
        }

        /* Low Stock Alert */
        .alert-card {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .alert-card h4 {
            color: #856404;
            margin-bottom: 10px;
        }

        .alert-card ul {
            margin-left: 20px;
            color: #856404;
        }

        .alert-card li {
            margin: 5px 0;
        }

        /* Two Column Layout */
        .two-columns {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        /* Activity Log */
        .activity-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .activity-card h3 {
            margin-bottom: 15px;
            color: #1a1a2e;
            border-left: 3px solid #e94560;
            padding-left: 12px;
        }

        .activity-list {
            list-style: none;
        }

        .activity-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .activity-list li:last-child {
            border-bottom: none;
        }

        .activity-icon {
            font-size: 20px;
        }

        .activity-details {
            flex: 1;
        }

        .activity-action {
            font-weight: bold;
            color: #1a1a2e;
        }

        .activity-time {
            font-size: 11px;
            color: #999;
        }

        /* Carousel */
        .carousel-container {
            position: relative;
            margin-bottom: 40px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .carousel-slides {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .carousel-slide {
            min-width: 100%;
            position: relative;
            height: 400px;
        }

        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            padding: 40px 30px 20px;
            text-align: center;
        }

        .carousel-caption h3 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .carousel-caption .price {
            font-size: 20px;
            color: #ffd700;
            font-weight: bold;
            margin-top: 8px;
        }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 15px 20px;
            cursor: pointer;
            font-size: 20px;
            border-radius: 50%;
            transition: background 0.3s;
            z-index: 10;
        }

        .carousel-btn:hover {
            background: rgba(0, 0, 0, 0.8);
        }

        .prev {
            left: 20px;
        }

        .next {
            right: 20px;
        }

        .carousel-dots {
            position: absolute;
            bottom: 15px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 10px;
            z-index: 10;
        }

        .dot {
            width: 12px;
            height: 12px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            cursor: pointer;
        }

        .dot.active {
            background: #e94560;
        }

        /* Products Grid */
        .section-title {
            font-size: 24px;
            margin-bottom: 20px;
            color: #1a1a2e;
            border-left: 4px solid #e94560;
            padding-left: 15px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #1a1a2e;
        }

        .product-price {
            font-size: 22px;
            font-weight: bold;
            color: #e94560;
            margin-bottom: 10px;
        }

        .product-stock {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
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

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            background: #2196F3;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-view {
            background: #4CAF50;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            border-top: 1px solid #ddd;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .two-columns {
                grid-template-columns: 1fr;
            }

            .carousel-slide {
                height: 250px;
            }

            .carousel-caption h3 {
                font-size: 18px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">🦋 <span>Batik</span> Nusantara</div>
        <div class="nav-links">
            <div class="real-time" id="realTimeClock"></div>
            <?php if ($low_stock > 0): ?>
                <div class="stock-warning">
                    ⚠️ <?= $low_stock ?> produk perlu restock
                </div>
            <?php endif; ?>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="manage_products.php">📦 Produk</a>
            <a href="manage_categories.php">📁 Kategori</a>
            <a href="stock_report.php">📊 Laporan</a>
            <a href="../edit_profile.php">👤 Profil</a>
            <a href="../logout.php" class="logout-btn">🚪 Logout</a>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <h1>Selamat Datang, Admin <?= $_SESSION['username'] ?>! 👋</h1>
            <p>Kelola produk batik Anda dengan mudah di dashboard ini</p>
            <div class="date-info" id="dateInfo"></div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>📦 Total Produk</h3>
                <div class="number"><?= number_format($total_products) ?></div>
            </div>
            <div class="stat-card">
                <h3>📊 Total Stok</h3>
                <div class="number"><?= number_format($total_stock) ?></div>
            </div>
            <div class="stat-card">
                <h3>⚠️ Stok Menipis</h3>
                <div class="number" style="color: #e94560;"><?= number_format($low_stock) ?></div>
            </div>
            <div class="stat-card">
                <h3>💰 Nilai Stok</h3>
                <div class="number">Rp <?= number_format($total_value, 0, ',', '.') ?></div>
            </div>
        </div>

        <!-- Alert Stok Menipis -->
        <?php if (mysqli_num_rows($low_stock_products) > 0): ?>
            <div class="alert-card">
                <h4>⚠️ Perhatian! Stok produk berikut menipis:</h4>
                <ul>
                    <?php while ($item = mysqli_fetch_assoc($low_stock_products)): ?>
                        <li><strong><?= htmlspecialchars($item['name']) ?></strong> - Sisa stok: <?= $item['stock'] ?> item</li>
                    <?php endwhile; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Charts Section -->
        <div class="charts-grid">
            <div class="chart-card">
                <h3>📊 Stok per Kategori</h3>
                <canvas id="stockChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>💰 Nilai Stok per Kategori (Rp)</h3>
                <canvas id="valueChart"></canvas>
            </div>
        </div>

        <!-- Two Columns: Carousel + Activity Log -->
        <div class="two-columns">
            <!-- Carousel -->
            <div class="carousel-container">
                <div class="carousel-slides" id="carouselSlides">
                    <div class="carousel-slide">
                        <img src="../uploads/mega-mendung.jpg" alt="Batik Mega Mendung"
                            onerror="this.onerror=null; this.src='https://placehold.co/1200x400/2c3e50/white?text=Batik+Mega+Mendung'">
                        <div class="carousel-caption">
                            <h3>Batik Mega Mendung</h3>
                            <p>Motif awan yang melambangkan kesabaran dan kedamaian</p>
                            <div class="price">Rp 2.750.000</div>
                        </div>
                    </div>
                    <div class="carousel-slide">
                        <img src="../uploads/batik_parang.jpg" alt="Batik Parang"
                            onerror="this.onerror=null; this.src='https://placehold.co/1200x400/34495e/white?text=Batik+Parang'">
                        <div class="carousel-caption">
                            <h3>Batik Parang</h3>
                            <p>Motif klasik yang melambangkan kekuatan dan keteguhan hati</p>
                            <div class="price">Rp 2.500.000</div>
                        </div>
                    </div>
                    <div class="carousel-slide">
                        <img src="../uploads/batik_kawung.jpg" alt="Batik Kawung"
                            onerror="this.onerror=null; this.src='https://placehold.co/1200x400/16a085/white?text=Batik+Kawung'">
                        <div class="carousel-caption">
                            <h3>Batik Kawung</h3>
                            <p>Motif yang bermakna harapan dan keadilan</p>
                            <div class="price">Rp 3.000.000</div>
                        </div>
                    </div>
                </div>
                <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
                <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
                <div class="carousel-dots" id="carouselDots"></div>
            </div>

            <!-- Activity Log -->
            <div class="activity-card">
                <h3>📋 Aktivitas Terbaru</h3>
                <ul class="activity-list">
                    <?php if (mysqli_num_rows($activities) > 0): ?>
                        <?php while ($act = mysqli_fetch_assoc($activities)): ?>
                            <li>
                                <span class="activity-icon">🦋</span>
                                <div class="activity-details">
                                    <div class="activity-action"><?= htmlspecialchars($act['action']) ?></div>
                                    <div class="activity-time"><?= $act['created_at'] ?></div>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li style="text-align: center; color: #999;">Belum ada aktivitas</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Monitoring Stok Section -->
        <h2 class="section-title">📊 Produk Terbaru</h2>
        <div class="products-grid">
            <?php if (mysqli_num_rows($products) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($products)):
                    if ($row['stock'] >= 50) {
                        $stock_class = 'stock-high';
                        $stock_text = '✅ Stok Melimpah';
                    } elseif ($row['stock'] >= 10) {
                        $stock_class = 'stock-medium';
                        $stock_text = '⚠️ Stok Tersedia';
                    } else {
                        $stock_class = 'stock-low';
                        $stock_text = '🔴 Stok Menipis!';
                    }
                    ?>
                    <div class="product-card">
                        <?php if (!empty($row['image']) && file_exists("../uploads/" . $row['image'])): ?>
                            <img src="../uploads/<?= $row['image'] ?>" class="product-image" alt="<?= $row['name'] ?>">
                        <?php else: ?>
                            <img src="https://placehold.co/400x220/2c3e50/white?text=<?= urlencode($row['name']) ?>"
                                class="product-image" alt="<?= $row['name'] ?>">
                        <?php endif; ?>
                        <div class="product-info">
                            <div class="product-title">🦋 <?= htmlspecialchars($row['name']) ?></div>
                            <div class="product-price">Rp <?= number_format($row['price'], 0, ',', '.') ?></div>
                            <div class="product-stock <?= $stock_class ?>"><?= $stock_text ?> (<?= $row['stock'] ?> item)</div>
                            <div class="product-actions">
                                <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Edit</a>
                                <a href="manage_products.php" class="btn-view">👀 Lihat Semua</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 50px; background: white; border-radius: 15px; grid-column: 1/-1;">
                    <p>📭 Belum ada produk. Silakan tambah produk terlebih dahulu.</p>
                    <a href="manage_products.php"
                        style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: #e94560; color: white; text-decoration: none; border-radius: 10px;">+
                        Tambah Produk</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2024 Batik Nusantara UMKM | Sistem Manajemen Batik</p>
    </div>

    <script>
        // ========== REAL TIME CLOCK ==========
        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('dateInfo').innerHTML = '📅 ' + now.toLocaleDateString('id-ID', options);
            document.getElementById('realTimeClock').innerHTML = '🕐 ' + now.toLocaleTimeString('id-ID');
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);

        // ========== CAROUSEL ==========
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const totalSlides = slides.length;
        const dotsContainer = document.getElementById('carouselDots');

        if (dotsContainer && totalSlides > 0) {
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('div');
                dot.classList.add('dot');
                if (i === 0) dot.classList.add('active');
                dot.onclick = () => goToSlide(i);
                dotsContainer.appendChild(dot);
            }
        }

        function updateCarousel() {
            const slidesContainer = document.getElementById('carouselSlides');
            if (slidesContainer) {
                slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
            }
            const dots = document.querySelectorAll('.dot');
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }

        function changeSlide(direction) {
            currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
            updateCarousel();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
        }

        if (totalSlides > 0) {
            setInterval(() => changeSlide(1), 5000);
        }

        // ========== GRAFIK CHART.JS ==========
        // Data untuk grafik stok per kategori
        const categoryNames = [];
        const stockData = [];
        const valueData = [];

        <?php
        $temp_names = [];
        $temp_stocks = [];
        $temp_values = [];

        mysqli_data_seek($stock_by_category, 0);
        while ($cat = mysqli_fetch_assoc($stock_by_category)):
            ?>
            categoryNames.push('<?= addslashes($cat['category_name']) ?>');
            stockData.push(<?= $cat['total_stock'] ?>);
            <?php
        endwhile;

        mysqli_data_seek($value_by_category, 0);
        while ($val = mysqli_fetch_assoc($value_by_category)):
            ?>
            valueData.push(<?= $val['total_value'] ?>);
        <?php endwhile; ?>

        // Bar Chart - Stok per Kategori
        const ctx1 = document.getElementById('stockChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: categoryNames,
                datasets: [{
                    label: 'Jumlah Stok',
                    data: stockData,
                    backgroundColor: ['#e94560', '#667eea', '#764ba2', '#4CAF50', '#ff9800'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { callbacks: { label: function (context) { return context.raw + ' item'; } } }
                }
            }
        });

        // Pie Chart - Nilai Stok per Kategori
        const ctx2 = document.getElementById('valueChart').getContext('2d');
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: categoryNames,
                datasets: [{
                    label: 'Nilai Stok (Rp)',
                    data: valueData,
                    backgroundColor: ['#e94560', '#667eea', '#764ba2', '#4CAF50', '#ff9800'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const value = context.raw;
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>