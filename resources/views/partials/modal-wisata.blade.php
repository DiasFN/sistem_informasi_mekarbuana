<!-- partials/modal-umkm.blade.php -->
<div class="modal fade" id="modalwisata" tabindex="-1" aria-labelledby="modalwisataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white" style="text-align: center;">
                <h5 class="modal-title" id="modalwisataLabel" style="justify-content: center;">Tentang Tempat Wisata</h5>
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
                        <label for="role" class="form-label fw-bold">Nama Wisata</label>
                        <p>Kampung Turis</p>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Alamat</label>
                        <p>Dusun 1 RT/RW 002/003 Desa Mekarbuana Kecamatan Tegalwaru</p>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">No. HP</label>
                        <p>083898737787</p>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Waktu Beroperasi</label>
                        <p>Weekend 08.00 s/d 22.00, Weekday 08.00 s/d 20.00</p>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Desripsi</label>
                        <p>Kampung Turis merupakan sebuah objek wisata yang menawarkan kolam renang dan pemandian air panas</p>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Status</label>
                        <p>Aktif</p>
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