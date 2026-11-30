
@extends('layouts.admin')

@section('title', 'Data Pengguna Terhapus')
@section('page-heading', 'Data Pengguna Terhapus')
@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.users.index') }}">Pengguna</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        Data Pengguna Terhapus
    </li>
@endsection
@section('content')

{{-- Header halaman --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-trash text-danger me-2"></i>
                            Data Pengguna Terhapus
                        </h4>

                        <p class="text-body-secondary mb-0">
                            Daftar akun pengguna yang telah dihapus.
                            Kamu dapat memulihkan akun melalui halaman ini.
                        </p>
                    </div>

                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('admin.users.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Notifikasi --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}

    <button type="button" class="btn-close"
        data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-circle-fill me-2"></i>
    {{ session('error') }}

    <button type="button" class="btn-close"
        data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if ($errors->has('user'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-circle-fill me-2"></i>
    {{ $errors->first('user') }}

    <button type="button" class="btn-close"
        data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- Daftar pengguna terhapus --}}
<div class="card shadow-sm">

    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title fw-bold mb-1">
                    <i class="bi bi-archive text-danger me-2"></i>
                    Daftar Pengguna Terhapus
                </h5>

                <small class="text-body-secondary">
                    Pengguna yang dihapus menggunakan fitur Soft Delete.
                </small>
            </div>

            <span class="badge text-bg-secondary">
                @formatNumber($users->total()) Pengguna
            </span>
        </div>
    </div>

    <div class="card-body">

        {{-- Form pencarian --}}
        <form action="{{ route('admin.users.trashed') }}"
            method="GET" class="mb-4">

            <div class="row g-2">

                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Cari nama atau email pengguna..." autofocus>
                    </div>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>
                </div>

                <div class="col-auto">
                    <a href="{{ route('admin.users.trashed') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>

        {{-- Tabel pengguna terhapus --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th class="text-center" width="60">No.</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Tanggal Dihapus</th>
                        <th class="text-center" width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td class="text-center">
                            @formatNumber($users->firstItem() + $loop->index)
                        </td>

                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-danger bg-opacity-10
                                    text-danger d-flex align-items-center
                                    justify-content-center me-2"
                                    style="width: 38px; height: 38px;">

                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <span class="fw-semibold">
                                    {{ $user->name }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <span class="text-body-secondary">
                                {{ $user->email }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if ($user->role === 'admin')
                                <span class="badge text-bg-primary">
                                    <i class="bi bi-shield-check me-1"></i>
                                    Admin
                                </span>
                            @else
                                <span class="badge text-bg-info">
                                    <i class="bi bi-person me-1"></i>
                                    User
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            @formatDateTime($user->deleted_at)
                        </td>

                        <td>
                            <div class="d-flex justify-content-center">

                                <form
                                    action="{{ route('admin.users.restore', $user->id) }}"
                                    method="POST"
                                    class="js-confirm-restore"
                                    data-confirm-title="Pulihkan Pengguna?"
                                    data-confirm-text="Akun {{ $user->name }} akan diaktifkan kembali dan dapat login ke sistem."
                                    data-confirm-button="Ya, Pulihkan">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="btn btn-sm btn-outline-success"
                                        title="Pulihkan pengguna">

                                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                                        Restore
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-trash display-4 text-body-secondary"></i>

                            <h6 class="fw-semibold mt-3">
                                Tidak Ada Data Terhapus
                            </h6>

                            <p class="text-body-secondary mb-0">
                                @if (request('search'))
                                    Tidak ditemukan pengguna yang sesuai
                                    dengan pencarian.
                                @else
                                    Belum ada pengguna yang dihapus.
                                @endif
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- Pagination --}}
    @if ($users->hasPages())
    <div class="card-footer">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif

</div>

@endsection
