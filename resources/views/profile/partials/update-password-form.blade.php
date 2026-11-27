
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    <p class="text-muted mb-4">
        Gunakan password yang kuat untuk menjaga keamanan akun.
    </p>

    <div class="mb-3">
        <label for="update_password_current_password" class="form-label">
            Password Saat Ini
        </label>

        <input
            type="password"
            name="current_password"
            id="update_password_current_password"
            class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
            placeholder="Masukkan password saat ini"
            autocomplete="current-password"
            required
        >

        @error('current_password', 'updatePassword')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="update_password_password" class="form-label">
            Password Baru
        </label>

        <input
            type="password"
            name="password"
            id="update_password_password"
            class="form-control @error('password', 'updatePassword') is-invalid @enderror"
            placeholder="Masukkan password baru"
            autocomplete="new-password"
            required
        >

        @error('password', 'updatePassword')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="update_password_password_confirmation" class="form-label">
            Konfirmasi Password Baru
        </label>

        <input
            type="password"
            name="password_confirmation"
            id="update_password_password_confirmation"
            placeholder="Masukkan ulang password baru"
            class="form-control"
            autocomplete="new-password"
            required
        >
    </div>

    <button type="submit" class="btn btn-secondary">
        <i class="bi bi-shield-check me-1"></i>
        Perbarui Password
    </button>

    @if (session('status') === 'password-updated')
        <span class="text-success ms-2">
            <i class="bi bi-check-circle me-1"></i>
            Password berhasil diperbarui.
        </span>
    @endif
</form>
