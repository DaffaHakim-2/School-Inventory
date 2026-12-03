<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexLoanRequest extends FormRequest
{
    /**
     * Hanya Admin yang dapat menggunakan filter peminjaman.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * Aturan validasi filter status peminjaman.
     *
     * Status kosong berarti menampilkan semua peminjaman.
     */
    public function rules(): array
    {
        return [
            'status' => [
                'nullable',
                'string',
                Rule::in([
                    'pending',
                    'returned',
                ]),
            ],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'status.in' => 'Filter status peminjaman tidak valid.',
            'status.string' => 'Filter status harus berupa teks.',
        ];
    }

    /**
     * Nama atribut untuk pesan validasi.
     */
    public function attributes(): array
    {
        return [
            'status' => 'status peminjaman',
        ];
    }
}