@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-heading', 'Dashboard Admin')

{{-- KONFIGURASI GRAFIK --}}
@php
    // Warna yang digunakan pada Pie Chart.
    $chartColors = [
        '#0d6efd',
        '#198754',
        '#ffc107',
        '#dc3545',
        '#6f42c1',
    ];

    // ==========================================
    // 1. GRAFIK BARANG PALING SERING DIPINJAM
    // ==========================================

    $itemBorrowChartConfig = [];

    foreach (['last_month', 'total'] as $period) {
        $items = $itemBorrowAnalytics[$period];

        $itemBorrowChartConfig[$period] = [
            'type' => 'pie',
            'data' => [
                'labels' => $items->map(function ($item) {
                    return $item->name . ' (' . $item->code . ')';
                })->values()->all(),

                'datasets' => [
                    [
                        'label' => 'Jumlah Unit Dipinjam',
                        'data' => $items->pluck('total_borrowed')
                            ->map(fn ($total) => (int) $total)
                            ->values()
                            ->all(),

                        'backgroundColor' => $chartColors,
                        'borderColor' => '#ffffff',
                        'borderWidth' => 2,
                    ],
                ],
            ],

            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,

                'plugins' => [
                    'legend' => [
                        'position' => 'bottom',
                    ],

                    'tooltip' => [
                        'enabled' => true,
                    ],
                ],
            ],
        ];
    }

    // ==========================================
    // 2. GRAFIK KONDISI BARANG
    // ==========================================

    $conditionLabels = [
        'good' => 'Bagus',
        'damaged' => 'Rusak',
        'lost' => 'Hilang',
    ];

    $conditionChartConfig = [];

    foreach (['last_month', 'total'] as $period) {
        $conditionChartConfig[$period] = [
            'type' => 'pie',

            'data' => [
                'labels' => array_values($conditionLabels),

                'datasets' => [
                    [
                        'label' => 'Jumlah Unit',
                        'data' => [
                            $conditionAnalytics['good'][$period],
                            $conditionAnalytics['damaged'][$period],
                            $conditionAnalytics['lost'][$period],
                        ],

                        'backgroundColor' => [
                            '#198754',
                            '#dc3545',
                            '#6c757d',
                        ],

                        'borderColor' => '#ffffff',
                        'borderWidth' => 2,
                    ],
                ],
            ],

            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,

                'plugins' => [
                    'legend' => [
                        'position' => 'bottom',
                    ],

                    'tooltip' => [
                        'enabled' => true,
                    ],
                ],
            ],
        ];
    }
@endphp

@section('content')

<!-- SAMBUTAN DAN PROFIL ADMIN -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3">
            <div>
                <span class="badge text-bg-primary mb-2">
                    <i class="bi bi-shield-check me-1"></i>
                    Administrator
                </span>

                <h5 class="fw-bold mb-1">
                    Selamat datang, {{ auth()->user()->name }}!
                </h5>

                <p class="text-body-secondary mb-0">
                    Berikut ringkasan informasi inventaris sekolah saat ini.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- KARTU STATISTIK -->
<div class="row">

    <!-- TOTAL KATEGORI -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>@formatNumber($totalCategories)</h3>
                <p>Total Kategori</p>
            </div>

            <i class="small-box-icon bi bi-tags"></i>

            <a href="{{ route('admin.categories.index') }}"
                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Lihat Kategori
                <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <!-- TOTAL BARANG -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>@formatNumber($totalItems)</h3>
                <p>Total Jenis Barang</p>
            </div>

            <i class="small-box-icon bi bi-box-seam"></i>

            <a href="{{ route('admin.items.index') }}"
                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Lihat Barang
                <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <!-- TOTAL STOK -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-info">
            <div class="inner">
                <h3>@formatNumber($totalStock)</h3>
                <p>Total Stok Barang</p>
            </div>

            <i class="small-box-icon bi bi-boxes"></i>

            <a href="{{ route('admin.items.index') }}"
                class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                Lihat Stok
                <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <!-- PEMINJAMAN PENDING -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>@formatNumber($pendingLoans)</h3>
                <p>Menunggu Persetujuan</p>
            </div>

            <i class="small-box-icon bi bi-clock-history"></i>

            <a href="{{ route('admin.loans.index') }}"
                class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                Lihat Pengajuan
                <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

