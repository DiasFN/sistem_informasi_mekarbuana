<div class="modal fade" id="modaleditwisata" tabindex="-1" aria-labelledby="modaleditwisataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="modaleditwisataLabel">Edit Data Wisata</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form>
                <div class="modal-body">
                    <!-- Sama seperti modal tambah, tapi bisa diisi value bawaan -->
                    <!-- Contoh: <input type="text" class="form-control" value="Curug Cigeuntis"> -->
                    <!-- Silakan sesuaikan value-nya menggunakan JavaScript atau backend -->
                    <div class="mb-3">
                        <label class="form-label">Gambar Wisata</label>
                        <input type="file" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Wisata</label>
                        <input type="text" class="form-control" value="Curug Cigeuntis">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" class="form-control" value="Desa Mekarbuana, Kec. Tegalwaru">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="tel" class="form-control" value="081234567890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu Beroperasi</label>
                        <input type="text" class="form-control" value="08.00 - 17.00 WIB">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" rows="3">Wisata air terjun alami di kawasan pegunungan.</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>