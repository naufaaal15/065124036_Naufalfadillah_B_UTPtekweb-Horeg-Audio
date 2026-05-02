<?php
$baseUrl = '/toko_audio';
require_once __DIR__ . '/config/database.php';

$db = getDB();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

if ($id > 0) {
    $stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}

if (!$product) {
    header("Location: $baseUrl/products.php");
    exit;
}

$pageTitle = $product['name'];
require_once __DIR__ . '/includes/header.php';

// Related products
$related = $db->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$related->execute([$product['category_id'], $id]);
$relatedProducts = $related->fetchAll();
?>

<div class="page-content">

<!-- Breadcrumb -->
<div class="bg-dark-950 border-b border-dark-800 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-dark-500">
            <a href="<?= $baseUrl ?>/index.php" class="hover:text-maroon-400 transition-colors">Beranda</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="<?= $baseUrl ?>/products.php" class="hover:text-maroon-400 transition-colors">Produk</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="<?= $baseUrl ?>/products.php?category=<?= $product['category_id'] ?>" class="hover:text-maroon-400 transition-colors">
                <?= htmlspecialchars($product['category_name']) ?>
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-dark-300 truncate max-w-xs"><?= htmlspecialchars($product['name']) ?></span>
        </div>
    </div>
</div>

<!-- Product Detail -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        
        <!-- Product Image -->
        <div>
            <div class="bg-gradient-to-br from-dark-900 to-dark-950 border border-dark-800 rounded-3xl h-96 flex items-center justify-center relative">
                <?php if (!empty($product['image'])): ?>
                    <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="h-72 object-contain">
                <?php else: ?>
                    <i class="fa-solid fa-headphones text-dark-700 text-9xl"></i>
                <?php endif; ?>
                
                <div class="absolute top-4 left-4 flex flex-col gap-2">
                    <?php if ($product['is_new']): ?>
                    <span class="badge-new text-white px-3 py-1 rounded-lg font-display font-bold text-xs tracking-widest uppercase">NEW</span>
                    <?php endif; ?>
                    <?php if ($product['is_featured']): ?>
                    <span class="badge-featured text-white px-3 py-1 rounded-lg font-display font-bold text-xs tracking-widest uppercase">UNGGULAN</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Thumbnails placeholder -->
            <div class="grid grid-cols-4 gap-3 mt-4">
                <?php for ($i = 0; $i < 4; $i++): ?>
                <div class="h-16 bg-dark-900 border <?= $i === 0 ? 'border-maroon-700' : 'border-dark-800' ?> rounded-xl flex items-center justify-center cursor-pointer hover:border-maroon-700 transition-colors">
                    <i class="fa-solid fa-headphones text-dark-700 text-xl"></i>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <div class="mb-2 flex items-center gap-3">
                <a href="<?= $baseUrl ?>/products.php?category=<?= $product['category_id'] ?>" 
                   class="text-maroon-500 text-sm hover:text-maroon-400 transition-colors">
                    <?= htmlspecialchars($product['category_name']) ?>
                </a>
                <span class="text-dark-700">•</span>
                <span class="text-dark-500 text-sm"><?= htmlspecialchars($product['brand']) ?></span>
            </div>
            
            <h1 class="font-display font-bold text-3xl text-white mb-4 leading-tight">
                <?= htmlspecialchars($product['name']) ?>
            </h1>

            <!-- Rating -->
            <div class="flex items-center gap-3 mb-6">
                <div class="flex items-center gap-1">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fa-solid fa-star <?= $i <= round($product['rating']) ? 'star-filled' : 'star-empty' ?>"></i>
                    <?php endfor; ?>
                </div>
                <span class="text-white font-semibold"><?= $product['rating'] ?></span>
                <span class="text-dark-500 text-sm"><?= $product['review_count'] ?> ulasan</span>
            </div>

            <!-- Price -->
            <div class="mb-6">
                <div class="font-display font-extrabold text-4xl text-white"><?= formatRupiah($product['price']) ?></div>
            </div>

            <!-- Stock Status -->
            <div class="flex items-center gap-2 mb-6">
                <?php if ($product['stock'] > 10): ?>
                <div class="flex items-center gap-2 bg-green-950 border border-green-900 rounded-lg px-3 py-2">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    <span class="text-green-400 text-sm font-medium">Tersedia — <?= $product['stock'] ?> unit</span>
                </div>
                <?php elseif ($product['stock'] > 0): ?>
                <div class="flex items-center gap-2 bg-yellow-950 border border-yellow-900 rounded-lg px-3 py-2">
                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                    <span class="text-yellow-400 text-sm font-medium">Hampir Habis — <?= $product['stock'] ?> unit</span>
                </div>
                <?php else: ?>
                <div class="flex items-center gap-2 bg-red-950 border border-red-900 rounded-lg px-3 py-2">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    <span class="text-red-400 text-sm font-medium">Stok Habis</span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <div class="bg-dark-900 border border-dark-800 rounded-xl p-5 mb-6">
                <h3 class="font-display font-semibold text-white text-sm mb-2">Deskripsi Produk</h3>
                <p class="text-dark-400 text-sm leading-relaxed">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>
            </div>

            <!-- Specs Grid -->
            <div class="grid grid-cols-2 gap-3 mb-8">
                <?php
                $specs = [
                    ['fa-tag', 'Brand', $product['brand']],
                    ['fa-layer-group', 'Kategori', $product['category_name']],
                    ['fa-star', 'Rating', $product['rating'] . '/5.0'],
                    ['fa-boxes-stacked', 'Stok', $product['stock'] . ' unit'],
                ];
                foreach ($specs as $spec): ?>
                <div class="bg-dark-900 border border-dark-800 rounded-xl p-3 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-maroon-950 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid <?= $spec[0] ?> text-maroon-600 text-xs"></i>
                    </div>
                    <div>
                        <div class="text-dark-600 text-xs"><?= $spec[1] ?></div>
                        <div class="text-white text-sm font-medium"><?= htmlspecialchars($spec[2] ?? '') ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3">
                <button class="flex-1 btn-primary text-white font-display font-bold py-4 rounded-xl flex items-center justify-center gap-2 <?= $product['stock'] === 0 ? 'opacity-50 cursor-not-allowed' : '' ?>"
                        <?= $product['stock'] === 0 ? 'disabled' : '' ?>>
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?= $product['stock'] > 0 ? 'Beli Sekarang' : 'Stok Habis' ?>
                </button>
                <button class="px-6 py-4 border border-dark-700 hover:border-maroon-700 text-dark-300 hover:text-white rounded-xl transition-all duration-300 flex items-center gap-2">
                    <i class="fa-regular fa-heart"></i>
                    Wishlist
                </button>
            </div>

            <!-- Guarantees -->
            <div class="grid grid-cols-3 gap-3 mt-6">
                <div class="text-center">
                    <i class="fa-solid fa-certificate text-maroon-600 mb-1"></i>
                    <div class="text-dark-500 text-xs">Bergaransi</div>
                </div>
                <div class="text-center">
                    <i class="fa-solid fa-truck text-maroon-600 mb-1"></i>
                    <div class="text-dark-500 text-xs">Free Ongkir</div>
                </div>
                <div class="text-center">
                    <i class="fa-solid fa-rotate-left text-maroon-600 mb-1"></i>
                    <div class="text-dark-500 text-xs">7-Day Return</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
<section class="py-16 bg-dark-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display font-bold text-2xl text-white mb-8">Produk Serupa</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php foreach ($relatedProducts as $rp): ?>
            <a href="<?= $baseUrl ?>/product-detail.php?id=<?= $rp['id'] ?>" 
               class="product-card block bg-dark-900 border border-dark-800 hover:border-maroon-800 rounded-xl overflow-hidden group">
                <div class="card-img-wrapper h-36 bg-dark-800 flex items-center justify-center transition-all duration-300">
                    <?php if (!empty($rp['image'])): ?>
                    <img src="<?= htmlspecialchars($rp['image']) ?>" class="h-24 object-contain">
                    <?php else: ?>
                    <i class="fa-solid fa-headphones text-dark-700 text-5xl"></i>
                    <?php endif; ?>
                </div>
                <div class="p-3">
                    <h4 class="font-display font-semibold text-white text-xs line-clamp-1 group-hover:text-maroon-400 transition-colors mb-1"><?= htmlspecialchars($rp['name']) ?></h4>
                    <div class="font-bold text-maroon-500 text-sm"><?= formatRupiah($rp['price']) ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
