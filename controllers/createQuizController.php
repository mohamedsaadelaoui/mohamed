<?php

require_once __DIR__ . "/../config/database.php";

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$category = $_POST['category_id'] ?? '';
$time = $_POST['time_limit'] ?? '';

$sql = "INSERT INTO quizzes(title,description,category_id,time_limit)
VALUES(?,?,?,?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$title, $description, $category, $time]);

header("Location: ../views/admin_panel.php");
exit;
