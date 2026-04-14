<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Contact Us';
$conn      = getConnection();
$contact   = $conn->query("SELECT * FROM contact LIMIT 1")->fetch_assoc();
$conn->close();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-map-marker-alt"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Kelola informasi kontak perusahaan</p>
    </div>
</div>

<form method="POST" action="../process/contact-process.php">
    <div class="row g-4">

        <!-- Info Kontak -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="fas fa-address-card"></i> Informasi Kontak
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i>Alamat
                        </label>
                        <textarea name="address" class="form-control" rows="3"
                            placeholder="Jl. Nama Jalan No. XX, Kota, Provinsi"><?= htmlspecialchars($contact['address'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-phone text-success me-1"></i>Nomor Telepon
                        </label>
                        <input type="text" name="phone" class="form-control"
                            value="<?= htmlspecialchars($contact['phone'] ?? '') ?>"
                            placeholder="021-00000000 / 08xxxxxxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-envelope text-primary me-1"></i>Email
                        </label>
                        <input type="email" name="email" class="form-control"
                            value="<?= htmlspecialchars($contact['email'] ?? '') ?>" placeholder="info@company.com">
                    </div>
                </div>
            </div>
        </div>

        <!-- Maps Embed -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="fas fa-map"></i> Embed Google Maps
                </div>
                <div class="card-body d-flex flex-column">
                    <label class="form-label">Kode Embed</label>
                    <textarea name="maps_embed" class="form-control font-monospace flex-grow-1"
                        style="min-height:120px;font-size:.78rem"
                        placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>'><?= htmlspecialchars($contact['maps_embed'] ?? '') ?></textarea>
                    <div class="form-text mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Google Maps → Share → Embed a map → Copy HTML
                    </div>

                    <?php if (!empty($contact['maps_embed'])): ?>
                    <div class="mt-3 rounded overflow-hidden border" style="height:180px">
                        <?= $contact['maps_embed'] ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-5">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </div>

    </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>