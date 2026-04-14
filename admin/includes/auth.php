<?php
// admin/includes/auth.php
require_once __DIR__ . '/../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/admin/login.php');
    exit;
}

// Cek status user masih aktif di database
$conn   = getConnection();
$uid    = (int)$_SESSION['user_id'];
$stmt   = $conn->prepare("SELECT id, status FROM users WHERE id = ?");
$stmt->bind_param('i', $uid);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$conn->close();

if (!$result || $result['status'] === 'tidak') {
    session_destroy();
    header('Location: ' . BASE_URL . '/admin/login.php?reason=inactive');
    exit;
}