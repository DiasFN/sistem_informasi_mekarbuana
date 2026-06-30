<div class="modal fade" id="modaleditwisataunggulan" tabindex="-1" aria-labelledby="modaleditwisataunggulanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="modaleditwisataunggulanLabel">Edit Wisata Unggulan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form>
                <div class="modal-body">
                    <!-- Dropdown Pilihan Wisata -->
                    <div class="mb-3">
                        <label for="edit-select-wisata" class="form-label">Pilih Wisata</label>
                        <select class="form-select" id="edit-select-wisata">
                            <option selected disabled>-- Pilih Wisata --</option>
                            <option value="1">Air Terjun Sanggabuana</option>
                            <option value="2">Bukit Durian Mekar</option>
                            <option value="3">Kebun Kopi Sejuk</option>
                            <!-- Tambahkan data lainnya sesuai kebutuhan -->
                        </select>
                        <small class="text-muted">Ubah wisata unggulan yang sedang ditampilkan</small>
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