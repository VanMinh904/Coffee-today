<?php
session_start();
include '../config/db.php';

// Kiểm tra quyền Admin (Cần có file auth.php hoặc check trực tiếp)
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Xử lý xóa sản phẩm
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_products.php");
    exit();
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <title>Quản lý sản phẩm</title>
</head>
<body class="bg-[#fcf8f3] flex text-stone-800">
    <aside class="w-72 bg-stone-900 min-h-screen p-8 fixed shadow-2xl z-50">
        <div class="flex items-center gap-4 mb-12 px-2">
            <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center text-white">
                <span class="material-symbols-rounded">coffee</span>
            </div>
            <div class="text-white font-black uppercase tracking-tighter">Tree Green</div>
        </div>
        <nav class="space-y-3">
            <a href="admin_dashboard.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800">
                <span class="material-symbols-rounded">dashboard</span> Tổng quan
            </a>
            <a href="manage_products.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold bg-orange-600 text-white shadow-lg shadow-orange-900/20">
                <span class="material-symbols-rounded">inventory_2</span> Sản phẩm
            </a>
            <a href="manage_orders.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800">
                <span class="material-symbols-rounded">local_shipping</span> Đơn hàng
            </a>
        </nav>
    </aside>

    <main class="flex-1 ml-72 p-10">
        <header class="mb-10 flex justify-between items-center">
            <h1 class="text-3xl font-black text-stone-900 uppercase italic">Danh sách thực đơn</h1>
            <a href="add_product.php" class="bg-orange-600 text-white px-6 py-3 rounded-2xl font-bold flex items-center gap-2 hover:bg-stone-900 transition-all shadow-lg">
                <span class="material-symbols-rounded">add</span> Thêm món mới
            </a>
        </header>

        <div class="bg-white rounded-[2.5rem] border border-orange-50 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-black uppercase tracking-widest text-stone-400 border-b">
                        <th class="px-8 py-5">Sản phẩm</th>
                        <th class="px-8 py-5 text-center">Giá tiền</th>
                        <th class="px-8 py-5 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    <?php foreach($products as $p): ?>
                    <tr class="hover:bg-orange-50/20">
                        <td class="px-8 py-5 flex items-center gap-4">
                            <img src="../images/<?= htmlspecialchars($p['image']) ?>" class="w-14 h-14 rounded-2xl object-cover border">
                            <div class="font-bold text-stone-800"><?= htmlspecialchars($p['name']) ?></div>
                        </td>
                        <td class="px-8 py-5 text-center font-black text-orange-600 uppercase italic"><?= number_format($p['price']) ?>đ</td>
                        <td class="px-8 py-5">
                            <div class="flex justify-center gap-2">
                                <a href="edit_product.php?id=<?= $p['id'] ?>" class="p-2 bg-stone-100 text-stone-400 rounded-xl hover:bg-blue-600 hover:text-white transition-all">
                                    <span class="material-symbols-rounded text-sm">edit</span>
                                </a>
                                <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Xóa món này?')" class="p-2 bg-stone-100 text-stone-400 rounded-xl hover:bg-red-600 hover:text-white transition-all">
                                    <span class="material-symbols-rounded text-sm">delete</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>