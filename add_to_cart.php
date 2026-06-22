<?php
session_start();
include 'config/db.php'; 


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {
        $cart_id = 'prod_' . $id;
        
        
        if (isset($_SESSION['cart'][$cart_id])) {
            $_SESSION['cart'][$cart_id]['defaut']++;
        } else {
            
            $_SESSION['cart'][$cart_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'img' => 'images/' . $product['image'], 
                'defaut' => 1
            ];
        }
        
       
        $count = 0;
        if(isset($_SESSION['cart'])) {
            foreach($_SESSION['cart'] as $item) $count += $item['defaut'];
        }

        echo json_encode(['status' => 'success', 'cart_count' => $count]);
        exit();
    }
}
echo json_encode(['status' => 'error']);