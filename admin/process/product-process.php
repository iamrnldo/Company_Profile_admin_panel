<?php
// admin/process/product-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/product-business.php');
    exit;
}

$conn   = getConnection();
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add_category':
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $stmt = $conn->prepare("INSERT INTO product_categories (name, description) VALUES (?,?)");
        $stmt->bind_param('ss', $name, $desc);
        $stmt->execute()
            ? setFlash('success', 'Kategori berhasil ditambahkan!')
            : setFlash('error', 'Gagal menambahkan kategori!');
        break;

    case 'edit_category':
        $id   = (int)$_POST['category_id'];
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $stmt = $conn->prepare("UPDATE product_categories SET name=?, description=? WHERE id=?");
        $stmt->bind_param('ssi', $name, $desc, $id);
        $stmt->execute()
            ? setFlash('success', 'Kategori berhasil diperbarui!')
            : setFlash('error', 'Gagal memperbarui kategori!');
        break;

    case 'delete_category':
        $id     = (int)$_POST['category_id'];
        $images = $conn->query("SELECT image FROM product_images WHERE category_id=$id")->fetch_all(MYSQLI_ASSOC);
        foreach ($images as $img) deleteFile($img['image']);
        $stmt = $conn->prepare("DELETE FROM product_categories WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute()
            ? setFlash('success', 'Kategori berhasil dihapus!')
            : setFlash('error', 'Gagal menghapus kategori!');
        break;

    case 'upload_images':
        $category_id = (int)$_POST['category_id'];
        $success     = 0;
        $errors      = [];

        foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
            $file = [
                'name'     => $_FILES['images']['name'][$i],
                'type'     => $_FILES['images']['type'][$i],
                'tmp_name' => $tmp,
                'error'    => $_FILES['images']['error'][$i],
                'size'     => $_FILES['images']['size'][$i],
            ];

            $upload = uploadFile($file, 'products');
            if ($upload['success']) {
                $filename = $upload['filename'];
                $stmt     = $conn->prepare("INSERT INTO product_images (category_id, image) VALUES (?,?)");
                $stmt->bind_param('is', $category_id, $filename);
                $stmt->execute();
                $success++;
            } else {
                $errors[] = $upload['message'];
            }
        }

        if ($success > 0) {
            setFlash('success', "$success gambar berhasil diupload!");
        } else {
            setFlash('error', 'Gagal mengupload gambar: ' . implode(', ', $errors));
        }
        break;

    case 'delete_image':
        $id   = (int)$_POST['image_id'];
        $path = $_POST['image_path'] ?? '';
        deleteFile($path);
        $stmt = $conn->prepare("DELETE FROM product_images WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute()
            ? setFlash('success', 'Gambar berhasil dihapus!')
            : setFlash('error', 'Gagal menghapus gambar!');
        break;
}

$conn->close();
header('Location: ../pages/product-business.php');
exit;