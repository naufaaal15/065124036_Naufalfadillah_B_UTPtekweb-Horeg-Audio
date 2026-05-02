<?php
$pageTitle = 'Beranda';
$baseUrl = '/toko_audio';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Featured products
$featuredStmt = $db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 ORDER BY p.rating DESC LIMIT 6");
$featuredProducts = $featuredStmt->fetchAll();

// New arrivals
$newStmt = $db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_new = 1 ORDER BY p.created_at DESC LIMIT 4");
$newProducts = $newStmt->fetchAll();

// Categories
$catStmt = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id");
$categories = $catStmt->fetchAll();

// Stats
$totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalBrands = $db->query("SELECT COUNT(DISTINCT brand) FROM products")->fetchColumn();
$avgRating = $db->query("SELECT AVG(rating) FROM products WHERE rating > 0")->fetchColumn();
?>

<div class="page-content">

<!-- ===== HERO SECTION ===== -->
<section class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-950 via-dark-900 to-brand-950 opacity-95"></div>
        <!-- Decorative circles -->
        <div class="absolute top-1/4 right-1/4 w-96 h-96 bg-brand-900 rounded-full opacity-10 blur-3xl"></div>
        <div class="absolute bottom-1/4 left-1/4 w-64 h-64 bg-brand-700 rounded-full opacity-10 blur-3xl"></div>
        <!-- Grid lines -->
        <div style="background-image: linear-gradient(rgba(122,0,0,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(122,0,0,0.05) 1px, transparent 1px); background-size: 40px 40px;" class="absolute inset-0"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Text Content -->
            <div>
                <div class="inline-flex items-center gap-2 bg-brand-950 border border-brand-800 rounded-full px-4 py-1.5 mb-8">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                    <span class="text-neon-400 text-xs font-medium font-display tracking-widest uppercase">Premium Audio Store</span>
                </div>
                
                <h1 class="font-display font-extrabold text-5xl sm:text-6xl lg:text-7xl text-white leading-none mb-6">
                    RASAKAN<br>
                    <span class="gradient-text">SUARA</span><br>
                    TERBAIK
                </h1>
                
                <p class="text-dark-400 text-lg leading-relaxed mb-10 max-w-md">
                    Temukan koleksi earphone, headphone, dan speaker premium. Kualitas studio, kenyamanan sehari-hari.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="<?= $baseUrl ?>/products.php" class="btn-primary font-display font-bold text-white px-8 py-4 rounded-xl text-center flex items-center justify-center gap-2">
                        <i class="fa-solid fa-headphones"></i>
                        Jelajahi Produk
                    </a>
                    <a href="<?= $baseUrl ?>/about.php" class="border border-dark-700 hover:border-brand-700 font-display font-semibold text-dark-300 hover:text-white px-8 py-4 rounded-xl text-center transition-all duration-300">
                        Tentang Kami
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-14 pt-10 border-t border-dark-800">
                    <div>
                        <div class="font-display font-bold text-3xl text-white"><?= $totalProducts ?>+</div>
                        <div class="text-dark-500 text-xs mt-1 uppercase tracking-wide">Produk</div>
                    </div>
                    <div>
                        <div class="font-display font-bold text-3xl text-white"><?= $totalBrands ?>+</div>
                        <div class="text-dark-500 text-xs mt-1 uppercase tracking-wide">Brand</div>
                    </div>
                    <div>
                        <div class="font-display font-bold text-3xl text-white"><?= number_format($avgRating, 1) ?></div>
                        <div class="text-dark-500 text-xs mt-1 uppercase tracking-wide">Rating</div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="hidden lg:flex items-center justify-center">
                <div class="relative">
                    <!-- Outer glow ring -->
                    <div class="absolute inset-0 rounded-full bg-brand-900 opacity-20 blur-2xl scale-110 animate-pulse-slow"></div>
                    <!-- Main circle -->
                    <div class="relative w-80 h-80 rounded-full border border-brand-900 flex items-center justify-center glow-blue">
                        <div class="w-64 h-64 rounded-full border border-brand-800 flex items-center justify-center">
                            <div class="w-48 h-48 rounded-full bg-gradient-to-br from-brand-900 to-dark-900 flex items-center justify-center">
                                <i class="fa-solid fa-headphones text-brand-500 text-8xl"></i>
                            </div>
                        </div>
                        <!-- Decorative dots -->
                        <div class="absolute top-4 right-8 w-3 h-3 rounded-full bg-brand-600 animate-pulse"></div>
                        <div class="absolute bottom-8 left-4 w-2 h-2 rounded-full bg-brand-800"></div>
                        <div class="absolute top-1/2 -right-4 w-2 h-2 rounded-full bg-brand-700"></div>
                    </div>
                    <!-- Floating badges -->
                    <div class="absolute -top-4 -left-8 bg-dark-800 border border-dark-700 rounded-xl px-4 py-2 shadow-xl">
                        <div class="text-xs text-dark-400">Baterai</div>
                        <div class="font-display font-bold text-white text-sm">60 Jam</div>
                    </div>
                    <div class="absolute -bottom-4 -right-8 bg-dark-800 border border-dark-700 rounded-xl px-4 py-2 shadow-xl">
                        <div class="text-xs text-dark-400">Noise Cancel</div>
                        <div class="font-display font-bold text-neon-400 text-sm">-40dB ANC</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-dark-600 animate-bounce">
        <i class="fa-solid fa-chevron-down text-sm"></i>
    </div>
