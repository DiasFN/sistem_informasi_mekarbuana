<!-- partials/modal-umkm.blade.php -->
<div class="modal fade" id="modalberita" tabindex="-1" aria-labelledby="modalberitaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white" style="text-align: center;">
                <h5 class="modal-title" id="modalberitaLabel" style="justify-content: center;">Berita Terkini</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- Foto Profil -->
                    <div class="text-center mb-3">
                        <img src="assets/img/kampungturis.jpeg" alt="Kue" style="max-width: 100%; height: auto; border-radius: 10px;">
                    </div>

                    <!-- Data Profil -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Judul Berita</label>
                        <p>Kenaikan Jabatan</p>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Deskripsi</label>
                        <p>Kepala Desa mekarbuana</p>
                    </div>
                    <hr>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script untuk preview foto -->
<script>
function previewImage(event) {
    const image = document.getElementById('preview-image');
    image.src = URL.createObjectURL(event.target.files[0]);
}
</script>