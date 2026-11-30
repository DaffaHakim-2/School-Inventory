@extends('layouts.user')

@section('title', 'Ajukan Peminjaman')

@section('page-heading', 'Ajukan Peminjaman')
@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('user.loans.index') }}">Riwayat Peminjaman</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        Ajukan Peminjaman
    </li>
@endsection

@section('content')

@php
$oldItems = old('items', [
['item_id' => '', 'quantity_requested' => 1]
]);

// Mencegah indeks baris baru bertabrakan dengan indeks old input.
$nextIndex = count($oldItems) > 0
? max(array_keys($oldItems)) + 1
: 0;
@endphp

{{-- Informasi halaman --}}
<div class="mb-4">
    <p class="text-body-secondary mb-0">
        Lengkapi informasi peminjaman dan pilih barang yang ingin
        kamu pinjam dari inventaris sekolah.
    </p>
</div>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>
    {{ session('success') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <div class="fw-semibold mb-2">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Pengajuan belum dapat dikirim. Periksa kembali data berikut:
    </div>

    <ul class="mb-0 ps-4">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif


@if ($items->isEmpty())

{{-- Kondisi tidak ada barang --}}
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5">

        <div class="mb-3">
            <i class="bi bi-box-seam text-body-secondary" style="font-size: 64px;"></i>
        </div>

        <h5 class="fw-bold">Belum Ada Barang Tersedia</h5>

        <p class="text-body-secondary mb-4">
            Saat ini belum ada barang dengan stok tersedia
            untuk dipinjam.
        </p>

        <a href="{{ route('user.loans.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-clock-history me-1"></i>
            Lihat Riwayat Peminjaman
        </a>

    </div>
</div>

@else

<form action="{{ route('user.loans.store') }}" method="POST">
    @csrf

    {{-- Informasi Peminjaman --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-body py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-calendar-check text-primary me-2"></i>
                Informasi Peminjaman
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row g-3">

                {{-- Tanggal Peminjaman --}}
                <div class="col-md-6">
                    <label for="loan_date" class="form-label fw-semibold">
                        Tanggal Peminjaman
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="loan_date" id="loan_date"
                        value="{{ old('loan_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required
                        class="form-control @error('loan_date') is-invalid @enderror">

                    @error('loan_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Tanggal pengajuan peminjaman barang.
                    </div>
                </div>

                {{-- Rencana Pengembalian --}}
                <div class="col-md-6">
                    <label for="planned_return_date" class="form-label fw-semibold">
                        Rencana Tanggal Pengembalian
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="planned_return_date" id="planned_return_date"
                        value="{{ old('planned_return_date') }}" required
                        class="form-control @error('planned_return_date') is-invalid @enderror">

                    @error('planned_return_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Perkiraan tanggal barang akan dikembalikan.
                    </div>
                </div>

            </div>

        </div>
    </div>


    {{-- Daftar Barang --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-body py-3">
            <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-box-seam text-primary me-2"></i>
                        Barang yang Dipinjam
                    </h5>

                    <small class="text-body-secondary">
                        Pilih satu atau beberapa jenis barang.
                    </small>
                </div>

                <button type="button" id="add-item" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Barang
                </button>

            </div>
        </div>


        <div class="card-body p-4">

            <div class="alert alert-info d-flex align-items-start gap-2">
                <i class="bi bi-info-circle fs-5"></i>

                <div>
                    <strong>Informasi stok</strong>
                    <div class="small">
                        Jumlah barang yang diminta tidak boleh melebihi
                        stok tersedia. Persetujuan jumlah akhir dilakukan
                        oleh Admin.
                    </div>
                </div>
            </div>


            <div id="item-container" class="d-flex flex-column gap-3">

                @foreach ($oldItems as $index => $oldItem)

                <div class="item-row border rounded-3 p-3">

                    {{-- Header Baris --}}
                    <div class="d-flex justify-content-between
                                align-items-center mb-3">

                        <h6 class="fw-bold mb-0">
                            <span class="badge text-bg-primary me-2">
                                <span class="row-number">
                                    @formatNumber($loop->iteration)
                                </span>
                            </span>

                            Barang yang Dipinjam
                        </h6>

                        <button type="button" class="btn btn-sm btn-outline-danger remove-item">

                            <i class="bi bi-trash me-1"></i>
                            Hapus
                        </button>

                    </div>


                    <div class="row g-3">

                        {{-- Pilih Barang --}}
                        <div class="col-md-8">

                            <label class="form-label fw-semibold">
                                Pilih Barang
                                <span class="text-danger">*</span>
                            </label>

                            <select name="items[{{ $index }}][item_id]" autofocus
                                class="form-select item-select @error(" items.$index.item_id") is-invalid @enderror" required>

                                <option value="">
                                    -- Pilih Barang --
                                </option>

                                @foreach ($items as $item)

                                <option value="{{ $item->id }}" data-stock="{{ $item->stock }}"
                                    {{ (string) ($oldItem['item_id'] ?? '') === (string) $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                    ({{ $item->code }})
                                    - {{ $item->category->name }}
                                </option>

                                @endforeach

                            </select>

                            @error("items.$index.item_id")
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <div class="form-text stock-info">
                                Pilih barang untuk melihat stok tersedia.
                            </div>

                        </div>


                        {{-- Jumlah Barang --}}
                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                Jumlah yang Dipinjam
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="items[{{ $index }}][quantity_requested]"
                                value="{{ $oldItem['quantity_requested'] ?? 1 }}"
                                min="1" required
                                placeholder="Masukkan jumlah barang"
                                class="form-control quantity-input @error(" items.$index.quantity_requested") is-invalid
                                @enderror">

                            @error("items.$index.quantity_requested")
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            <div class="small text-body-secondary mt-3">
                <i class="bi bi-lightbulb me-1"></i>
                Kamu dapat menambahkan beberapa jenis barang dalam
                satu pengajuan.
            </div>

        </div>
    </div>


    {{-- Tujuan Peminjaman --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-body py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-chat-left-text text-primary me-2"></i>
                Tujuan Peminjaman
            </h5>
        </div>

        <div class="card-body p-4">

            <label for="purpose" class="form-label fw-semibold">
                Keterangan Tujuan
            </label>

            <textarea name="purpose" id="purpose" rows="4" maxlength="1000"
                placeholder="Jelaskan tujuan penggunaan barang yang ingin dipinjam..."
                class="form-control @error('purpose') is-invalid @enderror">{{ old('purpose') }}</textarea>

            @error('purpose')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="form-text">
                Maksimal 1.000 karakter. Bagian ini bersifat opsional.
            </div>

        </div>
    </div>


    {{-- Tombol Aksi --}}
    <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

        <a href="{{ route('user.loans.index') }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Batal
        </a>

        <button type="submit" class="btn btn-primary">

            <i class="bi bi-send me-1"></i>
            Kirim Pengajuan
        </button>

    </div>

</form>


{{-- Template Barang Tambahan --}}
<template id="item-template">

    <div class="item-row border rounded-3 p-3">

        <div class="d-flex justify-content-between
                align-items-center mb-3">

            <h6 class="fw-bold mb-0">
                <span class="badge text-bg-primary me-2">
                    <span class="row-number"></span>
                </span>

                Barang yang Dipinjam
            </h6>

            <button type="button" class="btn btn-sm btn-outline-danger remove-item">

                <i class="bi bi-trash me-1"></i>
                Hapus
            </button>

        </div>


        <div class="row g-3">

            <div class="col-md-8">

                <label class="form-label fw-semibold">
                    Pilih Barang
                    <span class="text-danger">*</span>
                </label>

                <select name="items[__INDEX__][item_id]" class="form-select item-select" required>

                    <option value="">
                        -- Pilih Barang --
                    </option>

                    @foreach ($items as $item)

                    <option value="{{ $item->id }}" data-stock="{{ $item->stock }}">
                        {{ $item->name }}
                        ({{ $item->code }})
                        - {{ $item->category->name }}
                    </option>

                    @endforeach

                </select>

                <div class="form-text stock-info">
                    Pilih barang untuk melihat stok tersedia.
                </div>

            </div>


            <div class="col-md-4">

                <label class="form-label fw-semibold">
                    Jumlah yang Dipinjam
                    <span class="text-danger">*</span>
                </label>

                <input type="number" name="items[__INDEX__][quantity_requested]"
                    value="1" min="1" required
                    placeholder="Masukkan jumlah barang"
                    class="form-control quantity-input">
            </div>

        </div>

    </div>

</template>

@endif

@endsection


@push('scripts')
@if (!$items->isEmpty())
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('item-container');
    const addButton = document.getElementById('add-item');
    const template = document.getElementById('item-template');
    const numberFormatter = new Intl.NumberFormat('id-ID');

    let nextIndex = {{$nextIndex}};

if (!container || !addButton || !template) {
    console.error('Elemen formulir peminjaman tidak ditemukan.');
    return;
}

function updateRows() {
    const rows = container.querySelectorAll('.item-row');

    rows.forEach((row, index) => {
        row.querySelector('.row-number').textContent =
            numberFormatter.format(index + 1);

        const select = row.querySelector('.item-select');
        const quantityInput = row.querySelector('.quantity-input');
        const stockInfo = row.querySelector('.stock-info');

        const selectedOption = select.options[select.selectedIndex];

        if (select.value) {
            const stock = Number(selectedOption.dataset.stock);

            stockInfo.textContent =
                `Stok tersedia: ${numberFormatter.format(stock)} unit`;
            quantityInput.max = stock;
        } else {
            stockInfo.textContent = 'Pilih barang untuk melihat stok tersedia.';
            quantityInput.removeAttribute('max');
        }
    });

    const selects = [...container.querySelectorAll('.item-select')];

    selects.forEach(select => {
        const selectedByOthers = selects
            .filter(other => other !== select)
            .map(other => other.value)
            .filter(value => value !== '');

        [...select.options].forEach(option => {
            option.disabled =
                option.value !== '' &&
                selectedByOthers.includes(option.value);
        });
    });

    container.querySelectorAll('.remove-item').forEach(button => {
        button.disabled = rows.length === 1;
    });
}

// Tambah barang.
addButton.addEventListener('click', function() {
    const newRow = template.innerHTML.replaceAll('__INDEX__', nextIndex);

    container.insertAdjacentHTML('beforeend', newRow);

    nextIndex++;
    updateRows();
});

// Hapus barang.
container.addEventListener('click', function(event) {
    const removeButton = event.target.closest('.remove-item');

    if (!removeButton) return;

    if (container.querySelectorAll('.item-row').length <= 1) return;

    removeButton.closest('.item-row').remove();

    updateRows();
});

// Perubahan pilihan barang.
container.addEventListener('change', function(event) {
    if (event.target.classList.contains('item-select')) {
        updateRows();
    }
});

updateRows();
});
</script>
@endif
@endpush