</div>

<!-- ANALITIK DASHBOARD -->
<div class="mt-4 mb-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-pie-chart me-2"></i>
                Analitik Inventaris
            </h4>

            <p class="text-body-secondary mb-0">
                Statistik peminjaman dan kondisi barang inventaris.
            </p>
        </div>

        <!-- PILIHAN PERIODE -->
        <div>
            <label for="dashboardAnalyticsPeriod" class="form-label fw-semibold mb-1">
                Periode Analitik
            </label>

            <select
                id="dashboardAnalyticsPeriod"
                class="form-select"
                style="min-width: 210px;"
            >
                <option value="last_month" selected>
                    1 Bulan Terakhir
                </option>

                <option value="total">
                    Total Keseluruhan
                </option>
            </select>
        </div>

    </div>

</div>

<div class="row">

    <!-- 1. BARANG PALING SERING DIPINJAM -->
    <div class="col-xl-6 col-12 mb-4">
        <div class="card h-100 shadow-sm">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-trophy me-2"></i>
                    Barang Paling Sering Dipinjam
                </h3>
            </div>

            <div class="card-body">

                <div style="height: 320px;">
                    <canvas
                        id="itemBorrowChart"
                        data-dashboard-chart='@json($itemBorrowChartConfig)'>
                    </canvas>
                </div>

                <p class="text-body-secondary small mt-3 mb-0">
                    Menampilkan maksimal lima barang berdasarkan jumlah unit
                    yang benar-benar telah diserahkan kepada peminjam.
                </p>

            </div>
        </div>
    </div>

    <!-- 2. KONDISI BARANG -->
    <div class="col-xl-6 col-12 mb-4">
        <div class="card h-100 shadow-sm">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Kondisi Barang
                </h3>
            </div>

            <div class="card-body">

                <div style="height: 320px;">
                    <canvas
                        id="conditionChart"
                        data-dashboard-chart='@json($conditionChartConfig)'>
                    </canvas>
                </div>

                <p class="text-body-secondary small mt-3 mb-0">
                    Berdasarkan jumlah unit barang yang tercatat dalam
                    transaksi pengembalian dengan kondisi bagus, rusak,
                    atau hilang.
                </p>

            </div>
        </div>
    </div>

</div>

<!-- PEMINJAMAN TERBARU -->
<div class="card mt-2">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-clock-history me-2"></i>
            Peminjaman Terbaru
        </h3>

        <div class="card-tools">
            <a href="{{ route('admin.loans.index') }}" class="btn btn-sm btn-primary">
                Lihat Semua
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Peminjaman</th>
                        <th>Peminjam</th>
                        <th>Jumlah Jenis Barang</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($latestLoans as $loan)

                        <tr>
                            <td>@formatNumber($loop->iteration)</td>

                            <td>
                                <strong>{{ $loan->loan_code }}</strong>
                            </td>

                            <td>
                                {{ $loan->user->name }}
                            </td>

                            <td>
                                @formatNumber($loan->details_count) jenis
                            </td>

                            <td>
                                @formatDate($loan->loan_date)
                            </td>

                            <td>
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-warning text-dark',
                                        'approved' => 'bg-primary',
                                        'rejected' => 'bg-danger',
                                        'partially_issued' => 'bg-info text-dark',
                                        'borrowed' => 'bg-success',
                                        'partially_returned' => 'bg-info text-dark',
                                        'returned' => 'bg-secondary',
                                        'cancelled' => 'bg-dark',
                                    ];

                                    $statusLabels = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'partially_issued' => 'Diserahkan Sebagian',
                                        'borrowed' => 'Dipinjam',
                                        'partially_returned' => 'Dikembalikan Sebagian',
                                        'returned' => 'Dikembalikan',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                @endphp

                                <span class="badge {{ $statusClasses[$loan->status] ?? 'bg-secondary' }}">
                                    {{ $statusLabels[$loan->status] ?? $loan->status }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.loans.show', $loan) }}"
                                    class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox fs-2 text-secondary"></i>
                                <p class="mb-0 mt-2">
                                    Belum ada data peminjaman.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection
