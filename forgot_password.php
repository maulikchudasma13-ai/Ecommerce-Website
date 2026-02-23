<?php
require 'config.php';

/* ================= FORCE FIX (AUTO-CREATE COLUMNS) ================= */
try {
    $check = $pdo->query("SHOW COLUMNS FROM users LIKE 'reset_token'")->fetch();
    if (!$check) {
        $pdo->exec("
            ALTER TABLE users
            ADD COLUMN reset_token VARCHAR(100) NULL,
            ADD COLUMN reset_expires DATETIME NULL
        ");
    }
} catch (PDOException $e) {
    die("Database structure error. Check users table.");
}
/* ================================================================== */

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $token   = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $stmt = $pdo->prepare("
            UPDATE users 
            SET reset_token = ?, reset_expires = ?
            WHERE id = ?
        ");
        $stmt->execute([$token, $expires, $user['id']]);

        $link = "http://localhost/ecommerce/reset_password.php?token=$token";
        $message = "Reset link (1 hour valid):<br><a href='$link'>$link</a>";
    } else {
        $message = "No account found with that email.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style2.css">
</head>
<body>
  <div class="forgot-wrapper">
    <h2>Forgot Password</h2>
    <?php if ($message): ?>
      <p class="message"><?= $message ?></p>
    <?php endif; ?>
    <form method="post">
      <label>Email <input type="email" name="email" required></label>
      <button type="submit">Send Reset Link</button>
    </form>
    <p><a href="index.php">⬅ Back to Home</a></p>
  </div>
</body>
</html>