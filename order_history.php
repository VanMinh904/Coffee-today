<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$orders = []; 

try {
    
    $stmt = $conn->prepare("SELECT id, total_amount, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử mua hàng | Tree Green Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcf8f3; }
        .order-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .order-card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.05); }
    </style>
</head>
<body class="text-stone-800">
    <div class="max-w-5xl mx-auto px-6 py-12">
        <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
            <div>
                <a href="menu.php" class="text-orange-600 font-bold flex items-center gap-2 mb-4 uppercase text-[10px] tracking-widest hover:gap-4 transition-all">
                    <span class="material-symbols-rounded text-sm">west</span> Tiếp tục mua sắm
                </a>
                <h1 class="text-5xl font-black text-stone-900 tracking-tighter uppercase">Lịch sử đơn <span class="text-orange-600">.</span></h1>
            </div>
            <div class="bg-white px-8 py-5 rounded-[2rem] border border-orange-50 shadow-sm">
                <p class="text-[10px] font-black uppercase text-stone-400 tracking-widest mb-1">Bạn đã đặt</p>
                <p class="text-3xl font-black text-stone-900"><?= count($orders) ?> <span class="text-sm font-bold text-stone-400">đơn hàng</span></p>
            </div>
        </header>

        <?php if (!empty($orders)): ?>
            <div class="space-y-6">
                <?php foreach ($orders as $o): 
                   
                    $status_class = "bg-stone-100 text-stone-600";
                    if($o['status'] == 'Chờ xử lý') $status_class = "bg-amber-50 text-amber-600 border-amber-100";
                    if($o['status'] == 'Đang giao') $status_class = "bg-blue-50 text-blue-600 border-blue-100";
                    if($o['status'] == 'Đã hoàn thành') $status_class = "bg-emerald-50 text-emerald-600 border-emerald-100";
                    if($o['status'] == 'Đã hủy') $status_class = "bg-red-50 text-red-600 border-red-100";
                ?>
                    <div class="order-card bg-white rounded-[2.5rem] p-8 border border-orange-50 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="flex items-center gap-6">
                            <div class="w-16 h-16 bg-stone-50 rounded-[1.5rem] flex items-center justify-center text-orange-600 shadow-inner">
                                <span class="material-symbols-rounded text-3xl">receipt_long</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-[10px] font-black uppercase text-stone-400">Mã đơn:</span>
                                    <p class="font-mono font-bold text-stone-900 text-lg">#<?= $o['id'] ?></p>
                                </div>
                                <p class="text-xs text-stone-400 font-medium">
                                    Đặt lúc: <?= date('H:i - d/m/Y', strtotime($o['created_at'])) ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-8 justify-between md:justify-end w-full md:w-auto">
                            <div class="text-left md:text-right">
                                <p class="text-[10px] font-black uppercase text-stone-400 mb-1 tracking-widest">Tổng thanh toán</p>
                                <p class="text-2xl font-black text-orange-600 tracking-tighter">
                                    <?= number_format((float)$o['total_amount']) ?>đ
                                </p>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border <?= $status_class ?>">
                                    <?= $o['status'] ?>
                                </span>
                                <a href="order_detail.php?id=<?= $o['id'] ?>" class="text-[10px] font-bold text-stone-400 hover:text-orange-600 flex items-center gap-1 transition-colors">
                                    Chi tiết <span class="material-symbols-rounded text-sm">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-24 bg-white rounded-[4rem] border border-dashed border-stone-200 shadow-inner">
                <div class="w-24 h-24 bg-stone-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-rounded text-6xl text-stone-200">history_toggle_off</span>
                </div>
                <h2 class="text-2xl font-black text-stone-900 mb-2 uppercase">Chưa có lịch sử đặt hàng</h2>
                <p class="text-stone-400 mb-10 max-w-xs mx-auto text-sm font-medium">Hãy để Tree Green Coffee đồng hành cùng ngày mới của bạn bằng những món đồ uống tuyệt vời!</p>
                <a href="index.php" class="inline-block bg-stone-900 text-white px-10 py-4 rounded-2xl font-bold uppercase text-sm hover:bg-orange-600 hover:scale-105 transition-all shadow-xl shadow-stone-200">Khám phá menu ngay</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>