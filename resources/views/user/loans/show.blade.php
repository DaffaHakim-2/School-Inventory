
@extends('layouts.user')

@section('title', 'Detail Peminjaman')

@section('page-heading', 'Detail Peminjaman')
@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('user.loans.index') }}">Riwayat Peminjaman</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        Detail Peminjaman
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

    $status = $loan->status;
    $statusColor = $statusColors[$status] ?? 'secondary';
    $statusLabel = $statusLabels[$status] ?? $status;
    $statusIcon = $statusIcons[$status] ?? 'bi-question-circle';

    $totalRequested = $loan->details->sum('quantity_requested');
    $totalApproved = $loan->details->sum('quantity_approved');
    $totalIssued = $loan->details->sum('quantity_issued');
    $totalReturned = $loan->details->sum(function ($detail) {
        return $detail->returnDetails->sum('quantity');
    });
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

{{-- Header detail --}}
<div class="d-flex flex-column flex-md-row justify-content-between
    align-items-md-center gap-3 mb-4">

    <div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <a href="{{ route('user.loans.index') }}"
                class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

        <h4 class="fw-bold mb-1">{{ $loan->loan_code }}</h4>

        <p class="text-secondary mb-0">
            <i class="bi bi-calendar3 me-1"></i>
            Pengajuan dibuat pada
            @formatDateTime($loan->created_at)
        </p>
    </div>

    <div>
        <span class="badge text-bg-{{ $statusColor }} fs-6 px-3 py-2">
            <i class="bi {{ $statusIcon }} me-1"></i>
            {{ $statusLabel }}
        </span>
    </div>
</div>

{{-- Ringkasan jumlah barang --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Jumlah Diminta</p>
                        <h3 class="fw-bold mb-0">{{ $totalRequested }}</h3>
                        <small class="text-secondary">Unit</small>
                    </div>

                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-box fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Jumlah Disetujui</p>
                        <h3 class="fw-bold mb-0">{{ $totalApproved }}</h3>
                        <small class="text-secondary">Unit</small>
                    </div>

                    <div class="rounded-3 bg-info-subtle text-info p-3">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Jumlah Diserahkan</p>
                        <h3 class="fw-bold mb-0">{{ $totalIssued }}</h3>
                        <small class="text-secondary">Unit</small>
                    </div>

                    <div class="rounded-3 bg-warning-subtle text-warning p-3">
                        <i class="bi bi-box-arrow-up-right fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Jumlah Dikembalikan</p>
                        <h3 class="fw-bold mb-0">{{ $totalReturned }}</h3>
                        <small class="text-secondary">Unit</small>
                    </div>

                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Informasi pengajuan --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-body py-3">
        <h5 class="card-title fw-bold mb-0">
            <i class="bi bi-info-circle text-primary me-2"></i>
            Informasi Pengajuan
        </h5>
    </div>

    <div class="card-body">
        <div class="row g-4">

            <div class="col-md-6">
                <label class="text-secondary small mb-1">
                    Kode Peminjaman
                </label>
                <div class="fw-semibold">{{ $loan->loan_code }}</div>
            </div>

            <div class="col-md-6">
                <label class="text-secondary small mb-1">
                    Status Pengajuan
                </label>
                <div>
                    <span class="badge text-bg-{{ $statusColor }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-secondary small mb-1">
                    Tanggal Peminjaman
                </label>
                <div class="fw-semibold">
                    <i class="bi bi-calendar3 text-secondary me-1"></i>
                    @formatDate($loan->loan_date)
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-secondary small mb-1">
                    Rencana Pengembalian
                </label>
                <div class="fw-semibold">
                    <i class="bi bi-calendar-check text-secondary me-1"></i>
                    @formatDate($loan->planned_return_date)
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-secondary small mb-1">
                    Disetujui Oleh
                </label>
                <div class="fw-semibold">
                    <i class="bi bi-person-check text-secondary me-1"></i>
                    {{ $loan->approver?->name ?? 'Belum diproses' }}
                </div>
            </div>

            <div class="col-12">
                <label class="text-secondary small mb-1">
                    Tujuan Peminjaman
                </label>
                <div class="p-3 rounded border bg-body-tertiary">
                    {{ $loan->purpose ?: 'Tidak ada keterangan tujuan peminjaman.' }}
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Daftar barang --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-body py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title fw-bold mb-0">
                <i class="bi bi-box-seam text-primary me-2"></i>
                Rincian Barang
            </h5>

            <span class="badge text-bg-light border">
                {{ $loan->details->count() }} jenis barang
            </span>
        </div>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No.</th>
                        <th>Nama Barang</th>
                        <th class="text-center">Diminta</th>
                        <th class="text-center">Disetujui</th>
                        <th class="text-center">Diserahkan</th>
                        <th class="text-center">Dikembalikan</th>
                        <th class="text-center pe-3">Sisa</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($loan->details as $index => $detail)
                        @php
                            $returnedQuantity = $detail->returnDetails->sum('quantity');
                            $remainingQuantity = max(
                                0,
                                $detail->quantity_issued - $returnedQuantity
                            );
                        @endphp

                        <tr>
                            <td class="ps-3 text-secondary">
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $detail->item?->name ?? 'Barang tidak tersedia' }}
                                </div>

                                @if ($detail->item)
                                    <small class="text-secondary">
                                        {{ $detail->item->code }}
                                        &mdash;
                                        {{ $detail->item->category?->name ?? 'Tanpa kategori' }}
                                    </small>
                                @endif
                            </td>

                            <td class="text-center">
                                {{ $detail->quantity_requested }}
                            </td>

                            <td class="text-center">
                                {{ $detail->quantity_approved }}
                            </td>

                            <td class="text-center">
                                {{ $detail->quantity_issued }}
                            </td>

                            <td class="text-center">
                                <span class="text-success fw-semibold">
                                    {{ $returnedQuantity }}
                                </span>
                            </td>

                            <td class="text-center pe-3">
                                @if ($remainingQuantity > 0)
                                    <span class="badge text-bg-warning">
                                        {{ $remainingQuantity }} unit
                                    </span>
                                @else
                                    <span class="badge text-bg-success">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">
                                Belum ada rincian barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <div class="card-footer bg-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-secondary">
                Jumlah barang yang dikembalikan dihitung dari seluruh transaksi pengembalian.
            </small>

            <a href="{{ route('user.loans.index') }}"
                class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Riwayat
            </a>
        </div>
    </div>

</div>

@endsection
