<?php
/**
 * Halaman Utama Perpustakaan Digital
 * File ini adalah halaman utama public yang siap untuk hosting
 */

require_once __DIR__ . '/config/config.php';

// Ambil data dari database
$mysqli = getConnection();

// Ambil buku terbaru (4 buku terakhir)
$books = [];
$result = $mysqli->query('SELECT id, judul, penulis, kategori, tahun, stok, cover FROM books ORDER BY created_at DESC LIMIT 4');

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    $result->free();
}

// Ambil kategori populer berdasarkan jumlah peminjaman
$categories = [];
$sql = '
    SELECT b.kategori, COUNT(lr.id) as jumlah_peminjaman
    FROM loan_requests lr
    JOIN books b ON b.id = lr.book_id
    WHERE lr.status IN ("disetujui", "dikembalikan")
    GROUP BY b.kategori
    ORDER BY jumlah_peminjaman DESC
    LIMIT 4
';
$result = $mysqli->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Hitung total buku di kategori ini
        $countStmt = $mysqli->prepare('SELECT COUNT(*) as total FROM books WHERE kategori = ?');
        $countStmt->bind_param('s', $row['kategori']);
        $countStmt->execute();
        $countResult = $countStmt->get_result();
        $countData = $countResult->fetch_assoc();
        $countStmt->close();
        
        $categories[] = [
            'kategori' => $row['kategori'],
            'jumlah_peminjaman' => (int)$row['jumlah_peminjaman'],
            'total_buku' => (int)$countData['total']
        ];
    }
    $result->free();
}

// Jika tidak ada kategori dari peminjaman, ambil kategori yang ada buku
if (empty($categories)) {
    $result = $mysqli->query('SELECT kategori, COUNT(*) as total FROM books GROUP BY kategori ORDER BY total DESC LIMIT 4');
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = [
                'kategori' => $row['kategori'],
                'jumlah_peminjaman' => 0,
                'total_buku' => (int)$row['total']
            ];
        }
        $result->free();
    }
}

$placeholders = [
    'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=400&q=60',
    'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=400&q=60',
    'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=400&q=60',
    'https://images.unsplash.com/photo-1455885666463-1c1cf57934c6?auto=format&fit=crop&w=400&q=60',
];

// Hitung statistik sebelum menutup koneksi
$totalBooks = 0;
$totalMembers = 0;
$totalLoans = 0;

$result = $mysqli->query('SELECT COUNT(*) as total FROM books');
if ($result) {
    $row = $result->fetch_assoc();
    $totalBooks = (int)$row['total'];
    $result->free();
}

$result = $mysqli->query('SELECT COUNT(*) as total FROM users WHERE role = "user"');
if ($result) {
    $row = $result->fetch_assoc();
    $totalMembers = (int)$row['total'];
    $result->free();
}

$result = $mysqli->query('SELECT COUNT(*) as total FROM loan_requests WHERE status = "disetujui"');
if ($result) {
    $row = $result->fetch_assoc();
    $totalLoans = (int)$row['total'];
    $result->free();
}

$mysqli->close();

