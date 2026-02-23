<?php
require 'config.php';
$cartItems = $_SESSION['cart'] ?? [];
$products = [];


if (!isset($_SESSION['user'])) {
    die("Please login first.");
}
$user_id = (int) $_SESSION['user'];



if (!empty($cartItems)) {
    $ids = implode(',', array_keys($cartItems));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $dbProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($dbProducts as $product) {
        $product['quantity'] = $cartItems[$product['id']];
        $products[] = $product;
    }


}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>e commerce shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="logo">e commerce</div>
    <nav class="top-nav">
      <a href="index.php">Home</a>
    </nav>
  </header>
  <main class="content-wrapper">
    <h1>Your Shopping Cart</h1>
    <?php if (empty($products)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <div class="cart-items">
            <?php foreach ($products as $p): ?>
                <div class="cart-item" data-product-id="<?= $p['id'] ?>">
                    <img src="<?= $p['image'] ? UPLOAD_URL . basename($p['image']) : 'placeholder.png' ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="cart-item-image">
                    <div class="cart-item-details">
                        <h3><?= htmlspecialchars($p['title']) ?></h3>
                        <p>Price: ₹<?= number_format($p['price'], 2) ?></p>
                        <p>Quantity: <?= $p['quantity'] ?></p>
                        <p>Subtotal: ₹<?= number_format($p['price'] * $p['quantity'], 2) ?></p>
                        <button class="btn btn-remove-item">Remove</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="cart-total">
            <h3>Total: ₹<?= number_format(array_sum(array_map(function($p) { return $p['price'] * $p['quantity']; }, $products)), 2) ?></h3>
                                
        </div>
    <?php endif; ?>
  </main>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
        // ... (existing save cart script)
        const saveBtn = document.getElementById('saveCartBtn');
        if (saveBtn) {
            saveBtn.addEventListener('click', async () => {
                try {
                    const response = await fetch('save_cart.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({}) // Send a blank body
                    });
                    const result = await response.json();
                    
                    if (result.success) {
                        alert(result.message);
                        window.location.href = 'index.php'; // Redirect after success
                    } else {
                        alert(result.message);
                    }
                } catch (error) {
                    console.error('Error saving cart:', error);
                    alert('An error occurred while saving the cart.');
                }
            });
        }
        
        // New: Remove from Cart functionality
        document.querySelectorAll('.btn-remove-item').forEach(button => {
            button.addEventListener('click', async (event) => {
                const cartItem = event.target.closest('.cart-item');
                const productId = cartItem.dataset.productId;

                try {
                    const response = await fetch('remove_from_cart.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `id=${productId}`
                    });
                    const result = await response.json();

                    if (result.success) {
                        alert(result.message);
                        window.location.reload(); // Reload the page to update the cart view
                    } else {
                        alert(result.message);
                    }
                } catch (error) {
                    console.error('Error removing item:', error);
                    alert('An error occurred while removing the item.');
                }
            });
        });
    });
  </script>
</body>
</html>