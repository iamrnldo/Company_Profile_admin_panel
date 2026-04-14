<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Dashboard';
$conn      = getConnection();

$stats = [
    'projects' => $conn->query("SELECT COUNT(*) c FROM projects")->fetch_assoc()['c'],
    'done'     => $conn->query("SELECT COUNT(*) c FROM projects WHERE status='selesai'")->fetch_assoc()['c'],
    'ongoing'  => $conn->query("SELECT COUNT(*) c FROM projects WHERE status='on_progress'")->fetch_assoc()['c'],
    'clients'  => $conn->query("SELECT COUNT(*) c FROM clients")->fetch_assoc()['c'],
    'products' => $conn->query("SELECT COUNT(*) c FROM product_categories")->fetch_assoc()['c'],
    'users'    => $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'],
];

$recentProjects = $conn->query(
    "SELECT * FROM projects ORDER BY created_at DESC LIMIT 6"
)->fetch_all(MYSQLI_ASSOC);

$conn->close();
include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-chart-line"></i>
            Dashboard
        </h1>
        <p class="page-subtitle">
            Selamat datang, <?= htmlspecialchars($_SESSION['user_name']) ?>!
        </p>
    </div>
    <a href="<?= BASE_URL ?>/portal/index.php" target="_blank" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="fas fa-external-link-alt"></i>
        <span>Lihat Portal</span>
    </a>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['fa-project-diagram', 'primary',   '#1e3a8a', 'Total Proyek',     $stats['projects']],
        ['fa-check-circle',    'success',   '#166534', 'Proyek Selesai',   $stats['done']],
        ['fa-clock',           'warning',   '#92400e', 'On Progress',      $stats['ongoing']],
        ['fa-handshake',       'info',      '#1e40af', 'Total Client',     $stats['clients']],
        ['fa-briefcase',       'secondary', '#374151', 'Kategori Bisnis',  $stats['products']],
        ['fa-users',           'dark',      '#111827', 'Total User',       $stats['users']],
    ];
    $bgColors = [
        'primary'  => '#eff6ff',
        'success'  => '#f0fdf4',
        'warning'  => '#fffbeb',
        'info'     => '#eff6ff',
        'secondary' => '#f9fafb',
        'dark'     => '#f3f4f6',
    ];
    foreach ($cards as $c): ?>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?= $bgColors[$c[1]] ?>;color:<?= $c[2] ?>">
                <i class="fas <?= $c[0] ?>"></i>
            </div>
            <div>
                <div class="stat-label"><?= $c[3] ?></div>
                <div class="stat-value" style="color:<?= $c[2] ?>"><?= $c[4] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Recent Projects -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>
            <i class="fas fa-clock me-2"></i>Proyek Terbaru
        </span>
        <a href="<?= BASE_URL ?>/admin/pages/riwayat-pekerjaan.php"
            class="btn btn-sm btn-primary d-flex align-items-center gap-1">
            Semua Proyek <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentProjects)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h6>Belum ada proyek</h6>
            <p>Tambahkan proyek pertama Anda</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Proyek</th>
                        <th>Client</th>
                        <th>Tahun</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentProjects as $p): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?php if (!empty($p['image'])): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= $p['image'] ?>" style="width:36px;height:36px;object-fit:cover;
                                                        border-radius:7px;flex-shrink:0" alt="">
                                <?php else: ?>
                                <div style="width:36px;height:36px;background:var(--light);
                                                        border-radius:7px;display:flex;align-items:center;
                                                        justify-content:center;flex-shrink:0">
                                    <i class="fas fa-hard-hat" style="color:#c5d0e0"></i>
                                </div>
                                <?php endif; ?>
                                <span style="font-weight:600;color:var(--primary)">
                                    <?= htmlspecialchars($p['project_name']) ?>
                                </span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($p['client'] ?? '-') ?></td>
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
                                <i class="fas fa-clock me-1"></i>On Progress
                            </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Access -->
<div class="row g-3">
    <?php
    $quickLinks = [
        ['hero.php',              'fa-home',           'Hero & Identitas',    'Kelola tampilan utama',   'primary'],
        ['kata-pengantar.php',    'fa-quote-left',     'Kata Pengantar',      'Edit deskripsi perusahaan', 'info'],
        ['visi-misi.php',         'fa-bullseye',       'Visi & Misi',         'Update visi dan misi',    'success'],
        ['product-business.php',  'fa-briefcase',      'Product Business',    'Kelola kategori produk',  'warning'],
        ['clients.php',           'fa-handshake',      'Our Clients',         'Tambah dan hapus klien',  'secondary'],
        ['riwayat-pekerjaan.php', 'fa-project-diagram', 'Riwayat Pekerjaan',   'Kelola portofolio proyek', 'danger'],
    ];
    foreach ($quickLinks as $ql): ?>
    <div class="col-sm-6 col-lg-4">
        <a href="<?= BASE_URL ?>/admin/pages/<?= $ql[0] ?>" class="card d-flex flex-row align-items-center gap-3 p-3
                      text-decoration-none! h-100" style="transition:var(--transition)"
            onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='var(--shadow)'"
            onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="width:44px;height:44px;border-radius:10px;flex-shrink:0;
                            display:flex;align-items:center;justify-content:center;font-size:1.1rem"
                class="bg-<?= $ql[4] ?> bg-opacity-10 text-<?= $ql[4] ?>">
                <i class="fas <?= $ql[1] ?>"></i>
            </div>
            <div>
                <div style="font-weight:700;color:var(--primary);font-size:.88rem">
                    <?= $ql[2] ?>
                </div>
                <div style="font-size:.75rem;color:var(--gray)"><?= $ql[3] ?></div>
            </div>
            <i class="fas fa-chevron-right ms-auto" style="color:#c5d0e0;font-size:.75rem"></i>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>