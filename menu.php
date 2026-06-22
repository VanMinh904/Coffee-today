<?php 
ob_start();
session_start();
include 'config/db.php'; 
include 'includes/header.php';

// Lấy danh mục
$categories = $conn->query("SELECT * FROM categories")->fetchAll();

// Lấy sản phẩm theo danh mục (nếu có)
$cat_id = $_GET['category'] ?? null;
$sql = "SELECT * FROM products";
if ($cat_id) {
    $sql .= " WHERE category_id = " . intval($cat_id);
}
$products = $conn->query($sql)->fetchAll();
?>

<main class="bg-[#fdfcfb] min-h-screen">
    <div class="bg-orange-950 py-16 text-center">
        <h1 class="text-4xl font-black text-white uppercase tracking-tighter">Thực đơn Tree Green</h1>
        <p class="text-orange-200 text-sm mt-2 opacity-70">Khám phá hương vị xanh trong từng giọt cà phê và những món tráng miệng hấp dẫn đang chờ bạn đặt hàng</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <a href="menu.php" class="px-6 py-2 rounded-full font-bold <?= !$cat_id ? 'bg-orange-600 text-white shadow-lg' : 'bg-white text-stone-500 border border-stone-100' ?>">
                Tất cả
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="menu.php?category=<?= $cat['id'] ?>" 
                   class="px-6 py-2 rounded-full font-bold <?= $cat_id == $cat['id'] ? 'bg-orange-600 text-white shadow-lg' : 'bg-white text-stone-500 border border-stone-100' ?>">
                    <?= $cat['name'] ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $p): ?>
                <div class="bg-white rounded-[2rem] p-4 shadow-sm border border-orange-50 hover:shadow-xl transition-all group">
                    <div class="h-56 overflow-hidden rounded-[1.5rem] mb-4">
                        <img src="images/<?= $p['image'] ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                             alt="<?= htmlspecialchars($p['name']) ?>"
                             onerror="this.src='https://placehold.co/600x400?text=Tree+Green+Coffee'">
                    </div>

                    <div class="px-2">
                        <h3 class="font-black text-xl text-stone-900 mb-1"><?= htmlspecialchars($p['name']) ?></h3>
                        <p class="text-stone-400 text-xs mb-4 line-clamp-2"><?= htmlspecialchars($p['description'] ?? 'Hương vị tuyệt hảo từ Tree Green.') ?></p>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-xl font-black text-orange-700"><?= number_format($p['price']) ?>đ</span>
                            <button onclick="addToCart(<?= $p['id'] ?>)" class="bg-stone-900 text-white p-3 rounded-xl hover:bg-orange-600 transition-colors shadow-md active:scale-90">
                                <span class="material-symbols-rounded">add_shopping_cart</span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-20 text-stone-400 font-bold border-2 border-dashed border-stone-100 rounded-[3rem]">
                    <span class="material-symbols-rounded text-6xl mb-4">coffee</span>
                    <p>Chưa có món nào trong danh mục này.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
function addToCart(id) {
    fetch(`add_to_cart.php?id=${id}`)
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                // Bạn có thể thay alert bằng một thông báo nhẹ nhàng hơn (Toast)
                alert('Đã thêm món vào giỏ hàng!');
            }
        })
        .catch(err => console.error('Lỗi:', err));
}
</script>
<?php include 'includes/chatbot.php'; ?>
<?php include 'includes/footer.php'; ?>