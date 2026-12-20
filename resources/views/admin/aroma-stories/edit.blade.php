@extends('layouts.admin')

@section('title', 'Edit Cerita Aroma')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    previewUrl: null,
    handleFileChange(event) {
        const file = event.target.files[0];
        this.previewUrl = file ? URL.createObjectURL(file) : null;
    }
}">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-serif-luxury font-bold text-2xl text-pink-950">Edit Cerita Aroma</h2>
            <p class="text-xs text-gray-500 mt-0.5">Perbarui link video YouTube, judul, tautan produk, atau ganti foto background kartu.</p>
        </div>
        <a href="{{ route('admin.aroma-stories.index') }}" class="px-4 py-2 rounded-full bg-white border border-pink-200 text-xs font-bold text-pink-700 hover:bg-pink-50 transition-all flex items-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-pink-100 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.aroma-stories.update', $aromaStory->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="reviewer_name" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Nama / Handle Reviewer *</label>
                    <input type="text" id="reviewer_name" name="reviewer_name" value="{{ old('reviewer_name', $aromaStory->reviewer_name) }}" required
                        class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                    @error('reviewer_name')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="scent_mood" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Nuansa Aroma (Opsional)</label>
                    <input type="text" id="scent_mood" name="scent_mood" value="{{ old('scent_mood', $aromaStory->scent_mood) }}"
                        class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                    @error('scent_mood')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="title" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Judul / Kutipan Singkat *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $aromaStory->title) }}" required
                    class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                @error('title')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="youtube_url" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Link Video YouTube / Shorts *</label>
                <input type="url" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $aromaStory->youtube_url) }}" required
                    class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                <p class="text-[10px] text-gray-500 mt-1">Mendukung format youtube.com/shorts/..., youtu.be/..., dan youtube.com/watch?v=....</p>
                @error('youtube_url')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="product_id" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Tautkan Produk (Opsional)</label>
                    <select id="product_id" name="product_id" class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                        <option value="">-- Tidak ditautkan ke produk tertentu --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" {{ old('product_id', $aromaStory->product_id) == $prod->id ? 'selected' : '' }}>
                                {{ $prod->name }} ({{ $prod->size }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sort_order" class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Urutan Tampil</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $aromaStory->sort_order) }}" min="0"
                        class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 border-t border-pink-100 items-start">
                <div class="space-y-2">
                    <label class="block font-bold text-gray-700 uppercase tracking-wider">Foto Background Kartu</label>
                    <div class="flex items-start gap-4">
                        <div class="w-24 aspect-[9/16] rounded-2xl border border-pink-200 bg-pink-50/50 overflow-hidden relative flex-shrink-0">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Cover Baru" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!previewUrl">
                                <img src="{{ $aromaStory->thumbnail_url }}" alt="{{ $aromaStory->title }}" class="w-full h-full object-cover">
                            </template>
                        </div>

                        <div class="flex-grow space-y-1.5">
                            <input type="file" name="thumbnail" accept="image/png,image/jpeg,image/jpg,image/webp"
                                @change="handleFileChange($event)"
                                class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pink-100 file:text-pink-800 hover:file:bg-pink-200 cursor-pointer">
                            <p class="text-[10px] text-gray-400">Kosongkan jika tidak mengganti foto. Format JPG/PNG/WEBP (maks 2 MB).</p>
                            @error('thumbnail')
                                <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-pink-50/40 rounded-2xl border border-pink-100">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $aromaStory->is_active) ? 'checked' : '' }}
                            class="mt-0.5 rounded text-pink-600 focus:ring-pink-500 border-pink-300">
                        <div>
                            <strong class="text-xs text-pink-950 block">Tampilkan di Beranda</strong>
                            <span class="text-[10px] text-gray-500">Centang agar kartu video ini tampil di carousel "Cerita Aroma IDF".</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-pink-100 flex justify-end gap-3">
                <a href="{{ route('admin.aroma-stories.index') }}" class="px-6 py-2.5 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs">Batal</a>
                <button type="submit" class="px-8 py-2.5 rounded-full btn-pink-gold font-bold text-xs shadow-md">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Perbarui Cerita Aroma
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
