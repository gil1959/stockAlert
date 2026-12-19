<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOwner() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:50', 'unique:items,sku'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:20'],
            'initial_stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sku.required' => 'Kode SKU wajib diisi.',
            'sku.unique' => 'Kode SKU sudah digunakan oleh barang lain.',
            'name.required' => 'Nama barang wajib diisi.',
            'unit.required' => 'Satuan barang wajib diisi.',
            'initial_stock.required' => 'Stok awal wajib diisi.',
            'initial_stock.integer' => 'Stok awal harus berupa angka bulat.',
            'initial_stock.min' => 'Stok awal tidak boleh kurang dari 0.',
            'min_stock.required' => 'Batas minimum wajib diisi.',
            'min_stock.integer' => 'Batas minimum harus berupa angka bulat.',
            'min_stock.min' => 'Batas minimum tidak boleh kurang dari 0.',
        ];
    }
}
