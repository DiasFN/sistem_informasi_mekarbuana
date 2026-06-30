<!-- Modal Edit -->
<div class="modal fade" id="editgambarmodal" tabindex="-1" aria-labelledby="editgambarmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Edit Gambar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body text-center">
            <img src="{{ asset('assetss/images/faces/1.jpg') }}"
                id="preview-image-edit"
                class="rounded-circle shadow mb-3"
                style="width: 120px; height: 120px; object-fit: cover;">
            <input type="file"
                class="form-control"
                accept="image/*"
                onchange="previewImageEdit(event)">
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="button" class="btn btn-primary">Simpan Perubahan</button>
        </div>
        </div>
    </div>
</div>

<script>
function previewImageEdit(event) {
    const image = document.getElementById('preview-image-edit');
    image.src = URL.createObjectURL(event.target.files[0]);
}
</script>
