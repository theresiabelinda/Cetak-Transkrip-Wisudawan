@extends('backend/layout/main')
@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-2 font-weight-bold text-gray-900 text-uppercase" style="letter-spacing: 0.5px;">
            Daftar Nilai Matakuliah: {{ $sarjana->nama }} (NIM: {{ $sarjana->nim }})
        </h1>
        <p class="mb-4">Halaman pengelolaan data matakuliah, bobot, dan nilai wisudawan.</p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-white">Data Transkrip Matakuliah</h6>
                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                    <form action="{{ route('sarjana.transkrip.index', $sarjana->id) }}" method="GET" class="form-inline m-0">
                        <div class="input-group input-group-sm shadow-sm">
                            <input type="text" name="search" class="form-control text-dark" placeholder="Cari Kode / Nama MK..." value="{{ request('search') }}" style="min-width: 200px;">
                            <div class="input-group-append">
                                <button class="btn btn-light text-primary font-weight-bold" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('sarjana.transkrip.index', $sarjana->id) }}" class="btn btn-secondary" title="Reset">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <!-- TOMBOL GENERATE BARU -->
                    <button type="button" class="btn btn-success btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalGenerateMK">
                        <i class="fas fa-sync fa-sm"></i> Generate
                    </button>

                    <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary shadow-sm" data-toggle="modal" data-target="#modalTambahMK">
                        <i class="fas fa-plus fa-sm"></i> Tambah Matakuliah
                    </button>

                    <a href="{{ route('sarjana.index') }}" class="btn btn-outline-light btn-sm font-weight-bold shadow-sm">
                        <i class="fas fa-arrow-left fa-sm"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-dark align-middle" width="100%" cellspacing="0">
                        <thead class="thead-light text-center">
                        <tr>
                            <th width="5%">NO</th>
                            <th width="15%">KODE MATAKULIAH</th>
                            <th>NAMA MATAKULIAH</th>
                            <th width="8%">SKS</th>
                            <th width="8%">NILAI</th>
                            <th width="8%">BOBOT</th>
                            <th width="12%">SKS &times; BOBOT</th>
                            <th width="15%">AKSI</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($matakuliahs as $index => $mk)
                            <tr>
                                <td class="text-center align-middle">
                                    {{ ($matakuliahs->currentPage() - 1) * $matakuliahs->perPage() + $loop->iteration }}
                                </td>
                                <td class="text-center align-middle font-weight-bold">{{ $mk->kode_matakuliah }}</td>
                                <td class="align-middle">{{ $mk->nama_matakuliah }}</td>
                                <td class="text-center align-middle">{{ $mk->sks }}</td>
                                <td class="text-center align-middle font-weight-bold">{{ strtoupper($mk->nilai) }}</td>
                                <td class="text-center align-middle">{{ number_format($mk->bobot, 2) }}</td>
                                <td class="text-center align-middle font-weight-bold bg-light">{{ number_format($mk->sks_bobot, 2) }}</td>
                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center align-items-center flex-wrap" style="gap: 5px;">

                                        <form action="{{ route('sarjana.transkrip.destroy', [$sarjana->id, $mk->id]) }}" method="POST" class="d-inline-block m-0 m-0 form-hapus" data-nama="{{ $mk->nama_matakuliah }}">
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
                                <td colspan="8" class="text-center text-muted font-italic">Belum ada data matakuliah.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Menampilkan {{ $matakuliahs->firstItem() ?? 0 }} sampai {{ $matakuliahs->lastItem() ?? 0 }} dari {{ $matakuliahs->total() }} data
                    </div>
                    <div>
                        {{ $matakuliahs->links('pagination::bootstrap-4') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH MATAKULIAH (LAMA) -->
    <div class="modal fade text-dark" id="modalTambahMK" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalTambahMKTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="modalTambahMKTitle">Tambah Matakuliah & Nilai</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('sarjana.transkrip.store', $sarjana->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="font-weight-bold">Kode Matakuliah</label>
                            <select class="form-control" name="kode_matakuliah" id="select_matakuliah" required>
                                <option value="" disabled selected>-- Pilih Kode Matakuliah --</option>
                                @foreach($master_matakuliah as $master)
                                    <option value="{{ $master->kode_matakuliah }}" data-nama="{{ $master->nama_matakuliah }}" data-sks="{{ $master->sks }}">
                                        {{ $master->kode_matakuliah }} - {{ $master->nama_matakuliah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Nama Matakuliah</label>
                            <input type="text" class="form-control bg-light" name="nama_matakuliah" id="nama_matakuliah" placeholder="Otomatis terisi..." readonly required>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">SKS</label>
                                <input type="number" class="form-control bg-light" name="sks" id="sks_matakuliah" placeholder="Otomatis terisi..." readonly required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Nilai Huruf</label>
                                <select class="form-control" name="nilai" required>
                                    <option value="" disabled selected>Pilih Nilai...</option>
                                    <option value="A">A</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B">B</option>
                                    <option value="B-">B-</option>
                                    <option value="C+">C+</option>
                                    <option value="C">C</option>
                                    <option value="C-">C-</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                </select>
                            </div>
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

    <!-- MODAL 2: GENERATE MASSAL MATAKULIAH (BARU) -->
    <div class="modal fade text-dark" id="modalGenerateMK" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalGenerateMKTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold" id="modalGenerateMKTitle"><i class="fas fa-sync shadow-sm"></i> Generate Massal Matakuliah</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- Arahkan route ini ke fungsi simpan massal di controller Anda -->
                <form action="{{ route('sarjana.transkrip.store-batch', $sarjana->id) }}" method="POST">
                    @csrf
                    <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                        <p class="text-muted small font-italic">* Centang matakuliah yang ingin dimasukkan, lalu ketik nilai hurufnya (A / A- / B+ / dst) di kolom kanan.</p>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-striped align-middle" width="100%">
                                <thead class="thead-dark text-center">
                                <tr>
                                    <th width="8%">PILIH</th>
                                    <th width="20%">KODE MK</th>
                                    <th>NAMA MATAKULIAH</th>
                                    <th width="10%">SKS</th>
                                    <th width="20%">INPUT NILAI</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($master_matakuliah as $master)
                                    <tr>
                                        <td class="text-center align-middle">
                                            <input type="checkbox" name="matakuliah[{{ $master->id }}][selected]" value="1" style="transform: scale(1.2); cursor:pointer;">
                                        </td>
                                        <td class="text-center align-middle font-weight-bold">{{ $master->kode_matakuliah }}</td>
                                        <td class="align-middle small font-weight-bold">{{ $master->nama_matakuliah }}</td>
                                        <td class="text-center align-middle font-weight-bold">{{ $master->sks }}</td>
                                        <td class="align-middle">
                                            <input type="text" name="matakuliah[{{ $master->id }}][nilai]" class="form-control form-control-sm text-center text-uppercase font-weight-bold text-dark" placeholder="A / B+ / C" maxlength="2">
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success font-weight-bold"><i class="fas fa-save"></i> Masukkan ke Transkrip</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // -------------------------------------------------------------
            // LOGIKA 1: SCRIPT AUTOFILL DROPDOWN MATAKULIAH (BARU)
            // -------------------------------------------------------------
            const selectMatakuliah = document.getElementById('select_matakuliah');
            const inputNama = document.getElementById('nama_matakuliah');
            const inputSks = document.getElementById('sks_matakuliah');

            if (selectMatakuliah) {
                selectMatakuliah.addEventListener('change', function () {
                    const selectedOption = this.options[this.selectedIndex];

                    // Membaca data-nama & data-sks dari atribut option html
                    const nama = selectedOption.getAttribute('data-nama');
                    const sks = selectedOption.getAttribute('data-sks');

                    // Set value ke input secara instan
                    inputNama.value = nama;
                    inputSks.value = sks;
                });
            }

            // -------------------------------------------------------------
            // LOGIKA 2: SWEETALERT KONFIRMASI DELETE
            // -------------------------------------------------------------
            const tombolHapus = document.querySelectorAll('.btn-hapus');

            tombolHapus.forEach(button => {
                button.addEventListener('click', function (e) {
                    const form = this.closest('.form-hapus');
                    const namaMK = form.getAttribute('data-nama');

                    Swal.fire({
                        title: 'Hapus Matakuliah?',
                        text: `Matakuliah "${namaMK}" akan dihapus dari transkrip mahasiswa ini!`,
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

            // -------------------------------------------------------------
            // LOGIKA 3: SWEETALERT POP-UP NOTIFIKASI SUKSES
            // -------------------------------------------------------------
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 2500,
                showConfirmButton: false
            });
            @endif

            // -------------------------------------------------------------
            // LOGIKA 4: SWEETALERT POP-UP NOTIFIKASI ERROR VALIDASI / DUPLIKAT (BARU)
            // -------------------------------------------------------------
            @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                html: `
            <ul class="text-left text-danger font-weight-bold" style="list-style-type:none; padding-left:0;">
                @foreach($errors->all() as $error)
                <li><i class="fas fa-exclamation-circle mr-2"></i> {{ $error }}</li>
                @endforeach
                </ul>
`,
                confirmButtonColor: '#4e73df',
                confirmButtonText: 'Tutup'
            });
            @endif
        });
    </script>
@endsection
