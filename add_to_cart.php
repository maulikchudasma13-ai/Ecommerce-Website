<?php
require 'config.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $productId = intval($_POST['id']);
    
    // Make sure the product exists
    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Add the product ID to the cart
        // For a simple cart, we just store the ID and quantity.
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]++;
        } else {
            $_SESSION['cart'][$productId] = 1;
        }

        $response['success'] = true;
        $response['message'] = 'Product added to cart!';
        $response['cartCount'] = array_sum($_SESSION['cart']);

    } else {
        $response['message'] = 'Product not found.';
    }
}

echo json_encode($response);
exit;