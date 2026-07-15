<?php
$BASE_URL = '../';
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $_SESSION['success_msg'] = "Student deleted successfully!";
    } catch (PDOException $e) {
        $_SESSION['success_msg'] = "Error deleting student: " . $e->getMessage();
    }
}

header("Location: index.php");
exit;
