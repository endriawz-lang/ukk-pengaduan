<?php
/**
 * Photo modal helper.
 * Renders a Bootstrap modal for displaying a photo in a lightbox-style popup.
 */

/**
 * Render a photo modal.
 *
 * @param string $modal_id   Unique modal ID (e.g. "fotoModal123")
 * @param string $foto_path  Relative path to the image (e.g. "../uploads/photo.jpg")
 * @param string $header_bg  Bootstrap background class for the header (default: 'bg-info')
 * @param string $title      Modal title text
 */
function render_photo_modal($modal_id, $foto_path, $header_bg = 'bg-info', $title = 'Foto Pendukung') {
?>
<div class="modal fade" id="<?= htmlspecialchars($modal_id) ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header <?= htmlspecialchars($header_bg) ?> text-white">
                <h5 class="modal-title"><i class="bi bi-image-fill"></i> <?= htmlspecialchars($title) ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?= htmlspecialchars($foto_path) ?>" class="img-fluid rounded" style="max-height: 500px;">
                <div class="mt-3">
                    <a href="<?= htmlspecialchars($foto_path) ?>" class="btn btn-primary" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php
}
?>
