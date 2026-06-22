<?php
session_start();

function parsePrice($str) { 
    return (float)str_replace([',', 'đ', '.'], '', $str); 
}

$action = $_GET['action'] ?? '';
$key = $_GET['item_key'] ?? '';

if (isset($_SESSION['cart'][$key])) {
    if ($action === 'increase') {
        $_SESSION['cart'][$key]['defaut']++;
    } elseif ($action === 'decrease' && $_SESSION['cart'][$key]['defaut'] > 1) {
        $_SESSION['cart'][$key]['defaut']--;
    } elseif ($action === 'delete') {
        unset($_SESSION['cart'][$key]);
    }
}


$new_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $new_total += parsePrice($item['price']) * $item['defaut'];
}


header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'new_total' => number_format($new_total) . 'đ',
    'cart_empty' => empty($_SESSION['cart'])
]);
exit();