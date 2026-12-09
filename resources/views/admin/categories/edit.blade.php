@extends('layouts.admin')

@section('title', 'Edit Kategori Fragrance')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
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
            <h2 class="font-serif-luxury font-bold text-2xl text-pink-950">Edit Kategori: {{ $category->name }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">Perbarui nama, deskripsi karakteristik, atau ganti foto sampul kategori fragrance.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-full bg-white border border-pink-200 text-xs font-bold text-pink-700 hover:bg-pink-50 transition-all flex items-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-pink-100 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div>
                <label for="name" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Kategori *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                    class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5 @error('name') border-rose-500 @enderror">
                @error('name')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi Kategori -->
            <div>
                <label for="description" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi Kategori</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-3 leading-relaxed @error('description') border-rose-500 @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto Saat Ini & Upload Foto Baru dengan Live Preview -->
            <div class="space-y-3 pt-2">
                <label class="block font-bold text-gray-700 uppercase tracking-wider">Foto / Sampul Kategori</label>
                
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
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                <span class="absolute bottom-0 inset-x-0 bg-pink-950/70 text-white text-[8px] font-bold text-center py-0.5">Saat Ini</span>
                            </div>
                        </template>
                    </div>

                    <!-- Input Ganti Foto -->
                    <div class="flex-grow space-y-1.5">
                        <input type="file" name="image" accept="image/png,image/jpeg,image/jpg,image/webp"
                            @change="handleFileChange($event)"
                            class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pink-100 file:text-pink-800 hover:file:bg-pink-200 cursor-pointer">
                        <p class="text-[10px] text-gray-400">Kosongkan jika tidak ingin mengubah foto sampul. Format: JPG, JPEG, PNG, WEBP (Maksimal 2 MB).</p>
                        @error('image')
                            <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-pink-100 flex flex-col sm:flex-row gap-3 justify-end items-center">
                <a href="{{ route('admin.categories.index') }}" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs text-center transition-colors">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-2.5 rounded-full btn-pink-gold font-bold text-xs shadow-md flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Perbarui Kategori</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
