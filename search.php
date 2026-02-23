<?php
require 'config.php';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$products = [];

if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE title LIKE ? OR description LIKE ? ORDER BY created_at DESC");
    $like = "%$q%";
    $stmt->execute([$like, $like]);
    $products = $stmt->fetchAll();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Search results for <?=htmlspecialchars($q)?> - ColorCart</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>Search Results for "<?=htmlspecialchars($q)?>"</h1>
  <div class="products-grid">
    <?php if (count($products) === 0): ?>
      <p>No products found.</p>
    <?php else: ?>
      <?php foreach ($products as $p): ?>
        <article class="product-card">
          <a href="product.php?id=<?=$p['id']?>">
            <div class="thumb" style="background-image: url('<?= $p['image'] ? UPLOAD_URL . basename($p['image']) : 'placeholder.png' ?>')"></div>
            <h3><?=htmlspecialchars($p['title'])?></h3>
            <p class="price">₹<?=number_format($p['price'],2)?></p>
          </a>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <a href="index.php" class="btn">Back to Home</a>
</body>
</html>
