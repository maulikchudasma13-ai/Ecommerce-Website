<?php
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $desc  = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $userId = $_SESSION['user']['id'];
    $imgPath = null;

    if (!empty($_FILES['image']['name'])) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target = UPLOAD_DIR . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imgPath = $target;
        }
    }

   $stmt = $pdo->prepare("INSERT INTO products (title, description, price, image, created_by) VALUES (?,?,?,?,?)");
   $stmt->execute([$title, $desc, $price, $imgPath, $userId]);

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Product</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #333;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      animation: fadeIn 1.2s ease-in-out;
    }

    h1 {
      text-align: center;
      color: white;
      margin-bottom: 20px;
      animation: slideDown 1s ease;
    }

    .form-box {
      background: white;
      padding: 25px 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      width: 350px;
      animation: popUp 0.9s ease;
    }

    label {
      display: block;
      margin-bottom: 15px;
      font-size: 14px;
      color: #444;
      font-weight: 500;
    }

    input, textarea {
      width: 90%;
      padding: 10px 12px;
      border: 2px solid #ddd;
      border-radius: 10px;
      font-size: 14px;
      transition: 0.3s ease;
      outline: none;
    }

    input:focus, textarea:focus {
      border-color: #667eea;
      box-shadow: 0 0 8px rgba(102, 126, 234, 0.5);
      transform: scale(1.02);
    }

    textarea {
      min-height: 80px;
      resize: vertical;
    }

    button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideDown {
      from { transform: translateY(-30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    @keyframes popUp {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>
  <div>
    <h1>Add a Product</h1>
    <form action="" method="post" enctype="multipart/form-data" class="form-box">
      <label>
        Title
        <input name="title" required>
      </label>
      <label>
        Description
        <textarea name="description"></textarea>
      </label>
      <label>
        Price
        <input type="number" name="price" step="0.01" required>
      </label>
      <label>
        Image
        <input type="file" name="image">
      </label>
      <button type="submit">Add Product</button>
      <button type="button" onclick="window.location.href='index.php'" style="margin-top:10px; background:#ccc; color:#333;">Back to Home</button>
    </form>
  </div>
</body>
</html>
      