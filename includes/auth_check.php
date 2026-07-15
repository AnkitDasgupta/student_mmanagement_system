<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($BASE_URL)) {
    $BASE_URL = '';
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: " . $BASE_URL . "index.php");
    exit;
}
