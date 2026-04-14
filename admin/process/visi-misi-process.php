<?php
// admin/process/visi-misi-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/visi-misi.php');
    exit;
}

$conn   = getConnection();
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'update_visi':
        $content = trim($_POST['visi'] ?? '');
        $visi    = $conn->query("SELECT id FROM visi LIMIT 1")->fetch_assoc();

        if ($visi) {
            $stmt = $conn->prepare("UPDATE visi SET content=? WHERE id=?");
            $stmt->bind_param('si', $content, $visi['id']);
        } else {
            $stmt = $conn->prepare("INSERT INTO visi (content) VALUES (?)");
            $stmt->bind_param('s', $content);
        }
        $stmt->execute()
            ? setFlash('success', 'Visi berhasil disimpan!')
            : setFlash('error', 'Gagal menyimpan visi!');
        break;

    case 'add_misi':
        $content   = trim($_POST['misi_content'] ?? '');
        $max_order = $conn->query("SELECT MAX(sort_order) as max_o FROM misi")->fetch_assoc();
        $order     = ($max_order['max_o'] ?? 0) + 1;

        $stmt = $conn->prepare("INSERT INTO misi (content, sort_order) VALUES (?,?)");
        $stmt->bind_param('si', $content, $order);
        $stmt->execute()
            ? setFlash('success', 'Misi berhasil ditambahkan!')
            : setFlash('error', 'Gagal menambahkan misi!');
        break;

    case 'edit_misi':
        $id      = (int)$_POST['misi_id'];
        $content = trim($_POST['misi_content'] ?? '');
        $stmt    = $conn->prepare("UPDATE misi SET content=? WHERE id=?");
        $stmt->bind_param('si', $content, $id);
        $stmt->execute()
            ? setFlash('success', 'Misi berhasil diperbarui!')
            : setFlash('error', 'Gagal memperbarui misi!');
        break;

    case 'delete_misi':
        $id   = (int)$_POST['misi_id'];
        $stmt = $conn->prepare("DELETE FROM misi WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute()
            ? setFlash('success', 'Misi berhasil dihapus!')
            : setFlash('error', 'Gagal menghapus misi!');
        break;
}

$conn->close();
header('Location: ../pages/visi-misi.php');
exit;