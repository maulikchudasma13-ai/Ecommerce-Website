<?php
require 'config.php';

$stmt = $pdo->query("SELECT p.*, u.name
FROM products p
JOIN users u ON p.created_by = u.id
ORDER BY p.created_at DESC");

$products = $stmt->fetchAll();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

// Get the current cart count
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ColorCart — Demo E-Commerce</title>
  <link rel="stylesheet" href="style.css">

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="site-header">
    <!-- Top media/ecommerce icons -->
         
    <div class="media-icons-top">
      
      <div class="logo">
  </a>
</div>
        <div class="logo">e shop</div>
      <a href="https://www.amazon.in" target="_blank" title="Amazon"><i class="fa-brands fa-amazon"></i></a>
      <a href="https://www.flipkart.com" target="_blank" title="Flipkart"><i class="fa-solid fa-cart-shopping"></i></a>
      <a href="https://www.myntra.com" target="_blank" title="Myntra"><i class="fa-solid fa-bag-shopping"></i></a>
    </div>



    <nav class="top-nav">
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
      <a href="order_status.php">Order Status</a>
      <form class="search-form" action="search.php" method="get">
        <input name="q" placeholder="Search products...">
        <button type="submit">🔍</button>
      </form>
      <div class="icons">
        <button onclick="menu.hidden^=1">☰</button>
        <ul id="menu" hidden>
          <h3>&#128515;</h3>
        </ul>
        <a href="cart.php" title="Cart">🛒<span class="cart-count"><?=$cartCount?></span></a>
      </div>
</nav>
      <div class="user-area">
      <?php if (!$user): ?>
      <button class="btn btn-login" type="button">Login</button>
      <button class="btn btn-register" type="button">Register</button>
      <?php else: ?> 
      <p class="welcome">Welcome, <?=htmlspecialchars($user['name'])?></p>
      <a href="add_product.php" class="btn">Add Product</a>
      <a href="logout.php" class="btn">Logout</a>
      <?php endif; ?>
    </div>
  </header>



  <main class="content-wrapper">
    <h1>All Products</h1>

    <section class="hero">
      <h1>Diwali Sale 🎉</h1>
      <p>Shop the best deals on top products.</p>
    </section>

    <section class="products-grid">
      <?php foreach ($products as $p): ?>
        <article class="product-card">
          <a href="product.php?id=<?=$p['id']?>">
            <div class="thumb" style="background-image: url('<?= $p['image'] ? UPLOAD_URL . basename($p['image']) : 'placeholder.png' ?>')"></div>
            <h3><?=htmlspecialchars($p['title'])?></h3>
            <p class="price">₹<?=number_format($p['price'], 2)?></p>
          </a>
          <div class="actions">
            <button class="add-to-cart" data-product-id="<?= $p['id'] ?>">Add to cart</button>
            <button class="view-details" onclick="window.location.href='product.php?id=<?=$p['id']?>'">Details</button>
          </div>
        </article>
      <?php endforeach; ?>
    </section>

    <section id="about" class="info-section">
      <h2>About</h2>
      <p>e-commerce site built to show PHP, MySQL, HTML & CSS with animations.</p>

      <!-- Social icons -->
     <div class="social-icons">
        <a href="https://facebook.com" target="_blank" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
        <a href="https://twitter.com" target="_blank" title="Twitter"><i class="fa-brands fa-twitter"></i></a>
        <a href="https://instagram.com" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://youtube.com" target="_blank" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
      </div>
    </section>

    <section id="contact" class="info-section">
      <h2>Contact</h2>
      <p>Email: ecommerce@example.com</p>
    </section>
  </main>

  <!-- Login Modal -->
<div id="loginModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeLogin">×</span>
    <h3>Login</h3>
    <form action="login.php" method="post">
      <label>Email <input type="email" name="email" required></label>

     <label>Password 
  <input type="password" 
         name="password" >
        
</label>


      <button type="submit">Login</button>
    </form>

    <!-- Forgot Password Link -->
    <p class="forgot-password">
      <a href="forgot_password.php">Forgot Password?</a>
    </p>

    <p class="modal-switch">
      Don't have an account? <a href="#" id="switchToRegisterBtn">Register now</a>
    </p>
  </div>
</div>


  <!-- Register Modal -->
  <div id="registerModal" class="modal">
    <div class="modal-content">
      <span class="close" id="closeRegister">×</span>
      <h3>Register</h3>
      <form action="register.php" method="post">
        <label>Name <input name="name" required></label>
        <label>Email <input type="email" name="email" required></label>
        <label>Password 
  <input type="password" 
         name="password">
        

        <button type="submit">Register</button>
      </form>
      <p class="modal-switch">Already have an account? <a href="#" id="switchToLoginBtn">Login now</a></p>
    </div>
  </div>

  <script src="scripts.js"></script>
  <script src="scripts1.js"></script>
  <script src="scripts2.js"></script>
</body>
</html>
