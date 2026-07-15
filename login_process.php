<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $_SESSION['login_error'] = "Please enter both username and password.";
        header("Location: index.php");
        exit;
    }

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['username']   = $admin['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['login_error'] = "Invalid username or password. Please try again.";
            header("Location: index.php");
            exit;
        }
    } catch (Exception $e) {
        $_SESSION['login_error'] = "Something went wrong. Please try again later.";
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
