<?php
session_start();
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user']['id'] ?? 0;
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];
    $note = $_POST['note'] ?? '';

    
    $total_raw = 0;
    foreach ($_SESSION['cart'] as $item) {
        $cleanPrice = (float)preg_replace('/[^0-9]/', '', $item['price']);
        $total_raw += $cleanPrice * $item['defaut'];
    }

    
    $discount = 0;
    $coupon_code = null;
    if (isset($_SESSION['coupon'])) {
        $discount = $_SESSION['coupon']['value'];
        $coupon_code = $_SESSION['coupon']['code'];
    }
    $final_total = max(0, $total_raw - $discount);

    try {
        $conn->beginTransaction();

       
        $stmt = $conn->prepare("INSERT INTO orders (user_id, fullname, phone, address, note, total_amount, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Chờ xử lý')");
        $stmt->execute([$user_id, $fullname, $phone, $address, $note, $final_total, $payment_method]);
        $order_id = $conn->lastInsertId();

        
        $stmt_dt = $conn->prepare("INSERT INTO order_details (order_id, product_name, price, quantity, image) VALUES (?, ?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $p = (float)preg_replace('/[^0-9]/', '', $item['price']);
            $stmt_dt->execute([$order_id, $item['name'], $p, $item['defaut'], $item['img']]);
        }

        
        if ($user_id > 0) {
            $points_earned = floor($final_total / 10000); 
            $stmt_update_points = $conn->prepare("UPDATE users SET points = points + ? WHERE id = ?");
            $stmt_update_points->execute([$points_earned, $user_id]);
        }

        
        if ($coupon_code) {
            $stmt_hist = $conn->prepare("INSERT INTO coupon_history (user_id, phone, coupon_code) VALUES (?, ?, ?)");
            $stmt_hist->execute([$user_id, $phone, $coupon_code]);
        }

        $conn->commit();
        
        unset($_SESSION['cart']);
        unset($_SESSION['coupon']);
        $_SESSION['last_order_id'] = $order_id;

        header("Location: " . ($payment_method === 'banking' ? "payment_qr.php?id=" : "order_success.php?id=") . $order_id);
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        die("Lỗi: " . $e->getMessage());
    }
}
?>