<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if ($name && $email && $pass) {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->execute([$name, $email, $hashed]);

            $id = $pdo->lastInsertId();
            $_SESSION['user'] = ['id' => $id, 'name' => $name, 'email' => $email];
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                echo "Email already registered.";
            } else {
                echo "Error: " . $e->getMessage();
            }
        }
    } else {
        echo "All fields are required.";
    }
}
?>
