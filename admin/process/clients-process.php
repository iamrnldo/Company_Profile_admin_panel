<?php
// admin/process/clients-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/clients.php');
    exit;
}

$conn   = getConnection();
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add_client':
        $name = trim($_POST['name'] ?? '');
        $logo = '';

        if (!empty($_FILES['logo']['name'])) {
            $upload = uploadFile($_FILES['logo'], 'clients');
            if ($upload['success']) {
                $logo = $upload['filename'];
            } else {
                setFlash('error', $upload['message']);
                header('Location: ../pages/clients.php');
                exit;
            }
        }

        $stmt = $conn->prepare("INSERT INTO clients (name, logo) VALUES (?,?)");
        $stmt->bind_param('ss', $name, $logo);
        $stmt->execute()
            ? setFlash('success', 'Client berhasil ditambahkan!')
            : setFlash('error', 'Gagal menambahkan client!');
        break;

    case 'delete_client':
        $id   = (int)$_POST['client_id'];
        $logo = $_POST['logo'] ?? '';
        if ($logo) deleteFile($logo);
        $stmt = $conn->prepare("DELETE FROM clients WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute()
            ? setFlash('success', 'Client berhasil dihapus!')
            : setFlash('error', 'Gagal menghapus client!');
        break;
}

$conn->close();
header('Location: ../pages/clients.php');
exit;