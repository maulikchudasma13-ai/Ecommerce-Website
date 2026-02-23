<?php
require 'config.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $productId = intval($_POST['id']);
    
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        $response['success'] = true;
        $response['message'] = 'Product removed from cart.';
        $response['cartCount'] = array_sum($_SESSION['cart']);
    } else {
        $response['message'] = 'Product not found in cart.';
    }
} else {
    $response['message'] = 'Invalid request.';
}

echo json_encode($response);
exit;