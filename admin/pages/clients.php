<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Our Clients';
$conn      = getConnection();
$clients   = $conn->query("SELECT * FROM clients ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-handshake"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Kelola daftar klien perusahaan</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal"
        data-bs-target="#addClientModal">
        <i class="fas fa-plus"></i>
        <span>Tambah Client</span>
    </button>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list"></i> Daftar Client</span>
        <span class="badge bg-primary rounded-pill"><?= count($clients) ?></span>
    </div>
    <div class="card-body">
        <?php if (empty($clients)): ?>
        <div class="empty-state">
            <i class="fas fa-handshake"></i>
            <h6>Belum ada client</h6>
            <p>Tambahkan client perusahaan Anda</p>
        </div>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($clients as $client): ?>
            <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                <div class="card text-center p-3 h-100" style="border:1px solid var(--border);box-shadow:none">
                    <!-- Logo -->
                    <div style="height:70px;display:flex;align-items:center;
                                        justify-content:center;margin-bottom:10px">
                        <?php if (!empty($client['logo'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= $client['logo'] ?>"
                            alt="<?= htmlspecialchars($client['name']) ?>"
                            style="max-height:60px;max-width:100%;object-fit:contain">
                        <?php else: ?>
                        <div style="width:60px;height:60px;background:var(--light);
                                                border-radius:10px;display:flex;align-items:center;
                                                justify-content:center">
                            <i class="fas fa-building" style="color:#c5d0e0;font-size:1.4rem"></i>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Name -->
                    <p class="fw-semibold mb-2" style="font-size:.8rem;line-height:1.3;
                                      overflow:hidden;display:-webkit-box;
                                      -webkit-line-clamp:2;-webkit-box-orient:vertical">
                        <?= htmlspecialchars($client['name']) ?>
                    </p>

                    <!-- Delete -->
                    <form method="POST" action="../process/clients-process.php"
                        onsubmit="return confirm('Hapus client <?= htmlspecialchars(addslashes($client['name'])) ?>?')">
                        <input type="hidden" name="action" value="delete_client">
                        <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
                        <input type="hidden" name="logo" value="<?= $client['logo'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100" style="font-size:.75rem">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Client -->
<div class="modal fade" id="addClientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../process/clients-process.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_client">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Client <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                            placeholder="Nama perusahaan client">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Logo Client</label>
                        <div class="img-upload-area" style="height:160px"
                            onclick="document.getElementById('clientLogo').click()">
                            <img id="clientLogoPreview" src="" alt=""
                                style="display:none;height:160px;object-fit:contain">
                            <div class="img-upload-placeholder" id="clientLogoPlaceholder">
                                <i class="fas fa-image"></i>
                                <span>Klik untuk upload logo</span>
                                <span style="color:#c5d0e0;font-size:.72rem">PNG, JPG • Max 5MB</span>
                            </div>
                            <div class="img-upload-overlay">
                                <i class="fas fa-camera"></i> Upload Logo
                            </div>
                        </div>
                        <input type="file" id="clientLogo" name="logo" accept="image/*" class="d-none">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extraJS = <<<JS
<script>
document.getElementById('clientLogo').addEventListener('change', function() {
    if (this.files?.[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview     = document.getElementById('clientLogoPreview');
            const placeholder = document.getElementById('clientLogoPlaceholder');
            preview.src       = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>
JS;
include __DIR__ . '/../includes/footer.php';
?>