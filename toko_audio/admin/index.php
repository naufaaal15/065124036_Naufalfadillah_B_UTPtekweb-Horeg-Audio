<?php
$baseUrl = '/toko_audio';
require_once __DIR__ . '/../config/database.php';

$db = getDB();

$alertMsg  = '';
$alertType = 'success';

// Handle success param from redirect
if (isset($_GET['success'])) {
    $alertMsg = urldecode($_GET['success']);
}

// DELETE
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$deleteId])) {
        $alertMsg  = 'Produk berhasil dihapus.';
        $alertType = 'success';
    } else {
        $alertMsg  = 'Gagal menghapus produk.';
        $alertType = 'error';
    }
}

// Filters
$search     = isset($_GET['search'])   ? sanitize($_GET['search'])   : '';
$categoryId = isset($_GET['category']) ? (int)$_GET['category']      : 0;

$where  = ['1=1'];
$params = [];
if ($search) {
    $where[]  = '(p.name LIKE ? OR p.brand LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($categoryId) {
    $where[]  = 'p.category_id = ?';
    $params[] = $categoryId;
}

$whereStr = implode(' AND ', $where);
$stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereStr ORDER BY p.created_at DESC");
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$totalProds = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalStock = $db->query("SELECT SUM(stock) FROM products")->fetchColumn();
$avgRating  = $db->query("SELECT AVG(rating) FROM products WHERE rating > 0")->fetchColumn();
$lowStock   = $db->query("SELECT COUNT(*) FROM products WHERE stock <= 5")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — HOREG Audio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a',950:'#0f1f5c' },
                        neon:  { 300:'#7dd3fc',400:'#38bdf8',500:'#0ea5e9' },
                        dark:  { 50:'#f5f5f5',100:'#e0e0e0',200:'#c6c6c6',300:'#a8a8a8',400:'#8d8d8d',500:'#6f6f6f',600:'#525252',700:'#393939',800:'#262626',900:'#161616',950:'#0a0a0a' }
                    },
                    fontFamily: { display:['Syne','sans-serif'] }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,h4,.font-display { font-family: 'Syne', sans-serif; }
        body { background: #07090f; color: #e0e0e0; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #0d1117; }
        ::-webkit-scrollbar-thumb { background: #1d4ed8; border-radius: 3px; }

        body::before {
            content: '';
            position: fixed; top:0; left:0; width:100%; height:100%;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events:none; z-index:9999; opacity:0.35;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg,#080b14 0%,#07090f 100%);
            border-right: 1px solid rgba(37,99,235,0.15);
        }
        .sidebar-logo-glow { box-shadow: 0 0 18px rgba(37,99,235,0.5); }

        /* Nav */
        .nav-item {
            border-left: 2px solid transparent;
            border-radius: 0 10px 10px 0;
            transition: all 0.2s;
        }
        .nav-item:hover {
            background: rgba(37,99,235,0.1);
            color: #38bdf8;
            border-left-color: #2563eb;
        }
        .nav-item.active {
            background: rgba(37,99,235,0.15);
            color: #38bdf8;
            border-left-color: #38bdf8;
        }
        .nav-section { color:#2a3a5a; font-size:10px; letter-spacing:2px; text-transform:uppercase; padding: 0 16px; margin: 12px 0 4px; font-family:'Syne',sans-serif; }

        /* Inputs */
        .input-dark { background:#0d1117; border:1px solid #1e2a3a; color:#e0e0e0; transition:all 0.3s; }
        .input-dark:focus { outline:none; border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,0.18); }

        /* Buttons */
        .btn-primary { background:linear-gradient(135deg,#2563eb,#1e3a8a); transition:all 0.3s; position:relative; overflow:hidden; }
        .btn-primary::before { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,0.1),transparent); transition:left 0.5s; }
        .btn-primary:hover::before { left:100%; }
        .btn-primary:hover { box-shadow:0 0 22px rgba(37,99,235,0.55); transform:translateY(-1px); }

        /* Table */
        .admin-table th {
            background:#080b14; border-bottom:1px solid rgba(37,99,235,0.15);
            font-family:'Syne',sans-serif; font-size:10px; letter-spacing:2px;
            text-transform:uppercase; color:#2a3a5a; padding: 14px 16px;
        }
        .admin-table td { border-bottom:1px solid #0c1020; }
        .admin-table tr:hover td { background:rgba(37,99,235,0.03); }

        /* Stat cards */
        .stat-card { border:1px solid rgba(255,255,255,0.05); transition:all 0.3s; }
        .stat-card:hover { transform:translateY(-3px); }

        /* Category badge */
        .cat-badge { background:rgba(37,99,235,0.12); color:#60a5fa; border:1px solid rgba(37,99,235,0.2); }

        /* Status badges */
        .badge-featured { background:rgba(251,191,36,0.12); color:#fbbf24; border:1px solid rgba(251,191,36,0.2); }
        .badge-new      { background:rgba(34,197,94,0.12); color:#4ade80; border:1px solid rgba(34,197,94,0.2); }

        /* Action btns */
        .action-btn { transition:all 0.2s; }
        .action-btn:hover { transform:scale(1.1); }

        /* Modal */
        .modal-overlay { background:rgba(0,0,0,0.88); backdrop-filter:blur(10px); }
        .modal-content { animation:slideUp 0.3s ease; }
        @keyframes slideUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        .alert { animation:slideUp 0.3s ease; }

        /* Header blur */
        .header-blur {
            backdrop-filter:blur(20px);
            background:rgba(7,9,15,0.9);
            border-bottom:1px solid rgba(37,99,235,0.15);
        }
    </style>
</head>
<body class="min-h-screen flex">

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar w-64 fixed left-0 top-0 bottom-0 z-40 hidden md:flex flex-col overflow-y-auto">

    <!-- Logo -->
    <div class="p-5 border-b border-brand-950">
        <a href="<?= $baseUrl ?>/admin/index.php" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-brand-700 flex items-center justify-center sidebar-logo-glow flex-shrink-0">
                <i class="fa-solid fa-headphones text-white"></i>
            </div>
            <div>
                <div class="font-display font-bold text-white text-base leading-none">HOREG <span class="text-neon-400">AUDIO</span></div>
                <div class="text-dark-600 text-xs mt-0.5">Admin Panel</div>
            </div>
        </a>
    </div>

    <!-- Nav -->
    <nav class="flex-1 py-4 pr-3">
        <div class="nav-section">Menu Utama</div>
        <a href="<?= $baseUrl ?>/admin/index.php"
           class="nav-item active flex items-center gap-3 px-4 py-2.5 text-sm mb-1">
            <i class="fa-solid fa-boxes-stacked w-4 text-center text-neon-400"></i>
            <span>Kelola Produk</span>
        </a>
        <a href="<?= $baseUrl ?>/admin/product-add.php"
           class="nav-item flex items-center gap-3 px-4 py-2.5 text-sm text-dark-400 mb-1">
            <i class="fa-solid fa-circle-plus w-4 text-center"></i>
            <span>Tambah Produk</span>
        </a>

        <div class="nav-section mt-5">Statistik</div>
        <div class="px-4 py-3 mx-1 rounded-xl bg-brand-950 border border-brand-900 mb-3">
            <div class="grid grid-cols-2 gap-3">
                <div class="text-center">
                    <div class="font-display font-bold text-xl text-white"><?= $totalProds ?></div>
                    <div class="text-dark-600 text-xs">Produk</div>
                </div>
                <div class="text-center">
                    <div class="font-display font-bold text-xl text-white"><?= number_format($totalStock) ?></div>
                    <div class="text-dark-600 text-xs">Total Stok</div>
                </div>
            </div>
        </div>

        <div class="nav-section mt-2">Website</div>
        <a href="<?= $baseUrl ?>/index.php" target="_blank"
           class="nav-item flex items-center gap-3 px-4 py-2.5 text-sm text-dark-400 mb-1">
            <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center"></i>
            <span>Lihat Website</span>
        </a>
        <a href="<?= $baseUrl ?>/products.php" target="_blank"
           class="nav-item flex items-center gap-3 px-4 py-2.5 text-sm text-dark-400 mb-1">
            <i class="fa-solid fa-shop w-4 text-center"></i>
            <span>Halaman Produk</span>
        </a>
    </nav>

    <!-- Sidebar Bottom -->
    <div class="p-4 border-t border-brand-950">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-full bg-brand-800 flex items-center justify-center">
                <i class="fa-solid fa-user text-neon-400 text-xs"></i>
            </div>
            <div>
                <div class="text-white text-xs font-medium">Administrator</div>
                <div class="text-dark-600 text-xs">HOREG Audio v1.0</div>
            </div>
        </div>
    </div>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<div class="flex-1 md:ml-64 flex flex-col min-h-screen">

    <!-- Top Header -->
    <header class="header-blur sticky top-0 z-30 px-6 py-4">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 mb-0.5">
                    <div class="w-1.5 h-1.5 rounded-full bg-neon-400 animate-pulse"></div>
                    <span class="text-neon-400 text-xs font-display tracking-widest uppercase">Dashboard</span>
                </div>
                <h1 class="font-display font-bold text-white text-xl">Manajemen Produk</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-dark-500 text-xs hidden sm:block"><?= count($products) ?> dari <?= $totalProds ?> produk</span>
                <a href="<?= $baseUrl ?>/admin/product-add.php"
                   class="btn-primary text-white font-display font-semibold text-sm px-5 py-2.5 rounded-xl flex items-center gap-2">
                    <i class="fa-solid fa-plus text-xs"></i>
                    Tambah Produk
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 p-6 space-y-6">

        <!-- Alert -->
        <?php if ($alertMsg): ?>
        <div class="alert flex items-center gap-3 px-4 py-3 rounded-xl border text-sm
            <?= $alertType === 'success'
                ? 'bg-green-950 border-green-900 text-green-400'
                : 'bg-red-950 border-red-900 text-red-400' ?>">
            <i class="fa-solid <?= $alertType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= htmlspecialchars($alertMsg) ?>
        </div>
        <?php endif; ?>

        <!-- ===== STAT CARDS ===== -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Produk -->
            <div class="stat-card rounded-2xl p-5" style="background:linear-gradient(135deg,#0f1f5c22,#0d1117);border-color:rgba(37,99,235,0.2)">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-brand-950 border border-brand-900 flex items-center justify-center">
                        <i class="fa-solid fa-boxes-stacked text-brand-400"></i>
                    </div>
                    <span class="text-dark-600 text-xs font-display uppercase tracking-wide">Produk</span>
                </div>
                <div class="font-display font-bold text-3xl text-white"><?= $totalProds ?></div>
                <div class="text-dark-600 text-xs mt-1">Total item terdaftar</div>
            </div>

            <!-- Total Stok -->
            <div class="stat-card rounded-2xl p-5" style="background:linear-gradient(135deg,#05260f22,#0d1117);border-color:rgba(34,197,94,0.15)">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.2)">
                        <i class="fa-solid fa-layer-group" style="color:#4ade80"></i>
                    </div>
                    <span class="text-dark-600 text-xs font-display uppercase tracking-wide">Stok</span>
                </div>
                <div class="font-display font-bold text-3xl text-white"><?= number_format($totalStock) ?></div>
                <div class="text-dark-600 text-xs mt-1">Total unit tersedia</div>
            </div>

            <!-- Avg Rating -->
            <div class="stat-card rounded-2xl p-5" style="background:linear-gradient(135deg,#2a200022,#0d1117);border-color:rgba(251,191,36,0.15)">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:rgba(251,191,36,0.1);border:1px solid rgba(251,191,36,0.2)">
                        <i class="fa-solid fa-star" style="color:#fbbf24"></i>
                    </div>
                    <span class="text-dark-600 text-xs font-display uppercase tracking-wide">Rating</span>
                </div>
                <div class="font-display font-bold text-3xl text-white"><?= number_format($avgRating, 1) ?></div>
                <div class="text-dark-600 text-xs mt-1">Rata-rata penilaian</div>
            </div>

            <!-- Stok Rendah -->
            <div class="stat-card rounded-2xl p-5" style="background:linear-gradient(135deg,#2a050522,#0d1117);border-color:rgba(239,68,68,0.15)">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2)">
                        <i class="fa-solid fa-triangle-exclamation" style="color:#f87171"></i>
                    </div>
                    <span class="text-dark-600 text-xs font-display uppercase tracking-wide">Warning</span>
                </div>
                <div class="font-display font-bold text-3xl text-white"><?= $lowStock ?></div>
                <div class="text-dark-600 text-xs mt-1">Item stok rendah (≤5)</div>
            </div>
        </div>

        <!-- ===== FILTER BAR ===== -->
        <div class="rounded-2xl p-4 border" style="background:#0a0d18;border-color:rgba(37,99,235,0.15)">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-dark-600 text-xs"></i>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                           placeholder="Cari nama produk atau brand..."
                           class="input-dark w-full pl-9 pr-4 py-2.5 rounded-xl text-sm">
                </div>
                <select name="category" class="input-dark px-4 py-2.5 rounded-xl text-sm min-w-[180px]">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-primary text-white px-5 py-2.5 rounded-xl text-sm font-display font-semibold">
                    <i class="fa-solid fa-filter mr-1.5 text-xs"></i>Filter
                </button>
                <?php if ($search || $categoryId): ?>
                <a href="<?= $baseUrl ?>/admin/index.php"
                   class="border border-dark-700 hover:border-dark-600 text-dark-400 hover:text-white px-4 py-2.5 rounded-xl text-sm flex items-center gap-1.5 transition-all">
                    <i class="fa-solid fa-xmark text-xs"></i> Reset
                </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- ===== PRODUCT TABLE ===== -->
        <div class="rounded-2xl overflow-hidden border" style="background:#0a0d18;border-color:rgba(37,99,235,0.15)">
            <div class="overflow-x-auto">
                <table class="admin-table w-full">
                    <thead>
                        <tr>
                            <th class="text-left w-10">#</th>
                            <th class="text-left">Produk</th>
                            <th class="text-left hidden md:table-cell">Kategori</th>
                            <th class="text-left hidden sm:table-cell">Harga</th>
                            <th class="text-left hidden lg:table-cell">Stok</th>
                            <th class="text-left hidden lg:table-cell">Rating</th>
                            <th class="text-left hidden xl:table-cell">Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="px-4 py-16 text-center">
                                <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-950 flex items-center justify-center mb-4">
                                    <i class="fa-solid fa-headphones text-brand-700 text-2xl"></i>
                                </div>
                                <div class="text-dark-500 text-sm">Tidak ada produk ditemukan</div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($products as $i => $p): ?>
                        <tr>
                            <td class="px-4 py-3.5 text-dark-600 text-sm font-mono"><?= $i + 1 ?></td>

                            <!-- Produk -->
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                                         style="background:linear-gradient(135deg,#0f1f5c,#07090f);border:1px solid rgba(37,99,235,0.2)">
                                        <i class="fa-solid fa-headphones text-brand-700"></i>
                                    </div>
                                    <div>
                                        <div class="text-white text-sm font-medium line-clamp-1"><?= htmlspecialchars($p['name']) ?></div>
                                        <div class="text-dark-600 text-xs"><?= htmlspecialchars($p['brand']) ?></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td class="px-4 py-3.5 hidden md:table-cell">
                                <span class="cat-badge text-xs px-2.5 py-1 rounded-full font-display font-medium">
                                    <?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?>
                                </span>
                            </td>

                            <!-- Harga -->
                            <td class="px-4 py-3.5 hidden sm:table-cell">
                                <span class="text-white text-sm font-display font-semibold"><?= formatRupiah($p['price']) ?></span>
                            </td>

                            <!-- Stok -->
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-1.5 rounded-full <?= $p['stock'] <= 5 ? 'bg-red-500' : ($p['stock'] <= 15 ? 'bg-yellow-500' : 'bg-green-500') ?>"></div>
                                    <span class="text-sm <?= $p['stock'] <= 5 ? 'text-red-400' : ($p['stock'] <= 15 ? 'text-yellow-400' : 'text-green-400') ?>">
                                        <?= $p['stock'] ?> unit
                                    </span>
                                </div>
                            </td>

                            <!-- Rating -->
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-star text-xs text-yellow-500"></i>
                                    <span class="text-white text-sm"><?= $p['rating'] ?></span>
                                    <span class="text-dark-600 text-xs">(<?= $p['review_count'] ?>)</span>
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-3.5 hidden xl:table-cell">
                                <div class="flex flex-col gap-1">
                                    <?php if ($p['is_featured']): ?>
                                    <span class="badge-featured text-xs px-2 py-0.5 rounded-full font-display font-bold uppercase tracking-wide w-fit">⭐ Unggulan</span>
                                    <?php endif; ?>
                                    <?php if ($p['is_new']): ?>
                                    <span class="badge-new text-xs px-2 py-0.5 rounded-full font-display font-bold uppercase tracking-wide w-fit">✦ Baru</span>
                                    <?php endif; ?>
                                    <?php if (!$p['is_featured'] && !$p['is_new']): ?>
                                    <span class="text-dark-700 text-xs">—</span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="px-4 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="<?= $baseUrl ?>/product-detail.php?id=<?= $p['id'] ?>" target="_blank"
                                       title="Lihat"
                                       class="action-btn w-8 h-8 rounded-lg flex items-center justify-center text-dark-500 hover:text-neon-400 transition-all"
                                       style="background:#0d1117;border:1px solid #1e2a3a">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <a href="<?= $baseUrl ?>/admin/product-edit.php?id=<?= $p['id'] ?>"
                                       title="Edit"
                                       class="action-btn w-8 h-8 rounded-lg flex items-center justify-center text-dark-500 hover:text-yellow-400 transition-all"
                                       style="background:#0d1117;border:1px solid #1e2a3a">
                                        <i class="fa-solid fa-pencil text-xs"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['name'])) ?>')"
                                            title="Hapus"
                                            class="action-btn w-8 h-8 rounded-lg flex items-center justify-center text-dark-500 hover:text-red-400 transition-all"
                                            style="background:#0d1117;border:1px solid #1e2a3a">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <?php if (!empty($products)): ?>
            <div class="px-4 py-3 border-t flex items-center justify-between" style="border-color:rgba(37,99,235,0.1)">
                <span class="text-dark-600 text-xs"><?= count($products) ?> produk ditampilkan</span>
                <a href="<?= $baseUrl ?>/admin/product-add.php" class="text-neon-400 hover:text-neon-300 text-xs transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-plus text-xs"></i> Tambah produk baru
                </a>
            </div>
            <?php endif; ?>
        </div>

    </main>
</div>

<!-- ===== DELETE MODAL ===== -->
<div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center modal-overlay" onclick="closeDeleteModal(event)">
    <div class="modal-content rounded-2xl p-8 max-w-sm w-full mx-4 border" style="background:#0a0d18;border-color:rgba(239,68,68,0.2)">
        <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center mb-5" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2)">
            <i class="fa-solid fa-trash text-red-400 text-2xl"></i>
        </div>
        <h3 class="font-display font-bold text-white text-xl text-center mb-2">Hapus Produk?</h3>
        <p class="text-dark-400 text-sm text-center mb-1">Anda akan menghapus:</p>
        <p class="text-neon-400 text-sm text-center font-semibold mb-2" id="delete-product-name"></p>
        <p class="text-dark-600 text-xs text-center mb-7">Tindakan ini <strong class="text-red-500">tidak dapat dibatalkan</strong>.</p>
        <div class="flex gap-3">
            <button onclick="closeModal()"
                    class="flex-1 border border-dark-700 hover:border-dark-600 text-dark-300 hover:text-white py-3 rounded-xl text-sm transition-all font-display font-semibold">
                Batal
            </button>
            <a id="delete-confirm-btn" href="#"
               class="flex-1 text-white py-3 rounded-xl text-sm text-center font-display font-semibold transition-all"
               style="background:linear-gradient(135deg,#dc2626,#7f1d1d)">
                Ya, Hapus
            </a>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('delete-product-name').textContent = name;
    document.getElementById('delete-confirm-btn').href = '<?= $baseUrl ?>/admin/index.php?delete=' + id;
    const modal = document.getElementById('delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeModal() {
    const modal = document.getElementById('delete-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
function closeDeleteModal(e) {
    if (e.target === document.getElementById('delete-modal')) closeModal();
}
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        el.style.transition = 'all 0.4s';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-8px)';
        setTimeout(() => el.remove(), 400);
    });
}, 4000);
</script>
</body>
</html>