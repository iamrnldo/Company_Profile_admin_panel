<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Kata Pengantar';
$conn      = getConnection();
$data      = $conn->query("SELECT * FROM kata_pengantar LIMIT 1")->fetch_assoc();
$conn->close();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="fas fa-quote-left"></i> <?= $pageTitle ?>
        </h1>
        <p class="page-subtitle">Edit deskripsi dan quote perusahaan</p>
    </div>
</div>

<form method="POST" action="../process/kata-pengantar-process.php" enctype="multipart/form-data">
    <div class="row g-4">

        <!-- Kiri: Editor & Quote -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-align-left"></i> Deskripsi Perusahaan
                </div>
                <div class="card-body">
                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <div id="quillEditor" style="min-height:200px">
                        <?= $data['description'] ?? '' ?>
                    </div>
                    <input type="hidden" name="description" id="descriptionInput">
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-quote-right"></i> Quote
                </div>
                <div class="card-body">
                    <label class="form-label">Quote Inspiratif</label>
                    <textarea name="quote" class="form-control" rows="4"
                        placeholder="Masukkan quote inspiratif perusahaan..."><?= htmlspecialchars($data['quote'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- Kanan: Gambar & Simpan -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-image"></i> Gambar Pendukung
                </div>
                <div class="card-body">
                    <div class="img-upload-area <?= !empty($data['image']) ? 'has-img' : '' ?>" style="height:200px"
                        onclick="document.getElementById('imgInput').click()">
                        <?php if (!empty($data['image'])): ?>
                        <img id="imgPreview" src="<?= BASE_URL ?>/uploads/<?= $data['image'] ?>" alt="Gambar"
                            style="height:200px;object-fit:cover">
                        <?php else: ?>
                        <img id="imgPreview" src="" alt="" style="display:none">
                        <div class="img-upload-placeholder">
                            <i class="fas fa-image"></i>
                            <span>Klik untuk upload gambar</span>
                            <span style="color:#c5d0e0;font-size:.72rem">PNG, JPG • Max 5MB</span>
                        </div>
                        <?php endif; ?>
                        <div class="img-upload-overlay">
                            <i class="fas fa-camera"></i> Ganti Gambar
                        </div>
                    </div>
                    <input type="file" id="imgInput" name="image" accept="image/*" class="d-none img-upload-input"
                        data-preview="imgPreview">
                    <div class="form-text text-center mt-2">Rekomendasi: 600×400px</div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>

<?php
$extraJS = <<<JS
<script>
var quill = new Quill('#quillEditor', {
    theme: 'snow',
    modules: {
        toolbar: [
            ['bold','italic','underline'],
            [{'list':'ordered'},{'list':'bullet'}],
            [{'header':[1,2,3,false]}],
            ['link'],['clean']
        ]
    }
});

document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('descriptionInput').value = quill.root.innerHTML;
});
</script>
JS;
include __DIR__ . '/../includes/footer.php';
?>