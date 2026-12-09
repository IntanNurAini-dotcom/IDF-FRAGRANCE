@extends('layouts.app')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="mb-8">
        <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#2B1224]">Keranjang Belanja Mewah</h1>
        <p class="text-xs sm:text-sm text-[#5A3A47] mt-1 font-medium">Kelola daftar wewangian impian Anda sebelum melakukan proses pemesanan.</p>
    </div>

    @if($carts->isEmpty())
        <div class="card-luxury p-12 text-center space-y-4">
            <div class="w-20 h-20 rounded-full bg-[#FFE9F0] text-[#B0455F] flex items-center justify-center mx-auto text-3xl border border-[#F0CFD9]">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <h3 class="font-serif-luxury font-bold text-2xl text-[#2B1224]">Keranjang Anda Masih Kosong</h3>
            <p class="text-xs sm:text-sm text-[#5A3A47] max-w-sm mx-auto font-medium">Jelajahi koleksi wewangian kami dan pilih parfum favorit yang sesuai dengan karakter Anda.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-8 py-3 rounded-full btn-pink-gold text-xs font-bold mt-2">
                Mulai Berbelanja Parfum
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Items Table / List -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($carts as $cart)
                    <div class="card-luxury p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <img src="{{ $cart->product->image_url }}" alt="{{ $cart->product->name }}" class="w-20 h-20 object-cover rounded-xl border border-[#F0CFD9] flex-shrink-0">
                            <div>
                                <span class="text-[11px] font-bold text-[#B0455F] uppercase tracking-widest block">{{ $cart->product->category->name }}</span>
                                <h4 class="font-serif-luxury font-bold text-base sm:text-lg text-[#2B1224]">
                                    <a href="{{ route('catalog.show', $cart->product->slug) }}" class="hover:text-[#B0455F] transition-colors">{{ $cart->product->name }}</a>
                                </h4>
                                <p class="text-xs text-[#5A3A47] mt-0.5 font-medium">Ukuran: {{ $cart->product->size }}</p>
                                <p class="font-serif-luxury font-bold text-[#8A6200] text-sm mt-1">{{ $cart->product->formatted_price }}</p>
                            </div>
                        </div>

                        <!-- Quantity Update Form -->
                        <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                            <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="qty-{{ $cart->id }}" class="text-xs font-semibold text-[#5A3A47]">Qty:</label>
                                <input type="number" id="qty-{{ $cart->id }}" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock }}"
                                    class="w-16 text-center text-xs font-bold border-[#F0CFD9] text-[#2B1224] rounded-lg p-1.5 focus:border-[#B0455F] focus:ring-[#B0455F]"
                                    onchange="this.form.submit()">
                            </form>

                            <!-- Subtotal item -->
                            <div class="text-right">
                                <span class="text-[10px] text-[#5A3A47] block font-semibold uppercase">Subtotal</span>
                                <span class="font-serif-luxury font-bold text-base text-[#2B1224]">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                            </div>

                            <!-- Delete item form -->
                            <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus item ini dari keranjang?')" class="text-[#5A3A47] hover:text-rose-600 p-2 text-sm transition-colors" title="Hapus">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary Card -->
            <div>
                <div class="card-luxury p-6 space-y-6 sticky top-28">
                    <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224] pb-3 border-b border-[#F0CFD9]">
                        Ringkasan Pesanan
                    </h3>

                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-between text-[#5A3A47] font-medium">
                            <span>Subtotal Produk ({{ $carts->sum('quantity') }} item)</span>
                            <span class="font-bold text-[#2B1224]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[#5A3A47] font-medium">
                            <span>Estimasi Ongkos Kirim</span>
                            <span class="text-[#8A6200] italic font-semibold">Dihitung saat checkout</span>
                        </div>
                        <div class="pt-3 border-t border-[#F0CFD9] flex justify-between items-center text-sm sm:text-base">
                            <span class="font-bold text-[#2B1224]">Total Sementara</span>
                            <span class="font-serif-luxury font-bold text-xl text-[#8A6200]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full py-3.5 rounded-full btn-pink-gold font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg">
                        <span>Lanjut ke Checkout</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="text-xs text-[#5A3A47] space-y-2 pt-2 border-t border-[#F0CFD9] font-medium">
                        <p class="flex items-center gap-2"><i class="fa-solid fa-shield-halved text-[#B0455F]"></i> Transaksi Aman &amp; Terenkripsi</p>
                        <p class="flex items-center gap-2"><i class="fa-solid fa-truck-fast text-[#B0455F]"></i> Pengiriman Cepat &amp; Berasuransi</p>
                    </div>
                </div>
            </div>

        </div>
    @endif
</div>
@endsection
