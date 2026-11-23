<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui informasi profil pengguna.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validated();

        // Gabungkan nama depan dan nama belakang.
        $fullName = trim(
            $validated['first_name'] . ' ' . $validated['last_name']
        );

        // Periksa apakah email berubah.
        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        // Siapkan data profil.
        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->name = $fullName;
        $user->birthday = $validated['birthday'] ?? null;
        $user->gender = $validated['gender'] ?? null;
        $user->email = $validated['email'];

        // Simpan foto baru jika pengguna mengunggahnya.
        if ($request->hasFile('profile_photo')) {
            $oldPhoto = $user->profile_photo_path;

            $newPhoto = $request->file('profile_photo')
                ->store('profile-photos', 'public');

            if (!$newPhoto) {
                return Redirect::route('profile.edit')
                    ->with('error', 'Foto profil gagal disimpan.');
            }

            $user->profile_photo_path = $newPhoto;

            // Simpan perubahan profil terlebih dahulu.
            $user->save();

            // Hapus foto lama setelah penyimpanan berhasil.
            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } else {
            $user->save();
        }

        return Redirect::route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Method destroy dipertahankan untuk kompatibilitas Breeze.
     *
     * Penghapusan akun tidak disediakan melalui halaman profil.
     */
    public function destroy(Request $request): RedirectResponse
    {
        abort(403, 'Penghapusan akun tidak tersedia melalui halaman profil.');
    }
}
