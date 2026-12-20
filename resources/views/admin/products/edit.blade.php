@extends('layouts.admin')

@section('title', 'Edit Produk Parfum')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    previewUrl: null,
    handleFileChange(event) {
        const file = event.target.files[0];
        if (file) {
            this.previewUrl = URL.createObjectURL(file);
        } else {
            this.previewUrl = null;
        }
    }
}">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-serif-luxury font-bold text-2xl text-pink-950">Edit Produk: {{ $product->name }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">Perbarui rincian wewangian, penyesuaian harga, stok, piramida aroma, atau ganti foto produk.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-full bg-white border border-pink-200 text-xs font-bold text-pink-700 hover:bg-pink-50 transition-all flex items-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-pink-100 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf
            @method('PUT')

            <!-- Section 1: Informasi Dasar -->
            <div class="space-y-4">
                <h3 class="font-serif-luxury font-bold text-sm text-pink-950 pb-2 border-b border-pink-100 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-pink-100 text-pink-700 flex items-center justify-center text-xs">1</span>
                    <span>Informasi Dasar Produk</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nama Produk -->
                    <div class="sm:col-span-2">
                        <label for="name" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Produk Parfum *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                            class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5 @error('name') border-rose-500 @enderror">
                        @error('name')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Kategori Fragrance *</label>
                        <select id="category_id" name="category_id" required class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5 @error('category_id') border-rose-500 @enderror">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ukuran Botol -->
                    <div>
                        <label for="size" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Ukuran Botol *</label>
                        <input type="text" id="size" name="size" value="{{ old('size', $product->size) }}" required placeholder="Contoh: 50 ml atau 100 ml"
                            class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5 @error('size') border-rose-500 @enderror">
                        @error('size')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Harga (Angka Rupiah) -->
                    <div>
                        <label for="price" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Harga Satuan (Rp) *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-400 font-bold text-xs">Rp</span>
                            <input type="number" id="price" name="price" value="{{ old('price', (int)$product->price) }}" required min="0" step="any"
                                class="w-full pl-9 pr-3 text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5 font-bold text-pink-950 @error('price') border-rose-500 @enderror">
                        </div>
                        <p class="text-[10px] text-gray-500 mt-1">Ketik harga baru (misal: 95000). Harga di halaman publik dan katalog akan langsung terupdate otomatis setelah disimpan.</p>
                        @error('price')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok Botol -->
                    <div>
                        <label for="stock" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Jumlah Stok Botol *</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                            class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5 font-bold text-gray-800 @error('stock') border-rose-500 @enderror">
                        @error('stock')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi Produk -->
                <div>
                    <label for="description" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi & Karakteristik Aroma *</label>
                    <textarea id="description" name="description" rows="3" required
                        class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-3 leading-relaxed @error('description') border-rose-500 @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Link Shopee (Opsional) -->
                <div>
                    <label for="shopee_url" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Link Shopee (Opsional)</label>
                    <input type="url" id="shopee_url" name="shopee_url" value="{{ old('shopee_url', $product->shopee_url) }}" maxlength="500"
                        placeholder="https://shopee.co.id/... atau https://id.shp.ee/..."
                        class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5 @error('shopee_url') border-rose-500 @enderror">
                    <p class="text-[10px] text-gray-500 mt-1">Salin tautan produk dari aplikasi Shopee: buka produk, tekan Bagikan, lalu Salin Tautan.</p>
                    @error('shopee_url')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section 2: Piramida Aroma (Notes) -->
            <div class="space-y-4 pt-4 border-t border-pink-100">
                <h3 class="font-serif-luxury font-bold text-sm text-pink-950 pb-2 border-b border-pink-100 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-pink-100 text-pink-700 flex items-center justify-center text-xs">2</span>
                    <span>Komposisi Piramida Aroma</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="top_notes" class="block font-bold text-pink-800 uppercase tracking-wider mb-1">Top Notes</label>
                        <input type="text" id="top_notes" name="top_notes" value="{{ old('top_notes', $product->top_notes) }}" placeholder="Contoh: Bergamot, Mandarin, Litchi"
                            class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                        <span class="text-[10px] text-gray-400 mt-1 block">Aroma 15-30 menit pertama</span>
                    </div>

                    <div>
                        <label for="middle_notes" class="block font-bold text-pink-800 uppercase tracking-wider mb-1">Middle Notes</label>
                        <input type="text" id="middle_notes" name="middle_notes" value="{{ old('middle_notes', $product->middle_notes) }}" placeholder="Contoh: Grasse Rose, Jasmine, Peony"
                            class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                        <span class="text-[10px] text-gray-400 mt-1 block">Inti aroma 2-4 jam</span>
                    </div>

                    <div>
                        <label for="base_notes" class="block font-bold text-pink-800 uppercase tracking-wider mb-1">Base Notes</label>
                        <input type="text" id="base_notes" name="base_notes" value="{{ old('base_notes', $product->base_notes) }}" placeholder="Contoh: Amber, White Musk, Vanilla"
                            class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                        <span class="text-[10px] text-gray-400 mt-1 block">Pondasi hingga 24 jam</span>
                    </div>
                </div>
            </div>

            <!-- Section 3: Foto Produk dengan Preview & Status -->
            <div class="space-y-4 pt-4 border-t border-pink-100">
                <h3 class="font-serif-luxury font-bold text-sm text-pink-950 pb-2 border-b border-pink-100 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-pink-100 text-pink-700 flex items-center justify-center text-xs">3</span>
                    <span>Upload Foto Produk & Pengaturan Status</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                    <!-- Foto Saat Ini & Upload Foto Baru -->
                    <div class="space-y-3">
                        <label class="block font-bold text-gray-700 uppercase tracking-wider">Foto Produk</label>
                        
                        <div class="flex items-center gap-4">
                            <!-- Foto Saat Ini vs Preview Baru -->
                            <div class="relative flex-shrink-0">
                                <template x-if="previewUrl">
                                    <div class="w-24 h-24 rounded-2xl border-2 border-emerald-400 overflow-hidden shadow-md relative">
                                        <img :src="previewUrl" alt="Foto Baru Dipilih" class="w-full h-full object-cover">
                                        <span class="absolute bottom-0 inset-x-0 bg-emerald-700 text-white text-[8px] font-bold text-center py-0.5">Baru</span>
                                    </div>
                                </template>

                                <template x-if="!previewUrl">
                                    <div class="w-24 h-24 rounded-2xl border border-pink-200 overflow-hidden shadow-sm bg-pink-50/50 relative">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        <span class="absolute bottom-0 inset-x-0 bg-pink-950/70 text-white text-[8px] font-bold text-center py-0.5">Saat Ini</span>
                                    </div>
                                </template>
                            </div>

                            <!-- Input Ganti Foto -->
                            <div class="flex-grow space-y-1.5">
                                <input type="file" name="image" accept="image/png,image/jpeg,image/jpg,image/webp"
                                    @change="handleFileChange($event)"
                                    class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pink-100 file:text-pink-800 hover:file:bg-pink-200 cursor-pointer">
                                <p class="text-[10px] text-gray-400">Kosongkan jika tidak ingin mengubah foto. Format: JPG, JPEG, PNG, WEBP (Maksimal 2 MB).</p>
                                @error('image')
                                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Centang Status Aktif & Unggulan -->
                    <div class="space-y-3 p-4 bg-pink-50/40 rounded-2xl border border-pink-100">
                        <span class="block font-bold text-gray-700 uppercase tracking-wider text-[11px]">Visibilitas di Toko</span>
                        
                        <div class="space-y-2.5">
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                    class="mt-0.5 rounded text-pink-600 focus:ring-pink-500 border-pink-300">
                                <div>
                                    <strong class="text-xs text-pink-950 block">Status Aktif</strong>
                                    <span class="text-[10px] text-gray-500">Tampilkan produk ini di katalog dan hasil pencarian publik.</span>
                                </div>
                            </label>

                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                    class="mt-0.5 rounded text-pink-600 focus:ring-pink-500 border-pink-300">
                                <div>
                                    <strong class="text-xs text-pink-950 block">Produk Unggulan (Featured)</strong>
                                    <span class="text-[10px] text-gray-500">Tampilkan parfum ini pada bagian kurasi wewangian unggulan beranda.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-pink-100 flex flex-col sm:flex-row gap-3 justify-end items-center">
                <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs text-center transition-colors">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-2.5 rounded-full btn-pink-gold font-bold text-xs shadow-md flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Perbarui Produk</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
