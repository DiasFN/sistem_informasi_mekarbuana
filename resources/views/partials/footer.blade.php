            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2025 &copy; Mhs UBPK</p>
                    </div>
                    <div class="float-end">
                        <p>Crafted with <span class="text-danger"><i class="bi bi-heart"></i></span> by <a
                                href="http://ahmadsaugi.com">Mhs UBPK</a></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{ asset('assetss/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assetss/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assetss/vendors/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('assetss/js/pages/dashboard.js') }}"></script>

    <script src="{{ asset('assetss/js/main.js') }}"></script>
    
    @include('partials.modalprodes.modal-tambah-gambar')
    @include('partials.modalprodes.modal-edit-gambar')
    @include('partials.modalprodes.modal-hapus-gambar')
    @include('partials.modalprodes.modal-tambah-tentangdesa')
    @include('partials.modalprodes.modal-edit-tentangdesa')
    @include('partials.modalprodes.modal-hapus-tentangdesa')
    @include('partials.modalprodes.modal-tambah-wisata')
    @include('partials.modalprodes.modal-edit-wisata')
    @include('partials.modalprodes.modal-hapus-wisata')
    @include('partials.modalprodes.modal-tambah-perangkat')
    @include('partials.modalprodes.modal-edit-perangkat')
    @include('partials.modalprodes.modal-hapus-perangkat')
    @include('partials.modal-profile')
    @include('partials.modalumkm.modal-tambah-umkm')
    @include('partials.modalumkm.modal-edit-umkm')
    @include('partials.modalumkm.modal-hapus-umkm')
    @include('partials.modalwisata.modal-tambah-wisata')
    @include('partials.modalwisata.modal-edit-wisata')
    @include('partials.modalwisata.modal-hapus-wisata')
    @include('partials.modalberita.modal-tambah-berita')
    @include('partials.modalberita.modal-edit-berita')
    @include('partials.modalberita.modal-hapus-berita')
    @include('partials.modalprodes.modal-user')

</body>

</html>