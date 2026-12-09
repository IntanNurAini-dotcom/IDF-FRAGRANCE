@extends('layouts.admin')

@section('title', 'Detail & Proses Pesanan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs text-pink-600 font-bold uppercase tracking-widest block">Kelola Transaksi</span>
            <h2 class="font-serif-luxury font-bold text-2xl text-pink-950">Pesanan #{{ $order->order_number }}</h2>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-pink-600 hover:underline">&larr; Kembali ke Daftar Pesanan</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left 2 Cols: Details & Items -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Midtrans Payment Info Details Card -->
            <div class="bg-white p-6 rounded-2xl border border-pink-100 shadow-sm space-y-4 text-xs">
                <div class="pb-3 border-b border-pink-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                    <div>
                        <h3 class="font-serif-luxury font-bold text-lg text-pink-950">Informasi Pembayaran Midtrans</h3>
                        <p class="text-[11px] text-gray-500">Rincian gateway pembayaran, nomor VA, status transaksi, dan waktu bayar.</p>
                    </div>
                    <span class="px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider
                        @switch($order->payment_status)
                            @case('paid') bg-emerald-100 text-emerald-800 border border-emerald-300 @break
                            @case('expired') bg-rose-100 text-rose-800 border border-rose-300 @break
                            @default bg-amber-100 text-amber-800 border border-amber-300
                        @endswitch">
                        {{ $order->payment_status === 'paid' ? 'LUNAS (PAID)' : strtoupper($order->payment_status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <span class="text-gray-400 block">Metode Pembayaran:</span>
                        <strong class="text-gray-900 text-sm block">{{ $order->formatted_payment_type }}</strong>
                    </div>

                    <div>
                        <span class="text-gray-400 block">Tipe Pembayaran (payment_type):</span>
                        <span class="inline-block font-mono text-xs bg-gray-100 text-gray-800 px-2 py-0.5 rounded border border-gray-200 mt-0.5">
                            {{ $order->payment_type ?? 'belum_ditentukan' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-gray-400 block">Bank / Saluran Pembayaran:</span>
                        <strong class="text-pink-950 font-bold text-xs uppercase block">
                            {{ $order->payment_bank ? strtoupper($order->payment_bank) : '-' }}
                        </strong>
                    </div>

                    @if($order->va_number)
                        <div>
                            <span class="text-gray-400 block">Nomor Virtual Account (VA):</span>
                            <strong class="font-mono text-amber-900 text-sm block font-bold">{{ $order->va_number }}</strong>
                        </div>
                    @elseif($order->payment_code)
                        <div>
                            <span class="text-gray-400 block">Kode Kasir (Gerai / Retail):</span>
                            <strong class="font-mono text-rose-900 text-sm block font-bold">{{ $order->payment_code }}</strong>
                        </div>
                    @endif

                    <div>
                        <span class="text-gray-400 block">Waktu Bayar (paid_at):</span>
                        @if($order->paid_at)
                            <strong class="text-emerald-700 text-xs block font-bold">
                                <i class="fa-solid fa-circle-check mr-1 text-emerald-600"></i>
                                {{ $order->paid_at->format('d F Y, H:i:s') }} WIB
                            </strong>
                        @else
                            <span class="text-gray-500 text-xs italic block">Belum ada catatan waktu bayar</span>
                        @endif
                    </div>

                    @if($order->payment_expired_at)
                        <div>
                            <span class="text-gray-400 block">Batas Waktu Pembayaran:</span>
                            <strong class="text-gray-800 text-xs block">{{ $order->payment_expired_at->format('d F Y, H:i:s') }} WIB</strong>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <div class="bg-white p-6 rounded-2xl border border-pink-100 shadow-sm space-y-4">
                <h3 class="font-serif-luxury font-bold text-lg text-pink-950 pb-2 border-b border-pink-100">
                    Rincian Barang Parfum
                </h3>

                <div class="divide-y divide-pink-100 text-xs">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                @if($item->product)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="w-12 h-12 object-cover rounded-xl border">
                                @else
                                    <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center font-bold">IDF</div>
                                @endif
                                <div>
                                    <strong class="font-serif-luxury text-sm text-pink-950 block">{{ $item->product_name }}</strong>
                                    <span class="text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <span class="font-serif-luxury font-bold text-pink-900 text-sm">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-100 pt-3 text-xs space-y-1">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal Produk:</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim ({{ $order->shipping_courier }}):</span>
                        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-pink-950 pt-2 border-t border-gray-100">
                        <span>Grand Total:</span>
                        <span class="text-pink-600">{{ $order->formatted_grand_total }}</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="bg-white p-6 rounded-2xl border border-pink-100 shadow-sm space-y-4 text-xs">
                <h3 class="font-serif-luxury font-bold text-lg text-pink-950 pb-2 border-b border-pink-100">
                    Tujuan Pengiriman & Kurir
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <span class="text-gray-400 block">Penerima:</span>
                        <strong class="text-gray-900 text-sm block">{{ $order->shipping_name }}</strong>
                        <span class="text-gray-600 block">{{ $order->shipping_phone }}</span>
                    </div>

                    <div>
                        <span class="text-gray-400 block">Kurir Pengiriman:</span>
                        <strong class="text-gray-900 text-sm block">{{ $order->shipping_courier }}</strong>
                        <span class="text-gray-600 block">Ongkir: Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>

                    <div class="sm:col-span-2">
                        <span class="text-gray-400 block">Alamat Lengkap:</span>
                        <p class="text-gray-800 bg-pink-50/50 p-3 rounded-xl border border-pink-100 mt-1">
                            {{ $order->shipping_address }}, {{ $order->shipping_city }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Col: Update Status Form -->
        <div class="space-y-6">
            
            <!-- Midtrans Payment Status Summary Box -->
            <div class="bg-white p-6 rounded-2xl border border-pink-100 shadow-sm space-y-3 text-xs">
                <h3 class="font-serif-luxury font-bold text-lg text-pink-950 pb-2 border-b border-pink-100">
                    Status Gateway Pembayaran
                </h3>

                <div class="flex justify-between items-center py-1">
                    <span class="text-gray-500 font-medium">Status Midtrans:</span>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider
                        @switch($order->payment_status)
                            @case('paid') bg-emerald-100 text-emerald-800 border border-emerald-300 @break
                            @case('expired') bg-rose-100 text-rose-800 border border-rose-300 @break
                            @default bg-amber-100 text-amber-800 border border-amber-300
                        @endswitch">
                        {{ $order->payment_status === 'paid' ? 'LUNAS (PAID)' : strtoupper($order->payment_status) }}
                    </span>
                </div>

                @if($order->isPaid())
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 rounded-xl space-y-1">
                        <div class="flex items-center gap-1.5 font-bold">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>Pembayaran Lunas</span>
                        </div>
                        <p class="text-[11px] leading-relaxed">
                            Pesanan ini telah terverifikasi lunas oleh Midtrans dan siap untuk diproses atau dikirim ke pembeli.
                        </p>
                    </div>
                @else
                    <div class="bg-amber-50 border border-amber-200 text-[#8A6200] p-3 rounded-xl space-y-1">
                        <div class="flex items-center gap-1.5 font-bold">
                            <i class="fa-solid fa-circle-info text-amber-600"></i>
                            <span>Menunggu Konfirmasi Midtrans</span>
                        </div>
                        <p class="text-[11px] leading-relaxed">
                            Status pembayaran dikelola otomatis oleh Midtrans. Pesanan hanya dapat diproses (Processing/Shipped) setelah status pembayaran lunas.
                        </p>
                    </div>
                @endif
            </div>

            <!-- Update Order Status Form -->
            <div class="bg-white p-6 rounded-2xl border border-pink-100 shadow-sm space-y-4">
                <h3 class="font-serif-luxury font-bold text-lg text-pink-950 pb-2 border-b border-pink-100">
                    Kelola Status Pesanan &amp; Resi
                </h3>

                <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Status Alur Pesanan</label>
                        <select name="order_status" class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 p-2.5">
                            <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending (Menunggu Pembayaran)</option>
                            <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }} {{ !$order->isPaid() ? 'disabled' : '' }}>Processing (Sedang Dikemas) {{ !$order->isPaid() ? '- Wajib Lunas' : '' }}</option>
                            <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }} {{ !$order->isPaid() ? 'disabled' : '' }}>Shipped (Dalam Pengiriman) {{ !$order->isPaid() ? '- Wajib Lunas' : '' }}</option>
                            <option value="completed" {{ $order->order_status === 'completed' ? 'selected' : '' }} {{ !$order->isPaid() ? 'disabled' : '' }}>Completed (Pesanan Selesai) {{ !$order->isPaid() ? '- Wajib Lunas' : '' }}</option>
                            <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled (Batalkan Pesanan &amp; Kembalikan Stok)</option>
                        </select>
                        @if(!$order->isPaid())
                            <span class="text-[10px] text-amber-800 font-semibold block mt-1">
                                * Pilihan processing/shipped/completed hanya aktif jika pembayaran sudah lunas (PAID).
                            </span>
                        @endif
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Nomor Resi Pengiriman (AWB)</label>
                        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: JNE1234567890"
                            class="w-full text-xs rounded-xl border-pink-200 focus:border-pink-500 p-2.5 font-mono">
                    </div>

                    <button type="submit" class="w-full py-3 rounded-full btn-pink-gold font-bold text-xs shadow-md">
                        Simpan Perubahan Pesanan
                    </button>
                </form>
            </div>
        </div>
        </div>
    </div>
</div>
@endsection
