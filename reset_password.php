<?php
require 'config.php';

$token = $_GET['token'] ?? '';
$message = '';

if (!$token) {
    die("Invalid request.");
}

/* FETCH USER BY TOKEN */
$stmt = $pdo->prepare("
    SELECT id, reset_expires 
    FROM users 
    WHERE reset_token = ?
");
$stmt->execute([$token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Invalid token.");
}

/* CHECK EXPIRY */
if (strtotime($user['reset_expires']) < time()) {
    die("Token expired. Please request a new reset link.");
}

/* RESET PASSWORD */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($password !== $confirm) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            UPDATE users 
            SET password = ?, reset_token = NULL, reset_expires = NULL
            WHERE id = ?
        ");
        $stmt->execute([$hash, $user['id']]);

        die("Password reset successful. <a href='index.php'>Login</a>");
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="style2.css">
</head>
<body>
  <div class="reset-wrapper">
    <h2>Reset Password</h2>
    <?php if ($message): ?>
      <p class="message"><?= $message ?></p>
    <?php else: ?>
      <form method="post">
        <label>New Password <input type="password" name="password" required></label>
        <label>Confirm Password <input type="password" name="confirm" required></label>
        <button type="submit">Reset Password</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
