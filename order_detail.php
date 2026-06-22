<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}


$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user']['id'];

try {
  
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        
        header("Location: history.php");
        exit();
    }

    
    $stmtItems = $conn->prepare("
        SELECT oi.*, p.name, p.image 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$order_id]);
    $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi hệ thống: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn #<?= $order_id ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fcf8f3; }</style>
</head>
<body class="p-6">
    <div class="max-w-2xl mx-auto">
        <a href="history.php" class="flex items-center gap-2 text-orange-600 font-bold mb-6 uppercase text-xs">
            <span class="material-symbols-rounded text-sm">west</span> Quay lại lịch sử
        </a>
        
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-orange-50 overflow-hidden">
            <div class="bg-stone-900 p-8 text-white flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-black uppercase">Đơn hàng #<?= $order_id ?></h1>
                    <p class="text-stone-400 text-xs mt-1"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                </div>
                <span class="px-4 py-2 bg-orange-600 rounded-full text-[10px] font-black uppercase"><?= $order['status'] ?></span>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    <?php foreach ($items as $item): ?>
                    <div class="flex items-center gap-4">
                        <img src="assets/images/products/<?= $item['image'] ?>" class="w-16 h-16 rounded-2xl object-cover bg-stone-100" onerror="this.src='https://placehold.co/100x100'">
                        <div class="flex-1">
                            <p class="font-bold"><?= $item['name'] ?></p>
                            <p class="text-xs text-stone-400">Số lượng: <?= $item['quantity'] ?></p>
                        </div>
                        <p class="font-black text-orange-600"><?= number_format($item['price'] * $item['quantity']) ?>đ</p>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-8 pt-6 border-t border-stone-100 space-y-2">
                    <div class="flex justify-between text-sm font-bold">
                        <span class="text-stone-400">TỔNG THANH TOÁN</span>
                        <span class="text-2xl font-black text-stone-900"><?= number_format($order['total_amount']) ?>đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'includes/chatbot.php'; ?>
</body>
</html>