@extends('layouts.app')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="eyebrow-label block mb-1">Rincian Transaksi</span>
            <h1 class="font-serif-luxury text-3xl font-bold text-[#2B1224]">Pesanan {{ $order->order_number }}</h1>
            <p class="text-sm text-[#5A3A47] mt-1">Dibuat pada {{ $order->created_at->format('d F Y, H:i') }} WIB</p>
        </div>

        <a href="{{ route('orders.index') }}" class="text-xs font-bold text-[#B0455F] hover:text-[#8E2457] hover:underline flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Items Breakdown & Delivery Status -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Items Table Card -->
            <div class="card-luxury p-6 space-y-4">
                <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] pb-2 border-b border-[#F0CFD9]">
                    Item Parfum yang Dipesan
                </h3>

                <div class="divide-y divide-[#F0CFD9]">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                @if($item->product)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="w-14 h-14 object-cover rounded-xl border border-[#F0CFD9]">
                                @else
                                    <div class="w-14 h-14 bg-[#FFE9F0] rounded-xl flex items-center justify-center text-[#B0455F] text-xs font-bold">IDF</div>
                                @endif
                                <div>
                                    <h4 class="font-serif-luxury font-bold text-sm text-[#2B1224]">{{ $item->product_name }}</h4>
                                    <p class="text-xs text-[#5A3A47]">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="font-serif-luxury font-bold text-base text-[#8A6200]">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Shipping Information & Tracking Number Card -->
            <div class="card-luxury p-6 space-y-4">
                <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] pb-2 border-b border-[#F0CFD9]">
                    Informasi Pengiriman
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-[#5A3A47] block mb-0.5">Penerima:</span>
                        <strong class="text-[#2B1224] text-sm block font-bold">{{ $order->shipping_name }}</strong>
                        <span class="text-[#5A3A47] block mt-0.5">{{ $order->shipping_phone }}</span>
                    </div>

                    <div>
                        <span class="text-[#5A3A47] block mb-0.5">Kurir & Ongkir:</span>
                        <strong class="text-[#2B1224] text-sm block font-bold">{{ $order->shipping_courier }}</strong>
                        <span class="text-[#8A6200] font-bold block mt-0.5">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>

                    <div class="sm:col-span-2">
                        <span class="text-[#5A3A47] block mb-0.5">Alamat Tujuan:</span>
                        <p class="text-[#2B1224] bg-[#FFE9F0]/60 p-3.5 rounded-xl border border-[#F0CFD9] mt-1 font-medium leading-relaxed">
                            {{ $order->shipping_address }}, {{ $order->shipping_city }}
                        </p>
                    </div>

                    @if($order->tracking_number)
                        <div class="sm:col-span-2 bg-emerald-50 border border-emerald-300 p-4 rounded-xl text-emerald-950">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-800 block">Nomor Resi Pengiriman (AWB)</span>
                            <strong class="font-mono text-lg block text-emerald-900 mt-0.5 font-bold">{{ $order->tracking_number }}</strong>
                            <span class="text-xs text-emerald-800 block mt-1 font-medium">Gunakan nomor resi ini untuk melacak lokasi paket di situs resmi kurir.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Payment Status & Upload Proof Form -->
        <div class="space-y-6">
            <div class="card-luxury p-6 space-y-6">
                <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224] pb-3 border-b border-[#F0CFD9]">
                    Status Pembayaran
                </h3>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-[#5A3A47] font-medium">Status Bayar:</span>
                        <span class="font-bold uppercase px-3 py-1 rounded-full text-[10px]
                            @switch($order->payment_status)
                                @case('paid') bg-emerald-100 text-emerald-900 border border-emerald-300 @break
                                @case('expired') bg-rose-100 text-rose-900 border border-rose-300 @break
                                @default bg-amber-100 text-[#8A6200] border border-amber-300
                            @endswitch">
                            {{ $order->payment_status === 'paid' ? 'LUNAS' : strtoupper($order->payment_status) }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-[#5A3A47] font-medium">Status Pesanan:</span>
                        <span class="font-bold uppercase px-3 py-1 rounded-full text-[10px] bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9]">
                            {{ $order->order_status }}
                        </span>
                    </div>

                    @if($order->payment_type)
                        <div class="flex justify-between items-center pt-2 border-t border-[#F0CFD9]">
                            <span class="text-[#5A3A47] font-medium">Metode Bayar:</span>
                            <span class="font-semibold text-[#2B1224] text-right">{{ $order->formatted_payment_type }}</span>
                        </div>
                    @endif

                    @if($order->va_number)
                        <div class="flex justify-between items-center">
                            <span class="text-[#5A3A47] font-medium">Nomor VA:</span>
                            <span class="font-mono font-bold text-[#8A6200] bg-amber-50 px-2 py-0.5 rounded border border-amber-300">{{ $order->va_number }}</span>
                        </div>
                    @elseif($order->payment_code)
                        <div class="flex justify-between items-center">
                            <span class="text-[#5A3A47] font-medium">Kode Pembayaran:</span>
                            <span class="font-mono font-bold text-[#2B1224] bg-rose-50 px-2 py-0.5 rounded border border-rose-300">{{ $order->payment_code }}</span>
                        </div>
                    @endif

                    @if($order->paid_at)
                        <div class="flex justify-between items-center">
                            <span class="text-[#5A3A47] font-medium">Waktu Bayar:</span>
                            <span class="text-emerald-900 font-semibold">{{ $order->paid_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-[#F0CFD9] flex justify-between items-center text-sm">
                        <span class="font-bold text-[#2B1224]">Grand Total</span>
                        <span class="font-serif-luxury font-bold text-xl text-[#8A6200]">{{ $order->formatted_grand_total }}</span>
                    </div>

                    @if($order->isUnpaid())
                        @if($order->hasPaymentData())
                            <div class="pt-2 space-y-2">
                                <a href="{{ route('orders.payment', $order->id) }}" class="block text-center py-2.5 px-4 rounded-full btn-pink-gold text-xs font-bold shadow-md hover:scale-[1.02] transition-transform text-white">
                                    <i class="fa-solid fa-receipt mr-1.5"></i> Lihat Detail Pembayaran
                                </a>
                            </div>
                        @else
                            <div class="pt-4 border-t border-[#F0CFD9] space-y-4" x-data="{ selectedMethod: '{{ old('payment_method', '') }}' }">
                                <div>
                                    <h4 class="font-serif-luxury font-bold text-base text-[#2B1224]">Pilih Metode Pembayaran</h4>
                                    <p class="text-[11px] text-[#5A3A47] mt-0.5">Pesanan ini belum memiliki detail pembayaran. Pilih salah satu metode di bawah lalu klik Bayar Sekarang.</p>
                                </div>

                                <form action="{{ route('orders.charge', $order->id) }}" method="POST" class="space-y-4">
                                    @csrf
                                    @include('partials.payment-method-selector', ['compact' => true])

                                    <button type="submit"
                                            :disabled="!selectedMethod"
                                            :class="!selectedMethod ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'cursor-pointer'"
                                            class="w-full py-3 rounded-full btn-pink-gold text-white text-xs font-bold shadow-md transition-all">
                                        <i class="fa-solid fa-lock text-[#E7C873] mr-1.5"></i> Bayar Sekarang
                                    </button>
                                </form>
                            </div>
                        @endif

                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="pt-1" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            <button type="submit" class="w-full py-2.5 px-4 rounded-full bg-white border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-bold transition-colors cursor-pointer">
                                <i class="fa-solid fa-xmark mr-1.5"></i> Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
