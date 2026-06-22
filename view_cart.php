<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }


 
function parsePrice($value) {
    if (is_numeric($value)) return (float)$value;
    
    $clean = preg_replace('/[^0-9]/', '', $value);
    return (float)$clean;
}

$total = 0;
$cart_count = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $price = parsePrice($item['price']);
        
        $qty = isset($item['defaut']) ? intval($item['defaut']) : 1;
        
        $total += $price * $qty;
        $cart_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng của bạn | Tree Green Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcf8f3; }
        .cart-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .cart-card:hover { transform: translateY(-5px); shadow: 0 25px 50px -12px rgb(0 0 0 / 0.08); }
    </style>
</head>
<body class="text-stone-800">

    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <a href="index.php" class="text-orange-600 font-bold flex items-center gap-2 mb-4 hover:gap-4 transition-all">
                    <span class="material-symbols-rounded">west</span> Quay lại menu
                </a>
                <h1 class="text-5xl font-black text-stone-900 tracking-tighter uppercase">Giỏ hàng <span class="text-orange-600">.</span></h1>
            </div>
            <p class="text-stone-400 font-bold uppercase text-xs tracking-widest bg-white px-6 py-3 rounded-full border border-orange-50">
                Túi đồ của bạn: <span class="text-orange-600"><?= $cart_count ?> món</span>
            </p>
        </div>

        <?php if (!empty($_SESSION['cart'])): ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-8 space-y-6">
                <?php foreach ($_SESSION['cart'] as $key => $item): 
                    $itemPrice = parsePrice($item['price']);
                    $itemQty = intval($item['defaut']);
                    $subtotal = $itemPrice * $itemQty;
                ?>
                <div class="cart-card bg-white rounded-[2.5rem] p-6 border border-orange-50 flex flex-col sm:flex-row items-center gap-8" id="item-<?= $key ?>">
                    <div class="relative group">
                        <img src="<?= htmlspecialchars($item['img']) ?>" class="w-32 h-32 rounded-[2rem] object-cover shadow-md group-hover:rotate-3 transition-transform">
                        <button onclick="updateCart('<?= $key ?>', 'delete')" class="absolute -top-2 -right-2 bg-red-500 text-white w-8 h-8 rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition-all">
                            <span class="material-symbols-rounded text-sm">close</span>
                        </button>
                    </div>

                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="text-xl font-black text-stone-900 mb-1"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="text-stone-400 text-[10px] font-black uppercase tracking-widest mb-3">Tree Green Signature</p>
                        <div class="flex items-center justify-center sm:justify-start gap-4">
                             <span class="text-lg font-black text-orange-600"><?= number_format($itemPrice) ?>đ</span>
                        </div>
                    </div>

                    <div class="flex items-center bg-stone-50 rounded-2xl p-1 border border-stone-100">
                        <button onclick="updateCart('<?= $key ?>', 'decrease')" class="w-10 h-10 rounded-xl hover:bg-white text-stone-900 font-bold transition-all shadow-sm">-</button>
                        <span class="px-6 font-black text-lg" id="qty-<?= $key ?>"><?= $itemQty ?></span>
                        <button onclick="updateCart('<?= $key ?>', 'increase')" class="w-10 h-10 rounded-xl hover:bg-white text-stone-900 font-bold transition-all shadow-sm">+</button>
                    </div>

                    <div class="min-w-[120px] text-right">
                        <p class="text-xl font-black text-stone-900" id="subtotal-<?= $key ?>"><?= number_format($subtotal) ?>đ</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="lg:col-span-4">
                <div class="bg-stone-900 text-white rounded-[3.5rem] p-10 sticky top-10 shadow-2xl border border-orange-900/20">
                    <h3 class="text-2xl font-black mb-8 flex items-center gap-3 uppercase tracking-tighter">
                        Hóa đơn 
                        <span class="material-symbols-rounded text-orange-500">receipt_long</span>
                    </h3>

                    <div class="space-y-6 mb-10">
                        <div class="flex justify-between text-stone-400 font-bold uppercase text-[10px] tracking-[0.2em]">
                            <span>Tạm tính</span>
                            <span class="text-white text-base" id="summary-subtotal"><?= number_format($total) ?>đ</span>
                        </div>
                        <div class="flex justify-between text-stone-400 font-bold uppercase text-[10px] tracking-[0.2em]">
                            <span>Phí giao hàng</span>
                            <span class="text-emerald-400">MIỄN PHÍ</span>
                        </div>
                        <div class="h-[1px] bg-stone-800"></div>
                        <div class="flex justify-between items-end">
                            <span class="text-sm font-bold uppercase text-stone-500">Tổng cộng</span>
                            <span class="text-4xl font-black text-orange-500 tracking-tighter" id="total-price"><?= number_format($total) ?>đ</span>
                        </div>
                    </div>

                    <a href="checkout.php" class="block w-full bg-orange-600 text-white text-center py-6 rounded-[2rem] font-black text-xl hover:bg-orange-500 hover:scale-[1.02] transition-all shadow-xl shadow-orange-900/40 active:scale-95 uppercase">
                        Đặt hàng ngay
                    </a>

                    <div class="mt-8 flex items-center justify-center gap-6 opacity-20 grayscale grayscale-0">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="h-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6">
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center py-32 bg-white rounded-[4rem] border border-dashed border-stone-200">
            <div class="w-32 h-32 bg-stone-50 rounded-full flex items-center justify-center mx-auto mb-8">
                <span class="material-symbols-rounded text-6xl text-stone-200">shopping_cart_off</span>
            </div>
            <h2 class="text-3xl font-black text-stone-900 mb-4 uppercase tracking-tighter">Giỏ hàng đang trống</h2>
            <p class="text-stone-400 mb-10 max-w-sm mx-auto font-medium">Bạn chưa chọn món quà nào cho bản thân ngày hôm nay?</p>
            <a href="menu.php" class="inline-block bg-orange-600 text-white px-12 py-5 rounded-[2rem] font-black uppercase hover:bg-stone-900 transition-all shadow-lg shadow-orange-100">Khám phá menu</a>
        </div>
        <?php endif; ?>
    </div>

    <script>
    function updateCart(key, action) {
       
        if(action !== 'delete') {
            document.getElementById(`qty-${key}`).classList.add('opacity-30');
        }

        fetch(`cart_action.php?action=${action}&item_key=${key}`)
            .then(res => res.json())
            .then(data => {
                if (data.cart_empty) {
                    location.reload();
                    return;
                }

                if (action === 'delete') {
                    const el = document.getElementById(`item-${key}`);
                    el.style.transform = 'translateX(100px)';
                    el.style.opacity = '0';
                    setTimeout(() => {
                        el.remove();
                       
                        updateTotalDisplays(data.new_total);
                    }, 300);
                } else {
                    
                    const qtyEl = document.getElementById(`qty-${key}`);
                    qtyEl.innerText = data.item_qty;
                    qtyEl.classList.remove('opacity-30');
                    
                    
                    if(data.item_subtotal) {
                        document.getElementById(`subtotal-${key}`).innerText = data.item_subtotal + 'đ';
                    }
                    
                    updateTotalDisplays(data.new_total);
                }
            })
            .catch(err => {
                console.error("Lỗi cập nhật:", err);
                location.reload(); 
            });
    }

    function updateTotalDisplays(newTotal) {
        document.getElementById('total-price').innerText = newTotal + 'đ';
        document.getElementById('summary-subtotal').innerText = newTotal + 'đ';
    }
    </script>
</body>
</html>