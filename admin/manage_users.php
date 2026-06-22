<?php
ob_start();
session_start();
include '../config/db.php'; 

// 1. Kiểm tra quyền Admin (Chỉ Admin mới có quyền quản lý nhân sự)
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. Xử lý các hành động (Cập nhật Role, Khóa/Mở khóa, Xóa)
if (isset($_POST['action'])) {
    $user_id = intval($_POST['user_id']);
    
    try {
        if ($_POST['action'] == 'update_role') {
            $role = $_POST['role'];
            $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$role, $user_id]);
        } 
        elseif ($_POST['action'] == 'toggle_status') {
            // Nếu status chưa có (NULL), mặc định là 1 (Hoạt động), sau đó đảo ngược
            $current = isset($_POST['current_status']) ? intval($_POST['current_status']) : 1;
            $new_status = ($current == 1) ? 0 : 1;
            
            $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $user_id]);
        }
        elseif ($_POST['action'] == 'delete_user') {
            // Không cho phép Admin tự xóa chính mình
            if ($user_id != $_SESSION['user']['id']) {
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
            }
        }
        
        header("Location: manage_users.php?success=1"); 
        exit();
    } catch (PDOException $e) {
        $error_msg = "Lỗi thao tác: " . $e->getMessage();
    }
}

// 3. Lấy danh sách người dùng
$users = $conn->query("SELECT * FROM users ORDER BY role ASC, fullname ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <title>Tree Green - Quản lý Nhân sự</title>
</head>
<body class="bg-[#fcf8f3] flex text-stone-800">

    <aside class="w-72 bg-stone-900 min-h-screen p-8 fixed shadow-2xl z-50">
        <div class="flex items-center gap-4 mb-12 px-2">
            <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-orange-900/40">
                <span class="material-symbols-rounded">shield_person</span>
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
            <a href="manage_orders.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">local_shipping</span> Đơn hàng
            </a>
            <a href="manage_products.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">inventory_2</span> Sản phẩm
            </a>
            <a href="manage_revenue.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-stone-400 hover:bg-stone-800 transition-all">
                <span class="material-symbols-rounded">monitoring</span> Doanh thu
            </a>
            <a href="manage_users.php" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold bg-orange-600 text-white shadow-lg shadow-orange-900/20 transition-all">
                <span class="material-symbols-rounded">badge</span> Nhân sự
            </a>
            <div class="pt-10 border-t border-stone-800">
                <a href="../index.php" class="flex items-center gap-4 px-5 py-3 text-stone-500 hover:text-orange-400 font-bold transition-all italic">
                    <span class="material-symbols-rounded">arrow_back</span> Về Trang Chủ
                </a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 ml-72 p-10">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-stone-900 tracking-tighter uppercase italic">Quản lý nhân sự</h1>
                <p class="text-stone-500 text-sm italic">Thiết lập quyền và trạng thái hoạt động của thành viên</p>
            </div>
            <?php if(isset($error_msg)): ?>
                <div class="bg-red-100 text-red-600 px-4 py-2 rounded-xl text-xs font-bold"><?= $error_msg ?></div>
            <?php endif; ?>
        </header>

        <div class="bg-white rounded-[3rem] border border-orange-50 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-black uppercase tracking-widest text-stone-400 border-b border-stone-50 bg-stone-50/30">
                        <th class="px-8 py-6">Thành viên</th>
                        <th class="px-8 py-6">Vai trò</th>
                        <th class="px-8 py-6 text-center">Trạng thái</th>
                        <th class="px-8 py-6 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    <?php foreach($users as $u): ?>
                    <tr class="hover:bg-orange-50/10 transition-all group">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-stone-100 rounded-full flex items-center justify-center text-stone-400 font-bold uppercase">
                                    <?= mb_substr($u['fullname'], 0, 1) ?>
                                </div>
                                <div>
                                    <p class="font-black text-stone-800 text-sm uppercase italic"><?= htmlspecialchars($u['fullname']) ?></p>
                                    <p class="text-[10px] text-stone-400 font-mono"><?= htmlspecialchars($u['username'] ?? $u['email']) ?></p>
                                </div>
                            </div>
                        </td>

                        <td class="px-8 py-5">
                            <form action="" method="POST" class="flex">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="action" value="update_role">
                                <select name="role" onchange="this.form.submit()" 
                                    class="bg-stone-50 border border-stone-100 text-[10px] font-black uppercase py-2 px-3 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none transition-all cursor-pointer shadow-sm">
                                    <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                                    <option value="employee" <?= $u['role'] == 'employee' ? 'selected' : '' ?>>Nhân viên</option>
                                    <option value="customer" <?= $u['role'] == 'customer' ? 'selected' : '' ?>>Khách hàng</option>
                                </select>
                            </form>
                        </td>

                        <td class="px-8 py-5 text-center">
                            <form action="" method="POST">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="action" value="toggle_status">
                                <input type="hidden" name="current_status" value="<?= $u['status'] ?? 1 ?>">
                                
                                <button type="submit" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border transition-all
                                    <?= ($u['status'] ?? 1) == 1 
                                        ? 'bg-emerald-50 text-emerald-600 border-emerald-100 hover:bg-emerald-600 hover:text-white' 
                                        : 'bg-red-50 text-red-600 border-red-100 hover:bg-red-600 hover:text-white' ?>">
                                    <?= ($u['status'] ?? 1) == 1 ? 'Đang hoạt động' : 'Đã khóa' ?>
                                </button>
                            </form>
                        </td>

                        <td class="px-8 py-5 text-right">
                            <?php if($u['id'] != $_SESSION['user']['id']): ?>
                            <form action="" method="POST" onsubmit="return confirm('Xác nhận xóa người dùng này?')">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="action" value="delete_user">
                                <button type="submit" class="w-10 h-10 flex items-center justify-center text-stone-300 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                    <span class="material-symbols-rounded">delete</span>
                                </button>
                            </form>
                            <?php else: ?>
                                <span class="text-[9px] font-bold text-stone-300 italic uppercase">Tài khoản của bạn</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>