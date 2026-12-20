<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AromaStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'reviewer_name' => 'required|string|max:100',
            'title' => 'required|string|max:150',
            'scent_mood' => 'nullable|string|max:80',
            'product_id' => 'nullable|exists:products,id',
            'youtube_url' => [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $scheme = strtolower((string) parse_url((string) $value, PHP_URL_SCHEME));
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));

                    $validHost = in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true);
                    $hasVideoId = (bool) preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~i', (string) $value);

                    if (!in_array($scheme, ['http', 'https'], true) || !$validHost || !$hasVideoId) {
                        $fail('Link YouTube harus berupa tautan video atau Shorts YouTube yang valid (youtube.com atau youtu.be).');
                    }
                },
            ],
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'reviewer_name.required' => 'Nama atau handle reviewer wajib diisi.',
            'reviewer_name.max' => 'Nama atau handle reviewer maksimal 100 karakter.',
            'title.required' => 'Judul singkat cerita aroma wajib diisi.',
            'title.max' => 'Judul singkat maksimal 150 karakter.',
            'product_id.exists' => 'Produk yang ditautkan tidak ditemukan.',
            'youtube_url.required' => 'Link video YouTube wajib diisi.',
            'youtube_url.url' => 'Format link YouTube tidak valid.',
            'youtube_url.max' => 'Link YouTube maksimal 500 karakter.',
            'thumbnail.image' => 'Foto background kartu harus berupa gambar.',
            'thumbnail.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran foto background maksimal 2 MB.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil tidak boleh negatif.',
        ];
    }
}
