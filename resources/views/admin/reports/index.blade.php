@extends('layouts.admin')

@section('title', 'Laporan')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>

    <li class="breadcrumb-item active" aria-current="page">
        Laporan
    </li>
@endsection

@section('content')
<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="mb-4">
        <h1 class="h3 mb-1">Laporan</h1>
        <p class="text-muted mb-0">
            Pilih jenis laporan dan tentukan periode tanggal untuk mengunduh laporan dalam format PDF.
        </p>
    </div>

    <div class="row">

        {{-- LAPORAN PEMINJAMAN --}}
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">

                    <div class="mb-3">
                        <h5 class="card-title d-block w-100 mb-2">
                            <i class="fas fa-hand-holding me-2"></i>
                            Laporan Peminjaman
                        </h5>

                        <p class="text-muted d-block w-100 mb-0">
                            Menampilkan data transaksi peminjaman barang berdasarkan tanggal peminjaman.
                        </p>
                    </div>

                    <form action="{{ route('admin.reports.loans.pdf') }}" method="GET">

                        <div class="mb-3">
                            <label for="loan_start_date" class="form-label">
                                Tanggal Mulai
                            </label>
                            <input
                                type="date"
                                id="loan_start_date"
                                name="start_date"
                                class="form-control"
                                value="{{ old('start_date', request('start_date')) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="loan_end_date" class="form-label">
                                Tanggal Akhir
                            </label>
                            <input
                                type="date"
                                id="loan_end_date"
                                name="end_date"
                                class="form-control"
                                value="{{ old('end_date', request('end_date')) }}"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-file-pdf me-1"></i>
                            Unduh PDF
                        </button>

                    </form>
                </div>
            </div>
        </div>

        {{-- LAPORAN PENGEMBALIAN --}}
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">

                    <div class="mb-3">
                        <h5 class="card-title d-block w-100 mb-2">
                            <i class="fas fa-undo me-2"></i>
                            Laporan Pengembalian
                        </h5>

                        <p class="text-muted d-block w-100 mb-0">
                            Menampilkan data transaksi pengembalian barang berdasarkan tanggal pengembalian.
                        </p>
                    </div>

                    <form action="{{ route('admin.reports.returns.pdf') }}" method="GET">

                        <div class="mb-3">
                            <label for="return_start_date" class="form-label">
                                Tanggal Mulai
                            </label>
                            <input
                                type="date"
                                id="return_start_date"
                                name="start_date"
                                class="form-control"
                                value="{{ old('start_date', request('start_date')) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="return_end_date" class="form-label">
                                Tanggal Akhir
                            </label>
                            <input
                                type="date"
                                id="return_end_date"
                                name="end_date"
                                class="form-control"
                                value="{{ old('end_date', request('end_date')) }}"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-file-pdf me-1"></i>
                            Unduh PDF
                        </button>

                    </form>
                </div>
            </div>
        </div>

        {{-- LAPORAN BARANG MASUK --}}
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">

                    <div class="mb-3">
                        <h5 class="card-title d-block w-100 mb-2">
                            <i class="fas fa-box-open me-2"></i>
                            Laporan Barang Masuk
                        </h5>

                        <p class="text-muted d-block w-100 mb-0">
                            Menampilkan transaksi barang masuk, termasuk pengembalian barang layak dan penyesuaian stok positif.
                        </p>
                    </div>

                    <form action="{{ route('admin.reports.stock-in.pdf') }}" method="GET">

                        <div class="mb-3">
                            <label for="stock_in_start_date" class="form-label">
                                Tanggal Mulai
                            </label>
                            <input
                                type="date"
                                id="stock_in_start_date"
                                name="start_date"
                                class="form-control"
                                value="{{ old('start_date', request('start_date')) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="stock_in_end_date" class="form-label">
                                Tanggal Akhir
                            </label>
                            <input
                                type="date"
                                id="stock_in_end_date"
                                name="end_date"
                                class="form-control"
                                value="{{ old('end_date', request('end_date')) }}"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-file-pdf me-1"></i>
                            Unduh PDF
                        </button>

                    </form>
                </div>
            </div>
        </div>

        {{-- LAPORAN BARANG KELUAR --}}
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">

                    <div class="mb-3">
                        <h5 class="card-title d-block w-100 mb-2">
                            <i class="fas fa-dolly me-2"></i>
                            Laporan Barang Keluar
                        </h5>

                        <p class="text-muted d-block w-100 mb-0">
                            Menampilkan barang yang keluar karena peminjaman dan penyesuaian stok negatif.
                        </p>
                    </div>

                    <form action="{{ route('admin.reports.stock-out.pdf') }}" method="GET">

                        <div class="mb-3">
                            <label for="stock_out_start_date" class="form-label">
                                Tanggal Mulai
                            </label>
                            <input
                                type="date"
                                id="stock_out_start_date"
                                name="start_date"
                                class="form-control"
                                value="{{ old('start_date', request('start_date')) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="stock_out_end_date" class="form-label">
                                Tanggal Akhir
                            </label>
                            <input
                                type="date"
                                id="stock_out_end_date"
                                name="end_date"
                                class="form-control"
                                value="{{ old('end_date', request('end_date')) }}"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-file-pdf me-1"></i>
                            Unduh PDF
                        </button>

                    </form>
                </div>
            </div>
        </div>

        {{-- LAPORAN BARANG RUSAK --}}
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">

                    <div class="mb-3">
                        <h5 class="card-title d-block w-100 mb-2">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Laporan Barang Rusak
                        </h5>

                        <p class="text-muted d-block w-100 mb-0">
                            Menampilkan barang yang dikembalikan dalam kondisi rusak.
                        </p>
                    </div>

                    <form action="{{ route('admin.reports.damaged.pdf') }}" method="GET">

                        <div class="mb-3">
                            <label for="damaged_start_date" class="form-label">
                                Tanggal Mulai
                            </label>
                            <input
                                type="date"
                                id="damaged_start_date"
                                name="start_date"
                                class="form-control"
                                value="{{ old('start_date', request('start_date')) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="damaged_end_date" class="form-label">
                                Tanggal Akhir
                            </label>
                            <input
                                type="date"
                                id="damaged_end_date"
                                name="end_date"
                                class="form-control"
                                value="{{ old('end_date', request('end_date')) }}"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-file-pdf me-1"></i>
                            Unduh PDF
                        </button>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
