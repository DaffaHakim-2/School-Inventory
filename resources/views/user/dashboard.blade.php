@extends('layouts.user')

@section('title', 'Dashboard User')

@section('page-heading', 'Dashboard')

@section('content')

{{-- Sapaan dan Aksi Cepat --}}
<div class="card border-0 shadow-sm mb-4 overflow-hidden">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge text-bg-primary mb-3">
                    <i class="bi bi-person-circle me-1"></i>
                    Dashboard Pengguna
                </span>

                <h3 class="fw-bold mb-2">
                    Selamat datang, {{ auth()->user()->name }}!
                </h3>

                <p class="text-body-secondary mb-3">
                    Selamat datang di Sistem Informasi Inventaris Sekolah.
                    Pantau peminjaman barang dan kelola pengajuanmu
                    melalui halaman ini.
                </p>

                <a href="{{ route('user.loans.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Ajukan Peminjaman
                </a>

                <a href="{{ route('user.loans.index') }}" class="btn btn-outline-secondary ms-1">
                    <i class="bi bi-clock-history me-1"></i>
                    Lihat Riwayat
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Statistik Peminjaman --}}
<div class="row g-3 mb-4">

    {{-- Total Peminjaman --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary mb-1">
                            Total Peminjaman
                        </p>

                        <h2 class="fw-bold mb-0">
                            @formatNumber($totalLoans)
                        </h2>
                    </div>

                    <div class="rounded-3 bg-primary-subtle text-primary
                        d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-clipboard-data fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Menunggu Persetujuan --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary mb-1">
                            Menunggu Persetujuan
                        </p>

                        <h2 class="fw-bold mb-0">
                            @formatNumber($pendingLoans)
                        </h2>
                    </div>

                    <div class="rounded-3 bg-warning-subtle text-warning
                        d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-hourglass-split fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Sedang Dipinjam --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary mb-1">
                            Sedang Dipinjam
                        </p>

                        <h2 class="fw-bold mb-0">
                            @formatNumber($activeLoans)
                        </h2>
                    </div>

                    <div class="rounded-3 bg-info-subtle text-info
                        d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Sudah Dikembalikan --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary mb-1">
                            Sudah Dikembalikan
                        </p>

                        <h2 class="fw-bold mb-0">
                            @formatNumber($returnedLoans)
                        </h2>
                    </div>

                    <div class="rounded-3 bg-success-subtle text-success
                        d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-check-circle fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


{{-- Riwayat Peminjaman Terbaru --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-body py-3">
        <div class="d-flex flex-wrap justify-content-between
            align-items-center gap-2">

            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-clock-history text-primary me-2"></i>
                    Riwayat Peminjaman Terbaru
                </h5>

                <small class="text-body-secondary">
                    Daftar pengajuan peminjaman yang terakhir kamu lakukan.
                </small>
            </div>

            <a href="{{ route('user.loans.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua
                <i class="bi bi-arrow-right ms-1"></i>
            </a>

        </div>
    </div>


    @php
    $statusLabels = [
    'pending' => 'Menunggu Persetujuan',
    'approved' => 'Disetujui',
    'rejected' => 'Ditolak',
    'partially_issued' => 'Diserahkan Sebagian',
    'borrowed' => 'Sedang Dipinjam',
    'partially_returned' => 'Dikembalikan Sebagian',
    'returned' => 'Sudah Dikembalikan',
    'cancelled' => 'Dibatalkan',
    ];

    $statusColors = [
    'pending' => 'warning',
    'approved' => 'primary',
    'rejected' => 'danger',
    'partially_issued' => 'info',
    'borrowed' => 'success',
    'partially_returned' => 'info',
    'returned' => 'secondary',
    'cancelled' => 'dark',
    ];
    @endphp


    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No.</th>
                        <th>Kode Peminjaman</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Jumlah Jenis Barang</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($latestLoans as $loan)

                    <tr>
                        <td class="ps-3">
                            @formatNumber($loop->iteration)
                        </td>

                        <td>
                            <span class="fw-semibold">
                                {{ $loan->loan_code }}
                            </span>
                        </td>

                        <td>
                            @formatDate($loan->loan_date)
                        </td>

                        <td>
                            @formatNumber($loan->details_count) jenis barang
                        </td>

                        <td>
                            <span class="badge rounded-pill text-bg-{{ $statusColors[$loan->status] ?? 'secondary' }}">
                                {{ $statusLabels[$loan->status] ?? $loan->status }}
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('user.loans.show', $loan) }}" class="btn btn-sm btn-outline-primary"
                                title="Lihat Detail">

                                <i class="bi bi-eye me-1"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">

                            <div class="mb-3">
                                <i class="bi bi-inbox text-body-secondary" style="font-size: 48px;"></i>
                            </div>

                            <h6 class="fw-bold">
                                Belum Ada Peminjaman
                            </h6>

                            <p class="text-body-secondary mb-3">
                                Kamu belum memiliki riwayat pengajuan
                                peminjaman barang.
                            </p>

                            <a href="{{ route('user.loans.create') }}" class="btn btn-primary btn-sm">

                                <i class="bi bi-plus-circle me-1"></i>
                                Ajukan Peminjaman
                            </a>

                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection