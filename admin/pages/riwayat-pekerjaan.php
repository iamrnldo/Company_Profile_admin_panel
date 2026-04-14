<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Riwayat Pekerjaan';
$conn      = getConnection();
$projects  = $conn->query(
    "SELECT * FROM projects ORDER BY year DESC, created_at DESC"
)->fetch_all(MYSQLI_ASSOC);
$conn->close();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-project-diagram"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Kelola portofolio proyek perusahaan</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal"
        data-bs-target="#addProjectModal">
        <i class="fas fa-plus"></i>
        <span>Tambah Proyek</span>
    </button>
</div>

<!-- Stats Row -->
<?php
$done    = count(array_filter($projects, fn($p) => $p['status'] === 'selesai'));
$ongoing = count($projects) - $done;
?>
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;color:#1e3a8a">
                <i class="fas fa-project-diagram"></i>
            </div>
            <div>
                <div class="stat-label">Total</div>
                <div class="stat-value" style="color:#1e3a8a"><?= count($projects) ?></div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;color:#166534">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div class="stat-label">Selesai</div>
                <div class="stat-value" style="color:#166534"><?= $done ?></div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fffbeb;color:#92400e">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <div class="stat-label">Progress</div>
                <div class="stat-value" style="color:#92400e"><?= $ongoing ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list"></i> Daftar Proyek</span>
        <span class="badge bg-primary rounded-pill"><?= count($projects) ?></span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($projects)): ?>
        <div class="empty-state">
            <i class="fas fa-project-diagram"></i>
            <h6>Belum ada proyek</h6>
            <p>Tambahkan proyek pertama Anda</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Proyek</th>
                        <th>Client</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['image'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= $p['image'] ?>" style="width:52px;height:40px;object-fit:cover;
                                                    border-radius:7px" alt="">
                            <?php else: ?>
                            <div style="width:52px;height:40px;background:var(--light);
                                                    border-radius:7px;display:flex;align-items:center;
                                                    justify-content:center">
                                <i class="fas fa-hard-hat" style="color:#c5d0e0"></i>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-weight:600;color:var(--primary);font-size:.85rem">
                                <?= htmlspecialchars($p['project_name']) ?>
                            </div>
                            <?php if (!empty($p['description'])): ?>
                            <div style="font-size:.75rem;color:var(--gray);margin-top:2px">
                                <?= htmlspecialchars(mb_strimwidth($p['description'], 0, 55, '...')) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.85rem"><?= htmlspecialchars($p['client'] ?? '-') ?></td>
                        <td>
                            <span class="badge bg-secondary"><?= $p['year'] ?></span>
                        </td>
                        <td>
                            <?php if ($p['status'] === 'selesai'): ?>
                            <span class="badge bg-success">
                                <i class="fas fa-check me-1"></i>Selesai
                            </span>
                            <?php else: ?>
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>Progress
                            </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-outline-warning"
                                    onclick="openEditProject(<?= htmlspecialchars(json_encode($p)) ?>)" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" action="../process/project-process.php"
                                    onsubmit="return confirm('Hapus proyek ini?')">
                                    <input type="hidden" name="action" value="delete_project">
                                    <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
                                    <input type="hidden" name="image" value="<?= $p['image'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addProjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Proyek</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../process/project-process.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_project">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-sm-8">
                            <label class="form-label">Nama Proyek <span class="text-danger">*</span></label>
                            <input type="text" name="project_name" class="form-control" required
                                placeholder="Nama proyek">
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Tahun <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control" value="<?= date('Y') ?>" min="2000"
                                max="<?= date('Y') + 5 ?>" required>
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label">Client</label>
                            <input type="text" name="client" class="form-control" placeholder="Nama client">
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="selesai">✅ Selesai</option>
                                <option value="on_progress">🕐 On Progress</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Deskripsi proyek..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Gambar Proyek</label>
                            <div class="img-upload-area" style="height:160px"
                                onclick="document.getElementById('addProjectImg').click()">
                                <img id="addImgPreview" src="" alt=""
                                    style="display:none;height:160px;object-fit:cover">
                                <div class="img-upload-placeholder" id="addImgPlaceholder">
                                    <i class="fas fa-image"></i>
                                    <span>Klik untuk upload gambar proyek</span>
                                </div>
                                <div class="img-upload-overlay">
                                    <i class="fas fa-camera"></i> Upload Gambar
                                </div>
                            </div>
                            <input type="file" id="addProjectImg" name="image" accept="image/*" class="d-none">
                        </div>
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

<!-- Modal Edit -->
<div class="modal fade" id="editProjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Proyek</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../process/project-process.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit_project">
                <input type="hidden" name="project_id" id="editProjId">
                <input type="hidden" name="old_image" id="editOldImg">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-sm-8">
                            <label class="form-label">Nama Proyek <span class="text-danger">*</span></label>
                            <input type="text" name="project_name" id="editProjName" class="form-control" required>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="year" id="editProjYear" class="form-control" min="2000"
                                max="<?= date('Y') + 5 ?>">
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label">Client</label>
                            <input type="text" name="client" id="editProjClient" class="form-control">
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Status</label>
                            <select name="status" id="editProjStatus" class="form-select">
                                <option value="selesai">✅ Selesai</option>
                                <option value="on_progress">🕐 On Progress</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" id="editProjDesc" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Ganti Gambar <small class="text-muted">(opsional)</small></label>
                            <div id="editCurrentImg" class="mb-2"></div>
                            <div class="img-upload-area" style="height:140px"
                                onclick="document.getElementById('editProjectImg').click()">
                                <img id="editImgPreview" src="" alt=""
                                    style="display:none;height:140px;object-fit:cover">
                                <div class="img-upload-placeholder" id="editImgPlaceholder">
                                    <i class="fas fa-image"></i>
                                    <span>Klik untuk ganti gambar</span>
                                </div>
                                <div class="img-upload-overlay">
                                    <i class="fas fa-camera"></i> Ganti Gambar
                                </div>
                            </div>
                            <input type="file" id="editProjectImg" name="image" accept="image/*" class="d-none">
                        </div>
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
$baseUrl = BASE_URL;
$extraJS = <<<JS
<script>
// Add project image preview
document.getElementById('addProjectImg').addEventListener('change', function() {
    if (this.files?.[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const prev = document.getElementById('addImgPreview');
            const ph   = document.getElementById('addImgPlaceholder');
            prev.src   = e.target.result;
            prev.style.display = 'block';
            ph.style.display   = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Edit project image preview
document.getElementById('editProjectImg').addEventListener('change', function() {
    if (this.files?.[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const prev = document.getElementById('editImgPreview');
            const ph   = document.getElementById('editImgPlaceholder');
            prev.src   = e.target.result;
            prev.style.display = 'block';
            ph.style.display   = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Open edit modal
function openEditProject(p) {
    document.getElementById('editProjId').value     = p.id;
    document.getElementById('editProjName').value   = p.project_name;
    document.getElementById('editProjYear').value   = p.year;
    document.getElementById('editProjClient').value = p.client || '';
    document.getElementById('editProjStatus').value = p.status;
    document.getElementById('editProjDesc').value   = p.description || '';
    document.getElementById('editOldImg').value     = p.image || '';

    // Reset preview
    document.getElementById('editImgPreview').style.display = 'none';
    document.getElementById('editImgPlaceholder').style.display = '';

    // Show current image
    const curDiv = document.getElementById('editCurrentImg');
    curDiv.innerHTML = p.image
        ? '<img src="{$baseUrl}/uploads/' + p.image + '" class="img-thumbnail mb-1" style="max-height:80px" alt="Current">'
        : '';

    new bootstrap.Modal(document.getElementById('editProjectModal')).show();
}
</script>
JS;
include __DIR__ . '/../includes/footer.php';
?>