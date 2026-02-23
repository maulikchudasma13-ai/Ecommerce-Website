<?php
// order_status.php

require 'config.php'; // ensure this file creates a $pdo PDO instance

if (!isset($_SESSION['user'])) {
    die("Please login first.");
}
$user_id = (int) $_SESSION['user'];

$orders = [];
$error = '';
try {
    if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
        $order_id = (int) $_GET['id'];
        $stmt = $pdo->prepare("
            SELECT o.id AS order_id, o.status, o.created_at, p.*
            FROM orders o
            JOIN products p ON o.product_id = p.id
            WHERE o.id = ? AND o.user_id = ?
            LIMIT 1
        ");


        $stmt->execute([$order_id, $user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $orders[] = $row;
        } else {
            $error = "Order not found.";
        }
    } else {
        $stmt = $pdo->prepare("
            SELECT o.id AS order_id, o.status, o.created_at, p.*
            FROM orders o
            JOIN products p ON o.product_id = p.id
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$orders) {
            $error = "No orders found.";
        }
    }
} catch (PDOException $e) {
    $error = "Query failed: " . $e->getMessage();
}

function product_title_from_row(array $r) {
    $candidates = ['title','name','product_name','product_title'];
    foreach ($candidates as $c) {
        if (!empty($r[$c])) return $r[$c];
    }
    return 'Unknown product';
}
function product_price_from_row(array $r) {
    $candidates = ['price','product_price','cost','mrp','amount'];
    foreach ($candidates as $c) {
        if (!empty($r[$c])) return $r[$c];
    }
    return null;
}
function product_image_from_row(array $r) {
    $candidates = ['image','product_image','photo','img'];
    foreach ($candidates as $c) {
        if (!empty($r[$c])) return $r[$c];
    }
    return null;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order Status</title>


  <style>
    body { font-family: Arial, sans-serif; padding: 18px; }
    table { border-collapse: collapse; width: 100%; max-width: 900px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #f6f6f6; }
    .muted { color: #666; font-size: 0.9em; }
    img.product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }

    /* Back to Home button */
    .back-home {
      margin-top: 12px;
      padding: 10px 18px;
      background: #a29c9cff;
      color: #333;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      transition: background 0.3s, transform 0.2s;
    }
    .back-home:hover {
      background: #bbb;
      transform: translateY(-2px);
    }
    .back-home:active {
      background: #aaa;
      transform: translateY(0);
    }

    /* Table container */
table {
  border-collapse: collapse;
  width: 100%;
  max-width: 1000px;
  margin: 20px auto;
  background: #fcfafaff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 6px 25px rgba(0,0,0,0.12);
  animation: fadeSlideIn 0.7s ease forwards;
  opacity: 0;
  transform: translateY(30px);
}

/* Table appear animation */
@keyframes fadeSlideIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}


th, td {
  padding: 14px 18px;
  text-align: left;
  border-bottom: 1px solid #eee;
}

th {
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-weight: 700;
}

/* Animated row reveal */
tbody tr {
  opacity: 0;
  transform: translateY(15px);
  animation: rowFade 0.6s ease forwards;
}

@keyframes rowFade {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

tbody tr:nth-child(1) { animation-delay: 0.1s; }
tbody tr:nth-child(2) { animation-delay: 0.2s; }
tbody tr:nth-child(3) { animation-delay: 0.3s; }
tbody tr:nth-child(4) { animation-delay: 0.4s; }
tbody tr:nth-child(5) { animation-delay: 0.5s; }

/* Colorful alternating rows */
tbody tr:nth-child(odd) {
  background: #fdf6f9; /* light pink */
}
tbody tr:nth-child(even) {
  background: #f3faff; /* light blue */
}

tbody tr:hover {
  background: #fff8e1; /* soft yellow hover */
  transform: scale(1.02);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
}

/* Status badges */
.status-badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 700;
  color: #fff;
  display: inline-block;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  animation: popIn 0.5s ease;
}

/* Action links as buttons */
table a {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 6px;
  background: linear-gradient(45deg, #42a5f5, #478ed1);
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}


</style>
</head>
<body>
   <center><h2>Order Status</h2>

  <?php if ($error): ?>
    <p class="muted"><?= htmlspecialchars($error) ?></p>
    <button type="button" class="back-home" onclick="window.location.href='index.php'">Back to Home</button>
    <?php exit; ?>
  <?php endif; ?>

  <?php if (count($orders) === 0): ?>
    <p>No orders to display.</p>
    <button type="button" class="back-home" onclick="window.location.href='index.php'">Back to Home</button>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Order #</th>
          
          <th>Product</th>
          <th>Price</th>
          <th>Status</th>
          <th>Ordered On</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($orders as $ord): 
          $pname = product_title_from_row($ord);
          $pprice = product_price_from_row($ord);
        
      ?>
        <tr>
          <td><?= htmlspecialchars($ord['order_id']) ?></td>
          
          <td><?= htmlspecialchars($pname) ?></td>
          <td>
            <?php if ($pprice !== null && is_numeric($pprice)): ?>
              ₹<?= number_format((float)$pprice, 2) ?>
            <?php else: ?>
              <span class="muted">N/A</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($ord['status'] ?? '—') ?></td>
          <td><?= htmlspecialchars($ord['created_at'] ?? '—') ?></td>
          <td>
            <a href="order_status.php?id=<?= urlencode($ord['order_id']) ?>">View</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <button type="button" class="back-home" onclick="window.location.href='index.php'">Back to Home</button>
  <?php endif; ?>
</body>
</html>
