@extends('layouts.app')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="mb-8">
        <span class="eyebrow-label block mb-1">Riwayat Pembelian</span>
        <h1 class="font-serif-luxury text-3xl font-bold text-[#2B1224]">Pesanan Saya</h1>
        <p class="text-sm text-[#5A3A47] mt-1">Pantau status transaksi, instruksi pembayaran Midtrans, dan nomor resi pengiriman Anda.</p>
    </div>

    @if($orders->isEmpty())
        <div class="card-luxury p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-full bg-[#FFE9F0] text-[#B0455F] flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Belum Ada Riwayat Pesanan</h3>
            <p class="text-sm text-[#5A3A47] max-w-sm mx-auto">Anda belum pernah melakukan pemesanan parfum di Parfum IDF.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-2.5 rounded-full btn-pink-gold text-xs font-bold mt-2">
                Mulai Berbelanja
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="card-luxury p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div class="space-y-2">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-sm text-[#2B1224]">#{{ $order->order_number }}</span>
                            <span class="text-xs text-[#5A3A47]">• {{ $order->created_at->format('d M Y H:i') }}</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Payment Status Badge -->
                            @if($order->isPaid())
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-300">
                                    <i class="fa-solid fa-check-circle mr-1"></i> LUNAS
                                </span>
                            @elseif($order->isExpired())
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-100 text-rose-900 border border-rose-300">
                                    <i class="fa-solid fa-circle-xmark mr-1"></i> DIBATALKAN / KADALUWARSA
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-[#8A6200] border border-amber-300">
                                    <i class="fa-solid fa-clock mr-1"></i> MENUNGGU PEMBAYARAN
                                </span>
                            @endif

                            <!-- Order Status Badge -->
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                @switch($order->order_status)
                                    @case('completed') bg-emerald-100 text-emerald-900 border border-emerald-300 @break
                                    @case('shipped') bg-blue-100 text-blue-900 border border-blue-300 @break
                                    @case('processing') bg-purple-100 text-purple-900 border border-purple-300 @break
                                    @case('cancelled') bg-rose-100 text-rose-900 border border-rose-300 @break
                                    @default bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9]
                                @endswitch">
                                Status: {{ strtoupper($order->order_status) }}
                            </span>

                            @if($order->payment_type)
                                <span class="text-xs font-semibold text-[#2B1224] bg-[#FFE9F0] border border-[#F0CFD9] px-2.5 py-0.5 rounded-full">
                                    {{ $order->formatted_payment_type }}
                                </span>
                            @endif

                            @if($order->va_number)
                                <span class="text-xs font-mono font-bold text-[#8A6200] bg-amber-50 border border-amber-300 px-2 py-0.5 rounded-full">
                                    VA: {{ $order->va_number }}
                                </span>
                            @endif

                            @if($order->paid_at)
                                <span class="text-xs text-emerald-900 bg-emerald-50 border border-emerald-300 px-2 py-0.5 rounded-full font-semibold">
                                    <i class="fa-solid fa-check mr-1 text-emerald-700"></i> Dibayar: {{ $order->paid_at->format('d M Y H:i') }}
                                </span>
                            @endif
                        </div>

                        <p class="text-sm text-[#5A3A47]">
                            {{ $order->items->count() }} item • Total: <strong class="text-[#8A6200] font-serif-luxury text-base font-bold">{{ $order->formatted_grand_total }}</strong>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                        @if($order->isUnpaid())
                            <a href="{{ route('orders.payment', $order->id) }}" class="w-full md:w-auto px-5 py-2.5 rounded-full btn-pink-gold text-white text-xs font-bold text-center shadow-md hover:scale-105 transition-transform">
                                @if($order->hasPaymentData())
                                    <i class="fa-solid fa-receipt mr-1.5"></i> Lihat Detail Pembayaran
                                @else
                                    <i class="fa-solid fa-credit-card mr-1.5"></i> Pilih Metode Pembayaran
                                @endif
                            </a>
                        @else
                            <a href="{{ route('orders.payment', $order->id) }}" class="w-full md:w-auto px-4 py-2 rounded-full bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] text-xs font-bold text-center hover:bg-[#FFDCE6] transition-colors">
                                <i class="fa-solid fa-receipt mr-1"></i> Detail Pembayaran
                            </a>
                        @endif

                        <a href="{{ route('orders.show', $order->id) }}" class="w-full md:w-auto px-4 py-2 rounded-full bg-white text-[#2B1224] border border-[#F0CFD9] text-xs font-bold text-center hover:bg-[#FFE9F0] transition-colors shadow-2xs">
                            Detail Rincian
                        </a>
                    </div>
                </div>
            @endforeach

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
