<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Pengaturan Tema -->
    <script>
    (() => {
        const savedTheme = localStorage.getItem('inventaris-theme');
        const theme = savedTheme === 'dark' ? 'dark' : 'light';

        document.documentElement.setAttribute('data-bs-theme', theme);
    })();
    </script>
    <title>@yield('title', 'Dashboard Admin') - Inventaris Sekolah</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- AdminLTE CSS dan JavaScript -->
    @vite([
    'resources/css/admin.css',
    'resources/js/admin.js'
    ])

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <!-- NAVBAR -->
        <nav class="app-header navbar navbar-expand bg-body">

            <div class="container-fluid">

                <!-- Tombol Sidebar -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>

                <!-- Informasi Pengguna dan Pengaturan Tema -->

<!-- Dropdown Profil Pengguna -->
<ul class="navbar-nav ms-auto">

    <li class="nav-item dropdown">

        <!-- Tombol Dropdown -->
        <button
            class="nav-link dropdown-toggle d-flex align-items-center gap-2"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            style="border: none; background: transparent;"
        >

            <!-- Foto Profil -->
            @if (auth()->user()->profile_photo_path)
                <img
                    src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                    alt="Foto Profil"
                    class="rounded-circle"
                    style="width: 36px; height: 36px; object-fit: cover;"
                >
            @else
                <span
                    class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center"
                    style="width: 36px; height: 36px;"
                >
                    <i class="bi bi-person-fill text-white"></i>
                </span>
            @endif

            <!-- Nama Pengguna -->
            <span class="d-none d-md-inline">
                {{ auth()->user()->name }}
            </span>

        </button>

        <!-- Isi Dropdown -->
        <ul class="dropdown-menu dropdown-menu-end shadow">

            <!-- Informasi Akun -->
            <li>
                <div class="dropdown-item-text">
                    <div class="fw-semibold">
                        {{ auth()->user()->name }}
                    </div>

                    <small class="text-muted">
                        {{ auth()->user()->email }}
                    </small>
                </div>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <!-- Settings -->
            <li>
                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                    <i class="bi bi-gear me-2"></i>
                    Settings
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <!-- Pengaturan Tema -->
            <li>
                <button
                    type="button"
                    id="theme-toggle"
                    class="dropdown-item"
                    title="Ganti tema"
                >
                    <i id="theme-icon" class="bi bi-moon-stars me-2"></i>
                    <span id="theme-label">Dark Mode</span>
                </button>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <!-- Logout -->
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>
            </li>

        </ul>

    </li>

</ul>


            </div>
        </nav>

        <!-- SIDEBAR -->
        <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

            <!-- Brand -->
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="brand-link text-decoration-none">

                    <i class="bi bi-building me-2"></i>

                    <span class="brand-text fw-light">
                        Inventaris Sekolah
                    </span>
                </a>
            </div>

            <!-- Sidebar Menu -->
            <div class="sidebar-wrapper">

                <nav class="mt-2">

                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">

                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}"
                                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <!-- Master Data -->
                        <li class="nav-header">DATA BARANG</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.categories.index') }}"
                                class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-tags"></i>
                                <p>Kategori Barang</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.items.index') }}"
                                class="nav-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-box-seam"></i>
                                <p>Data Barang</p>
                            </a>
                        </li>

                        <!-- Transaksi -->
                        <li class="nav-header">TRANSAKSI</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.loans.index') }}"
                                class="nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-clipboard-check"></i>
                                <p>Peminjaman</p>
                            </a>
                        </li>

                        <!-- Pengembalian diproses melalui detail peminjaman -->
                        <li class="nav-item">
                            <a href="{{ route('admin.returns.index') }}"
                                class="nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-arrow-return-left"></i>
                                <p>Pengembalian</p>
                            </a>
                        </li>

                        <!-- Menu activity log -->
                        <li class="nav-item">
                            <a href="{{ route('admin.activity-logs.index') }}"
                                class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-clock-history"></i>
                                <p>Activity Log</p>
                            </a>
                        </li>

                        <!-- Laporan -->
                        <li class="nav-header">LAPORAN</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.reports.index') }}"
                                class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-file-earmark-pdf"></i>
                                <p>Laporan</p>
                            </a>
                        </li>

                        <!-- Manajemen Akun User -->
                        <li class="nav-header">LAINNYA</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}"
                                class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-people"></i>
                                <p>Manajemen Pengguna</p>
                            </a>
                        </li>

                        <!-- Akun -->
                        <li class="nav-header">AKUN</li>

                        <li class="nav-item">
                            <a href="{{ route('profile.edit') }}"
                                class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-person-circle"></i>
                                <p>Profil</p>
                            </a>
                        </li>

                    </ul>

                </nav>

            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="app-main">

            <!-- Judul Halaman  -->
            <div class="app-content-header">
                <div class="container-fluid">

                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h3 class="mb-0">
                                @yield('page-heading', 'Dashboard Admin')
                            </h3>
                        </div>

                        @hasSection('breadcrumbs')
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-end mb-0">
                                    @yield('breadcrumbs')
                                </ol>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Isi Halaman -->
            <div class="app-content">

                <div class="container-fluid">

                    @yield('content')

                </div>

            </div>

        </main>

        <!-- FOOTER -->
        <footer class="app-footer">

            <strong>
                Sistem Informasi Inventaris Sekolah
            </strong>

        </footer>

    </div>

    @stack('scripts')

</body>

</html>