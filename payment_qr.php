<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Thanh toán QR</title>
</head>
<body class="bg-stone-50 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white p-8 rounded-[2rem] shadow-xl text-center">
        <h2 class="text-xl font-bold mb-4">Quét mã QR để hoàn tất</h2>
        <img src="images/qrcode.jpg" class="w-full rounded-xl border mb-6 shadow-sm">
        <a href="order_success.php" class="block w-full bg-orange-600 text-white py-4 rounded-xl font-bold uppercase hover:bg-stone-900 transition-all">
            Tôi đã chuyển khoản thành công
        </a>
    </div>
</body>
</html>