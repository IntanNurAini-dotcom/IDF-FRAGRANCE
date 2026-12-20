@extends('layouts.app')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Breadcrumb (High Contrast Text) -->
    <nav class="flex text-xs sm:text-sm font-medium text-[#5A3A47] mb-6 flex-wrap items-center gap-1.5">
        <a href="{{ route('home') }}" class="hover:text-[#B0455F] transition-colors">Beranda</a>
        <span class="text-[#B0455F]">/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-[#B0455F] transition-colors">Katalog</a>
        <span class="text-[#B0455F]">/</span>
        <span class="text-[#2B1224] font-bold truncate">{{ $product->name }}</span>
    </nav>

    <!-- Admin Quick Action Banner (Khusus Admin yang Sedang Login) -->
    @if(Auth::check() && Auth::user()->isAdmin())
        <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-200 text-[#8A6200] flex items-center justify-center font-bold text-base flex-shrink-0">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <div>
                    <span class="text-xs font-bold text-[#2B1224] block">Mode Administrator Aktif</span>
                    <span class="text-xs text-[#5A3A47]">Anda sedang melihat produk ini. Ingin mengganti harga, stok, atau fotonya?</span>
                </div>
            </div>
            <a href="{{ route('admin.products.edit', $product->id) }}" class="px-5 py-2.5 rounded-full btn-pink-gold text-white font-bold text-xs flex items-center gap-2 shadow-xs transition-all">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Harga & Detail Produk di Admin</span>
            </a>
        </div>
    @endif

    <!-- Product Detail Section -->
    <div class="card-luxury p-6 sm:p-10 mb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            
            <!-- Left Column: Image Showcase -->
            <div class="space-y-4">
                <div class="relative rounded-2xl overflow-hidden bg-gray-100 border border-[#F0CFD9] shadow-md">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-96 sm:h-[450px] object-cover">
                    <span class="absolute top-4 left-4 bg-[#B0455F] text-white text-xs font-bold px-3 py-1 rounded-full shadow-xs">
                        {{ $product->category->name }}
                    </span>
                    <span class="absolute top-4 right-4 bg-white text-[#2B1224] text-xs font-bold px-3 py-1 rounded-full border border-[#F0CFD9] shadow-2xs">
                        {{ $product->size }}
                    </span>
                </div>
            </div>

            <!-- Right Column: Product Meta & Add to Cart Form -->
            <div class="space-y-6 flex flex-col justify-between">
                <div>
                    <span class="eyebrow-label">{{ $product->category->name }}</span>
                    <h1 class="font-serif-luxury text-3xl sm:text-4xl lg:text-5xl font-bold text-[#2B1224] mt-1">{{ $product->name }}</h1>
                    
                    <div class="flex items-center gap-3 flex-wrap mt-3">
                        <span class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#8A6200]">{{ $product->formatted_price }}</span>
                        
                        @if(Auth::check() && Auth::user()->isAdmin())
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 hover:bg-amber-100 text-[#8A6200] border border-amber-300 text-xs font-bold transition shadow-2xs" title="Klik untuk mengubah harga produk ini di admin">
                                <i class="fa-solid fa-pen-to-square text-[#8A6200]"></i>
                                <span>Edit Harga</span>
                            </a>
                        @endif

                        <span class="px-3.5 py-1 rounded-full text-xs font-bold {{ $product->stock > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                            {{ $product->stock > 0 ? 'Stok Tersedia (' . $product->stock . ' botol)' : 'Stok Habis' }}
                        </span>
                    </div>

                    <p class="text-sm sm:text-base text-[#5A3A47] leading-relaxed mt-4 pt-4 border-t border-[#F0CFD9] font-medium">
                        {{ $product->description }}
                    </p>

                    <!-- Scent Pyramid Notes Showcase -->
                    <div class="mt-6 p-5 rounded-2xl bg-gradient-to-r from-[#FFE3ED] to-[#FFD5E5] border border-[#F0CFD9] space-y-3">
                        <h4 class="font-serif-luxury font-bold text-sm text-[#2B1224] flex items-center gap-2">
                            <i class="fa-solid fa-layer-group text-[#8A6200]"></i> Komposisi Piramida Aroma
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="bg-white p-3.5 rounded-xl border border-[#F0CFD9]">
                                <span class="text-[11px] font-bold text-[#B0455F] uppercase tracking-wider block">Top Notes</span>
                                <p class="text-[#2B1224] font-semibold mt-1">{{ $product->top_notes ?? 'Segar, Buah sitrus' }}</p>
                            </div>
                            <div class="bg-white p-3.5 rounded-xl border border-[#F0CFD9]">
                                <span class="text-[11px] font-bold text-[#B0455F] uppercase tracking-wider block">Middle Notes</span>
                                <p class="text-[#2B1224] font-semibold mt-1">{{ $product->middle_notes ?? 'Bunga mekar, Rempah' }}</p>
                            </div>
                            <div class="bg-white p-3.5 rounded-xl border border-[#F0CFD9]">
                                <span class="text-[11px] font-bold text-[#B0455F] uppercase tracking-wider block">Base Notes</span>
                                <p class="text-[#2B1224] font-semibold mt-1">{{ $product->base_notes ?? 'Kayu hangat, Vanila' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.store') }}" method="POST" class="pt-6 border-t border-[#F0CFD9] space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex items-center gap-4">
                        <label for="quantity" class="text-xs font-bold text-[#2B1224] uppercase tracking-wider">Kuantitas:</label>
                        <div class="flex items-center border border-[#F0CFD9] rounded-full overflow-hidden bg-white">
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                class="w-16 text-center border-none focus:ring-0 text-sm font-bold text-[#2B1224]">
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3 pt-2">
                        @if($product->stock > 0)
                            <button type="submit" class="w-full sm:flex-1 py-3.5 px-6 rounded-full btn-pink-gold font-bold text-sm flex items-center justify-center gap-2">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <span>Tambah ke Keranjang Belanja</span>
                            </button>
                        @else
                            <button type="button" disabled class="w-full sm:flex-1 py-3.5 px-6 rounded-full bg-gray-200 text-gray-500 font-bold text-sm cursor-not-allowed">
                                Stok Saat Ini Habis
                            </button>
                        @endif

                        @if($product->shopee_url)
                            <a href="{{ $product->shopee_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Beli {{ $product->name }} di Shopee"
                               class="w-full sm:w-auto py-3.5 px-6 rounded-full bg-[#FFF8F4] hover:bg-[#FFE9F0] text-[#8E2457] border border-[#D4748B] hover:border-[#8E2457] font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-xs">
                                <i class="fa-solid fa-bag-shopping text-[#B0455F]"></i>
                                <span>Beli di Shopee</span>
                            </a>
                        @endif

                        <a href="https://wa.me/{{ config('store.whatsapp') }}?text={{ rawurlencode('Halo Parfum IDF, saya ingin bertanya tentang produk ' . $product->name . '.') }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           aria-label="Tanya tentang {{ $product->name }} via WhatsApp"
                           class="w-full sm:w-auto py-3.5 px-6 rounded-full bg-[#F0FDF4] hover:bg-[#DCFCE7] text-[#166534] border border-[#86EFAC] font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-xs">
                            <i class="fa-brands fa-whatsapp text-lg text-[#166534]"></i>
                            <span>Tanya via WhatsApp</span>
                        </a>

                        @if(Auth::check() && Auth::user()->isAdmin())
                            <a href="{{ route('admin.products.edit', $product->id) }}" 
                               class="w-full sm:w-auto py-3.5 px-5 rounded-full bg-amber-50 hover:bg-amber-100 text-[#8A6200] border border-amber-300 font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-xs">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Edit di Admin</span>
                            </a>
                        @endif
                    </div>

                    @if($product->shopee_url)
                        <p class="text-xs text-[#5A3A47] font-medium flex items-center gap-1.5 pt-1">
                            <i class="fa-solid fa-circle-info text-[#B0455F]"></i>
                            <span>Tersedia juga di Shopee (gratis ongkir mengikuti ketentuan Shopee)</span>
                        </p>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="space-y-6">
            <div class="flex items-center justify-between border-b border-[#F0CFD9] pb-3">
                <h3 class="font-serif-luxury font-bold text-2xl text-[#2B1224]">Wewangian Sejenis</h3>
                <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="text-xs sm:text-sm font-bold text-[#B0455F] hover:text-[#8E2457]">
                    Lihat Kategori Ini &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="card-luxury overflow-hidden flex flex-col justify-between group">
                        <div class="relative overflow-hidden bg-gray-100">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4 space-y-2">
                            <h4 class="font-serif-luxury font-bold text-base text-[#2B1224] truncate">
                                <a href="{{ route('catalog.show', $rel->slug) }}" class="hover:text-[#B0455F] transition-colors">{{ $rel->name }}</a>
                            </h4>
                            <p class="font-serif-luxury font-bold text-[#8A6200] text-sm">{{ $rel->formatted_price }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
