<?php

require_once __DIR__ . "/../config/database.php";

$quiz_id = $_POST['quiz_id'] ?? '';
$question = $_POST['question_text'] ?? '';

$sql = "INSERT INTO questions(quiz_id,question_text)
VALUES(?,?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$quiz_id, $question]);

header("Location: ../views/admin_panel.php");
exit;
