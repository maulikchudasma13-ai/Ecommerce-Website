<?php
session_start();

// Ensure the request is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// Get the product ID from the POST data
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($productId > 0) {
    // Initialize cart if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add the product to the cart. If it already exists, increment the quantity.
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]++;
    } else {
        $_SESSION['cart'][$productId] = 1;
    }

    // Calculate the total number of items in the cart
    $cartCount = array_sum($_SESSION['cart']);

    // Send a success response
    echo json_encode([
        'success' => true,
        'cartCount' => $cartCount,
        'message' => 'Product added to cart successfully.'
    ]);
} else {
    // Send a failure response if the product ID is invalid
    echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
}