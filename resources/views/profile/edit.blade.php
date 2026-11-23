
@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('title', 'Profil Saya')

@section('page-heading', 'Profil Saya')

@section('content')

<div class="row">
    <div class="col-lg-8">

        {{-- Informasi Profil --}}
        <div class="card card-primary card-outline mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-person-circle me-2"></i>
                    Informasi Profil
                </h3>
            </div>

            <div class="card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Pembaruan Password --}}
        <div class="card card-secondary card-outline mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-shield-lock me-2"></i>
                    Keamanan Akun
                </h3>
            </div>

            <div class="card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

    </div>

    {{-- Ringkasan Akun --}}
    <div class="col-lg-4">
        <div class="card card-outline card-primary">
            <div class="card-body text-center">

                @if ($user->profile_photo_path)
                    <img
                        src="{{ asset('storage/' . $user->profile_photo_path) }}"
                        alt="Foto Profil"
                        class="rounded-circle img-fluid mb-3"
                        style="width: 130px; height: 130px; object-fit: cover;"
                    >
                @else
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width: 130px; height: 130px;">
                        <i class="bi bi-person-fill text-white" style="font-size: 4rem;"></i>
                    </div>
                @endif

                <h4 class="mb-1">{{ $user->name }}</h4>

                <p class="text-muted mb-2">{{ $user->email }}</p>

                <span class="badge {{ $user->role === 'admin' ? 'text-bg-primary' : 'text-bg-success' }}">
                    {{ ucfirst($user->role) }}
                </span>

                <hr>

                <p class="text-muted small mb-0">
                    Bergabung sejak
                    {{ $user->created_at->translatedFormat('d F Y') }}
                </p>

            </div>
        </div>
    </div>
</div>

@endsection
