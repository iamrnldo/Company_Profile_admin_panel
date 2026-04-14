<?php
// admin/process/project-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/riwayat-pekerjaan.php');
    exit;
}

$conn   = getConnection();
$action = $_POST['action'] ?? '';

switch ($action) {

    case 'add_project':
        $name   = trim($_POST['project_name'] ?? '');
        $client = trim($_POST['client'] ?? '');
        $desc   = trim($_POST['description'] ?? '');
        $year   = (int)($_POST['year'] ?? date('Y'));
        $status = ($_POST['status'] === 'on_progress') ? 'on_progress' : 'selesai';
        $image  = '';

        // Upload gambar jika ada
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadFile($_FILES['image'], 'projects');
            if ($upload['success']) {
                $image = $upload['filename'];
            } else {
                setFlash('error', $upload['message']);
                header('Location: ../pages/riwayat-pekerjaan.php');
                exit;
            }
        }

        // s = name, s = client, s = desc, i = year, s = status, s = image
        $stmt = $conn->prepare(
            "INSERT INTO projects (project_name, client, description, year, status, image) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssiiss', $name, $client, $desc, $year, $status, $image);

        if ($stmt->execute()) {
            setFlash('success', 'Proyek berhasil ditambahkan!');
        } else {
            setFlash('error', 'Gagal menambahkan proyek: ' . $stmt->error);
        }
        break;

    case 'edit_project':
        $id        = (int)($_POST['project_id'] ?? 0);
        $name      = trim($_POST['project_name'] ?? '');
        $client    = trim($_POST['client'] ?? '');
        $desc      = trim($_POST['description'] ?? '');
        $year      = (int)($_POST['year'] ?? date('Y'));
        $status    = ($_POST['status'] === 'on_progress') ? 'on_progress' : 'selesai';
        $old_image = $_POST['old_image'] ?? '';
        $image     = $old_image;

        // Upload gambar baru jika ada
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadFile($_FILES['image'], 'projects');
            if ($upload['success']) {
                // Hapus gambar lama
                if (!empty($old_image)) {
                    deleteFile($old_image);
                }
                $image = $upload['filename'];
            } else {
                setFlash('error', $upload['message']);
                header('Location: ../pages/riwayat-pekerjaan.php');
                exit;
            }
        }

        // s = name, s = client, s = desc, i = year, s = status, s = image, i = id
        $stmt = $conn->prepare(
            "UPDATE projects 
             SET project_name = ?, client = ?, description = ?, year = ?, status = ?, image = ?
             WHERE id = ?"
        );
        $stmt->bind_param('ssiissi', $name, $client, $desc, $year, $status, $image, $id);

        if ($stmt->execute()) {
            setFlash('success', 'Proyek berhasil diperbarui!');
        } else {
            setFlash('error', 'Gagal memperbarui proyek: ' . $stmt->error);
        }
        break;

    case 'delete_project':
        $id    = (int)($_POST['project_id'] ?? 0);
        $image = $_POST['image'] ?? '';

        // Hapus file gambar
        if (!empty($image)) {
            deleteFile($image);
        }

        $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            setFlash('success', 'Proyek berhasil dihapus!');
        } else {
            setFlash('error', 'Gagal menghapus proyek: ' . $stmt->error);
        }
        break;

    default:
        setFlash('error', 'Aksi tidak valid!');
        break;
}

$stmt->close();
$conn->close();
header('Location: ../pages/riwayat-pekerjaan.php');
exit;