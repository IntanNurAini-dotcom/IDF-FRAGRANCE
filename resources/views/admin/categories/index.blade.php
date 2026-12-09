@extends('layouts.admin')

@section('title', 'Manajemen Kategori Fragrance')

@section('content')
<div class="space-y-6">
    
    <!-- Header Title & Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-serif-luxury font-bold text-2xl text-pink-950">Kategori Fragrance Parfum IDF</h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola kelompok wewangian, deskripsi karakter, dan foto sampul kategori.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="px-5 py-2.5 rounded-full btn-pink-gold font-bold text-xs flex items-center gap-2 shadow-md">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kategori</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden">
        @if($categories->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-16 h-16 rounded-full bg-pink-100 text-pink-400 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <h3 class="font-serif-luxury font-bold text-lg text-pink-950">Belum Ada Kategori</h3>
                <p class="text-xs text-gray-500 max-w-sm mx-auto">Silakan tambahkan kategori wewangian baru untuk mengelompokkan produk parfum toko.</p>
                <a href="{{ route('admin.categories.create') }}" class="inline-block px-5 py-2 rounded-full btn-pink-gold text-xs font-bold shadow-sm">
                    Tambah Kategori Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-pink-50/70 uppercase font-bold text-[10px] text-pink-900 tracking-wider border-b border-pink-100">
                        <tr>
                            <th class="p-4 w-16">Foto</th>
                            <th class="p-4">Nama Kategori</th>
                            <th class="p-4">Slug</th>
                            <th class="p-4">Jumlah Produk</th>
                            <th class="p-4">Deskripsi</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-100">
                        @foreach($categories as $category)
                            <tr class="hover:bg-pink-50/20 transition-colors">
                                <!-- Foto Sampul -->
                                <td class="p-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-pink-200 bg-pink-50 flex-shrink-0">
                                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                    </div>
                                </td>

                                <!-- Nama -->
                                <td class="p-4 font-bold text-pink-950 text-sm">
                                    {{ $category->name }}
                                </td>

                                <!-- Slug -->
                                <td class="p-4 font-mono text-[11px] text-gray-500">
                                    {{ $category->slug }}
                                </td>

                                <!-- Jumlah Produk -->
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-pink-100 text-pink-800 border border-pink-200">
                                        {{ $category->products_count }} Produk
                                    </span>
                                </td>

                                <!-- Deskripsi -->
                                <td class="p-4 max-w-xs text-gray-600 line-clamp-2 leading-relaxed">
                                    {{ $category->description ?? '-' }}
                                </td>

                                <!-- Tombol Aksi -->
                                <td class="p-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" 
                                           class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold transition-all shadow-2xs flex items-center gap-1">
                                            <i class="fa-solid fa-pen-to-square text-[11px] text-amber-700"></i>
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ addslashes($category->name) }}? Pastikan kategori ini tidak memiliki produk.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-300 text-xs font-bold transition-all shadow-2xs flex items-center gap-1">
                                                <i class="fa-solid fa-trash-can text-[11px] text-rose-600"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-pink-100 bg-pink-50/20">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
