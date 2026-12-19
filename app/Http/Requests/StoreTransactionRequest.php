<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'item_id' => [
                'required',
                'integer',
                Rule::exists('items', 'id')->whereNull('deleted_at'),
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
            'transacted_at' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_id.required' => 'Silakan pilih barang terlebih dahulu.',
            'item_id.exists' => 'Barang tidak ditemukan atau sudah dihapus.',
            'quantity.required' => 'Jumlah transaksi wajib diisi.',
            'quantity.integer' => 'Jumlah transaksi harus berupa angka bulat.',
            'quantity.min' => 'Jumlah transaksi harus lebih dari nol.',
            'transacted_at.required' => 'Tanggal dan waktu transaksi wajib diisi.',
            'transacted_at.date' => 'Format tanggal transaksi tidak valid.',
        ];
    }
}
