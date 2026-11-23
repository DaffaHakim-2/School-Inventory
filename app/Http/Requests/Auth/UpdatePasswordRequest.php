<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna diizinkan mengirim permintaan.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Menentukan aturan validasi password.
     */
    public function rules(): array
    {
        return [
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                Password::defaults(),
                'confirmed',
            ],
        ];
    }

    /**
     * Menentukan pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',

            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ];
    }

    /**
     * Menentukan nama atribut untuk pesan validasi.
     */
    public function attributes(): array
    {
        return [
            'current_password' => 'password saat ini',
            'password' => 'password baru',
        ];
    }

    /**
     * Mempertahankan error bag dari implementasi Breeze.
     */
    protected $errorBag = 'updatePassword';
}
