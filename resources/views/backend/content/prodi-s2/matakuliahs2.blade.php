@extends('backend/layout/main')
@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-2 font-weight-bold text-gray-900 text-uppercase" style="letter-spacing: 0.5px;">
            Master Data Mata Kuliah
        </h1>
        <p class="mb-4">Halaman manajemen kurikulum untuk mengatur daftar pilihan mata kuliah dan SKS.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary d-flex flex-column flex-md-row justify-content-between align-items-md-center" style="gap: 10px;">
                <h6 class="m-0 font-weight-bold text-white">Daftar Mata Kuliah Master</h6>

                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                    <form action="{{ route('matakuliah-master.index') }}" method="GET" class="form-inline m-0">
                        <div class="input-group input-group-sm shadow-sm">
                            <input type="text" name="search" class="form-control text-dark" placeholder="Cari Kode / Nama MK..." value="{{ request('search') }}" style="min-width: 200px;">
                            <div class="input-group-append">
                                <button class="btn btn-light text-primary font-weight-bold" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('matakuliah-master.index') }}" class="btn btn-secondary" title="Reset Pencarian">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary shadow-sm" data-toggle="modal" data-target="#modalTambahMaster">
                        <i class="fas fa-plus fa-sm"></i> Tambah Data
                    </button>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-dark align-middle" width="100%" cellspacing="0">
                        <thead class="thead-light text-center">
                        <tr>
                            <th width="5%">NO</th>
                            <th width="20%">KODE MATAKULIAH</th>
                            <th>NAMA MATAKULIAH</th>
                            <th width="15%">SKS</th>
                            <th width="20%">AKSI</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($master_matakuliah as $index => $master)
                            <tr>
                                <td class="text-center align-middle">
                                    {{ ($master_matakuliah->currentPage() - 1) * $master_matakuliah->perPage() + $loop->iteration }}
                                </td>
                                <td class="text-center align-middle font-weight-bold text-primary">{{ $master->kode_matakuliah }}</td>
                                <td class="align-middle">{{ $master->nama_matakuliah }}</td>
                                <td class="text-center align-middle font-weight-bold">{{ $master->sks }} SKS</td>
                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">

                                        <button type="button"
                                                class="btn btn-warning btn-sm font-weight-bold shadow-sm btn-edit"
                                                data-id="{{ $master->id }}"
                                                data-kode="{{ $master->kode_matakuliah }}"
                                                data-nama="{{ $master->nama_matakuliah }}"
                                                data-sks="{{ $master->sks }}">
                                            <i class="fas fa-edit fa-sm"></i> Edit
                                        </button>

                                        <form action="{{ route('matakuliah-master.destroy', $master->id) }}" method="POST" class="d-inline-block m-0 form-hapus" data-nama="{{ $master->nama_matakuliah }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm font-weight-bold shadow-sm btn-hapus">
                                                <i class="fas fa-trash fa-sm"></i> Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted font-italic">
                                    @if(request('search'))
                                        Data mata kuliah dengan kata kunci "{{ request('search') }}" tidak ditemukan.
                                    @else
                                        Belum ada master data mata kuliah. Silakan tambah baru.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Menampilkan {{ $master_matakuliah->firstItem() ?? 0 }} sampai {{ $master_matakuliah->lastItem() ?? 0 }} dari {{ $master_matakuliah->total() }} data
                    </div>
                    <div>
                        {{ $master_matakuliah->links('pagination::bootstrap-4') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade text-dark" id="modalTambahMaster" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Master Mata Kuliah</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('matakuliah-master.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Kode Matakuliah</label>
                            <input type="text" class="form-control text-uppercase" name="kode_matakuliah" placeholder="Contoh: INF101" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Matakuliah</label>
                            <input type="text" class="form-control" name="nama_matakuliah" placeholder="Contoh: Pemrograman Web" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Jumlah SKS</label>
                            <input type="number" class="form-control" name="sks" min="1" max="6" placeholder="Masukkan jumlah SKS..." required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade text-dark" id="modalEditMaster" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title font-weight-bold">Edit Master Mata Kuliah</h5>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST" id="form_edit_master">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Kode Matakuliah</label>
                            <input type="text" class="form-control text-uppercase" name="kode_matakuliah" id="edit_kode" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Matakuliah</label>
                            <input type="text" class="form-control" name="nama_matakuliah" id="edit_nama" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Jumlah SKS</label>
                            <input type="number" class="form-control" name="sks" id="edit_sks" min="1" max="6" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning font-weight-bold text-dark">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // 1. SCRIPT UNTUK MENGISI MODAL EDIT SECARA DINAMIS
            const tombolEdit = document.querySelectorAll('.btn-edit');
            const formEdit = document.getElementById('form_edit_master');
            const editKode = document.getElementById('edit_kode');
            const editNama = document.getElementById('edit_nama');
            const editSks = document.getElementById('edit_sks');

            tombolEdit.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const kode = this.getAttribute('data-kode');
                    const nama = this.getAttribute('data-nama');
                    const sks = this.getAttribute('data-sks');

                    formEdit.action = `/matakuliah-master/${id}`;

                    editKode.value = kode;
                    editNama.value = nama;
                    editSks.value = sks;

                    $('#modalEditMaster').modal('show');
                });
            });

            // 2. SWEETALERT KONFIRMASI DELETE
            const tombolHapus = document.querySelectorAll('.btn-hapus');
            tombolHapus.forEach(button => {
                button.addEventListener('click', function () {
                    const form = this.closest('.form-hapus');
                    const namaMK = form.getAttribute('data-nama');

                    Swal.fire({
                        title: 'Hapus Master Mata Kuliah?',
                        text: `Mata kuliah "${namaMK}" akan dihapus permanen dari sistem kurikulum!`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e74a3b',
                        cancelButtonColor: '#858796',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // 3. POP-UP SUKSES NOTIFIKASI
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 2500,
                showConfirmButton: false
            });
            @endif
        });
    </script>
@endsection
