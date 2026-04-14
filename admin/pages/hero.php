<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Hero & Identitas';
$conn      = getConnection();
$hero      = $conn->query("SELECT * FROM hero LIMIT 1")->fetch_assoc();
$conn->close();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-home"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Kelola tampilan utama website</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-edit"></i> Edit Hero & Identitas
    </div>
    <div class="card-body">
        <form method="POST" action="../process/hero-process.php" enctype="multipart/form-data">
            <div class="row g-4">

                <!-- Logo -->
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label">Logo Perusahaan</label>
                    <div class="img-upload-area <?= !empty($hero['logo']) ? 'has-img' : '' ?>"
                        onclick="document.getElementById('logoInput').click()">
                        <?php if (!empty($hero['logo'])): ?>
                        <img id="logoPreview" src="<?= BASE_URL ?>/uploads/<?= $hero['logo'] ?>" alt="Logo">
                        <?php else: ?>
                        <img id="logoPreview" src="" alt="" style="display:none">
                        <div class="img-upload-placeholder">
                            <i class="fas fa-building"></i>
                            <span>Klik untuk upload logo</span>
                            <span style="color:#c5d0e0;font-size:.72rem">PNG, JPG • Max 5MB</span>
                        </div>
                        <?php endif; ?>
                        <div class="img-upload-overlay">
                            <i class="fas fa-camera"></i> Ganti Logo
                        </div>
                    </div>
                    <input type="file" id="logoInput" name="logo" accept="image/*" class="d-none img-upload-input"
                        data-preview="logoPreview">
                    <div class="form-text text-center mt-2">Rekomendasi: 200×200px</div>
                </div>

                <!-- Background -->
                <div class="col-sm-6 col-lg-5">
                    <label class="form-label">Background Hero</label>
                    <div class="img-upload-area <?= !empty($hero['background_image']) ? 'has-img' : '' ?>"
                        style="height:150px" onclick="document.getElementById('bgInput').click()">
                        <?php if (!empty($hero['background_image'])): ?>
                        <img id="bgPreview" src="<?= BASE_URL ?>/uploads/<?= $hero['background_image'] ?>"
                            alt="Background" style="height:150px;object-fit:cover">
                        <?php else: ?>
                        <img id="bgPreview" src="" alt="" style="display:none">
                        <div class="img-upload-placeholder">
                            <i class="fas fa-image"></i>
                            <span>Klik untuk upload background</span>
                            <span style="color:#c5d0e0;font-size:.72rem">Rekomendasi: 1920×1080px</span>
                        </div>
                        <?php endif; ?>
                        <div class="img-upload-overlay">
                            <i class="fas fa-camera"></i> Ganti Background
                        </div>
                    </div>
                    <input type="file" id="bgInput" name="background_image" accept="image/*"
                        class="d-none img-upload-input" data-preview="bgPreview">
                </div>

                <!-- Fields -->
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control"
                            value="<?= htmlspecialchars($hero['company_name'] ?? '') ?>"
                            placeholder="PT. Nama Perusahaan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tagline</label>
                        <input type="text" name="tagline" class="form-control"
                            value="<?= htmlspecialchars($hero['tagline'] ?? '') ?>"
                            placeholder="Tagline perusahaan Anda">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>