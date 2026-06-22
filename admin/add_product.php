<?php
session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    
    
    $image = $_FILES['image']['name'];
    $target = "../images/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image, description, category_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $image, $description, $category_id]);
        header("Location: manage_products.php");
        exit();
    } else {
        $error = "Không thể tải ảnh lên!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Thêm món mới</title>
</head>
<body class="bg-[#fcf8f3] p-10">
    <div class="max-w-2xl mx-auto bg-white p-10 rounded-[3rem] shadow-xl border border-orange-50">
        <h2 class="text-3xl font-black text-stone-900 uppercase italic mb-8">Thêm sản phẩm mới</h2>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <div>
                <label class="block text-[10px] font-black uppercase text-stone-400 mb-2">Tên món ăn/Đồ uống</label>
                <input type="text" name="name" required class="w-full p-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600">
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-stone-400 mb-2">Giá tiền (VNĐ)</label>
                    <input type="number" name="price" required class="w-full p-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-stone-400 mb-2">Danh mục (ID)</label>
                    <input type="number" name="category_id" required class="w-full p-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase text-stone-400 mb-2">Hình ảnh sản phẩm</label>
                <input type="file" name="image" required class="w-full p-4 bg-stone-50 border-dashed border-2 border-stone-200 rounded-2xl">
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase text-stone-400 mb-2">Mô tả món</label>
                <textarea name="description" rows="4" class="w-full p-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600"></textarea>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 bg-stone-900 text-white py-4 rounded-2xl font-bold uppercase hover:bg-orange-600 transition-all shadow-lg">Lưu sản phẩm</button>
                <a href="manage_products.php" class="flex-1 bg-stone-100 text-stone-400 py-4 rounded-2xl font-bold uppercase text-center hover:bg-stone-200 transition-all">Hủy bỏ</a>
            </div>
        </form>
    </div>
</body>
</html>