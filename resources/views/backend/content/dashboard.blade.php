@extends('backend/layout/main')
@section('content')

    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Selamat Datang di Dashboard Admin</h1>
        </div>

        <div class="row">

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Data Mahasiswa</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_mahasiswa ?? '0' }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Transkrip Siap Cetak</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_transkrip ?? '0' }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-12 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Program Studi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">S1 Teologi (Akademik)</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Akses Cepat Panel Akademik</h6>
                    </div>
                    <div class="card-body">
                        <p>Gunakan menu navigasi di samping kiri atau klik tombol pintas di bawah ini untuk mengelola transkrip hasil studi mahasiswa secara instan:</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#" class="btn btn-primary btn-icon-split mr-2 mb-2">
                            <span class="icon text-white-50">
                                <i class="fas fa-user-graduate"></i>
                            </span>
                                <span class="text">Kelola Data Kelulusan</span>
                            </a>
                            <a href="#" class="btn btn-success btn-icon-split mb-2">
                            <span class="icon text-white-50">
                                <i class="fas fa-print"></i>
                            </span>
                                <span class="text">Cetak Transkrip Studi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
