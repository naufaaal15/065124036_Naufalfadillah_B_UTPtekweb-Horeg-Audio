<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$baseUrl = '/toko_audio';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' — ' : '' ?>HOREG Audio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#0f1f5c',
                        },
                        neon: {
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                        },
                        dark: {
                            50:  '#f5f5f5',
                            100: '#e0e0e0',
                            200: '#c6c6c6',
                            300: '#a8a8a8',
                            400: '#8d8d8d',
                            500: '#6f6f6f',
                            600: '#525252',
                            700: '#393939',
                            800: '#262626',
                            900: '#161616',
                            950: '#0a0a0a',
                        }
                    },
                    fontFamily: {
                        'display': ['Syne', 'sans-serif'],
                        'body':    ['DM Sans', 'sans-serif'],
                    },
                    animation: {
                        'fade-in':    'fadeIn 0.5s ease forwards',
                        'slide-up':   'slideUp 0.5s ease forwards',
                        'pulse-slow': 'pulse 3s ease infinite',
                    },
                    keyframes: {
                        fadeIn:  { from: { opacity: '0' }, to: { opacity: '1' } },
                        slideUp: { from: { opacity: '0', transform: 'translateY(20px)' }, to: { opacity: '1', transform: 'translateY(0)' } },
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,h4,h5,.font-display { font-family: 'Syne', sans-serif; }

        body { background-color: #07090f; color: #e0e0e0; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0d1117; }
        ::-webkit-scrollbar-thumb { background: #1d4ed8; border-radius: 3px; }

        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #38bdf8 55%, #ffffff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .product-card { transition: all 0.3s cubic-bezier(0.4,0,0.2,1); }
        .product-card:hover { transform: translateY(-6px); }
        .product-card:hover .card-img-wrapper {
            background: linear-gradient(135deg, #0f1f5c 0%, #071030 100%);
        }

        .glow-blue    { box-shadow: 0 0 30px rgba(37,99,235,0.35), 0 0 60px rgba(37,99,235,0.12); }
        .glow-blue-sm { box-shadow: 0 0 15px rgba(37,99,235,0.45); }

        .navbar-blur {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(7, 9, 15, 0.90);
            border-bottom: 1px solid rgba(29, 78, 216, 0.30);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1e3a8a);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
            transition: left 0.5s ease;
        }
        .btn-primary:hover::before { left: 100%; }
        .btn-primary:hover {
            box-shadow: 0 0 22px rgba(37,99,235,0.55);
            transform: translateY(-1px);
        }

        .input-dark {
            background: #0d1117;
            border: 1px solid #393939;
            color: #e0e0e0;
            transition: all 0.3s ease;
        }
        .input-dark:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.18);
        }

        /* Noise overlay */
        .noise::before {
            content: '';
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 9999; opacity: 0.35;
        }

        .badge-new      { background: linear-gradient(135deg,#2563eb,#1e3a8a); font-size:10px; letter-spacing:1px; }
        .badge-featured { background: linear-gradient(135deg,#525252,#262626); font-size:10px; letter-spacing:1px; }

        .alert { animation: slideUp 0.3s ease forwards; }

        .admin-table th {
            background: #0d1117;
            border-bottom: 1px solid #0f1f5c;
            font-family: 'Syne', sans-serif;
            font-size: 11px; letter-spacing: 1px;
            text-transform: uppercase; color: #525252;
        }
        .admin-table td { border-bottom: 1px solid #1a1f2e; }
        .admin-table tr:hover td { background: #0a0d14; }

        .star-filled { color: #f59e0b; }
        .star-empty  { color: #393939; }

        .spinner {
            border: 2px solid #262626;
            border-top: 2px solid #2563eb;
            border-radius: 50%;
            width: 20px; height: 20px;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .page-content { animation: fadeIn 0.4s ease; }

        .modal-overlay { background: rgba(0,0,0,0.82); backdrop-filter: blur(6px); }
        .modal-content { animation: slideUp 0.3s ease forwards; }
    </style>
</head>
<body class="noise min-h-screen">

<!-- ===== NAVBAR ===== -->
<nav class="navbar-blur fixed top-0 left-0 right-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="<?= $baseUrl ?>/index.php" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-lg bg-brand-700 flex items-center justify-center glow-blue-sm group-hover:glow-blue transition-all duration-300">
                    <i class="fa-solid fa-headphones text-white text-base"></i>
                </div>
                <span class="font-display font-bold text-xl text-white">
                    HOREG <span class="text-neon-400">AUDIO</span>
                </span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a href="<?= $baseUrl ?>/index.php"
                   class="text-sm font-medium transition-colors duration-200 <?= $currentPage === 'index' ? 'text-neon-400' : 'text-dark-300 hover:text-white' ?>">
                    Beranda
                </a>
                <a href="<?= $baseUrl ?>/products.php"
                   class="text-sm font-medium transition-colors duration-200 <?= $currentPage === 'products' ? 'text-neon-400' : 'text-dark-300 hover:text-white' ?>">
                    Produk
                </a>
                <a href="<?= $baseUrl ?>/about.php"
                   class="text-sm font-medium transition-colors duration-200 <?= $currentPage === 'about' ? 'text-neon-400' : 'text-dark-300 hover:text-white' ?>">
                    Tentang
                </a>
                <a href="<?= $baseUrl ?>/contact.php"
                   class="text-sm font-medium transition-colors duration-200 <?= $currentPage === 'contact' ? 'text-neon-400' : 'text-dark-300 hover:text-white' ?>">
                    Kontak
                </a>
                <a href="<?= $baseUrl ?>/admin/index.php"
                   class="btn-primary text-sm font-semibold text-white px-5 py-2 rounded-lg flex items-center gap-2 font-display">
                    <i class="fa-solid fa-sliders text-xs"></i>
                    Admin
                </a>
            </div>

            <!-- Hamburger -->
            <button id="menu-btn" class="md:hidden text-dark-300 hover:text-white transition-colors">
                <i class="fa-solid fa-bars text-xl" id="menu-icon"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden border-t border-dark-800">
        <div class="px-4 py-4 space-y-2">
            <a href="<?= $baseUrl ?>/index.php"
               class="block px-3 py-2 rounded-lg text-sm <?= $currentPage === 'index' ? 'bg-brand-950 text-neon-400' : 'text-dark-300 hover:bg-dark-800 hover:text-white' ?> transition-colors">
                <i class="fa-solid fa-house w-5"></i> Beranda
            </a>
            <a href="<?= $baseUrl ?>/products.php"
               class="block px-3 py-2 rounded-lg text-sm <?= $currentPage === 'products' ? 'bg-brand-950 text-neon-400' : 'text-dark-300 hover:bg-dark-800 hover:text-white' ?> transition-colors">
                <i class="fa-solid fa-headphones w-5"></i> Produk
            </a>
            <a href="<?= $baseUrl ?>/about.php"
               class="block px-3 py-2 rounded-lg text-sm <?= $currentPage === 'about' ? 'bg-brand-950 text-neon-400' : 'text-dark-300 hover:bg-dark-800 hover:text-white' ?> transition-colors">
                <i class="fa-solid fa-circle-info w-5"></i> Tentang
            </a>
            <a href="<?= $baseUrl ?>/contact.php"
               class="block px-3 py-2 rounded-lg text-sm <?= $currentPage === 'contact' ? 'bg-brand-950 text-neon-400' : 'text-dark-300 hover:bg-dark-800 hover:text-white' ?> transition-colors">
                <i class="fa-solid fa-envelope w-5"></i> Kontak
            </a>
            <a href="<?= $baseUrl ?>/admin/index.php"
               class="block px-3 py-2 rounded-lg text-sm bg-brand-950 text-neon-400 transition-colors">
                <i class="fa-solid fa-sliders w-5"></i> Admin Panel
            </a>
        </div>
    </div>
</nav>

<div class="h-16"></div>

<script>
const menuBtn    = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
const menuIcon   = document.getElementById('menu-icon');
menuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
    menuIcon.className = mobileMenu.classList.contains('hidden')
        ? 'fa-solid fa-bars text-xl'
        : 'fa-solid fa-xmark text-xl';
});
</script>