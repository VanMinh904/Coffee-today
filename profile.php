<?php 
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php'; 
include 'includes/header.php';


$user_id = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_db = $stmt->fetch();


$fullname = $user_db['fullname'] ?? 'Thành viên';
$email = $user_db['email'] ?? 'Chưa cập nhật';
$role = $user_db['role'] ?? 'customer'; 
$created_at = $user_db['created_at'] ?? date('Y-m-d H:i:s');
$points = $user_db['points'] ?? 0; 
?>

<main class="container mx-auto py-12 px-4 min-h-screen">
    <div class="max-w-6xl mx-auto">
        
        <?php 
            $theme_color = match($role) {
                'admin' => 'from-red-600 to-orange-500',
                'employee' => 'from-blue-600 to-cyan-500',
                default => 'from-orange-500 to-amber-400'
            };
            $role_label = match($role) {
                'admin' => 'Tổng Quản Trị',
                'employee' => 'Nhân Viên Hệ Thống',
                default => 'Khách Hàng Thân Thiết'
            };
        ?>

        <div class="relative bg-white rounded-[3rem] p-8 shadow-xl border border-orange-50 overflow-hidden mb-8">
            <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                <div class="w-32 h-32 bg-gradient-to-tr <?= $theme_color ?> rounded-3xl flex items-center justify-center text-white text-5xl font-black shadow-lg">
                    <?= strtoupper(substr($fullname, 0, 1)) ?>
                </div>
                
                <div class="text-center md:text-left flex-1">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mb-2">
                        <h1 class="text-3xl font-black text-stone-900"><?= htmlspecialchars($fullname) ?></h1>
                        <span class="px-4 py-1 bg-stone-100 text-stone-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-stone-200">
                            <?= $role_label ?>
                        </span>
                    </div>
                    <p class="text-stone-500 flex items-center justify-center md:justify-start gap-2 italic">
                        <span class="material-symbols-rounded text-sm text-orange-600">verified</span>
                        <?= htmlspecialchars($email) ?>
                    </p>
                </div>

                <a href="edit_profile.php" class="flex items-center gap-2 px-6 py-3 bg-stone-900 text-white rounded-2xl hover:bg-orange-600 transition-all font-bold">
                    <span class="material-symbols-rounded text-sm">edit</span> Chỉnh sửa
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-[2rem] shadow-lg border border-stone-100 h-fit">
                <h3 class="font-black text-stone-900 mb-6 flex items-center gap-2 uppercase tracking-tighter">
                    <span class="material-symbols-rounded text-orange-600">account_circle</span> Hồ sơ cá nhân
                </h3>
                <div class="space-y-4">
                    <div class="pb-4 border-b border-stone-50">
                        <p class="text-xs font-bold text-stone-400 uppercase">Ngày gia nhập</p>
                        <p class="font-bold text-stone-700"><?= date('d/m/Y', strtotime($created_at)) ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-stone-400 uppercase">Trạng thái tài khoản</p>
                        <p class="text-green-600 font-black flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Đang hoạt động
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">

                <?php if($role === 'admin'): ?>
                <div class="bg-stone-950 text-white p-8 rounded-[3rem] shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <span class="material-symbols-rounded text-9xl">shield_person</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-black mb-6 flex items-center gap-3">
                            <span class="material-symbols-rounded text-orange-500">admin_panel_settings</span>
                            Trung tâm Quản trị viên
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="admin/manage_users.php" class="bg-white/10 hover:bg-white/20 p-6 rounded-2xl flex items-center gap-4 transition-all border border-white/5">
                                <span class="material-symbols-rounded text-3xl text-orange-400">group</span>
                                <div>
                                    <p class="font-black text-sm">Quản lý Nhân sự</p>
                                    <p class="text-[10px] text-stone-400">Phân quyền, khóa tài khoản</p>
                                </div>
                            </a>
                            <a href="admin/manage_revenue.php" class="bg-white/10 hover:bg-white/20 p-6 rounded-2xl flex items-center gap-4 transition-all border border-white/5">
                                <span class="material-symbols-rounded text-3xl text-orange-400">monitoring</span>
                                <div>
                                    <p class="font-black text-sm">Báo cáo Doanh thu</p>
                                    <p class="text-[10px] text-stone-400">Xem thống kê bán hàng</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <?php elseif($role === 'employee'): ?>
                <div class="bg-blue-900 text-white p-8 rounded-[3rem] shadow-2xl relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-black mb-6 flex items-center gap-3">
                            <span class="material-symbols-rounded text-blue-300">work_history</span>
                            Khu vực Nhân viên
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="admin/manage_orders.php" class="bg-white/10 hover:bg-white/20 p-6 rounded-2xl flex items-center gap-4 transition-all border border-white/5">
                                <span class="material-symbols-rounded text-3xl text-blue-300">local_shipping</span>
                                <div>
                                    <p class="font-black text-sm">Xử lý Đơn hàng</p>
                                    <p class="text-[10px] text-blue-200">Duyệt và giao đơn cho khách</p>
                                </div>
                            </a>
                            <a href="admin/manage_products.php" class="bg-white/10 hover:bg-white/20 p-6 rounded-2xl flex items-center gap-4 transition-all border border-white/5">
                                <span class="material-symbols-rounded text-3xl text-blue-300">restaurant_menu</span>
                                <div>
                                    <p class="font-black text-sm">Quản lý Thực đơn</p>
                                    <p class="text-[10px] text-blue-200">Cập nhật món ăn & giá bán</p>
                                </div>
                            </a>
                            <a href="admin/manage_categories.php" class="bg-white/10 hover:bg-white/20 p-6 rounded-2xl flex items-center gap-4 transition-all border border-white/5">
                                <span class="material-symbols-rounded text-3xl text-blue-300">category</span>
                                <div>
                                    <p class="font-black text-sm">Danh mục món</p>
                                    <p class="text-[10px] text-blue-200">Quản lý nhóm đồ uống/bánh</p>
                                </div>
                            </a>
                            <a href="admin/inventory.php" class="bg-white/10 hover:bg-white/20 p-6 rounded-2xl flex items-center gap-4 transition-all border border-white/5">
                                <span class="material-symbols-rounded text-3xl text-blue-300">inventory_2</span>
                                <div>
                                    <p class="font-black text-sm">Trạng thái món</p>
                                    <p class="text-[10px] text-blue-200">Bật/tắt món khi hết hàng</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-8 rounded-[2rem] shadow-lg border border-stone-100 group hover:border-orange-200 transition-all">
                        <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">shopping_bag</span>
                        </div>
                        <h4 class="font-black text-xl mb-2">Đơn hàng của bạn</h4>
                        <p class="text-sm text-stone-500 mb-6 italic">Theo dõi hành trình ly cà phê của bạn...</p>
                        <a href="order_history.php" class="text-orange-600 font-black flex items-center gap-2 hover:gap-4 transition-all">
                            Xem lịch sử <span class="material-symbols-rounded">east</span>
                        </a>
                    </div>

                    <div class="bg-orange-600 p-8 rounded-[2rem] shadow-lg text-white relative overflow-hidden">
                        <span class="material-symbols-rounded absolute -right-4 -bottom-4 text-9xl opacity-10">card_membership</span>
                        <h4 class="font-black text-xl mb-2 italic">Thẻ thành viên</h4>
                        <div class="flex items-end gap-2 mt-8">
                            <span class="text-5xl font-black"><?= number_format($points) ?></span>
                            <span class="text-sm font-bold opacity-80 mb-2 uppercase tracking-widest">Điểm thưởng</span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="pt-8 flex justify-center md:justify-end">
                    <a href="logout.php" class="flex items-center gap-3 text-red-500 font-black hover:bg-red-50 px-8 py-4 rounded-2xl transition-all border-2 border-transparent hover:border-red-100">
                        <span class="material-symbols-rounded">logout</span> ĐĂNG XUẤT HỆ THỐNG
                    </a>
                </div>

            </div>
        </div>
    </div>
</main>

<?php 
include 'includes/footer.php'; 
ob_end_flush();
?>