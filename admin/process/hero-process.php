<?php
// admin/process/hero-process.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/hero.php');
    exit;
}

$conn         = getConnection();
$company_name = trim($_POST['company_name'] ?? '');
$tagline      = trim($_POST['tagline'] ?? '');

$current      = $conn->query("SELECT * FROM hero LIMIT 1")->fetch_assoc();
$logo         = $current['logo'] ?? '';
$bg           = $current['background_image'] ?? '';

// Upload Logo
if (!empty($_FILES['logo']['name'])) {
    $upload = uploadFile($_FILES['logo'], 'hero');
    if ($upload['success']) {
        if ($logo) deleteFile($logo);
        $logo = $upload['filename'];
    } else {
        setFlash('error', $upload['message']);
        header('Location: ../pages/hero.php');
        exit;
    }
}

// Upload Background
if (!empty($_FILES['background_image']['name'])) {
    $upload = uploadFile($_FILES['background_image'], 'hero');
    if ($upload['success']) {
        if ($bg) deleteFile($bg);
        $bg = $upload['filename'];
    } else {
        setFlash('error', $upload['message']);
        header('Location: ../pages/hero.php');
        exit;
    }
}

if ($current) {
    $stmt = $conn->prepare(
        "UPDATE hero SET company_name=?, tagline=?, logo=?, background_image=? WHERE id=?"
    );
    $stmt->bind_param('ssssi', $company_name, $tagline, $logo, $bg, $current['id']);
} else {
    $stmt = $conn->prepare(
        "INSERT INTO hero (company_name, tagline, logo, background_image) VALUES (?,?,?,?)"
    );
    $stmt->bind_param('ssss', $company_name, $tagline, $logo, $bg);
}

if ($stmt->execute()) {
    setFlash('success', 'Hero & Identitas berhasil disimpan!');
} else {
    setFlash('error', 'Gagal menyimpan data!');
}

$conn->close();
header('Location: ../pages/hero.php');
exit;