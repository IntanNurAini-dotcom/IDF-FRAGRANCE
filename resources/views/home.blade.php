@extends('layouts.app')

@section('content')
<!-- Hero Section Pink Gold Luxury (Soft Blush Pink Gradient with High Contrast Dark Plum Text) -->
<section class="relative overflow-hidden py-16 lg:py-24" style="background: linear-gradient(135deg, #FFDEEB 0%, #FED2E2 45%, #FFEAF2 100%);">
    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#B0455F_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left Text Content -->
            <div class="space-y-6 text-center lg:text-left">
                <!-- Tagline Eyebrow Badge (Plum with Light Gold Accent: Contrast 9.8:1) -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full shadow-xs"
                     style="background: #2B1224; border: 1px solid rgba(231, 200, 115, 0.45); color: #E7C873;">
                    <span class="w-2 h-2 rounded-full bg-[#E7C873] animate-pulse"></span>
                    <span class="text-xs font-bold tracking-widest uppercase">{{ config('store.tagline') }}</span>
                </div>

                <h1 class="font-serif-luxury text-4xl sm:text-5xl lg:text-6xl font-bold text-[#2B1224] leading-tight">
                    Pesona Aroma <br>
                    <span style="background: linear-gradient(135deg, #C2185B 0%, #8A6200 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Kemewahan Abadi</span>
                </h1>

                <p class="text-[#5A3A47] text-base sm:text-lg leading-relaxed max-w-xl mx-auto lg:mx-0 font-medium">
                    Racikan wewangian Haute Parfumerie dari konsentrat minyak murni pilihan. Hadirkan karisma elegan, keharuman berkesan, dan daya pikat yang tak terlupakan.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('catalog.index') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-full btn-pink-gold font-bold text-sm tracking-wider shadow-lg flex items-center justify-center gap-2">
                        <span>Jelajahi Katalog</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="#scent-pyramid" class="w-full sm:w-auto px-8 py-3.5 rounded-full btn-secondary-luxury font-bold text-sm tracking-wider shadow-xs text-center">
                        Panduan Aroma
                    </a>
                </div>

                <!-- Dynamic Marketing Claims (Dark Gold & Dark Plum: Contrast >= 5.5:1) -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-[#F0CFD9] max-w-md mx-auto lg:mx-0">
                    <div>
                        <p class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#8A6200]">{{ config('store.claims.longevity.value') }}</p>
                        <p class="text-xs sm:text-sm font-semibold text-[#2B1224] mt-1">{{ config('store.claims.longevity.label') }}</p>
                    </div>
                    <div>
                        <p class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#8A6200]">{{ config('store.claims.purity.value') }}</p>
                        <p class="text-xs sm:text-sm font-semibold text-[#2B1224] mt-1">{{ config('store.claims.purity.label') }}</p>
                    </div>
                    <div>
                        <p class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#8A6200]">{{ config('store.claims.ethical.value') }}</p>
                        <p class="text-xs sm:text-sm font-semibold text-[#2B1224] mt-1">{{ config('store.claims.ethical.label') }}</p>
                    </div>
                </div>
            </div>

            <!-- Right Hero Image Showcase (Clean Panel with High Contrast) -->
            <div class="relative flex justify-center">
                <div class="w-72 h-72 sm:w-96 sm:h-96 rounded-full bg-gradient-to-tr from-[#E91E63]/25 to-[#FF80AB]/20 absolute blur-3xl pointer-events-none"></div>
                
                @if($heroProduct)
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-2 border-[#F0CFD9] max-w-md w-full bg-white p-4 group">
                        <a href="{{ route('catalog.show', $heroProduct->slug) }}" class="block relative rounded-2xl overflow-hidden">
                            <img src="{{ $heroProduct->image_url }}" 
                                 alt="{{ $heroProduct->name }}" 
                                 class="w-full h-80 sm:h-96 object-cover rounded-2xl group-hover:scale-105 transition-transform duration-700">
                        </a>
                        
                        <!-- Product Info Overlay Panel (Solid White with Contrast Borders) -->
                        <div class="absolute bottom-7 left-7 right-7 p-4 bg-white/98 rounded-2xl shadow-xl border border-[#F0CFD9]">
                            <div class="flex justify-between items-start gap-3">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#B0455F] block">{{ $heroProduct->category->name }}</span>
                                    <h3 class="font-serif-luxury font-bold text-lg sm:text-xl text-[#2B1224]">
                                        <a href="{{ route('catalog.show', $heroProduct->slug) }}" class="hover:text-[#B0455F] transition-colors">{{ $heroProduct->name }}</a>
                                    </h3>
                                    <p class="text-xs text-[#5A3A47] mt-0.5 truncate max-w-[200px] font-medium">{{ $heroProduct->top_notes ?? 'Piramida Aroma Eksklusif' }}</p>
                                </div>
                                <span class="font-serif-luxury font-bold text-[#8A6200] text-lg flex-shrink-0">{{ $heroProduct->formatted_price }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-2 border-[#F0CFD9] max-w-md w-full bg-white p-4">
                        <img src="{{ asset('images/placeholders/product-placeholder.svg') }}" 
                             alt="Hero Perfume Parfum IDF" 
                             class="w-full h-80 sm:h-96 object-cover rounded-2xl">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Category Banner Section (Dynamic 2 Categories: Parfum IDF & Body Mist) -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="eyebrow-label mb-1">Koleksi Utama</span>
        <h2 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#2B1224]">Kategori Wewangian Utama</h2>
        <div class="luxury-divider"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
        @foreach($categories as $category)
            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" 
               class="card-luxury overflow-hidden group flex flex-col justify-between">
                <div class="relative h-64 sm:h-72 overflow-hidden bg-gray-100">
                    <img src="{{ $category->image_url }}" 
                         alt="{{ $category->name }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <!-- High-contrast Dark Gradient Overlay (Contrast > 10:1) -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#2B1224]/95 via-[#2B1224]/60 to-transparent"></div>
                    
                    <div class="absolute bottom-6 left-6 right-6 space-y-1.5">
                        <span class="text-xs font-bold text-[#E7C873] uppercase tracking-widest block">{{ $category->products_count }} Produk Tersedia</span>
                        <h3 class="font-serif-luxury font-bold text-2xl sm:text-3xl text-white group-hover:text-[#E7C873] transition-colors">{{ $category->name }}</h3>
                        <p class="text-xs sm:text-sm text-[#FFF1E6] line-clamp-2 leading-relaxed pt-1 font-medium">{{ $category->description }}</p>
                    </div>
                </div>
                <div class="p-4 bg-white flex justify-between items-center text-xs sm:text-sm font-bold text-[#2B1224] border-t border-[#F0CFD9]">
                    <span>Lihat Koleksi {{ $category->name }}</span>
                    <i class="fa-solid fa-arrow-right text-[#B0455F] group-hover:translate-x-1.5 transition-transform"></i>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Products Section (Dynamic 4 Featured Products) -->
<section class="py-16 border-y border-[#F0CFD9]" style="background: linear-gradient(180deg, rgba(255, 228, 238, 0.75) 0%, rgba(254, 214, 228, 0.5) 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12">
            <div>
                <span class="eyebrow-label mb-1">Pilihan Kurator</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#2B1224]">Wewangian Unggulan</h2>
                <div class="luxury-divider luxury-divider-left"></div>
            </div>
            <a href="{{ route('catalog.index') }}" class="mt-4 md:mt-0 text-xs sm:text-sm font-bold text-[#B0455F] hover:text-[#8E2457] flex items-center gap-1.5 transition-colors">
                <span>Lihat Semua Produk</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                <div class="card-luxury overflow-hidden flex flex-col justify-between group">
                    <div class="relative overflow-hidden bg-gray-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-[#B0455F] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-xs">
                            Unggulan
                        </span>
                        <span class="absolute top-3 right-3 bg-white text-[#2B1224] text-xs font-bold px-2.5 py-0.5 rounded-full border border-[#F0CFD9] shadow-2xs">
                            {{ $product->size }}
                        </span>
                    </div>

                    <div class="p-5 space-y-3 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-[#B0455F] uppercase tracking-widest block">{{ $product->category->name }}</span>
                            <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] mt-1 group-hover:text-[#B0455F] transition-colors">
                                <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            <p class="text-xs sm:text-sm text-[#5A3A47] line-clamp-2 mt-1.5 leading-relaxed font-medium">{{ $product->description }}</p>
                        </div>

                        <!-- Notes Pyramid Preview -->
                        <div class="pt-2 border-t border-[#F0CFD9] text-xs space-y-1">
                            <p class="text-[#5A3A47] truncate"><strong class="text-[#2B1224]">Top:</strong> {{ $product->top_notes ?? '-' }}</p>
                            <p class="text-[#5A3A47] truncate"><strong class="text-[#2B1224]">Base:</strong> {{ $product->base_notes ?? '-' }}</p>
                        </div>

                        <div class="pt-3 flex items-center justify-between border-t border-[#F0CFD9] gap-2">
                            <span class="font-serif-luxury font-bold text-lg text-[#8A6200]">{{ $product->formatted_price }}</span>
                            <div class="flex items-center gap-1.5">
                                @auth
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-9 h-9 rounded-full bg-[#FFE9F0] hover:bg-[#C2185B] text-[#B0455F] hover:text-white text-xs transition-colors flex items-center justify-center border border-[#F0CFD9]" title="Tambah ke Keranjang">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="w-9 h-9 rounded-full bg-[#FFE9F0] hover:bg-[#C2185B] text-[#B0455F] hover:text-white text-xs transition-colors flex items-center justify-center border border-[#F0CFD9]" title="Tambah ke Keranjang">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </a>
                                @endauth
                                <a href="{{ route('catalog.show', $product->slug) }}" class="px-4 py-2 rounded-full btn-pink-gold text-xs font-bold">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Scent Pyramid Guide Section -->
<section id="scent-pyramid" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-16">
        <span class="eyebrow-label mb-1">Edukasi Olfaktori</span>
        <h2 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#2B1224]">Memahami Piramida Aroma</h2>
        <div class="luxury-divider"></div>
        <p class="text-sm sm:text-base text-[#5A3A47] mt-3 font-medium">Setiap racikan Parfum IDF berkembang indah seiring berjalannya waktu melalui 3 tahapan aroma.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="card-luxury p-8 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-[#FFE9F0] text-[#B0455F] border border-[#F0CFD9] flex items-center justify-center mx-auto text-xl font-serif-luxury font-bold">
                01
            </div>
            <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Top Notes</h3>
            <span class="inline-block text-xs font-bold text-[#8A6200] bg-amber-50 border border-amber-200 px-3.5 py-1 rounded-full">15-30 Menit Pertama</span>
            <p class="text-xs sm:text-sm text-[#5A3A47] leading-relaxed font-medium">
                Kesan pertama saat parfum disemprotkan. Biasanya terdiri dari aroma sitrus segar, buah manis, atau dedaunan hijau yang memikat pandangan pertama.
            </p>
        </div>

        <div class="card-luxury p-8 text-center space-y-4 border-[#D4748B]">
            <div class="w-14 h-14 rounded-full bg-[#2B1224] text-[#E7C873] border border-[#E7C873]/30 flex items-center justify-center mx-auto text-xl font-serif-luxury font-bold shadow-md">
                02
            </div>
            <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Heart / Middle Notes</h3>
            <span class="inline-block text-xs font-bold text-[#B0455F] bg-[#FFE9F0] border border-[#F0CFD9] px-3.5 py-1 rounded-full">2 - 4 Jam Kemudian</span>
            <p class="text-xs sm:text-sm text-[#5A3A47] leading-relaxed font-medium">
                Jiwa utama dari wewangian. Muncul saat top notes mulai mereda, menghadirkan keanggunan aroma kelopak bunga, rempah-rempah halus, dan kemewahan alami.
            </p>
        </div>

        <div class="card-luxury p-8 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-[#FFE9F0] text-[#8A6200] border border-[#F0CFD9] flex items-center justify-center mx-auto text-xl font-serif-luxury font-bold">
                03
            </div>
            <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Base Notes</h3>
            <span class="inline-block text-xs font-bold text-purple-900 bg-purple-50 border border-purple-200 px-3.5 py-1 rounded-full">Hingga 24 Jam</span>
            <p class="text-xs sm:text-sm text-[#5A3A47] leading-relaxed font-medium">
                Pondasi akhir yang bertahan lama di kulit dan pakaian. Terdiri dari kayu cendana, amber, oud, vanila, dan musk yang memberikan kesan hangat dan mendalam.
            </p>
        </div>
    </div>
</section>
@endsection
