<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php'; 

if (empty($_SESSION['cart'])) {
    header("Location: view_cart.php");
    exit();
}

function parsePrice($value) {
    if (is_numeric($value)) return (float)$value;
    $clean = preg_replace('/[^0-9]/', '', $value);
    return (float)$clean;
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += parsePrice($item['price']) * intval($item['defaut']);
}


$coupon_msg = "";
$discount_amount = 0;

if (isset($_POST['apply_coupon'])) {
    $code = trim($_POST['coupon_code']);
    $user_id = $_SESSION['user']['id'] ?? 0;
    
    $input_phone = $_POST['phone'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM coupons WHERE code = ? AND status = 1 AND expiry_date >= CURRENT_DATE()");
    $stmt->execute([$code]);
    $coupon = $stmt->fetch();

    if ($coupon) {
        
        $stmtCheck = $conn->prepare("SELECT id FROM coupon_history WHERE coupon_code = ? AND (user_id = ? OR (phone = ? AND phone != ''))");
        $stmtCheck->execute([$code, $user_id, $input_phone]);
        
        if ($stmtCheck->fetch()) {
            unset($_SESSION['coupon']);
            $coupon_msg = "Mã này chỉ được dùng 1 lần cho mỗi khách hàng!";
        } else {
            $_SESSION['coupon'] = [
                'code' => $coupon['code'],
                'value' => (float)$coupon['discount_value']
            ];
            $coupon_msg = "Áp dụng mã thành công!";
        }
    } else {
        unset($_SESSION['coupon']);
        $coupon_msg = "Mã không hợp lệ hoặc đã hết hạn.";
    }
}

if (isset($_SESSION['coupon'])) {
    $discount_amount = $_SESSION['coupon']['value'];
}
$final_total = max(0, $total - $discount_amount);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán | Tree Green Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcf8f3; }
        .input-focus:focus { outline: none; border-color: #ea580c; box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.1); }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #444; border-radius: 10px; }
    </style>
</head>
<body class="text-stone-800">
    <div class="max-w-7xl mx-auto px-6 py-12">
        <header class="mb-12">
            <a href="view_cart.php" class="text-orange-600 font-bold flex items-center gap-2 mb-4 hover:gap-4 transition-all uppercase text-xs tracking-widest">
                <span class="material-symbols-rounded text-sm">west</span> Quay lại giỏ hàng
            </a>
            <h1 class="text-5xl font-black text-stone-900 tracking-tighter uppercase">Thanh toán <span class="text-orange-600">.</span></h1>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <form id="checkoutForm" action="process_checkout.php" method="POST" class="lg:col-span-7 space-y-8">
                <section class="bg-white rounded-[2.5rem] p-10 border border-orange-50 shadow-sm">
                    <h3 class="text-2xl font-black mb-8 flex items-center gap-3 tracking-tighter uppercase">
                        <span class="w-10 h-10 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-sm">1</span>
                        Thông tin nhận hàng
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 ml-4">Họ và tên</label>
                            <input type="text" name="fullname" required class="w-full bg-stone-50 border border-stone-100 px-6 py-4 rounded-2xl input-focus font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 ml-4">Số điện thoại</label>
                            <input type="tel" name="phone" id="phone_input" required class="w-full bg-stone-50 border border-stone-100 px-6 py-4 rounded-2xl input-focus font-bold">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 ml-4">Địa chỉ giao hàng</label>
                            <input type="text" name="address" required class="w-full bg-stone-50 border border-stone-100 px-6 py-4 rounded-2xl input-focus font-bold">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 ml-4">Ghi chú thêm (Nếu có)</label>
                            <textarea name="note" rows="3" class="w-full bg-stone-50 border border-stone-100 px-6 py-4 rounded-2xl input-focus font-bold"></textarea>
                        </div>
                    </div>
                </section>

                <section class="bg-white rounded-[2.5rem] p-10 border border-orange-50 shadow-sm">
                    <h3 class="text-2xl font-black mb-8 flex items-center gap-3 tracking-tighter uppercase">
                        <span class="w-10 h-10 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-sm">2</span>
                        Phương thức thanh toán
                    </h3>
                    <div class="space-y-4">
                        <label class="relative flex items-center p-6 border-2 border-stone-50 rounded-[2rem] cursor-pointer hover:bg-orange-50/50 transition-all has-[:checked]:border-orange-600 has-[:checked]:bg-orange-50/30 group">
                            <input type="radio" name="payment_method" value="cod" checked class="hidden">
                            <div class="w-12 h-12 bg-stone-100 rounded-xl flex items-center justify-center mr-6 group-has-[:checked]:bg-orange-600 group-has-[:checked]:text-white">
                                <span class="material-symbols-rounded">payments</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-black text-stone-900 uppercase text-sm tracking-tight">Tiền mặt khi nhận hàng (COD)</p>
                            </div>
                            <span class="material-symbols-rounded text-orange-600 opacity-0 group-has-[:checked]:opacity-100">check_circle</span>
                        </label>
                        <label class="relative flex items-center p-6 border-2 border-stone-50 rounded-[2rem] cursor-pointer hover:bg-orange-50/50 transition-all has-[:checked]:border-orange-600 has-[:checked]:bg-orange-50/30 group">
                            <input type="radio" name="payment_method" value="banking" class="hidden">
                            <div class="w-12 h-12 bg-stone-100 rounded-xl flex items-center justify-center mr-6 group-has-[:checked]:bg-orange-600 group-has-[:checked]:text-white">
                                <span class="material-symbols-rounded">account_balance</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-black text-stone-900 uppercase text-sm tracking-tight">Chuyển khoản ngân hàng (QR Code)</p>
                            </div>
                            <span class="material-symbols-rounded text-orange-600 opacity-0 group-has-[:checked]:opacity-100">check_circle</span>
                        </label>
                    </div>
                </section>
            </form>

            <div class="lg:col-span-5">
                <div class="bg-stone-900 text-white rounded-[3.5rem] p-10 sticky top-10 shadow-2xl">
                    <h3 class="text-2xl font-black mb-8 uppercase tracking-tighter">Đơn hàng của bạn</h3>
                    <div class="max-h-[200px] overflow-y-auto space-y-6 mb-8 pr-4 custom-scrollbar">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="flex items-center gap-4">
                            <img src="<?= htmlspecialchars($item['img']) ?>" class="w-16 h-16 rounded-2xl object-cover">
                            <div class="flex-1">
                                <p class="font-bold text-sm leading-snug"><?= htmlspecialchars($item['name']) ?></p>
                                <p class="text-stone-500 text-xs font-bold uppercase mt-1">x<?= intval($item['defaut']) ?></p>
                            </div>
                            <p class="font-black text-sm"><?= number_format(parsePrice($item['price']) * intval($item['defaut'])) ?>đ</p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="py-6 border-t border-stone-800">
                        <form id="couponForm" action="" method="POST" class="flex gap-2">
                            <input type="hidden" name="phone" id="hidden_phone">
                            <input type="text" name="coupon_code" placeholder="Mã giảm giá..." class="flex-1 bg-stone-800 border border-stone-700 rounded-xl px-4 py-3 text-sm focus:border-orange-500 outline-none font-bold" value="<?= $_SESSION['coupon']['code'] ?? '' ?>">
                            <button type="submit" name="apply_coupon" onclick="document.getElementById('hidden_phone').value = document.getElementById('phone_input').value" class="bg-stone-700 hover:bg-stone-600 px-4 py-3 rounded-xl text-[10px] font-black uppercase">Áp dụng</button>
                        </form>
                        <?php if($coupon_msg): ?>
                            <p class="text-[10px] mt-2 font-bold italic <?= isset($_SESSION['coupon']) ? 'text-emerald-400' : 'text-red-400' ?>"><?= $coupon_msg ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-4 pt-6 border-t border-stone-800 mb-8">
                        <div class="flex justify-between text-stone-400 font-bold uppercase text-[10px] tracking-widest">
                            <span>Tạm tính</span>
                            <span><?= number_format($total) ?>đ</span>
                        </div>
                        <?php if($discount_amount > 0): ?>
                        <div class="flex justify-between text-emerald-400 font-bold uppercase text-[10px] tracking-widest">
                            <span>Giảm giá (<?= $_SESSION['coupon']['code'] ?>)</span>
                            <span>-<?= number_format($discount_amount) ?>đ</span>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between items-end pt-4">
                            <span class="text-sm font-bold uppercase text-stone-500">Thành tiền</span>
                            <span class="text-4xl font-black text-orange-500 tracking-tighter"><?= number_format($final_total) ?>đ</span>
                        </div>
                    </div>

                    <button type="button" onclick="document.getElementById('checkoutForm').submit()" class="w-full bg-orange-600 text-white py-6 rounded-[2rem] font-black text-xl hover:bg-orange-500 transition-all uppercase active:scale-95 shadow-xl shadow-orange-900/40">Xác nhận đặt hàng</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>