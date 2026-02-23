<?php
require 'config.php';
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}





$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT p.*, u.name AS creator FROM products p LEFT JOIN users u ON p.created_by = u.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    echo "Product not found.";
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($product['title'])?> - ColorCart</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <style>
/* General button style */
.btn {
  display: inline-block;
  padding: 10px 18px;
  border-radius: 80px;
  font-size: 15px;
  font-weight: 600;
  text-decoration: none;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
  border: none;
}

/* Add to Cart button */
.btn-primary {
  background-color: #007bff;
  color: white;
}
.btn-primary:hover {
  background-color: #0056b3;
}

/* Back to Home button */
.btn-home {
  background-color: #6c757d;
  color: white;
}
.btn-home:hover {
  background-color: #545b62;
}

/* Buy Now button */
.btn-success {
  background-color: #28a745;
  color: white;
}
.btn-success:hover {
  background-color: #1e7e34;
}

/* Optional: spacing */
.add-to-cart-form .btn {
  margin-bottom: 12px;
  width: 180px; /* same width for all */
}
  </style>



  <div class="product-page">
    <div class="product-image">
      <img src="<?= $product['image'] ? UPLOAD_URL . basename($product['image']) : 'placeholder.png' ?>" alt="">
    </div>
 <div class="product-info">
      <h1><?=htmlspecialchars($product['title'])?></h1>
      <p class="price">₹<?=number_format($product['price'], 2)?></p>
      <p><?=nl2br(htmlspecialchars($product['description']))?></p>
      <p class="creator">Added by: <?=htmlspecialchars($product['creator'] ?? 'Unknown')?></p>
      <form method="post" action="add_to_cart.php" class="add-to-cart-form">
  <input type="hidden" name="id" value="<?= $product['id'] ?>">

  <button type="submit" class="btn btn-primary">Add to Cart</button> <br>

  <a href="buy_now.php?id=<?= $product['id'] ?>" class="btn btn-success">Buy Now</a> <br>

  <a href="index.php" class="btn btn-home">Back to Home</a> <br>
</form>

    </div>
  </div>

</body>
</html>
