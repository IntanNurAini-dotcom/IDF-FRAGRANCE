@extends('layouts.app')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Catalog Header Banner (Deep Plum with Light Gold Accents: Contrast > 12:1) -->
    <div class="mb-10 text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-6 p-8 rounded-3xl shadow-xl border border-amber-400/25"
         style="background: linear-gradient(135deg, #2B1224 0%, #4A1D3A 55%, #1F0B19 100%); color: #FFF1E6;">
        <div>
            <span class="text-xs font-bold text-[#E7C873] uppercase tracking-[0.2em] block mb-1">Haute Parfumerie</span>
            <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-white">Katalog Koleksi Wewangian</h1>
            <p class="text-xs sm:text-sm text-[#FFF1E6] mt-1.5 max-w-md font-medium leading-relaxed">
                Temukan racikan aroma eksklusif yang mengekspresikan karakter dan daya pikat pribadi Anda.
            </p>
        </div>

        <!-- Live Search Bar inside banner -->
        <form action="{{ route('catalog.index') }}" method="GET" class="w-full md:w-auto flex items-center gap-2">
            <div class="relative w-full md:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama parfum / notes..."
                    class="w-full pl-9 pr-4 py-2.5 text-xs text-[#2B1224] placeholder-[#5A3A47] rounded-full border-none focus:ring-2 focus:ring-[#E7C873] shadow bg-white font-medium">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-[#B0455F] text-xs"></i>
            </div>
            <button type="submit" class="px-6 py-2.5 rounded-full btn-pink-gold font-bold text-xs shadow transition-colors">
                Cari
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Left Sidebar Filter -->
        <aside class="space-y-6">
            <div class="card-luxury p-6">
                <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] mb-4 pb-2 border-b border-[#F0CFD9] flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-[#B0455F] text-sm"></i>
                    <span>Filter Katalog</span>
                </h3>

                <form action="{{ route('catalog.index') }}" method="GET" class="space-y-5">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-xs font-bold text-[#2B1224] uppercase tracking-wider mb-2">Kategori</label>
                        <div class="space-y-1.5 text-xs">
                            <a href="{{ route('catalog.index', array_merge(request()->query(), ['category' => null])) }}" 
                                class="block px-3 py-2 rounded-xl transition-colors {{ !request('category') ? 'btn-pink-gold text-white font-bold shadow-xs' : 'text-[#5A3A47] font-medium hover:bg-[#FFE9F0] hover:text-[#B0455F]' }}">
                                Semua Kategori
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('catalog.index', array_merge(request()->query(), ['category' => $cat->slug])) }}" 
                                    class="block px-3 py-2 rounded-xl transition-colors {{ request('category') == $cat->slug ? 'btn-pink-gold text-white font-bold shadow-xs' : 'text-[#5A3A47] font-medium hover:bg-[#FFE9F0] hover:text-[#B0455F]' }}">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="pt-4 border-t border-[#F0CFD9]">
                        <label class="block text-xs font-bold text-[#2B1224] uppercase tracking-wider mb-2">Rentang Harga (Rp)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full text-xs rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F]">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full text-xs rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F]">
                        </div>
                    </div>

                    <!-- Sorting Filter -->
                    <div class="pt-4 border-t border-[#F0CFD9]">
                        <label class="block text-xs font-bold text-[#2B1224] uppercase tracking-wider mb-2">Urutkan</label>
                        <select name="sort" class="w-full text-xs rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F]">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Termurah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Termahal</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A - Z</option>
                        </select>
                    </div>

                    <div class="pt-2 flex gap-2">
                        <button type="submit" class="w-full py-2.5 rounded-full btn-pink-gold text-xs font-bold">Terapkan Filter</button>
                        <a href="{{ route('catalog.index') }}" class="px-4 py-2.5 rounded-full btn-secondary-luxury text-xs font-semibold">Reset</a>
                    </div>
                </form>
            </div>
        </aside>

        <!-- Right Products Grid -->
        <main class="lg:col-span-3">
            @if($products->isEmpty())
                <div class="card-luxury p-12 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-[#FFE9F0] text-[#B0455F] flex items-center justify-center mx-auto text-2xl border border-[#F0CFD9]">
                        <i class="fa-solid fa-spray-can"></i>
                    </div>
                    <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Produk Tidak Ditemukan</h3>
                    <p class="text-xs sm:text-sm text-[#5A3A47] max-w-sm mx-auto font-medium">Maaf, tidak ada wewangian yang sesuai dengan kriteria pencarian Anda. Coba sesuaikan kata kunci atau filter.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-2.5 rounded-full btn-pink-gold text-xs font-bold mt-2">
                        Lihat Semua Parfum
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="card-luxury overflow-hidden flex flex-col justify-between group">
                            <div class="relative overflow-hidden bg-gray-100">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500">
                                @if($product->is_featured)
                                    <span class="absolute top-3 left-3 bg-[#B0455F] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-xs">
                                        Unggulan
                                    </span>
                                @endif
                                <span class="absolute top-3 right-3 bg-white text-[#2B1224] text-xs font-bold px-2.5 py-0.5 rounded-full border border-[#F0CFD9] shadow-2xs">
                                    {{ $product->size }}
                                </span>
                            </div>

                            <div class="p-5 space-y-3 flex-grow flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] font-bold text-[#B0455F] uppercase tracking-widest block">{{ $product->category->name }}</span>
                                    <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] mt-0.5 group-hover:text-[#B0455F] transition-colors">
                                        <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>
                                    <p class="text-xs sm:text-sm text-[#5A3A47] line-clamp-2 mt-1 leading-relaxed font-medium">{{ $product->description }}</p>
                                </div>

                                <div class="pt-2 text-xs text-[#5A3A47] space-y-1 border-t border-[#F0CFD9]">
                                    <p class="truncate"><strong class="text-[#2B1224]">Top:</strong> {{ $product->top_notes ?? '-' }}</p>
                                    <p class="truncate"><strong class="text-[#2B1224]">Base:</strong> {{ $product->base_notes ?? '-' }}</p>
                                </div>

                                <div class="pt-3 flex items-center justify-between border-t border-[#F0CFD9] gap-2">
                                    <div>
                                        <span class="font-serif-luxury font-bold text-base sm:text-lg text-[#8A6200] block">{{ $product->formatted_price }}</span>
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $product->stock > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Stok Habis' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        @if(Auth::check() && Auth::user()->isAdmin())
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 rounded-full bg-amber-50 hover:bg-amber-100 text-[#8A6200] border border-amber-300 text-xs font-bold transition shadow-2xs" title="Edit Harga & Produk di Admin">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('catalog.show', $product->slug) }}" class="px-4 py-2 rounded-full btn-pink-gold text-xs font-bold">
                                            Lihat
                                        </a>
                                    </div>
                                </div>

                                @if($product->shopee_url)
                                    <a href="{{ $product->shopee_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="w-full py-2 px-3 rounded-full bg-[#FFF8F4] hover:bg-[#FFE9F0] text-[#8E2457] border border-[#D4748B] hover:border-[#8E2457] text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
                                        <i class="fa-solid fa-bag-shopping text-[#B0455F]"></i>
                                        <span>Beli di Shopee</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
