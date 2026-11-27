
<form
    method="POST"
    action="{{ route('profile.update') }}"
    enctype="multipart/form-data"
>
    @csrf
    @method('PATCH')

    {{-- Foto Profil --}}
    <div class="mb-4">
        <label class="form-label fw-semibold">Foto Profil</label>

        <div class="d-flex align-items-center gap-3 flex-wrap">

            @if ($user->profile_photo_path)
                <img
                    src="{{ asset('storage/' . $user->profile_photo_path) }}"
                    alt="Foto Profil"
                    class="rounded-circle"
                    style="width: 90px; height: 90px; object-fit: cover;"
                >
            @else
                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center"
                     style="width: 90px; height: 90px;">
                    <i class="bi bi-person-fill text-white fs-1"></i>
                </div>
            @endif

            <div class="flex-grow-1">
                <input
                    type="file"
                    name="profile_photo"
                    id="profile_photo"
                    class="form-control @error('profile_photo') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small class="form-text text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>

                @error('profile_photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    <hr>

    {{-- Nama Depan dan Nama Belakang --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="first_name" class="form-label">
                Nama Depan <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="first_name"
                id="first_name"
                class="form-control @error('first_name') is-invalid @enderror"
                placeholder="Masukkan nama depan"
                value="{{ old('first_name', $user->first_name) }}"
                maxlength="100"
                required
            >

            @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="last_name" class="form-label">
                Nama Belakang <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="last_name"
                id="last_name"
                class="form-control @error('last_name') is-invalid @enderror"
                placeholder="Masukkan nama belakang"
                value="{{ old('last_name', $user->last_name) }}"
                maxlength="100"
                required
            >

            @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label for="email" class="form-label">
            Email <span class="text-danger">*</span>
        </label>

        <input
            type="email"
            name="email"
            id="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email) }}"
            placeholder="Contoh: nama@email.com"
            required
        >

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    {{-- Tanggal Lahir --}}
    <div class="mb-3">
        <label for="birthday" class="form-label">Tanggal Lahir</label>

        <input
            type="date"
            name="birthday"
            id="birthday"
            class="form-control @error('birthday') is-invalid @enderror"
            value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}"
            max="{{ now()->format('Y-m-d') }}"
        >

        @error('birthday')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

 {{-- Jenis Kelamin --}}
    <div class="mb-4">
        <label for="gender" class="form-label">Jenis Kelamin</label>

        <select
            name="gender"
            id="gender"
            class="form-select @error('gender') is-invalid @enderror"
        >
            <option value="">Pilih jenis kelamin</option>

            <option value="male"
                @selected(old('gender', $user->gender) === 'male')>
                Laki-laki
            </option>

            <option value="female"
                @selected(old('gender', $user->gender) === 'female')>
                Perempuan
            </option>

            <option value="prefer_not_to_say"
                @selected(old('gender', $user->gender) === 'prefer_not_to_say')>
                Memilih untuk tidak menyebutkan
            </option>
        </select>

        @error('gender')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Tombol Simpan --}}
    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i>
            Simpan Perubahan
        </button>

        @if (session('success'))
            <span class="text-success">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('success') }}
            </span>
        @endif
    </div> 

</form> 
