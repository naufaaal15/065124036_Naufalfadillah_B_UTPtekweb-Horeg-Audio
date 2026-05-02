<?php
$pageTitle = 'Semua Produk';
$baseUrl = '/toko_audio';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Filters
$categoryId  = isset($_GET['category'])  ? (int)$_GET['category']  : 0;
$featured    = isset($_GET['featured'])  ? (int)$_GET['featured']  : 0;
$search      = isset($_GET['search'])    ? sanitize($_GET['search']): '';
$sortBy      = isset($_GET['sort'])      ? $_GET['sort']            : 'newest';
$minPrice    = isset($_GET['min_price']) ? (float)$_GET['min_price']: 0;
$maxPrice    = isset($_GET['max_price']) ? (float)$_GET['max_price']: 0;

// Build query
$where = ['1=1'];
$params = [];

if ($categoryId) {
    $where[] = 'p.category_id = ?';
    $params[] = $categoryId;
}
if ($featured) {
    $where[] = 'p.is_featured = 1';
}
if ($search) {
    $where[] = '(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($minPrice > 0) {
    $where[] = 'p.price >= ?';
    $params[] = $minPrice;
}
if ($maxPrice > 0) {
    $where[] = 'p.price <= ?';
    $params[] = $maxPrice;
}

$orderBy = match($sortBy) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'rating'     => 'p.rating DESC',
    'name'       => 'p.name ASC',
    default      => 'p.created_at DESC',
};

$whereStr = implode(' AND ', $where);
$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereStr ORDER BY $orderBy";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Categories for filter
$categories = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id")->fetchAll();
$totalCount = count($products);
?>

<div class="page-content">

