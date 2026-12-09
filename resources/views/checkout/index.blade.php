@extends('layouts.app')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="mb-8">
        <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#2B1224]">Checkout Pengiriman &amp; Pembayaran</h1>
        <p class="text-xs sm:text-sm text-[#5A3A47] mt-1 font-medium">Isi rincian alamat pengiriman dan pilih metode pembayaran resmi Parfum IDF.</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST"
          x-data="{
              selectedMethod: '{{ old('payment_method', '') }}',
              courier: '{{ old('shipping_courier', 'JNE Express (Reguler)') }}',
              subtotal: {{ (int) $subtotal }},
              shippingCosts: {
                  'JNE Express (Reguler)': 20000,
                  'JNE YES (Overnight)': 35000,
                  'J&T Express': 22000,
                  'SiCepat BEST': 30000
              },
              get shippingCost() {
                  return this.shippingCosts[this.courier] ?? 25000;
              },
              get grandTotal() {
                  return this.subtotal + this.shippingCost;
              },
              formatRp(amount) {
                  return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
              }
          }">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Form Shipping Address -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Shipping Address Card -->
                <div class="card-luxury p-6 space-y-4">
                    <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] pb-2 border-b border-[#F0CFD9] flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-[#B0455F]"></i>
                        <span>Alamat Pengiriman Pesanan</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                        <div>
                            <label class="block font-bold text-[#2B1224] uppercase tracking-wider mb-1.5">Nama Penerima *</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required
                                class="w-full text-xs sm:text-sm rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F] p-3">
                        </div>

                        <div>
                            <label class="block font-bold text-[#2B1224] uppercase tracking-wider mb-1.5">Nomor Telepon / WA *</label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $user->phone ?? '08123456789') }}" required
                                class="w-full text-xs sm:text-sm rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F] p-3">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-bold text-[#2B1224] uppercase tracking-wider mb-1.5">Alamat Lengkap (Jalan, No. Rumah, RT/RW, Kecamatan) *</label>
                            <textarea name="shipping_address" rows="3" required
                                class="w-full text-xs sm:text-sm rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F] p-3 leading-relaxed">{{ old('shipping_address', $user->address ?? 'Jl. Mawar Indah No. 88') }}</textarea>
                        </div>

                        <div>
                            <label class="block font-bold text-[#2B1224] uppercase tracking-wider mb-1.5">Kota / Kabupaten *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city', 'Jakarta Selatan') }}" required
                                class="w-full text-xs sm:text-sm rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F] p-3">
                        </div>

                        <div>
                            <label class="block font-bold text-[#2B1224] uppercase tracking-wider mb-1.5">Kurir Pengiriman *</label>
                            <select name="shipping_courier" x-model="courier" required class="w-full text-xs sm:text-sm rounded-xl border-[#F0CFD9] text-[#2B1224] focus:border-[#B0455F] focus:ring-[#B0455F] p-3">
                                <option value="JNE Express (Reguler)">JNE Express (Reguler) - Rp 20.000</option>
                                <option value="JNE YES (Overnight)">JNE YES (Overnight) - Rp 35.000</option>
                                <option value="J&T Express">J&T Express - Rp 22.000</option>
                                <option value="SiCepat BEST">SiCepat BEST - Rp 30.000</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="block font-bold text-[#2B1224] uppercase tracking-wider mb-1.5 text-xs">Catatan untuk Penjual (Opsional)</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Tolong beri pita kado / bungkus ekstra bubble wrap"
                            class="w-full text-xs sm:text-sm rounded-xl border-[#F0CFD9] text-[#2B1224] placeholder-[#5A3A47] focus:border-[#B0455F] focus:ring-[#B0455F] p-3">
                    </div>
                </div>

                <!-- Payment Method Selector (Midtrans Core API) -->
                <div class="card-luxury p-6 space-y-4">
                    <div class="pb-3 border-b border-[#F0CFD9] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] flex items-center gap-2">
                            <i class="fa-solid fa-credit-card text-[#B0455F]"></i>
                            <span>Pilih Metode Pembayaran *</span>
                        </h3>
                        <span class="text-[11px] font-bold text-[#8A6200] bg-amber-50 border border-amber-300 px-3 py-1 rounded-full w-fit">
                            <i class="fa-solid fa-shield-halved mr-1"></i> Pembayaran Otomatis Midtrans
                        </span>
                    </div>

                    @include('partials.payment-method-selector')

                    <p class="text-xs text-[#5A3A47] font-medium leading-relaxed pt-1">
                        * Setelah klik <strong>Bayar Sekarang</strong>, kode pembayaran (QRIS / Virtual Account / Kode Kasir / Tautan Aplikasi) langsung ditampilkan di halaman detail pembayaran.
                    </p>
                </div>
            </div>

            <!-- Right Column: Order Items Breakdown & Submission -->
            <div>
                <div class="card-luxury p-6 space-y-6 sticky top-28">
                    <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224] pb-3 border-b border-[#F0CFD9]">
                        Rincian Item Checkout
                    </h3>

                    <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                        @foreach($carts as $cart)
                            <div class="flex items-center justify-between text-xs sm:text-sm gap-3">
                                <div class="flex items-center gap-2.5 truncate">
                                    <span class="w-6 h-6 rounded-full bg-[#FFE9F0] text-[#B0455F] border border-[#F0CFD9] font-bold text-xs flex items-center justify-center flex-shrink-0">
                                        {{ $cart->quantity }}x
                                    </span>
                                    <span class="font-semibold text-[#2B1224] truncate">{{ $cart->product->name }}</span>
                                </div>
                                <span class="font-bold text-[#2B1224] flex-shrink-0">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-[#F0CFD9] space-y-2 text-xs sm:text-sm">
                        <div class="flex justify-between text-[#5A3A47] font-medium">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-[#2B1224]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[#5A3A47] font-medium">
                            <span>Ongkos Kirim</span>
                            <span class="font-semibold text-[#2B1224]" x-text="formatRp(shippingCost)">Rp 20.000</span>
                        </div>
                        <div class="pt-3 border-t border-[#F0CFD9] flex justify-between items-center text-sm sm:text-base">
                            <span class="font-bold text-[#2B1224]">Grand Total</span>
                            <span class="font-serif-luxury font-bold text-xl text-[#8A6200]" x-text="formatRp(grandTotal)">
                                Rp {{ number_format($subtotal + 20000, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <button type="submit"
                                :disabled="!selectedMethod"
                                :class="!selectedMethod ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'cursor-pointer'"
                                class="w-full py-4 rounded-full btn-pink-gold font-bold text-xs uppercase tracking-wider shadow-xl transition-all">
                            <i class="fa-solid fa-lock text-[#E7C873] mr-1.5"></i>
                            <span>Bayar Sekarang</span>
                        </button>
                        <p x-show="!selectedMethod" class="text-[11px] text-center text-[#B0455F] font-semibold">
                            Pilih salah satu metode pembayaran di sebelah kiri terlebih dahulu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
