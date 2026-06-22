<?php
session_start();
unset($_SESSION['cart']); 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
</head>
<body class="bg-stone-50 h-screen flex items-center justify-center">
    <div class="text-center bg-white p-12 rounded-[3rem] shadow-xl border border-orange-100 max-w-lg">
        <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-4xl">✓</span>
        </div>
        <h1 class="text-3xl font-black text-stone-900 mb-4 uppercase">Đặt hàng thành công!</h1>
        <p class="text-stone-500 mb-8 font-medium">Cảm ơn bạn đã ủng hộ Tree Green Coffee. Đơn hàng của bạn đang được xử lý.</p>
        
        <div class="flex flex-col gap-3">
            <a href="order_history.php" class="bg-orange-600 text-white py-4 rounded-2xl font-bold uppercase shadow-lg">Xem lịch sử đơn hàng</a>
            <a href="index.php" class="text-stone-400 font-bold py-2 hover:text-stone-900">Quay về trang chủ</a>
        </div>
    </div>
    <script>
       
        confetti({ duration: 3000, particleCount: 150, spread: 70, origin: { y: 0.6 } });
    </script>
</body>
</html>