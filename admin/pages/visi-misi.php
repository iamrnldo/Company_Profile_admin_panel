<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Visi & Misi';
$conn      = getConnection();
$visi      = $conn->query("SELECT * FROM visi LIMIT 1")->fetch_assoc();
$misi_list = $conn->query("SELECT * FROM misi ORDER BY sort_order ASC")->fetch_all(MYSQLI_ASSOC);
$conn->close();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-bullseye"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Kelola visi dan misi perusahaan</p>
    </div>
</div>

<div class="row g-4">

    <!-- Visi -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-eye text-primary"></i> Visi Perusahaan
            </div>
            <div class="card-body">
                <form method="POST" action="../process/visi-misi-process.php">
                    <input type="hidden" name="action" value="update_visi">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-10">
                            <label class="form-label">Visi</label>
                            <textarea name="visi" class="form-control" rows="3"
                                placeholder="Tuliskan visi perusahaan..."><?= htmlspecialchars($visi['content'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1"></i> Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tambah Misi -->
    <div class="col-md-5 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-plus-circle text-success"></i> Tambah Misi
            </div>
            <div class="card-body">
                <form method="POST" action="../process/visi-misi-process.php">
                    <input type="hidden" name="action" value="add_misi">
                    <label class="form-label">Misi Baru</label>
                    <textarea name="misi_content" class="form-control mb-3" rows="5"
                        placeholder="Tuliskan misi..."></textarea>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-plus me-2"></i>Tambah Misi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Misi -->
    <div class="col-md-7 col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list"></i> Daftar Misi</span>
                <span class="badge bg-primary rounded-pill"><?= count($misi_list) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($misi_list)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h6>Belum ada misi</h6>
                    <p>Tambahkan misi perusahaan</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($misi_list as $i => $m): ?>
                    <div class="list-group-item p-3">
                        <div class="d-flex align-items-start gap-3">
                            <div style="width:28px;height:28px;background:linear-gradient(135deg,#0a2342,#1a4a7a);
                                                color:#fff;border-radius:7px;display:flex;align-items:center;
                                                justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0">
                                <?= $i + 1 ?>
                            </div>
                            <div class="flex-grow-1">
                                <div id="misi-text-<?= $m['id'] ?>" style="font-size:.88rem;line-height:1.6">
                                    <?= htmlspecialchars($m['content']) ?>
                                </div>
                                <textarea id="misi-edit-<?= $m['id'] ?>"
                                    class="form-control form-control-sm mt-2 d-none"
                                    rows="3"><?= htmlspecialchars($m['content']) ?></textarea>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button class="btn btn-sm btn-outline-warning" onclick="toggleEditMisi(<?= $m['id'] ?>)"
                                    id="edit-btn-<?= $m['id'] ?>" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="btn btn-sm btn-success d-none" onclick="saveMisi(<?= $m['id'] ?>)"
                                    id="save-btn-<?= $m['id'] ?>" title="Simpan">
                                    <i class="fas fa-check"></i>
                                </button>
                                <form method="POST" action="../process/visi-misi-process.php"
                                    onsubmit="return confirm('Hapus misi ini?')">
                                    <input type="hidden" name="action" value="delete_misi">
                                    <input type="hidden" name="misi_id" value="<?= $m['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$extraJS = <<<JS
<script>
function toggleEditMisi(id) {
    ['misi-text-','misi-edit-','edit-btn-','save-btn-'].forEach((prefix, i) => {
        document.getElementById(prefix + id).classList.toggle('d-none');
    });
}
function saveMisi(id) {
    const content = document.getElementById('misi-edit-' + id).value;
    const form    = document.createElement('form');
    form.method   = 'POST';
    form.action   = '../process/visi-misi-process.php';
    [{action:'edit_misi'},{misi_id:id},{misi_content:content}].forEach(obj => {
        Object.entries(obj).forEach(([k,v]) => {
            const i = document.createElement('input');
            i.type = 'hidden'; i.name = k; i.value = v;
            form.appendChild(i);
        });
    });
    document.body.appendChild(form);
    form.submit();
}
</script>
JS;
include __DIR__ . '/../includes/footer.php';
?>