<?php $baseUrl = isset($baseUrl) ? $baseUrl : '/toko_audio'; ?>

<footer class="mt-24 border-t border-brand-950" style="background: linear-gradient(180deg, #07090f 0%, #0a0f1e 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- Brand -->
            <div class="lg:col-span-2">
                <a href="<?= $baseUrl ?>/index.php" class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-brand-700 flex items-center justify-center glow-blue-sm">
                        <i class="fa-solid fa-headphones text-white"></i>
                    </div>
                    <span class="font-display font-bold text-2xl text-white">HOREG <span class="text-neon-400">AUDIO</span></span>
                </a>
                <p class="text-dark-400 text-sm leading-relaxed max-w-sm mb-6">
                    Destinasi utama pecinta audio di Indonesia. Kami menghadirkan pengalaman mendengarkan terbaik melalui produk pilihan dari brand-brand premium dunia.
                </p>
                <div class="flex gap-3">
                    <?php foreach ([['fa-instagram','Instagram'],['fa-tiktok','TikTok'],['fa-youtube','YouTube'],['fa-twitter','Twitter']] as $s): ?>
                    <a href="#" title="<?= $s[1] ?>" class="w-9 h-9 rounded-lg bg-dark-800 hover:bg-brand-900 flex items-center justify-center text-dark-400 hover:text-neon-400 transition-all duration-200">
                        <i class="fa-brands <?= $s[0] ?> text-sm"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Navigasi -->
            <div>
                <h4 class="font-display font-semibold text-white text-sm tracking-widest uppercase mb-5">Navigasi</h4>
                <ul class="space-y-3">
                    <?php
                    $links = [
                        ['Beranda',      '/index.php',       'fa-house'],
                        ['Semua Produk', '/products.php',    'fa-headphones'],
                        ['Tentang Kami', '/about.php',       'fa-circle-info'],
                        ['Hubungi Kami', '/contact.php',     'fa-envelope'],
                        ['Admin Panel',  '/admin/index.php', 'fa-sliders'],
                    ];
                    foreach ($links as $link): ?>
                    <li>
                        <a href="<?= $baseUrl . $link[1] ?>" class="text-dark-400 hover:text-neon-400 transition-colors text-sm flex items-center gap-2 group">
                            <i class="fa-solid <?= $link[2] ?> text-xs text-dark-600 group-hover:text-brand-500 transition-colors w-4"></i>
                            <?= $link[0] ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h4 class="font-display font-semibold text-white text-sm tracking-widest uppercase mb-5">Kontak</h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3 text-sm text-dark-400">
                        <i class="fa-solid fa-location-dot text-brand-500 mt-0.5 w-4 flex-shrink-0"></i>
                        <span>Jl. Sudirman No. 88, Jakarta Pusat, DKI Jakarta 10220</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm text-dark-400">
                        <i class="fa-solid fa-phone text-brand-500 w-4 flex-shrink-0"></i>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm text-dark-400">
                        <i class="fa-solid fa-envelope text-brand-500 w-4 flex-shrink-0"></i>
                        <span>hello@horegaudio.id</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm text-dark-400">
                        <i class="fa-solid fa-clock text-brand-500 w-4 flex-shrink-0"></i>
                        <span>Sen-Sat: 09.00 – 21.00 WIB</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-brand-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-dark-500 text-xs">&copy; <?= date('Y') ?> HOREG Audio. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <span class="text-dark-600 text-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-brand-700"></i> Transaksi Aman
                    </span>
                    <span class="text-dark-600 text-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-truck text-brand-700"></i> Pengiriman Nasional
                    </span>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button id="back-top" onclick="window.scrollTo({top:0,behavior:'smooth'})"
    class="fixed bottom-6 right-6 w-10 h-10 rounded-full bg-brand-700 hover:bg-brand-600 text-white flex items-center justify-center opacity-0 translate-y-4 transition-all duration-300 z-40 glow-blue-sm">
    <i class="fa-solid fa-chevron-up text-sm"></i>
</button>

<script>
const backTop = document.getElementById('back-top');
window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
        backTop.style.opacity = '1';
        backTop.style.transform = 'translateY(0)';
    } else {
        backTop.style.opacity = '0';
        backTop.style.transform = 'translateY(16px)';
    }
});
document.querySelectorAll('.alert-auto-dismiss').forEach(el => {
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(-10px)';
        el.style.transition = 'all 0.3s ease';
        setTimeout(() => el.remove(), 300);
    }, 4000);
});
</script>
</body>
</html>