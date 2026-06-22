<?php
session_start();
include 'config/db.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   
    $user = $_POST['email'] ?? ''; 
    $pass = $_POST['password'] ?? '';

    if (!empty($user) && !empty($pass)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$user]);
        $account = $stmt->fetch();

       
        if ($account && password_verify($pass, $account['password'])) {
            $_SESSION['user'] = $account;
            header("Location: index.php");
            exit(); 
        } else {
            $error = "Sai tên đăng nhập hoặc mật khẩu!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Tree Green Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 flex items-center justify-center h-screen">
    <form method="POST" class="bg-white p-8 rounded-xl shadow-2xl w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-orange-800">Đăng Nhập</h2>
        
        <?php if($error): ?>
            <p class='text-red-500 mb-4 text-center'><?= $error ?></p>
        <?php endif; ?>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" placeholder="Địa chỉ Email" 
                   class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Mật khẩu</label>
            <input type="password" name="password" placeholder="********" 
                   class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
        </div>

        <button type="submit" class="w-full bg-orange-800 text-white py-3 rounded-lg font-bold hover:bg-orange-900 transition shadow-lg">
            Đăng Nhập
        </button>

        <p class="mt-4 text-center text-sm text-gray-600">
            Chưa có tài khoản? <a href="register.php" class="text-orange-600 font-bold hover:underline">Đăng ký ngay</a>
        </p>
    </form>
</body>
</html>