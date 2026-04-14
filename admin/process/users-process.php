<?php
// admin/process/users-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/users.php');
    exit;
}

$conn   = getConnection();
$action = $_POST['action'] ?? '';

switch ($action) {

    // ── TAMBAH USER ──────────────────────────────────
    case 'add_user':
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $status   = ($_POST['status'] ?? 'aktif') === 'tidak' ? 'tidak' : 'aktif';

        if (empty($name) || empty($email) || empty($password)) {
            setFlash('error', 'Semua field wajib diisi!');
            break;
        }

        if (strlen($password) < 6) {
            setFlash('error', 'Password minimal 6 karakter!');
            break;
        }

        // Cek duplikat email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            setFlash('error', 'Email sudah terdaftar!');
            break;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt   = $conn->prepare(
            "INSERT INTO users (name, email, password, status) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $name, $email, $hashed, $status);

        $stmt->execute()
            ? setFlash('success', "User '$name' berhasil ditambahkan!")
            : setFlash('error', 'Gagal menambahkan user: ' . $stmt->error);
        break;

    // ── EDIT USER ────────────────────────────────────
    case 'edit_user':
        $id     = (int)($_POST['user_id'] ?? 0);
        $name   = trim($_POST['name'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $status = ($_POST['status'] ?? 'aktif') === 'tidak' ? 'tidak' : 'aktif';

        if (empty($name) || empty($email)) {
            setFlash('error', 'Nama dan email wajib diisi!');
            break;
        }

        // Cek duplikat email (kecuali milik sendiri)
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param('si', $email, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            setFlash('error', 'Email sudah digunakan user lain!');
            break;
        }

        $password = trim($_POST['password'] ?? '');

        if (!empty($password)) {
            if (strlen($password) < 6) {
                setFlash('error', 'Password minimal 6 karakter!');
                break;
            }
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = $conn->prepare(
                "UPDATE users SET name = ?, email = ?, password = ?, status = ? WHERE id = ?"
            );
            $stmt->bind_param('ssssi', $name, $email, $hashed, $status, $id);
        } else {
            $stmt = $conn->prepare(
                "UPDATE users SET name = ?, email = ?, status = ? WHERE id = ?"
            );
            $stmt->bind_param('sssi', $name, $email, $status, $id);
        }

        $stmt->execute()
            ? setFlash('success', "User '$name' berhasil diperbarui!")
            : setFlash('error', 'Gagal memperbarui user: ' . $stmt->error);
        break;

    // ── TOGGLE STATUS AKTIF/TIDAK ────────────────────
    case 'toggle_status':
        $id             = (int)($_POST['user_id'] ?? 0);
        $current_status = $_POST['current_status'] ?? 'aktif';

        // Tidak bisa ubah status diri sendiri
        if ($id === (int)$_SESSION['user_id']) {
            setFlash('error', 'Tidak bisa mengubah status akun sendiri!');
            break;
        }

        $new_status = ($current_status === 'aktif') ? 'tidak' : 'aktif';
        $label      = ($new_status === 'aktif') ? 'diaktifkan' : 'dinonaktifkan';

        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $new_status, $id);

        $stmt->execute()
            ? setFlash('success', "User berhasil $label!")
            : setFlash('error', 'Gagal mengubah status: ' . $stmt->error);
        break;

    // ── HAPUS USER ───────────────────────────────────
    case 'delete_user':
        $id = (int)($_POST['user_id'] ?? 0);

        // Tidak bisa hapus diri sendiri
        if ($id === (int)$_SESSION['user_id']) {
            setFlash('error', 'Tidak bisa menghapus akun sendiri!');
            break;
        }

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);

        $stmt->execute()
            ? setFlash('success', 'User berhasil dihapus!')
            : setFlash('error', 'Gagal menghapus user: ' . $stmt->error);
        break;

    default:
        setFlash('error', 'Aksi tidak valid!');
        break;
}

$conn->close();
header('Location: ../pages/users.php');
exit;