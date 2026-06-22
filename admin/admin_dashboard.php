<?php 
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../config/db.php'; 


if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'employee'])) {
    header("Location: ../login.php");
    exit();
}

try {
    
    $count_products = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
    
    
    $count_new_orders = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'Chờ xử lý'")->fetchColumn();
    
  
    $total_revenue = $conn->query("SELECT SUM(total_amount) FROM orders WHERE status = 'Hoàn thành'")->fetchColumn() ?: 0;
    

    $products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 10")->fetchAll();

} catch (PDOException $e) { 
    $error_db = "Lỗi kết nối dữ liệu: " . $e->getMessage(); 
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <title>Tree Green - Quản trị hệ thống</title>
</head>
<body class="bg-[#fcf8f3] flex text-stone-800 font-medium">

    <aside class="w-72 bg-stone-900 min-h-screen p-8 fixed shadow-2xl z-50">
        <div class="flex items-center gap-4 mb-12 px-2">
            <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-orange-900/40">
                <span class="material-symbols-rounded">coffee</span>
            </div>
            <div>
                <h1 class="text-lg font-black text-white leading-none uppercase tracking-tighter">Tree Green</h1>
                <span class="text-[10px] text-orange-500 font-bold uppercase tracking-[0.2em]"> Admin TG</span>
            </div>
        </div>
        <nav class="space-y-3">
            <a href="admin_dashboard.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold bg-orange-600 text-white shadow-lg shadow-orange-900/20 transition-all">
                <span class="material-symbols-rounded">dashboard</span> Tổng quan
            </a>
            <a href="manage_orders.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">local_shipping</span> Đơn hàng
            </a>
            <a href="manage_products.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">inventory_2</span> Sản phẩm
            </a>
            <a href="manage_revenue.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">monitoring</span> Doanh thu
            </a>
            <a href="manage_users.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">badge</span> Nhân sự
            </a>
            <div class="pt-10 border-t border-stone-800">
                <a href="../index.php" class="flex items-center gap-4 px-5 py-3 text-stone-500 hover:text-orange-400 font-bold transition-all italic">
                    <span class="material-symbols-rounded">arrow_back</span> Về Trang Chủ
                </a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 ml-72 p-10">
        <?php if(isset($error_db)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 italic">
                <?= $error_db ?>
            </div>
        <?php endif; ?>

        <header class="mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-black text-stone-900 tracking-tighter uppercase italic">Dashboard Thống Kê</h1>
                <p class="text-stone-500 text-sm italic">Chào mừng quay trở lại, <span class="text-orange-600 font-bold"><?= htmlspecialchars($_SESSION['user']['fullname']) ?></span></p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-stone-400 uppercase tracking-widest">Hôm nay</p>
                <p class="font-bold text-stone-900"><?= date('d/m/Y') ?></p>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white p-8 rounded-[2.5rem] border border-orange-50 shadow-sm hover:shadow-md transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-orange-100 text-orange-600 rounded-2xl group-hover:bg-orange-600 group-hover:text-white transition-all">
                        <span class="material-symbols-rounded">payments</span>
                    </div>
                </div>
                <p class="text-stone-400 text-[10px] font-black uppercase tracking-widest mb-1">Doanh thu (Đã hoàn thành)</p>
                <h3 class="text-4xl font-black text-orange-600 tracking-tighter"><?= number_format($total_revenue) ?>đ</h3>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-orange-50 shadow-sm hover:shadow-md transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-blue-100 text-blue-600 rounded-2xl group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <span class="material-symbols-rounded">shopping_cart</span>
                    </div>
                </div>
                <p class="text-stone-400 text-[10px] font-black uppercase tracking-widest mb-1">Đơn hàng mới</p>
                <h3 class="text-4xl font-black text-blue-600 tracking-tighter"><?= $count_new_orders ?></h3>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-orange-50 shadow-sm hover:shadow-md transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-emerald-100 text-emerald-600 rounded-2xl group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <span class="material-symbols-rounded">inventory_2</span>
                    </div>
                </div>
                <p class="text-stone-400 text-[10px] font-black uppercase tracking-widest mb-1">Tổng sản phẩm</p>
                <h3 class="text-4xl font-black text-emerald-600 tracking-tighter"><?= $count_products ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-[3rem] border border-orange-50 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-stone-50 flex justify-between items-center bg-stone-50/30">
                <h2 class="text-xl font-black text-stone-900 uppercase tracking-tighter flex items-center gap-2">
                    <span class="material-symbols-rounded text-orange-600">history</span> Sản phẩm mới cập nhật
                </h2>
                <a href="manage_products.php" class="text-orange-600 font-bold text-xs uppercase hover:underline">Xem tất cả</a>
            </div>
            
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-black uppercase tracking-widest text-stone-400 border-b border-stone-50">
                        <th class="px-8 py-6">Sản phẩm</th>
                        <th class="px-8 py-6">Đơn giá</th>
                        <th class="px-8 py-6 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50 text-sm">
                    <?php if(empty($products)): ?>
                        <tr><td colspan="3" class="p-10 text-center text-stone-400 italic font-medium">Chưa có sản phẩm nào</td></tr>
                    <?php else: ?>
                        <?php foreach($products as $p): ?>
                        <tr class="hover:bg-orange-50/20 transition-all group">
                            <td class="px-8 py-5 flex items-center gap-5">
                                <img src="../images/<?= htmlspecialchars($p['image']) ?>" class="w-14 h-14 rounded-2xl object-cover shadow-sm group-hover:scale-110 transition-transform">
                                <div>
                                    <p class="font-black text-stone-800 uppercase text-xs"><?= htmlspecialchars($p['name']) ?></p>
                                    <p class="text-[10px] font-mono text-stone-400">#<?= $p['id'] ?></p>
                                </div>
                            </td>
                            <td class="px-8 py-5 font-black text-stone-900 text-base italic"><?= number_format($p['price']) ?>đ</td>
                            <td class="px-8 py-5">
                                <div class="flex justify-center gap-2">
                                    <a href="edit_product.php?id=<?= $p['id'] ?>" class="w-10 h-10 bg-stone-100 text-stone-400 rounded-xl flex items-center justify-center hover:bg-orange-600 hover:text-white transition-all shadow-sm">
                                        <span class="material-symbols-rounded text-sm">edit</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>