<!-- Modal Lihat Semua User -->
<div class="modal fade" id="modallihatuser" tabindex="-1" aria-labelledby="modallihatuserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modallihatuserLabel">Daftar Seluruh Pengguna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Contoh statis, bisa diganti dinamis dari backend -->
                            <tr>
                                <td>1</td>
                                <td><img src="{{ asset('assetss/images/faces/1.jpg') }}" alt="user" width="40" class="rounded-circle"></td>
                                <td>Kepala Desa</td>
                                <td>pakades@gmail.com</td>
                                <td>Kepala Desa</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><img src="{{ asset('assetss/images/faces/4.jpg') }}" alt="user" width="40" class="rounded-circle"></td>
                                <td>Abdurahman</td>
                                <td>abdurahman@gmail.com</td>
                                <td>Admin</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><img src="{{ asset('assetss/images/faces/5.jpg') }}" alt="user" width="40" class="rounded-circle"></td>
                                <td>Siti</td>
                                <td>siti@gmail.com</td>
                                <td>Admin</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><img src="{{ asset('assetss/images/faces/4.jpg') }}" alt="user" width="40" class="rounded-circle"></td>
                                <td>Rahmat</td>
                                <td>rahmat@gmail.com</td>
                                <td>Admin</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><img src="{{ asset('assetss/images/faces/4.jpg') }}" alt="user" width="40" class="rounded-circle"></td>
                                <td>Violence</td>
                                <td>violence@gmail.com</td>
                                <td>Admin</td>
                            </tr>
                            <!-- Tambahkan data lainnya dari database -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
