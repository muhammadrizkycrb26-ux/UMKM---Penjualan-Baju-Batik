<?php
session_start();
require_once 'config/database.php';

// Ambil produk untuk ditampilkan di landing page
$query = "SELECT * FROM products ORDER BY created_at DESC LIMIT 6";
$products = mysqli_query($conn, $query);

// Ambil kategori untuk ditampilkan
$categories = mysqli_query($conn, "SELECT * FROM categories LIMIT 4");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batik Nusantara - Pusat Batik Berkualitas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            overflow-x: hidden;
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
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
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
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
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

        .btn-login {
            background: #e94560;
        }

        .btn-login:hover {
            background: #c72a4a;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '🦋';
            position: absolute;
            font-size: 200px;
            opacity: 0.1;
            right: -30px;
            bottom: -50px;
            transform: rotate(-15deg);
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .hero-buttons {
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .btn-primary {
            background: #e94560;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            margin: 0 10px;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #c72a4a;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .btn-outline {
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            margin: 0 10px;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-outline:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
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

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        /* Section Title */
        .section-title {
            text-align: center;
            font-size: 2rem;
            color: #1a1a2e;
            margin-bottom: 40px;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #e94560;
            margin: 15px auto 0;
            border-radius: 3px;
        }

        /* Categories Grid */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-bottom: 60px;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
            text-decoration: none;
            color: #1a1a2e;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .category-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .category-card h3 {
            font-size: 1.2rem;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: #e94560;
            margin-bottom: 10px;
        }

        .product-stock {
            font-size: 0.8rem;
            color: #4CAF50;
            margin-bottom: 15px;
        }

        .btn-product {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-product:hover {
            transform: scale(0.98);
        }

        /* About Section - Rapi */
        .about-section {
            background: white;
            border-radius: 24px;
            padding: 50px;
            margin: 40px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .about-section .section-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .about-content {
            max-width: 1000px;
            margin: 0 auto;
        }

        .about-text {
            text-align: center;
            margin-bottom: 40px;
        }

        .about-text p {
            color: #555;
            line-height: 1.8;
            font-size: 1rem;
            margin-bottom: 15px;
        }

        .about-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background: white;
        }

        .feature-icon {
            font-size: 32px;
            min-width: 50px;
            text-align: center;
        }

        .feature-text h4 {
            color: #1a1a2e;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .feature-text p {
            color: #666;
            font-size: 0.85rem;
            line-height: 1.5;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            text-align: center;
            padding: 60px 20px;
            border-radius: 20px;
            margin: 40px 0;
        }

        .cta-section h2 {
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .cta-section p {
            margin-bottom: 25px;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: #1a1a2e;
            color: #999;
            text-align: center;
            padding: 30px;
            margin-top: 40px;
        }

        .footer p {
            margin: 5px 0;
        }

        .footer a {
            color: #e94560;
            text-decoration: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .hero-buttons .btn-primary,
            .hero-buttons .btn-outline {
                margin: 5px;
                padding: 10px 20px;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .about-section {
                padding: 30px 20px;
            }
            
            .about-text p {
                font-size: 0.9rem;
            }
            
            .feature-item {
                padding: 15px;
            }
            
            .feature-icon {
                font-size: 28px;
                min-width: 40px;
            }
            
            .feature-text h4 {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">🦋 <span>Batik</span> Nusantara</div>
        <div class="nav-links">
            <a href="#home">Beranda</a>
            <a href="#produk">Produk</a>
            <a href="#tentang">Tentang</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php">Dashboard Admin</a>
                <?php else: ?>
                    <a href="buyer/dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-login">🚪 Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">🔑 Login</a>
                <a href="register.php">📝 Daftar</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <h1>Batik Nusantara</h1>
        <p>Melestarikan Budaya Batik Indonesia dengan Kualitas Terbaik</p>
        <div class="hero-buttons">
            <a href="#produk" class="btn-primary">Belanja Sekarang</a>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn-outline">Daftar Jadi Member</a>
            <?php endif; ?>
        </div>
    </section>

    <div class="container">
        <!-- Kategori Populer -->
        <h2 class="section-title">Kategori Populer</h2>
        <div class="categories-grid">
            <?php 
            $category_icons = ['🦋', '👘', '🌸', '✨'];
            $i = 0;
            if(mysqli_num_rows($categories) > 0):
                while($cat = mysqli_fetch_assoc($categories)): 
            ?>
                <a href="buyer/dashboard.php?category=<?= $cat['id'] ?>" class="category-card">
                    <div class="category-icon"><?= $category_icons[$i % 4] ?></div>
                    <h3><?= htmlspecialchars($cat['name']) ?></h3>
                </a>
            <?php 
                    $i++;
                endwhile;
            else:
            ?>
                <div class="category-card">
                    <div class="category-icon">🦋</div>
                    <h3>Batik Parang</h3>
                </div>
                <div class="category-card">
                    <div class="category-icon">🌸</div>
                    <h3>Batik Kawung</h3>
                </div>
                <div class="category-card">
                    <div class="category-icon">👘</div>
                    <h3>Batik Mega Mendung</h3>
                </div>
            <?php endif; ?>
        </div>

        <!-- Produk Unggulan -->
        <h2 class="section-title" id="produk">Produk Unggulan</h2>
        <div class="products-grid">
            <?php if(mysqli_num_rows($products) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($products)): ?>
                <div class="product-card">
                    <?php if(!empty($row['image']) && file_exists("uploads/".$row['image'])): ?>
                        <img src="uploads/<?= $row['image'] ?>" class="product-image" alt="<?= $row['name'] ?>">
                    <?php else: ?>
                        <img src="https://placehold.co/400x220/2c3e50/white?text=<?= urlencode($row['name']) ?>" class="product-image" alt="<?= $row['name'] ?>">
                    <?php endif; ?>
                    <div class="product-info">
                        <div class="product-title">🦋 <?= htmlspecialchars($row['name']) ?></div>
                        <div class="product-price">Rp <?= number_format($row['price'], 0, ',', '.') ?></div>
                        <div class="product-stock">📦 Stok: <?= $row['stock'] ?></div>
                        <a href="<?= isset($_SESSION['user_id']) ? 'buyer/dashboard.php' : 'login.php' ?>" class="btn-product">Lihat Detail</a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
                    <p>📭 Belum ada produk. Silakan cek kembali nanti.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ========== TENTANG KAMI - VERSI RAPI ========== -->
        <div class="about-section" id="tentang">
            <h2 class="section-title">Tentang <span style="color: #e94560;">Batik Nusantara</span></h2>
            
            <div class="about-content">
                <div class="about-text">
                    <p>Batik Nusantara adalah platform UMKM yang berdedikasi untuk melestarikan dan mempromosikan batik asli Indonesia. Kami bekerja sama dengan para pengrajin batik terbaik dari berbagai daerah di Indonesia untuk menghadirkan produk batik berkualitas tinggi dengan harga terjangkau.</p>
                    <p>Setiap motif batik yang kami jual memiliki makna filosofis yang mendalam dan merupakan warisan budaya yang perlu dilestarikan.</p>
                </div>
                
                <div class="about-features">
                    <div class="feature-item">
                        <div class="feature-icon">🏺</div>
                        <div class="feature-text">
                            <h4>Batik Asli Indonesia</h4>
                            <p>100% produk batik asli dari pengrajin lokal</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">⭐</div>
                        <div class="feature-text">
                            <h4>Kualitas Terjamin</h4>
                            <p>Seleksi ketat untuk produk berkualitas</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">💰</div>
                        <div class="feature-text">
                            <h4>Harga Terjangkau</h4>
                            <p>Langsung dari pengrajin tanpa perantara</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">🌏</div>
                        <div class="feature-text">
                            <h4>Melestarikan Budaya</h4>
                            <p>Mendukung pelestarian batik Nusantara</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="cta-section">
            <h2>Bergabung Jadi Member!</h2>
            <p>Dapatkan informasi promo dan produk terbaru dari kami</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn-primary">Daftar Sekarang</a>
            <?php else: ?>
                <a href="buyer/dashboard.php" class="btn-primary">Kunjungi Dashboard</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>🦋 <strong>Batik Nusantara</strong></p>
        <p>Melestarikan Budaya Batik Indonesia</p>
        <p>&copy; 2024 Batik Nusantara UMKM | All Rights Reserved</p>
        <p><a href="login.php">Admin Login</a></p>
    </div>
</body>
</html>