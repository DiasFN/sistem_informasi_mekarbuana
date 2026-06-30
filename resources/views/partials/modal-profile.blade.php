<!-- partials/modal-umkm.blade.php -->
<div class="modal fade" id="modalprofile" tabindex="-1" aria-labelledby="modalprofileLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title mx-auto" id="modalprofileLabel">Profil Saya</h5>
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
                        <div class="mt-2">
                            <input type="file" class="form-control form-control-sm" 
                                accept="image/*" onchange="previewImage(event)">
                            <small class="text-muted">Unggah foto baru (opsional)</small>
                        </div>
                    </div>

                    <!-- Data Profil -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Jabatan</label>
                        <input type="text" class="form-control" id="role" value="Kepala Desa" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-bold">Nomor HP</label>
                        <input type="text" class="form-control" id="phone" value="085880046916">
                    </div>

                    <hr>

                    <!-- Ganti Password -->
                    <h6 class="fw-bold mt-4">Ganti Password</h6>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input type="password" class="form-control" id="current_password" placeholder="Masukkan password lama">
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="new_password" placeholder="Masukkan password baru">
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="confirm_password" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success">Simpan Perubahan</button>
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