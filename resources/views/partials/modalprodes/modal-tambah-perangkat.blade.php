<div class="modal fade" id="modaltambahperangkat" tabindex="-1" aria-labelledby="modaltambahperangkatLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modaltambahperangkatLabel">Tambah Perangkat Desa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form>
                <div class="modal-body">
                    <!-- Foto -->
                    <div class="mb-3 text-center">
                        <label for="foto-perangkat" class="form-label d-block">Foto</label>
                        <input type="file" class="form-control" id="foto-perangkat" accept="image/*">
                        <small class="text-muted">Unggah foto perangkat desa</small>
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="nama-perangkat" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama-perangkat" placeholder="Contoh: Budi Santoso">
                    </div>

                    <!-- Jabatan -->
                    <div class="mb-3">
                        <label for="jabatan-perangkat" class="form-label">Jabatan</label>
                        <input type="text" class="form-control" id="jabatan-perangkat" placeholder="Contoh: Kepala Desa">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>