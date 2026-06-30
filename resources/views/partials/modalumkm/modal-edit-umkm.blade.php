<div class="modal fade" id="modaleditumkm" tabindex="-1" aria-labelledby="modaleditumkmLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow">
        <div class="modal-header bg-warning text-white">
            <h5 class="modal-title" id="modaleditumkmLabel">Edit Data UMKM</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form>
            <div class="modal-body">
            <!-- Sama seperti modal tambah, bisa ditambahkan value/value binding -->
            <div class="mb-3">
                <label class="form-label">Nama Pengusaha</label>
                <input type="text" class="form-control" value="Contoh Nama">
            </div>
            <div class="mb-3">
                <label class="form-label">Foto Produk (Biarkan kosong jika tidak diubah)</label>
                <input type="file" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" class="form-control" value="Contoh Produk">
            </div>
            <div class="mb-3">
                <label class="form-label">No. HP</label>
                <input type="tel" class="form-control" value="08123456789">
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" class="form-control" value="Desa Mekarbuana">
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" rows="3">Contoh deskripsi usaha UMKM</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select class="form-select">
                <option value="aktif" selected>Aktif</option>
                <option value="nonaktif">Non Aktif</option>
                </select>
            </div>
            </div>
            <div class="modal-footer">
            <button type="submit" class="btn btn-warning text-white">Update</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
        </div>
    </div>
</div>
