<?php
$pageTitle = 'Hubungi Kami';
$baseUrl = '/toko_audio';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Mohon isi semua kolom yang wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $success = 'Pesan berhasil dikirim! Tim kami akan menghubungi Anda dalam 1x24 jam.';
    }
}
?>

<div class="page-content">

<!-- Header -->
<div class="relative py-16 overflow-hidden" style="background:#080b14;border-bottom:1px solid rgba(37,99,235,0.15)">
    <div style="background-image:linear-gradient(rgba(37,99,235,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(37,99,235,0.05) 1px,transparent 1px);background-size:40px 40px" class="absolute inset-0"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 bg-brand-950 border border-brand-900 rounded-full px-4 py-1.5 mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-neon-400 animate-pulse"></span>
            <span class="text-neon-400 text-xs font-display tracking-widest uppercase">Kontak</span>
        </div>
        <h1 class="font-display font-bold text-4xl md:text-5xl text-white mb-4">Hubungi Kami</h1>
        <p class="text-dark-400 text-lg max-w-xl mx-auto">Ada pertanyaan? Kami siap membantu Anda menemukan produk audio terbaik.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

        <!-- Contact Info -->
        <div class="lg:col-span-2 space-y-3">
            <h2 class="font-display font-bold text-2xl text-white mb-6">Informasi Kontak</h2>

            <?php
            $contacts = [
                ['fa-location-dot', 'Alamat',           "Jl. Tegalega No. 67\nKota Bogor, Pakuan 1551"],
                ['fa-phone',        'Telepon',          '+62 857-1010-2385'],
                ['fa-envelope',     'Email',             'Naufaaal@horegaudio.id'],
                ['fa-clock',        'Jam Operasional',   "Sen-Jum: 09.00 – 21.00 WIB\nSab-Min: 10.00 – 19.00 WIB"],
                ['fa-brands fa-whatsapp', 'WhatsApp',   '+62  857-1010-2385'],
            ];
            foreach ($contacts as $c): ?>
            <div class="flex items-start gap-4 rounded-xl p-4 transition-all duration-200"
                 style="background:#0a0d18;border:1px solid rgba(37,99,235,0.12)" 
                 onmouseover="this.style.borderColor='rgba(37,99,235,0.35)'"
                 onmouseout="this.style.borderColor='rgba(37,99,235,0.12)'">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                     style="background:rgba(37,99,235,0.12);border:1px solid rgba(37,99,235,0.2)">
                    <i class="fa-solid <?= $c[0] ?> text-brand-400 text-sm"></i>
                </div>
                <div>
                    <div class="text-dark-500 text-xs mb-0.5"><?= $c[1] ?></div>
                    <div class="text-white text-sm leading-relaxed"><?= nl2br($c[2]) ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Sosmed -->
            <div class="rounded-xl p-4" style="background:#0a0d18;border:1px solid rgba(37,99,235,0.12)">
                <div class="text-dark-500 text-xs mb-3 font-display uppercase tracking-widest">Ikuti Kami</div>
                <div class="flex gap-2">
                    <?php
                    $socials = [
                        ['fa-instagram', 'Instagram', '#e1306c'],
                        ['fa-tiktok',    'TikTok',    '#ffffff'],
                        ['fa-youtube',   'YouTube',   '#ff0000'],
                        ['fa-twitter',   'Twitter',   '#1da1f2'],
                    ];
                    foreach ($socials as $s): ?>
                    <a href="#" title="<?= $s[1] ?>"
                       class="w-9 h-9 rounded-lg flex items-center justify-center text-dark-500 transition-all duration-200"
                       style="background:#0d1117;border:1px solid #1e2a3a"
                       onmouseover="this.style.borderColor='rgba(37,99,235,0.4)';this.style.color='#38bdf8'"
                       onmouseout="this.style.borderColor='#1e2a3a';this.style.color='#525252'">
                        <i class="fa-brands <?= $s[0] ?> text-sm"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-3">
            <div class="rounded-2xl p-8" style="background:#0a0d18;border:1px solid rgba(37,99,235,0.15)">
                <h2 class="font-display font-bold text-2xl text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane text-neon-400 text-lg"></i>
                    Kirim Pesan
                </h2>

                <?php if ($success): ?>
                <div class="alert alert-auto-dismiss bg-green-950 border border-green-800 rounded-xl p-4 mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-green-400"></i>
                    <span class="text-green-400 text-sm"><?= $success ?></span>
                </div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-auto-dismiss bg-red-950 border border-red-900 rounded-xl p-4 mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation text-red-400"></i>
                    <span class="text-red-400 text-sm"><?= $error ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5" id="contact-form">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-dark-400 text-xs mb-2 font-display tracking-widest uppercase">
                                Nama Lengkap <span class="text-neon-400">*</span>
                            </label>
                            <input type="text" name="name"
                                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                   placeholder="Naufal Fadillah"
                                   class="input-dark w-full px-4 py-3 rounded-xl text-sm" required>
                        </div>
                        <div>
                            <label class="block text-dark-400 text-xs mb-2 font-display tracking-widest uppercase">
                                Email <span class="text-neon-400">*</span>
                            </label>
                            <input type="email" name="email"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   placeholder="nama@email.com"
                                   class="input-dark w-full px-4 py-3 rounded-xl text-sm" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-dark-400 text-xs mb-2 font-display tracking-widest uppercase">Subjek</label>
                        <select name="subject" class="input-dark w-full px-4 py-3 rounded-xl text-sm">
                            <option value="">Pilih Subjek...</option>
                            <option value="product">Pertanyaan Produk</option>
                            <option value="order">Status Pesanan</option>
                            <option value="return">Retur & Garansi</option>
                            <option value="partnership">Kerjasama</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-dark-400 text-xs mb-2 font-display tracking-widets uppercase">
                            Pesan <span class="text-neon-400">*</span>
                        </label>
                        <textarea name="message" rows="5"
                                  placeholder="Tulis pesan Anda di sini..."
                                  class="input-dark w-full px-4 py-3 rounded-xl text-sm resize-none"
                                  required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" id="submit-btn"
                            class="btn-primary w-full text-white font-display font-bold py-4 rounded-xl flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Info Cards bawah form -->
            <div class="grid grid-cols-3 gap-3 mt-4">
                <?php
                $perks = [
                    ['fa-bolt',          'Respon Cepat',   'Balasan dalam 1x24 jam',   '#38bdf8'],
                    ['fa-shield-halved', 'Aman & Privat',  'Data kamu terlindungi',     '#4ade80'],
                    ['fa-headset',       'Support 24/7',   'Siap membantu kapanpun',    '#a78bfa'],
                ];
                foreach ($perks as $p): ?>
                <div class="rounded-xl p-3 text-center" style="background:#0a0d18;border:1px solid rgba(37,99,235,0.1)">
                    <i class="fa-solid <?= $p[0] ?> mb-1.5 block" style="color:<?= $p[3] ?>"></i>
                    <div class="text-white text-xs font-display font-semibold"><?= $p[1] ?></div>
                    <div class="text-dark-600 text-xs mt-0.5"><?= $p[2] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

</div>

<script>
document.getElementById('contact-form').addEventListener('submit', function() {
    const btn = document.getElementById('submit-btn');
    btn.innerHTML = '<div class="spinner"></div> Mengirim...';
    btn.disabled = true;
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>