<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


include_once 'languages.php';
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = $_SESSION['lang'] ?? 'vi';
$txt = $lang_data[$current_lang];
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tree Green Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .dark .glass-nav {
            background: rgba(23, 23, 23, 0.85);
            border-bottom-color: #3f3f3f;
        }
       
        .draw-path {
            stroke-dasharray: 200;
            stroke-dashoffset: 200;
            animation: draw 2.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        @keyframes draw { to { stroke-dashoffset: 0; } }
        .leaf-grow {
            transform: scale(0);
            animation: grow 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) 1.8s forwards;
            transform-origin: bottom center;
        }
        @keyframes grow { to { transform: scale(1); } }
    </style>
</head>
<body class="bg-[#fefaf6] dark:bg-neutral-900 transition-colors duration-300">
    <nav class="glass-nav sticky top-0 z-50 border-b border-orange-100 dark:border-neutral-800 shadow-sm">
        <div class="container mx-auto px-4 h-20 flex justify-between items-center">
            
            <a href="index.php" class="flex items-center space-x-3 group shrink-0">
                <div class="relative flex items-center justify-center w-14 h-14 bg-orange-50 dark:bg-neutral-800 border-2 border-orange-200 dark:border-orange-900/30 rounded-2xl overflow-hidden shadow-sm transition-all duration-500 group-hover:scale-105 group-hover:border-orange-400">
                    <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/60 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                    <svg viewBox="0 0 100 100" class="w-10 h-10 relative z-10">
                        <path d="M30 35H70 M50 35V75" fill="none" stroke="#9a3412" stroke-width="9" stroke-linecap="round" class="draw-path dark:stroke-orange-100" />
                        <path d="M72 55 C72 40, 60 38, 50 38 C35 38, 28 50, 28 62 C28 75, 40 82, 52 82 C65 82, 72 72, 72 62 V58 H55" fill="none" stroke="#166534" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" class="draw-path dark:stroke-green-400" style="animation-delay: 0.4s;" />
                        <path d="M50 30C50 30 55 18 64 18C64 18 64 30 50 30Z" fill="#22c55e" class="leaf-grow" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-black tracking-tight text-orange-950 dark:text-orange-50 leading-none">TREE GREEN</span>
                    <div class="flex items-center gap-1 mt-1">
                        <span class="h-[1.5px] w-3 bg-green-600"></span>
                        <span class="text-[10px] text-orange-600 dark:text-orange-400 font-bold tracking-[0.3em] uppercase">Coffee</span>
                    </div>
                </div>
            </a>
            
            <div class="hidden lg:flex items-center space-x-1">
                <ul class="flex items-center space-x-1 text-gray-600 dark:text-gray-300 font-bold text-sm">
                    <li><a href="index.php" class="px-4 py-2 rounded-xl hover:bg-orange-50 dark:hover:bg-neutral-800 hover:text-orange-700 transition-all"><?= $txt['home'] ?></a></li>
                    <li><a href="about.php" class="px-4 py-2 rounded-xl hover:bg-orange-50 dark:hover:bg-neutral-800 hover:text-orange-700 transition-all"><?= $txt['about'] ?></a></li>
                    <li><a href="menu.php" class="px-4 py-2 rounded-xl hover:bg-orange-50 dark:hover:bg-neutral-800 hover:text-orange-700 transition-all"><?= $txt['menu'] ?></a></li>
                </ul>

                <div class="h-8 w-[1px] bg-orange-100 dark:bg-neutral-700 mx-4"></div>

                <div class="flex items-center space-x-2.5">
                    <a href="view_cart.php" class="relative group p-2.5 bg-white dark:bg-neutral-800 border border-orange-100 dark:border-neutral-700 rounded-2xl hover:shadow-lg transition-all">
                        <span class="material-symbols-rounded text-gray-700 dark:text-gray-200 group-hover:text-orange-600">shopping_bag</span>
                        <span class="absolute -top-1 -right-1 bg-orange-700 text-white text-[10px] font-black h-5 w-5 flex items-center justify-center rounded-full ring-2 ring-white dark:ring-neutral-800">
                            <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
                        </span>
                    </a>

                    <div class="relative group/profile cursor-pointer">
                        <div class="p-2.5 bg-white dark:bg-neutral-800 border border-orange-100 dark:border-neutral-700 rounded-2xl flex items-center justify-center group-hover/profile:shadow-lg transition-all">
                            <span class="material-symbols-rounded text-gray-700 dark:text-gray-200">account_circle</span>
                            <?php if(isset($_SESSION['user'])): ?>
                                <span class="absolute top-2 right-2 w-2 h-2 bg-green-500 rounded-full border border-white dark:border-neutral-800"></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="absolute right-0 top-full mt-2 w-56 bg-white dark:bg-neutral-800 border border-orange-100 dark:border-neutral-700 rounded-[1.5rem] shadow-2xl opacity-0 invisible group-hover/profile:opacity-100 group-hover/profile:visible transition-all z-[60] overflow-hidden translate-y-2 group-hover/profile:translate-y-0">
                            <?php if(isset($_SESSION['user'])): ?>
                                <div class="px-5 py-4 bg-orange-50/50 dark:bg-neutral-700/30 border-b dark:border-neutral-700">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-orange-600 dark:text-orange-400 mb-1">Xin chào,</p>
                                    <p class="text-sm font-bold text-orange-950 dark:text-white truncate"><?= htmlspecialchars($_SESSION['user']['fullname']) ?></p>
                                </div>
                                <div class="p-2">
                                    <a href="profile.php" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-gray-700 dark:text-gray-200 hover:bg-orange-50 dark:hover:bg-neutral-700 rounded-xl transition-all">
                                        <span class="material-symbols-rounded text-lg">person</span> Hồ sơ cá nhân
                                    </a>
                                    <a href="order_history.php" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-gray-700 dark:text-gray-200 hover:bg-orange-50 dark:hover:bg-neutral-700 rounded-xl transition-all">
                                        <span class="material-symbols-rounded text-lg">history</span> Lịch sử đơn hàng
                                    </a>
                                    <?php if(($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                                        <a href="admin/admin_dashboard.php" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-all border-t dark:border-neutral-700 mt-1 pt-3">
                                            <span class="material-symbols-rounded text-lg">dashboard</span> Quản trị hệ thống
                                        </a>
                                    <?php endif; ?>
                                    <a href="logout.php" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-all mt-1">
                                        <span class="material-symbols-rounded text-lg">logout</span> Đăng xuất
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="p-2">
                                    <a href="login.php" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-gray-700 dark:text-gray-200 hover:bg-orange-50 dark:hover:bg-neutral-700 rounded-xl transition-all">
                                        <span class="material-symbols-rounded text-lg">login</span> <?= $txt['login'] ?>
                                    </a>
                                    <a href="register.php" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-white bg-orange-800 hover:bg-orange-900 rounded-xl transition-all mt-1">
                                        <span class="material-symbols-rounded text-lg">person_add</span> <?= $txt['register'] ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button onclick="toggleDarkMode()" class="p-2.5 bg-white dark:bg-neutral-800 border border-orange-100 dark:border-neutral-700 rounded-2xl hover:bg-orange-50 transition-all">
                        <span id="dark-icon" class="material-symbols-rounded text-gray-700 dark:text-yellow-400">dark_mode</span>
                    </button>

                    <div class="relative group/lang cursor-pointer">
                        <button class="flex items-center space-x-1 px-3 py-2 bg-white dark:bg-neutral-800 border border-orange-100 dark:border-neutral-700 rounded-xl text-xs font-black dark:text-gray-200 uppercase hover:bg-orange-50 transition-all">
                            <span><?= strtoupper($current_lang) ?></span>
                            <span class="material-symbols-rounded text-sm">expand_more</span>
                        </button>
                        <div class="absolute right-0 top-full mt-2 w-32 bg-white dark:bg-neutral-800 border border-orange-100 dark:border-neutral-700 rounded-xl shadow-xl opacity-0 invisible group-hover/lang:opacity-100 group-hover/lang:visible transition-all z-[60]">
                            <a href="?lang=vi" class="flex items-center px-4 py-2 text-xs font-bold hover:bg-orange-50 dark:hover:bg-neutral-700 dark:text-gray-200">🇻🇳 Tiếng Việt</a>
                            <a href="?lang=en" class="flex items-center px-4 py-2 text-xs font-bold hover:bg-orange-50 dark:hover:bg-neutral-700 dark:text-gray-200 border-t dark:border-neutral-700">🇺🇸 English</a>
                        </div>
                    </div>
                </div>
            </div>

            <button class="lg:hidden p-2 text-orange-900 dark:text-orange-50 rounded-xl">
                <span class="material-symbols-rounded">menu</span>
            </button>
        </div>
    </nav>

    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const icon = document.getElementById('dark-icon');
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                icon.innerText = 'dark_mode';
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                icon.innerText = 'light_mode';
                localStorage.setItem('theme', 'dark');
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            if (document.documentElement.classList.contains('dark')) {
                const icon = document.getElementById('dark-icon');
                if(icon) icon.innerText = 'light_mode';
            }
        });
    </script>
</body>
</html>