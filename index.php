<?php 
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'includes/header.php'; 
?>

<section id="hero" class="relative min-h-[90vh] flex items-center bg-[#fefaf6] dark:bg-neutral-900 overflow-hidden transition-colors duration-300">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] right-[-5%] w-96 h-96 bg-orange-200/20 dark:bg-orange-900/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-96 h-96 bg-amber-200/20 dark:bg-amber-900/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="text-left space-y-8">
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300 rounded-full text-xs font-bold tracking-wider uppercase">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                    </span>
                    <span><?= $txt['hero_badge'] ?? 'Hạt cà phê nguyên bản 100%' ?></span>
                </div>

                <h1 class="text-5xl md:text-7xl font-black text-orange-950 dark:text-white leading-[1.1]">
                    <?= $txt['hero_title_1'] ?? 'Hương Vị' ?> <span class="text-orange-600"><?= $txt['hero_title_2'] ?? 'Xanh' ?></span><br><?= $txt['hero_title_3'] ?? 'Trong Từng Giọt' ?>
                </h1>
                
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-xl leading-relaxed">
                    <?= $txt['hero_desc'] ?? 'Nơi nghệ thuật pha chế gặp gỡ không gian xanh mát. Tree Green Coffee mang đến trải nghiệm cà phê đặc sản trong một không gian bền vững và ấm cúng.' ?>
                </p>
                
                <div class="flex flex-wrap gap-4">
                    <a href="menu.php" class="bg-orange-800 hover:bg-orange-900 text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-orange-200 dark:shadow-none transition-all active:scale-95 flex items-center gap-2">
                        <?= $txt['explore_menu'] ?? 'Khám phá thực đơn' ?>
                        <span class="material-symbols-rounded">arrow_forward</span>
                    </a>
                    <a href="about.php" class="bg-white dark:bg-neutral-800 text-orange-950 dark:text-orange-50 border border-orange-100 dark:border-neutral-700 px-8 py-4 rounded-2xl font-bold hover:bg-orange-50 dark:hover:bg-neutral-700 transition-all flex items-center gap-2">
                        <?= $txt['about_us'] ?? 'Về chúng tôi' ?>
                    </a>
                </div>
            </div>

            <div class="relative hidden lg:block">
                <div class="relative z-10 w-full h-[500px] rounded-[3rem] overflow-hidden shadow-2xl rotate-3 hover:rotate-0 transition-transform duration-500">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80" class="w-full h-full object-cover" alt="Coffee Hero">
                </div>
                <div class="absolute -bottom-6 -left-6 z-20 bg-white dark:bg-neutral-800 p-6 rounded-3xl shadow-xl flex items-center gap-4 border border-orange-50 dark:border-neutral-700">
                    <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/50 rounded-2xl flex items-center justify-center text-orange-600">
                        <span class="material-symbols-rounded">verified</span>
                    </div>
                    <div>
                        <p class="text-sm font-black dark:text-white"><?= $txt['quality_label'] ?? 'Premium Quality' ?></p>
                        <p class="text-xs text-gray-500"><?= $txt['quality_sub'] ?? 'Certified Arabica' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="story" class="py-24 bg-white dark:bg-neutral-900 transition-colors">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1">
                <div class="grid grid-cols-2 gap-4">
                    <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&q=80" class="rounded-3xl h-64 w-full object-cover shadow-lg mt-8" alt="Coffee 1">
                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&q=80" class="rounded-3xl h-64 w-full object-cover shadow-lg" alt="Coffee 2">
                </div>
            </div>
            
            <div class="order-1 lg:order-2 space-y-6">
                <h2 class="text-orange-600 font-black tracking-widest uppercase text-sm italic"><?= $txt['story_subtitle'] ?? 'Hành trình của chúng tôi' ?></h2>
                <h3 class="text-4xl font-bold text-orange-950 dark:text-white"><?= $txt['story_title'] ?? 'Từ Hạt Cà Phê Đến Tách Tận Tâm' ?></h3>
                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                    <?= $txt['story_desc'] ?? 'Tại Tree Green, chúng tôi tin rằng mỗi hạt cà phê đều mang trong mình một linh hồn. Chúng tôi chọn lọc những hạt Arabica thượng hạng nhất từ các vùng cao nguyên.' ?>
                </p>
                
                <div class="space-y-4 pt-4">
                    <?php 
                    $features = [
                        ['icon' => 'eco', 'title' => $txt['f1_title'] ?? 'Nguồn gốc hữu cơ', 'desc' => $txt['f1_desc'] ?? 'Canh tác bền vững, không hóa chất.'],
                        ['icon' => 'local_cafe', 'title' => $txt['f2_title'] ?? 'Rang xay tươi mới', 'desc' => $txt['f2_desc'] ?? 'Hạt được rang mỗi ngày tại xưởng.'],
                    ];
                    foreach($features as $f): ?>
                    <div class="flex gap-4 p-4 rounded-2xl border border-orange-50 dark:border-neutral-800 hover:bg-orange-50 dark:hover:bg-neutral-800 transition-colors">
                        <div class="shrink-0 w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center text-orange-600">
                            <span class="material-symbols-rounded"><?= $f['icon'] ?></span>
                        </div>
                        <div>
                            <h4 class="font-bold dark:text-white"><?= $f['title'] ?></h4>
                            <p class="text-sm text-gray-500"><?= $f['desc'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section id ="best_sellers" class="py-24 bg-orange-50 dark:bg-neutral-800/50 transition-colors">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-3xl font-black text-orange-950 dark:text-white mb-4"><?= $txt['best_seller_title'] ?? 'Thực Đơn Được Yêu Thích' ?></h2>
            <div class="h-1 w-20 bg-orange-600 mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $best_sellers = [
                ['name' => 'Classic Espresso', 'price' => '45.000đ', 'img' => 'images/cafesuada.jpg', 'tag' => $txt['tag_bold'] ?? 'Đậm đà'],
                ['name' => 'Salted Caramel', 'price' => '55.000đ', 'img' => 'images/latemachiato.jpg', 'tag' => $txt['tag_hot'] ?? 'Bán chạy'],
                ['name' => 'Matcha Latte', 'price' => '50.000đ', 'img' => 'images/matcha-latte.jpg', 'tag' => $txt['tag_fresh'] ?? 'Thanh mát'],
                ['name' => 'Cold Brew Tea', 'price' => '60.000đ', 'img' => 'images/Cold Brew Tea.jpg', 'tag' => $txt['tag_special'] ?? 'Đặc biệt'],
            ];

            foreach($best_sellers as $item): ?>
            <div class="group bg-white dark:bg-neutral-800 rounded-3xl overflow-hidden border border-orange-100 dark:border-neutral-700 hover:shadow-2xl transition-all duration-500">
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= $item['img'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="<?= $item['name'] ?>">
                    <span class="absolute top-4 left-4 bg-white/90 dark:bg-neutral-900/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest dark:text-white"><?= $item['tag'] ?></span>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-lg dark:text-white mb-1"><?= $item['name'] ?></h3>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-orange-700 dark:text-orange-400 font-black"><?= $item['price'] ?></span>
                        <a href="menu.php" class="w-10 h-10 bg-orange-100 dark:bg-neutral-700 text-orange-600 dark:text-orange-400 rounded-xl flex items-center justify-center hover:bg-orange-600 hover:text-white transition-colors">
                            <span class="material-symbols-rounded text-sm">add_shopping_cart</span>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-12 bg-white dark:bg-neutral-900">
    <div class="container mx-auto px-4">
        <div class="bg-orange-950 rounded-[3rem] p-8 md:p-16 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-orange-800/20 rounded-full blur-3xl"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left">
                    <h2 class="text-3xl md:text-5xl font-black text-white mb-4"><?= $txt['cta_title'] ?? 'Ưu đãi thành viên tới 20%' ?></h2>
                    <p class="text-orange-200/70 max-w-md"><?= $txt['cta_desc'] ?? 'Đăng ký thành viên ngay hôm nay để nhận điểm thưởng và mã giảm giá độc quyền.' ?></p>
                </div>
                <a href="register.php" class="bg-white text-orange-950 px-10 py-5 rounded-2xl font-black hover:bg-orange-50 transition-all active:scale-95 whitespace-nowrap shadow-xl">
                    <?= $txt['join_now'] ?? 'Tham gia ngay' ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/chatbot.php'; ?>
<?php include 'includes/footer.php'; ?>