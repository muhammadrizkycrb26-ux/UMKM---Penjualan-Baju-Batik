<?php
require_once '../includes/session.php';
redirectIfNotLoggedIn();
require_once '../config/database.php';

// Filter pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Query dengan pencarian
if (!empty($search)) {
    $query = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%' ORDER BY created_at DESC";
} else {
    $query = "SELECT * FROM products ORDER BY created_at DESC";
}
$products = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pembeli - Batik Nusantara</title>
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
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1a1a2e;
        }

        .logo span {
            color: #e94560;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 25px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-links a:not(.logout) {
            color: #1a1a2e;
            background: #f0f0f0;
        }

        .nav-links a:not(.logout):hover {
            background: #e94560;
            color: white;
        }

        .logout {
            background: #e94560;
            color: white;
        }

        .logout:hover {
            background: #c72a4a;
            transform: translateY(-2px);
        }

        /* Container */
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '🦋';
            position: absolute;
            font-size: 100px;
            opacity: 0.1;
            right: 20px;
            bottom: -20px;
            transform: rotate(-15deg);
        }

        .welcome-banner h2 {
            color: #1a1a2e;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .welcome-banner h2 span {
            color: #e94560;
        }

        .welcome-banner p {
            color: #666;
            font-size: 16px;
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

        /* Search Bar */
        .search-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .search-form {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.1);
        }

        .search-btn {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .reset-btn {
            padding: 12px 25px;
            background: #f0f0f0;
            color: #666;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .reset-btn:hover {
            background: #e0e0e0;
        }

        /* Section Title */
        .section-title {
            font-size: 24px;
            margin-bottom: 25px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            border-left: 4px solid #e94560;
            padding-left: 15px;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            z-index: 5;
        }

        .stock-high {
            background: #4CAF50;
            color: white;
        }

        .stock-medium {
            background: #ff9800;
            color: white;
        }

        .stock-low {
            background: #f44336;
            color: white;
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-info {
            padding: 20px;
        }

        .product-name {
            font-size: 18px;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 22px;
            font-weight: bold;
            color: #e94560;
            margin: 10px 0;
        }

        .product-stock {
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
        }

        .product-desc {
            font-size: 13px;
            color: #888;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .btn-buy {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-buy:hover {
            transform: scale(0.98);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 20px;
            grid-column: 1/-1;
        }

        .empty-state p {
            font-size: 18px;
            color: #999;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            padding: 30px;
            margin-top: 40px;
            color: white;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .search-form {
                flex-direction: column;
            }

            .search-input,
            .search-btn,
            .reset-btn {
                width: 100%;
            }

            .welcome-banner h2 {
                font-size: 22px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .carousel-slide {
                height: 250px;
            }

            .carousel-caption h3 {
                font-size: 18px;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-card {
            animation: fadeInUp 0.5s ease forwards;
            opacity: 0;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="logo">
            🦋 <span>Batik</span> Nusantara
        </div>
        <div class="nav-links">
            <a href="dashboard.php">🏠 Beranda</a>
            <a href="../edit_profile.php">👤 Profil</a>
            <a href="../logout.php" class="logout">🚪 Logout</a>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <h2>Selamat Datang, <span><?= $_SESSION['username'] ?></span>! 🎉</h2>
            <p>Temukan koleksi batik terbaik dari UMKM Nusantara</p>
        </div>

        <!-- CAROUSEL -->
        <!-- Bagian Carousel di dalam file buyer/dashboard.php -->
        <div class="carousel-container">
            <div class="carousel-slides" id="carouselSlides">

                <!-- Slide 1: Batik Mega Mendung -->
                <div class="carousel-slide">
                    <!-- Ganti src dengan nama file yang sudah di-upload -->
                    <!-- Pesan error ini akan muncul jika gambar gagal dimuat -->
                    <img src="../uploads/mega-mendung.jpg" alt="Batik Mega Mendung"
                        onerror="this.onerror=null; this.src='https://placehold.co/1200x400/2c3e50/white?text=Batik+Mega+Mendung+Gagal+Dimuat'">
                    <div class="carousel-caption">
                        <h3>Batik Mega Mendung</h3>
                        <p>Motif awan yang melambangkan kesabaran dan kedamaian</p>
                        <div class="price">Rp 2.750.000</div>
                    </div>
                </div>

                <!-- Slide 2: Batik Parang -->
                <div class="carousel-slide">
                    <!-- Ganti src dengan nama file yang sudah di-upload -->
                    <img src="../uploads/batik_parang.jpg" alt="Batik Parang"
                        onerror="this.onerror=null; this.src='https://placehold.co/1200x400/34495e/white?text=Batik+Parang+Gagal+Dimuat'">
                    <div class="carousel-caption">
                        <h3>Batik Parang</h3>
                        <p>Motif klasik yang melambangkan kekuatan dan keteguhan hati</p>
                        <div class="price">Rp 2.500.000</div>
                    </div>
                </div>

                <!-- Slide 3: Batik Kawung -->
                <div class="carousel-slide">
                    <!-- Ganti src dengan nama file yang sudah di-upload -->
                    <img src="../uploads/batik_kawung.jpg" alt="Batik Kawung"
                        onerror="this.onerror=null; this.src='https://placehold.co/1200x400/16a085/white?text=Batik+Kawung+Gagal+Dimuat'">
                    <div class="carousel-caption">
                        <h3>Batik Kawung</h3>
                        <p>Motif yang bermakna harapan dan keadilan</p>
                        <div class="price">Rp 3.000.000</div>
                    </div>
                </div>

            </div>
            <!-- Tombol dan indikator carousel (tidak perlu diubah) -->
            <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
            <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
            <div class="carousel-dots" id="carouselDots"></div>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <form method="GET" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="🔍 Cari produk batik..."
                    value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-btn">Cari Produk</button>
                <?php if (!empty($search)): ?>
                    <a href="dashboard.php" class="reset-btn">Reset Filter</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Section Title -->
        <h3 class="section-title">
            <?= !empty($search) ? "🔍 Hasil pencarian: '$search'" : "✨ Semua Produk Batik" ?>
        </h3>

        <!-- Products Grid -->
        <div class="products-grid">
            <?php if (mysqli_num_rows($products) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($products)):
                    if ($row['stock'] >= 50) {
                        $stock_class = 'stock-high';
                        $stock_status = '✅ Stok Melimpah';
                    } elseif ($row['stock'] >= 10) {
                        $stock_class = 'stock-medium';
                        $stock_status = '⚠️ Stok Tersedia';
                    } else {
                        $stock_class = 'stock-low';
                        $stock_status = '🔴 Stok Terbatas!';
                    }
                    ?>
                    <div class="product-card">
                        <div class="stock-badge <?= $stock_class ?>">
                            <?= $stock_status ?>
                        </div>
                        <?php if (!empty($row['image']) && file_exists("../uploads/" . $row['image'])): ?>
                            <img src="../uploads/<?= $row['image'] ?>" class="product-image" alt="<?= $row['name'] ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x220/2c3e50/ffffff?text=<?= urlencode($row['name']) ?>"
                                class="product-image" alt="No Image">
                        <?php endif; ?>
                        <div class="product-info">
                            <div class="product-name">🦋 <?= htmlspecialchars($row['name']) ?></div>
                            <div class="product-price">Rp <?= number_format($row['price'], 0, ',', '.') ?></div>
                            <div class="product-stock">📦 Stok tersisa: <?= $row['stock'] ?> item</div>
                            <div class="product-desc">
                                <?= !empty($row['description']) ? substr(htmlspecialchars($row['description']), 0, 100) . '...' : 'Batik tradisional Indonesia dengan kualitas terbaik' ?>
                            </div>
                            <button class="btn-buy"
                                onclick="beliSekarang(<?= $row['id'] ?>, '<?= addslashes($row['name']) ?>')">
                                🛒 Beli Sekarang
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>📭 Maaf, produk yang Anda cari tidak ditemukan.</p>
                    <a href="dashboard.php" class="reset-btn" style="display: inline-block;">Lihat Semua Produk</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2024 Batik Nusantara UMKM | Melestarikan Budaya Batik Indonesia</p>
    </div>

    <script>
        function beliSekarang(id, name) {
            alert('🛍️ ' + name + '\n\nFitur pembelian akan segera hadir!\nSilakan hubungi admin untuk pemesanan.');
        }

        // Carousel Functionality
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
    </script>
</body>

</html>