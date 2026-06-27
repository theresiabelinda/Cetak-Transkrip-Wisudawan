@extends('backend/layout/main')
@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-2 font-weight-bold text-gray-900 text-uppercase" style="letter-spacing: 0.5px;">
            Data Mahasiswa Lulus Program Studi Sarjana Teologi
        </h1>
        <p class="mb-4">Berikut adalah data mahasiswa lulus Program Studi Sarjana Teologi (Akademik)</p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-white">Daftar Lulusan</h6>
                <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary shadow-sm" data-toggle="modal" data-target="#modalTambahSarjana">
                    <i class="fas fa-plus fa-sm"></i> Tambah Data
                </button>
            </div>
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-4 ml-auto">
                        <form action="{{ route('sarjana.index') }}" method="GET" class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari NIM atau Nama..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('sarjana.index') }}" class="btn btn-secondary" title="Reset">
                                        <i class="fas fa-undo fa-sm"></i>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-dark align-middle" id="dataTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">NIM</th>
                            <th>Nama</th>
                            <th width="38%" class="text-center">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($sarjanas as $index => $item)
                            <tr>
                                <td class="text-center align-middle">{{ $sarjanas->firstItem() + $index }}</td>
                                <td class="align-middle">{{ $item->nim }}</td>
                                <td class="align-middle">{{ $item->nama }}</td>
                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center align-items-center" style="gap: 6px; white-space: nowrap;">
                                        <button type="button" class="btn btn-secondary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalDetailSarjana{{ $item->id }}" title="Lihat/Isi Data Kelulusan">
                                            <i class="fas fa-database fa-sm"></i> Data
                                        </button>

                                        <a href="{{ route('sarjana.transkrip.index', $item->id) }}" class="btn btn-info btn-sm font-weight-bold shadow-sm" title="Lihat Transkrip">
                                            <i class="fas fa-file-alt fa-sm"></i> Transkrip
                                        </a>

                                        <button type="button" class="btn btn-warning btn-sm font-weight-bold text-white shadow-sm" data-toggle="modal" data-target="#modalUbahSarjana{{ $item->id }}" title="Ubah Data">
                                            <i class="fas fa-edit fa-sm"></i> Ubah
                                        </button>

                                        <a href="{{ route('sarjana.cetak', $item->id) }}" target="_blank" class="btn btn-success btn-sm font-weight-bold shadow-sm" title="Cetak Transkrip Nilai">
                                            <i class="fas fa-print fa-sm"></i> Cetak Transkrip
                                        </a>

                                        <a href="{{ route('sarjana.cetakSementara', $item->id) }}" target="_blank" class="btn btn-dark btn-sm font-weight-bold shadow-sm" style="background-color: #e67e22; border-color: #d35400;" title="Cetak Transkrip Sementara">
                                            <i class="fas fa-print fa-sm"></i> Transkrip Sementara
                                        </a>

                                        <a href="{{ route('sarjana.surat', $item->id) }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold shadow-sm" title="Cetak Surat Pernyataan">
                                            <i class="fas fa-envelope fa-sm"></i> Surat
                                        </a>

                                        <form action="{{ route('sarjana.destroy', $item->id) }}" method="POST" class="d-inline-block m-0 form-hapus" data-nama="{{ $item->nama }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm font-weight-bold shadow-sm btn-hapus" title="Hapus Data">
                                                <i class="fas fa-trash fa-sm"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted font-italic">Belum ada data mahasiswa sarjana.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Menampilkan {{ $sarjanas->firstItem() ?? 0 }} sampai {{ $sarjanas->lastItem() ?? 0 }} dari {{ $sarjanas->total() }} data
                    </div>
                    <div>
                        {{ $sarjanas->links('pagination::bootstrap-4') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    @foreach($sarjanas as $item)
        <div class="modal fade text-left text-dark" id="modalDetailSarjana{{ $item->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalDetailTitle{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white">
                        <h5 class="modal-title font-weight-bold" id="modalDetailTitle{{ $item->id }}"><i class="fas fa-database mr-2"></i> Kelola Data Kelulusan: {{ $item->nama }}</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('sarjana.updateDetail', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body bg-light">

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold">Tempat Lahir</label>
                                    <input type="text" class="form-control text-dark" name="tempat_lahir" value="{{ old('tempat_lahir', $item->tempat_lahir) }}" placeholder="Contoh: Jakarta" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold">Tanggal Lahir</label>
                                    <input type="date" class="form-control text-dark" name="tanggal_lahir" value="{{ old('tanggal_lahir', $item->tanggal_lahir) }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold">NIK (Nomor Induk Kependudukan)</label>
                                    <input type="text" class="form-control text-dark" name="nik" value="{{ old('nik', $item->nik) }}" maxlength="16" placeholder="Masukkan 16 digit NIK..." required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold">Tanggal Lulus</label>
                                    <input type="date" class="form-control text-dark" name="tanggal_lulus" value="{{ old('tanggal_lulus', $item->tanggal_lulus) }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold">Nomor Seri Transkrip</label>
                                    <input type="text" class="form-control text-dark" name="no_seri_transkrip" value="{{ old('no_seri_transkrip', $item->no_seri_transkrip) }}" placeholder="Masukkan nomor seri transkrip..." required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold">Nomor Seri Ijazah</label>
                                    <input type="text" class="form-control text-dark" name="no_seri_ijazah" value="{{ old('no_seri_ijazah', $item->no_seri_ijazah) }}" placeholder="Masukkan nomor seri ijazah..." required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Judul Skripsi</label>
                                <textarea class="form-control text-dark" name="judul_skripsi" rows="3" placeholder="Tuliskan judul skripsi mahasiswa lengkap..." required>{{ old('judul_skripsi', $item->judul_skripsi) }}</textarea>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-dark" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success font-weight-bold text-white"><i class="fas fa-save mr-1"></i> Simpan Data Akademik</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    @foreach($sarjanas as $item)
        <div class="modal fade text-left text-dark" id="modalUbahSarjana{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalUbahTitle{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title font-weight-bold" id="modalUbahTitle{{ $item->id }}">Ubah Data Mahasiswa Sarjana</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('sarjana.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="nim{{ $item->id }}" class="font-weight-bold">NIM</label>
                                <input type="text" class="form-control" id="nim{{ $item->id }}" name="nim" value="{{ old('nim', $item->nim) }}" placeholder="Masukkan NIM..." required>
                            </div>
                            <div class="form-group">
                                <label for="nama{{ $item->id }}" class="font-weight-bold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama{{ $item->id }}" name="nama" value="{{ old('nama', $item->nama) }}" placeholder="Masukkan Nama Lengkap..." required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning font-weight-bold text-white">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade text-dark" id="modalTambahSarjana" tabindex="-1" role="dialog" aria-labelledby="modalTambahTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="modalTambahTitle">Tambah Data Mahasiswa Sarjana</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('sarjana.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nim" class="font-weight-bold">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM..." required>
                        </div>
                        <div class="form-group">
                            <label for="nama" class="font-weight-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Lengkap..." required>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tombolHapus = document.querySelectorAll('.btn-hapus');

            tombolHapus.forEach(button => {
                button.addEventListener('click', function (e) {
                    const form = this.closest('.form-hapus');
                    const namaMahasiswa = form.getAttribute('data-nama');

                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: `Data mahasiswa bernama "${namaMahasiswa}" akan dihapus permanen!`,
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

            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
            @endif
        });
    </script>
@endsection
