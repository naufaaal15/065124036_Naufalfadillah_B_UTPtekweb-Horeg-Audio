<?php
$baseUrl = '/toko_audio';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$error = $success = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = sanitize($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $brand       = sanitize($_POST['brand'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $stock       = (int)($_POST['stock'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $rating      = (float)($_POST['rating'] ?? 0);
    $review_count= (int)($_POST['review_count'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_new      = isset($_POST['is_new']) ? 1 : 0;
    $image       = sanitize($_POST['image'] ?? '');
    $slug        = generateSlug($name);

    if (empty($name) || $price <= 0) {
        $error = 'Nama produk dan harga wajib diisi.';
    } else {
        // Pastikan slug unik
        $check = $db->prepare("SELECT COUNT(*) FROM products WHERE slug = ?");
        $check->execute([$slug]);
        if ($check->fetchColumn() > 0) {
            $slug .= '-' . time();
        }

        $stmt = $db->prepare("INSERT INTO products (category_id, name, slug, description, price, stock, image, brand, rating, review_count, is_featured, is_new) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        if ($stmt->execute([$category_id, $name, $slug, $description, $price, $stock, $image, $brand, $rating, $review_count, $is_featured, $is_new])) {
            header("Location: $baseUrl/admin/index.php?success=Produk+berhasil+ditambahkan");
            exit;
        } else {
            $error = 'Gagal menambahkan produk. Coba lagi.';
        }
    }
}

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk — HOREG Audio Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a',950:'#0f1f5c' },
                        neon:  { 400:'#38bdf8',500:'#0ea5e9' },
                        dark:  { 600:'#525252',700:'#393939',800:'#262626',900:'#161616',950:'#0a0a0a' }
                    },
                    fontFamily: { 'display':['Syne','sans-serif'] }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,.font-display { font-family: 'Syne', sans-serif; }
        body { background: #07090f; color: #e0e0e0; }
        .sidebar { background: #0d0d0d; border-right: 1px solid #1a1a1a; }
        .nav-item { transition: all 0.2s; border-left: 2px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #071030; color: #38bdf8; border-left-color: #2563eb; }
        .input-dark { background: #0d1117; border: 1px solid #393939; color: #e0e0e0; transition: all 0.3s; }
        .input-dark:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.18); }
        .btn-primary { background: linear-gradient(135deg,#2563eb,#1e3a8a); transition: all 0.3s; }
        .btn-primary:hover { box-shadow: 0 0 20px rgba(37,99,235,0.5); transform: translateY(-1px); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #1d4ed8; border-radius: 3px; }
    </style>
</head>
<body class="min-h-screen flex">

<!-- Sidebar -->
<aside class="sidebar w-60 fixed left-0 top-0 bottom-0 z-40 hidden md:flex flex-col">
    <div class="p-5 border-b border-dark-800">
        <a href="<?= $baseUrl ?>/admin/index.php" class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-brand-700 flex items-center justify-center">
                <i class="fa-solid fa-headphones text-white text-sm"></i>
            </div>
            <div>
                <div class="font-display font-bold text-sm text-white">HOREG</div>
                <div class="text-dark-600 text-xs -mt-0.5">Admin Panel</div>
            </div>
        </a>
    </div>
    <nav class="flex-1 p-3 space-y-1 mt-2">
        <a href="<?= $baseUrl ?>/admin/index.php" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-dark-600">
            <i class="fa-solid fa-boxes-stacked w-4 text-center"></i> Kelola Produk
        </a>
        <a href="<?= $baseUrl ?>/admin/product-add.php" class="nav-item active flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm">
            <i class="fa-solid fa-plus w-4 text-center"></i> Tambah Produk
        </a>
        <div class="border-t border-dark-800 my-3"></div>
        <a href="<?= $baseUrl ?>/index.php" target="_blank" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-dark-600">
            <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center"></i> Lihat Website
        </a>
    </nav>
</aside>

<!-- Main -->
<div class="flex-1 md:ml-60 flex flex-col min-h-screen">
    <!-- Header -->
    <header class="bg-dark-950 border-b border-dark-800 px-6 py-4 flex items-center justify-between sticky top-0 z-30">
        <div>
            <h1 class="font-display font-bold text-white text-xl">Tambah Produk Baru</h1>
            <p class="text-dark-600 text-xs mt-0.5">Isi semua detail produk di bawah ini</p>
        </div>
        <a href="<?= $baseUrl ?>/admin/index.php" class="border border-dark-700 hover:border-brand-700 text-dark-400 hover:text-white px-4 py-2 rounded-lg text-sm transition-all flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </header>

    <main class="flex-1 p-6">
        <?php if ($error): ?>
        <div class="bg-red-950 border border-red-900 text-red-400 text-sm px-4 py-3 rounded-xl flex items-center gap-2 mb-6">
            <i class="fa-solid fa-circle-exclamation"></i> <?= $error ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left: Main Info -->
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-dark-900 border border-dark-800 rounded-2xl p-6">
                    <h2 class="font-display font-semibold text-white mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-brand-500 text-sm"></i> Informasi Produk
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                   placeholder="Contoh: SoundPro TWS Elite X1"
                                   class="input-dark w-full px-4 py-3 rounded-xl text-sm" required>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Brand <span class="text-red-500">*</span></label>
                                <input type="text" name="brand" value="<?= htmlspecialchars($_POST['brand'] ?? '') ?>"
                                       placeholder="Contoh: Sony, JBL, Bose..."
                                       class="input-dark w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                            <div>
                                <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Kategori</label>
                                <select name="category_id" class="input-dark w-full px-4 py-3 rounded-xl text-sm">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Deskripsi Produk</label>
                            <textarea name="description" rows="5" placeholder="Tulis deskripsi lengkap produk..."
                                      class="input-dark w-full px-4 py-3 rounded-xl text-sm resize-none"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                        <div>
                            <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">URL Gambar</label>
                            <input type="text" name="image" value="<?= htmlspecialchars($_POST['image'] ?? '') ?>"
                                   placeholder="https://contoh.com/gambar.jpg (opsional)"
                                   class="input-dark w-full px-4 py-3 rounded-xl text-sm">
                            <p class="text-dark-600 text-xs mt-1">Masukkan URL gambar produk. Kosongkan jika tidak ada.</p>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Stock -->
                <div class="bg-dark-900 border border-dark-800 rounded-2xl p-6">
                    <h2 class="font-display font-semibold text-white mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-tag text-brand-500 text-sm"></i> Harga & Stok
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-dark-500 text-sm">Rp</span>
                                <input type="number" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                                       placeholder="0" min="0" step="1000"
                                       class="input-dark w-full pl-10 pr-4 py-3 rounded-xl text-sm" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Stok</label>
                            <input type="number" name="stock" value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>"
                                   placeholder="0" min="0"
                                   class="input-dark w-full px-4 py-3 rounded-xl text-sm">
                        </div>
                    </div>
                </div>

                <!-- Rating -->
                <div class="bg-dark-900 border border-dark-800 rounded-2xl p-6">
                    <h2 class="font-display font-semibold text-white mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-star text-yellow-500 text-sm"></i> Rating & Ulasan
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Rating (0.0 - 5.0)</label>
                            <input type="number" name="rating" value="<?= htmlspecialchars($_POST['rating'] ?? '0') ?>"
                                   placeholder="4.5" min="0" max="5" step="0.1"
                                   class="input-dark w-full px-4 py-3 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-dark-400 text-xs font-display tracking-widest uppercase mb-2">Jumlah Ulasan</label>
                            <input type="number" name="review_count" value="<?= htmlspecialchars($_POST['review_count'] ?? '0') ?>"
                                   placeholder="0" min="0"
                                   class="input-dark w-full px-4 py-3 rounded-xl text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Status & Submit -->
            <div class="space-y-5">
                <div class="bg-dark-900 border border-dark-800 rounded-2xl p-6">
                    <h2 class="font-display font-semibold text-white mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-toggle-on text-brand-500 text-sm"></i> Status Produk
                    </h2>
                    <div class="space-y-4">
                        <label class="flex items-center gap-3 cursor-pointer p-3 rounded-xl border border-dark-700 hover:border-brand-800 transition-all">
                            <input type="checkbox" name="is_featured" value="1" <?= isset($_POST['is_featured']) ? 'checked' : '' ?>
                                   class="w-4 h-4 accent-blue-600 rounded">
                            <div>
                                <div class="text-white text-sm font-medium">Produk Unggulan</div>
                                <div class="text-dark-600 text-xs">Tampil di halaman beranda</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer p-3 rounded-xl border border-dark-700 hover:border-brand-800 transition-all">
                            <input type="checkbox" name="is_new" value="1" <?= isset($_POST['is_new']) ? 'checked' : '' ?>
                                   class="w-4 h-4 accent-blue-600 rounded">
                            <div>
                                <div class="text-white text-sm font-medium">Produk Baru</div>
                                <div class="text-dark-600 text-xs">Tampilkan badge NEW</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Preview -->
                <div class="bg-dark-900 border border-dark-800 rounded-2xl p-6">
                    <h2 class="font-display font-semibold text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-eye text-brand-500 text-sm"></i> Preview
                    </h2>
                    <div class="bg-dark-950 rounded-xl p-4 text-center border border-dark-800">
                        <div class="w-16 h-16 mx-auto rounded-xl bg-dark-800 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-headphones text-dark-600 text-2xl"></i>
                        </div>
                        <div class="text-white text-sm font-medium" id="preview-name">Nama Produk</div>
                        <div class="text-neon-400 text-sm font-bold mt-1" id="preview-price">Rp 0</div>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-primary w-full text-white font-display font-bold py-4 rounded-xl flex items-center justify-center gap-2 text-sm">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Produk
                </button>
                <a href="<?= $baseUrl ?>/admin/index.php" class="block w-full text-center border border-dark-700 hover:border-dark-600 text-dark-400 hover:text-white py-3 rounded-xl text-sm transition-all">
                    Batal
                </a>
            </div>
        </form>
    </main>
</div>

<script>
// Live preview
document.querySelector('[name="name"]').addEventListener('input', function() {
    document.getElementById('preview-name').textContent = this.value || 'Nama Produk';
});
document.querySelector('[name="price"]').addEventListener('input', function() {
    const val = parseInt(this.value) || 0;
    document.getElementById('preview-price').textContent = 'Rp ' + val.toLocaleString('id-ID');
});
</script>
</body>
</html>