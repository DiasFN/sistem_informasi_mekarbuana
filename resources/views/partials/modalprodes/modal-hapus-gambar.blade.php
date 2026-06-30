<!-- Modal Hapus Gambar -->
<div class="modal fade" id="hapusgambarmodal" tabindex="-1" aria-labelledby="hapusgambarmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
        <div class="modal-header bg-danger text-white">
            <h5 class="modal-title mx-auto" id="hapusgambarmodalLabel">Hapus Foto Profil</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
            <!-- Foto Profil Preview -->
            <div class="text-center mb-3">
                <img src="{{ asset('assetss/images/faces/1.jpg') }}" alt="Foto Profil" 
                    id="preview-image-hapus" 
                    class="rounded-circle shadow" 
                    style="width: 120px; height: 120px; object-fit: cover;">
                <div class="mt-2">
                </div>
            </div>

            <!-- Konfirmasi Hapus -->
            <div class="alert alert-warning text-center">
                <strong>Apakah kamu yakin ingin menghapus foto profil?</strong><br>
                Jika dihapus, foto akan diganti ke default.
            </div>
            </div>

            <div class="modal-footer">
            <button type="button" class="btn btn-danger">Hapus Foto</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
        </div>
    </div>
</div>

<!-- Script untuk preview gambar -->
<script>
function previewImageHapus(event) {
    const image = document.getElementById('preview-image-hapus');
    image.src = URL.createObjectURL(event.target.files[0]);
}
</script>
