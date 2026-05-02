<?php
$pageTitle = 'Tentang Kami';
$baseUrl = '/toko_audio';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-content">

<!-- Hero -->
<div class="relative py-24 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-dark-950 via-brand-950 to-dark-950 opacity-90"></div>
    <div style="background-image: linear-gradient(rgba(37,99,235,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(37,99,235,0.06) 1px, transparent 1px); background-size: 40px 40px;" class="absolute inset-0"></div>
    <!-- Glow blobs -->
    <div class="absolute top-0 right-1/4 w-96 h-96 rounded-full opacity-10 blur-3xl" style="background:#2563eb"></div>
    <div class="absolute bottom-0 left-1/4 w-64 h-64 rounded-full opacity-10 blur-3xl" style="background:#38bdf8"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 bg-brand-950 border border-brand-800 rounded-full px-4 py-1.5 mb-6">
            <span class="w-1.5 h-1.5 rounded-full bg-neon-400 animate-pulse"></span>
            <span class="text-neon-400 text-xs font-display tracking-widest uppercase">Tentang Kami</span>
        </div>
        <h1 class="font-display font-extrabold text-5xl md:text-6xl text-white mb-6">
            KAMI ADALAH<br><span class="gradient-text">HOREG AUDIO</span>
        </h1>
        <p class="text-dark-400 text-lg max-w-2xl mx-auto">
            Lahir dari kecintaan terhadap musik dan teknologi audio, HOREG Audio hadir sebagai jembatan antara Anda dan pengalaman mendengarkan yang sesungguhnya.
        </p>
    </div>
</div>

<!-- Story -->
<section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <!-- Visual Card -->
        <div class="relative">
            <div class="rounded-3xl p-12 text-center glow-blue" style="background:linear-gradient(135deg,#0f1f5c22,#07090f);border:1px solid rgba(37,99,235,0.25)">
                <!-- Glow ring -->
                <div class="w-32 h-32 mx-auto rounded-full flex items-center justify-center mb-6" style="background:rgba(37,99,235,0.15);border:1px solid rgba(37,99,235,0.3)">
                    <i class="fa-solid fa-headphones text-6xl text-neon-400"></i>
                </div>
                <div class="font-display font-extrabold text-6xl text-white mb-2">2019</div>
                <div class="text-dark-400 text-sm">Tahun Berdiri</div>
                <div class="mt-8 grid grid-cols-2 gap-4 pt-8" style="border-top:1px solid rgba(37,99,235,0.2)">
                    <div>
                        <div class="font-display font-bold text-3xl text-neon-400">50K+</div>
                        <div class="text-dark-500 text-xs mt-1">Pelanggan</div>
                    </div>
                    <div>
                        <div class="font-display font-bold text-3xl text-neon-400">15+</div>
                        <div class="text-dark-500 text-xs mt-1">Brand Partner</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div>
            <p class="text-neon-400 font-display text-xs tracking-widest uppercase mb-4">Cerita Kami</p>
            <h2 class="font-display font-bold text-4xl text-white mb-6">Passion. Quality. Sound.</h2>
            <div class="space-y-4 text-dark-400 text-sm leading-relaxed">
                <p>
                    HOREG Audio didirikan pada 2019 oleh sekelompok audiophile yang percaya bahwa musik terbaik lahir dari peralatan audio yang tepat. Berawal dari toko online kecil, kini kami telah melayani lebih dari 50.000 pelanggan di seluruh Indonesia.
                </p>
                <p>
                    Kami berkolaborasi langsung dengan brand-brand audio ternama dunia — dari TWS premium hingga headphone studio-grade — untuk menghadirkan produk autentik dengan harga kompetitif.
                </p>
                <p>
                    Setiap produk yang kami jual melewati proses kurasi ketat. Kami tidak sekadar menjual; kami memastikan setiap pelanggan mendapatkan pengalaman audio yang mengubah cara mereka mendengarkan musik.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-20" style="background:#080b14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-neon-400 font-display text-xs tracking-widest uppercase mb-2">Nilai Kami</p>
            <h2 class="font-display font-bold text-3xl text-white">Yang Kami Percaya</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $values = [
                ['fa-ear-listen', 'Kualitas Suara', 'Kami percaya bahwa suara yang berkualitas mampu mengubah emosi, meningkatkan produktivitas, dan memperkaya kehidupan sehari-hari.', '#3b82f6'],
                ['fa-handshake', 'Kepercayaan', 'Transparansi dan kejujuran adalah fondasi bisnis kami. Setiap produk bergaransi resmi dengan layanan purna jual yang dapat diandalkan.', '#38bdf8'],
                ['fa-bolt', 'Inovasi', 'Dunia audio terus berkembang. Kami selalu hadir dengan produk terkini yang menggabungkan teknologi mutakhir dengan kenyamanan pengguna.', '#818cf8'],
            ];
            foreach ($values as $v): ?>
            <div class="bg-dark-900 rounded-2xl p-8 text-center transition-all duration-300 hover:glow-blue"
                 style="border:1px solid rgba(37,99,235,0.15)">
                <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center mb-5"
                     style="background:rgba(37,99,235,0.1);border:1px solid rgba(37,99,235,0.2)">
                    <i class="fa-solid <?= $v[0] ?> text-2xl" style="color:<?= $v[3] ?>"></i>
                </div>
                <h3 class="font-display font-bold text-white text-xl mb-3"><?= $v[1] ?></h3>
                <p class="text-dark-500 text-sm leading-relaxed"><?= $v[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Team -->
<section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-14">
        <p class="text-neon-400 font-display text-xs tracking-widest uppercase mb-2">Tim Kami</p>
        <h2 class="font-display font-bold text-3xl text-white">Orang di Balik HOREG Audio</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php
        $team = [
            ['Naufal Fadillah', 'CEO & Founder', 'fa-user-tie'],
        ];
        foreach ($team as $member): ?>
        <div class="text-center group">
            <div class="w-24 h-24 mx-auto rounded-2xl flex items-center justify-center mb-4 transition-all duration-300 group-hover:glow-blue"
                 style="background:linear-gradient(135deg,#0f1f5c,#07090f);border:1px solid rgba(37,99,235,0.3)">
                <i class="fa-solid <?= $member[2] ?> text-3xl text-brand-400"></i>
            </div>
            <h4 class="font-display font-semibold text-white text-sm"><?= $member[0] ?></h4>
            <p class="text-dark-500 text-xs mt-0.5"><?= $member[1] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-3xl p-12 text-center glow-blue"
         style="background:linear-gradient(135deg,#0f1f5c22,#07090f);border:1px solid rgba(37,99,235,0.25)">
        <div class="inline-flex items-center gap-2 bg-brand-950 border border-brand-900 rounded-full px-4 py-1.5 mb-6">
            <span class="w-1.5 h-1.5 rounded-full bg-neon-400 animate-pulse"></span>
            <span class="text-neon-400 text-xs font-display tracking-widest uppercase">Mulai Sekarang</span>
        </div>
        <h2 class="font-display font-bold text-3xl md:text-4xl text-white mb-4">Siap Merasakan Perbedaannya?</h2>
        <p class="text-dark-400 mb-8 max-w-lg mx-auto">Jelajahi koleksi audio premium kami dan temukan suara terbaik untuk Anda.</p>
        <a href="<?= $baseUrl ?>/products.php" class="btn-primary inline-flex items-center gap-2 text-white font-display font-bold px-8 py-4 rounded-xl">
            <i class="fa-solid fa-headphones"></i>
            Lihat Semua Produk
        </a>
    </div>
</section>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>