</section>

<!-- ===== CATEGORIES SECTION ===== -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-brand-500 font-display text-xs tracking-widest uppercase mb-2">Kategori</p>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-white">Temukan Kategori</h2>
            </div>
            <a href="<?= $baseUrl ?>/products.php" class="text-dark-400 hover:text-neon-400 text-sm transition-colors hidden sm:block">
                Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <?php
            $catIcons = ['tws' => 'fa-headphones', 'over-ear' => 'fa-headset', 'gaming' => 'fa-gamepad', 'speaker' => 'fa-volume-high', 'accessories' => 'fa-plug'];
            foreach ($categories as $cat): 
            ?>
            <a href="<?= $baseUrl ?>/products.php?category=<?= $cat['id'] ?>" 
               class="group bg-dark-900 border border-dark-800 hover:border-brand-800 rounded-2xl p-5 text-center transition-all duration-300 hover:glow-blue-sm">
                <div class="w-14 h-14 mx-auto rounded-xl bg-dark-800 group-hover:bg-brand-950 flex items-center justify-center mb-3 transition-all duration-300">
                    <i class="fa-solid <?= $catIcons[$cat['slug']] ?? 'fa-music' ?> text-2xl text-dark-500 group-hover:text-brand-500 transition-colors"></i>
                </div>
                <div class="font-display font-semibold text-sm text-dark-200 group-hover:text-white transition-colors leading-tight"><?= htmlspecialchars($cat['name']) ?></div>
                <div class="text-dark-600 text-xs mt-1"><?= $cat['product_count'] ?> produk</div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="py-20 bg-dark-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-brand-500 font-display text-xs tracking-widest uppercase mb-2">Pilihan Terbaik</p>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-white">Produk Unggulan</h2>
            </div>
            <a href="<?= $baseUrl ?>/products.php?featured=1" class="text-dark-400 hover:text-neon-400 text-sm transition-colors hidden sm:block">
                Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($featuredProducts as $product): ?>
            <a href="<?= $baseUrl ?>/product-detail.php?id=<?= $product['id'] ?>" class="product-card block bg-dark-900 border border-dark-800 rounded-2xl overflow-hidden group">
                <!-- Image Area -->
                <div class="card-img-wrapper h-52 bg-gradient-to-br from-dark-800 to-dark-900 flex items-center justify-center relative transition-all duration-300">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="h-40 object-contain">
                    <?php else: ?>
                        <i class="fa-solid fa-headphones text-dark-700 text-7xl"></i>
                    <?php endif; ?>
                    
                    <!-- Badges -->
                    <div class="absolute top-3 left-3 flex flex-col gap-1">
                        <?php if ($product['is_new']): ?>
                        <span class="badge-new text-white px-2 py-0.5 rounded font-display font-bold tracking-widest uppercase">NEW</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Quick view -->
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 flex items-center justify-center transition-all duration-300 opacity-0 group-hover:opacity-100">
                        <span class="bg-brand-700 text-white text-xs font-display font-bold px-4 py-2 rounded-lg uppercase tracking-wide">Lihat Detail</span>
                    </div>
                </div>

                <!-- Info -->
                <div class="p-5">
                    <div class="text-brand-500 text-xs font-medium mb-1"><?= htmlspecialchars($product['category_name'] ?? '') ?></div>
                    <h3 class="font-display font-semibold text-white text-base mb-2 line-clamp-1 group-hover:text-neon-400 transition-colors"><?= htmlspecialchars($product['name']) ?></h3>
                    
                    <!-- Rating -->
                    <div class="flex items-center gap-1 mb-3">
                        <?php 
                        $rating = round($product['rating']);
                        for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-solid fa-star text-xs <?= $i <= $rating ? 'star-filled' : 'star-empty' ?>"></i>
                        <?php endfor; ?>
                        <span class="text-dark-500 text-xs ml-1">(<?= $product['review_count'] ?>)</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="font-display font-bold text-white text-lg"><?= formatRupiah($product['price']) ?></span>
                        <span class="text-dark-600 text-xs">Stok: <?= $product['stock'] ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== PROMO BANNER ===== -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl glow-blue" style="background: linear-gradient(135deg, #06003d 0%, #020f4b 50%, #0a0000 100%);">
            <!-- Background decoration -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-brand-900 rounded-full opacity-10 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-brand-800 rounded-full opacity-10 blur-3xl translate-y-1/2 -translate-x-1/2"></div>
            
            <div class="relative z-10 p-10 md:p-16 flex flex-col md:flex-row items-center gap-8">
                <div class="flex-1 text-center md:text-left">
                    <div class="inline-block bg-brand-900 text-neon-300 text-xs font-display font-bold px-3 py-1 rounded-full mb-4 tracking-widest uppercase">🔥 Special Offer</div>
                    <h2 class="font-display font-extrabold text-3xl md:text-5xl text-white mb-4">
                        FREE ONGKIR<br>
                        <span class="text-neon-400">SE-INDONESIA</span>
                    </h2>
                    <p class="text-dark-400 mb-8 max-w-md">Untuk setiap pembelian di atas Rp 500.000. Nikmati pengiriman gratis ke seluruh penjuru nusantara.</p>
                    <a href="<?= $baseUrl ?>/products.php" class="btn-primary inline-flex items-center gap-2 text-white font-display font-bold px-8 py-4 rounded-xl">
                        <i class="fa-solid fa-truck"></i>
                        Belanja Sekarang
                    </a>
                </div>
                <div class="flex-shrink-0">
                    <div class="w-40 h-40 md:w-56 md:h-56 rounded-full border-2 border-brand-800 flex items-center justify-center">
                        <div class="text-center">
                            <div class="font-display font-extrabold text-6xl md:text-7xl text-brand-500">0</div>
                            <div class="font-display font-bold text-white text-xl">ONGKIR</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== NEW ARRIVALS ===== -->
<?php if (!empty($newProducts)): ?>
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <p class="text-brand-500 font-display text-xs tracking-widest uppercase mb-2">Baru Datang</p>
            <h2 class="font-display font-bold text-3xl sm:text-4xl text-white">Produk Terbaru</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($newProducts as $product): ?>
            <a href="<?= $baseUrl ?>/product-detail.php?id=<?= $product['id'] ?>" class="product-card block bg-dark-900 border border-dark-800 hover:border-brand-800 rounded-2xl overflow-hidden group">
                <div class="card-img-wrapper h-44 bg-dark-800 flex items-center justify-center relative transition-all duration-300">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="h-32 object-contain">
                    <?php else: ?>
                        <i class="fa-solid fa-headphones text-dark-700 text-6xl"></i>
                    <?php endif; ?>
                    <div class="absolute top-3 left-3">
                        <span class="badge-new text-white px-2 py-0.5 rounded text-xs font-display font-bold tracking-widest uppercase">NEW</span>
                    </div>
                </div>
                <div class="p-4">
                    <div class="text-dark-500 text-xs mb-1"><?= htmlspecialchars($product['brand']) ?></div>
                    <h3 class="font-display font-semibold text-sm text-white line-clamp-1 group-hover:text-neon-400 transition-colors mb-2"><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="font-display font-bold text-neon-400"><?= formatRupiah($product['price']) ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== WHY CHOOSE US ===== -->
<section class="py-20 bg-dark-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-brand-500 font-display text-xs tracking-widest uppercase mb-2">Keunggulan Kami</p>
            <h2 class="font-display font-bold text-3xl sm:text-4xl text-white">Mengapa HOREG Audio?</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php 
            $features = [
                ['fa-certificate', 'Produk Bergaransi', 'Semua produk bergaransi resmi minimal 1 tahun dari distributor terpercaya.'],
                ['fa-truck-fast', 'Pengiriman Cepat', 'Pengiriman same-day untuk area Jakarta dan 1-3 hari untuk seluruh Indonesia.'],
                ['fa-headset', 'Support 24/7', 'Tim support kami siap membantu kapan saja melalui chat, email, atau telepon.'],
                ['fa-rotate-left', 'Easy Return', 'Tidak puas? Return mudah dalam 7 hari tanpa pertanyaan yang rumit.'],
            ];
            foreach ($features as $f): ?>
            <div class="bg-dark-900 border border-dark-800 hover:border-brand-900 rounded-2xl p-6 text-center group transition-all duration-300">
                <div class="w-14 h-14 mx-auto rounded-xl bg-brand-950 flex items-center justify-center mb-4 group-hover:glow-blue-sm transition-all duration-300">
                    <i class="fa-solid <?= $f[0] ?> text-xl text-brand-500"></i>
                </div>
                <h4 class="font-display font-semibold text-white mb-2"><?= $f[1] ?></h4>
                <p class="text-dark-500 text-sm leading-relaxed"><?= $f[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>