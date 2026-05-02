<?php

require_once __DIR__ . "/../config/database.php";

$q = $_POST['question_id'] ?? '';

$answers = [
    $_POST['a1'] ?? '',
    $_POST['a2'] ?? '',
    $_POST['a3'] ?? '',
    $_POST['a4'] ?? '',
];

$correct = $_POST['correct'] ?? 0;

for ($i = 0; $i < 4; $i++) {
    $is_correct = ($i + 1 == $correct) ? 1 : 0;

    $sql = "INSERT INTO answers(question_id,answer_text,is_correct)
VALUES(?,?,?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$q, $answers[$i], $is_correct]);
}

header("Location: ../views/admin_panel.php");
exit;