<!-- Page Header -->
<div class="bg-dark-950 border-b border-dark-800 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-blue-600 text-xs font-display tracking-widest uppercase mb-1">Katalog</p>
                <h1 class="font-display font-bold text-3xl text-white">
                    <?= $search ? 'Hasil: "' . htmlspecialchars($search) . '"' : 'Semua Produk' ?>
                </h1>
                <p class="text-dark-500 text-sm mt-1"><?= $totalCount ?> produk ditemukan</p>
            </div>
            <!-- Search -->
            <form method="GET" action="" class="flex gap-2 w-full sm:w-auto">
                <?php if ($categoryId): ?><input type="hidden" name="category" value="<?= $categoryId ?>"><?php endif; ?>
                <div class="relative flex-1 sm:w-72">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-dark-500 text-sm"></i>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                           placeholder="Cari produk atau brand..."
                           class="input-dark w-full pl-9 pr-4 py-2.5 rounded-lg text-sm">
                </div>
                <button type="submit" class="btn-primary text-white px-4 py-2.5 rounded-lg text-sm">Cari</button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- ===== SIDEBAR FILTER ===== -->
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-dark-900 border border-dark-800 rounded-2xl p-5 sticky top-20">
                <h3 class="font-display font-bold text-white mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-filter text-blue-600 text-sm"></i>
                    Filter
                </h3>

                <form method="GET" action="" id="filter-form">
                    <?php if ($search): ?><input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>"><?php endif; ?>
                    
                    <!-- Category -->
                    <div class="mb-6">
                        <label class="text-dark-400 text-xs font-display tracking-widest uppercase mb-3 block">Kategori</label>
                        <div class="space-y-1.5">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="category" value="0" 
                                       <?= $categoryId === 0 ? 'checked' : '' ?>
                                       class="accent-blue-600" onchange="this.form.submit()">
                                <span class="text-sm text-dark-300 group-hover:text-white transition-colors">Semua Kategori</span>
                            </label>
                            <?php foreach ($categories as $cat): ?>
                            <label class="flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="category" value="<?= $cat['id'] ?>"
                                           <?= $categoryId === (int)$cat['id'] ? 'checked' : '' ?>
                                           class="accent-blue-600" onchange="this.form.submit()">
                                    <span class="text-sm text-dark-300 group-hover:text-white transition-colors"><?= htmlspecialchars($cat['name']) ?></span>
                                </div>
                                <span class="text-dark-600 text-xs"><?= $cat['product_count'] ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="mb-6">
                        <label class="text-dark-400 text-xs font-display tracking-widest uppercase mb-3 block">Urutkan</label>
                        <select name="sort" onchange="this.form.submit()" class="input-dark w-full px-3 py-2 rounded-lg text-sm">
                            <option value="newest"     <?= $sortBy === 'newest'     ? 'selected' : '' ?>>Terbaru</option>
                            <option value="price_asc"  <?= $sortBy === 'price_asc'  ? 'selected' : '' ?>>Harga Termurah</option>
                            <option value="price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>>Harga Termahal</option>
                            <option value="rating"     <?= $sortBy === 'rating'     ? 'selected' : '' ?>>Rating Tertinggi</option>
                            <option value="name"       <?= $sortBy === 'name'       ? 'selected' : '' ?>>Nama A-Z</option>
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-6">
                        <label class="text-dark-400 text-xs font-display tracking-widest uppercase mb-3 block">Harga</label>
                        <div class="flex gap-2 items-center">
                            <input type="number" name="min_price" value="<?= $minPrice ?: '' ?>" placeholder="Min" 
                                   class="input-dark w-full px-3 py-2 rounded-lg text-xs">
                            <span class="text-dark-600">—</span>
                            <input type="number" name="max_price" value="<?= $maxPrice ?: '' ?>" placeholder="Max" 
                                   class="input-dark w-full px-3 py-2 rounded-lg text-xs">
                        </div>
                        <button type="submit" class="mt-3 w-full btn-primary text-white text-xs font-display py-2 rounded-lg">Terapkan</button>
                    </div>

                    <!-- Clear -->
                    <?php if ($categoryId || $search || $minPrice || $maxPrice): ?>
                    <a href="<?= $baseUrl ?>/products.php" class="block w-full text-center text-dark-500 hover:text-blue-400 text-xs transition-colors border border-dark-700 hover:border-blue-800 rounded-lg py-2">
                        <i class="fa-solid fa-xmark mr-1"></i> Reset Filter
                    </a>
                    <?php endif; ?>
                </form>
            </div>
        </aside>

        <!-- ===== PRODUCTS GRID ===== -->
        <div class="flex-1">
            <?php if (empty($products)): ?>
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="w-24 h-24 mx-auto rounded-full bg-dark-900 flex items-center justify-center mb-5">
                    <i class="fa-solid fa-headphones text-dark-700 text-4xl"></i>
                </div>
                <h3 class="font-display font-semibold text-white text-xl mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-dark-500 mb-6">Coba kata kunci atau filter yang berbeda.</p>
                <a href="<?= $baseUrl ?>/products.php" class="btn-primary inline-block text-white font-display px-6 py-3 rounded-xl text-sm">
                    Lihat Semua Produk
                </a>
            </div>
            <?php else: ?>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                <?php foreach ($products as $product): ?>
                <a href="<?= $baseUrl ?>/product-detail.php?id=<?= $product['id'] ?>" 
                   class="product-card block bg-dark-900 border border-dark-800 hover:border-blue-800 rounded-2xl overflow-hidden group">
                    <!-- Image -->
                    <div class="card-img-wrapper h-48 bg-gradient-to-br from-dark-800 to-dark-900 flex items-center justify-center relative transition-all duration-300">
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="h-36 object-contain">
                        <?php else: ?>
                            <i class="fa-solid fa-headphones text-dark-700 text-6xl"></i>
                        <?php endif; ?>
                        <div class="absolute top-3 left-3 flex flex-col gap-1">
                            <?php if ($product['is_new']): ?>
                            <span class="badge-new text-white px-2 py-0.5 rounded font-display font-bold text-xs tracking-widest uppercase">NEW</span>
                            <?php endif; ?>
                            <?php if ($product['is_featured']): ?>
                            <span class="badge-featured text-white px-2 py-0.5 rounded font-display font-bold text-xs tracking-widest uppercase">★</span>
                            <?php endif; ?>
                        </div>
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <span class="bg-blue-700 text-white text-xs font-display font-bold px-3 py-1.5 rounded-lg uppercase tracking-wide">Detail</span>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-blue-600 text-xs"><?= htmlspecialchars($product['category_name'] ?? '') ?></span>
                            <span class="text-dark-600 text-xs"><?= htmlspecialchars($product['brand']) ?></span>
                        </div>
                        <h3 class="font-display font-semibold text-white text-sm mb-2 line-clamp-1 group-hover:text-blue-400 transition-colors">
                            <?= htmlspecialchars($product['name']) ?>
                        </h3>
                        
                        <!-- Rating -->
                        <div class="flex items-center gap-0.5 mb-3">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa-solid fa-star text-xs <?= $i <= round($product['rating']) ? 'star-filled' : 'star-empty' ?>"></i>
                            <?php endfor; ?>
                            <span class="text-dark-600 text-xs ml-1"><?= $product['rating'] ?> (<?= $product['review_count'] ?>)</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="font-display font-bold text-white"><?= formatRupiah($product['price']) ?></span>
                            <span class="text-xs <?= $product['stock'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                                <?= $product['stock'] > 0 ? 'Tersedia' : 'Habis' ?>
                            </span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
