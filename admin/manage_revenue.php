<?php 
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../config/db.php'; 

// 1. Kiểm tra quyền truy cập
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'employee'])) {
    header("Location: ../login.php");
    exit();
}

// 2. Xử lý bộ lọc thời gian
$period = $_GET['period'] ?? 'month';
$condition = "status = 'Hoàn thành'";
$label = "Tháng này";

switch ($period) {
    case 'month':
        $condition .= " AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        $label = "Tháng " . date('m/Y');
        break;
    case 'quarter':
        $condition .= " AND QUARTER(created_at) = QUARTER(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        $label = "Quý " . ceil(date('n')/3);
        break;
    case 'year':
        $condition .= " AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        $label = "Năm " . date('Y');
        break;
    default:
        $label = "Tất cả thời gian";
        break;
}

try {
    // Tính tổng doanh thu
    $total_revenue = $conn->query("SELECT SUM(total_amount) FROM orders WHERE $condition")->fetchColumn() ?: 0;
    // Lấy danh sách đơn hàng thành công
    $stmt = $conn->query("SELECT * FROM orders WHERE $condition ORDER BY created_at DESC");
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <title>Quản lý doanh thu - Tree Green</title>
</head>
<body class="bg-[#fcf8f3] flex text-stone-800">

    <aside class="w-72 bg-stone-900 min-h-screen p-8 fixed shadow-2xl z-50">
        <div class="flex items-center gap-4 mb-12 px-2">
            <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center text-white">
                <span class="material-symbols-rounded">monitoring</span>
            </div>
            <div class="text-white font-black uppercase tracking-tighter">Tree Green</div>
        </div>
        <nav class="space-y-3">
            <a href="admin_dashboard.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">dashboard</span> Tổng quan
            </a>
            <a href="manage_revenue.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold bg-orange-600 text-white shadow-lg shadow-orange-900/20 transition-all">
                <span class="material-symbols-rounded">payments</span> Doanh thu
            </a>
            <a href="manage_orders.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">local_shipping</span> Đơn hàng
            </a>
        </nav>
    </aside>

    <main class="flex-1 ml-72 p-10">
        <header class="mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-black text-stone-900 uppercase italic tracking-tighter">Báo cáo doanh thu</h1>
                <p class="text-stone-500 font-bold italic">Đang xem: <span class="text-orange-600"><?= $label ?></span></p>
            </div>

            <div class="flex bg-white p-1.5 rounded-2xl shadow-sm border border-stone-100">
                <a href="?period=month" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase <?= $period == 'month' ? 'bg-stone-900 text-white' : 'text-stone-400' ?>">Tháng</a>
                <a href="?period=quarter" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase <?= $period == 'quarter' ? 'bg-stone-900 text-white' : 'text-stone-400' ?>">Quý</a>
                <a href="?period=year" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase <?= $period == 'year' ? 'bg-stone-900 text-white' : 'text-stone-400' ?>">Năm</a>
            </div>
        </header>

        <div class="bg-white p-10 rounded-[3rem] border-b-8 border-orange-600 shadow-sm mb-10">
            <p class="text-stone-400 text-[10px] font-black uppercase tracking-[0.2em] mb-2">Tổng tiền thu về (Kỳ này)</p>
            <h2 class="text-6xl font-black text-stone-900 tracking-tighter"><?= number_format($total_revenue) ?>đ</h2>
        </div>

        <div class="bg-white rounded-[3rem] shadow-sm overflow-hidden border border-orange-50">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-black uppercase tracking-widest text-stone-400 border-b border-stone-50">
                        <th class="px-8 py-6">Mã đơn</th>
                        <th class="px-8 py-6">Ngày</th>
                        <th class="px-8 py-6 text-right">Số tiền</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    <?php foreach($orders as $row): ?>
                    <tr class="hover:bg-orange-50/20 transition-all">
                        <td class="px-8 py-5 font-mono text-xs font-bold text-stone-400">#<?= $row['id'] ?></td>
                        <td class="px-8 py-5 text-sm font-bold text-stone-500"><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                        <td class="px-8 py-5 text-right font-black text-orange-600 italic text-lg"><?= number_format($row['total_amount']) ?>đ</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>