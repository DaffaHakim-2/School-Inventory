@extends('layouts.user')

@section('title', 'Riwayat Peminjaman')

@section('page-heading', 'Riwayat Peminjaman')
@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        Riwayat Peminjaman
    </li>
@endsection
@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'partially_issued' => 'Sebagian Diserahkan',
        'borrowed' => 'Sedang Dipinjam',
        'partially_returned' => 'Sebagian Dikembalikan',
        'returned' => 'Sudah Dikembalikan',
        'cancelled' => 'Dibatalkan',
    ];

    $statusColors = [
        'pending' => 'warning',
        'approved' => 'primary',
        'rejected' => 'danger',
        'partially_issued' => 'info',
        'borrowed' => 'primary',
        'partially_returned' => 'warning',
        'returned' => 'success',
        'cancelled' => 'secondary',
    ];

    $statusIcons = [
        'pending' => 'bi-clock-history',
        'approved' => 'bi-check-circle',
        'rejected' => 'bi-x-circle',
        'partially_issued' => 'bi-box-seam',
        'borrowed' => 'bi-box-arrow-up-right',
        'partially_returned' => 'bi-arrow-return-left',
        'returned' => 'bi-check2-all',
        'cancelled' => 'bi-slash-circle',
    ];
@endphp

{{-- Notifikasi --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"
            aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"
            aria-label="Tutup"></button>
    </div>
@endif

{{-- Header halaman --}}
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h5 class="fw-bold mb-1">Daftar Pengajuan Saya</h5>
        <p class="text-secondary mb-0">
            Pantau status dan riwayat pengajuan peminjaman barang.
        </p>
    </div>

    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('user.loans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Ajukan Peminjaman
        </a>
    </div>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Total Pengajuan</p>
                        <h4 class="fw-bold mb-0">
                            @formatNumber($loans->total())
                        </h4>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-clipboard-data fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                    <p class="text-secondary small mb-1">Menunggu</p>
                    <h4 class="fw-bold mb-0">
                        @formatNumber($loans->getCollection()->where('status', 'pending')->count())
                    </h4>
                    </div>
                    <div class="rounded-3 bg-warning-subtle text-warning p-3">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                </div>
                <small class="text-secondary">Pada halaman ini</small>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Sedang Dipinjam</p>
                        <h4 class="fw-bold mb-0">
                            @formatNumber($loans->getCollection()->whereIn('status', ['borrowed', 'partially_issued', 'partially_returned'])->count())
                        </h4>
                    </div>
                    <div class="rounded-3 bg-info-subtle text-info p-3">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
                <small class="text-secondary">Pada halaman ini</small>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Selesai</p>
                        <h4 class="fw-bold mb-0">
                            @formatNumber($loans->getCollection()->where('status', 'returned')->count())
                        </h4>
                    </div>
                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
                <small class="text-secondary">Pada halaman ini</small>
            </div>
        </div>
    </div>
</div>

{{-- Tabel riwayat --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-body py-3">
        <div class="d-flex align-items-center">
            <i class="bi bi-list-ul text-primary fs-5 me-2"></i>
            <h5 class="card-title fw-bold mb-0">Riwayat Pengajuan</h5>
        </div>
    </div>

    <div class="card-body p-0">

        @if ($loans->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="mb-3">
                    <i class="bi bi-clipboard-x text-secondary"
                        style="font-size: 3.5rem;"></i>
                </div>

                <h5 class="fw-bold">Belum Ada Riwayat Peminjaman</h5>

                <p class="text-secondary mb-4">
                    Kamu belum pernah mengajukan peminjaman barang.
                    Silakan buat pengajuan pertama.
                </p>

                <a href="{{ route('user.loans.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Buat Pengajuan
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 65px;">No.</th>
                            <th>Kode Peminjaman</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Rencana Pengembalian</th>
                            <th class="text-center">Jenis Barang</th>
                            <th>Status</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($loans as $index => $loan)
                            @php
                                $status = $loan->status;
                                $color = $statusColors[$status] ?? 'secondary';
                                $label = $statusLabels[$status] ?? $status;
                                $icon = $statusIcons[$status] ?? 'bi-question-circle';
                            @endphp

                            <tr>
                                <td class="ps-3 text-secondary">
                                    @formatNumber($loans->firstItem() + $index)
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $loan->loan_code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-nowrap">
                                        <i class="bi bi-calendar3 text-secondary me-1"></i>
                                       @formatDate($loan->loan_date)
                                    </span>
                                </td>

                                <td>
                                    <span class="text-nowrap">
                                        <i class="bi bi-calendar-check text-secondary me-1"></i>
                                        @formatDate($loan->planned_return_date)
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge text-bg-light border">
                                        @formatNumber($loan->details_count) jenis
                                    </span>
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $color }}">
                                        <i class="bi {{ $icon }} me-1"></i>
                                        {{ $label }}
                                    </span>
                                </td>

                                <td class="text-center pe-3">
                                    <a href="{{ route('user.loans.show', $loan) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Lihat detail">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> 

            {{-- Pagination --}}
            <div class="card-footer bg-body border-top py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between
                    align-items-center gap-2">

                    <small class="text-secondary">
                        Menampilkan @formatNumber($loans->firstItem())–@formatNumber($loans->lastItem())
                        dari @formatNumber($loans->total()) pengajuan
                    </small>

                    {{ $loans->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif

    </div>
</div>

@endsection
