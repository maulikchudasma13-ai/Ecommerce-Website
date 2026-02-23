buy now 

<?php
require 'config.php';

// Fake login (replace with real login system later)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}

if (!isset($_GET['id'])) {
    die("No product selected.");
}

$product_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Insert new order
$stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, status, created_at) VALUES (?, ?, 'Pending', NOW())");
$stmt->execute([$user_id, $product_id]);

$order_id = $pdo->lastInsertId();

// 🔍 Debug: If redirect fails, show the URL
if (!$order_id) {
    die("Order not created.");
}

header("Location: order_status.php?id=" . $order_id);
exit;


