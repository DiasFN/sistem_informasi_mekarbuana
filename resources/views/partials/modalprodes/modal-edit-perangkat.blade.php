<div class="modal fade" id="modaleditperangkat" tabindex="-1" aria-labelledby="modaleditperangkatLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="modaleditperangkatLabel">Edit Perangkat Desa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form>
                <div class="modal-body">
                    <!-- Foto -->
                    <div class="mb-3 text-center">
                        <label for="edit-foto-perangkat" class="form-label d-block">Ganti Foto (Opsional)</label>
                        <input type="file" class="form-control" id="edit-foto-perangkat" accept="image/*">
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="edit-nama-perangkat" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="edit-nama-perangkat" value="Budi Santoso">
                    </div>

                    <!-- Jabatan -->
                    <div class="mb-3">
                        <label for="edit-jabatan-perangkat" class="form-label">Jabatan</label>
                        <input type="text" class="form-control" id="edit-jabatan-perangkat" value="Kepala Desa">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>