<?php
require_once 'auth.php';
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: students.php?msg=Student+deleted");
    exit;
}
header("Location: students.php?msg=Invalid+student+ID");
exit;