// Fungsi helper untuk escape HTML
function escapeHtml($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Fungsi untuk mendapatkan URL cover
function getCoverUrl($cover, $index, $placeholders) {
    if ($cover) {
        $normalized = ltrim($cover, '/');
        if (strpos($normalized, 'uploads/') !== 0) {
            $normalized = 'uploads/' . ltrim($normalized, 'uploads/');
        }
        return $normalized;
    }
    return $placeholders[$index % count($placeholders)];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Perpustakaan Digital Politeknik Negeri Medan - Jelajahi ribuan koleksi buku terbaik, pinjam secara daring, dan kelola riwayat peminjaman Anda dengan mudah." />
    <title><?php echo escapeHtml(SITE_NAME); ?> - Beranda</title>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    />
    <link rel="stylesheet" href="user/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Professional Homepage Styles */
        :root {
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        /* Hero Section - Professional */
        .hero-with-bg {
            background: var(--gradient-primary);
            color: white;
            border-radius: 24px;
            padding: 80px 60px;
            margin: 60px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
        }

        .hero-with-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(80px);
        }

        .hero-with-bg::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            filter: blur(60px);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-with-bg h1 {
            color: white;
            margin-bottom: 24px;
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .hero-with-bg p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.25rem;
            margin-bottom: 40px;
            line-height: 1.8;
            max-width: 600px;
        }

        .hero-img {
            position: relative;
            z-index: 2;
        }

        .hero-img img {
            border-radius: 20px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s ease;
        }

        .hero-img:hover img {
            transform: translateY(-5px);
        }

        /* Stats Section */
        .stats-section {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            margin: 60px 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-item {
            padding: 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 1rem;
            font-weight: 500;
        }

        /* Enhanced Book Cards */
        .book-card-enhanced {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .book-card-enhanced:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .book-cover-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 3/4;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .book-cover-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .book-card-enhanced:hover .book-cover-wrapper img {
            transform: scale(1.1);
        }

        .book-card-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .book-card-content h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-card-content .book-meta {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .book-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .chip {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .chip-info {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary);
        }

        .chip-success {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }

        .chip-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* Category Cards Enhanced */
        .category-card-enhanced {
            background: white;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 2px solid transparent;
        }

        .category-card-enhanced:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--primary);
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .category-card-enhanced h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
        }

        .category-card-enhanced p {
            color: var(--muted);
            font-size: 0.9rem;
        }

        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .section-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            position: relative;
            padding-bottom: 12px;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        /* Buttons Enhanced */
        .btn-enhanced {
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-enhanced:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Footer Enhanced */
        footer {
            background: var(--secondary);
            color: white;
            padding: 40px 0;
            margin-top: 80px;
        }

        footer .container {
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-with-bg {
                padding: 50px 30px;
                margin: 30px 0;
            }

            .hero-with-bg h1 {
                font-size: 2rem;
            }

            .hero-with-bg p {
                font-size: 1rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }

            .section-header h2 {
                font-size: 1.5rem;
            }
        }

        /* Animation */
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

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div class="container nav">
                <a class="logo" href="./index.php"><?php echo escapeHtml(SITE_NAME); ?></a>
                <div class="search-bar">
                    <svg width="18" height="18" fill="none" stroke="#94a3b8">
                        <circle cx="8" cy="8" r="7" stroke-width="2"></circle>
                        <line x1="13" y1="13" x2="17" y2="17" stroke-width="2"></line>
                    </svg>
                    <input type="text" placeholder="Cari judul, penulis, atau kategori..." id="searchInput" />
                </div>
                <a class="btn btn-primary" href="user/login.html">Login</a>
                <a class="btn btn-danger" href="admin/login.html">Admin</a>
            </div>
        </header>

        <main class="container">
            <section class="hero hero-with-bg fade-in-up">
                <div class="hero-content">
                    <h1>Selamat Datang di <?php echo escapeHtml(SITE_NAME); ?></h1>
                    <p>
                        Jelajahi ribuan koleksi buku terbaik, pinjam secara daring, dan kelola riwayat
                        peminjaman Anda dengan mudah dalam satu platform digital yang modern dan terpercaya.
                    </p>
                    <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-top: 10px;">
                        <a class="btn btn-enhanced" href="user/login.html" style="background: white; color: #667eea; border: none;">
                            <i class="fas fa-book-open"></i> Jelajahi Buku
                        </a>
                        <a class="btn btn-enhanced" href="user/login.html" style="background: rgba(255, 255, 255, 0.2); color: white; border: 2px solid white;">
                            <i class="fas fa-user-circle"></i> Dashboard Saya
                        </a>
                    </div>
                </div>
                <div class="hero-img">
                    <img
                        src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=500&q=60"
                        alt="Rak buku perpustakaan"
                    />
                </div>
            </section>


            <section class="stats-section fade-in-up">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo number_format($totalBooks); ?></div>
                        <div class="stat-label"><i class="fas fa-book"></i> Koleksi Buku</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo number_format($totalMembers); ?></div>
                        <div class="stat-label"><i class="fas fa-users"></i> Anggota Aktif</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo number_format($totalLoans); ?></div>
                        <div class="stat-label"><i class="fas fa-hand-holding-book"></i> Peminjaman</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label"><i class="fas fa-clock"></i> Layanan Digital</div>
                    </div>
                </div>
            </section>

            <section class="section fade-in-up">
                <div class="section-header">
                    <h2><i class="fas fa-star" style="color: #fbbf24; margin-right: 12px;"></i>Buku Terbaru</h2>
                    <a class="btn btn-outline btn-enhanced" href="user/books.html">
                        <i class="fas fa-arrow-right"></i> Lihat Semua
                    </a>
                </div>
                <div class="grid grid-4" id="latestBooks">
                    <?php if (empty($books)): ?>
                        <p class="muted" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                            <i class="fas fa-book-open" style="font-size: 3rem; color: var(--muted); margin-bottom: 16px; display: block;"></i>
                            Belum ada buku yang tersedia.
                        </p>
                    <?php else: ?>
                        <?php foreach ($books as $index => $book): ?>
                            <?php
                            $available = $book['stok'] > 0;
                            $cover = getCoverUrl($book['cover'], $index, $placeholders);
                            ?>
                            <article class="book-card-enhanced">
                                <div class="book-cover-wrapper">
                                    <img src="<?php echo escapeHtml($cover); ?>" alt="Cover buku <?php echo escapeHtml($book['judul']); ?>" />
                                </div>
                                <div class="book-card-content">
                                    <h3><?php echo escapeHtml($book['judul']); ?></h3>
                                    <p class="book-meta">
                                        <i class="fas fa-user" style="margin-right: 4px;"></i>
                                        <?php echo escapeHtml($book['penulis']); ?> · <?php echo escapeHtml($book['tahun']); ?>
                                    </p>
                                    <div class="book-tags">
                                        <span class="chip chip-info">
                                            <i class="fas fa-tag" style="font-size: 0.7rem; margin-right: 4px;"></i>
                                            <?php echo escapeHtml($book['kategori']); ?>
                                        </span>
                                        <span class="chip <?php echo $available ? 'chip-success' : 'chip-danger'; ?>">
                                            <i class="fas fa-<?php echo $available ? 'check-circle' : 'times-circle'; ?>" style="font-size: 0.7rem; margin-right: 4px;"></i>
                                            <?php echo $available ? 'Tersedia' : 'Habis'; ?>
                                        </span>
                                    </div>
                                    <a class="btn btn-enhanced <?php echo $available ? 'btn-primary' : 'btn-outline'; ?>" href="user/login.html" style="margin-top: auto;">
                                        <i class="fas fa-<?php echo $available ? 'hand-holding' : 'clock'; ?>"></i>
                                        <?php echo $available ? 'Pinjam Sekarang' : 'Antri'; ?>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>

            <section class="section fade-in-up">
                <div class="section-header">
                    <h2><i class="fas fa-fire" style="color: #f97316; margin-right: 12px;"></i>Kategori Populer</h2>
                </div>
                <div class="categories" id="popularCategories" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
                    <?php if (empty($categories)): ?>
                        <p class="muted" style="text-align: center; padding: 40px; grid-column: 1 / -1;">
                            <i class="fas fa-folder-open" style="font-size: 3rem; color: var(--muted); margin-bottom: 16px; display: block;"></i>
                            Belum ada kategori populer.
                        </p>
                    <?php else: ?>
                        <?php 
                        $categoryIcons = ['book', 'graduation-cap', 'flask', 'laptop-code', 'paint-brush', 'music', 'heart', 'lightbulb'];
                        foreach ($categories as $index => $cat): 
                            $icon = $categoryIcons[$index % count($categoryIcons)];
                        ?>
                            <div class="category-card-enhanced">
                                <div class="category-icon">
                                    <i class="fas fa-<?php echo $icon; ?>"></i>
                                </div>
                                <h3><?php echo escapeHtml($cat['kategori']); ?></h3>
                                <p>
                                    <i class="fas fa-book" style="margin-right: 6px;"></i>
                                    <?php echo $cat['total_buku']; ?> buku
                                </p>
                                <p style="margin-top: 4px;">
                                    <i class="fas fa-hand-holding-book" style="margin-right: 6px;"></i>
                                    <?php echo $cat['jumlah_peminjaman']; ?> peminjaman
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </main>

        <footer>
            <div class="container">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                    <div>
                        <p style="margin: 0; font-size: 1rem;">
                            <i class="fas fa-copyright"></i> <?php echo date('Y'); ?> <?php echo escapeHtml(SITE_NAME); ?>
                        </p>
                        <p style="margin: 8px 0 0 0; color: rgba(255, 255, 255, 0.8); font-size: 0.9rem;">
                            Mudah, cepat, modern · Layanan Perpustakaan Digital Terpercaya
                        </p>
                    </div>
                    <div style="display: flex; gap: 20px;">
                        <a href="user/login.html" style="color: rgba(255, 255, 255, 0.9); text-decoration: none; transition: color 0.3s;">
                            <i class="fas fa-user"></i> Login
                        </a>
                        <a href="user/books.html" style="color: rgba(255, 255, 255, 0.9); text-decoration: none; transition: color 0.3s;">
                            <i class="fas fa-book"></i> Koleksi Buku
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"
    ></script>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    window.location.href = 'user/books.html?search=' + encodeURIComponent(query);
                }
            }
        });
    </script>
</body>
</html>
