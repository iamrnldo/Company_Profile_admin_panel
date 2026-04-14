<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle  = 'Product Business';
$conn       = getConnection();
$categories = $conn->query("SELECT * FROM product_categories ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
foreach ($categories as &$cat) {
    $id            = (int)$cat['id'];
    $cat['images'] = $conn->query("SELECT * FROM product_images WHERE category_id=$id")->fetch_all(MYSQLI_ASSOC);
}
unset($cat);
$conn->close();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-briefcase"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Kelola kategori dan gambar produk/layanan</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal"
        data-bs-target="#addCategoryModal">
        <i class="fas fa-plus"></i>
        <span>Tambah Kategori</span>
    </button>
</div>

<?php if (empty($categories)): ?>
<div class="card">
    <div class="card-body">
        <div class="empty-state">
            <i class="fas fa-briefcase"></i>
            <h6>Belum ada kategori bisnis</h6>
            <p>Klik tombol "Tambah Kategori" untuk memulai</p>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($categories as $cat): ?>
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="text-truncate me-2" style="max-width:160px" title="<?= htmlspecialchars($cat['name']) ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </span>
                <div class="d-flex gap-1 flex-shrink-0">
                    <button class="btn btn-sm btn-outline-warning" onclick="openEditCategory(<?= htmlspecialchars(json_encode([
                                                                'id'   => $cat['id'],
                                                                'name' => $cat['name'],
                                                                'desc' => $cat['description'],
                                                            ])) ?>)" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <form method="POST" action="../process/product-process.php"
                        onsubmit="return confirm('Hapus kategori ini beserta semua gambarnya?')">
                        <input type="hidden" name="action" value="delete_category">
                        <input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($cat['description'])): ?>
                <p class="text-muted" style="font-size:.83rem;margin-bottom:14px">
                    <?= htmlspecialchars($cat['description']) ?>
                </p>
                <?php endif; ?>

                <!-- Image Grid -->
                <?php if (!empty($cat['images'])): ?>
                <div class="product-img-grid mb-3">
                    <?php foreach ($cat['images'] as $img): ?>
                    <div class="product-img-item">
                        <img src="<?= BASE_URL ?>/uploads/<?= $img['image'] ?>" alt="">
                        <form method="POST" action="../process/product-process.php">
                            <input type="hidden" name="action" value="delete_image">
                            <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                            <input type="hidden" name="image_path" value="<?= $img['image'] ?>">
                            <button type="submit" class="del-btn" onclick="return confirm('Hapus gambar ini?')">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div style="height:80px;background:var(--light);border-radius:var(--radius-sm);
                                        display:flex;align-items:center;justify-content:center;
                                        color:#c5d0e0;margin-bottom:12px;font-size:.8rem">
                    <i class="fas fa-image me-2"></i>Belum ada gambar
                </div>
                <?php endif; ?>

                <!-- Upload -->
                <form method="POST" action="../process/product-process.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="upload_images">
                    <input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
                    <div class="input-group input-group-sm">
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-upload"></i>
                        </button>
                    </div>
                    <div class="form-text">Bisa pilih banyak gambar sekaligus</div>
                </form>
            </div>
            <div class="card-footer">
                <i class="fas fa-images me-1"></i><?= count($cat['images']) ?> gambar
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../process/product-process.php">
                <input type="hidden" name="action" value="add_category">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                            placeholder="Contoh: Konstruksi, IT Services...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"
                            placeholder="Deskripsi singkat kategori..."></textarea>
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

<!-- Modal Edit Kategori -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../process/product-process.php">
                <input type="hidden" name="action" value="edit_category">
                <input type="hidden" name="category_id" id="editCatId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editCatName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="editCatDesc" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extraJS = <<<JS
<script>
function openEditCategory(data) {
    document.getElementById('editCatId').value   = data.id;
    document.getElementById('editCatName').value = data.name;
    document.getElementById('editCatDesc').value = data.desc;
    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}
</script>
JS;
include __DIR__ . '/../includes/footer.php';
?>