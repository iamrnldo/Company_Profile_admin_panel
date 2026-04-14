<?php
// config/database.php

// Define ROOT PATH absolute
define('ROOT_PATH', str_replace('\\', '/', dirname(dirname(__FILE__))));
define('BASE_URL', 'http://localhost:3000');
define('UPLOAD_PATH', ROOT_PATH . '/uploads/');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'company_profile');

function getConnection()
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}

function uploadFile($file, $folder, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'])
{
    $uploadDir = UPLOAD_PATH . $folder . '/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedTypes)) {
        return ['success' => false, 'message' => 'Format file tidak diizinkan'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Ukuran file maksimal 5MB'];
    }

    $filename    = uniqid() . '_' . time() . '.' . $ext;
    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $folder . '/' . $filename];
    }

    return ['success' => false, 'message' => 'Gagal mengupload file'];
}

function deleteFile($filepath)
{
    if (empty($filepath)) return;
    $fullPath = UPLOAD_PATH . $filepath;
    if (file_exists($fullPath)) {
        unlink($fullPath);
    }
}

function setFlash($type, $message)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}