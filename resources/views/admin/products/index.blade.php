@extends('layouts.admin')

@section('title', 'Manajemen Produk Parfum')

@section('content')
<div class="space-y-6">
    
    <!-- Header Title & Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-serif-luxury font-bold text-2xl text-pink-950">Daftar Koleksi Produk Parfum</h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola data seluruh produk parfum, penetapan harga, stok botol, piramida aroma, dan status tayang.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-full btn-pink-gold font-bold text-xs flex items-center gap-2 shadow-md">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk</span>
        </a>
    </div>

    <!-- Quick Stats Cards -->
    @if(isset($stats))
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div class="bg-white p-4 rounded-2xl border border-pink-100 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-700 flex items-center justify-center text-base">
                <i class="fa-solid fa-spray-can"></i>
            </div>
            <div>
                <span class="text-gray-400 block text-[11px]">Total Produk</span>
                <strong class="font-serif-luxury text-lg text-pink-950">{{ $stats['total'] }}</strong>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-pink-100 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-base">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-gray-400 block text-[11px]">Produk Aktif</span>
                <strong class="font-serif-luxury text-lg text-emerald-700">{{ $stats['active'] }}</strong>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-pink-100 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-base">
                <i class="fa-solid fa-star"></i>
            </div>
            <div>
                <span class="text-gray-400 block text-[11px]">Produk Unggulan</span>
                <strong class="font-serif-luxury text-lg text-amber-700">{{ $stats['featured'] }}</strong>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-pink-100 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-base">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div>
                <span class="text-gray-400 block text-[11px]">Stok Menipis (&le; 5)</span>
                <strong class="font-serif-luxury text-lg text-rose-700">{{ $stats['low_stock'] }}</strong>
            </div>
        </div>
    </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-pink-100 shadow-sm">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs items-center">
            <!-- Kolom Pencarian -->
            <div class="sm:col-span-5 relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama parfum, notes aroma, deskripsi..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 text-xs text-gray-800">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-pink-400 text-xs"></i>
            </div>
            
            <!-- Filter Kategori -->
            <div class="sm:col-span-3">
                <select name="category" class="w-full py-2 px-3 rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 text-xs text-gray-700">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div class="sm:col-span-2">
                <select name="status" class="w-full py-2 px-3 rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500 text-xs text-gray-700">
                    <option value="">-- Semua Status --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                    <option value="featured" {{ request('status') === 'featured' ? 'selected' : '' }}>Unggulan</option>
                </select>
            </div>

            <!-- Submit & Reset Buttons -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl btn-pink-gold font-bold text-xs text-center shadow-sm">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'category', 'status']))
                    <a href="{{ route('admin.products.index') }}" title="Reset Pencarian" class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs transition-colors">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden">
        @if($products->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-16 h-16 rounded-full bg-pink-100 text-pink-400 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-spray-can"></i>
                </div>
                <h3 class="font-serif-luxury font-bold text-lg text-pink-950">Tidak Ada Produk yang Ditemukan</h3>
                <p class="text-xs text-gray-500 max-w-sm mx-auto">Tidak ada wewangian yang cocok dengan kata kunci atau filter yang Anda pilih. Silakan sesuaikan pencarian Anda.</p>
                @if(request()->hasAny(['q', 'category', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="inline-block px-5 py-2 rounded-full bg-pink-100 text-pink-700 font-bold text-xs hover:bg-pink-200 mt-2">
                        Reset Semua Filter
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-pink-50/70 uppercase font-bold text-[10px] text-pink-900 tracking-wider border-b border-pink-100">
                        <tr>
                            <th class="p-4 w-16">Foto</th>
                            <th class="p-4">Nama Produk</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Harga</th>
                            <th class="p-4">Stok</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-100">
                        @foreach($products as $product)
                            <tr class="hover:bg-pink-50/20 transition-colors">
                                <!-- Foto Kecil -->
                                <td class="p-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-pink-200 bg-pink-50 flex-shrink-0">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    </div>
                                </td>

                                <!-- Nama & Ukuran -->
                                <td class="p-4">
                                    <strong class="font-serif-luxury text-sm text-pink-950 block">{{ $product->name }}</strong>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="text-[10px] text-gray-500">{{ $product->size }}</span>
                                        <span class="text-gray-300">•</span>
                                        <span class="text-[10px] text-gray-400 font-mono">{{ $product->slug }}</span>
                                    </div>
                                    @if($product->top_notes)
                                        <p class="text-[10px] text-pink-800/80 truncate max-w-xs mt-1">
                                            <i class="fa-solid fa-leaf text-[9px] mr-1"></i>{{ $product->top_notes }}
                                        </p>
                                    @endif
                                </td>

                                <!-- Kategori -->
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-pink-100 text-pink-900 border border-pink-200">
                                        {{ $product->category->name }}
                                    </span>
                                </td>

                                <!-- Harga (Format Rp) -->
                                <td class="p-4 font-bold text-pink-900 font-serif-luxury text-sm">
                                    {{ $product->formatted_price }}
                                </td>

                                <!-- Stok -->
                                <td class="p-4">
                                    @if($product->stock > 5)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            {{ $product->stock }} botol
                                        </span>
                                    @elseif($product->stock > 0)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                            {{ $product->stock }} botol
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                            Habis (0)
                                        </span>
                                    @endif
                                </td>

                                <!-- Badge Status Aktif & Unggulan -->
                                <td class="p-4 space-y-1">
                                    <!-- Badge Aktif / Non-Aktif -->
                                    <div>
                                        @if($product->is_active)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                                Non-Aktif
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Badge Unggulan -->
                                    @if($product->is_featured)
                                        <div>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300 shadow-2xs">
                                                <i class="fa-solid fa-star text-[9px] text-amber-600"></i>
                                                Unggulan
                                            </span>
                                        </div>
                                    @endif

                                    <!-- Penanda Link Shopee -->
                                    <div>
                                        @if($product->shopee_url)
                                            <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener noreferrer"
                                               title="Buka tautan produk di Shopee"
                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-orange-700 border border-orange-200 hover:bg-orange-100 transition-colors">
                                                <i class="fa-solid fa-bag-shopping text-[9px]"></i>
                                                Shopee Ada
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-50 text-gray-400 border border-gray-200" title="Belum ada link Shopee">
                                                <i class="fa-solid fa-link-slash text-[9px]"></i>
                                                Tanpa Shopee
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Tombol Aksi: Edit & Hapus -->
                                <td class="p-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" 
                                           class="px-3.5 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5"
                                           title="Ubah harga, stok, foto, dan informasi wewangian ini">
                                            <i class="fa-solid fa-pen-to-square text-[11px] text-amber-700"></i>
                                            <span>Edit (Harga & Detail)</span>
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ addslashes($product->name) }}? (Jika sudah pernah dipesan pelanggan, produk akan dinonaktifkan alih-alih dihapus)')">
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
            <div class="p-4 border-t border-pink-100 bg-pink-50/20 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs">
                <span class="text-gray-500">Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} dari {{ $products->total() }} produk parfum</span>
                <div>
                    {{ $products->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
