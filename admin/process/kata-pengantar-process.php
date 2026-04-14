<?php
// admin/process/kata-pengantar-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/kata-pengantar.php');
    exit;
}

$conn        = getConnection();
$description = $_POST['description'] ?? '';
$quote       = trim($_POST['quote'] ?? '');
$current     = $conn->query("SELECT * FROM kata_pengantar LIMIT 1")->fetch_assoc();
$image       = $current['image'] ?? '';

if (!empty($_FILES['image']['name'])) {
    $upload = uploadFile($_FILES['image'], 'kata-pengantar');
    if ($upload['success']) {
        if ($image) deleteFile($image);
        $image = $upload['filename'];
    } else {
        setFlash('error', $upload['message']);
        header('Location: ../pages/kata-pengantar.php');
        exit;
    }
}

if ($current) {
    $stmt = $conn->prepare(
        "UPDATE kata_pengantar SET description=?, quote=?, image=? WHERE id=?"
    );
    $stmt->bind_param('sssi', $description, $quote, $image, $current['id']);
} else {
    $stmt = $conn->prepare(
        "INSERT INTO kata_pengantar (description, quote, image) VALUES (?,?,?)"
    );
    $stmt->bind_param('sss', $description, $quote, $image);
}

$stmt->execute()
    ? setFlash('success', 'Kata Pengantar berhasil disimpan!')
    : setFlash('error', 'Gagal menyimpan data!');

$conn->close();
header('Location: ../pages/kata-pengantar.php');
exit;