@extends('layouts.admin')

@section('title', 'Kategori Terhapus')
@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.categories.index') }}">Kategori</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        Kategori Terhapus
    </li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Kategori Terhapus</h1>
            <p class="text-muted mb-0">
                Daftar kategori yang telah dihapus dan dapat dipulihkan.
            </p>
        </div>

        <a href="{{ route('admin.categories.index') }}"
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
            <form action="{{ route('admin.categories.trashed') }}"
                  method="GET">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama kategori..."
                           value="{{ request('search') }}" autofocus>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('admin.categories.trashed') }}"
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
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Dihapus</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                @formatNumber($categories->firstItem() + $loop->index)
                            </td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>
                                @formatDateTime($category->deleted_at)
                            </td>
                            <td>
                                <form
                                    action="{{ route('admin.categories.restore', $category->id) }}"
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
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada kategori yang terhapus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="card-footer">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
