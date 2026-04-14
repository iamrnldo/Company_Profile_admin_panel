<?php // admin/includes/footer.php 
?>
</div><!-- end content-wrapper -->
</main><!-- end main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
/* ── SIDEBAR TOGGLE ── */
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const topbarToggle = document.getElementById('topbarToggle');
const sidebarClose = document.getElementById('sidebarClose');

function openSidebar() {
    sidebar.classList.add('open');
    sidebarOverlay.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeSidebar() {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('show');
    document.body.style.overflow = '';
}

topbarToggle?.addEventListener('click', openSidebar);
sidebarClose?.addEventListener('click', closeSidebar);
sidebarOverlay?.addEventListener('click', closeSidebar);

// Close on resize to desktop
window.addEventListener('resize', () => {
    if (window.innerWidth > 991) closeSidebar();
});

/* ── IMAGE PREVIEW ── */
document.querySelectorAll('.img-upload-input').forEach(input => {
    input.addEventListener('change', function() {
        const previewId = this.dataset.preview;
        const preview = document.getElementById(previewId);
        if (preview && this.files?. [0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                // Mark parent as has-img
                const area = preview.closest('.img-upload-area');
                if (area) area.classList.add('has-img');
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});

/* ── AUTO DISMISS ALERT ── */
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        bootstrap.Alert.getOrCreateInstance(alert)?.close();
    });
}, 4000);

/* ── TOGGLE PASSWORD ── */
function togglePassField(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
<?= $extraJS ?? '' ?>
</body>

</html>