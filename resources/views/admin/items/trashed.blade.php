@extends('layouts.admin')

@section('title', 'Barang Terhapus')

@section('page-heading')
<div>
    <h1 class="mb-1">Barang Terhapus</h1>
    <p class="text-muted mb-0">
        Daftar barang yang telah dihapus dan dapat dipulihkan.
    </p>
</div>
@endsection

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.items.index') }}">Data Barang</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        Barang Terhapus
    </li>
@endsection


@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.items.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            <form action="{{ route('admin.items.trashed') }}" method="GET">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama atau kode barang..."
                           value="{{ request('search') }}" autofocus>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('admin.items.trashed') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No.</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Tanggal Dihapus</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                @formatNumber($items->firstItem() + $loop->index)
                            </td>

                            <td>{{ $item->code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td>@formatNumber($item->stock)</td>

                            <td>
                                {{ $item->deleted_at ? \App\Support\Format::dateTime($item->deleted_at) : '-' }}
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.items.restore', $item->id) }}"
                                    method="POST"
                                    class="d-inline js-confirm-restore">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-success btn-sm">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        Pulihkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                Tidak ada barang yang terhapus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="card-footer">
                {{ $items->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
