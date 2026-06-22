<?php
session_start();
include '../config/db.php';
include '../includes/auth.php';

// Chỉ cho phép Admin và Employee vào trang này
checkRole(['admin', 'employee']);

// 1. XỬ LÝ CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG (Nếu có yêu cầu gửi lên)
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $order_id])) {
        // Có thể thêm thông báo thành công vào session nếu muốn
        header("Location: manage_orders.php");
        exit();
    }
}

// 2. LẤY DANH SÁCH ĐƠN HÀNG
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <title>Quản lý Đơn hàng - Tree Green</title>
</head>
<body class="bg-[#fcf8f3] flex">
    
    <aside class="w-72 bg-stone-900 min-h-screen p-8 fixed shadow-2xl z-50">
        <div class="flex items-center gap-4 mb-12 px-2">
            <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-orange-900/40">
                <span class="material-symbols-rounded">coffee</span>
            </div>
            <div>
                <h1 class="text-lg font-black text-white leading-none uppercase tracking-tighter">Tree Green</h1>
                <span class="text-[10px] text-orange-500 font-bold uppercase tracking-[0.2em]">Admin TG</span>
            </div>
        </div>
        <nav class="space-y-3">
            <a href="admin_dashboard.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">dashboard</span> Tổng quan
            </a>
            <a href="manage_orders.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold bg-orange-600 text-white shadow-lg shadow-orange-900/20 transition-all">
                <span class="material-symbols-rounded">local_shipping</span> Đơn hàng
            </a>
            <a href="manage_users.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">group</span> Nhân sự
            </a>
        </nav>
    </aside>

    <div class="flex-1 ml-72 p-10">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-black text-stone-900 tracking-tight uppercase">Quản lý Đơn Hàng</h2>
                <p class="text-stone-500 text-sm italic italic">Nhân viên có quyền xác nhận và cập nhật đơn hàng</p>
            </div>
        </header>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-orange-50 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/50 text-stone-400 uppercase text-[11px] font-black tracking-widest border-b border-stone-50">
                        <th class="p-8">Mã đơn</th>
                        <th class="p-8">Khách hàng</th>
                        <th class="p-8 font-black">Tổng tiền</th>
                        <th class="p-8">Trạng thái</th>
                        <th class="p-8 text-center">Xử lý nhanh</th>
                        <th class="p-8 text-center">Xem</th>
                    </tr>
                </thead>
                <tbody class="text-stone-600 divide-y divide-stone-50">
                    <?php foreach($orders as $o): ?>
                    <tr class="hover:bg-orange-50/30 transition-colors">
                        <td class="p-8 font-mono font-bold text-xs text-stone-400">#<?= $o['id'] ?></td>
                        <td class="p-8">
                            <p class="font-black text-stone-900"><?= htmlspecialchars($o['fullname']) ?></p>
                            <p class="text-[10px] text-stone-400"><?= $o['phone'] ?></p>
                        </td>
                        <td class="p-8 font-black text-orange-600 text-lg"><?= number_format($o['total_amount'] ?? 0) ?>đ</td>
                        
                        <td class="p-8">
                            <?php 
                                $status_class = match($o['status']) {
                                    'Chờ xử lý' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'Đang giao' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'Hoàn thành' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'Đã hủy' => 'bg-red-100 text-red-700 border-red-200',
                                    default => 'bg-stone-100 text-stone-700 border-stone-200'
                                };
                            ?>
                            <span class="px-4 py-2 rounded-full text-[9px] font-black uppercase tracking-widest border <?= $status_class ?>">
                                <?= $o['status'] ?>
                            </span>
                        </td>

                        <td class="p-8 text-center">
                            <form action="" method="POST" class="flex items-center justify-center gap-2">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="status" onchange="this.form.submit()" class="text-[10px] font-bold uppercase tracking-wider border-none bg-stone-100 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-orange-500 cursor-pointer">
                                    <option value="Chờ xử lý" <?= $o['status'] == 'Chờ xử lý' ? 'selected' : '' ?>>Chờ xử lý</option>
                                    <option value="Đang giao" <?= $o['status'] == 'Đang giao' ? 'selected' : '' ?>>Đang giao</option>
                                    <option value="Hoàn thành" <?= $o['status'] == 'Hoàn thành' ? 'selected' : '' ?>>Hoàn thành</option>
                                    <option value="Đã hủy" <?= $o['status'] == 'Đã hủy' ? 'selected' : '' ?>>Hủy đơn</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>

                        <td class="p-8 text-center">
                            <a href="order_detail.php?id=<?= $o['id'] ?>" class="p-3 inline-block bg-stone-50 text-stone-400 rounded-xl hover:bg-orange-600 hover:text-white transition-all shadow-sm">
                                <span class="material-symbols-rounded">visibility</span>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>