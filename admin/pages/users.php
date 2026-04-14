<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Management Users';
$conn      = getConnection();
$users     = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$total    = count($users);
$aktif    = count(array_filter($users, fn($u) => $u['status'] === 'aktif'));
$nonaktif = $total - $aktif;

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-users"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Kelola akun admin sistem</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal"
        data-bs-target="#addUserModal">
        <i class="fas fa-user-plus"></i>
        <span>Tambah User</span>
    </button>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;color:#1e3a8a">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div class="stat-label">Total User</div>
                <div class="stat-value" style="color:#1e3a8a"><?= $total ?></div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;color:#166534">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <div class="stat-label">Aktif</div>
                <div class="stat-value" style="color:#166534"><?= $aktif ?></div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef2f2;color:#991b1b">
                <i class="fas fa-user-times"></i>
            </div>
            <div>
                <div class="stat-label">Tidak Aktif</div>
                <div class="stat-value" style="color:#991b1b"><?= $nonaktif ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list"></i> Daftar User Admin</span>
        <span class="badge bg-primary rounded-pill"><?= $total ?></span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <h6>Belum ada user</h6>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;flex-shrink:0;
                                                    border-radius:8px;display:flex;
                                                    align-items:center;justify-content:center;
                                                    font-weight:700;font-size:.8rem;color:#fff;
                                                    background:<?= $u['status'] === 'aktif'
                                                                    ? 'linear-gradient(135deg,#0a2342,#1a4a7a)'
                                                                    : '#9ca3af' ?>">
                                    <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.85rem;color:var(--primary)">
                                        <?= htmlspecialchars($u['name']) ?>
                                        <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                        <span class="badge bg-primary ms-1" style="font-size:.65rem">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.83rem;color:var(--gray)">
                            <?= htmlspecialchars($u['email']) ?>
                        </td>
                        <td>
                            <?php if ($u['status'] === 'aktif'): ?>
                            <span class="badge bg-success px-3">
                                <i class="fas fa-circle me-1" style="font-size:.5rem"></i>Aktif
                            </span>
                            <?php else: ?>
                            <span class="badge bg-secondary px-3">
                                <i class="fas fa-circle me-1" style="font-size:.5rem"></i>Tidak Aktif
                            </span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.8rem;color:var(--gray);white-space:nowrap">
                            <?= date('d M Y', strtotime($u['created_at'])) ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <!-- Edit -->
                                <button class="btn btn-sm btn-outline-warning" onclick="openEditUser(<?= htmlspecialchars(json_encode([
                                                                        'id'     => $u['id'],
                                                                        'name'   => $u['name'],
                                                                        'email'  => $u['email'],
                                                                        'status' => $u['status'],
                                                                    ])) ?>)" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <!-- Toggle Status -->
                                <form method="POST" action="../process/users-process.php">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="current_status" value="<?= $u['status'] ?>">
                                    <button type="submit"
                                        class="btn btn-sm <?= $u['status'] === 'aktif' ? 'btn-outline-secondary' : 'btn-outline-success' ?>"
                                        title="<?= $u['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>"
                                        onclick="return confirm('<?= $u['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?> user ini?')">
                                        <i class="fas fa-<?= $u['status'] === 'aktif' ? 'ban' : 'check' ?>"></i>
                                    </button>
                                </form>
                                <!-- Hapus -->
                                <form method="POST" action="../process/users-process.php"
                                    onsubmit="return confirm('Hapus user ini?')">
                                    <input type="hidden" name="action" value="delete_user">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary" disabled title="Akun sendiri">
                                    <i class="fas fa-lock"></i>
                                </button>
                                <?php endif; ?>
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

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../process/users-process.php">
                <input type="hidden" name="action" value="add_user">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required placeholder="email@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="addPassInput" class="form-control" required
                                minlength="6" placeholder="Min. 6 karakter">
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePassField('addPassInput','addPassIcon')">
                                <i class="fas fa-eye" id="addPassIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="addStatusAktif"
                                    value="aktif" checked>
                                <label class="form-check-label text-success fw-semibold" for="addStatusAktif">
                                    <i class="fas fa-check-circle me-1"></i>Aktif
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="addStatusTidak"
                                    value="tidak">
                                <label class="form-check-label text-secondary fw-semibold" for="addStatusTidak">
                                    <i class="fas fa-ban me-1"></i>Tidak Aktif
                                </label>
                            </div>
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

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i>Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../process/users-process.php">
                <input type="hidden" name="action" value="edit_user">
                <input type="hidden" name="user_id" id="editUserId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editUserName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="editUserEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" name="password" id="editPassInput" class="form-control"
                                placeholder="Kosongkan jika tidak diubah">
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePassField('editPassInput','editPassIcon')">
                                <i class="fas fa-eye" id="editPassIcon"></i>
                            </button>
                        </div>
                        <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="editStatusAktif"
                                    value="aktif">
                                <label class="form-check-label text-success fw-semibold" for="editStatusAktif">
                                    <i class="fas fa-check-circle me-1"></i>Aktif
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="editStatusTidak"
                                    value="tidak">
                                <label class="form-check-label text-secondary fw-semibold" for="editStatusTidak">
                                    <i class="fas fa-ban me-1"></i>Tidak Aktif
                                </label>
                            </div>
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
$extraJS = <<<JS
<script>
function openEditUser(u) {
    document.getElementById('editUserId').value    = u.id;
    document.getElementById('editUserName').value  = u.name;
    document.getElementById('editUserEmail').value = u.email;
    document.getElementById('editPassInput').value = '';
    document.getElementById('editStatusAktif').checked = u.status === 'aktif';
    document.getElementById('editStatusTidak').checked = u.status !== 'aktif';
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}
</script>
JS;
include __DIR__ . '/../includes/footer.php';
?>