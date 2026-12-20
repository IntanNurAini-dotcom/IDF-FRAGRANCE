<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $imageRule = $this->isMethod('post')
            ? 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
            : 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';

        return [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'size' => 'required|string|max:50',
            'description' => 'required|string',
            'top_notes' => 'nullable|string|max:255',
            'middle_notes' => 'nullable|string|max:255',
            'base_notes' => 'nullable|string|max:255',
            'shopee_url' => [
                'nullable',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $scheme = strtolower((string) parse_url((string) $value, PHP_URL_SCHEME));
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));

                    if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
                        $fail('Link Shopee harus berupa tautan URL http atau https yang valid.');
                        return;
                    }

                    $isValidShopeeHost = $host === 'shopee.co.id'
                        || str_ends_with($host, '.shopee.co.id')
                        || in_array($host, ['shope.ee', 'shp.ee', 'id.shp.ee'], true);

                    if (!$isValidShopeeHost) {
                        $fail('Link Shopee harus berasal dari domain shopee.co.id, shope.ee, shp.ee, atau id.shp.ee.');
                    }
                },
            ],
            'image' => $imageRule,
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom Indonesian error messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wewangian wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid dalam sistem.',
            'price.required' => 'Harga produk wewangian wajib diisi.',
            'price.numeric' => 'Harga produk harus berupa angka nominal yang valid.',
            'price.min' => 'Harga produk tidak boleh bernilai negatif.',
            'stock.required' => 'Jumlah stok botol produk wajib diisi.',
            'stock.integer' => 'Stok produk harus berupa bilangan bulat.',
            'stock.min' => 'Stok produk tidak boleh bernilai negatif.',
            'size.required' => 'Ukuran botol produk wajib diisi (misal: 50 ml atau 100 ml).',
            'description.required' => 'Deskripsi daya pikat dan karakter aroma produk wajib diisi.',
            'shopee_url.url' => 'Format Link Shopee tidak valid. Pastikan diawali https://.',
            'shopee_url.max' => 'Link Shopee maksimal 500 karakter.',
            'image.required' => 'Foto produk wajib diunggah.',
            'image.image' => 'Berkas yang diunggah harus berupa file gambar.',
            'image.mimes' => 'Format foto harus berupa JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran berkas foto produk maksimal adalah 2 MB.',
        ];
    }
}
