<?php

require_once __DIR__ . "/../config/database.php";

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$plain = $_POST['password'] ?? '';
$password = password_hash($plain, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username,email,password) VALUES (?,?,?)";

$stmt = $pdo->prepare($sql);
try {
    $stmt->execute([$username, $email, $password]);
} catch (PDOException $e) {
    $mysqlDup = isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062;
    $dupMessage = stripos($e->getMessage(), 'Duplicate entry') !== false;
    if ($mysqlDup || $dupMessage) {
        header("Location: ../views/register.php?error=email_exists");
        exit;
    }
    throw $e;
}

header("Location: ../views/login.php");
exit;
