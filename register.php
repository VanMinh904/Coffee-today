<?php
include 'config/db.php'; 
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['email'];
    $fullname = $_POST['fullname'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($pass !== $confirm_pass) {
        $error = "Mật khẩu xác nhận không khớp!";
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        try {
            $sql = "INSERT INTO users (email, password, fullname) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user, $hashed_pass, $fullname]);
            $success = "Đăng ký thành công! Đang chuyển đến trang đăng nhập...";
            header("refresh:2;url=login.php");
        } catch (PDOException $e) {
            $error = "Tên đăng nhập này đã có người sử dụng!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Đăng ký - Coffee VTV</title>
</head>
<body class="bg-orange-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <h2 class="text-3xl font-bold text-orange-800 text-center mb-8">TẠO TÀI KHOẢN</h2>
        
        <?php if($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center"><?= $error ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm text-center"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="text" name="fullname" placeholder="Họ và tên hiển thị" class="w-full p-3 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            <input type="text" name="email" placeholder="Email của bạn" class="w-full p-3 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            <input type="text" name="phone" placeholder="Số điện thoại" class="w-full p-3 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            <input type="password" name="password" placeholder="Mật khẩu" class="w-full p-3 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" class="w-full p-3 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            
            <button type="submit" class="w-full bg-orange-600 text-white py-3 rounded-lg font-bold hover:bg-orange-700 transition duration-300 shadow-lg">ĐĂNG KÝ NGAY</button>
        </form>
        
        <p class="mt-6 text-center text-gray-600 text-sm">
            Đã có tài khoản? <a href="login.php" class="text-orange-600 font-bold hover:underline">Quay lại đăng nhập</a>
        </p>
    </div>
</body>
</html>