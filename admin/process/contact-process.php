<?php
// admin/process/contact-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/contact.php');
    exit;
}

$conn       = getConnection();
$address    = trim($_POST['address'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$email      = trim($_POST['email'] ?? '');
$maps_embed = trim($_POST['maps_embed'] ?? '');
$current    = $conn->query("SELECT id FROM contact LIMIT 1")->fetch_assoc();

if ($current) {
    $stmt = $conn->prepare(
        "UPDATE contact SET address=?, phone=?, email=?, maps_embed=? WHERE id=?"
    );
    $stmt->bind_param('ssssi', $address, $phone, $email, $maps_embed, $current['id']);
} else {
    $stmt = $conn->prepare(
        "INSERT INTO contact (address, phone, email, maps_embed) VALUES (?,?,?,?)"
    );
    $stmt->bind_param('ssss', $address, $phone, $email, $maps_embed);
}

$stmt->execute()
    ? setFlash('success', 'Informasi kontak berhasil disimpan!')
    : setFlash('error', 'Gagal menyimpan data!');

$conn->close();
header('Location: ../pages/contact.php');
exit;