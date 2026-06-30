<!-- partials/modal-umkm.blade.php -->
<div class="modal fade" id="modalperangkat" tabindex="-1" aria-labelledby="modalperangkatLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white" style="text-align: center;">
                <h5 class="modal-title" id="modalperangkatLabel" style="justify-content: center;">Profil perangkat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- Foto Profil -->
                    <div class="text-center mb-3">
                        <img src="{{ asset('assetss/images/faces/1.jpg') }}" alt="Foto Profil" 
                            id="preview-image" 
                            class="rounded-circle shadow" 
                            style="width: 120px; height: 120px; object-fit: cover;">
                    </div>

                    <!-- Data Profil -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Nama</label>
                        <p>Bapak Kepala Desa</p>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Jabatan</label>
                        <p>Kepala Desa</p>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-bold">Nomor HP</label>
                        <p>085880046916</p>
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